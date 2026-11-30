<style type="text/css">
/* ==========================================================================
   MODERN & PROFESSIONAL FULL-WIDTH MODAL: DATA ASET LAINNYA
   ========================================================================== */

/* Full-width Modal Dialog */
#tujuan-modal .modal-dialog.modal-full {
    width: 96% !important;
    max-width: 97% !important;
    margin: 15px auto !important;
}

@media (max-width: 991px) {
    #tujuan-modal .modal-dialog.modal-full {
        width: 96% !important;
        margin: 10px auto !important;
    }
}

#tujuan-modal .modal-content {
    border: none;
    border-radius: 16px;
    box-shadow: 0 25px 60px -15px rgba(15, 23, 42, 0.45);
    overflow: hidden;
    background: #ffffff;
}

/* Modern Gradient Header */
.modern-modal-header {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 60%, #312e81 100%);
    padding: 18px 28px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.modal-header-branding {
    display: flex;
    align-items: center;
    gap: 16px;
}

.modal-header-icon {
    width: 46px;
    height: 46px;
    border-radius: 12px;
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #60a5fa;
    font-size: 22px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    flex-shrink: 0;
}

.modal-header-text h4 {
    margin: 0;
    color: #ffffff;
    font-size: 19px;
    font-weight: 700;
    letter-spacing: -0.3px;
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.modal-header-text p {
    margin: 3px 0 0 0;
    color: #94a3b8;
    font-size: 13px;
    font-weight: 400;
}

.modal-count-badge {
    display: inline-flex;
    align-items: center;
    background: rgba(99, 102, 241, 0.25);
    color: #c7d2fe;
    border: 1px solid rgba(165, 180, 252, 0.35);
    font-size: 12px;
    font-weight: 600;
    padding: 3px 10px;
    border-radius: 20px;
}

.modern-modal-close {
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.15);
    color: #cbd5e1 !important;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    line-height: 1;
    cursor: pointer;
    transition: all 0.2s ease;
    opacity: 1 !important;
    padding: 0;
    margin: 0;
}

.modern-modal-close:hover {
    background: rgba(239, 68, 68, 0.2);
    border-color: rgba(239, 68, 68, 0.4);
    color: #f87171 !important;
    transform: rotate(90deg);
}

/* Modal Body */
#tujuan-modal .modal-body {
    padding: 22px 28px;
    background: #f8fafc;
}

/* Search Toolbar */
.modal-search-wrapper {
    background: #ffffff;
    border-radius: 12px;
    padding: 12px 18px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.02);
    margin-bottom: 18px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    flex-wrap: wrap;
}

.modal-search-box {
    position: relative;
    flex: 1;
    min-width: 280px;
}

.modal-search-box i {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    font-size: 14px;
}

.modal-search-input {
    width: 100%;
    padding: 9px 16px 9px 40px;
    border: 1.5px solid #e2e8f0;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 500;
    color: #1e293b;
    background: #f8fafc;
    transition: all 0.2s ease;
}

.modal-search-input:focus {
    outline: none;
    border-color: #6366f1;
    background: #ffffff;
    box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.12);
}

.modal-search-stats {
    font-size: 12.5px;
    color: #64748b;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 6px;
}

/* Desktop Full Table */
.modern-modal-table-container {
    background: #ffffff;
    border-radius: 14px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
    overflow: hidden;
}

.modern-modal-table {
    margin-bottom: 0;
    border-collapse: separate;
    border-spacing: 0;
    width: 100%;
}

.modern-modal-table thead th {
    background: #1e293b !important;
    color: #f1f5f9 !important;
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    padding: 13px 14px;
    border: none !important;
    vertical-align: middle;
    white-space: nowrap;
}

.modern-modal-table tbody td {
    padding: 12px 14px;
    font-size: 13px;
    color: #334155;
    border-top: 1px solid #f1f5f9;
    border-bottom: none;
    border-left: none;
    border-right: none;
    vertical-align: middle;
    transition: background 0.15s ease;
}

.modern-modal-table tbody tr:hover td {
    background-color: #f8fafc;
}

/* Badges & Elements */
.badge-reg {
    display: inline-block;
    padding: 4px 9px;
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    font-size: 12px;
    font-weight: 600;
    background: #eff6ff;
    color: #2563eb;
    border: 1px solid #dbeafe;
    border-radius: 6px;
}

.badge-room-source {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    font-size: 12px;
    font-weight: 600;
    background: #fdf4ff;
    color: #9333ea;
    border: 1px solid #f5d0fe;
    border-radius: 6px;
}

