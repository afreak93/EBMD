<style>
    .peg-hero {
        background: linear-gradient(135deg, #07162b 0%, #0d2c54 55%, #0284c7 100%);
        color: #ffffff;
        border-radius: 20px;
        padding: 18px;
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        box-shadow: 0 10px 24px rgba(7, 22, 43, 0.22);
    }

    .peg-hero h2 {
        font-size: 18px;
        font-weight: 800;
        margin-top: 2px;
    }

    .peg-hero p {
        font-size: 12px;
        color: #bae6fd;
        margin-top: 2px;
    }

    .btn-add-peg {
        border: none;
        border-radius: 12px;
        background: #ffffff;
        color: #0b2d52;
        font-family: inherit;
        font-size: 12.5px;
        font-weight: 800;
        padding: 10px 14px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        flex-shrink: 0;
        box-shadow: 0 6px 14px rgba(0, 0, 0, 0.18);
    }

    .peg-filter-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 12px;
        margin-bottom: 14px;
        box-shadow: 0 3px 10px rgba(15, 23, 42, 0.03);
    }

    .pf-search-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }

    .pf-search-wrap .fa-search {
        position: absolute;
        left: 14px;
        color: #94a3b8;
        font-size: 14px;
    }

    .pf-search-input {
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

    .pf-search-input:focus {
        background: #ffffff;
        border-color: #0284c7;
    }

    .pf-clear {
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

    .pf-tabs {
        display: flex;
        gap: 8px;
        margin-top: 11px;
    }

    .pf-tab {
        border: 1.5px solid #e2e8f0;
        background: #f8fafc;
        color: #475569;
        padding: 6px 13px;
        border-radius: 999px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .pf-tab.active {
        background: #0b2d52;
        border-color: #0b2d52;
        color: #ffffff;
    }

    .pf-meta {
        margin-top: 10px;
        font-size: 11.5px;
        color: #64748b;
        font-weight: 600;
        display: flex;
        justify-content: space-between;
    }

    .peg-feed {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .peg-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-left: 4px solid #10b981;
        border-radius: 16px;
        padding: 12px 14px;
        box-shadow: 0 3px 10px rgba(15, 23, 42, 0.04);
        cursor: pointer;
        transition: transform 0.12s ease, border-color 0.15s ease;
    }

    .peg-card:active {
        transform: scale(0.985);
        border-color: #38bdf8;
    }

    .peg-card.nonaktif {
        border-left-color: #94a3b8;
        opacity: 0.85;
    }

    .pc-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .pc-left {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .pc-avatar {
        width: 46px;
        height: 46px;
        border-radius: 14px;
        background: #eff6ff;
        color: #1d4ed8;
        font-size: 16px;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        overflow: hidden;
        border: 1px solid #dbeafe;
    }

    .pc-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .pc-right {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
    }

    /* Detail Profil + Aset Dipegang */
    .pd-header-card {
        display: flex;
        align-items: center;
        gap: 13px;
        margin-bottom: 14px;
    }

    .pd-avatar-lg {
        width: 58px;
        height: 58px;
        border-radius: 16px;
        background: linear-gradient(135deg, #0b2d52, #0284c7);
        color: #ffffff;
        font-size: 22px;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        flex-shrink: 0;
    }

    .pd-avatar-lg img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .pd-rows {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 4px 13px;
        margin-bottom: 14px;
    }

    .pd-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 9px 0;
        border-bottom: 1px solid #e2e8f0;
        font-size: 12.5px;
    }

    .pd-row:last-child { border-bottom: none; }
    .pd-row-l { color: #64748b; font-weight: 600; flex-shrink: 0; }
    .pd-row-v { color: #0f172a; font-weight: 700; text-align: right; word-break: break-word; }

    .pd-aset-sec-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin: 14px 0 8px;
    }

    .pd-aset-sec-head h4 {
        font-size: 13.5px;
        font-weight: 800;
        color: #0f172a;
    }

    .pd-aset-total {
        font-size: 11.5px;
        font-weight: 800;
        color: #0284c7;
    }

    .pd-aset-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .pd-aset-item {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 13px;
        padding: 11px 12px;
        text-decoration: none;
        color: #0f172a;
        display: block;
    }

    .pd-aset-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
        margin-bottom: 4px;
    }

    .pd-kib-tag {
        font-size: 10px;
        font-weight: 800;
        padding: 2px 7px;
        border-radius: 6px;
        background: #eff6ff;
        color: #1d4ed8;
    }

    .pd-bast-tag {
        font-size: 10px;
        font-weight: 800;
        padding: 2px 7px;
        border-radius: 999px;
    }

    .pd-bast-tag.aktif { background: #dcfce7; color: #15803d; }
    .pd-bast-tag.draft { background: #fef3c7; color: #b45309; }
    .pd-bast-tag.selesai { background: #e2e8f0; color: #475569; }
    .pd-bast-tag.belum { background: #f1f5f9; color: #94a3b8; }

    .peg-card.nonaktif .pc-avatar {
        background: #f1f5f9;
        color: #64748b;
    }

    .pc-name {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.25;
    }

    .pc-nip {
        font-size: 11.5px;
        color: #64748b;
        margin-top: 2px;
    }

    .pc-badge {
        font-size: 10px;
        font-weight: 800;
        padding: 3px 8px;
        border-radius: 999px;
        text-transform: uppercase;
        flex-shrink: 0;
    }

    .pc-badge.aktif { background: #dcfce7; color: #15803d; }
    .pc-badge.nonaktif { background: #fee2e2; color: #b91c1c; }

    .pc-info {
        margin-top: 8px;
        font-size: 12px;
        color: #475569;
        line-height: 1.45;
    }

    .pc-actions {
        margin-top: 11px;
        padding-top: 10px;
        border-top: 1px dashed #e2e8f0;
        display: flex;
        gap: 8px;
    }

    .pc-btn {
        flex: 1;
        height: 36px;
        border-radius: 10px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
    }

    .pc-btn.edit {
        border: 1.5px solid #cbd5e1;
        background: #ffffff;
        color: #0b2d52;
    }

    .pc-btn.deact {
        border: 1.5px solid #fecaca;
        background: #fef2f2;
        color: #dc2626;
    }

    .pc-btn.act {
        border: 1.5px solid #a7f3d0;
        background: #ecfdf5;
        color: #059669;
    }

    .pf-state {
        margin-top: 14px;
        text-align: center;
        font-size: 13px;
        color: #64748b;
        padding: 16px;
        display: none;
    }

    .pf-more-btn {
        width: 100%;
        height: 46px;
        margin-top: 14px;
        border: 1.5px solid #cbd5e1;
        border-radius: 14px;
        background: #ffffff;
        color: #0b2d52;
        font-family: inherit;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        display: none;
    }

    /* Bottom Sheet Form Pegawai */
    .ps-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(7, 22, 43, 0.56);
        backdrop-filter: blur(3px);
        z-index: 90;
        display: none;
        align-items: flex-end;
        justify-content: center;
    }

    .ps-backdrop.open { display: flex; }

    .ps-sheet {
        width: 100%;
        max-width: 480px;
        max-height: 86vh;
        background: #ffffff;
        border-radius: 26px 26px 0 0;
        padding: 12px 20px calc(env(safe-area-inset-bottom, 14px) + 20px);
        overflow-y: auto;
        box-shadow: 0 -12px 36px rgba(0, 0, 0, 0.28);
    }

    .ps-handle {
        width: 42px;
        height: 5px;
        border-radius: 99px;
        background: #cbd5e1;
        margin: 0 auto 14px;
    }

    .ps-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-bottom: 12px;
        border-bottom: 1px solid #f1f5f9;
        margin-bottom: 14px;
    }

    .ps-head h3 {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
    }

    .ps-close {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        border: none;
        background: #f1f5f9;
        color: #475569;
        font-size: 18px;
        cursor: pointer;
    }

    .ps-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }

    .ps-field {
        margin-bottom: 10px;
    }

    .ps-field.full {
        grid-column: 1 / -1;
    }

    .ps-field label {
        display: block;
        font-size: 11.5px;
        font-weight: 700;
        color: #475569;
        margin-bottom: 4px;
    }

    .ps-input {
        width: 100%;
        height: 44px;
        padding: 0 12px;
        border-radius: 11px;
        border: 1.5px solid #cbd5e1;
        background: #f8fafc;
        font-family: inherit;
        font-size: 14.5px;
        color: #0f172a;
        outline: none;
    }

    .ps-input:focus {
        background: #ffffff;
        border-color: #0284c7;
    }

    textarea.ps-input {
        height: 70px;
        padding: 8px 12px;
        resize: vertical;
    }

    .ps-actions {
        margin-top: 14px;
        display: flex;
        gap: 8px;
    }

    .ps-cancel {
        flex: 0.4;
        height: 46px;
        border-radius: 12px;
        border: 1.5px solid #cbd5e1;
        background: #ffffff;
        color: #475569;
        font-family: inherit;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
    }

    .ps-save {
        flex: 0.6;
        height: 46px;
        border-radius: 12px;
        border: none;
        background: linear-gradient(135deg, #0b2d52 0%, #0284c7 100%);
        color: #ffffff;
        font-family: inherit;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
    }
</style>

<section class="peg-hero">
    <div>
        <small style="font-size:11px; color:#bae6fd; font-weight:700;">KELOLA DATA SDM</small>
        <h2>Data Pegawai</h2>
        <p>Tambah, ubah, atau nonaktifkan pegawai</p>
    </div>
    <button type="button" id="btnOpenAddPeg" class="btn-add-peg">
        <i class="fa fa-plus"></i> Tambah
    </button>
</section>

<div class="peg-filter-card">
    <div class="pf-search-wrap">
        <i class="fa fa-search"></i>
        <input type="text" id="pfSearch" class="pf-search-input" placeholder="Cari nama pegawai, NIP, jabatan..." />
        <button type="button" id="pfClear" class="pf-clear" aria-label="Hapus">&times;</button>
    </div>

    <div class="pf-tabs">
        <button type="button" class="pf-tab active" data-status="">Semua</button>
        <button type="button" class="pf-tab" data-status="1">Aktif</button>
        <button type="button" class="pf-tab" data-status="0">Nonaktif</button>
    </div>

    <div class="pf-meta">
        <span>Menampilkan <strong id="pfLoaded">0</strong> dari <strong id="pfTotal">0</strong> pegawai</span>
        <span>Master Pegawai</span>
    </div>
</div>

<div id="pfFeed" class="peg-feed"></div>
<div id="pfLoading" class="pf-state"><i class="fa fa-circle-o-notch fa-spin"></i> Memuat data pegawai...</div>
<button type="button" id="pfLoadMore" class="pf-more-btn"><i class="fa fa-chevron-down"></i> Muat 20 Pegawai Berikutnya</button>
<div id="pfEmpty" class="pf-state"><i class="fa fa-users" style="font-size:22px; display:block; margin-bottom:6px;"></i> Data pegawai tidak ditemukan.</div>
<div id="pfEnd" class="pf-state"><i class="fa fa-check-circle" style="color:#10b981;"></i> Seluruh data pegawai telah ditampilkan.</div>

<!-- BOTTOM SHEET DETAIL PROFIL PEGAWAI + ASET YANG DIPEGANG -->
<div id="pegDetailSheet" class="ps-backdrop" role="dialog" aria-modal="true">
    <div class="ps-sheet">
        <div class="ps-handle"></div>
        <div class="ps-head">
            <h3>Detail Profil Pegawai</h3>
            <button type="button" id="pdClose" class="ps-close" aria-label="Tutup">&times;</button>
        </div>

        <div class="pd-header-card">
            <div id="pdAvatar" class="pd-avatar-lg">P</div>
            <div style="min-width:0; flex:1;">
                <div style="display:flex; align-items:center; gap:6px; flex-wrap:wrap;">
                    <strong id="pdName" style="font-size:15.5px; color:#0f172a;">-</strong>
                    <span id="pdStatusBadge" class="pc-badge aktif">Aktif</span>
                </div>
                <div id="pdNip" style="font-size:12px; color:#64748b; margin-top:2px;">NIP: -</div>
            </div>
        </div>

        <div class="pc-actions" style="margin-top:0; margin-bottom:14px; padding-top:0; border-top:none;">
            <button type="button" id="pdBtnEdit" class="pc-btn edit"><i class="fa fa-pencil"></i> Ubah Profil</button>
            <button type="button" id="pdBtnToggle" class="pc-btn deact"><i class="fa fa-ban"></i> Nonaktifkan</button>
        </div>

        <div id="pdProfileRows" class="pd-rows"></div>

        <div class="pd-aset-sec-head">
            <h4><i class="fa fa-cubes" style="color:#0284c7;"></i> Aset yang Dipegang (<span id="pdAsetCount">0</span>)</h4>
            <span id="pdAsetTotal" class="pd-aset-total">Rp 0</span>
        </div>
        <div id="pdAsetList" class="pd-aset-list"></div>
    </div>
</div>

<!-- BOTTOM SHEET TAMBAH / UBAH PEGAWAI -->
<div id="pegFormSheet" class="ps-backdrop" role="dialog" aria-modal="true">
    <div class="ps-sheet">
        <div class="ps-handle"></div>
        <div class="ps-head">
            <h3 id="psTitle">Tambah Pegawai</h3>
            <button type="button" id="psClose" class="ps-close" aria-label="Tutup">&times;</button>
        </div>

        <form id="pegMobileForm" enctype="multipart/form-data">
            <input type="hidden" id="pm_id" name="id_pegawai" value="" />

            <!-- Foto Pegawai -->
            <div style="display:flex; align-items:center; gap:14px; margin-bottom:14px; padding:10px 12px; border-radius:14px; background:#f8fafc; border:1px solid #e2e8f0;">
                <div id="pmFotoPreview" class="pd-avatar-lg" style="width:56px; height:56px; border-radius:14px; font-size:20px;">
                    <i class="fa fa-user"></i>
                </div>
                <div style="flex:1; min-width:0;">
                    <div style="font-size:12px; font-weight:800; color:#0f172a;">Foto Pegawai</div>
                    <div style="font-size:11px; color:#64748b; margin-top:2px;">JPG / PNG / WEBP (opsional)</div>
                    <div style="display:flex; gap:6px; margin-top:7px;">
                        <button type="button" id="btnPickPegCam" style="flex:1; border:none; border-radius:9px; padding:7px 8px; background:#0b2d52; color:#fff; font-family:inherit; font-size:11.5px; font-weight:700; cursor:pointer; display:inline-flex; align-items:center; justify-content:center; gap:5px;">
                            <i class="fa fa-camera"></i> Kamera
                        </button>
                        <button type="button" id="btnPickPegGal" style="flex:1; border:1.5px solid #cbd5e1; border-radius:9px; padding:7px 8px; background:#fff; color:#0b2d52; font-family:inherit; font-size:11.5px; font-weight:700; cursor:pointer; display:inline-flex; align-items:center; justify-content:center; gap:5px;">
                            <i class="fa fa-image"></i> Galeri
                        </button>
                    </div>
                    <input type="file" id="pm_foto_cam" accept="image/*" capture="environment" style="display:none;" />
                    <input type="file" id="pm_foto_gal" accept="image/*" style="display:none;" />
                </div>
            </div>

            <div class="ps-grid">
                <div class="ps-field full">
                    <label for="pm_nama">Nama Pegawai *</label>
                    <input type="text" id="pm_nama" name="nama_pegawai" class="ps-input" placeholder="Nama lengkap & gelar" required />
                </div>
                <div class="ps-field full">
                    <label for="pm_nip">NIP</label>
                    <input type="text" id="pm_nip" name="nip" class="ps-input" placeholder="Nomor Induk Pegawai" />
                </div>
                <div class="ps-field">
                    <label for="pm_pangkat">Pangkat</label>
                    <input type="text" id="pm_pangkat" name="pangkat" class="ps-input" placeholder="Mis. Penata" />
                </div>
                <div class="ps-field">
                    <label for="pm_gol">Gol / Ruang</label>
                    <input type="text" id="pm_gol" name="gol_ruang" class="ps-input" placeholder="Mis. III/c" />
                </div>
                <div class="ps-field full">
                    <label for="pm_jabatan">Jabatan</label>
                    <input type="text" id="pm_jabatan" name="jabatan" class="ps-input" placeholder="Jabatan pegawai" />
                </div>
                <div class="ps-field full">
                    <label for="pm_telp">No. Telepon / WhatsApp</label>
                    <input type="tel" id="pm_telp" name="telepon" class="ps-input" placeholder="Contoh: 628123456789" />
                </div>
                <div class="ps-field full">
                    <label for="pm_alamat">Alamat</label>
                    <textarea id="pm_alamat" name="alamat" class="ps-input" placeholder="Alamat tempat tinggal"></textarea>
                </div>
            </div>
            <div class="ps-actions">
                <button type="button" id="psCancel" class="ps-cancel">Batal</button>
                <button type="submit" id="psSaveBtn" class="ps-save"><i class="fa fa-save"></i> Simpan</button>
            </div>
        </form>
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
        var statusFilter = '';
        var searchQuery = '';
        var searchTimer = null;
        var pegCache = [];
        var activeDetailIdx = -1;

        function esc(str) {
            return $('<div>').text(str == null ? '' : String(str)).html();
        }

        function openDetailSheet(idx) {
            var p = pegCache[idx];
            if (!p) return;
            activeDetailIdx = idx;

            var isAktif = parseInt(p.status_aktif, 10) === 1;
            var init = (p.nama_pegawai || 'P').trim().charAt(0).toUpperCase();

            if (p.foto_url) {
                $('#pdAvatar').html('<img src="' + esc(p.foto_url) + '" alt="Foto" />');
            } else {
                $('#pdAvatar').text(init);
            }

            $('#pdName').text(p.nama_pegawai || '-');
            $('#pdNip').text('NIP: ' + (p.nip || '-'));
            $('#pdStatusBadge')
                .removeClass('aktif nonaktif')
                .addClass(isAktif ? 'aktif' : 'nonaktif')
                .text(isAktif ? 'Aktif' : 'Nonaktif');

            if (isAktif) {
                $('#pdBtnToggle').removeClass('act').addClass('deact').html('<i class="fa fa-ban"></i> Nonaktifkan');
            } else {
                $('#pdBtnToggle').removeClass('deact').addClass('act').html('<i class="fa fa-check"></i> Aktifkan');
            }

            var pangkatGol = [p.pangkat, p.gol_ruang].filter(Boolean).join(' · ');
            var rows = [
                { l: 'Pangkat / Gol', v: pangkatGol || '-' },
                { l: 'Jabatan',       v: p.jabatan || '-' },
                { l: 'Telepon / WA',  v: p.telepon || '-' },
                { l: 'Alamat',        v: p.alamat || '-' }
            ];
            var rHtml = '';
            for (var i = 0; i < rows.length; i++) {
                rHtml += '<div class="pd-row"><span class="pd-row-l">' + rows[i].l + '</span><span class="pd-row-v">' + esc(rows[i].v) + '</span></div>';
            }
            $('#pdProfileRows').html(rHtml);

            $('#pdAsetCount').text('...');
            $('#pdAsetTotal').text('');
            $('#pdAsetList').html('<div style="padding:14px; text-align:center; font-size:12px; color:#64748b;"><i class="fa fa-spinner fa-spin"></i> Memuat data aset yang dipegang...</div>');
            $('#pegDetailSheet').addClass('open');

            var payload = { id_pegawai: p.id_pegawai };
            payload[csrfName] = csrfHash;
            $.ajax({
                url: '<?= site_url('mobile/getPegawaiAset') ?>',
                type: 'POST',
                dataType: 'json',
                data: payload,
                success: function(res) {
                    var list = (res && res.items) ? res.items : [];
                    $('#pdAsetCount').text(res ? (res.total_items || 0) : 0);
                    $('#pdAsetTotal').text(res ? (res.total_nilai_fmt || 'Rp 0') : 'Rp 0');

                    if (list.length === 0) {
                        $('#pdAsetList').html('<div style="padding:14px; text-align:center; font-size:12.5px; color:#94a3b8; background:#f8fafc; border:1px dashed #cbd5e1; border-radius:12px;">Belum ada aset BMD yang tercatat dipegang pegawai ini.</div>');
                        return;
                    }

                    var bastLbl = { aktif: 'BAST: Aktif', draft: 'BAST: Draft', selesai: 'BAST: Selesai', belum: 'BAST: Belum' };
                    var aHtml = '';
                    for (var j = 0; j < list.length; j++) {
                        var a = list[j];
                        var bst = a.bast_status || 'belum';
                        aHtml += '<a href="' + esc(a.aset_url) + '" class="pd-aset-item">'
                            + '<div class="pd-aset-top">'
                                + '<span class="pd-kib-tag">' + esc(a.kib + ' · ' + a.kategori) + '</span>'
                                + '<span class="pd-bast-tag ' + esc(bst) + '">' + (bastLbl[bst] || 'BAST: Belum') + '</span>'
                            + '</div>'
                            + '<div style="font-size:13px; font-weight:800; color:#0f172a;">' + esc(a.name) + '</div>'
                            + '<div style="font-size:11.5px; color:#64748b; margin-top:2px;">Kode: ' + esc(a.code) + (a.subtitle && a.subtitle !== '-' ? ' · ' + esc(a.subtitle) : '') + ' · Thn ' + esc(a.tahun) + '</div>'
                            + '<div style="font-size:12px; font-weight:800; color:#0b2d52; margin-top:4px;">' + esc(a.nilai_fmt) + '</div>'
                        + '</a>';
                    }
                    $('#pdAsetList').html(aHtml);
                },
                error: function() {
                    $('#pdAsetList').html('<div style="padding:12px; text-align:center; font-size:12px; color:#dc2626;">Gagal memuat daftar aset.</div>');
                }
            });
        }

        function closeDetailSheet() {
            $('#pegDetailSheet').removeClass('open');
        }

        $('#pdClose').on('click', closeDetailSheet);
        $('#pegDetailSheet').on('click', function(e) {
            if (e.target === this) closeDetailSheet();
        });

        var selectedPegFotoFile = null;

        function openSheet(item) {
            selectedPegFotoFile = null;
            $('#pm_foto_cam, #pm_foto_gal').val('');
            if (item) {
                $('#psTitle').text('Ubah Data Pegawai');
                $('#pm_id').val(item.id_pegawai);
                $('#pm_nama').val(item.nama_pegawai);
                $('#pm_nip').val(item.nip);
                $('#pm_pangkat').val(item.pangkat);
                $('#pm_gol').val(item.gol_ruang);
                $('#pm_jabatan').val(item.jabatan);
                $('#pm_telp').val(item.telepon);
                $('#pm_alamat').val(item.alamat);
                if (item.foto_url) {
                    $('#pmFotoPreview').html('<img src="' + esc(item.foto_url) + '" alt="Foto" />');
                } else {
                    var init = (item.nama_pegawai || 'P').trim().charAt(0).toUpperCase();
                    $('#pmFotoPreview').text(init);
                }
            } else {
                $('#psTitle').text('Tambah Pegawai Baru');
                $('#pegMobileForm')[0].reset();
                $('#pm_id').val('');
                $('#pmFotoPreview').html('<i class="fa fa-user"></i>');
            }
            $('#pegFormSheet').addClass('open');
        }

        $('#btnPickPegCam').on('click', function() {
            $('#pm_foto_cam').val('').trigger('click');
        });

        $('#btnPickPegGal').on('click', function() {
            $('#pm_foto_gal').val('').trigger('click');
        });

        $('#pm_foto_cam, #pm_foto_gal').on('change', function() {
            var file = this.files && this.files[0];
            if (!file) return;
            selectedPegFotoFile = file;
            var reader = new FileReader();
            reader.onload = function(ev) {
                $('#pmFotoPreview').html('<img src="' + ev.target.result + '" alt="Preview" />');
            };
            reader.readAsDataURL(file);
        });

        function closeSheet() {
            $('#pegFormSheet').removeClass('open');
        }

        $('#btnOpenAddPeg').on('click', function() { openSheet(null); });
        $('#psClose, #psCancel').on('click', closeSheet);
        $('#pegFormSheet').on('click', function(e) {
            if (e.target === this) closeSheet();
        });

        function fetchPegawai(reset) {
            if (reset) {
                start = 0;
                hasMore = true;
                pegCache = [];
                $('#pfFeed').empty();
                $('#pfEmpty, #pfEnd, #pfLoadMore').hide();
            }
            if (loading || !hasMore) return;

            loading = true;
            $('#pfLoading').show();
            $('#pfLoadMore').hide();

            var payload = {
                start: start,
                length: length,
                status: statusFilter,
                fsearch: searchQuery
            };
            payload[csrfName] = csrfHash;

            $.ajax({
                url: '<?= site_url('mobile/getPegawaiFeed') ?>',
                type: 'POST',
                dataType: 'json',
                data: payload,
                success: function(res) {
                    loading = false;
                    $('#pfLoading').hide();

                    var items = (res && res.items) ? res.items : [];
                    total = (res && res.total !== undefined) ? parseInt(res.total, 10) : 0;
                    $('#pfTotal').text(total);

                    if (items.length === 0) {
                        hasMore = false;
                        if (start === 0) $('#pfEmpty').show(); else $('#pfEnd').show();
                        $('#pfLoaded').text($('#pfFeed .peg-card').length);
                        return;
                    }

                    var html = '';
                    for (var i = 0; i < items.length; i++) {
                        var p = items[i];
                        var idx = pegCache.push(p) - 1;
                        var isAktif = parseInt(p.status_aktif, 10) === 1;
                        var init = (p.nama_pegawai || 'P').trim().charAt(0).toUpperCase();
                        var avatarHtml = p.foto_url
                            ? '<img src="' + esc(p.foto_url) + '" alt="Foto" />'
                            : esc(init);

                        html += '<article class="peg-card ' + (isAktif ? '' : 'nonaktif') + '" data-idx="' + idx + '">'
                            + '<div class="pc-top">'
                                + '<div class="pc-left">'
                                    + '<div class="pc-avatar">' + avatarHtml + '</div>'
                                    + '<div style="min-width:0;">'
                                        + '<div class="pc-name">' + esc(p.nama_pegawai) + '</div>'
                                        + '<div class="pc-nip">' + (p.nip ? 'NIP: ' + esc(p.nip) : 'NIP: -') + '</div>'
                                    + '</div>'
                                + '</div>'
                                + '<div class="pc-right">'
                                    + '<span class="pc-badge ' + (isAktif ? 'aktif' : 'nonaktif') + '">' + (isAktif ? 'Aktif' : 'Nonaktif') + '</span>'
                                    + '<i class="fa fa-angle-right" style="color:#94a3b8; font-size:16px;"></i>'
                                + '</div>'
                            + '</div>'
                        + '</article>';
                    }

                    $('#pfFeed').append(html);
                    start += items.length;
                    var loaded = $('#pfFeed .peg-card').length;
                    $('#pfLoaded').text(loaded);

                    if (loaded >= total || items.length < length) {
                        hasMore = false;
                        $('#pfEnd').show();
                    } else {
                        $('#pfLoadMore').show();
                    }
                },
                error: function() {
                    loading = false;
                    hasMore = false;
                    $('#pfLoading').hide();
                    $('#pfLoadMore').show().text('Gagal memuat. Ketuk untuk coba lagi');
                }
            });
        }

        fetchPegawai(true);

        $('#pfFeed').on('click', '.peg-card', function() {
            var idx = parseInt($(this).data('idx'), 10);
            openDetailSheet(idx);
        });

        $('#pdBtnEdit').on('click', function() {
            if (activeDetailIdx >= 0 && pegCache[activeDetailIdx]) {
                closeDetailSheet();
                openSheet(pegCache[activeDetailIdx]);
            }
        });

        $('#pdBtnToggle').on('click', function() {
            if (activeDetailIdx < 0 || !pegCache[activeDetailIdx]) return;
            var p = pegCache[activeDetailIdx];
            var nextStatus = parseInt(p.status_aktif, 10) === 1 ? 0 : 1;

            var title = nextStatus === 0 ? 'Nonaktifkan Pegawai?' : 'Aktifkan Pegawai?';
            var text  = nextStatus === 0
                ? 'Pegawai "' + p.nama_pegawai + '" akan dinonaktifkan dan tidak muncul pada pilihan pemegang aset baru.'
                : 'Pegawai "' + p.nama_pegawai + '" akan diaktifkan kembali.';

            function runToggle() {
                var payload = { id_pegawai: p.id_pegawai, status_aktif: nextStatus };
                payload[csrfName] = csrfHash;
                $.ajax({
                    url: '<?= site_url('mobile/togglePegawaiStatus') ?>',
                    type: 'POST',
                    dataType: 'json',
                    data: payload,
                    success: function(res) {
                        if (res && res.success) {
                            closeDetailSheet();
                            fetchPegawai(true);
                            if (typeof swal === 'function') {
                                swal({ title: 'Berhasil!', text: res.message, type: 'success', timer: 1300, showConfirmButton: false });
                            }
                        } else if (typeof swal === 'function') {
                            swal({ title: 'Gagal', text: (res && res.message) ? res.message : 'Gagal mengubah status.', type: 'error', confirmButtonColor: '#0b2d52' });
                        }
                    }
                });
            }

            if (typeof swal === 'function') {
                swal({
                    title: title,
                    text: text,
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: nextStatus === 0 ? '#dc2626' : '#059669',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: nextStatus === 0 ? 'Ya, Nonaktifkan' : 'Ya, Aktifkan',
                    cancelButtonText: 'Batal'
                }).then(function(r) {
                    if (r === true || (r && r.value)) runToggle();
                });
            } else if (confirm(text)) {
                runToggle();
            }
        });

        $('#pegMobileForm').on('submit', function(e) {
            e.preventDefault();
            var $btn = $('#psSaveBtn');
            var orig = $btn.html();
            $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Menyimpan...');

            var fd = new FormData(this);
            if (selectedPegFotoFile) {
                fd.append('foto_pegawai', selectedPegFotoFile);
            }
            fd.append(csrfName, csrfHash);
            $.ajax({
                url: '<?= site_url('mobile/savePegawai') ?>',
                type: 'POST',
                dataType: 'json',
                data: fd,
                processData: false,
                contentType: false,
                success: function(res) {
                    if (res && res.success) {
                        closeSheet();
                        fetchPegawai(true);
                        if (typeof swal === 'function') {
                            swal({ title: 'Berhasil!', text: res.message, type: 'success', timer: 1300, showConfirmButton: false });
                        }
                    } else if (typeof swal === 'function') {
                        swal({ title: 'Gagal', text: (res && res.message) ? res.message : 'Gagal menyimpan pegawai.', type: 'error', confirmButtonColor: '#0b2d52' });
                    }
                },
                error: function() {
                    if (typeof swal === 'function') {
                        swal({ title: 'Error', text: 'Terjadi kesalahan koneksi ke server.', type: 'error', confirmButtonColor: '#0b2d52' });
                    }
                },
                complete: function() {
                    $btn.prop('disabled', false).html(orig);
                }
            });
        });

        $('#pfLoadMore').on('click', function() {
            hasMore = true;
            fetchPegawai(false);
        });

        $('.pf-tab').on('click', function() {
            $('.pf-tab').removeClass('active');
            $(this).addClass('active');
            statusFilter = String($(this).data('status') !== undefined ? $(this).data('status') : '');
            fetchPegawai(true);
        });

        $('#pfSearch').on('input', function() {
            var val = $(this).val().trim();
            $('#pfClear').css('display', val.length ? 'flex' : 'none');
            clearTimeout(searchTimer);
            searchTimer = setTimeout(function() {
                searchQuery = val;
                fetchPegawai(true);
            }, 350);
        });

        $('#pfClear').on('click', function() {
            $('#pfSearch').val('');
            $(this).hide();
            searchQuery = '';
            fetchPegawai(true);
        });
    })(jQuery);
</script>
