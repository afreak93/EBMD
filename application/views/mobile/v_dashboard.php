<?php
$kib = isset($kib) ? $kib : array('val_a'=>0,'val_b'=>0,'val_c'=>0,'val_d'=>0,'val_e'=>0,'total'=>0,'pct_a'=>0,'pct_b'=>0,'pct_c'=>0,'pct_d'=>0,'pct_e'=>0);
$stnk_urgent = isset($stnk_urgent) ? $stnk_urgent : array();
$stnk_total  = isset($stnk_total) ? (int) $stnk_total : 0;

function fmt_rp_mobile($num) {
    return 'Rp ' . number_format((float) $num, 0, ',', '.');
}
?>

<style>
    /* Hero Total BMD Card (Mobile Banking Style) */
    .bmd-hero-card {
        position: relative;
        border-radius: 22px;
        padding: 20px 20px 18px;
        color: #ffffff;
        background:
            radial-gradient(circle at 85% 18%, rgba(56, 189, 248, 0.30), transparent 52%),
            radial-gradient(circle at 12% 90%, rgba(251, 191, 36, 0.22), transparent 50%),
            linear-gradient(145deg, #07162b 0%, #0d2c54 55%, #0e5a74 100%);
        box-shadow: 0 14px 28px rgba(7, 22, 43, 0.24);
        overflow: hidden;
    }

    .bmd-hero-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 10px;
    }

    .bmd-hero-label {
        font-size: 11.5px;
        font-weight: 600;
        color: #bae6fd;
        letter-spacing: 0.3px;
    }

    .bmd-hero-pill {
        font-size: 10.5px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 999px;
        background: rgba(52, 211, 153, 0.18);
        border: 1px solid rgba(52, 211, 153, 0.34);
        color: #6ee7b7;
    }

    .bmd-hero-total {
        font-size: 24px;
        font-weight: 800;
        letter-spacing: -0.5px;
        line-height: 1.2;
        word-break: break-word;
    }

    .bmd-hero-sub {
        margin-top: 6px;
        font-size: 11.5px;
        color: #cbd5e1;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    /* Quick Actions 4-Column Grid */
    .quick-grid {
        margin-top: 16px;
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
    }

    .quick-item {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 12px 6px;
        text-align: center;
        text-decoration: none;
        color: #1e293b;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 7px;
        box-shadow: 0 3px 10px rgba(15, 23, 42, 0.03);
        transition: transform 0.14s ease;
    }

    .quick-item:active {
        transform: scale(0.95);
    }

    .quick-icon {
        width: 40px;
        height: 40px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
    }

    .qi-stnk { background: #fef2f2; color: #ef4444; }
    .qi-aset { background: #eff6ff; color: #2563eb; }
    .qi-ruang { background: #ecfdf5; color: #10b981; }
    .qi-lap { background: #fffbeb; color: #d97706; }

    .quick-item span {
        font-size: 11px;
        font-weight: 700;
        line-height: 1.2;
    }

    /* Horizontal Swipeable KIB Carousel */
    .kib-carousel {
        display: flex;
        gap: 12px;
        overflow-x: auto;
        padding: 2px 2px 8px;
        scroll-snap-type: x mandatory;
        scrollbar-width: none;
        -webkit-overflow-scrolling: touch;
    }

    .kib-carousel::-webkit-scrollbar {
        display: none;
    }

    .kib-mini-card {
        flex: 0 0 188px;
        scroll-snap-align: start;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 14px;
        text-decoration: none;
        color: #0f172a;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .kib-mini-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .kib-badge {
        font-size: 11px;
        font-weight: 800;
        padding: 4px 9px;
        border-radius: 8px;
    }

    .kb-a { background: #ecfdf5; color: #059669; }
    .kb-b { background: #eff6ff; color: #2563eb; }
    .kb-c { background: #fffbeb; color: #d97706; }
    .kb-d { background: #f5f3ff; color: #7c3aed; }
    .kb-e { background: #fdf2f8; color: #db2777; }

    .kib-pct {
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
    }

    .kib-mini-title {
        font-size: 12px;
        font-weight: 600;
        color: #475569;
    }

    .kib-mini-val {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        word-break: break-word;
    }

    .kib-bar {
        height: 5px;
        border-radius: 99px;
        background: #f1f5f9;
        overflow: hidden;
    }

    .kib-bar > span {
        display: block;
        height: 100%;
        border-radius: 99px;
    }

    /* Urgent STNK Preview Cards */
    .stnk-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .stnk-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-left: 4px solid #ef4444;
        border-radius: 16px;
        padding: 14px;
        box-shadow: 0 3px 10px rgba(15, 23, 42, 0.04);
    }

    .stnk-card.is-warning {
        border-left-color: #f59e0b;
    }

    .stnk-card-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
    }

    .stnk-nopol {
        display: inline-block;
        background: #0f172a;
        color: #ffffff;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.6px;
        padding: 3px 9px;
        border-radius: 7px;
    }

    .stnk-merk {
        font-size: 12.5px;
        font-weight: 700;
        color: #1e293b;
        margin-top: 6px;
    }

    .stnk-pj {
        font-size: 11.5px;
        color: #64748b;
        margin-top: 2px;
    }

    .wa-pill-btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 7px 11px;
        border-radius: 10px;
        background: #10b981;
        color: #ffffff;
        font-size: 11.5px;
        font-weight: 700;
        text-decoration: none;
        flex-shrink: 0;
        box-shadow: 0 4px 10px rgba(16, 185, 129, 0.25);
    }

    .stnk-dates {
        margin-top: 10px;
        padding-top: 10px;
        border-top: 1px dashed #e2e8f0;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
    }

    .stnk-date-box {
        background: #f8fafc;
        border-radius: 10px;
        padding: 7px 9px;
    }

    .stnk-date-lbl {
        font-size: 10px;
        font-weight: 600;
        color: #64748b;
        display: block;
    }

    .stnk-date-val {
        margin-top: 2px;
        font-size: 11.5px;
        font-weight: 700;
        color: #0f172a;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 4px;
    }

    .s-badge {
        font-size: 10px;
        font-weight: 800;
        padding: 2px 6px;
        border-radius: 6px;
    }

    .s-badge.danger { background: #fee2e2; color: #dc2626; }
    .s-badge.warn { background: #fef3c7; color: #d97706; }

    .empty-box {
        background: #ffffff;
        border: 1px dashed #cbd5e1;
        border-radius: 16px;
        padding: 22px 16px;
        text-align: center;
        color: #64748b;
        font-size: 13px;
    }
</style>

<!-- HERO TOTAL ASET BMD -->
<section class="bmd-hero-card">
    <div class="bmd-hero-top">
        <span class="bmd-hero-label">Total Nilai Barang Milik Daerah</span>
        <span class="bmd-hero-pill"><i class="fa fa-check-circle"></i> KIB A–E</span>
    </div>
    <div class="bmd-hero-total"><?= fmt_rp_mobile($kib['total']) ?></div>
    <div class="bmd-hero-sub">
        <span><i class="fa fa-calendar-o"></i> Tahun <?= date('Y') ?></span>
        <span><?= $stnk_total ?> kendaraan perlu pantauan STNK</span>
    </div>
</section>

<!-- QUICK ACTIONS -->
<section class="quick-grid" aria-label="Menu Cepat">
    <a href="<?= site_url('mobile/stnk') ?>" class="quick-item">
        <div class="quick-icon qi-stnk"><i class="fa fa-car"></i></div>
        <span>Cek STNK</span>
    </a>
    <a href="<?= site_url('mobile/aset') ?>" class="quick-item">
        <div class="quick-icon qi-aset"><i class="fa fa-cubes"></i></div>
        <span>Data KIB</span>
    </a>
    <a href="<?= site_url('ValidasiAsetRuang') ?>" class="quick-item">
        <div class="quick-icon qi-ruang"><i class="fa fa-check-square-o"></i></div>
        <span>Validasi</span>
    </a>
    <a href="<?= site_url('LaporanKib') ?>" class="quick-item">
        <div class="quick-icon qi-lap"><i class="fa fa-file-text-o"></i></div>
        <span>Laporan</span>
    </a>
</section>

<!-- RINGKASAN KIB A-E (SWIPEABLE) -->
<div class="m-section-head">
    <h2 class="m-section-title">Ringkasan Aset KIB</h2>
    <a href="<?= site_url('mobile/aset') ?>" class="m-section-link">Detail <i class="fa fa-angle-right"></i></a>
</div>

<section class="kib-carousel" aria-label="Ringkasan KIB A sampai E">
    <a href="<?= site_url('mobile/aset_list/tanah') ?>" class="kib-mini-card">
        <div class="kib-mini-top">
            <span class="kib-badge kb-a">KIB A</span>
            <span class="kib-pct"><?= $kib['pct_a'] ?>%</span>
        </div>
        <div class="kib-mini-title">Tanah</div>
        <div class="kib-mini-val"><?= fmt_rp_mobile($kib['val_a']) ?></div>
        <div class="kib-bar"><span style="width: <?= min(100, $kib['pct_a']) ?>%; background: #10b981;"></span></div>
    </a>

    <a href="<?= site_url('mobile/aset_list/kendaraan') ?>" class="kib-mini-card">
        <div class="kib-mini-top">
            <span class="kib-badge kb-b">KIB B</span>
            <span class="kib-pct"><?= $kib['pct_b'] ?>%</span>
        </div>
        <div class="kib-mini-title">Peralatan &amp; Mesin</div>
        <div class="kib-mini-val"><?= fmt_rp_mobile($kib['val_b']) ?></div>
        <div class="kib-bar"><span style="width: <?= min(100, $kib['pct_b']) ?>%; background: #3b82f6;"></span></div>
    </a>

    <a href="<?= site_url('mobile/aset_list/gedung') ?>" class="kib-mini-card">
        <div class="kib-mini-top">
            <span class="kib-badge kb-c">KIB C</span>
            <span class="kib-pct"><?= $kib['pct_c'] ?>%</span>
        </div>
        <div class="kib-mini-title">Gedung &amp; Bangunan</div>
        <div class="kib-mini-val"><?= fmt_rp_mobile($kib['val_c']) ?></div>
        <div class="kib-bar"><span style="width: <?= min(100, $kib['pct_c']) ?>%; background: #f59e0b;"></span></div>
    </a>

    <a href="<?= site_url('mobile/aset_list/jalan') ?>" class="kib-mini-card">
        <div class="kib-mini-top">
            <span class="kib-badge kb-d">KIB D</span>
            <span class="kib-pct"><?= $kib['pct_d'] ?>%</span>
        </div>
        <div class="kib-mini-title">Jalan, Irigasi &amp; Jaringan</div>
        <div class="kib-mini-val"><?= fmt_rp_mobile($kib['val_d']) ?></div>
        <div class="kib-bar"><span style="width: <?= min(100, $kib['pct_d']) ?>%; background: #8b5cf6;"></span></div>
    </a>

    <a href="<?= site_url('mobile/aset_list/buku') ?>" class="kib-mini-card">
        <div class="kib-mini-top">
            <span class="kib-badge kb-e">KIB E</span>
            <span class="kib-pct"><?= $kib['pct_e'] ?>%</span>
        </div>
        <div class="kib-mini-title">Aset Tetap Lainnya</div>
        <div class="kib-mini-val"><?= fmt_rp_mobile($kib['val_e']) ?></div>
        <div class="kib-bar"><span style="width: <?= min(100, $kib['pct_e']) ?>%; background: #ec4899;"></span></div>
    </a>
</section>

<!-- PREVIEW STNK MENDESAK (SERVER-RENDERED, TANPA AJAX LOOP) -->
<div class="m-section-head">
    <h2 class="m-section-title">STNK Perlu Perhatian (<?= $stnk_total ?>)</h2>
    <a href="<?= site_url('mobile/stnk') ?>" class="m-section-link">Lihat Semua <i class="fa fa-angle-right"></i></a>
</div>

<section class="stnk-list">
    <?php if (!empty($stnk_urgent)): ?>
        <?php foreach ($stnk_urgent as $v): ?>
        <article class="stnk-card <?= $v['is_overdue'] ? '' : 'is-warning' ?>">
            <div class="stnk-card-head">
                <div>
                    <span class="stnk-nopol"><?= htmlspecialchars($v['nopol'], ENT_QUOTES, 'UTF-8') ?></span>
                    <div class="stnk-merk"><?= htmlspecialchars(trim($v['nama'] . ' · ' . $v['merk'] . ' ' . $v['tipe']), ENT_QUOTES, 'UTF-8') ?></div>
                    <div class="stnk-pj"><i class="fa fa-user-o"></i> <?= htmlspecialchars($v['pegawai'], ENT_QUOTES, 'UTF-8') ?></div>
                </div>
                <?php if (!empty($v['wa_url'])): ?>
                <a href="<?= htmlspecialchars($v['wa_url'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" class="wa-pill-btn">
                    <i class="fa fa-whatsapp"></i> WA
                </a>
                <?php endif; ?>
            </div>
            <div class="stnk-dates">
                <div class="stnk-date-box">
                    <span class="stnk-date-lbl">STNK Tahunan</span>
                    <div class="stnk-date-val">
                        <span><?= htmlspecialchars($v['tgl_tahunan'], ENT_QUOTES, 'UTF-8') ?></span>
                        <span class="s-badge <?= $v['selisih_tahunan'] < 0 ? 'warn' : 'danger' ?>"><?= $v['selisih_tahunan'] ?>h</span>
                    </div>
                </div>
                <div class="stnk-date-box">
                    <span class="stnk-date-lbl">STNK 5 Tahunan</span>
                    <div class="stnk-date-val">
                        <span><?= htmlspecialchars($v['tgl_lima_tahunan'], ENT_QUOTES, 'UTF-8') ?></span>
                        <span class="s-badge <?= $v['selisih_lima_tahunan'] < 0 ? 'warn' : 'danger' ?>"><?= $v['selisih_lima_tahunan'] ?>h</span>
                    </div>
                </div>
            </div>
        </article>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="empty-box">
            <i class="fa fa-check-circle" style="font-size: 24px; color: #10b981; margin-bottom: 6px; display: block;"></i>
            Tidak ada kendaraan yang mendesak perpanjangan STNK saat ini.
        </div>
    <?php endif; ?>
</section>
