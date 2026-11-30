<?php
// Resolusi Informasi Sesi Validasi Ruangan
$ruangan = isset($row->master_ruangan_id) ? $this->masterRuanganModel->get($row->master_ruangan_id) : null;
$nama_ruangan = $ruangan ? ($ruangan->nama_ruangan ?? ($ruangan->{$this->masterRuanganModel->label} ?? 'Ruangan')) : 'Ruangan';
$petugas = isset($row->petugas_ruang_id) ? $this->pegawaiModel->get($row->petugas_ruang_id) : null;
$nama_petugas = $petugas ? ($petugas->nama_pegawai ?? ($petugas->{$this->pegawaiModel->label} ?? '-')) : '-';
$pengurus = isset($row->pengurus_barang_id) ? $this->pegawaiModel->get($row->pengurus_barang_id) : null;
$nama_pengurus = $pengurus ? ($pengurus->nama_pegawai ?? ($pengurus->{$this->pegawaiModel->label} ?? '-')) : '-';
$tgl_validasi = isset($row->tanggal_validasi) ? tglid($row->tanggal_validasi) : '-';
$status_validasi = isset($row->status_validasi) && !empty($row->status_validasi) ? $row->status_validasi : 'Proses Validasi';
?>

<style type="text/css">
    /* Scoped Styles Validasi Aset Ruang */
    .validasi-wrapper {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        color: #1e293b;
        margin-top: 5px;
        margin-bottom: 30px;
    }

    /* 1. Header Card Sesi Validasi */
    .validasi-hero-card {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #1e3a8a 100%);
        border-radius: 14px;
        padding: 22px 26px;
        color: #ffffff;
        box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.35);
        margin-bottom: 20px;
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
    .validasi-hero-card::before {
        content: "";
        position: absolute;
        top: -60px;
        right: -60px;
        width: 200px;
        height: 200px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(56, 189, 248, 0.25) 0%, rgba(255, 255, 255, 0) 70%);
        pointer-events: none;
    }
    .validasi-hero-inner {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        position: relative;
        z-index: 2;
    }
    .validasi-title-wrap {
        flex: 1 1 450px;
    }
    .validasi-badge-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(8px);
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.6px;
        text-transform: uppercase;
        color: #38bdf8;
        border: 1px solid rgba(255, 255, 255, 0.15);
        margin-bottom: 8px;
    }
    .validasi-room-title {
        font-size: 20px;
        font-weight: 700;
        margin: 0 0 6px 0;
        color: #ffffff;
        letter-spacing: -0.3px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .validasi-meta-list {
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
        font-size: 12px;
        color: #cbd5e1;
        margin-top: 6px;
    }
    .validasi-meta-item {
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .validasi-meta-item strong {
        color: #ffffff;
    }
    .validasi-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .btn-validasi-back {
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: #ffffff !important;
        padding: 8px 16px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s ease;
        text-decoration: none !important;
    }
    .btn-validasi-back:hover {
        background: rgba(255, 255, 255, 0.22);
        color: #ffffff !important;
        transform: translateX(-2px);
    }
    .btn-validasi-refresh {
        background: #2563eb;
        border: 1px solid #3b82f6;
        color: #ffffff !important;
        padding: 8px 16px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s ease;
        cursor: pointer;
    }
    .btn-validasi-refresh:hover {
        background: #1d4ed8;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35);
    }

    /* 2. Modern Barcode Scanner Panel */
    .scanner-panel-box {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.05);
        padding: 20px 24px;
        margin-bottom: 22px;
    }
    .scanner-top-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
        flex-wrap: wrap;
        gap: 8px;
    }
    .scanner-heading {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        margin: 0;
    }
    .scanner-pulse-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        background: #ecfdf5;
        color: #059669;
        border: 1px solid #a7f3d0;
    }
    .pulse-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #10b981;
        box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
        animation: pulseAnimation 1.6s infinite;
    }
    @keyframes pulseAnimation {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
        70% { transform: scale(1); box-shadow: 0 0 0 6px rgba(16, 185, 129, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
    }

    /* Input Barcode Scanner */
    .scanner-input-container {
        display: flex !important;
        flex-direction: row !important;
        flex-wrap: nowrap !important;
        align-items: center !important;
        background: #f8fafc;
        border: 2px solid #cbd5e1;
        border-radius: 12px;
        padding: 4px 6px 4px 12px;
        transition: all 0.25s ease;
        width: 100%;
        box-sizing: border-box;
    }
    .scanner-input-container:focus-within {
        border-color: #2563eb;
        background: #ffffff;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
    }
    .scanner-input-icon {
        flex: 0 0 auto !important;
        color: #64748b;
        font-size: 18px;
        display: flex;
        align-items: center;
        margin-right: 8px;
    }
    .scanner-text-input {
        flex: 1 1 auto !important;
        min-width: 0 !important;
        width: 100% !important;
        border: none !important;
        background: transparent !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        color: #0f172a !important;
        padding: 6px 8px !important;
        outline: none !important;
        box-shadow: none !important;
        height: 38px !important;
        margin: 0 !important;
    }
    .scanner-text-input::placeholder {
        color: #94a3b8;
        font-weight: 400;
        font-size: 13px;
    }
    .scanner-submit-btn {
        flex: 0 0 auto !important;
        width: auto !important;
        min-width: unset !important;
        max-width: fit-content !important;
        white-space: nowrap !important;
        background: linear-gradient(135deg, #2563eb, #1d4ed8) !important;
        border: none !important;
        color: #ffffff !important;
        padding: 8px 18px !important;
        border-radius: 8px !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        cursor: pointer;
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: all 0.2s ease;
        box-shadow: 0 2px 6px rgba(37, 99, 235, 0.25);
        height: 38px !important;
        margin: 0 !important;
    }
    .scanner-submit-btn:hover {
        background: linear-gradient(135deg, #1d4ed8, #1e40af) !important;
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(37, 99, 235, 0.35);
    }
    .scanner-submit-btn:active {
        transform: translateY(0);
    }
    .scanner-hint-text {
        font-size: 12px;
        color: #64748b;
        margin-top: 9px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    /* 3. Detail Content Container */
    .detail-barang-container {
        min-height: 200px;
    }
    .detail-loading-box {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        padding: 40px 20px;
        text-align: center;
        color: #64748b;
        font-size: 13px;
        font-weight: 600;
    }
    .detail-loading-box i {
        font-size: 28px;
        color: #2563eb;
        margin-bottom: 10px;
        display: block;
    }

    /* Responsive Adjustments */
    @media (max-width: 767px) {
        .validasi-hero-card {
            padding: 16px;
        }
        .validasi-room-title {
            font-size: 17px;
        }
        .validasi-actions {
            width: 100%;
            justify-content: flex-start;
        }
        .scanner-panel-box {
            padding: 16px;
        }
        .scanner-submit-btn {
            padding: 6px 14px !important;
            font-size: 12px !important;
            height: 34px !important;
            flex: 0 0 auto !important;
            width: auto !important;
            white-space: nowrap !important;
        }
    }
</style>

<div class="validasi-wrapper">

    <!-- 1. HEADER INFORMASI SESI VALIDASI RUANGAN -->
    <div class="row">
        <div class="col-xs-12">
            <div class="validasi-hero-card">
                <div class="validasi-hero-inner">
                    <div class="validasi-title-wrap">
                        <span class="validasi-badge-tag">
                            <i class="fa fa-qrcode"></i> SESI VALIDASI FISIK ASET RUANGAN
                        </span>
                        <h2 class="validasi-room-title">
                            <i class="fa fa-building-o text-info"></i> <?= $nama_ruangan ?>
                        </h2>
                        <div class="validasi-meta-list">
                            <div class="validasi-meta-item">
                                <i class="fa fa-calendar text-info"></i> Tanggal: <strong><?= $tgl_validasi ?></strong>
                            </div>
                            <div class="validasi-meta-item">
                                <i class="fa fa-user text-info"></i> Petugas Ruang: <strong><?= $nama_petugas ?></strong>
                            </div>
                            <div class="validasi-meta-item">
                                <i class="fa fa-user-circle text-info"></i> Pengurus Barang: <strong><?= $nama_pengurus ?></strong>
                            </div>
                            <div class="validasi-meta-item">
                                <i class="fa fa-check-square-o text-info"></i> Status: <span class="badge badge-info" style="font-size:11px;"><?= $status_validasi ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="validasi-actions">
                        <a href="<?= site_url('ValidasiAsetRuang') ?>" class="btn-validasi-back" title="Kembali ke Daftar Validasi">
                            <i class="fa fa-arrow-left"></i> Kembali
                        </a>
                        <button type="button" class="btn-validasi-refresh" onclick="load_data_detail_ruang()" title="Muat Ulang Data">
                            <i class="fa fa-refresh"></i> Refresh
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. MODERN BARCODE / QR SCANNER BAR -->
    <div class="row">
        <div class="col-xs-12">
            <div class="scanner-panel-box">
                <div class="scanner-top-info">
                    <div class="scanner-heading">
                        <i class="fa fa-barcode text-primary" style="font-size: 18px;"></i>
                        <span>Scan Barcode / QR Code Barang</span>
                    </div>
                    <div class="scanner-pulse-badge">
                        <span class="pulse-dot"></span>
                        <span>Scanner Aktif & Siap Menerima Input</span>
                    </div>
                </div>

                <form id="formBarcodeScan" onsubmit="return false;">
                    <div class="scanner-input-container">
                        <div class="scanner-input-icon">
                            <i class="fa fa-qrcode"></i>
                        </div>
                        <input type="text" name="cari" id="cari" class="scanner-text-input" autofocus autocomplete="off" placeholder="Scan Barcode / QR Code atau ketik kode barang lalu tekan Enter...">
                        <button type="button" id="btnScanSubmit" class="scanner-submit-btn" title="Verifikasi Barcode">
                            <i class="fa fa-check"></i> Verifikasi
                        </button>
                    </div>
                </form>

                <div class="scanner-hint-text">
                    <i class="fa fa-info-circle text-primary"></i>
                    <span>Arahkan scanner ke QR Code / Barcode pada label fisik barang. Sistem akan otomatis memvalidasi keberadaan aset secara instan.</span>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. CONTAINER DETAIL ASET RUANGAN -->
    <div class="row">
        <div class="col-xs-12">
            <div class="detail-barang-container">
                <div id="show-detail-barang">
                    <div class="detail-loading-box">
                        <i class="fa fa-circle-o-notch fa-spin"></i>
                        <span>Memuat rincian aset fisik ruangan...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<script type="text/javascript">
    // Web Audio API untuk konfirmasi suara (Beep halus profesional)
    function playAudioTone(freq, type, duration) {
        try {
            var AudioCtx = window.AudioContext || window.webkitAudioContext;
            if (!AudioCtx) return;
            var ctx = new AudioCtx();
            var osc = ctx.createOscillator();
            var gain = ctx.createGain();
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.type = type || 'sine';
            osc.frequency.setValueAtTime(freq, ctx.currentTime);
            gain.gain.setValueAtTime(0.12, ctx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + duration);
            osc.start();
            osc.stop(ctx.currentTime + duration);
        } catch(e) {}
    }

    function playBeepSuccess() {
        playAudioTone(880, 'sine', 0.15); // Nada A5 jernih
    }

    function playBeepError() {
        playAudioTone(240, 'sawtooth', 0.22); // Nada peringatan
    }

    // Fungsi Utama Muat Detail Ruangan
    load_data_detail_ruang();

    function load_data_detail_ruang() {
        $('#show-detail-barang').html('<div class="detail-loading-box"><i class="fa fa-circle-o-notch fa-spin"></i><span>Memuat rincian aset fisik ruangan...</span></div>');
        $('#show-detail-barang').load('<?= $this->areaUrl."getDataDetailCek" ?>', {
            Id: <?= $row->id_validasi_aset_ruang ?>,
            [csrfName]: csrfHash
        }, function() {
            // Callback setelah konten selesai dimuat
        });   
    }

    function load_btn_verifikasi(id) {
        $('#show-detail-barang').load('<?= $this->areaUrl."getPage" ?>', {
            Id: id,
            [csrfName]: csrfHash
        }, function() {});
    }

    // Logika Pemrosesan Barcode
    var isVerifying = false;

    function processBarcodeVerification() {
        var inputEl = $('#cari');
        var kode = inputEl.val().trim();
        if (!kode || isVerifying) return;

        isVerifying = true;
        inputEl.prop('disabled', true);
        $('#btnScanSubmit').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Memproses...');

        $.ajax({
            type: 'POST',
            url: '<?= $this->areaUrl."updateAdaByBarcode" ?>',
            data: {
                kode: kode,
                id_validasi: <?= $row->id_validasi_aset_ruang ?>,
                [csrfName]: csrfHash
            },
            dataType: 'json',
            success: function(response) {
                isVerifying = false;
                inputEl.prop('disabled', false).val('');
                $('#btnScanSubmit').prop('disabled', false).html('<i class="fa fa-check"></i> Verifikasi');

                if (response.success) {
                    playBeepSuccess();
                    if (typeof toastr !== 'undefined') {
                        toastr.success('Barang dengan kode <b>' + kode + '</b> berhasil divalidasi!', 'Validasi Berhasil', {
                            timeOut: 2500,
                            progressBar: true,
                            positionClass: "toast-top-right"
                        });
                    }
                    load_data_detail_ruang();
                } else {
                    playBeepError();
                    if (typeof toastr !== 'undefined') {
                        toastr.warning(response.message || 'Barang tidak ditemukan atau sudah divalidasi.', 'Pemberitahuan', {
                            timeOut: 3500,
                            progressBar: true,
                            positionClass: "toast-top-right"
                        });
                    } else {
                        alert(response.message || 'Gagal memperbarui data.');
                    }
                }

                setTimeout(function() {
                    inputEl.focus();
                }, 100);
            },
            error: function(xhr, status, error) {
                isVerifying = false;
                inputEl.prop('disabled', false);
                $('#btnScanSubmit').prop('disabled', false).html('<i class="fa fa-check"></i> Verifikasi');
                playBeepError();
                if (typeof toastr !== 'undefined') {
                    toastr.error('Terjadi kesalahan koneksi: ' + error, 'Gagal');
                } else {
                    alert('Terjadi kesalahan: ' + error);
                }
                setTimeout(function() {
                    inputEl.focus();
                }, 100);
            }
        });
    }

    // Event Listener Barcode Scanner (Scanner otomatis / Enter / Ketik Panjang)
    var scanDebounceTimer = null;

    $('#cari').on('keyup', function(e) {
        var kode = $(this).val().trim();

        // 1. Jika tombol Enter ditekan
        if (e.keyCode === 13 || e.key === 'Enter') {
            e.preventDefault();
            processBarcodeVerification();
            return;
        }

        // 2. Jika input dari barcode scanner (karakter panjang > 25)
        if (kode.length > 25) {
            clearTimeout(scanDebounceTimer);
            scanDebounceTimer = setTimeout(function() {
                processBarcodeVerification();
            }, 80);
        }
    });

    // Event Klik Tombol Verifikasi
    $('#btnScanSubmit').on('click', function(e) {
        e.preventDefault();
        processBarcodeVerification();
    });

    // Form submit prevent reload
    $('#formBarcodeScan').on('submit', function(e) {
        e.preventDefault();
        processBarcodeVerification();
    });

    // Pastikan kursor selalu fokus di input scanner
    $(document).ready(function() {
        setTimeout(function() {
            $('#cari').focus();
        }, 300);
    });
</script>