.val-currency {
    font-weight: 700;
    color: #059669;
    font-size: 13px;
}

/* QR Code Thumbnail Preview */
.qr-thumb-box {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    padding: 4px;
    background: #ffffff;
    border: 1.5px solid #e2e8f0;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
    transition: all 0.25s ease;
    cursor: pointer;
    text-decoration: none !important;
}

.qr-thumb-box:hover {
    border-color: #6366f1;
    transform: translateY(-2px);
    box-shadow: 0 8px 16px rgba(99, 102, 241, 0.18);
}

.qr-thumb-img {
    border-radius: 6px;
    display: block;
    width: 65px;
    height: 65px;
    object-fit: contain;
    background: #ffffff;
}

.qr-zoom-pill {
    position: absolute;
    bottom: 5px;
    right: 5px;
    background: rgba(15, 23, 42, 0.85);
    color: #ffffff;
    font-size: 10px;
    padding: 2px 4px;
    border-radius: 4px;
    line-height: 1;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Empty State */
.empty-asset-state {
    text-align: center;
    padding: 50px 20px;
    background: #ffffff;
    border-radius: 14px;
    border: 1.5px dashed #cbd5e1;
}

.empty-asset-icon {
    width: 64px;
    height: 64px;
    border-radius: 50%;
    background: #f1f5f9;
    color: #94a3b8;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    margin-bottom: 14px;
}

.empty-asset-title {
    font-size: 16px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 4px;
}

.empty-asset-desc {
    font-size: 13px;
    color: #64748b;
    max-width: 400px;
    margin: 0 auto;
}

/* Mobile Responsive Cards */
.mobile-aset-cards {
    display: none;
}

@media (max-width: 991px) {
    .modern-modal-table-container {
        display: none;
    }
    
    .mobile-aset-cards {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }
    
    .mobile-aset-card {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 6px rgba(0,0,0,0.03);
        padding: 16px;
    }

    .mobile-aset-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 10px;
    }

    .mobile-aset-title {
        font-size: 14.5px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.3;
    }

    .mobile-aset-sub {
        font-size: 12px;
        color: #64748b;
        margin-top: 3px;
    }

    .mobile-aset-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        background: #f8fafc;
        border-radius: 10px;
        padding: 10px 12px;
        margin-bottom: 12px;
    }

    .mobile-grid-item {
        display: flex;
        flex-direction: column;
    }

    .mobile-grid-label {
        font-size: 10.5px;
        font-weight: 600;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .mobile-grid-value {
        font-size: 12.5px;
        font-weight: 600;
        color: #1e293b;
        margin-top: 2px;
    }

    .mobile-aset-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 10px;
        border-top: 1px dashed #e2e8f0;
    }
}

/* Modal Footer */
.modern-modal-footer {
    background: #ffffff;
    border-top: 1px solid #e2e8f0;
    padding: 16px 28px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
}

.modal-footer-info {
    font-size: 13px;
    color: #64748b;
    display: flex;
    align-items: center;
    gap: 8px;
}

.modal-footer-info i {
    color: #3b82f6;
}

