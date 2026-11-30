<?php 
// Kalkulasi Data Ringkasan Sesi Validasi
$ttl_nilai_ada = 0;
$ttl_all_nilai = 0;
$kondisi_1 = 0;
$all_kondisi = 0;
$all_kondisi_lain = 0;

if (!empty($rowdata)) {
    foreach ($rowdata as $key) {
        if ($key->kondisi_ada == '1') {
            $kondisi_1++;
            $ttl_nilai_ada += floatval($key->nilai_baru);
        }
        $all_kondisi++;
        $ttl_all_nilai += floatval($key->nilai_baru); 
    }
}

if (!empty($rowdatalain)) {
    $all_kondisi_lain = count($rowdatalain);
}

$prs_kondisi_1 = ($all_kondisi > 0) ? round(($kondisi_1 / $all_kondisi) * 100, 1) : 0;
$kondisi_0 = $all_kondisi - $kondisi_1;
?>

<style type="text/css">
    /* Scoped Styles Edit Validasi Aset Ruangan */
    .vedit-wrapper {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        color: #1e293b;
    }

    /* 1. KPI Summary Cards */
    .vedit-kpi-row {
        margin-bottom: 20px;
    }
    .kpi-stat-card {
        border-radius: 14px;
        padding: 20px 24px;
        color: #ffffff;
        box-shadow: 0 8px 24px -4px rgba(15, 23, 42, 0.25);
        margin-bottom: 15px;
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.12);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 165px;
    }
    .kpi-stat-card.card-progress {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #065f46 100%);
    }
    .kpi-stat-card.card-lainnya {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #3730a3 100%);
        cursor: pointer;
        text-decoration: none !important;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .kpi-stat-card.card-lainnya:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 28px -4px rgba(55, 48, 163, 0.4);
        color: #ffffff !important;
    }

    .kpi-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }
    .kpi-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(255, 255, 255, 0.14);
        backdrop-filter: blur(8px);
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.6px;
        text-transform: uppercase;
        color: #ffffff;
    }
    .kpi-pill-action {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 11px;
        font-weight: 600;
        color: #a5b4fc;
        background: rgba(99, 102, 241, 0.2);
        padding: 3px 8px;
        border-radius: 12px;
        border: 1px solid rgba(165, 180, 252, 0.25);
    }
    .kpi-pct-badge {
        font-size: 12px;
        font-weight: 800;
        background: #10b981;
        color: #ffffff;
        padding: 3px 9px;
        border-radius: 14px;
        letter-spacing: 0.3px;
    }
    .kpi-main-stat {
        font-size: 26px;
        font-weight: 800;
        margin: 0;
        letter-spacing: -0.5px;
        color: #ffffff;
        line-height: 1.2;
    }
    .kpi-main-stat small {
        font-size: 13px;
        font-weight: 500;
        color: #cbd5e1;
    }
    .kpi-progress-wrap {
        margin: 12px 0 8px 0;
    }
    .kpi-progress-bar-bg {
        height: 7px;
        background: rgba(255, 255, 255, 0.18);
        border-radius: 10px;
        overflow: hidden;
    }
    .kpi-progress-bar-fill {
        height: 100%;
        background: linear-gradient(90deg, #34d399, #10b981);
        border-radius: 10px;
        transition: width 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .kpi-sub-metrics {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 11px;
        color: #cbd5e1;
        padding-top: 6px;
        border-top: 1px solid rgba(255, 255, 255, 0.12);
    }

    /* 2. Main Box Container */
    .vedit-box {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.05);
        margin-bottom: 25px;
        overflow: hidden;
    }
    .vedit-box-header {
        padding: 16px 22px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #ffffff;
        flex-wrap: wrap;
        gap: 12px;
    }
    .vedit-box-title {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .vedit-box-title h3 {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
    }
    .vedit-box-title p {
        margin: 2px 0 0 0;
        font-size: 12px;
        color: #64748b;
    }
    .vedit-box-body {
        padding: 20px 22px;
    }

    /* 3. Universal Filter & Search Toolbar */
    .vedit-filter-bar {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px 16px;
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }
    .vedit-search-group {
        display: flex;
        align-items: center;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        padding: 2px 10px;
        flex: 1 1 280px;
        max-width: 400px;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .vedit-search-group:focus-within {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }
    .vedit-search-group i {
        color: #94a3b8;
        font-size: 14px;
        margin-right: 8px;
    }
    .vedit-search-input {
        border: none !important;
        background: transparent !important;
        padding: 8px 0 !important;
        font-size: 13px !important;
        outline: none !important;
        box-shadow: none !important;
        color: #1e293b !important;
        width: 100%;
        height: auto !important;
    }
    .vedit-filter-controls {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .vedit-select {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        padding: 8px 12px;
        font-size: 12px;
        font-weight: 600;
        color: #334155;
        outline: none;
        cursor: pointer;
        transition: border-color 0.2s ease;
    }
    .vedit-select:focus {
        border-color: #2563eb;
    }

    /* 4. Desktop Table Styling */
    .vedit-table {
        width: 100%;
        border-collapse: separate !important;
        border-spacing: 0 !important;
    }
    .vedit-table thead th {
        background: #1e293b !important;
        color: #f8fafc !important;
        font-weight: 600 !important;
        font-size: 12px !important;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 12px 14px !important;
        border: none !important;
        vertical-align: middle;
    }
    .vedit-table thead th:first-child {
        border-top-left-radius: 8px;
    }
    .vedit-table thead th:last-child {
        border-top-right-radius: 8px;
    }
    .vedit-table tbody td {
        padding: 12px 14px !important;
        vertical-align: middle !important;
        border-bottom: 1px solid #f1f5f9 !important;
        font-size: 12px !important;
        color: #334155;
    }
    .vedit-table tbody tr:hover td {
        background-color: #f8fafc !important;
    }

    /* Status Badges */
    .status-badge-ada {
        background: #ecfdf5;
        color: #059669;
        border: 1px solid #a7f3d0;
        font-weight: 700;
        font-size: 11px;
        padding: 4px 10px;
        border-radius: 20px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        white-space: nowrap;
    }
    .status-badge-belum {
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fecaca;
        font-weight: 700;
        font-size: 11px;
        padding: 4px 10px;
        border-radius: 20px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        white-space: nowrap;
    }

    /* Condition Badges */
    .cond-pill {
        display: inline-block;
        font-size: 11px;
        font-weight: 600;
        padding: 3px 9px;
        border-radius: 12px;
        white-space: nowrap;
    }
    .cond-baik {
        background: #ecfdf5;
        color: #059669;
        border: 1px solid #a7f3d0;
    }
    .cond-rusak-ringan {
        background: #fffbeb;
        color: #b45309;
        border: 1px solid #fde68a;
    }
    .cond-rusak {
        background: #fff1f2;
        color: #e11d48;
        border: 1px solid #fecdd3;
    }
    .cond-rusak-berat {
        background: #450a0a;
        color: #fee2e2;
        border: 1px solid #7f1d1d;
    }
    .kode-pill {
        font-family: monospace;
        font-size: 11px;
        font-weight: 700;
        background: #f1f5f9;
        color: #475569;
        padding: 2px 7px;
        border-radius: 6px;
        border: 1px solid #e2e8f0;
    }

    /* 5. Mobile Cards Container */
    .mobile-asset-grid {
        display: none;
    }
    .mobile-asset-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        margin-bottom: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        overflow: hidden;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
        cursor: pointer;
    }
    .mobile-asset-card:active {
        transform: scale(0.99);
    }
    .mobile-card-top {
        display: flex;
        padding: 12px 14px;
        align-items: center;
        gap: 12px;
        background: #ffffff;
    }
    .mobile-card-thumb {
        width: 54px;
        height: 54px;
        border-radius: 10px;
        object-fit: cover;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #94a3b8;
        font-size: 20px;
    }
    .mobile-card-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 9px;
    }
    .mobile-card-main-info {
        flex: 1;
        min-width: 0;
    }
    .mobile-card-objek {
        font-size: 13px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 4px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .mobile-card-tags {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }
    .mobile-card-status-col {
        flex-shrink: 0;
        text-align: right;
    }
    .mobile-expand-content {
        display: none;
        padding: 12px 14px;
        background: #f8fafc;
        border-top: 1px dashed #e2e8f0;
        font-size: 12px;
        color: #475569;
        animation: slideDownFade 0.25s ease;
    }
    .mobile-expand-content p {
        margin: 4px 0;
        display: flex;
        justify-content: space-between;
    }
    .mobile-expand-content p strong {
        color: #1e293b;
    }
    @keyframes slideDownFade {
        from { opacity: 0; transform: translateY(-4px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Responsive Queries */
    @media (max-width: 767px) {
        .vedit-desktop-table-wrap {
            display: none !important;
        }
        .mobile-asset-grid {
            display: block !important;
        }
        .vedit-box-header {
            padding: 14px 16px;
        }
        .vedit-box-body {
            padding: 14px 16px;
        }
        .vedit-filter-bar {
            padding: 12px;
            flex-direction: column;
            align-items: stretch;
        }
        .vedit-search-group {
            max-width: 100%;
        }
        .vedit-filter-controls {
            width: 100%;
            display: flex;
            gap: 8px;
        }
        .vedit-select {
            flex: 1;
            font-size: 11px;
            padding: 6px 8px;
        }
        .kpi-stat-card {
            padding: 16px 18px;
            min-height: 145px;
        }
        .kpi-main-stat {
            font-size: 22px;
        }
    }

    @media (min-width: 768px) {
        .vedit-desktop-table-wrap {
            display: block !important;
        }
        .mobile-asset-grid {
            display: none !important;
        }
    }
</style>

<div class="vedit-wrapper">

    <!-- 1. KPI SUMMARY CARDS -->
    <div class="row vedit-kpi-row">
        <!-- CARD 1: STATUS & PROGRES VALIDASI FISIK RUANGAN -->
        <div class="col-md-6 col-xs-12">
            <div class="kpi-stat-card card-progress">
                <div>
                    <div class="kpi-card-header">
                        <span class="kpi-pill">
                            <i class="fa fa-check-circle-o"></i> STATUS VALIDASI ASET RUANGAN
                        </span>
                        <span class="kpi-pct-badge"><?= $prs_kondisi_1 ?>% SELESAI</span>
                    </div>
                    <div class="kpi-main-stat">
                        <?= $kondisi_1 ?> <small>/ <?= $all_kondisi ?> Aset Terverifikasi</small>
                    </div>
                </div>

                <div>
                    <div class="kpi-progress-wrap">
                        <div class="kpi-progress-bar-bg">
                            <div class="kpi-progress-bar-fill" style="width: <?= $prs_kondisi_1 ?>%;"></div>
                        </div>
                    </div>
                    <div class="kpi-sub-metrics">
                        <span>Nilai Ada: <strong>Rp <?= idr($ttl_nilai_ada) ?></strong></span>
                        <span>Total Nilai: <strong>Rp <?= idr($ttl_all_nilai) ?></strong></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- CARD 2: ASET LAINNYA (TEMUAN DI RUANGAN) -->
        <div class="col-md-6 col-xs-12">
            <a href="javascript:void(0)" onClick="modal('<?= $ruang_cek_id ?>')" class="kpi-stat-card card-lainnya" title="Klik untuk membuka dan mengelola aset lainnya">
                <div>
                    <div class="kpi-card-header">
                        <span class="kpi-pill">
                            <i class="fa fa-cubes"></i> ASET LAINNYA (TEMUAN)
                        </span>
                        <span class="kpi-pill-action">
                            Buka Modal <i class="fa fa-arrow-right"></i>
                        </span>
                    </div>
                    <div class="kpi-main-stat">
                        <?= $all_kondisi_lain ?> <small>Item Terdeteksi</small>
                    </div>
                    <p style="font-size: 12px; color: #cbd5e1; margin: 6px 0 0 0;">
                        Barang fisik yang ditemukan di ruangan ini di luar daftar resmi KIB ruangan.
                    </p>
                </div>

                <div class="kpi-sub-metrics">
                    <span style="color: #a5b4fc;"><i class="fa fa-mouse-pointer"></i> Ketuk untuk mengelola data aset temuan</span>
                    <span>Status: <strong><?= $all_kondisi_lain > 0 ? 'Tersedia' : 'Nihil' ?></strong></span>
                </div>
            </a>
        </div>
    </div>

    <!-- 2. DATA TABLE & CARD FEED SECTION -->
    <div class="row">
        <div class="col-md-12">
            <div class="vedit-box">
                <div class="vedit-box-header">
                    <div class="vedit-box-title">
                        <i class="fa fa-list-alt text-primary" style="font-size: 18px;"></i>
                        <div>
                            <h3>Daftar Inventaris Aset Ruangan</h3>
                            <p>Status verifikasi fisik dan kondisi terkini setiap barang dalam ruangan</p>
                        </div>
                    </div>
                </div>

                <div class="vedit-box-body">

                    <!-- FILTER & SEARCH TOOLBAR UNIVERSAL -->
                    <div class="vedit-filter-bar">
                        <div class="vedit-search-group">
                            <i class="fa fa-search"></i>
                            <input type="text" id="searchAsetUniversal" class="vedit-search-input" placeholder="Cari nama barang, kode, merk, tipe..." onkeyup="filterAssetsLive()">
                        </div>

                        <div class="vedit-filter-controls">
                            <!-- Filter Kondisi -->
                            <select id="filterKondisiSelect" class="vedit-select" onchange="filterAssetsLive()">
                                <option value="">Semua Kondisi</option>
                                <option value="baik">Baik</option>
                                <option value="rusak ringan">Rusak Ringan</option>
                                <option value="rusak">Rusak</option>
                                <option value="rusak berat">Rusak Berat</option>
                            </select>

                            <!-- Filter Status Keberadaan -->
                            <select id="filterStatusSelect" class="vedit-select" onchange="filterAssetsLive()">
                                <option value="">Semua Status</option>
                                <option value="1">Ditemukan (Ada)</option>
                                <option value="0">Belum Ada</option>
                            </select>
                        </div>
                    </div>

                    <!-- VIEW 1: DESKTOP TABLE -->
                    <div class="vedit-desktop-table-wrap table-responsive">
                        <table class="vedit-table table table-hover" id="tableAsetDesktop">
                            <thead>
                                <tr>
                                    <th>Kode Data</th>
                                    <th>Nama Data</th>
                                    <th>Rincian Objek</th>
                                    <th>No Reg</th>
                                    <th>Merk & Tipe</th>
                                    <th>Tahun</th>
                                    <th>Kondisi</th>
                                    <th class="text-center">Status Fisik</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($rowdata)): ?>
                                    <?php foreach ($rowdata as $key): ?>
                                        <?php 
                                            $isAda = ($key->kondisi_ada == '1');
                                            $condLower = strtolower(trim($key->kondisi ?? ''));
                                            $condClass = 'cond-baik';
                                            if ($condLower == 'rusak ringan') $condClass = 'cond-rusak-ringan';
                                            elseif ($condLower == 'rusak') $condClass = 'cond-rusak';
                                            elseif ($condLower == 'rusak berat') $condClass = 'cond-rusak-berat';

                                            $searchPayload = strtolower(
                                                ($key->kode_data ?? '') . ' ' .
                                                ($key->nama_data ?? '') . ' ' .
                                                ($key->nama_shb_sub_sub_rincian_objek ?? '') . ' ' .
                                                ($key->no_register ?? '') . ' ' .
                                                ($key->merk ?? '') . ' ' .
                                                ($key->tipe ?? '') . ' ' .
                                                ($key->tahun_perolehan ?? '')
                                            );
                                        ?>
                                        <tr class="asset-row-item" 
                                            data-search="<?= htmlspecialchars($searchPayload) ?>"
                                            data-kondisi="<?= $condLower ?>"
                                            data-status="<?= $key->kondisi_ada ?>">
                                            <td><span class="kode-pill"><?= $key->kode_data ?></span></td>
                                            <td><strong><?= $key->nama_data ?></strong></td>
                                            <td><?= $key->nama_shb_sub_sub_rincian_objek ?></td>
                                            <td><?= $key->no_register ?></td>
                                            <td><?= $key->merk ?> <?= $key->tipe ?></td>
                                            <td><?= $key->tahun_perolehan ?></td>
                                            <td>
                                                <span class="cond-pill <?= $condClass ?>"><?= $key->kondisi ?></span>
                                            </td>
                                            <td class="text-center">
                                                <?php if ($isAda): ?>
                                                    <span class="status-badge-ada">
                                                        <i class="fa fa-check-circle"></i> Ditemukan
                                                    </span>
                                                <?php else: ?>
                                                    <span class="status-badge-belum">
                                                        <i class="fa fa-times-circle"></i> Belum Ada
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="text-center" style="padding: 30px; color: #94a3b8;">
                                            <i class="fa fa-inbox" style="font-size: 32px; margin-bottom: 8px;"></i>
                                            <p>Belum ada rincian aset di ruangan ini.</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- VIEW 2: MOBILE CARDS GRID -->
                    <div class="mobile-asset-grid" id="mobileAssetContainer">
                        <?php if (!empty($rowdata)): ?>
                            <?php foreach ($rowdata as $key): ?>
                                <?php 
                                    $isAda = ($key->kondisi_ada == '1');
                                    $condLower = strtolower(trim($key->kondisi ?? ''));
                                    $condClass = 'cond-baik';
                                    if ($condLower == 'rusak ringan') $condClass = 'cond-rusak-ringan';
                                    elseif ($condLower == 'rusak') $condClass = 'cond-rusak';
                                    elseif ($condLower == 'rusak berat') $condClass = 'cond-rusak-berat';

                                    $foto = (!empty($key->gambar)) ? load_image($key->gambar) : '';

                                    $searchPayload = strtolower(
                                        ($key->kode_data ?? '') . ' ' .
                                        ($key->nama_data ?? '') . ' ' .
                                        ($key->nama_shb_sub_sub_rincian_objek ?? '') . ' ' .
                                        ($key->no_register ?? '') . ' ' .
                                        ($key->merk ?? '') . ' ' .
                                        ($key->tipe ?? '') . ' ' .
                                        ($key->tahun_perolehan ?? '')
                                    );
                                ?>
                                <div class="mobile-asset-card asset-card-item" 
                                     data-search="<?= htmlspecialchars($searchPayload) ?>"
                                     data-kondisi="<?= $condLower ?>"
                                     data-status="<?= $key->kondisi_ada ?>"
                                     onclick="toggleCardDetails(this)">
                                    <div class="mobile-card-top">
                                        <div class="mobile-card-thumb">
                                            <?php if ($foto): ?>
                                                <img src="<?= $foto ?>" alt="Foto Aset">
                                            <?php else: ?>
                                                <i class="fa fa-cube"></i>
                                            <?php endif; ?>
                                        </div>
                                        <div class="mobile-card-main-info">
                                            <div class="mobile-card-objek">
                                                <?= $key->nama_shb_sub_sub_rincian_objek ?>
                                            </div>
                                            <div class="mobile-card-tags">
                                                <span class="cond-pill <?= $condClass ?>"><?= $key->kondisi ?></span>
                                                <span class="kode-pill"><?= $key->kode_data ?></span>
                                            </div>
                                        </div>
                                        <div class="mobile-card-status-col">
                                            <?php if ($isAda): ?>
                                                <span class="status-badge-ada" style="padding: 3px 8px; font-size: 10px;">
                                                    <i class="fa fa-check"></i> Ada
                                                </span>
                                            <?php else: ?>
                                                <span class="status-badge-belum" style="padding: 3px 8px; font-size: 10px;">
                                                    <i class="fa fa-close"></i> Belum
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <div class="mobile-expand-content">
                                        <p><span>Nama Data:</span> <strong><?= $key->nama_data ?></strong></p>
                                        <p><span>No. Register:</span> <strong><?= $key->no_register ?></strong></p>
                                        <p><span>Merk & Tipe:</span> <strong><?= $key->merk ?> <?= $key->tipe ?></strong></p>
                                        <p><span>Tahun Perolehan:</span> <strong><?= $key->tahun_perolehan ?></strong></p>
                                        <p><span>Nilai Perolehan:</span> <strong>Rp <?= idr($key->nilai_baru) ?></strong></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <!-- EMPTY SEARCH NOTICE -->
                    <div id="noMatchNotice" style="display: none; text-align: center; padding: 30px; color: #94a3b8;">
                        <i class="fa fa-search" style="font-size: 32px; margin-bottom: 8px;"></i>
                        <p>Tidak ada aset yang sesuai dengan kriteria pencarian atau filter.</p>
                    </div>

                </div>
            </div>
        </div>
    </div>

</div>

<!-- Modal Container -->
<div id="modal-page"></div>

<script type="text/javascript">
    // Fungsi Buka Modal Detail Aset Lainnya
    function modal(referenceId) {
        $('#modal-page').html('<div class="text-center p-5"><i class="fa fa-circle-o-notch fa-spin text-primary" style="font-size:32px;"></i><p class="mt-2 text-muted">Memuat data aset lainnya...</p></div>');

        $.ajax({
            url: '<?= $this->areaUrl."viewDetailLainnya" ?>',
            type: 'POST',
            data: {
                referenceId: referenceId,
                [csrfName]: csrfHash
            },
            success: function(response) {
                try {
                    const res = JSON.parse(response);
                    if (res.status === 'error') {
                        if (typeof toastr !== 'undefined') {
                            toastr.error(res.message);
                        } else {
                            alert(res.message);
                        }
                        $('#modal-page').empty();
                        return;
                    }
                } catch (e) {
                    $('#modal-page').html(response);
                }
            },
            error: function(xhr) {
                if (typeof toastr !== 'undefined') {
                    toastr.error('Terjadi kesalahan saat mengambil data aset lainnya.');
                } else {
                    alert('Terjadi kesalahan koneksi.');
                }
                $('#modal-page').empty();
            }
        });
    }

    // Toggle Tampilan Rincian pada Kartu Mobile
    function toggleCardDetails(cardEl) {
        var expandContent = $(cardEl).find('.mobile-expand-content');
        expandContent.slideToggle(200);
    }

    // Filter & Live Search Universal (Desktop & Mobile Synchronous)
    function filterAssetsLive() {
        var query = $('#searchAsetUniversal').val().toLowerCase().trim();
        var kondisiVal = $('#filterKondisiSelect').val().toLowerCase().trim();
        var statusVal = $('#filterStatusSelect').val().trim();

        var visibleCount = 0;

        // 1. Filter Desktop Rows
        $('.asset-row-item').each(function() {
            var searchData = $(this).attr('data-search') || '';
            var rowKondisi = $(this).attr('data-kondisi') || '';
            var rowStatus  = $(this).attr('data-status') || '';

            var matchSearch = !query || searchData.indexOf(query) !== -1;
            var matchKondisi = !kondisiVal || rowKondisi === kondisiVal;
            var matchStatus = (statusVal === '') || rowStatus === statusVal;

            if (matchSearch && matchKondisi && matchStatus) {
                $(this).show();
                visibleCount++;
            } else {
                $(this).hide();
            }
        });

        // 2. Filter Mobile Cards
        var mobileVisibleCount = 0;
        $('.asset-card-item').each(function() {
            var searchData = $(this).attr('data-search') || '';
            var cardKondisi = $(this).attr('data-kondisi') || '';
            var cardStatus  = $(this).attr('data-status') || '';

            var matchSearch = !query || searchData.indexOf(query) !== -1;
            var matchKondisi = !kondisiVal || cardKondisi === kondisiVal;
            var matchStatus = (statusVal === '') || cardStatus === statusVal;

            if (matchSearch && matchKondisi && matchStatus) {
                $(this).show();
                mobileVisibleCount++;
            } else {
                $(this).hide();
            }
        });

        // Tampilkan pesan kosong jika tidak ada yang cocok
        if (visibleCount === 0 && mobileVisibleCount === 0) {
            $('#noMatchNotice').show();
        } else {
            $('#noMatchNotice').hide();
        }
    }
</script>
