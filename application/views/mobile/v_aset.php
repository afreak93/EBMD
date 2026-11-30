<?php
$kib = isset($kib) ? $kib : array('val_a' => 0, 'val_b' => 0, 'val_c' => 0, 'val_d' => 0, 'val_e' => 0, 'total' => 0, 'pct_a' => 0, 'pct_b' => 0, 'pct_c' => 0, 'pct_d' => 0, 'pct_e' => 0);
function fmt_rp_aset($num)
{
    return 'Rp ' . number_format((float) $num, 0, ',', '.');
}
?>

<style>
    .aset-head-card {
        background: linear-gradient(135deg, #0b2d52 0%, #0e5a74 100%);
        color: #ffffff;
        border-radius: 20px;
        padding: 18px;
        margin-bottom: 16px;
        box-shadow: 0 10px 24px rgba(11, 45, 82, 0.22);
    }

    .aset-head-card small {
        font-size: 11.5px;
        color: #bae6fd;
        font-weight: 600;
    }

    .aset-head-card h2 {
        margin-top: 4px;
        font-size: 21px;
        font-weight: 800;
        letter-spacing: -0.4px;
    }

    .kib-stack {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .kib-card-full {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 16px;
        box-shadow: 0 3px 10px rgba(15, 23, 42, 0.04);
    }

    .kcf-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .kcf-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .kcf-icon {
        width: 44px;
        height: 44px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }

    .kcf-title {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
    }

    .kcf-sub {
        font-size: 11.5px;
        color: #64748b;
        margin-top: 2px;
    }

    .kcf-pct {
        font-size: 12px;
        font-weight: 800;
        padding: 4px 10px;
        border-radius: 999px;
        background: #f1f5f9;
        color: #334155;
    }

    .kcf-val {
        margin-top: 12px;
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
    }

    .kcf-links {
        margin-top: 12px;
        padding-top: 12px;
        border-top: 1px solid #f1f5f9;
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .kcf-chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 7px 12px;
        border-radius: 10px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #1e293b;
        font-size: 11.5px;
        font-weight: 700;
        text-decoration: none;
    }

    .kcf-chip:active {
        background: #e2e8f0;
    }
</style>

<div class="aset-head-card">
    <small>Total Aset Terdata (KIB A – E)</small>
    <h2><?= fmt_rp_aset($kib['total']) ?></h2>
</div>

<div class="kib-stack">
    <!-- KIB A -->
    <article class="kib-card-full">
        <div class="kcf-top">
            <div class="kcf-left">
                <div class="kcf-icon" style="background:#ecfdf5; color:#059669;"><i class="fa fa-map-o"></i></div>
                <div>
                    <div class="kcf-title">KIB A · Tanah</div>
                    <div class="kcf-sub">Aset tanah &amp; sertifikat daerah</div>
                </div>
            </div>
            <span class="kcf-pct"><?= $kib['pct_a'] ?>%</span>
        </div>
        <div class="kcf-val"><?= fmt_rp_aset($kib['val_a']) ?></div>
        <div class="kcf-links">
            <a href="<?= site_url('mobile/aset_list/tanah') ?>" class="kcf-chip"><i class="fa fa-folder-open-o"></i> Data Tanah</a>
        </div>
    </article>

    <!-- KIB B -->
    <article class="kib-card-full">
        <div class="kcf-top">
            <div class="kcf-left">
                <div class="kcf-icon" style="background:#eff6ff; color:#2563eb;"><i class="fa fa-car"></i></div>
                <div>
                    <div class="kcf-title">KIB B · Peralatan &amp; Mesin</div>
                    <div class="kcf-sub">Kendaraan, komputer, alat kantor</div>
                </div>
            </div>
            <span class="kcf-pct"><?= $kib['pct_b'] ?>%</span>
        </div>
        <div class="kcf-val"><?= fmt_rp_aset($kib['val_b']) ?></div>
        <div class="kcf-links">
            <a href="<?= site_url('mobile/aset_list/kendaraan') ?>" class="kcf-chip"><i class="fa fa-car"></i> Kendaraan</a>
            <a href="<?= site_url('mobile/aset_list/komputer') ?>" class="kcf-chip"><i class="fa fa-laptop"></i> Komputer</a>
            <a href="<?= site_url('mobile/aset_list/alat_kantor') ?>" class="kcf-chip"><i class="fa fa-print"></i> Alat Kantor</a>
            <a href="<?= site_url('mobile/aset_list/alat_kedokteran') ?>" class="kcf-chip"><i class="fa fa-medkit"></i> Alat Kedokteran</a>
            <a href="<?= site_url('mobile/aset_list/alat_besar') ?>" class="kcf-chip"><i class="fa fa-cogs"></i> Alat Besar</a>
        </div>
    </article>

    <!-- KIB C -->
    <article class="kib-card-full">
        <div class="kcf-top">
            <div class="kcf-left">
                <div class="kcf-icon" style="background:#fffbeb; color:#d97706;"><i class="fa fa-building-o"></i></div>
                <div>
                    <div class="kcf-title">KIB C · Gedung &amp; Bangunan</div>
                    <div class="kcf-sub">Bangunan kantor &amp; monumen</div>
                </div>
            </div>
            <span class="kcf-pct"><?= $kib['pct_c'] ?>%</span>
        </div>
        <div class="kcf-val"><?= fmt_rp_aset($kib['val_c']) ?></div>
        <div class="kcf-links">
            <a href="<?= site_url('mobile/aset_list/gedung') ?>" class="kcf-chip"><i class="fa fa-building"></i> Gedung</a>
            <a href="<?= site_url('mobile/aset_list/monumen') ?>" class="kcf-chip"><i class="fa fa-university"></i> Monumen</a>
        </div>
    </article>

    <!-- KIB D -->
    <article class="kib-card-full">
        <div class="kcf-top">
            <div class="kcf-left">
                <div class="kcf-icon" style="background:#f5f3ff; color:#7c3aed;"><i class="fa fa-road"></i></div>
                <div>
                    <div class="kcf-title">KIB D · Jalan, Irigasi &amp; Jaringan</div>
                    <div class="kcf-sub">Infrastruktur &amp; jaringan daerah</div>
                </div>
            </div>
            <span class="kcf-pct"><?= $kib['pct_d'] ?>%</span>
        </div>
        <div class="kcf-val"><?= fmt_rp_aset($kib['val_d']) ?></div>
        <div class="kcf-links">
            <a href="<?= site_url('mobile/aset_list/jalan') ?>" class="kcf-chip"><i class="fa fa-road"></i> Jalan</a>
            <a href="<?= site_url('mobile/aset_list/jembatan') ?>" class="kcf-chip"><i class="fa fa-exchange"></i> Jembatan</a>
            <a href="<?= site_url('mobile/aset_list/jaringan') ?>" class="kcf-chip"><i class="fa fa-sitemap"></i> Jaringan</a>
            <a href="<?= site_url('mobile/aset_list/instalasi') ?>" class="kcf-chip"><i class="fa fa-plug"></i> Instalasi</a>
        </div>
    </article>

    <!-- KIB E -->
    <article class="kib-card-full">
        <div class="kcf-top">
            <div class="kcf-left">
                <div class="kcf-icon" style="background:#fdf2f8; color:#db2777;"><i class="fa fa-book"></i></div>
                <div>
                    <div class="kcf-title">KIB E · Aset Tetap Lainnya</div>
                    <div class="kcf-sub">Buku, kesenian &amp; koleksi</div>
                </div>
            </div>
            <span class="kcf-pct"><?= $kib['pct_e'] ?>%</span>
        </div>
        <div class="kcf-val"><?= fmt_rp_aset($kib['val_e']) ?></div>
        <div class="kcf-links">
            <a href="<?= site_url('mobile/aset_list/buku') ?>" class="kcf-chip"><i class="fa fa-book"></i> Buku</a>
            <a href="<?= site_url('mobile/aset_list/kesenian') ?>" class="kcf-chip"><i class="fa fa-picture-o"></i> Kesenian</a>
        </div>
    </article>
</div>