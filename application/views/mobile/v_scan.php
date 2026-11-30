<style>
    .scan-hero {
        background: linear-gradient(135deg, #07162b 0%, #0d2c54 60%, #0284c7 100%);
        color: #ffffff;
        border-radius: 20px;
        padding: 16px 18px;
        margin-bottom: 14px;
        box-shadow: 0 10px 24px rgba(7, 22, 43, 0.22);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .scan-hero h2 {
        font-size: 17px;
        font-weight: 800;
        margin-top: 2px;
    }

    .scan-hero p {
        font-size: 11.5px;
        color: #bae6fd;
        margin-top: 2px;
    }

    .scan-stage-card {
        background: #07162b;
        border-radius: 20px;
        padding: 12px;
        margin-bottom: 14px;
        box-shadow: 0 10px 26px rgba(7, 22, 43, 0.2);
        overflow: hidden;
    }

    #qrReader {
        width: 100%;
        border-radius: 14px;
        overflow: hidden;
        background: #0f172a;
        min-height: 250px;
    }

    #qrReader video {
        border-radius: 14px;
        object-fit: cover;
    }

    .scan-status-bar {
        margin-top: 10px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        color: #e2e8f0;
        font-size: 12px;
        font-weight: 600;
    }

    .scan-ctrl-btn {
        border: 1px solid rgba(255, 255, 255, 0.22);
        background: rgba(255, 255, 255, 0.12);
        color: #ffffff;
        font-family: inherit;
        font-size: 11.5px;
        font-weight: 700;
        padding: 7px 12px;
        border-radius: 10px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    /* Manual Code Fallback */
    .manual-box {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 12px;
        margin-bottom: 14px;
        display: flex;
        gap: 8px;
    }

    .manual-box input {
        flex: 1;
        height: 42px;
        padding: 0 12px;
        border-radius: 11px;
        border: 1.5px solid #cbd5e1;
        background: #f8fafc;
        font-family: inherit;
        font-size: 14px;
        color: #0f172a;
        outline: none;
    }

    .manual-box input:focus {
        background: #ffffff;
        border-color: #0284c7;
    }

    .manual-box button {
        height: 42px;
        padding: 0 16px;
        border: none;
        border-radius: 11px;
        background: #0b2d52;
        color: #ffffff;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        flex-shrink: 0;
    }

    /* Result Card */
    .scan-result-card {
        display: none;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-top: 4px solid #0284c7;
        border-radius: 20px;
        padding: 16px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
        animation: srPop 0.25s ease-out;
    }

    @keyframes srPop {
        from { opacity: 0; transform: translateY(12px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .sr-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 8px;
    }

    .sr-pill {
        font-size: 10.5px;
        font-weight: 800;
        padding: 3px 9px;
        border-radius: 999px;
        background: #eff6ff;
        color: #1d4ed8;
    }

    .sr-pill.ok { background: #dcfce7; color: #15803d; }
    .sr-pill.warn { background: #fef3c7; color: #b45309; }
    .sr-pill.muted { background: #f1f5f9; color: #64748b; }

    .sr-title {
        font-size: 16.5px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.3;
    }

    .sr-code {
        margin-top: 3px;
        font-size: 12px;
        color: #64748b;
        font-weight: 600;
    }

    .sr-price-bar {
        margin: 12px 0;
        padding: 11px 13px;
        border-radius: 13px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .sr-price-bar span { font-size: 12px; color: #64748b; font-weight: 600; }
    .sr-price-bar strong { font-size: 15px; font-weight: 800; color: #0b2d52; }

    .sr-quick-meta {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        margin-bottom: 12px;
    }

    .sr-qm-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 9px 11px;
    }

    .sr-qm-lbl { font-size: 10.5px; color: #64748b; font-weight: 700; display: block; }
    .sr-qm-val { font-size: 12.5px; color: #0f172a; font-weight: 800; margin-top: 2px; display: block; }

    .sr-photos {
        display: flex;
        gap: 8px;
        margin-bottom: 12px;
    }

    .sr-photos a {
        flex: 1;
        height: 92px;
        border-radius: 11px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        display: block;
    }

    .sr-photos img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .sr-rows {
        border-top: 1px solid #f1f5f9;
        margin-top: 8px;
    }

    .sr-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 8px 0;
        border-bottom: 1px solid #f1f5f9;
        font-size: 12.5px;
    }

    .sr-row:last-child { border-bottom: none; }
    .sr-row-l { color: #64748b; font-weight: 600; flex-shrink: 0; }
    .sr-row-v { color: #0f172a; font-weight: 700; text-align: right; word-break: break-word; }

    .sr-actions {
        margin-top: 14px;
        display: flex;
        gap: 8px;
    }

    .sr-btn {
        flex: 1;
        height: 44px;
        border-radius: 12px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 800;
        text-decoration: none;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    .sr-btn.primary {
        background: linear-gradient(135deg, #0b2d52 0%, #0284c7 100%);
        color: #ffffff;
    }

    .sr-btn.secondary {
        background: #f1f5f9;
        color: #0b2d52;
        border: 1px solid #cbd5e1;
    }
</style>

<section class="scan-hero">
    <div>
        <small style="font-size:10.5px; color:#bae6fd; font-weight:700;">VERIFIKASI ASET LAPANGAN</small>
        <h2>Scan QR Barang</h2>
        <p>Arahkan kamera ke label QR untuk menampilkan data barang otomatis</p>
    </div>
    <i class="fa fa-qrcode" style="font-size:32px; color:#38bdf8; opacity:0.9;"></i>
</section>

<!-- LIVE CAMERA SCANNER -->
<section id="scanStage" class="scan-stage-card">
    <div id="qrReader"></div>
    <div class="scan-status-bar">
        <span id="scanStatusText"><i class="fa fa-spinner fa-spin"></i> Membuka kamera belakang...</span>
        <button type="button" id="btnToggleCam" class="scan-ctrl-btn">
            <i class="fa fa-refresh"></i> Muat Ulang
        </button>
    </div>
</section>

<!-- MANUAL FALLBACK -->
<form id="manualCodeForm" class="manual-box">
    <input type="text" id="manualCodeInput" placeholder="Atau ketik / tempel kode barang..." />
    <button type="submit"><i class="fa fa-search"></i> Cari</button>
</form>

<!-- HASIL SCAN ASET -->
<section id="scanResultCard" class="scan-result-card">
    <div id="srBadges" class="sr-badges"></div>
    <h3 id="srTitle" class="sr-title">-</h3>
    <div id="srCode" class="sr-code">-</div>

    <div class="sr-price-bar">
        <span>Nilai Perolehan</span>
        <strong id="srPrice">Rp 0</strong>
    </div>

    <div class="sr-quick-meta">
        <div class="sr-qm-box">
            <span class="sr-qm-lbl"><i class="fa fa-user-o"></i> Pemegang Aset</span>
            <span id="srHolder" class="sr-qm-val">-</span>
        </div>
        <div class="sr-qm-box">
            <span class="sr-qm-lbl"><i class="fa fa-building-o"></i> Ruangan</span>
            <span id="srRoom" class="sr-qm-val">-</span>
        </div>
    </div>

    <div id="srPhotos" class="sr-photos" style="display:none;"></div>
    <div id="srRows" class="sr-rows"></div>

    <div class="sr-actions">
        <button type="button" id="btnScanAgain" class="sr-btn primary">
            <i class="fa fa-qrcode"></i> Scan Lagi
        </button>
        <a id="btnOpenCategory" href="<?= site_url('mobile/aset') ?>" class="sr-btn secondary">
            <i class="fa fa-folder-open-o"></i> Daftar KIB
        </a>
    </div>
</section>

<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
    (function($) {
        var csrfName = '<?= $this->security->get_csrf_token_name() ?>';
        var csrfHash = '<?= $this->security->get_csrf_hash() ?>';
        var html5QrCode = null;
        var isScanning = false;
        var isLookingUp = false;

        function esc(str) {
            return $('<div>').text(str == null ? '' : String(str)).html();
        }

        function stopCamera(cb) {
            if (html5QrCode && isScanning) {
                isScanning = false;
                html5QrCode.stop().then(function() {
                    if (cb) cb();
                }).catch(function() {
                    if (cb) cb();
                });
            } else if (cb) {
                cb();
            }
        }

        function startCamera() {
            if (typeof Html5Qrcode === 'undefined') {
                $('#scanStatusText').html('<i class="fa fa-exclamation-triangle" style="color:#fbbf24;"></i> Library scanner gagal dimuat. Gunakan pencarian manual di bawah.');
                return;
            }

            $('#scanResultCard').hide();
            $('#scanStage').show();
            $('#scanStatusText').html('<i class="fa fa-spinner fa-spin"></i> Mengaktifkan kamera...');

            if (!html5QrCode) {
                html5QrCode = new Html5Qrcode('qrReader');
            }

            stopCamera(function() {
                html5QrCode.start(
                    { facingMode: 'environment' },
                    {
                        fps: 10,
                        qrbox: function(w, h) {
                            var size = Math.min(w, h) * 0.72;
                            size = Math.max(180, Math.min(260, Math.floor(size)));
                            return { width: size, height: size };
                        }
                    },
                    function onScanSuccess(decodedText) {
                        if (isLookingUp) return;
                        if (navigator.vibrate) {
                            try { navigator.vibrate(80); } catch (e) {}
                        }
                        stopCamera(function() {
                            lookupCode(decodedText);
                        });
                    },
                    function onScanFailure() {
                        // Abaikan frame yang belum mendeteksi QR
                    }
                ).then(function() {
                    isScanning = true;
                    $('#scanStatusText').html('<i class="fa fa-camera" style="color:#34d399;"></i> Kamera aktif · Arahkan ke QR Code');
                }).catch(function(err) {
                    isScanning = false;
                    $('#scanStatusText').html('<i class="fa fa-exclamation-circle" style="color:#fbbf24;"></i> Izin kamera ditolak / tidak tersedia. Gunakan input manual di bawah.');
                });
            });
        }

        function renderResult(item) {
            var bastMap = {
                aktif:   { cls: 'ok',    txt: 'BAST: Aktif' },
                draft:   { cls: 'warn',  txt: 'BAST: Draft' },
                selesai: { cls: 'muted', txt: 'BAST: Selesai' },
                belum:   { cls: 'muted', txt: 'BAST: Belum' }
            };
            var bInfo = bastMap[item.bast_status] || bastMap.belum;

            var badges = '<span class="sr-pill">' + esc(item.kib + ' · ' + item.kategori) + '</span>'
                       + '<span class="sr-pill ' + bInfo.cls + '">' + bInfo.txt + '</span>';

            if (item.status_label === 1) {
                badges += '<span class="sr-pill ok"><i class="fa fa-tag"></i> Sudah Label</span>';
            } else if (item.status_label === 0) {
                badges += '<span class="sr-pill warn"><i class="fa fa-tag"></i> Belum Label</span>';
            }

            $('#srBadges').html(badges);
            $('#srTitle').text(item.name || '-');
            $('#srCode').text('Kode: ' + (item.code || '-') + ' · Tahun: ' + (item.tahun || '-'));
            $('#srPrice').text(item.nilai_fmt || 'Rp 0');
            $('#srHolder').text(item.pegawai_nama || 'Belum ditetapkan');
            $('#srRoom').text(item.ruangan_nama || 'Belum ditetapkan');
            $('#btnOpenCategory').attr('href', item.aset_url || '<?= site_url('mobile/aset') ?>');

            var photosHtml = '';
            if (item.img_barang) {
                photosHtml += '<a href="' + esc(item.img_barang) + '" target="_blank"><img src="' + esc(item.img_barang) + '" alt="Foto Barang" /></a>';
            }
            if (item.img_stnk) {
                photosHtml += '<a href="' + esc(item.img_stnk) + '" target="_blank"><img src="' + esc(item.img_stnk) + '" alt="Foto STNK" /></a>';
            }
            if (photosHtml) {
                $('#srPhotos').html(photosHtml).show();
            } else {
                $('#srPhotos').hide().empty();
            }

            var rowsHtml = '';
            var details = item.details || [];
            for (var i = 0; i < details.length; i++) {
                rowsHtml += '<div class="sr-row">'
                    + '<span class="sr-row-l">' + esc(details[i].label) + '</span>'
                    + '<span class="sr-row-v">' + esc(details[i].value) + '</span>'
                    + '</div>';
            }
            $('#srRows').html(rowsHtml);

            $('#scanStage').hide();
            $('#scanResultCard').show();
        }

        function lookupCode(code) {
            var q = String(code || '').trim();
            if (!q) return;

            isLookingUp = true;
            $('#scanStatusText').html('<i class="fa fa-spinner fa-spin"></i> Mencari data barang: ' + esc(q) + '...');

            var payload = { code: q };
            payload[csrfName] = csrfHash;

            $.ajax({
                url: '<?= site_url('mobile/findAsetByCode') ?>',
                type: 'POST',
                dataType: 'json',
                data: payload,
                success: function(res) {
                    isLookingUp = false;
                    if (res && res.success && res.item) {
                        renderResult(res.item);
                    } else {
                        var msg = (res && res.message) ? res.message : 'Data barang tidak ditemukan.';
                        if (typeof swal === 'function') {
                            swal({
                                title: 'Barang Tidak Ditemukan',
                                text: msg,
                                type: 'warning',
                                confirmButtonText: 'Scan Lagi',
                                confirmButtonColor: '#0b2d52'
                            }).then(function() {
                                startCamera();
                            });
                        } else {
                            alert(msg);
                            startCamera();
                        }
                    }
                },
                error: function() {
                    isLookingUp = false;
                    if (typeof swal === 'function') {
                        swal({
                            title: 'Error',
                            text: 'Gagal menghubungi server.',
                            type: 'error',
                            confirmButtonColor: '#0b2d52'
                        }).then(function() {
                            startCamera();
                        });
                    }
                }
            });
        }

        $('#btnToggleCam, #btnScanAgain').on('click', function() {
            startCamera();
        });

        $('#manualCodeForm').on('submit', function(e) {
            e.preventDefault();
            var val = $('#manualCodeInput').val().trim();
            if (!val) return;
            stopCamera(function() {
                lookupCode(val);
            });
        });

        // Otomatis mulai scan kamera saat halaman Cek QR dibuka
        $(document).ready(function() {
            startCamera();
        });
    })(jQuery);
</script>