.btn-close-modal {
    background: linear-gradient(135deg, #1e293b, #0f172a);
    color: #ffffff !important;
    border: none;
    padding: 9px 24px;
    border-radius: 10px;
    font-size: 13.5px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 4px 10px rgba(15, 23, 42, 0.2);
    transition: all 0.2s ease;
    cursor: pointer;
}

.btn-close-modal:hover {
    background: linear-gradient(135deg, #334155, #1e293b);
    box-shadow: 0 6px 14px rgba(15, 23, 42, 0.3);
    transform: translateY(-1px);
}
</style>

<div class="modal fade" id="tujuan-modal" role="dialog" aria-hidden="true" tabindex="-1">
    <div class="modal-dialog modal-full">
        <div class="modal-content">
            
            <!-- Modern Header -->
            <div class="modern-modal-header">
                <div class="modal-header-branding">
                    <div class="modal-header-icon">
                        <i class="fa fa-cubes"></i>
                    </div>
                    <div class="modal-header-text">
                        <h4>
                            DATA ASET LAINNYA
                            <span class="modal-count-badge">
                                <?= !empty($aset_lainnya) ? count($aset_lainnya) : 0 ?> Item Terdata
                            </span>
                        </h4>
                        <p>Daftar aset fisik di ruangan ini yang teregistrasi dari ruangan atau lokasi lain</p>
                    </div>
                </div>
                <button type="button" class="modern-modal-close" data-dismiss="modal" aria-label="Close" id="btn-x-modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- Modern Body -->
            <div class="modal-body">
                
                <?php if (!empty($aset_lainnya)): ?>
                    <!-- Search Toolbar -->
                    <div class="modal-search-wrapper">
                        <div class="modal-search-box">
                            <i class="fa fa-search"></i>
                            <input type="text" id="filter-aset-modal" class="modal-search-input" placeholder="Cari nama aset, no register, merk, atau ruangan asal...">
                        </div>
                        <div class="modal-search-stats">
                            <i class="fa fa-info-circle text-muted"></i>
                            <span>Menampilkan <strong id="visible-count"><?= count($aset_lainnya) ?></strong> dari <?= count($aset_lainnya) ?> item</span>
                        </div>
                    </div>

                    <!-- Desktop Full Table -->
                    <div class="modern-modal-table-container">
                        <div class="table-responsive" style="margin-bottom: 0;">
                            <table class="table modern-modal-table" id="table-aset-modal">
                                <thead>
                                    <tr>
                                        <th style="width: 3%; text-align: center;">No</th>
                                        <th style="width: 17%;">Nama Data</th>
                                        <th style="width: 18%;">Rincian Objek</th>
                                        <th style="width: 10%; text-align: center;">No Register</th>
                                        <th style="width: 12%;">Merk / Tipe</th>
                                        <th style="width: 7%; text-align: center;">Tahun</th>
                                        <th style="width: 13%; text-align: right;">Nilai Aset</th>
                                        <th style="width: 12%;">Ruangan Asal</th>
                                        <th style="width: 8%; text-align: center;">QRCode</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $no = 1;
                                    $CI =& get_instance();
                                    foreach ($aset_lainnya as $key): 
                                        // 1. Format Nama Data
                                        if ($key->qrcode === '1') {
                                            $nama_data = decimalToHexBcmath($key->nama_data);
                                        } else {
                                            $nama_data = $key->nama_data;
                                        }

                                        // 2. Resolve QR Code Path & Image
                                        $target_qr_path = '';
                                        if (!empty($key->qrcode) && $key->qrcode !== '1') {
                                            $target_qr_path = $key->qrcode;
                                        } elseif (!empty($key->qrcode_file)) {
                                            $target_qr_path = $key->qrcode_file;
                                        }

                                        $qr_img_src = '';
                                        if (!empty($target_qr_path)) {
                                            $qr_clean = preg_replace('/^qrbarang\/|\.png$/i', '', $target_qr_path);
                                            $disk_path = FCPATH . 'uploads/' . $target_qr_path;
                                            
                                            // Generate automatically if file does not exist on disk
                                            if (!file_exists($disk_path) && !empty($qr_clean)) {
                                                $dir = dirname($disk_path);
                                                if (!is_dir($dir)) {
                                                    @mkdir($dir, 0777, true);
                                                }
                                                if (!isset($CI->ciqrcode)) {
                                                    $CI->load->library('ciqrcode');
                                                }
                                                @$CI->ciqrcode->generate([
                                                    'data'     => $qr_clean,
                                                    'level'    => 'H',
                                                    'size'     => 10,
                                                    'savename' => $disk_path
                                                ]);
                                            }

                                            if (file_exists($disk_path)) {
                                                $qr_img_src = base_url('uploads/' . $target_qr_path);
                                            } else {
                                                $qr_img_src = 'https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=' . urlencode($qr_clean);
                                            }
                                        }

                                        $search_text = strtolower(
                                            $nama_data . ' ' . 
                                            $key->nama_shb_sub_sub_rincian_objek . ' ' . 
                                            $key->no_register . ' ' . 
                                            $key->merk . ' ' . 
                                            $key->tipe . ' ' . 
                                            $key->nama_ruangan
                                        );
                                    ?>
                                    <tr class="modal-row-item" data-search="<?= htmlspecialchars($search_text) ?>">
                                        <td class="text-center text-muted" style="font-weight: 600;"><?= $no++ ?></td>
                                        <td>
                                            <div style="font-weight: 700; color: #0f172a; word-break: break-all;"><?= $nama_data ?></div>
                                        </td>
                                        <td>
                                            <div style="font-size: 12px; color: #475569;"><?= !empty($key->nama_shb_sub_sub_rincian_objek) ? $key->nama_shb_sub_sub_rincian_objek : '-' ?></div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge-reg"><?= !empty($key->no_register) ? $key->no_register : '-' ?></span>
                                        </td>
                                        <td>
                                            <div style="font-weight: 600; color: #1e293b;"><?= !empty($key->merk) ? $key->merk : '-' ?></div>
                                            <div style="font-size: 11.5px; color: #64748b;"><?= !empty($key->tipe) ? $key->tipe : '' ?></div>
                                        </td>
                                        <td class="text-center">
                                            <span class="text-muted" style="font-weight: 600;"><?= !empty($key->tahun_perolehan) ? $key->tahun_perolehan : '-' ?></span>
                                        </td>
                                        <td class="text-right">
                                            <span class="val-currency"><?= !empty($key->nilai_baru) ? idr($key->nilai_baru) : 'Rp 0' ?></span>
                                        </td>
                                        <td>
                                            <?php if (!empty($key->nama_ruangan)): ?>
                                                <span class="badge-room-source">
                                                    <i class="fa fa-map-marker"></i> <?= $key->nama_ruangan ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted" style="font-size: 12px;">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <?php if (!empty($qr_img_src)): ?>
                                                <a data-fancybox="gallery" href="<?= $qr_img_src ?>" class="qr-thumb-box" title="Klik untuk memperbesar QR Code">
                                                    <img class="qr-thumb-img" src="<?= $qr_img_src ?>" alt="QR Code">
                                                    <div class="qr-zoom-pill"><i class="fa fa-search-plus"></i></div>
                                                </a>
                                            <?php else: ?>
                                                <span class="badge badge-default" style="font-size: 10px;">No QR</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Mobile Responsive Cards -->
                    <div class="mobile-aset-cards" id="mobile-cards-modal">
                        <?php 
                        foreach ($aset_lainnya as $key): 
                            if ($key->qrcode === '1') {
                                $nama_data = decimalToHexBcmath($key->nama_data);
                            } else {
                                $nama_data = $key->nama_data;
                            }

                            $target_qr_path = '';
                            if (!empty($key->qrcode) && $key->qrcode !== '1') {
                                $target_qr_path = $key->qrcode;
                            } elseif (!empty($key->qrcode_file)) {
                                $target_qr_path = $key->qrcode_file;
                            }

                            $qr_img_src = '';
                            if (!empty($target_qr_path)) {
                                $qr_clean = preg_replace('/^qrbarang\/|\.png$/i', '', $target_qr_path);
                                $disk_path = FCPATH . 'uploads/' . $target_qr_path;
                                if (file_exists($disk_path)) {
                                    $qr_img_src = base_url('uploads/' . $target_qr_path);
                                } else {
                                    $qr_img_src = 'https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=' . urlencode($qr_clean);
                                }
                            }

                            $search_text = strtolower(
                                $nama_data . ' ' . 
                                $key->nama_shb_sub_sub_rincian_objek . ' ' . 
                                $key->no_register . ' ' . 
                                $key->merk . ' ' . 
                                $key->tipe . ' ' . 
                                $key->nama_ruangan
                            );
                        ?>
                        <div class="mobile-aset-card modal-row-item" data-search="<?= htmlspecialchars($search_text) ?>">
                            <div class="mobile-aset-top">
                                <div>
                                    <div class="mobile-aset-title"><?= $nama_data ?></div>
                                    <div class="mobile-aset-sub"><?= !empty($key->nama_shb_sub_sub_rincian_objek) ? $key->nama_shb_sub_sub_rincian_objek : '-' ?></div>
                                </div>
                                <span class="badge-reg"><?= !empty($key->no_register) ? $key->no_register : '-' ?></span>
                            </div>

                            <div class="mobile-aset-grid">
                                <div class="mobile-grid-item">
                                    <span class="mobile-grid-label">Merk / Tipe</span>
                                    <span class="mobile-grid-value"><?= !empty($key->merk) ? $key->merk : '-' ?> <?= !empty($key->tipe) ? '('.$key->tipe.')' : '' ?></span>
                                </div>
                                <div class="mobile-grid-item">
                                    <span class="mobile-grid-label">Tahun Perolehan</span>
                                    <span class="mobile-grid-value"><?= !empty($key->tahun_perolehan) ? $key->tahun_perolehan : '-' ?></span>
                                </div>
                                <div class="mobile-grid-item">
                                    <span class="mobile-grid-label">Nilai Aset</span>
                                    <span class="mobile-grid-value val-currency"><?= !empty($key->nilai_baru) ? idr($key->nilai_baru) : 'Rp 0' ?></span>
                                </div>
                                <div class="mobile-grid-item">
                                    <span class="mobile-grid-label">Ruangan Asal</span>
                                    <span class="mobile-grid-value">
                                        <?php if (!empty($key->nama_ruangan)): ?>
                                            <span class="badge-room-source" style="padding: 2px 6px; font-size: 11px;">
                                                <i class="fa fa-map-marker"></i> <?= $key->nama_ruangan ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </span>
                                </div>
                            </div>

                            <div class="mobile-aset-footer">
                                <span style="font-size: 11.5px; color: #94a3b8;">Ketuk QR Code untuk preview</span>
                                <?php if (!empty($qr_img_src)): ?>
                                    <a data-fancybox="gallery" href="<?= $qr_img_src ?>" class="qr-thumb-box" title="Perbesar QR Code">
                                        <img src="<?= $qr_img_src ?>" alt="QR Code" style="width: 44px; height: 44px; object-fit: contain;">
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- No Results Message when Filtering -->
                    <div id="no-search-results" class="empty-asset-state" style="display: none; margin-top: 15px;">
                        <div class="empty-asset-icon">
                            <i class="fa fa-search"></i>
                        </div>
                        <div class="empty-asset-title">Data Tidak Ditemukan</div>
                        <div class="empty-asset-desc">Tidak ada data aset lainnya yang cocok dengan kata kunci pencarian Anda.</div>
                    </div>

                <?php else: ?>
                    <!-- Empty State If No Data -->
                    <div class="empty-asset-state">
                        <div class="empty-asset-icon">
                            <i class="fa fa-check-circle-o" style="color: #10b981;"></i>
                        </div>
                        <div class="empty-asset-title">Tidak Ada Aset Lainnya</div>
                        <div class="empty-asset-desc">Semua aset yang terpindai di ruangan ini sudah sesuai dengan daftar inventaris asli ruangan.</div>
                    </div>
                <?php endif; ?>

            </div>

            <!-- Modern Footer -->
            <div class="modern-modal-footer">
                <div class="modal-footer-info">
                    <i class="fa fa-shield"></i>
                    <span>Sistem Validasi & Rekonsiliasi Aset Ruangan (KIB)</span>
                </div>
                <div>
                    <button type="button" class="btn-close-modal" data-dismiss="modal" id="tutup-modal">
                        <i class="fa fa-check"></i> Tutup & Perbarui Data
                    </button>
                </div>
            </div>

        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<script>
    // Initialize Modal
    $('#tujuan-modal').modal('show');

    // Reload handler on closing
    $('#tutup-modal, #btn-x-modal').click(function(){
        window.location.reload();
    });

    // When modal is hidden via backdrop or ESC, reload parent page
    $('#tujuan-modal').on('hidden.bs.modal', function () {
        window.location.reload();
    });

    // Ensure fancybox is active on modal images
    if (typeof $.fn.fancybox !== 'undefined') {
        $('[data-fancybox="gallery"]').fancybox();
    }

    // Live search filter inside modal
    $('#filter-aset-modal').on('keyup', function() {
        var query = $(this).val().toLowerCase().trim();
        var visibleCount = 0;

        $('.modal-row-item').each(function() {
            var rowSearch = $(this).attr('data-search') || '';
            if (rowSearch.indexOf(query) !== -1) {
                $(this).show();
                visibleCount++;
            } else {
                $(this).hide();
            }
        });

        var desktopVisible = $('#table-aset-modal tbody tr.modal-row-item:visible').length;
        $('#visible-count').text(desktopVisible);

        if (desktopVisible === 0 && query !== '') {
            $('#no-search-results').show();
            $('.modern-modal-table-container').hide();
        } else {
            $('#no-search-results').hide();
            if ($(window).width() >= 992) {
                $('.modern-modal-table-container').show();
            }
        }
    });

    // Inputmask & Datepicker plugin init (safeguarded)
    if ($.fn.inputmask) {
        $(".mask-no-rekening").inputmask({
            "mask": "9",
            "repeat": 15,
            "greedy": false
        });
    }

    if ($.fn.datepicker && typeof App !== 'undefined') {
        $('.date-picker').datepicker({
            rtl: App.isRTL(),
            orientation: "left",
            format: 'yyyy-mm-dd',
            autoclose: true
        });
    }
</script>