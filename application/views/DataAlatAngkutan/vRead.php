<?php
    // Lookups & Data Preparation
    $qrcode = (isset($row)) ? $row->qrcode : '';
    
    // Lokasi
    $kode_lokasi = $row->kode_lokasi;
    if (!empty($kode_lokasi)) {
        $kode_lokasi_name = $this->masterLokasiModel->get($kode_lokasi)->{$this->masterLokasiModel->label};
    } else {
        $kode_lokasi_name = '-';
    }

    // SHB Sub Sub Rincian Objek
    $shb_sub_sub_rincian_objek_id = $row->shb_sub_sub_rincian_objek_id;
    if (!empty($shb_sub_sub_rincian_objek_id)) {
        $shb_sub_sub_rincian_objek_id_name = $this->shbSubSubRincianObjekModel->get($shb_sub_sub_rincian_objek_id)->{$this->shbSubSubRincianObjekModel->label};
    } else {
        $shb_sub_sub_rincian_objek_id_name = '-';
    }

    // Kondisi
    $kondisi = $row->kondisi_id;
    if (!empty($kondisi)) {
        $kondisi_name = $this->masterKondisiModel->get($kondisi)->{$this->masterKondisiModel->label};
    } else {
        $kondisi_name = '-';
    }

    // Asal Usul
    $asal_usul = $row->asal_usul;
    if (!empty($asal_usul)) {
        $asal_usul_name = $this->masterAsalUsulModel->get($asal_usul)->{$this->masterAsalUsulModel->label};
    } else {
        $asal_usul_name = '-';
    }

    // Pegawai
    $pegawai_id = $row->pegawai_id;
    if (!empty($pegawai_id)) {
        $pegawai_id_name = $this->pegawaiModel->get($pegawai_id)->{$this->pegawaiModel->label};
    } else {
        $pegawai_id_name = '-';
    }

    // Ruangan
    $ruangan_id = $row->ruangan_id;
    if (!empty($ruangan_id)) {
        $ruangan_id_name = $this->masterRuanganModel->get($ruangan_id)->{$this->masterRuanganModel->label};
    } else {
        $ruangan_id_name = '-';
    }

    // Status
    $status = $row->status;
    if (!empty($status)) {
        $status_name = $this->masterStatusBarangModel->get($status)->{$this->masterStatusBarangModel->label};
    } else {
        $status_name = '-';
    }

    // Gambar-gambar
    $gambar_barang_img = (isset($row) && !empty($row->gambar_barang_img)) ? $row->gambar_barang_img : '';
    $gambar_stnk_img   = (isset($row) && !empty($row->gambar_stnk_img)) ? $row->gambar_stnk_img : '';
    $gambar_bpkb_img   = (isset($row) && !empty($row->gambar_bpkb_img)) ? $row->gambar_bpkb_img : '';

    $url_img_barang = load_image('data_alat_angkutan_gambar_barang/'.$gambar_barang_img);
    $has_img_barang = (!empty($gambar_barang_img) && strpos($url_img_barang, 'data:image') === false);

    $url_img_stnk = load_image('data_alat_angkutan_gambar_barang/'.$gambar_stnk_img);
    $has_img_stnk = (!empty($gambar_stnk_img) && strpos($url_img_stnk, 'data:image') === false);

    $url_img_bpkb = load_image('data_alat_angkutan_gambar_barang/'.$gambar_bpkb_img);
    $has_img_bpkb = (!empty($gambar_bpkb_img) && strpos($url_img_bpkb, 'data:image') === false);

    $url_img_qr = load_image('qrbarang/'.$qrcode);
    $has_img_qr = (!empty($qrcode) && strpos($url_img_qr, 'data:image') === false);

    // Tanggal-tanggal
    $tgl_bpkb_fmt          = !empty($row->tgl_bpkb) && $row->tgl_bpkb != '0000-00-00' ? convertDate($row->tgl_bpkb) : '-';
    $tgl_stnk_tahunan_fmt  = !empty($row->tgl_stnk_tahunan) && $row->tgl_stnk_tahunan != '0000-00-00' ? convertDate($row->tgl_stnk_tahunan) : '-';
    $tgl_stnk_5tahunan_fmt = !empty($row->tgl_stnk_lima_tahunan) && $row->tgl_stnk_lima_tahunan != '0000-00-00' ? convertDate($row->tgl_stnk_lima_tahunan) : '-';
?>

<!-- CETAK LABEL ASLI (JANGAN DIUBAH) -->
<style type="text/css">
    @media screen {
        #printSection {
            display: none;
        }
    }
    @media print {
        body * {
            visibility: hidden;
        }
        #printSection, #printSection * {
            visibility: visible;
        }
        #printSection {
            position: absolute;
            left: 0;
            top: 0;
        }
    }

    #modal table { border-collapse: collapse; }
    tr:first-child td,
    tr td:first-child {
        font-weight: bold;
    }
    #modal td {
        border-style: solid;
        border-width: 3px;
        border-color: #333333;
        padding: 2px;
    }
