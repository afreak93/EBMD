<style>
    .kir-hero {
        background: linear-gradient(135deg, #07162b 0%, #3b0764 55%, #6d28d9 100%);
        color: #ffffff;
        border-radius: 20px;
        padding: 18px;
        margin-bottom: 14px;
        box-shadow: 0 10px 24px rgba(59, 7, 100, 0.24);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .kir-hero-add {
        background: #ffffff;
        color: #5b21b6;
        border: none;
        border-radius: 12px;
        padding: 10px 13px;
        font-family: inherit;
        font-size: 12.5px;
        font-weight: 800;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        flex-shrink: 0;
        box-shadow: 0 6px 14px rgba(0, 0, 0, 0.16);
    }

    .kf-group {
        margin-bottom: 11px;
    }

    .kf-group label {
        display: block;
        font-size: 11.5px;
        font-weight: 700;
        color: #475569;
        margin-bottom: 4px;
    }

    .kf-input {
        width: 100%;
        padding: 10px 12px;
        border-radius: 11px;
        border: 1.5px solid #cbd5e1;
        background: #f8fafc;
        font-family: inherit;
        font-size: 13.5px;
        color: #0f172a;
        outline: none;
    }

    .kf-input:focus {
        background: #ffffff;
        border-color: #7c3aed;
    }

    .kf-foto-box {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 12px;
        border: 1.5px dashed #cbd5e1;
        border-radius: 14px;
        background: #f8fafc;
    }

    .kf-foto-prev {
        width: 58px;
        height: 58px;
        border-radius: 13px;
        background: #f5f3ff;
        color: #7c3aed;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        overflow: hidden;
        flex-shrink: 0;
    }

    .kf-foto-prev img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .kf-foto-btn {
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #5b21b6;
        border-radius: 9px;
        padding: 6px 10px;
        font-family: inherit;
        font-size: 11.5px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .kf-submit {
        width: 100%;
        height: 46px;
        margin-top: 6px;
        border: none;
        border-radius: 13px;
        background: linear-gradient(135deg, #5b21b6, #7c3aed);
        color: #ffffff;
        font-family: inherit;
        font-size: 14px;
        font-weight: 800;
        cursor: pointer;
    }

    .kir-hero h2 {
        font-size: 18px;
        font-weight: 800;
        margin-top: 2px;
    }

    .kir-hero p {
        font-size: 12px;
        color: #e9d5ff;
        margin-top: 3px;
    }

    .kir-search-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 12px;
        margin-bottom: 14px;
        box-shadow: 0 3px 10px rgba(15, 23, 42, 0.03);
    }

    .ks-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }

    .ks-wrap .fa-search {
        position: absolute;
        left: 14px;
        color: #94a3b8;
        font-size: 14px;
    }

    .ks-input {
        width: 100%;
        height: 44px;
        padding: 0 36px 0 40px;
        border-radius: 12px;
        border: 1.5px solid #e2e8f0;
        background: #f8fafc;
        font-family: inherit;
        font-size: 14.5px;
        color: #0f172a;
        outline: none;
    }

    .ks-input:focus {
        background: #ffffff;
        border-color: #7c3aed;
    }

    .ks-clear {
        position: absolute;
        right: 8px;
        width: 26px;
        height: 26px;
        border-radius: 50%;
        border: none;
        background: #e2e8f0;
        color: #475569;
        display: none;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .ks-meta {
        margin-top: 9px;
        font-size: 11.5px;
        color: #64748b;
        font-weight: 600;
        display: flex;
        justify-content: space-between;
    }

    .kir-feed {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .kir-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-left: 4px solid #7c3aed;
        border-radius: 16px;
        padding: 13px 14px;
        box-shadow: 0 3px 10px rgba(15, 23, 42, 0.04);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        transition: transform 0.12s ease, border-color 0.15s ease;
    }

    .kir-card:active {
        transform: scale(0.985);
        border-color: #a78bfa;
    }

    .kc-left {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .kc-icon {
        width: 44px;
        height: 44px;
        border-radius: 13px;
        background: #f5f3ff;
        color: #7c3aed;
        font-size: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        overflow: hidden;
    }

    .kc-icon img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .kc-title {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.25;
    }

    .kc-sub {
        font-size: 11.5px;
        color: #64748b;
        margin-top: 2px;
    }

    .ks-state {
        margin-top: 14px;
        text-align: center;
        font-size: 13px;
        color: #64748b;
        padding: 16px;
        display: none;
    }

    .ks-more-btn {
        width: 100%;
        height: 46px;
        margin-top: 14px;
        border: 1.5px solid #cbd5e1;
        border-radius: 14px;
        background: #ffffff;
        color: #5b21b6;
        font-family: inherit;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        display: none;
    }

    /* Bottom Sheet Detail Ruangan & Daftar Barang KIR */
    .kd-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(7, 22, 43, 0.56);
        backdrop-filter: blur(3px);
        z-index: 90;
        display: none;
        align-items: flex-end;
        justify-content: center;
    }

    .kd-backdrop.open { display: flex; }

    .kd-sheet {
        width: 100%;
        max-width: 480px;
        max-height: 85vh;
        background: #ffffff;
        border-radius: 26px 26px 0 0;
        padding: 12px 20px calc(env(safe-area-inset-bottom, 14px) + 20px);
        overflow-y: auto;
        box-shadow: 0 -12px 36px rgba(0, 0, 0, 0.28);
    }

    .kd-handle {
        width: 42px;
        height: 5px;
        border-radius: 99px;
        background: #cbd5e1;
        margin: 0 auto 14px;
    }

    .kd-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
        padding-bottom: 12px;
        border-bottom: 1px solid #f1f5f9;
        margin-bottom: 12px;
    }

    .kd-head h3 {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
    }

    .kd-close {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        border: none;
        background: #f1f5f9;
        color: #475569;
        font-size: 18px;
        cursor: pointer;
        flex-shrink: 0;
    }

    .kd-info {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 10px 13px;
        font-size: 12.5px;
        color: #334155;
        margin-bottom: 14px;
        line-height: 1.5;
    }

    .kd-sec-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 8px;
    }

    .kd-sec-head h4 {
        font-size: 13.5px;
        font-weight: 800;
        color: #0f172a;
    }

    .kd-aset-item {
        display: block;
        text-decoration: none;
        color: #0f172a;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 13px;
        padding: 11px 12px;
        margin-bottom: 8px;
    }

    .kd-kib-tag {
        font-size: 10px;
        font-weight: 800;
        padding: 2px 7px;
        border-radius: 6px;
        background: #f5f3ff;
        color: #6d28d9;
        display: inline-block;
        margin-bottom: 4px;
    }
</style>

<section class="kir-hero">
    <div>
        <small style="font-size:11px; color:#ddd6fe; font-weight:700;">KARTU INVENTARIS RUANGAN (KIR)</small>
        <h2>Daftar Ruangan</h2>
        <p>Pilih ruangan dari master ruangan untuk melihat seluruh barang inventaris di dalamnya.</p>
    </div>
    <button type="button" id="btnAddRuangan" class="kir-hero-add"><i class="fa fa-plus"></i> Tambah</button>
</section>

<div class="kir-search-card">
    <div class="ks-wrap">
        <i class="fa fa-search"></i>
        <input type="text" id="kirSearch" class="ks-input" placeholder="Cari nama ruangan, penanggung jawab..." />
        <button type="button" id="kirClear" class="ks-clear" aria-label="Hapus">&times;</button>
    </div>
    <div class="ks-meta">
        <span>Menampilkan <strong id="kirLoaded">0</strong> dari <strong id="kirTotal">0</strong> ruangan</span>
        <span>Ketuk ruangan untuk lihat KIR</span>
    </div>
</div>

<div id="kirFeed" class="kir-feed"></div>
<div id="kirLoading" class="ks-state"><i class="fa fa-circle-o-notch fa-spin"></i> Memuat data ruangan...</div>
<button type="button" id="kirLoadMore" class="ks-more-btn"><i class="fa fa-chevron-down"></i> Muat 20 Ruangan Berikutnya</button>
<div id="kirEmpty" class="ks-state"><i class="fa fa-building-o" style="font-size:22px; display:block; margin-bottom:6px;"></i> Data ruangan tidak ditemukan.</div>
<div id="kirEnd" class="ks-state"><i class="fa fa-check-circle" style="color:#10b981;"></i> Seluruh ruangan telah ditampilkan.</div>

<!-- BOTTOM SHEET TAMBAH RUANGAN -->
<div id="kirFormSheet" class="kd-backdrop" role="dialog" aria-modal="true">
    <div class="kd-sheet">
        <div class="kd-handle"></div>
        <div class="kd-head">
            <div>
                <h3>Tambah Ruangan</h3>
                <div style="font-size:11.5px; color:#64748b; margin-top:2px;">Data akan disimpan ke master ruangan</div>
            </div>
            <button type="button" id="kfClose" class="kd-close" aria-label="Tutup">&times;</button>
        </div>

        <form id="kirForm" enctype="multipart/form-data">
            <div class="kf-group">
                <label>Foto Ruangan (Opsional)</label>
                <div class="kf-foto-box">
                    <div id="kfFotoPrev" class="kf-foto-prev"><i class="fa fa-building-o"></i></div>
                    <div style="flex:1;">
                        <div style="display:flex; flex-wrap:wrap; gap:6px;">
                            <button type="button" id="kfBtnKamera" class="kf-foto-btn"><i class="fa fa-camera"></i> Kamera</button>
                            <button type="button" id="kfBtnGaleri" class="kf-foto-btn"><i class="fa fa-picture-o"></i> Galeri</button>
                        </div>
                        <div id="kfFotoName" style="font-size:11px; color:#64748b; margin-top:5px;">Belum ada foto dipilih</div>
                    </div>
                </div>
                <input type="file" id="kfFotoKamera" accept="image/*" capture="environment" style="display:none;" />
                <input type="file" id="kfFotoGaleri" accept="image/*" style="display:none;" />
            </div>

            <div class="kf-group">
                <label for="kfNama">Nama Ruangan *</label>
                <input type="text" id="kfNama" name="nama_ruangan" class="kf-input" placeholder="Contoh: Ruang Rapat Utama" required />
            </div>

            <?php if (!empty($is_super_admin) && !empty($lokasi_list)): ?>
                <div class="kf-group">
                    <label for="kfLokasi">Lokasi / OPD</label>
                    <select id="kfLokasi" name="master_lokasi_id" class="kf-input">
                        <?php foreach ($lokasi_list as $lok): ?>
                            <option value="<?= htmlspecialchars($lok->id_master_lokasi, ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars($lok->nama_lokasi, ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php else: ?>
                <input type="hidden" id="kfLokasi" name="master_lokasi_id" value="<?= htmlspecialchars($wilayah_id ?? '1', ENT_QUOTES, 'UTF-8') ?>" />
            <?php endif; ?>

            <div class="kf-group">
                <label for="kfPj">Penanggung Jawab</label>
                <select id="kfPj" name="penanggung_jawab" class="kf-input">
                    <option value="">-- Pilih Penanggung Jawab --</option>
                    <?php if (!empty($pegawai_list)): foreach ($pegawai_list as $peg): ?>
                        <option value="<?= htmlspecialchars($peg->id_pegawai, ENT_QUOTES, 'UTF-8') ?>">
                            <?= htmlspecialchars($peg->nama_pegawai . (!empty($peg->nip) ? ' (' . $peg->nip . ')' : ''), ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; endif; ?>
                </select>
            </div>

            <div class="kf-group">
                <label for="kfKet">Keterangan</label>
                <textarea id="kfKet" name="keterangan" class="kf-input" rows="2" placeholder="Lantai, gedung, atau catatan ruangan..."></textarea>
            </div>

            <button type="submit" id="kfSubmit" class="kf-submit"><i class="fa fa-save"></i> Simpan Ruangan</button>
        </form>
    </div>
</div>

<!-- BOTTOM SHEET DETAIL RUANGAN & BARANG KIR -->
<div id="kirDetailSheet" class="kd-backdrop" role="dialog" aria-modal="true">
    <div class="kd-sheet">
        <div class="kd-handle"></div>
        <div class="kd-head">
            <div>
                <h3 id="kdTitle">-</h3>
                <div id="kdLoc" style="font-size:11.5px; color:#64748b; margin-top:2px;">-</div>
            </div>
            <button type="button" id="kdClose" class="kd-close" aria-label="Tutup">&times;</button>
        </div>

        <div id="kdInfo" class="kd-info"></div>

        <div class="kd-sec-head">
            <h4><i class="fa fa-cubes" style="color:#7c3aed;"></i> Inventaris Ruangan (<span id="kdAsetCount">0</span>)</h4>
            <span id="kdAsetTotal" style="font-size:11.5px; font-weight:800; color:#6d28d9;">Rp 0</span>
        </div>
        <div id="kdAsetList"></div>
    </div>
</div>

<script>
    (function($) {
        var csrfName = '<?= $this->security->get_csrf_token_name() ?>';
        var csrfHash = '<?= $this->security->get_csrf_hash() ?>';
        var start = 0;
        var length = 20;
        var total = 0;
        var loading = false;
        var hasMore = true;
        var searchQuery = '';
        var searchTimer = null;
        var kirCache = [];

        function esc(str) {
            return $('<div>').text(str == null ? '' : String(str)).html();
        }

        function openKirDetail(idx) {
            var r = kirCache[idx];
            if (!r) return;

            $('#kdTitle').text(r.nama_ruangan || '-');
            $('#kdLoc').text(r.lokasi_nama || '-');
            $('#kdInfo').html(
                '<div><strong>Penanggung Jawab:</strong> ' + esc(r.pj_nama) + '</div>'
                + (r.keterangan ? '<div><strong>Keterangan:</strong> ' + esc(r.keterangan) + '</div>' : '')
            );

            $('#kdAsetCount').text('...');
            $('#kdAsetTotal').text('');
            $('#kdAsetList').html('<div style="padding:14px; text-align:center; font-size:12px; color:#64748b;"><i class="fa fa-spinner fa-spin"></i> Memuat barang di ruangan ini...</div>');
            $('#kirDetailSheet').addClass('open');

            var payload = { ruangan_id: r.id_master_ruangan };
            payload[csrfName] = csrfHash;
            $.ajax({
                url: '<?= site_url('mobile/getKirAset') ?>',
                type: 'POST',
                dataType: 'json',
                data: payload,
                success: function(res) {
                    var list = (res && res.items) ? res.items : [];
                    $('#kdAsetCount').text(res ? (res.total_items || 0) : 0);
                    $('#kdAsetTotal').text(res ? (res.total_nilai_fmt || 'Rp 0') : 'Rp 0');

                    if (list.length === 0) {
                        $('#kdAsetList').html('<div style="padding:14px; text-align:center; font-size:12.5px; color:#94a3b8; background:#f8fafc; border:1px dashed #cbd5e1; border-radius:12px;">Belum ada barang inventaris yang terdaftar di ruangan ini.</div>');
                        return;
                    }

                    var html = '';
                    for (var i = 0; i < list.length; i++) {
                        var a = list[i];
                        html += '<a href="' + esc(a.aset_url) + '" class="kd-aset-item">'
                            + '<span class="kd-kib-tag">' + esc(a.kib + ' · ' + a.kategori) + '</span>'
                            + '<div style="font-size:13px; font-weight:800; color:#0f172a;">' + esc(a.name) + '</div>'
                            + '<div style="font-size:11.5px; color:#64748b; margin-top:2px;">Kode: ' + esc(a.code) + ' · Thn ' + esc(a.tahun) + '</div>'
                            + '<div style="font-size:11.5px; color:#1d4ed8; margin-top:2px;"><i class="fa fa-user-o"></i> ' + esc(a.pegawai_nama) + '</div>'
                            + '<div style="font-size:12px; font-weight:800; color:#0b2d52; margin-top:4px;">' + esc(a.nilai_fmt) + '</div>'
                        + '</a>';
                    }
                    $('#kdAsetList').html(html);
                },
                error: function() {
                    $('#kdAsetList').html('<div style="padding:12px; text-align:center; font-size:12px; color:#dc2626;">Gagal memuat daftar barang ruangan.</div>');
                }
            });
        }

        $('#kdClose').on('click', function() { $('#kirDetailSheet').removeClass('open'); });
        $('#kirDetailSheet').on('click', function(e) {
            if (e.target === this) $(this).removeClass('open');
        });

        var selectedFotoFile = null;

        function resetKirForm() {
            $('#kirForm')[0].reset();
            selectedFotoFile = null;
            $('#kfFotoKamera').val('');
            $('#kfFotoGaleri').val('');
            $('#kfFotoPrev').html('<i class="fa fa-building-o"></i>');
            $('#kfFotoName').text('Belum ada foto dipilih');
        }

        function handleKirFotoSelect(file) {
            if (!file) return;
            selectedFotoFile = file;
            $('#kfFotoName').text(file.name || 'Foto dipilih');
            if (window.FileReader) {
                var reader = new FileReader();
                reader.onload = function(ev) {
                    $('#kfFotoPrev').html('<img src="' + ev.target.result + '" alt="Preview" />');
                };
                reader.readAsDataURL(file);
            }
        }

        $('#btnAddRuangan').on('click', function() {
            resetKirForm();
            $('#kirFormSheet').addClass('open');
        });

        $('#kfClose').on('click', function() { $('#kirFormSheet').removeClass('open'); });
        $('#kirFormSheet').on('click', function(e) {
            if (e.target === this) $(this).removeClass('open');
        });

        $('#kfBtnKamera').on('click', function() { $('#kfFotoKamera').trigger('click'); });
        $('#kfBtnGaleri').on('click', function() { $('#kfFotoGaleri').trigger('click'); });

        $('#kfFotoKamera').on('change', function() {
            if (this.files && this.files[0]) handleKirFotoSelect(this.files[0]);
        });
        $('#kfFotoGaleri').on('change', function() {
            if (this.files && this.files[0]) handleKirFotoSelect(this.files[0]);
        });

        $('#kirForm').on('submit', function(e) {
            e.preventDefault();
            var nama = $.trim($('#kfNama').val());
            if (!nama) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Nama ruangan wajib diisi.' });
                } else {
                    alert('Nama ruangan wajib diisi.');
                }
                return;
            }

            var fd = new FormData();
            fd.append(csrfName, csrfHash);
            fd.append('nama_ruangan', nama);
            fd.append('master_lokasi_id', $('#kfLokasi').val() || '');
            fd.append('penanggung_jawab', $('#kfPj').val() || '');
            fd.append('keterangan', $.trim($('#kfKet').val()));
            if (selectedFotoFile) {
                fd.append('foto_ruangan', selectedFotoFile);
            }

            var $btn = $('#kfSubmit');
            $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Menyimpan...');

            $.ajax({
                url: '<?= site_url('mobile/saveKirRuangan') ?>',
                type: 'POST',
                data: fd,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(res) {
                    $btn.prop('disabled', false).html('<i class="fa fa-save"></i> Simpan Ruangan');
                    if (res && res.success) {
                        $('#kirFormSheet').removeClass('open');
                        fetchKir(true);
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message || 'Ruangan berhasil ditambahkan.', timer: 1600, showConfirmButton: false });
                        }
                    } else {
                        var errMsg = (res && res.message) ? res.message : 'Gagal menyimpan ruangan.';
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({ icon: 'error', title: 'Gagal', text: errMsg });
                        } else {
                            alert(errMsg);
                        }
                    }
                },
                error: function() {
                    $btn.prop('disabled', false).html('<i class="fa fa-save"></i> Simpan Ruangan');
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({ icon: 'error', title: 'Error', text: 'Terjadi kesalahan saat menyimpan ruangan.' });
                    } else {
                        alert('Terjadi kesalahan saat menyimpan ruangan.');
                    }
                }
            });
        });

        function fetchKir(reset) {
            if (reset) {
                start = 0;
                hasMore = true;
                kirCache = [];
                $('#kirFeed').empty();
                $('#kirEmpty, #kirEnd, #kirLoadMore').hide();
            }
            if (loading || !hasMore) return;

            loading = true;
            $('#kirLoading').show();
            $('#kirLoadMore').hide();

            var payload = {
                start: start,
                length: length,
                fsearch: searchQuery
            };
            payload[csrfName] = csrfHash;

            $.ajax({
                url: '<?= site_url('mobile/getKirFeed') ?>',
                type: 'POST',
                dataType: 'json',
                data: payload,
                success: function(res) {
                    loading = false;
                    $('#kirLoading').hide();

                    var items = (res && res.items) ? res.items : [];
                    total = (res && res.total !== undefined) ? parseInt(res.total, 10) : 0;
                    $('#kirTotal').text(total);

                    if (items.length === 0) {
                        hasMore = false;
                        if (start === 0) $('#kirEmpty').show(); else $('#kirEnd').show();
                        $('#kirLoaded').text($('#kirFeed .kir-card').length);
                        return;
                    }

                    var html = '';
                    for (var i = 0; i < items.length; i++) {
                        var r = items[i];
                        var idx = kirCache.push(r) - 1;
                        var iconHtml = r.foto_url
                            ? '<img src="' + esc(r.foto_url) + '" alt="Ruangan" />'
                            : '<i class="fa fa-building-o"></i>';

                        html += '<article class="kir-card" data-idx="' + idx + '">'
                            + '<div class="kc-left">'
                                + '<div class="kc-icon">' + iconHtml + '</div>'
                                + '<div style="min-width:0;">'
                                    + '<div class="kc-title">' + esc(r.nama_ruangan) + '</div>'
                                    + '<div class="kc-sub"><i class="fa fa-user-o"></i> PJ: ' + esc(r.pj_nama) + '</div>'
                                    + (r.keterangan ? '<div class="kc-sub">' + esc(r.keterangan) + '</div>' : '')
                                + '</div>'
                            + '</div>'
                            + '<i class="fa fa-angle-right" style="color:#94a3b8; font-size:17px; flex-shrink:0;"></i>'
                        + '</article>';
                    }

                    $('#kirFeed').append(html);
                    start += items.length;
                    var loaded = $('#kirFeed .kir-card').length;
                    $('#kirLoaded').text(loaded);

                    if (loaded >= total || items.length < length) {
                        hasMore = false;
                        $('#kirEnd').show();
                    } else {
                        $('#kirLoadMore').show();
                    }
                },
                error: function() {
                    loading = false;
                    hasMore = false;
                    $('#kirLoading').hide();
                    $('#kirLoadMore').show().text('Gagal memuat. Ketuk untuk coba lagi');
                }
            });
        }

        fetchKir(true);

        $('#kirFeed').on('click', '.kir-card', function() {
            openKirDetail(parseInt($(this).data('idx'), 10));
        });

        $('#kirLoadMore').on('click', function() {
            hasMore = true;
            fetchKir(false);
        });

        $('#kirSearch').on('input', function() {
            var val = $(this).val().trim();
            $('#kirClear').css('display', val.length ? 'flex' : 'none');
            clearTimeout(searchTimer);
            searchTimer = setTimeout(function() {
                searchQuery = val;
                fetchKir(true);
            }, 350);
        });

        $('#kirClear').on('click', function() {
            $('#kirSearch').val('');
            $(this).hide();
            searchQuery = '';
            fetchKir(true);
        });
    })(jQuery);
</script>
