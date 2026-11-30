<?php
$user_email = isset($user_info->email) ? $user_info->email : '-';
$user_phone = isset($user_info->phone) && $user_info->phone !== '' ? $user_info->phone : '-';
?>

<style>
    .profile-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 18px;
        display: flex;
        align-items: center;
        gap: 14px;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
    }

    .profile-avatar {
        width: 54px;
        height: 54px;
        border-radius: 18px;
        background: linear-gradient(135deg, #0b2d52 0%, #0284c7 100%);
        color: #ffffff;
        font-size: 20px;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .profile-info h3 {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
    }

    .profile-info p {
        font-size: 12px;
        color: #64748b;
        margin-top: 2px;
        word-break: break-all;
    }

    .menu-group {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 3px 10px rgba(15, 23, 42, 0.03);
    }

    .menu-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 16px;
        text-decoration: none;
        color: #0f172a;
        border-bottom: 1px solid #f1f5f9;
        transition: background 0.14s;
    }

    .menu-row:last-child {
        border-bottom: none;
    }

    .menu-row:active {
        background: #f8fafc;
    }

    .menu-row-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .mr-icon {
        width: 36px;
        height: 36px;
        border-radius: 11px;
        background: #f1f5f9;
        color: #0b4f78;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
    }

    .mr-title {
        font-size: 13.5px;
        font-weight: 700;
    }

    .mr-sub {
        font-size: 11px;
        color: #64748b;
        margin-top: 1px;
    }

    .menu-row .fa-angle-right {
        color: #94a3b8;
        font-size: 16px;
    }

    .btn-logout-mobile {
        width: 100%;
        height: 50px;
        margin-top: 18px;
        border: 1.5px solid #fecaca;
        border-radius: 16px;
        background: #fef2f2;
        color: #dc2626;
        font-family: inherit;
        font-size: 14px;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
    }

    .btn-logout-mobile:active {
        background: #fee2e2;
    }
</style>

<!-- PROFIL USER -->
<section class="profile-card">
    <div class="profile-avatar">
        <?= htmlspecialchars(strtoupper(substr($display_name ?? 'U', 0, 1)), ENT_QUOTES, 'UTF-8') ?>
    </div>
    <div class="profile-info">
        <h3><?= htmlspecialchars($display_name ?? 'Pengguna', ENT_QUOTES, 'UTF-8') ?></h3>
        <p><i class="fa fa-envelope-o"></i> <?= htmlspecialchars($user_email, ENT_QUOTES, 'UTF-8') ?></p>
        <p><i class="fa fa-phone"></i> <?= htmlspecialchars($user_phone, ENT_QUOTES, 'UTF-8') ?></p>
    </div>
</section>

<!-- MODUL LAPANGAN -->
<div class="m-section-head">
    <h2 class="m-section-title">Modul Inventori BMD</h2>
</div>

<div class="menu-group">
    <a href="<?= site_url('mobile/pegawai') ?>" class="menu-row">
        <div class="menu-row-left">
            <div class="mr-icon" style="background:#e0f2fe; color:#0284c7;"><i class="fa fa-users"></i></div>
            <div>
                <div class="mr-title">Data Pegawai</div>
                <div class="mr-sub">Tambah, ubah &amp; nonaktifkan pegawai</div>
            </div>
        </div>
        <i class="fa fa-angle-right"></i>
    </a>

    <a href="<?= site_url('mobile/bast') ?>" class="menu-row">
        <div class="menu-row-left">
            <div class="mr-icon" style="background:#f5f3ff; color:#7c3aed;"><i class="fa fa-file-text-o"></i></div>
            <div>
                <div class="mr-title">BAST &amp; Pakta Integritas</div>
                <div class="mr-sub">Data serah terima aktif &amp; arsip pengembalian</div>
            </div>
        </div>
        <i class="fa fa-angle-right"></i>
    </a>

    <a href="<?= site_url('mobile/aset_list/alat_kedokteran') ?>" class="menu-row">
        <div class="menu-row-left">
            <div class="mr-icon" style="background:#eff6ff; color:#2563eb;"><i class="fa fa-medkit"></i></div>
            <div>
                <div class="mr-title">Alat Kedokteran</div>
                <div class="mr-sub">Daftar, pemegang &amp; ruangan (KIB B)</div>
            </div>
        </div>
        <i class="fa fa-angle-right"></i>
    </a>

    <a href="<?= site_url('mobile/scan') ?>" class="menu-row">
        <div class="menu-row-left">
            <div class="mr-icon" style="background:#e0f2fe; color:#0284c7;"><i class="fa fa-qrcode"></i></div>
            <div>
                <div class="mr-title">Cek Barang / Scan QR</div>
                <div class="mr-sub">Scan kamera otomatis untuk verifikasi aset</div>
            </div>
        </div>
        <i class="fa fa-angle-right"></i>
    </a>

    <a href="<?= site_url('ValidasiAsetRuang') ?>" class="menu-row">
        <div class="menu-row-left">
            <div class="mr-icon" style="background:#ecfdf5; color:#059669;"><i class="fa fa-check-square-o"></i></div>
            <div>
                <div class="mr-title">Validasi Aset Ruang</div>
                <div class="mr-sub">Pengecekan aset per ruangan</div>
            </div>
        </div>
        <i class="fa fa-angle-right"></i>
    </a>

    <a href="<?= site_url('DataKir') ?>" class="menu-row">
        <div class="menu-row-left">
            <div class="mr-icon" style="background:#f5f3ff; color:#7c3aed;"><i class="fa fa-list-alt"></i></div>
            <div>
                <div class="mr-title">Kartu Inventaris Ruangan (KIR)</div>
                <div class="mr-sub">Daftar inventaris ruangan</div>
            </div>
        </div>
        <i class="fa fa-angle-right"></i>
    </a>

    <a href="<?= site_url('PemeliharaanPengajuan') ?>" class="menu-row">
        <div class="menu-row-left">
            <div class="mr-icon" style="background:#fffbeb; color:#d97706;"><i class="fa fa-wrench"></i></div>
            <div>
                <div class="mr-title">Pemeliharaan Aset</div>
                <div class="mr-sub">Pengajuan &amp; riwayat perbaikan</div>
            </div>
        </div>
        <i class="fa fa-angle-right"></i>
    </a>

    <a href="<?= site_url('LaporanKib') ?>" class="menu-row">
        <div class="menu-row-left">
            <div class="mr-icon" style="background:#fef2f2; color:#dc2626;"><i class="fa fa-file-pdf-o"></i></div>
            <div>
                <div class="mr-title">Laporan KIB &amp; KIR</div>
                <div class="mr-sub">Rekapitulasi aset daerah</div>
            </div>
        </div>
        <i class="fa fa-angle-right"></i>
    </a>
</div>

<!-- PENGATURAN & MODE -->
<div class="m-section-head">
    <h2 class="m-section-title">Pengaturan</h2>
</div>

<div class="menu-group">
    <a href="<?= site_url('mobile/lokasi') ?>" class="menu-row">
        <div class="menu-row-left">
            <div class="mr-icon" style="background:#f0fdfa; color:#0d9488;"><i class="fa fa-map-marker"></i></div>
            <div>
                <div class="mr-title">Lokasi &amp; Pejabat OPD</div>
                <div class="mr-sub">Ubah Kepala, Bendahara &amp; Pengurus Barang</div>
            </div>
        </div>
        <i class="fa fa-angle-right"></i>
    </a>

    <a href="javascript:;" class="menu-row" data-pwa-install data-pwa-always="1" data-pwa-display="flex" style="display:none;">
        <div class="menu-row-left">
            <div class="mr-icon" style="background:#fef3c7; color:#d97706;"><i class="fa fa-download"></i></div>
            <div>
                <div class="mr-title">Install Aplikasi E-BMD</div>
                <div class="mr-sub">Pasang ke layar utama HP (PWA)</div>
            </div>
        </div>
        <i class="fa fa-angle-right"></i>
    </a>

    <a href="<?= site_url('UbahKataSandi') ?>" class="menu-row">
        <div class="menu-row-left">
            <div class="mr-icon"><i class="fa fa-lock"></i></div>
            <div>
                <div class="mr-title">Ubah Kata Sandi</div>
                <div class="mr-sub">Perbarui keamanan akun Anda</div>
            </div>
        </div>
        <i class="fa fa-angle-right"></i>
    </a>

    <a href="<?= site_url('dashboard') ?>" class="menu-row">
        <div class="menu-row-left">
            <div class="mr-icon" style="background:#eff6ff; color:#2563eb;"><i class="fa fa-desktop"></i></div>
            <div>
                <div class="mr-title">Beralih ke Mode Desktop</div>
                <div class="mr-sub">Buka tampilan penuh Metronic</div>
            </div>
        </div>
        <i class="fa fa-angle-right"></i>
    </a>
</div>

<button type="button" id="btnMobileLogout" class="btn-logout-mobile">
    <i class="fa fa-sign-out"></i> Keluar dari Aplikasi
</button>

<script>
    (function($) {
        $('#btnMobileLogout').on('click', function() {
            if (typeof swal === 'function') {
                swal({
                    title: 'Keluar dari E-BMD?',
                    text: 'Anda perlu login kembali untuk mengakses aplikasi.',
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Ya, Keluar',
                    cancelButtonText: 'Batal'
                }).then(function(result) {
                    if (result === true || (result && result.value)) {
                        window.location.href = '<?= site_url('auth/logout') ?>';
                    }
                });
            } else if (confirm('Keluar dari E-BMD?')) {
                window.location.href = '<?= site_url('auth/logout') ?>';
            }
        });
    })(jQuery);
</script>