</style>

<!-- MODERN STYLING DETAIL ALAT ANGKUTAN -->
<style type="text/css">
    .kendaraan-detail-wrap {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        color: #1e293b;
        margin-top: 5px;
        margin-bottom: 30px;
    }

    /* 1. HERO HEADER BANNER */
    .hero-kendaraan-card {
        background: linear-gradient(135deg, #091e3a 0%, #172a45 45%, #1e3a8a 100%);
        border-radius: 16px;
        padding: 26px 28px;
        color: #ffffff;
        box-shadow: 0 12px 28px -6px rgba(15, 23, 42, 0.35);
        margin-bottom: 22px;
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.12);
    }
    .hero-kendaraan-card::before {
        content: "";
        position: absolute;
        top: -70px;
        right: -70px;
        width: 240px;
        height: 240px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(56, 189, 248, 0.28) 0%, rgba(255, 255, 255, 0) 70%);
        pointer-events: none;
    }
    .hero-kendaraan-card::after {
        content: "";
        position: absolute;
        bottom: -60px;
        left: 20%;
        width: 180px;
        height: 180px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(99, 102, 241, 0.2) 0%, rgba(255, 255, 255, 0) 70%);
        pointer-events: none;
    }
    .hero-inner {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
        position: relative;
        z-index: 2;
    }
    .hero-main-info {
        flex: 1 1 500px;
    }
    .hero-badge-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(8px);
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.6px;
        text-transform: uppercase;
        color: #38bdf8;
        border: 1px solid rgba(255, 255, 255, 0.15);
        margin-bottom: 10px;
    }
    .hero-title {
        font-size: 24px;
        font-weight: 700;
        margin: 0 0 10px 0;
        color: #ffffff;
        letter-spacing: -0.3px;
        line-height: 1.25;
    }
    
    /* Plat Nomor Badge Elegan */
    .plat-nomor-wrap {
        display: inline-flex;
        align-items: center;
        margin-bottom: 12px;
    }
    .plat-nomor-badge {
        background: #0f172a;
        color: #ffffff;
        border: 2px solid #e2e8f0;
        box-shadow: 0 3px 8px rgba(0,0,0,0.4), inset 0 1px 0 rgba(255,255,255,0.2);
        padding: 5px 16px;
        border-radius: 8px;
        font-family: "Courier New", Courier, monospace, sans-serif;
        font-size: 17px;
        font-weight: 800;
        letter-spacing: 2px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .plat-dot {
        width: 5px;
        height: 5px;
        background: #94a3b8;
        border-radius: 50%;
    }

    .hero-meta-row {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        font-size: 13px;
        color: #cbd5e1;
    }
    .hero-meta-item {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .hero-meta-item strong {
        color: #ffffff;
    }

    /* Action Buttons in Hero */
    .hero-actions-wrap {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .btn-hero-action {
        padding: 9px 16px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.25s ease;
        text-decoration: none !important;
        cursor: pointer;
        border: 1px solid transparent;
        line-height: 1.2;
    }
    .btn-hero-back {
        background: rgba(255, 255, 255, 0.12);
        border-color: rgba(255, 255, 255, 0.25);
        color: #ffffff !important;
    }
    .btn-hero-back:hover {
        background: rgba(255, 255, 255, 0.22);
        transform: translateX(-3px);
    }
    .btn-hero-edit {
        background: #f59e0b;
        color: #ffffff !important;
        border-color: #d97706;
    }
    .btn-hero-edit:hover {
        background: #d97706;
        box-shadow: 0 4px 14px rgba(245, 158, 11, 0.35);
        transform: translateY(-2px);
    }
    .btn-hero-print {
        background: linear-gradient(135deg, #0284c7, #0369a1);
        color: #ffffff !important;
        border-color: #38bdf8;
    }
    .btn-hero-print:hover {
        background: linear-gradient(135deg, #0369a1, #075985);
        box-shadow: 0 4px 14px rgba(2, 132, 199, 0.35);
        transform: translateY(-2px);
    }
    .btn-hero-pakta {
        background: linear-gradient(135deg, #059669, #047857);
        color: #ffffff !important;
        border-color: #34d399;
    }
    .btn-hero-pakta:hover {
        background: linear-gradient(135deg, #047857, #065f46);
        box-shadow: 0 4px 14px rgba(5, 150, 105, 0.35);
        transform: translateY(-2px);
    }

    /* 2. CARD PANELS & SECTIONS */
    .k-card {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.05);
        margin-bottom: 22px;
        overflow: hidden;
        transition: box-shadow 0.2s ease;
    }
    .k-card:hover {
        box-shadow: 0 6px 22px rgba(15, 23, 42, 0.08);
    }
    .k-card-header {
        padding: 16px 20px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #fafbfc;
    }
    .k-card-title {
        margin: 0;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        letter-spacing: -0.2px;
    }
    .k-card-title i {
        color: #0284c7;
        font-size: 15px;
    }
    .k-card-body {
        padding: 20px;
    }

    /* 3. KARTU GAMBAR & MEDIA */
    .vehicle-photo-box {
        position: relative;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        box-shadow: inset 0 0 12px rgba(0,0,0,0.03);
        margin-bottom: 16px;
        text-align: center;
    }
    .vehicle-photo-img {
        width: 100%;
        max-height: 230px;
        object-fit: cover;
        display: block;
        transition: transform 0.35s ease;
    }
    .vehicle-photo-box:hover .vehicle-photo-img {
        transform: scale(1.03);
    }
    .vehicle-photo-overlay {
        position: absolute;
        inset: 0;
        background: rgba(15, 23, 42, 0.45);
        opacity: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: opacity 0.25s ease;
        color: #ffffff;
        font-size: 13px;
        font-weight: 600;
        gap: 6px;
        text-decoration: none !important;
    }
    .vehicle-photo-box:hover .vehicle-photo-overlay {
        opacity: 1;
    }
    .vehicle-photo-empty {
        padding: 45px 20px;
        color: #94a3b8;
    }
    .vehicle-photo-empty i {
        font-size: 46px;
        margin-bottom: 8px;
        color: #cbd5e1;
        display: block;
    }

    /* QR Code Box */
    .qr-card-inner {
        background: #f8fafc;
        border: 1px dashed #cbd5e1;
        border-radius: 12px;
        padding: 16px;
        text-align: center;
        margin-bottom: 16px;
    }
    .qr-image-wrapper {
        display: inline-block;
        background: #ffffff;
        padding: 8px;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.06);
        border: 1px solid #e2e8f0;
        margin-bottom: 10px;
    }
    .qr-image-wrapper img {
        width: 110px;
        height: 110px;
        object-fit: contain;
        display: block;
    }
    .qr-code-text {
        font-size: 11px;
        font-family: monospace;
        color: #475569;
        font-weight: 700;
        word-break: break-all;
        margin-bottom: 12px;
    }
    .qr-action-btns {
        display: flex;
        gap: 8px;
        justify-content: center;
        flex-wrap: wrap;
    }

    /* Dokumen Berkas STNK & BPKB */
    .doc-preview-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }
    .doc-item-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px;
        text-align: center;
        transition: all 0.2s ease;
    }
    .doc-item-box:hover {
        border-color: #0284c7;
        background: #ffffff;
        box-shadow: 0 4px 12px rgba(2, 132, 199, 0.1);
    }
    .doc-thumb-wrap {
        height: 85px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #ffffff;
        border-radius: 6px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        margin-bottom: 8px;
        position: relative;
    }
    .doc-thumb-wrap img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }
    .doc-thumb-empty {
        color: #94a3b8;
        font-size: 11px;
    }
    .doc-thumb-empty i {
        font-size: 24px;
        color: #cbd5e1;
        display: block;
        margin-bottom: 4px;
    }
    .doc-item-label {
        font-size: 11px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 4px;
    }
    .doc-badge-status {
        display: inline-block;
        padding: 2px 7px;
        border-radius: 4px;
        font-size: 10px;
        font-weight: 600;
    }
    .doc-badge-available {
        background: #ecfdf5;
        color: #059669;
        border: 1px solid #a7f3d0;
    }
    .doc-badge-empty {
        background: #f1f5f9;
        color: #64748b;
        border: 1px solid #e2e8f0;
    }

    /* 4. FINANCIAL SUMMARY CARD */
    .financial-box {
        background: linear-gradient(135deg, #064e3b 0%, #065f46 60%, #047857 100%);
        border-radius: 14px;
        padding: 20px;
        color: #ffffff;
        box-shadow: 0 6px 18px rgba(6, 78, 59, 0.25);
        margin-bottom: 22px;
        position: relative;
        overflow: hidden;
    }
    .financial-box::after {
        content: "";
        position: absolute;
        top: -40px;
        right: -40px;
        width: 140px;
        height: 140px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1);
        pointer-events: none;
    }
    .financial-label {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: #a7f3d0;
        font-weight: 600;
        margin-bottom: 4px;
    }
    .financial-amount {
        font-size: 24px;
        font-weight: 800;
        color: #ffffff;
        margin-bottom: 12px;
        letter-spacing: -0.5px;
    }
    .financial-divider {
        height: 1px;
        background: rgba(255, 255, 255, 0.15);
        margin: 12px 0;
    }
    .financial-sub-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        font-size: 11px;
    }
    .financial-sub-item .sub-title {
        color: #d1fae5;
        font-size: 10px;
        margin-bottom: 2px;
    }
    .financial-sub-item .sub-val {
        color: #ffffff;
        font-weight: 700;
        font-size: 12px;
    }

    /* 5. DATA ROWS & SPEC GRID */
    .spec-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px 20px;
    }
    .spec-item {
        display: flex;
        flex-direction: column;
        border-bottom: 1px solid #f1f5f9;
        padding-bottom: 10px;
    }
    .spec-label {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748b;
        margin-bottom: 5px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .spec-label i {
        color: #94a3b8;
        font-size: 12px;
        width: 14px;
        text-align: center;
    }
    .spec-val {
        font-size: 13.5px;
        font-weight: 600;
        color: #0f172a;
        word-break: break-word;
    }
    .spec-val-highlight {
        color: #0369a1;
        font-weight: 700;
    }

    /* Nomor Mesin & Rangka Monospace Boxes */
    .security-number-box {
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        padding: 12px 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 12px;
        transition: all 0.2s ease;
    }
    .security-number-box:hover {
        background: #ffffff;
        border-color: #0284c7;
        box-shadow: 0 4px 12px rgba(2, 132, 199, 0.08);
    }
    .sec-num-left {
        display: flex;
        flex-direction: column;
    }
    .sec-num-title {
        font-size: 10.5px;
        text-transform: uppercase;
        font-weight: 700;
        color: #64748b;
        letter-spacing: 0.6px;
        margin-bottom: 3px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .sec-num-code {
        font-family: "Courier New", Courier, monospace;
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
        letter-spacing: 1.2px;
    }
    .btn-copy-code {
        background: #e2e8f0;
        border: none;
        color: #475569;
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .btn-copy-code:hover {
        background: #0284c7;
        color: #ffffff;
    }

    /* Badges Status & Kondisi */
    .badge-pill-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }
    .badge-kondisi-baik {
        background: #ecfdf5;
        color: #059669;
        border: 1px solid #a7f3d0;
    }
    .badge-kondisi-ringan {
        background: #fefce8;
        color: #d97706;
        border: 1px solid #fde047;
    }
    .badge-kondisi-berat {
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fecaca;
    }
    .badge-status-aktif {
        background: #eff6ff;
        color: #2563eb;
        border: 1px solid #bfdbfe;
    }

    /* Keterangan Box */
    .keterangan-callout {
        background: #f8fafc;
        border-left: 4px solid #0284c7;
        padding: 14px 18px;
        border-radius: 0 10px 10px 0;
        font-size: 13px;
        color: #334155;
        line-height: 1.5;
    }

    /* Responsive */
    @media (max-width: 991px) {
        .spec-grid {
            grid-template-columns: 1fr;
        }
    }
    @media (max-width: 767px) {
        .hero-kendaraan-card {
            padding: 18px 16px;
        }
        .hero-title {
            font-size: 18px;
        }
        .plat-nomor-badge {
            font-size: 15px;
            padding: 4px 12px;
        }
        .hero-actions-wrap {
            width: 100%;
        }
        .btn-hero-action {
            flex: 1 1 auto;
            justify-content: center;
        }
        .doc-preview-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<section class='content'>
    <div class='kendaraan-detail-wrap'>

        <!-- 1. HERO HEADER BANNER -->
        <div class="row">
            <div class="col-xs-12">
                <div class="hero-kendaraan-card">
                    <div class="hero-inner">
                        <div class="hero-main-info">
                            <span class="hero-badge-tag">
                                <i class="fa fa-car"></i> DATA ALAT ANGKUTAN & KENDARAAN DINAS
                            </span>

                            <h1 class="hero-title">
                                <?= !empty($row->nama_alat_angkutan) ? $row->nama_alat_angkutan : 'Nama Alat Angkutan' ?>
                            </h1>

                            <!-- Plat Nomor Kendaraan -->
                            <div class="plat-nomor-wrap">
                                <div class="plat-nomor-badge" title="Nomor Polisi Kendaraan">
                                    <span class="plat-dot"></span>
                                    <span><?= !empty($row->nomor_polisi) ? $row->nomor_polisi : 'TANPA PLAT' ?></span>
                                    <span class="plat-dot"></span>
                                </div>
                            </div>

                            <div class="hero-meta-row">
                                <div class="hero-meta-item">
                                    <i class="fa fa-barcode text-info"></i> Kode: <strong><?= $row->kode_alat_angkutan ?></strong>
                                </div>
                                <div class="hero-meta-item">
                                    <i class="fa fa-tag text-info"></i> Merk/Tipe: <strong><?= trim($row->merk.' '.$row->tipe) ?: '-' ?></strong>
                                </div>
                                <div class="hero-meta-item">
                                    <i class="fa fa-map-marker text-info"></i> Lokasi: <strong><?= $kode_lokasi_name ?></strong>
                                </div>
                                <div class="hero-meta-item">
                                    <i class="fa fa-user text-info"></i> Pemegang: <strong><?= $pegawai_id_name ?></strong>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons in Hero Header -->
                        <div class="hero-actions-wrap">
                            <a href="<?= $this->areaUrl ?>" class="btn-hero-action btn-hero-back" title="Kembali ke Daftar">
                                <i class="fa fa-arrow-left"></i> Kembali
                            </a>

                            <?php if ($this->edit): ?>
                            <a href="<?= $this->areaUrl.'edit/'.$row->id_data_alat_angkutan ?>" class="btn-hero-action btn-hero-edit" title="Edit Data Kendaraan">
                                <i class="fa fa-pencil"></i> Ubah Data
                            </a>
                            <?php endif; ?>

                            <button type="button" onclick="printPageArea('printThis')" class="btn-hero-action btn-hero-print" title="Cetak Label Fisik">
                                <i class="fa fa-print"></i> Cetak Label
                            </button>

                            <button type="button" onClick="paktaIntegritas('pakta', '<?= $row->id_data_alat_angkutan ?>')" class="btn-hero-action btn-hero-pakta" title="Cetak Pakta Integritas">
                                <i class="fa fa-file-text-o"></i> Pakta Integritas
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. MAIN CONTENT (2-COLUMN GRID) -->
        <div class="row">
            
            <!-- LEFT COLUMN: Foto, QR Code, Dokumen Fisik, Finansial -->
            <div class="col-md-4 col-sm-12">

                <!-- FOTO UTAMA KENDARAAN -->
                <div class="k-card">
                    <div class="k-card-header">
                        <h3 class="k-card-title">
                            <i class="fa fa-camera"></i> Foto Fisik Kendaraan
                        </h3>
                        <?php if ($has_img_barang): ?>
                        <span class="badge badge-success" style="font-size: 10px;">Terlampir</span>
                        <?php endif; ?>
                    </div>
                    <div class="k-card-body" style="padding-bottom: 16px;">
                        <div class="vehicle-photo-box">
                            <?php if ($has_img_barang): ?>
                                <img src="<?= $url_img_barang ?>" class="vehicle-photo-img" alt="<?= $row->nama_alat_angkutan ?>">
                                <a data-fancybox="gallery" href="<?= $url_img_barang ?>" class="vehicle-photo-overlay" title="Klik untuk memperbesar">
                                    <i class="fa fa-search-plus"></i> Lihat Foto Penuh
                                </a>
                            <?php else: ?>
                                <div class="vehicle-photo-empty">
                                    <i class="fa fa-car"></i>
                                    <span>Foto kendaraan belum diunggah</span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- QR Code & Quick Print -->
                        <div class="qr-card-inner">
                            <div class="qr-image-wrapper">
                                <?php if ($has_img_qr): ?>
                                    <a data-fancybox="gallery" href="<?= $url_img_qr ?>" title="QR Code Aset">
                                        <img src="<?= $url_img_qr ?>" alt="QR Code">
                                    </a>
                                <?php else: ?>
                                    <div style="width: 110px; height: 110px; display: flex; align-items: center; justify-content: center; background: #f1f5f9; color: #94a3b8; font-size: 11px;">
                                        <i class="fa fa-qrcode fa-2x"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="qr-code-text">
                                <?= !empty($row->kode_alat_angkutan) ? $row->kode_alat_angkutan : '-' ?>
                            </div>
                            <div class="qr-action-btns">
                                <button type="button" onclick="printPageArea('printThis')" class="btn btn-xs btn-outline blue btn-circle" title="Cetak Label Barcode">
                                    <i class="fa fa-print"></i> Cetak Label
                                </button>
                                <button type="button" onClick="paktaIntegritas('pakta', '<?= $row->id_data_alat_angkutan ?>')" class="btn btn-xs btn-outline green btn-circle" title="Cetak Pakta Integritas">
                                    <i class="fa fa-file-text-o"></i> Pakta Integritas
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- BERKAS DOKUMEN DIGITAL (STNK & BPKB) -->
                <div class="k-card">
                    <div class="k-card-header">
                        <h3 class="k-card-title">
                            <i class="fa fa-folder-open"></i> Berkas Digital Kendaraan
                        </h3>
                    </div>
                    <div class="k-card-body">
                        <div class="doc-preview-grid">
                            
                            <!-- Foto STNK -->
                            <div class="doc-item-box">
                                <div class="doc-thumb-wrap">
                                    <?php if ($has_img_stnk): ?>
                                        <a data-fancybox="gallery" href="<?= $url_img_stnk ?>" title="Gambar STNK">
                                            <img src="<?= $url_img_stnk ?>" alt="STNK">
                                        </a>
                                    <?php else: ?>
                                        <div class="doc-thumb-empty">
                                            <i class="fa fa-file-image-o"></i>
                                            <span>Tidak ada</span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="doc-item-label">Berkas STNK</div>
                                <span class="doc-badge-status <?= $has_img_stnk ? 'doc-badge-available' : 'doc-badge-empty' ?>">
                                    <?= $has_img_stnk ? '<i class="fa fa-check-circle"></i> Terunggah' : 'Belum Ada' ?>
                                </span>
                            </div>

                            <!-- Foto BPKB -->
                            <div class="doc-item-box">
                                <div class="doc-thumb-wrap">
                                    <?php if ($has_img_bpkb): ?>
                                        <a data-fancybox="gallery" href="<?= $url_img_bpkb ?>" title="Gambar BPKB">
                                            <img src="<?= $url_img_bpkb ?>" alt="BPKB">
                                        </a>
                                    <?php else: ?>
                                        <div class="doc-thumb-empty">
                                            <i class="fa fa-file-image-o"></i>
                                            <span>Tidak ada</span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="doc-item-label">Berkas BPKB</div>
                                <span class="doc-badge-status <?= $has_img_bpkb ? 'doc-badge-available' : 'doc-badge-empty' ?>">
                                    <?= $has_img_bpkb ? '<i class="fa fa-check-circle"></i> Terunggah' : 'Belum Ada' ?>
                                </span>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- RINGKASAN FINANSIAL & NILAI ASET -->
                <div class="financial-box">
                    <div class="financial-label">
                        <i class="fa fa-money"></i> Nilai Perolehan Aset
                    </div>
                    <div class="financial-amount">
                        <?= idr($row->nilai_perolehan) ?>
                    </div>
                    <div class="financial-divider"></div>
                    <div class="financial-sub-grid">
                        <div class="financial-sub-item">
                            <div class="sub-title">Nilai Baru</div>
                            <div class="sub-val"><?= idr($row->nilai_baru) ?></div>
                        </div>
                        <div class="financial-sub-item">
                            <div class="sub-title">Asal Usul</div>
                            <div class="sub-val"><?= !empty($asal_usul_name) ? $asal_usul_name : '-' ?></div>
                        </div>
                        <div class="financial-sub-item">
                            <div class="sub-title">Tahun Perolehan</div>
                            <div class="sub-val"><?= !empty($row->tahun_perolehan) ? $row->tahun_perolehan : '-' ?></div>
                        </div>
                        <div class="financial-sub-item">
                            <div class="sub-title">Satuan</div>
                            <div class="sub-val"><?= !empty($row->satuan) ? $row->satuan : 'Unit' ?></div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- RIGHT COLUMN: Spesifikasi, Identitas Fisik, Dokumen Legalitas, Penempatan -->
            <div class="col-md-8 col-sm-12">

                <!-- 1. IDENTIFIKASI NOMOR RANGKA & NOMOR MESIN -->
                <div class="k-card">
                    <div class="k-card-header">
                        <h3 class="k-card-title">
                            <i class="fa fa-shield"></i> Identifikasi Legalitas Mesin & Rangka
                        </h3>
                        <span class="text-muted" style="font-size: 11px;">Nomor Identitas Kendaraan (VIN)</span>
                    </div>
                    <div class="k-card-body">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="security-number-box">
                                    <div class="sec-num-left">
                                        <span class="sec-num-title"><i class="fa fa-hashtag text-primary"></i> Nomor Rangka (Chassis)</span>
                                        <span class="sec-num-code" id="textNomorRangka"><?= !empty($row->nomor_rangka) ? $row->nomor_rangka : '-' ?></span>
                                    </div>
                                    <?php if (!empty($row->nomor_rangka)): ?>
                                    <button type="button" class="btn-copy-code" onclick="copyValue('<?= addslashes($row->nomor_rangka) ?>', this)" title="Salin Nomor Rangka">
                                        <i class="fa fa-clone"></i>
                                    </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="security-number-box">
                                    <div class="sec-num-left">
                                        <span class="sec-num-title"><i class="fa fa-cogs text-primary"></i> Nomor Mesin (Engine)</span>
                                        <span class="sec-num-code" id="textNomorMesin"><?= !empty($row->nomor_mesin) ? $row->nomor_mesin : '-' ?></span>
                                    </div>
                                    <?php if (!empty($row->nomor_mesin)): ?>
                                    <button type="button" class="btn-copy-code" onclick="copyValue('<?= addslashes($row->nomor_mesin) ?>', this)" title="Salin Nomor Mesin">
                                        <i class="fa fa-clone"></i>
                                    </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2. SPESIFIKASI TEKNIS KENDARAAN -->
                <div class="k-card">
                    <div class="k-card-header">
                        <h3 class="k-card-title">
                            <i class="fa fa-tachometer"></i> Spesifikasi Teknis Kendaraan
                        </h3>
                    </div>
                    <div class="k-card-body">
                        <div class="spec-grid">
                            
                            <div class="spec-item">
                                <span class="spec-label"><i class="fa fa-barcode"></i> Kode Alat Angkutan</span>
                                <span class="spec-val spec-val-highlight"><?= $row->kode_alat_angkutan ?></span>
                            </div>

                            <div class="spec-item">
                                <span class="spec-label"><i class="fa fa-id-card"></i> Nomor Polisi</span>
                                <span class="spec-val">
                                    <span class="badge badge-default" style="background:#0f172a; color:#fff; font-family:monospace; font-weight:700;">
                                        <?= !empty($row->nomor_polisi) ? $row->nomor_polisi : '-' ?>
                                    </span>
                                </span>
                            </div>

                            <div class="spec-item">
                                <span class="spec-label"><i class="fa fa-industry"></i> Merk Kendaraan</span>
                                <span class="spec-val"><?= !empty($row->merk) ? $row->merk : '-' ?></span>
                            </div>

                            <div class="spec-item">
                                <span class="spec-label"><i class="fa fa-cube"></i> Tipe / Model</span>
                                <span class="spec-val"><?= !empty($row->tipe) ? $row->tipe : '-' ?></span>
                            </div>

                            <div class="spec-item">
                                <span class="spec-label"><i class="fa fa-bolt"></i> Kapasitas Mesin</span>
                                <span class="spec-val"><?= !empty($row->kapasitas_mesin) ? $row->kapasitas_mesin : '-' ?></span>
                            </div>

                            <div class="spec-item">
                                <span class="spec-label"><i class="fa fa-paint-brush"></i> Warna Kendaraan</span>
                                <span class="spec-val"><?= !empty($row->warna) ? $row->warna : '-' ?></span>
                            </div>

                            <div class="spec-item">
                                <span class="spec-label"><i class="fa fa-calendar-o"></i> Tahun Pembuatan</span>
                                <span class="spec-val"><?= !empty($row->tahun_pembuatan) ? $row->tahun_pembuatan : '-' ?></span>
                            </div>

                            <div class="spec-item">
                                <span class="spec-label"><i class="fa fa-calendar-check-o"></i> Tahun Perolehan</span>
                                <span class="spec-val"><?= !empty($row->tahun_perolehan) ? $row->tahun_perolehan : '-' ?></span>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- 3. LEGALITAS SURAT & MASA BERLAKU PAJAK -->
                <div class="k-card">
                    <div class="k-card-header">
                        <h3 class="k-card-title">
                            <i class="fa fa-file-text-o"></i> Legalitas Surat & Masa Berlaku Dokumen
                        </h3>
                    </div>
                    <div class="k-card-body">
                        <div class="spec-grid">

                            <div class="spec-item">
                                <span class="spec-label"><i class="fa fa-book"></i> Nomor BPKB</span>
                                <span class="spec-val"><?= !empty($row->nomor_bpkb) ? $row->nomor_bpkb : '-' ?></span>
                            </div>

                            <div class="spec-item">
                                <span class="spec-label"><i class="fa fa-calendar"></i> Tanggal BPKB</span>
                                <span class="spec-val"><?= $tgl_bpkb_fmt ?></span>
                            </div>

                            <div class="spec-item">
                                <span class="spec-label"><i class="fa fa-clock-o"></i> Tanggal STNK Tahunan (Pajak)</span>
                                <span class="spec-val">
                                    <?php if ($tgl_stnk_tahunan_fmt != '-'): ?>
                                        <span class="badge badge-info" style="font-size:11px;"><?= $tgl_stnk_tahunan_fmt ?></span>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </span>
                            </div>

                            <div class="spec-item">
                                <span class="spec-label"><i class="fa fa-calendar-times-o"></i> Tanggal STNK 5 Tahunan (Plat)</span>
                                <span class="spec-val">
                                    <?php if ($tgl_stnk_5tahunan_fmt != '-'): ?>
                                        <span class="badge badge-primary" style="font-size:11px;"><?= $tgl_stnk_5tahunan_fmt ?></span>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </span>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- 4. KLASIFIKASI AKUNTANSI, PENEMPATAN & PENANGGUNG JAWAB -->
                <div class="k-card">
                    <div class="k-card-header">
                        <h3 class="k-card-title">
                            <i class="fa fa-sitemap"></i> Penempatan, Pengguna & Akuntansi
                        </h3>
                    </div>
                    <div class="k-card-body">
                        <div class="spec-grid">

                            <div class="spec-item">
                                <span class="spec-label"><i class="fa fa-list-alt"></i> SHB Sub Sub Rincian Objek</span>
                                <span class="spec-val"><?= $shb_sub_sub_rincian_objek_id_name ?></span>
                            </div>

                            <div class="spec-item">
                                <span class="spec-label"><i class="fa fa-building-o"></i> Kode Lokasi / SKPD</span>
                                <span class="spec-val"><?= $kode_lokasi_name ?></span>
                            </div>

                            <div class="spec-item">
                                <span class="spec-label"><i class="fa fa-door-open fa-home"></i> Ruangan Penempatan</span>
                                <span class="spec-val"><?= $ruangan_id_name ?></span>
                            </div>

                            <div class="spec-item">
                                <span class="spec-label"><i class="fa fa-user-circle-o"></i> Pegawai Penanggung Jawab</span>
                                <span class="spec-val"><?= $pegawai_id_name ?></span>
                            </div>

                            <div class="spec-item">
                                <span class="spec-label"><i class="fa fa-heartbeat"></i> Kondisi Fisik</span>
                                <span class="spec-val">
                                    <?php
                                        $kondisi_low = strtolower($kondisi_name);
                                        $kondisi_cls = 'badge-kondisi-baik';
                                        if (strpos($kondisi_low, 'berat') !== false) {
                                            $kondisi_cls = 'badge-kondisi-berat';
                                        } elseif (strpos($kondisi_low, 'ringan') !== false || strpos($kondisi_low, 'sedang') !== false) {
                                            $kondisi_cls = 'badge-kondisi-ringan';
                                        }
                                    ?>
                                    <span class="badge-pill-status <?= $kondisi_cls ?>">
                                        <i class="fa fa-circle" style="font-size:7px;"></i> <?= $kondisi_name ?>
                                    </span>
                                </span>
                            </div>

                            <div class="spec-item">
                                <span class="spec-label"><i class="fa fa-check-square-o"></i> Status Barang</span>
                                <span class="spec-val">
                                    <span class="badge-pill-status badge-status-aktif">
                                        <i class="fa fa-info-circle"></i> <?= $status_name ?>
                                    </span>
                                </span>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- 5. KETERANGAN / CATATAN TAMBAHAN -->
                <div class="k-card">
                    <div class="k-card-header">
                        <h3 class="k-card-title">
                            <i class="fa fa-commenting-o"></i> Catatan & Keterangan
                        </h3>
                    </div>
                    <div class="k-card-body">
                        <div class="keterangan-callout">
                            <?= !empty($row->keterangan) ? nl2br(htmlspecialchars($row->keterangan)) : '<em>Tidak ada catatan tambahan untuk alat angkutan ini.</em>' ?>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>
</section>

<!-- MODAL CETAK LABEL ASLI (TIDAK BOLEH DIGANTI/DIRUBAH STRUKTURNYA) -->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div id="printThis" class="modal-body">
                <table style="border-collapse:collapse;">
                    <tr>
                        <td style="border-style:solid; border-width:3px; border-color:#333333; padding:2px;">
                            <table cellpadding="2" cellspacing="2" style="border-collapse:collapse;">
                                <tbody>
                                    <tr>
                                        <td rowspan="2" style="border-style:solid; border-width:3px; border-color:#333333; padding:2px;">
                                            <img class="btn no-space" style="max-width: 70px; max-height: 70px;" src="<?php echo load_image($label->qrcode); ?>" alt="Image">
                                        </td>
                                        <td align="center" valign="middle" style="border-style:solid; border-width:3px; border-color:#333333; padding:2px;">
                                            <?= $label->label1; ?>
                                        </td>
                                        <td rowspan="2" style="border-style:solid; border-width:3px; border-color:#333333; padding:2px;">
                                            <img class="btn no-space" style="max-width: 70px; max-height: 70px;" src="<?php echo base_url('assets/global/img/sumenep.jpg') ?>" alt="Image">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td align="center" valign="middle" style="border-style:solid; border-width:3px; border-color:#333333; padding:2px;">
                                            <?= $label->label2; ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td align="center" valign="middle" colspan="3" style="border-style:solid; border-width:3px; border-color:#333333; padding:2px;">
                                            <?php 
                                                $instansi_label = (isset($label->nama_lokasi) && stripos(trim($label->nama_lokasi), 'puskesmas') === 0) ? 'DINAS KESEHATAN' : 'SEKRETARIAT DAERAH';
                                            ?>
                                            <font style="font-family: Arial, Helvetica, sans-serif; font-size:70%"><?= $instansi_label; ?> <?= $label->nama_lokasi; ?></font>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<div id="modal-form"></div>

<script type="text/javascript">
    function paktaIntegritas(tipe, referenceId) {
        $('#modal-form').load('<?= $this->areaUrl."CetakDokumenModal" ?>', { tipe: tipe, referenceId: referenceId, [csrfName]: csrfHash }, function(){});
    }

    function printPageArea(areaID) {
        var printContent = document.getElementById(areaID).innerHTML;
        var originalContent = document.body.innerHTML;
        document.body.innerHTML = printContent;
        window.print();
        document.body.innerHTML = originalContent;
    }

    function copyValue(text, btnElem) {
        if (!navigator.clipboard) {
            var tempInput = document.createElement("input");
            tempInput.value = text;
            document.body.appendChild(tempInput);
            tempInput.select();
            document.execCommand("copy");
            document.body.removeChild(tempInput);
        } else {
            navigator.clipboard.writeText(text);
        }
        
        if (btnElem) {
            var originalHtml = btnElem.innerHTML;
            btnElem.innerHTML = '<i class="fa fa-check" style="color:#059669;"></i>';
            setTimeout(function(){
                btnElem.innerHTML = originalHtml;
            }, 1500);
        }
    }
</script>