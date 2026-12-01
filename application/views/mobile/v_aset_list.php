<?php
$cfg = isset($cfg) ? $cfg : array('kib'=>'KIB','title'=>'Data Aset','icon'=>'fa-cubes','color'=>'#0b4f78','bg'=>'#eff6ff');
$total_items      = isset($total_items) ? (int) $total_items : 0;
$total_nilai      = isset($total_nilai) ? (float) $total_nilai : 0;
$has_status_label = !empty($has_status_label);
$labeled_items    = isset($labeled_items) ? (int) $labeled_items : 0;
$labeled_nilai    = isset($labeled_nilai) ? (float) $labeled_nilai : 0;
$pct_label_items  = isset($pct_label_items) ? (float) $pct_label_items : 0;
$pct_label_nilai  = isset($pct_label_nilai) ? (float) $pct_label_nilai : 0;
$is_kib_b         = (isset($cfg['kib']) && $cfg['kib'] === 'KIB B');
$is_tanah         = (isset($jenis) && $jenis === 'tanah');
$mapped_count     = isset($mapped_count) ? (int) $mapped_count : 0;
?>

<?php if ($is_tanah): ?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<?php endif; ?>

<style>
<?php if ($is_tanah): ?>
    .tanah-all-bar {
        margin-top: 12px;
        padding-top: 10px;
        border-top: 1px dashed rgba(255, 255, 255, 0.25);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }
    .tanah-all-btn {
        background: #ffffff;
        color: #065f46;
        border: none;
        border-radius: 11px;
        padding: 8px 12px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        flex-shrink: 0;
    }
    .bs-tanah-map-box {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-radius: 16px;
        padding: 12px;
        margin-bottom: 14px;
    }
    .bs-tanah-map-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 8px;
    }
    .bs-tanah-map-title {
        font-size: 12px;
        font-weight: 800;
        color: #065f46;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .tanah-map-canvas {
        width: 100%;
        height: 220px;
        border-radius: 12px;
        border: 1px solid #a7f3d0;
        overflow: hidden;
        z-index: 1;
        background: #e2e8f0;
        transition: height 0.2s ease;
    }
    .tanah-map-canvas.drawing {
        height: 330px;
        border: 2px solid #f59e0b;
    }
    .tanah-poly-toolbar {
        display: none;
        margin-top: 8px;
        padding: 10px;
        border-radius: 12px;
        background: #fffbeb;
        border: 1px solid #fde68a;
    }
    .tanah-poly-stats {
        font-size: 11.5px;
        font-weight: 800;
        color: #92400e;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 6px;
    }
    .tanah-poly-btns {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 8px;
    }
    .tanah-vertex-icon {
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background: #facc15;
        border: 2.5px solid #065f46;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.45);
    }
    .tanah-map-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 8px;
    }
    .tanah-mini-btn {
        flex: 1;
        min-width: 96px;
        border: 1px solid #86efac;
        background: #ffffff;
        color: #065f46;
        border-radius: 9px;
        padding: 7px 8px;
        font-family: inherit;
        font-size: 11.5px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        text-decoration: none;
    }
    .tanah-mini-btn.gmaps {
        background: #ecfdf5;
        border-color: #34d399;
        color: #047857;
    }
    .tanah-coord-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        margin-top: 9px;
    }
    .tanah-field-lbl {
        display: block;
        font-size: 10.5px;
        font-weight: 700;
        color: #475569;
        margin-bottom: 3px;
    }
    .tanah-input {
        width: 100%;
        height: 38px;
        padding: 0 10px;
        border-radius: 9px;
        border: 1.5px solid #cbd5e1;
        background: #ffffff;
        font-family: inherit;
        font-size: 12.5px;
        color: #0f172a;
        outline: none;
    }
    .tanah-input:focus {
        border-color: #059669;
    }
    .tanah-save-btn {
        width: 100%;
        height: 40px;
        margin-top: 9px;
        border: none;
        border-radius: 11px;
        background: linear-gradient(135deg, #047857, #10b981);
        color: #ffffff;
        font-family: inherit;
        font-size: 13px;
        font-weight: 800;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }
    .tanah-all-canvas {
        width: 100%;
        height: 60vh;
        border-radius: 14px;
        border: 1px solid #cbd5e1;
        overflow: hidden;
        z-index: 1;
        background: #e2e8f0;
    }
<?php endif; ?>
    .al-back-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 12px;
    }

    .al-back-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 12px;
        border-radius: 11px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        color: #0f172a;
        font-size: 12.5px;
        font-weight: 700;
        text-decoration: none;
    }

    .al-kib-pill {
        font-size: 11.5px;
        font-weight: 800;
        padding: 5px 11px;
        border-radius: 999px;
        background: <?= $cfg['bg'] ?>;
        color: <?= $cfg['color'] ?>;
    }

    .al-summary-card {
        background: linear-gradient(140deg, #07162b 0%, #0d2c54 60%, #0e5a74 100%);
        color: #ffffff;
        border-radius: 20px;
        padding: 18px;
        margin-bottom: 14px;
        box-shadow: 0 10px 24px rgba(7, 22, 43, 0.22);
    }

    .al-sum-top {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .al-sum-icon {
        width: 44px;
        height: 44px;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }

    .al-sum-title {
        font-size: 16px;
        font-weight: 800;
        line-height: 1.25;
    }

    .al-sum-sub {
        font-size: 12px;
        color: #bae6fd;
        margin-top: 2px;
    }

    .al-sum-val {
        margin-top: 14px;
        padding-top: 12px;
        border-top: 1px solid rgba(255, 255, 255, 0.14);
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 8px;
    }

    .al-sum-val span {
        font-size: 11.5px;
        color: #cbd5e1;
    }

    .al-sum-val strong {
        font-size: 17px;
        font-weight: 800;
        color: #ffffff;
    }

    .al-label-stats {
        margin-top: 12px;
        padding-top: 12px;
        border-top: 1px dashed rgba(255, 255, 255, 0.18);
        display: flex;
        flex-direction: column;
        gap: 9px;
    }

    .al-ls-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        font-size: 11.5px;
        color: #e0f2fe;
    }

    .al-ls-row strong {
        color: #ffffff;
        font-weight: 800;
    }

    .al-ls-pct {
        display: inline-block;
        padding: 2px 7px;
        border-radius: 999px;
        background: rgba(52, 211, 153, 0.22);
        color: #6ee7b7;
        font-size: 10.5px;
        font-weight: 800;
        margin-left: 4px;
    }

    .al-ls-bar {
        height: 6px;
        border-radius: 99px;
        background: rgba(255, 255, 255, 0.14);
        overflow: hidden;
        margin-top: 4px;
    }

    .al-ls-bar > span {
        display: block;
        height: 100%;
        border-radius: 99px;
        background: linear-gradient(90deg, #34d399, #38bdf8);
        transition: width 0.3s ease;
    }

    /* Search box */
    .al-search-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 12px;
        margin-bottom: 14px;
        box-shadow: 0 3px 10px rgba(15, 23, 42, 0.03);
    }

    .al-search-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }

    .al-search-wrap .fa-search {
        position: absolute;
        left: 14px;
        color: #94a3b8;
        font-size: 14px;
    }

    .al-search-input {
        width: 100%;
        height: 44px;
        padding: 0 38px 0 40px;
        border-radius: 12px;
        border: 1.5px solid #e2e8f0;
        background: #f8fafc;
        font-family: inherit;
        font-size: 15px;
        color: #0f172a;
        outline: none;
    }

    .al-search-input:focus {
        background: #ffffff;
        border-color: #0284c7;
    }

    .al-clear-btn {
        position: absolute;
        right: 8px;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        border: none;
        background: #e2e8f0;
        color: #475569;
        font-size: 15px;
        display: none;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .al-meta {
        margin-top: 9px;
        font-size: 11.5px;
        color: #64748b;
        font-weight: 600;
        display: flex;
        justify-content: space-between;
    }

    /* Asset Cards */
    .al-feed {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .al-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 14px;
        box-shadow: 0 3px 10px rgba(15, 23, 42, 0.04);
        cursor: pointer;
        transition: transform 0.12s ease, border-color 0.15s ease;
    }

    .al-card:active {
        transform: scale(0.985);
        border-color: #38bdf8;
    }

    .al-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .al-code {
        font-size: 11px;
        font-weight: 800;
        color: <?= $cfg['color'] ?>;
        background: <?= $cfg['bg'] ?>;
        padding: 3px 9px;
        border-radius: 7px;
        max-width: 72%;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .al-year {
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        background: #f1f5f9;
        padding: 3px 8px;
        border-radius: 7px;
    }

    .al-name {
        margin-top: 8px;
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.3;
    }

    .al-sub {
        margin-top: 3px;
        font-size: 12px;
        color: #64748b;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .al-card-foot {
        margin-top: 10px;
        padding-top: 10px;
        border-top: 1px dashed #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .al-price {
        font-size: 13.5px;
        font-weight: 800;
        color: #0b2d52;
    }

    .al-detail-hint {
        font-size: 11.5px;
        font-weight: 700;
        color: #0284c7;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .al-state {
        margin-top: 14px;
        text-align: center;
        font-size: 13px;
        color: #64748b;
        padding: 16px;
        display: none;
    }

    .al-load-btn {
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

    /* ================= DETAIL BOTTOM SHEET ================= */
    .bs-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(7, 22, 43, 0.56);
        backdrop-filter: blur(3px);
        z-index: 90;
        display: none;
        align-items: flex-end;
        justify-content: center;
    }

    .bs-backdrop.open {
        display: flex;
    }

    .bs-sheet {
        width: 100%;
        max-width: 480px;
        max-height: 82vh;
        background: #ffffff;
        border-radius: 26px 26px 0 0;
        padding: 12px 20px calc(env(safe-area-inset-bottom, 14px) + 20px);
        overflow-y: auto;
        box-shadow: 0 -12px 36px rgba(0, 0, 0, 0.28);
        animation: bsSlideUp 0.25s ease-out;
    }

    .bs-handle {
        width: 42px;
        height: 5px;
        border-radius: 99px;
        background: #cbd5e1;
        margin: 0 auto 14px;
    }

    .bs-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
        padding-bottom: 12px;
        border-bottom: 1px solid #f1f5f9;
    }

    .bs-header h3 {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.3;
    }

    .bs-close {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        border: none;
        background: #f1f5f9;
        color: #475569;
        font-size: 18px;
        flex-shrink: 0;
        cursor: pointer;
    }

    .bs-price-bar {
        margin: 12px 0;
        padding: 12px 14px;
        border-radius: 14px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .bs-price-bar span {
        font-size: 12px;
        color: #64748b;
        font-weight: 600;
    }

    .bs-price-bar strong {
        font-size: 15.5px;
        font-weight: 800;
        color: #0b2d52;
    }

    .bs-rows {
        display: flex;
        flex-direction: column;
    }

    .bs-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 10px 0;
        border-bottom: 1px solid #f1f5f9;
        font-size: 13px;
    }

    .bs-row:last-child {
        border-bottom: none;
    }

    .bs-row-lbl {
        color: #64748b;
        font-weight: 600;
        flex-shrink: 0;
    }

    .bs-row-val {
        color: #0f172a;
        font-weight: 700;
        text-align: right;
        word-break: break-word;
    }

    .bs-map-btn {
        margin-top: 14px;
        width: 100%;
        height: 46px;
        border-radius: 13px;
        background: linear-gradient(135deg, #0b2d52 0%, #0284c7 100%);
        color: #ffffff;
        font-size: 13.5px;
        font-weight: 700;
        text-decoration: none;
        display: none;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    /* Pemegang / Pegawai Box inside Detail Bottom-Sheet */
    .bs-holder-box {
        margin: 0 0 12px;
        padding: 12px 14px;
        border-radius: 14px;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
    }

    .bs-holder-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .bs-holder-lbl {
        font-size: 11px;
        font-weight: 700;
        color: #1d4ed8;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .bs-holder-name {
        margin-top: 3px;
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
    }

    .bs-edit-holder-btn {
        border: none;
        background: #0b2d52;
        color: #ffffff;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        padding: 8px 12px;
        border-radius: 10px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        flex-shrink: 0;
    }

    .bs-picker-panel {
        display: none;
        margin-top: 12px;
        padding-top: 12px;
        border-top: 1px dashed #93c5fd;
    }

    .bs-picker-search {
        width: 100%;
        height: 42px;
        padding: 0 12px;
        border-radius: 11px;
        border: 1.5px solid #cbd5e1;
        background: #ffffff;
        font-family: inherit;
        font-size: 14.5px;
        color: #0f172a;
        outline: none;
    }

    .bs-picker-search:focus {
        border-color: #0284c7;
    }

    .bs-picker-list {
        margin-top: 8px;
        max-height: 190px;
        overflow-y: auto;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
    }

    .bs-peg-item {
        padding: 10px 12px;
        border-bottom: 1px solid #f1f5f9;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .bs-peg-item:last-child {
        border-bottom: none;
    }

    .bs-peg-item.selected {
        background: #e0f2fe;
    }

    .bs-peg-name {
        font-size: 13px;
        font-weight: 700;
        color: #0f172a;
    }

    .bs-peg-sub {
        font-size: 11px;
        color: #64748b;
        margin-top: 1px;
    }

    .bs-picker-actions {
        margin-top: 10px;
        display: flex;
        gap: 8px;
    }

    .bs-btn-cancel {
        flex: 0.4;
        height: 42px;
        border-radius: 11px;
        border: 1.5px solid #cbd5e1;
        background: #ffffff;
        color: #475569;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }

    .bs-btn-save {
        flex: 0.6;
        height: 42px;
        border-radius: 11px;
        border: none;
        background: linear-gradient(135deg, #0b2d52 0%, #0284c7 100%);
        color: #ffffff;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }

    .bs-btn-save:disabled {
        opacity: 0.55;
        cursor: not-allowed;
    }

    .al-holder-line {
        margin-top: 4px;
        font-size: 11.5px;
        color: #1d4ed8;
        font-weight: 600;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }

    .al-room-tag {
        color: #059669;
    }

    .bs-room-box {
        margin: 0 0 12px;
        padding: 12px 14px;
        border-radius: 14px;
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
    }

    .bs-room-box .bs-holder-lbl {
        color: #047857;
    }

    .bs-room-box .bs-edit-holder-btn {
        background: #047857;
    }

    .bs-room-box .bs-picker-panel {
        border-top-color: #6ee7b7;
    }

    /* ================= KENDARAAN MEDIA & QR (MOBILE) ================= */
    .al-veh-thumbs {
        margin-top: 8px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .al-thumb-item {
        width: 56px;
        height: 42px;
        border-radius: 9px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        color: #94a3b8;
        font-weight: 700;
        flex-shrink: 0;
        position: relative;
    }

    .al-thumb-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .al-thumb-tag {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: rgba(7, 22, 43, 0.72);
        color: #ffffff;
        font-size: 8.5px;
        text-align: center;
        padding: 1px 2px;
        font-weight: 700;
    }

    .al-media-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 4px;
    }

    .al-mpill {
        font-size: 10px;
        font-weight: 700;
        padding: 2px 7px;
        border-radius: 6px;
        background: #f1f5f9;
        color: #94a3b8;
    }

    .al-mpill.ok {
        background: #dcfce7;
        color: #15803d;
    }

    .al-mpill.warn {
        background: #fef3c7;
        color: #b45309;
    }

    .al-label-toggle-btn {
        border: 1.5px solid #f59e0b;
        background: #fffbeb;
        color: #b45309;
        font-family: inherit;
        font-size: 11px;
        font-weight: 800;
        padding: 5px 10px;
        border-radius: 9px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .al-label-toggle-btn.is-labeled {
        border-color: #10b981;
        background: #dcfce7;
        color: #15803d;
    }

    .al-label-toggle-btn:disabled {
        opacity: 0.6;
    }

    .bs-media-box {
        margin: 0 0 12px;
        padding: 12px 14px;
        border-radius: 14px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
    }

    .bs-media-title {
        font-size: 11px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .bs-photo-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 8px;
    }

    .bs-photo-slot {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 7px;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
    }

    .bs-photo-preview {
        width: 100%;
        aspect-ratio: 4 / 3;
        border-radius: 8px;
        background: #f1f5f9;
        border: 1px dashed #cbd5e1;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #94a3b8;
        font-size: 10px;
        text-decoration: none;
    }

    .bs-photo-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .bs-photo-lbl {
        font-size: 10.5px;
        font-weight: 700;
        color: #334155;
    }

    .bs-cam-btn {
        width: 100%;
        border: none;
        border-radius: 8px;
        padding: 6px 4px;
        background: #0b2d52;
        color: #ffffff;
        font-family: inherit;
        font-size: 10.5px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
    }

    .bs-cam-btn:disabled {
        opacity: 0.6;
    }

    .bs-qr-box {
        margin: 0 0 12px;
        padding: 12px 14px;
        border-radius: 14px;
        background: #fffbeb;
        border: 1px solid #fde68a;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .bs-qr-left {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .bs-qr-thumb {
        width: 64px;
        height: 64px;
        border-radius: 10px;
        background: #ffffff;
        border: 1px solid #fcd34d;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        flex-shrink: 0;
        color: #d97706;
        font-size: 24px;
        text-decoration: none;
    }

    .bs-qr-thumb img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
        padding: 3px;
    }

    .bs-qr-btn {
        border: none;
        border-radius: 10px;
        padding: 9px 12px;
        background: #d97706;
        color: #ffffff;
        font-family: inherit;
        font-size: 11.5px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        flex-shrink: 0;
    }

    .bs-qr-btn:disabled {
        opacity: 0.6;
    }

    /* Ubah Data Kendaraan Form inside Bottom-Sheet */
    .bs-edit-data-btn {
        width: 100%;
        height: 44px;
        margin: 0 0 12px;
        border: 1.5px solid #0b2d52;
        border-radius: 13px;
        background: #ffffff;
        color: #0b2d52;
        font-family: inherit;
        font-size: 13px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        cursor: pointer;
    }

    .bs-edit-data-btn.active {
        background: #0b2d52;
        color: #ffffff;
    }

    .bs-edit-form {
        display: none;
        margin: 0 0 14px;
        padding: 14px;
        border-radius: 16px;
        background: #f8fafc;
        border: 1px solid #cbd5e1;
    }

    .bs-ef-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }

    .bs-ef-field {
        margin-bottom: 10px;
    }

    .bs-ef-field.full {
        grid-column: 1 / -1;
    }

    .bs-ef-field label {
        display: block;
        font-size: 11px;
        font-weight: 700;
        color: #475569;
        margin-bottom: 4px;
    }

    .bs-ef-input {
        width: 100%;
        height: 42px;
        padding: 0 11px;
        border-radius: 10px;
        border: 1.5px solid #cbd5e1;
        background: #ffffff;
        font-family: inherit;
        font-size: 14px;
        color: #0f172a;
        outline: none;
    }

    .bs-ef-input:focus {
        border-color: #0284c7;
    }

    textarea.bs-ef-input {
        height: 68px;
        padding: 8px 11px;
        resize: vertical;
    }

    /* ================= BAST & PAKTA INTEGRITAS PANEL ================= */
    .bs-bast-box {
        margin: 0 0 12px;
        padding: 13px 14px;
        border-radius: 14px;
        background: #f5f3ff;
        border: 1px solid #ddd6fe;
    }

    .bs-bast-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 8px;
    }

    .bs-bast-title {
        font-size: 11.5px;
        font-weight: 800;
        color: #5b21b6;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .bast-badge {
        font-size: 10px;
        font-weight: 800;
        padding: 3px 8px;
        border-radius: 999px;
        text-transform: uppercase;
    }

    .bast-badge.draft { background: #fef3c7; color: #b45309; }
    .bast-badge.aktif { background: #dcfce7; color: #15803d; }
    .bast-badge.selesai { background: #e2e8f0; color: #475569; }
    .bast-badge.belum { background: #f1f5f9; color: #94a3b8; }

    .bs-bast-meta {
        font-size: 12px;
        color: #334155;
        line-height: 1.45;
        margin-bottom: 10px;
    }

    .bs-bast-docs {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        margin-bottom: 10px;
    }

    .bs-doc-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 11px;
        padding: 9px;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .bs-doc-name {
        font-size: 11px;
        font-weight: 800;
        color: #0f172a;
    }

    .bs-doc-actions {
        display: flex;
        gap: 5px;
    }

    .bs-doc-btn {
        flex: 1;
        border: none;
        border-radius: 8px;
        padding: 6px 6px;
        font-family: inherit;
        font-size: 10.5px;
        font-weight: 700;
        cursor: pointer;
        text-align: center;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
    }

    .bs-doc-btn.upload { background: #5b21b6; color: #ffffff; }
    .bs-doc-btn.view { background: #e0f2fe; color: #0369a1; }

    .bs-bast-primary-btn {
        width: 100%;
        height: 40px;
        border: none;
        border-radius: 11px;
        background: linear-gradient(135deg, #5b21b6, #7c3aed);
        color: #ffffff;
        font-family: inherit;
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    .bs-bast-return-btn {
        width: 100%;
        height: 40px;
        border: 1.5px solid #fca5a5;
        border-radius: 11px;
        background: #fef2f2;
        color: #b91c1c;
        font-family: inherit;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    .bs-bast-subform {
        display: none;
        margin-top: 10px;
        padding-top: 10px;
        border-top: 1px dashed #c4b5fd;
    }

    .bs-bast-hist-item {
        margin-top: 8px;
        padding: 9px 10px;
        border-radius: 10px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        font-size: 11.5px;
        color: #334155;
    }

    .bs-bast-hist-links {
        margin-top: 6px;
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }

    .bs-bast-hist-links a {
        font-size: 10.5px;
        font-weight: 700;
        padding: 4px 8px;
        border-radius: 7px;
        background: #f1f5f9;
        color: #0b4f78;
        text-decoration: none;
    }

    @keyframes bsSlideUp {
        from { transform: translateY(30px); opacity: 0.6; }
        to { transform: translateY(0); opacity: 1; }
    }
</style>

<!-- TOP NAVIGATION ROW -->
<div class="al-back-row">
    <a href="<?= site_url('mobile/aset') ?>" class="al-back-btn">
        <i class="fa fa-arrow-left"></i> Kembali
    </a>
    <span class="al-kib-pill"><?= htmlspecialchars($cfg['kib'], ENT_QUOTES, 'UTF-8') ?></span>
</div>

<!-- SUMMARY CARD -->
<section class="al-summary-card">
    <div class="al-sum-top">
        <div class="al-sum-icon"><i class="fa <?= htmlspecialchars($cfg['icon'], ENT_QUOTES, 'UTF-8') ?>"></i></div>
        <div>
            <div class="al-sum-title"><?= htmlspecialchars($cfg['title'], ENT_QUOTES, 'UTF-8') ?></div>
            <div class="al-sum-sub"><?= number_format($total_items, 0, ',', '.') ?> item aset terdaftar</div>
        </div>
    </div>
    <div class="al-sum-val">
        <span>Total Nilai Perolehan</span>
        <strong>Rp <?= number_format($total_nilai, 0, ',', '.') ?></strong>
    </div>
    <?php if ($has_status_label): ?>
    <div class="al-label-stats">
        <div>
            <div class="al-ls-row">
                <span><i class="fa fa-tag"></i> Sudah Dilabel</span>
                <span>
                    <strong id="hdrLabelItems"><?= number_format($labeled_items, 0, ',', '.') ?> / <?= number_format($total_items, 0, ',', '.') ?> item</strong>
                    <span id="hdrPctItems" class="al-ls-pct"><?= $pct_label_items ?>%</span>
                </span>
            </div>
            <div class="al-ls-bar"><span id="hdrBarItems" style="width: <?= min(100, $pct_label_items) ?>%;"></span></div>
        </div>
        <div>
            <div class="al-ls-row">
                <span><i class="fa fa-money"></i> Nilai Aset Dilabel</span>
                <span>
                    <strong id="hdrLabelNilai">Rp <?= number_format($labeled_nilai, 0, ',', '.') ?></strong>
                    <span id="hdrPctNilai" class="al-ls-pct"><?= $pct_label_nilai ?>%</span>
                </span>
            </div>
            <div class="al-ls-bar"><span id="hdrBarNilai" style="width: <?= min(100, $pct_label_nilai) ?>%; background: linear-gradient(90deg, #fbbf24, #34d399);"></span></div>
        </div>
    </div>
    <?php endif; ?>
    <?php if ($is_tanah): ?>
    <div class="tanah-all-bar">
        <div style="font-size:11.5px; color:#d1fae5; font-weight:600;">
            <i class="fa fa-map-marker"></i> Terpetakan: <strong id="hdrMappedCount" style="color:#ffffff;"><?= $mapped_count ?></strong> / <?= $total_items ?> bidang
        </div>
        <button type="button" id="btnOpenAllTanahMap" class="tanah-all-btn">
            <i class="fa fa-map"></i> Peta Semua Tanah
        </button>
    </div>
    <?php endif; ?>
</section>

<!-- SEARCH -->
<div class="al-search-card">
    <div class="al-search-wrap">
        <i class="fa fa-search"></i>
        <input type="text" id="alSearch" class="al-search-input" placeholder="Cari nama, kode, register, lokasi..." />
        <button type="button" id="alClear" class="al-clear-btn" aria-label="Hapus pencarian">&times;</button>
    </div>
    <div class="al-meta">
        <span>Menampilkan <strong id="alLoaded">0</strong> dari <strong id="alTotal"><?= $total_items ?></strong> aset</span>
        <span>Ketuk kartu untuk detail</span>
    </div>
</div>

<!-- FEED -->
<div id="alFeed" class="al-feed"></div>

<div id="alLoading" class="al-state">
    <i class="fa fa-circle-o-notch fa-spin"></i> Memuat data aset...
</div>

<button type="button" id="alLoadMore" class="al-load-btn">
    <i class="fa fa-chevron-down"></i> Muat 20 Data Berikutnya
</button>

<div id="alEmpty" class="al-state">
    <i class="fa fa-folder-open-o" style="font-size: 24px; display: block; margin-bottom: 6px;"></i>
    Data aset tidak ditemukan.
</div>

<div id="alEnd" class="al-state">
    <i class="fa fa-check-circle" style="color:#10b981;"></i> Seluruh data telah ditampilkan.
</div>

<!-- DETAIL BOTTOM SHEET MODAL -->
<div id="asetDetailSheet" class="bs-backdrop" role="dialog" aria-modal="true">
    <div class="bs-sheet">
        <div class="bs-handle"></div>
        <div class="bs-header">
            <div>
                <span id="bsCode" class="al-code" style="display:inline-block; margin-bottom:6px;">-</span>
                <h3 id="bsTitle">-</h3>
            </div>
            <button type="button" id="bsClose" class="bs-close" aria-label="Tutup">&times;</button>
        </div>

        <div class="bs-price-bar">
            <span>Nilai Perolehan</span>
            <strong id="bsPrice">Rp 0</strong>
        </div>

        <?php if ($is_tanah): ?>
        <!-- PETA & KOORDINAT LOKASI DATA TANAH -->
        <div class="bs-tanah-map-box">
            <div class="bs-tanah-map-head">
                <span class="bs-tanah-map-title"><i class="fa fa-map-marker"></i> Peta &amp; Koordinat Tanah</span>
                <span id="tanahMapStatusBadge" style="font-size:10.5px; font-weight:800; padding:2px 8px; border-radius:99px; background:#e2e8f0; color:#475569;">Belum Dipetakan</span>
            </div>
            <div id="tanahDetailMap" class="tanah-map-canvas"></div>
            <div id="tanahMapHint" style="font-size:11px; color:#047857; margin-top:6px;">
                <i class="fa fa-hand-pointer-o"></i> Ketuk peta atau geser pin untuk menentukan titik lokasi, atau klik <strong>Gambar / Edit Polygon</strong> untuk membuat/mengubah batas KML.
            </div>
            <div class="tanah-map-actions">
                <button type="button" id="btnTanahDrawPoly" class="tanah-mini-btn" style="background:#fef3c7; border-color:#f59e0b; color:#92400e; flex:1 1 100%;">
                    <i class="fa fa-pencil-square-o"></i> Gambar / Edit Polygon (KML)
                </button>
                <button type="button" id="btnTanahGps" class="tanah-mini-btn"><i class="fa fa-crosshairs"></i> GPS Saya</button>
                <button type="button" id="btnTanahLayerToggle" class="tanah-mini-btn"><i class="fa fa-map-o"></i> Peta Jalan</button>
                <a id="btnTanahOpenGmaps" href="#" target="_blank" class="tanah-mini-btn gmaps" style="display:none;"><i class="fa fa-external-link"></i> Google Maps</a>
            </div>
            <div id="tanahPolyToolbar" class="tanah-poly-toolbar">
                <div class="tanah-poly-stats">
                    <span><i class="fa fa-draw-polygon"></i> Sudut: <strong id="polyPtCount">0</strong> titik</span>
                    <span>Estimasi Luas: <strong id="polyAreaEst">0 m&sup2;</strong></span>
                </div>
                <div style="font-size:10.5px; color:#78350f; line-height:1.4;">
                    Ketuk peta untuk tambah sudut &middot; Geser titik kuning untuk ubah bentuk &middot; Ketuk titik kuning untuk hapus sudut.
                </div>
                <div class="tanah-poly-btns">
                    <button type="button" id="btnPolyUndo" class="tanah-mini-btn" style="border-color:#f59e0b; color:#92400e;"><i class="fa fa-undo"></i> Undo</button>
                    <button type="button" id="btnPolyClear" class="tanah-mini-btn" style="border-color:#fca5a5; color:#b91c1c;"><i class="fa fa-trash-o"></i> Hapus</button>
                    <button type="button" id="btnPolyCancel" class="tanah-mini-btn" style="border-color:#cbd5e1; color:#475569;">Batal</button>
                </div>
                <button type="button" id="btnPolySave" class="tanah-save-btn" style="margin-top:8px; background:linear-gradient(135deg, #b45309, #f59e0b);">
                    <i class="fa fa-save"></i> Simpan Polygon &amp; Generate KML
                </button>
            </div>
            <div style="margin-top:9px;">
                <label class="tanah-field-lbl" for="tanahPasteLink">Tempel Link Google Maps / Koordinat (Opsional)</label>
                <input type="text" id="tanahPasteLink" class="tanah-input" placeholder="Contoh: -7.0083, 113.8606 atau URL Google Maps" />
            </div>
            <div class="tanah-coord-grid">
                <div>
                    <label class="tanah-field-lbl" for="tanahLatInput">Latitude *</label>
                    <input type="text" id="tanahLatInput" class="tanah-input" placeholder="-7.008300" />
                </div>
                <div>
                    <label class="tanah-field-lbl" for="tanahLngInput">Longitude *</label>
                    <input type="text" id="tanahLngInput" class="tanah-input" placeholder="113.860600" />
                </div>
            </div>
            <div style="margin-top:8px;">
                <label class="tanah-field-lbl" for="tanahLetakInput">Letak / Alamat Tanah</label>
                <input type="text" id="tanahLetakInput" class="tanah-input" placeholder="Alamat / desa / kecamatan" />
            </div>
            <button type="button" id="btnSaveTanahMap" class="tanah-save-btn">
                <i class="fa fa-save"></i> Simpan Titik Peta Tanah
            </button>

            <div style="margin-top:11px; padding-top:10px; border-top:1px dashed #86efac;">
                <label class="tanah-field-lbl"><i class="fa fa-object-group"></i> Import File KML (Batas Bidang Tanah)</label>
                <div style="display:flex; gap:6px; align-items:center;">
                    <button type="button" id="btnUploadTanahKml" class="tanah-mini-btn" style="flex:1; background:#ffffff; border-color:#059669; color:#065f46;">
                        <i class="fa fa-upload"></i> Pilih &amp; Import File .KML
                    </button>
                    <a id="tanahKmlDownload" href="#" target="_blank" class="tanah-mini-btn gmaps" style="flex:0 0 auto; display:none;">
                        <i class="fa fa-download"></i> KML
                    </a>
                </div>
                <input type="file" id="tanahKmlInput" accept=".kml,application/vnd.google-earth.kml+xml,text/xml" style="display:none;" />
                <div id="tanahKmlInfo" style="font-size:11px; color:#475569; margin-top:5px;">Belum ada file KML diimpor</div>
            </div>
        </div>
        <?php endif; ?>

        <?php if ($is_kib_b): ?>
        <!-- FOTO ASET (+ STNK & BPKB KHUSUS KENDARAAN) + AMBIL FOTO -->
        <div class="bs-media-box">
            <div class="bs-media-title"><i class="fa fa-camera"></i> <?= $jenis === 'kendaraan' ? 'Foto Kendaraan &amp; Dokumen' : 'Foto Aset' ?></div>
            <div class="bs-photo-grid" style="<?= $jenis === 'kendaraan' ? '' : 'grid-template-columns: 1fr;' ?>">
                <div class="bs-photo-slot">
                    <a id="bsPrevBarang" href="javascript:;" target="_blank" class="bs-photo-preview" style="<?= $jenis === 'kendaraan' ? '' : 'max-height:170px;' ?>">
                        <i class="fa <?= htmlspecialchars($cfg['icon'], ENT_QUOTES, 'UTF-8') ?>" style="font-size:20px; margin-bottom:2px;"></i>
                        <span>Kosong</span>
                    </a>
                    <span class="bs-photo-lbl"><?= $jenis === 'kendaraan' ? 'Kendaraan' : htmlspecialchars($cfg['title'], ENT_QUOTES, 'UTF-8') ?></span>
                    <button type="button" class="bs-cam-btn" data-upload-field="gambar_barang">
                        <i class="fa fa-camera"></i> <span class="cam-txt"><?= $jenis === 'kendaraan' ? 'Foto' : 'Ambil / Ganti Foto' ?></span>
                    </button>
                </div>

                <?php if ($jenis === 'kendaraan'): ?>
                <div class="bs-photo-slot">
                    <a id="bsPrevStnk" href="javascript:;" target="_blank" class="bs-photo-preview">
                        <i class="fa fa-id-card-o" style="font-size:18px; margin-bottom:2px;"></i>
                        <span>Kosong</span>
                    </a>
                    <span class="bs-photo-lbl">STNK</span>
                    <button type="button" class="bs-cam-btn" data-upload-field="gambar_stnk">
                        <i class="fa fa-camera"></i> <span class="cam-txt">Foto</span>
                    </button>
                </div>

                <div class="bs-photo-slot">
                    <a id="bsPrevBpkb" href="javascript:;" target="_blank" class="bs-photo-preview">
                        <i class="fa fa-book" style="font-size:18px; margin-bottom:2px;"></i>
                        <span>Kosong</span>
                    </a>
                    <span class="bs-photo-lbl">BPKB</span>
                    <button type="button" class="bs-cam-btn" data-upload-field="gambar_bpkb">
                        <i class="fa fa-camera"></i> <span class="cam-txt">Foto</span>
                    </button>
                </div>
                <?php endif; ?>
            </div>
            <input type="file" id="vehPhotoCamInput" accept="image/*" capture="environment" style="display:none;" />
            <input type="file" id="vehPhotoGalInput" accept="image/*" style="display:none;" />
        </div>

        <!-- QR CODE ASET -->
        <div class="bs-qr-box">
            <div class="bs-qr-left">
                <a id="bsQrThumb" href="javascript:;" target="_blank" class="bs-qr-thumb" title="Lihat QR Code">
                    <i class="fa fa-qrcode"></i>
                </a>
                <div>
                    <div style="font-size:11px; font-weight:800; color:#b45309; text-transform:uppercase;">QR Code Aset</div>
                    <div id="bsQrStatus" style="font-size:12px; color:#78350f; margin-top:2px;">Belum dibuat</div>
                </div>
            </div>
            <button type="button" id="btnGenQr" class="bs-qr-btn">
                <i class="fa fa-qrcode"></i> <span>Buat QR</span>
            </button>
        </div>

        <!-- TOMBOL CEPAT LABEL BARANG (& UBAH DATA KHUSUS KENDARAAN) -->
        <div style="display:flex; gap:8px; margin-bottom:12px;">
            <button type="button" id="btnQuickLabelSheet" class="al-label-toggle-btn" style="flex:<?= $jenis === 'kendaraan' ? '0.45' : '1' ?>; height:44px; justify-content:center; border-radius:13px; font-size:12.5px;">
                <i class="fa fa-tag"></i> <span>Label Barang</span>
            </button>
            <?php if ($jenis === 'kendaraan'): ?>
            <button type="button" id="btnToggleVehEdit" class="bs-edit-data-btn" style="flex:0.55; margin:0;">
                <i class="fa fa-edit"></i> <span>Ubah Data</span>
            </button>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php if ($jenis === 'kendaraan'): ?>

        <form id="vehEditForm" class="bs-edit-form">
            <div class="bs-ef-grid">
                <div class="bs-ef-field full">
                    <label for="ef_nama">Nama Kendaraan *</label>
                    <input type="text" id="ef_nama" name="nama_alat_angkutan" class="bs-ef-input" required />
                </div>
                <div class="bs-ef-field">
                    <label for="ef_nopol">Nomor Polisi</label>
                    <input type="text" id="ef_nopol" name="nomor_polisi" class="bs-ef-input" />
                </div>
                <div class="bs-ef-field">
                    <label for="ef_merk">Merk</label>
                    <input type="text" id="ef_merk" name="merk" class="bs-ef-input" />
                </div>
                <div class="bs-ef-field">
                    <label for="ef_tipe">Tipe</label>
                    <input type="text" id="ef_tipe" name="tipe" class="bs-ef-input" />
                </div>
                <div class="bs-ef-field">
                    <label for="ef_warna">Warna</label>
                    <input type="text" id="ef_warna" name="warna" class="bs-ef-input" />
                </div>
                <div class="bs-ef-field">
                    <label for="ef_cc">Kapasitas Mesin</label>
                    <input type="text" id="ef_cc" name="kapasitas_mesin" class="bs-ef-input" />
                </div>
                <div class="bs-ef-field">
                    <label for="ef_rangka">Nomor Rangka</label>
                    <input type="text" id="ef_rangka" name="nomor_rangka" class="bs-ef-input" />
                </div>
                <div class="bs-ef-field">
                    <label for="ef_mesin">Nomor Mesin</label>
                    <input type="text" id="ef_mesin" name="nomor_mesin" class="bs-ef-input" />
                </div>
                <div class="bs-ef-field">
                    <label for="ef_bpkb">Nomor BPKB</label>
                    <input type="text" id="ef_bpkb" name="nomor_bpkb" class="bs-ef-input" />
                </div>
                <div class="bs-ef-field">
                    <label for="ef_tgl_bpkb">Tgl BPKB</label>
                    <input type="date" id="ef_tgl_bpkb" name="tgl_bpkb" class="bs-ef-input" />
                </div>
                <div class="bs-ef-field">
                    <label for="ef_stnk1">STNK Tahunan</label>
                    <input type="date" id="ef_stnk1" name="tgl_stnk_tahunan" class="bs-ef-input" />
                </div>
                <div class="bs-ef-field">
                    <label for="ef_stnk5">STNK 5 Tahunan</label>
                    <input type="date" id="ef_stnk5" name="tgl_stnk_lima_tahunan" class="bs-ef-input" />
                </div>
                <div class="bs-ef-field">
                    <label for="ef_thn_buat">Thn Pembuatan</label>
                    <input type="text" id="ef_thn_buat" name="tahun_pembuatan" class="bs-ef-input" />
                </div>
                <div class="bs-ef-field">
                    <label for="ef_thn_oleh">Thn Perolehan</label>
                    <input type="number" id="ef_thn_oleh" name="tahun_perolehan" class="bs-ef-input" />
                </div>
                <div class="bs-ef-field">
                    <label for="ef_kondisi">Kondisi</label>
                    <select id="ef_kondisi" name="kondisi_id" class="bs-ef-input">
                        <option value="0">- Pilih Kondisi -</option>
                        <?php if (!empty($kondisi_list)): foreach ($kondisi_list as $k): ?>
                        <option value="<?= (int) $k->id_master_kondisi ?>"><?= htmlspecialchars($k->nama_kondisi, ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; endif; ?>
                    </select>
                </div>
                <div class="bs-ef-field">
                    <label for="ef_asal">Asal Usul</label>
                    <input type="text" id="ef_asal" name="asal_usul" class="bs-ef-input" />
                </div>
                <div class="bs-ef-field">
                    <label for="ef_nilai_baru">Nilai Baru (Rp)</label>
                    <input type="number" step="any" id="ef_nilai_baru" name="nilai_baru" class="bs-ef-input" />
                </div>
                <div class="bs-ef-field">
                    <label for="ef_nilai">Nilai Perolehan (Rp)</label>
                    <input type="number" step="any" id="ef_nilai" name="nilai_perolehan" class="bs-ef-input" />
                </div>
                <div class="bs-ef-field">
                    <label for="ef_calon_hapus">Calon Penghapusan</label>
                    <select id="ef_calon_hapus" name="calon_penghapusan" class="bs-ef-input">
                        <option value="0">Tidak</option>
                        <option value="1">Ya</option>
                    </select>
                </div>
                <div class="bs-ef-field">
                    <label for="ef_status_label">Status Label</label>
                    <select id="ef_status_label" name="status_label" class="bs-ef-input">
                        <option value="0">Belum Label</option>
                        <option value="1">Sudah Label</option>
                    </select>
                </div>
                <div class="bs-ef-field full">
                    <label for="ef_ket">Keterangan</label>
                    <textarea id="ef_ket" name="keterangan" class="bs-ef-input"></textarea>
                </div>
            </div>
            <div class="bs-picker-actions">
                <button type="button" id="btnCancelVehEdit" class="bs-btn-cancel">Batal</button>
                <button type="submit" id="btnSaveVehEdit" class="bs-btn-save">
                    <i class="fa fa-save"></i> Simpan Data
                </button>
            </div>
        </form>
        <?php endif; ?>

        <!-- PEMEGANG ASET (PEGAWAI) + EDIT -->
        <div class="bs-holder-box">
            <div class="bs-holder-top">
                <div>
                    <div class="bs-holder-lbl"><i class="fa fa-user"></i> Pemegang Aset</div>
                    <div id="bsHolderName" class="bs-holder-name">-</div>
                </div>
                <button type="button" id="btnToggleHolderEdit" class="bs-edit-holder-btn">
                    <i class="fa fa-pencil"></i> Ubah
                </button>
            </div>

            <div id="bsPickerPanel" class="bs-picker-panel">
                <input type="text" id="bsPegSearch" class="bs-picker-search" placeholder="Cari nama pegawai atau NIP..." />
                <div id="bsPegList" class="bs-picker-list"></div>
                <div class="bs-picker-actions">
                    <button type="button" id="btnCancelHolder" class="bs-btn-cancel">Batal</button>
                    <button type="button" id="btnSaveHolder" class="bs-btn-save" disabled>
                        <i class="fa fa-check"></i> Simpan Pemegang
                    </button>
                </div>
            </div>
        </div>

        <?php if (!$is_tanah): ?>
        <!-- RUANGAN ASET + EDIT -->
        <div class="bs-room-box">
            <div class="bs-holder-top">
                <div>
                    <div class="bs-holder-lbl"><i class="fa fa-building-o"></i> Ruangan</div>
                    <div id="bsRoomName" class="bs-holder-name">-</div>
                </div>
                <button type="button" id="btnToggleRoomEdit" class="bs-edit-holder-btn">
                    <i class="fa fa-pencil"></i> Ubah
                </button>
            </div>

            <div id="bsRoomPickerPanel" class="bs-picker-panel">
                <input type="text" id="bsRoomSearch" class="bs-picker-search" placeholder="Cari nama ruangan..." />
                <div id="bsRoomList" class="bs-picker-list"></div>
                <div class="bs-picker-actions">
                    <button type="button" id="btnCancelRoom" class="bs-btn-cancel">Batal</button>
                    <button type="button" id="btnSaveRoom" class="bs-btn-save" disabled>
                        <i class="fa fa-check"></i> Simpan Ruang
                    </button>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- BAST BARANG & PAKTA INTEGRITAS -->
        <div id="bsBastBox" class="bs-bast-box">
            <div class="bs-bast-head">
                <div class="bs-bast-title"><i class="fa fa-file-text-o"></i> BAST &amp; Pakta Integritas</div>
                <div style="display:flex; align-items:center; gap:8px;">
                    <a href="javascript:;" id="btnToggleBastHistory" style="display:none; font-size:11px; font-weight:700; color:#5b21b6; text-decoration:none;">
                        <i class="fa fa-history"></i> <span>Riwayat (0)</span>
                    </a>
                    <span id="bsBastStatusBadge" class="bast-badge selesai" style="display:none;">-</span>
                </div>
            </div>

            <div id="bsBastBody" style="font-size:12px; color:#64748b;">
                Memeriksa status BAST...
            </div>

            <!-- Form Buat BAST & Pakta Integritas Baru -->
            <form id="bastCreateForm" class="bs-bast-subform">
                <div class="bs-ef-field">
                    <label for="bc_nomor">Nomor BAST *</label>
                    <input type="text" id="bc_nomor" name="nomor_bast" class="bs-ef-input" placeholder="Mis. BAST/001/2026" required />
                </div>
                <div class="bs-ef-field">
                    <label for="bc_pakta">Nomor Pakta Integritas</label>
                    <input type="text" id="bc_pakta" name="nomor_pakta" class="bs-ef-input" placeholder="Mis. PI/001/2026" />
                </div>
                <div class="bs-ef-field">
                    <label for="bc_tgl">Tanggal Serah Terima *</label>
                    <input type="date" id="bc_tgl" name="tanggal_serah" class="bs-ef-input" value="<?= date('Y-m-d') ?>" required />
                </div>
                <div class="bs-ef-field">
                    <label for="bc_ket">Keterangan</label>
                    <input type="text" id="bc_ket" name="keterangan" class="bs-ef-input" placeholder="Opsional..." />
                </div>
                <div class="bs-picker-actions">
                    <button type="button" id="btnCancelBastCreate" class="bs-btn-cancel">Batal</button>
                    <button type="submit" id="btnSaveBastCreate" class="bs-btn-save">
                        <i class="fa fa-check"></i> Simpan BAST
                    </button>
                </div>
            </form>

            <!-- Form Pengembalian Barang (Wajib Upload BAST Pengembalian) -->
            <form id="bastReturnForm" class="bs-bast-subform" enctype="multipart/form-data">
                <div style="font-size:11.5px; font-weight:700; color:#b91c1c; margin-bottom:8px;">
                    <i class="fa fa-exclamation-circle"></i> Wajib unggah BAST Pengembalian (Pemegang &rarr; Pengurus Barang) untuk menyelesaikan BAST lama.
                </div>
                <div class="bs-ef-field">
                    <label for="br_nomor">Nomor BAST Pengembalian</label>
                    <input type="text" id="br_nomor" name="nomor_bast_kembali" class="bs-ef-input" placeholder="Mis. BAST-K/001/2026" />
                </div>
                <div class="bs-ef-grid">
                    <div class="bs-ef-field">
                        <label for="br_tgl">Tanggal Kembali *</label>
                        <input type="date" id="br_tgl" name="tanggal_kembali" class="bs-ef-input" value="<?= date('Y-m-d') ?>" required />
                    </div>
                    <div class="bs-ef-field">
                        <label for="br_kondisi">Kondisi Barang</label>
                        <select id="br_kondisi" name="kondisi_kembali" class="bs-ef-input">
                            <option value="Baik">Baik</option>
                            <option value="Rusak Ringan">Rusak Ringan</option>
                            <option value="Rusak Berat">Rusak Berat</option>
                        </select>
                    </div>
                </div>
                <div class="bs-ef-field">
                    <label for="br_file">Upload BAST Pengembalian (Foto / PDF) *</label>
                    <input type="file" id="br_file" name="file_bast_pengembalian" accept="image/*,.pdf" class="bs-ef-input" style="padding-top:8px;" required />
                </div>
                <div class="bs-ef-field">
                    <label for="br_ket">Catatan Pengembalian</label>
                    <input type="text" id="br_ket" name="keterangan" class="bs-ef-input" placeholder="Opsional..." />
                </div>
                <div class="bs-picker-actions">
                    <button type="button" id="btnCancelBastReturn" class="bs-btn-cancel">Batal</button>
                    <button type="submit" id="btnSaveBastReturn" class="bs-btn-save" style="background:#dc2626;">
                        <i class="fa fa-check-circle"></i> Selesaikan BAST
                    </button>
                </div>
            </form>

            <input type="file" id="bastDocUploadInput" accept="image/*,.pdf" style="display:none;" />

            <!-- Riwayat Arsip BAST Selesai -->
            <div id="bsBastHistory" style="margin-top:10px; display:none;"></div>
        </div>

        <div id="bsRows" class="bs-rows"></div>

        <a id="bsMapBtn" href="#" target="_blank" class="bs-map-btn">
            <i class="fa fa-map-marker"></i> Buka Lokasi / Koordinat
        </a>
    </div>
</div>

<?php if ($is_tanah): ?>
<!-- MODAL PETA SEMUA DATA TANAH -->
<div id="allTanahMapSheet" class="bs-backdrop" role="dialog" aria-modal="true">
    <div class="bs-sheet" style="max-height:92vh;">
        <div class="bs-handle"></div>
        <div class="bs-header">
            <div>
                <span class="al-code" style="display:inline-block; margin-bottom:4px; background:#ecfdf5; color:#047857;">KIB A · PETA SEBARAN</span>
                <h3>Peta Lokasi Data Tanah</h3>
            </div>
            <button type="button" id="allMapClose" class="bs-close" aria-label="Tutup">&times;</button>
        </div>
        <div style="display:flex; align-items:center; justify-content:space-between; gap:8px; margin-bottom:10px;">
            <span id="allTanahMapInfo" style="font-size:12px; color:#475569; font-weight:600;">Memuat titik peta...</span>
            <button type="button" id="btnAllTanahLayerToggle" class="tanah-mini-btn" style="flex:0 0 auto; padding:6px 10px;"><i class="fa fa-map-o"></i> Peta Jalan</button>
        </div>
        <div id="tanahAllMap" class="tanah-all-canvas"></div>
    </div>
</div>
<?php endif; ?>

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
        var itemCache = [];
        var activeItemIdx = -1;
        var selectedPegawaiId = '';
        var pegSearchTimer = null;
        var selectedRuanganId = '';
        var roomSearchTimer = null;
        var isKendaraan = <?= $jenis === 'kendaraan' ? 'true' : 'false' ?>;
        var isKibB = <?= $is_kib_b ? 'true' : 'false' ?>;
        var isTanah = <?= $is_tanah ? 'true' : 'false' ?>;
        var hdrMappedCount = <?= $mapped_count ?>;
        var asetIcon = '<?= htmlspecialchars($cfg['icon'], ENT_QUOTES, 'UTF-8') ?>';
        var pendingOpenId = <?= json_encode(trim((string) $this->input->get('open_id'))) ?>;
        var activeUploadField = '';
        var hdrTotalItems   = <?= $total_items ?>;
        var hdrTotalNilai   = <?= $total_nilai ?>;
        var hdrLabeledItems = <?= $labeled_items ?>;
        var hdrLabeledNilai = <?= $labeled_nilai ?>;

        function refreshHeaderLabelStats(deltaItems, deltaNilai) {
            if (!$('#hdrLabelItems').length) return;
            hdrLabeledItems = Math.max(0, Math.min(hdrTotalItems, hdrLabeledItems + deltaItems));
            hdrLabeledNilai = Math.max(0, Math.min(hdrTotalNilai, hdrLabeledNilai + deltaNilai));

            var pctI = hdrTotalItems > 0 ? Math.round((hdrLabeledItems / hdrTotalItems) * 1000) / 10 : 0;
            var pctN = hdrTotalNilai > 0 ? Math.round((hdrLabeledNilai / hdrTotalNilai) * 1000) / 10 : 0;

            $('#hdrLabelItems').text(hdrLabeledItems.toLocaleString('id-ID') + ' / ' + hdrTotalItems.toLocaleString('id-ID') + ' item');
            $('#hdrPctItems').text(pctI + '%');
            $('#hdrBarItems').css('width', Math.min(100, pctI) + '%');

            $('#hdrLabelNilai').text('Rp ' + Math.round(hdrLabeledNilai).toLocaleString('id-ID'));
            $('#hdrPctNilai').text(pctN + '%');
            $('#hdrBarNilai').css('width', Math.min(100, pctN) + '%');
        }

        function renderPhotoSlot($el, url, iconClass) {
            if (url) {
                $el.attr('href', url).attr('target', '_blank')
                    .html('<img src="' + url + '" alt="Foto" />');
            } else {
                $el.attr('href', 'javascript:;').removeAttr('target')
                    .html('<i class="fa ' + iconClass + '" style="font-size:18px; margin-bottom:2px;"></i><span>Kosong</span>');
            }
        }

        function renderQrSlot(url, code) {
            if (url) {
                $('#bsQrThumb').attr('href', url).attr('target', '_blank')
                    .html('<img src="' + url + '" alt="QR Code" />');
                $('#bsQrStatus').text('Siap Â· Ketuk gambar untuk perbesar');
                $('#btnGenQr span').text('Perbarui QR');
            } else {
                $('#bsQrThumb').attr('href', 'javascript:;').removeAttr('target')
                    .html('<i class="fa fa-qrcode"></i>');
                $('#bsQrStatus').text('Belum dibuat (' + (code || '-') + ')');
                $('#btnGenQr span').text('Buat QR');
            }
        }

        function esc(str) {
            return $('<div>').text(str == null ? '' : String(str)).html();
        }

        function loadPegawaiOptions(q) {
            $('#bsPegList').html('<div style="padding:12px; text-align:center; font-size:12px; color:#64748b;"><i class="fa fa-spinner fa-spin"></i> Memuat daftar pegawai...</div>');
            var payload = { q: q || '' };
            payload[csrfName] = csrfHash;

            $.ajax({
                url: '<?= site_url('mobile/getPegawaiList') ?>',
                type: 'POST',
                dataType: 'json',
                data: payload,
                success: function(res) {
                    var list = (res && res.items) ? res.items : [];
                    if (list.length === 0) {
                        $('#bsPegList').html('<div style="padding:12px; text-align:center; font-size:12px; color:#64748b;">Pegawai tidak ditemukan.</div>');
                        return;
                    }
                    var html = '';
                    for (var i = 0; i < list.length; i++) {
                        var p = list[i];
                        var isSel = (String(p.id) === String(selectedPegawaiId));
                        var sub = [p.nip, p.jabatan].filter(Boolean).join(' Â· ');
                        html += '<div class="bs-peg-item' + (isSel ? ' selected' : '') + '" data-peg-id="' + esc(p.id) + '">'
                            + '<div>'
                                + '<div class="bs-peg-name">' + esc(p.nama) + '</div>'
                                + (sub ? '<div class="bs-peg-sub">' + esc(sub) + '</div>' : '')
                            + '</div>'
                            + (isSel ? '<i class="fa fa-check-circle" style="color:#0284c7;"></i>' : '')
                            + '</div>';
                    }
                    $('#bsPegList').html(html);
                },
                error: function() {
                    $('#bsPegList').html('<div style="padding:12px; text-align:center; font-size:12px; color:#dc2626;">Gagal memuat daftar pegawai.</div>');
                }
            });
        }

        function openDetail(idx) {
            var item = itemCache[idx];
            if (!item) return;

            activeItemIdx = idx;
            selectedPegawaiId = item.pegawai_id ? String(item.pegawai_id) : '';
            selectedRuanganId = item.ruangan_id ? String(item.ruangan_id) : '';

            $('#bsCode').text(item.code || '-');
            $('#bsTitle').text(item.name || '-');
            $('#bsPrice').text(item.nilai_fmt || 'Rp 0');
            $('#bsHolderName').text(item.pegawai_nama || 'Belum ditetapkan');
            $('#bsRoomName').text(item.ruangan_nama || 'Belum ditetapkan');
            $('#bsPickerPanel').hide();
            $('#bsRoomPickerPanel').hide();
            $('#btnSaveHolder').prop('disabled', !selectedPegawaiId || selectedPegawaiId === '0');
            $('#btnSaveRoom').prop('disabled', !selectedRuanganId || selectedRuanganId === '0');

            if (isKibB) {
                renderPhotoSlot($('#bsPrevBarang'), item.img_barang, asetIcon);
                if (isKendaraan) {
                    renderPhotoSlot($('#bsPrevStnk'), item.img_stnk, 'fa-id-card-o');
                    renderPhotoSlot($('#bsPrevBpkb'), item.img_bpkb, 'fa-book');
                    $('#vehEditForm').hide();
                    $('#btnToggleVehEdit').removeClass('active').find('span').text('Ubah Data');
                }
                renderQrSlot(item.img_qr, item.code);
                renderSheetLabelBtn(item);
            }

            var rowsHtml = '';
            var details = item.details || [];
            for (var i = 0; i < details.length; i++) {
                rowsHtml += '<div class="bs-row">'
                    + '<span class="bs-row-lbl">' + esc(details[i].label) + '</span>'
                    + '<span class="bs-row-val">' + esc(details[i].value) + '</span>'
                    + '</div>';
            }
            $('#bsRows').html(rowsHtml);

            if (isTanah) {
                if (item.lat != null && item.lng != null) {
                    var gmUrl = 'https://www.google.com/maps?q=' + encodeURIComponent(item.lat + ',' + item.lng);
                    $('#bsMapBtn').attr('href', gmUrl).css('display', 'flex');
                } else if (item.coords_url && /^https?:\/\//i.test(item.coords_url)) {
                    $('#bsMapBtn').attr('href', item.coords_url).css('display', 'flex');
                } else {
                    $('#bsMapBtn').hide();
                }
            } else if (item.coords_url) {
                $('#bsMapBtn').attr('href', item.coords_url).css('display', 'flex');
            } else {
                $('#bsMapBtn').hide();
            }

            $('#asetDetailSheet').addClass('open');
            if (isTanah) {
                initTanahDetailMap(item);
            }
            loadAsetBast(item);
        }

        function closeDetail() {
            $('#asetDetailSheet').removeClass('open');
            $('#bsPickerPanel').hide();
            $('#bsRoomPickerPanel').hide();
        }

        $('#bsClose').on('click', closeDetail);
        $('#asetDetailSheet').on('click', function(e) {
            if (e.target === this) closeDetail();
        });

        $('#btnToggleHolderEdit').on('click', function() {
            var $panel = $('#bsPickerPanel');
            if ($panel.is(':visible')) {
                $panel.hide();
            } else {
                $panel.show();
                $('#bsPegSearch').val('');
                loadPegawaiOptions('');
            }
        });

        $('#btnCancelHolder').on('click', function() {
            $('#bsPickerPanel').hide();
        });

        $('#bsPegSearch').on('input', function() {
            var q = $(this).val().trim();
            clearTimeout(pegSearchTimer);
            pegSearchTimer = setTimeout(function() {
                loadPegawaiOptions(q);
            }, 300);
        });

        $('#bsPegList').on('click', '.bs-peg-item', function() {
            selectedPegawaiId = String($(this).attr('data-peg-id') || '').trim();
            $('#bsPegList .bs-peg-item').removeClass('selected').find('.fa-check-circle').remove();
            $(this).addClass('selected').append('<i class="fa fa-check-circle" style="color:#0284c7;"></i>');
            $('#btnSaveHolder').prop('disabled', !selectedPegawaiId || selectedPegawaiId === '0');
        });

        $('#btnSaveHolder').on('click', function() {
            var item = itemCache[activeItemIdx];
            if (!item || !selectedPegawaiId || selectedPegawaiId === '0') return;

            var $btn = $(this);
            var orig = $btn.html();
            $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Menyimpan...');

            var payload = {
                id: item.id,
                pegawai_id: selectedPegawaiId
            };
            payload[csrfName] = csrfHash;

            $.ajax({
                url: '<?= site_url('mobile/updateAsetPegawai/' . $jenis) ?>',
                type: 'POST',
                dataType: 'json',
                data: payload,
                success: function(res) {
                    if (res && res.success) {
                        item.pegawai_id = res.pegawai_id;
                        item.pegawai_nama = res.pegawai_nama;
                        $('#bsHolderName').text(res.pegawai_nama);
                        $('#alFeed .al-card[data-idx="' + activeItemIdx + '"] .al-holder-text').text(res.pegawai_nama);
                        $('#bsPickerPanel').hide();
                        loadAsetBast(item);

                        if (typeof swal === 'function') {
                            swal({
                                title: 'Berhasil!',
                                text: res.message || 'Pemegang aset berhasil diperbarui.',
                                type: 'success',
                                timer: 1400,
                                showConfirmButton: false
                            });
                        }
                    } else {
                        if (typeof swal === 'function') {
                            swal({
                                title: 'Gagal',
                                text: (res && res.message) ? res.message : 'Gagal memperbarui pemegang aset.',
                                type: 'error',
                                confirmButtonColor: '#0b2d52'
                            });
                        }
                    }
                },
                error: function() {
                    if (typeof swal === 'function') {
                        swal({
                            title: 'Error',
                            text: 'Terjadi kesalahan koneksi ke server.',
                            type: 'error',
                            confirmButtonColor: '#0b2d52'
                        });
                    }
                },
                complete: function() {
                    $btn.prop('disabled', false).html(orig);
                }
            });
        });

        function loadRuanganOptions(q) {
            $('#bsRoomList').html('<div style="padding:12px; text-align:center; font-size:12px; color:#64748b;"><i class="fa fa-spinner fa-spin"></i> Memuat daftar ruangan...</div>');
            var payload = { q: q || '' };
            payload[csrfName] = csrfHash;

            $.ajax({
                url: '<?= site_url('mobile/getRuanganList') ?>',
                type: 'POST',
                dataType: 'json',
                data: payload,
                success: function(res) {
                    var list = (res && res.items) ? res.items : [];
                    if (list.length === 0) {
                        $('#bsRoomList').html('<div style="padding:12px; text-align:center; font-size:12px; color:#64748b;">Ruangan tidak ditemukan.</div>');
                        return;
                    }
                    var html = '';
                    for (var i = 0; i < list.length; i++) {
                        var r = list[i];
                        var isSel = (String(r.id) === String(selectedRuanganId));
                        html += '<div class="bs-peg-item' + (isSel ? ' selected' : '') + '" data-room-id="' + esc(r.id) + '">'
                            + '<div>'
                                + '<div class="bs-peg-name">' + esc(r.nama) + '</div>'
                                + (r.keterangan ? '<div class="bs-peg-sub">' + esc(r.keterangan) + '</div>' : '')
                            + '</div>'
                            + (isSel ? '<i class="fa fa-check-circle" style="color:#059669;"></i>' : '')
                            + '</div>';
                    }
                    $('#bsRoomList').html(html);
                },
                error: function() {
                    $('#bsRoomList').html('<div style="padding:12px; text-align:center; font-size:12px; color:#dc2626;">Gagal memuat daftar ruangan.</div>');
                }
            });
        }

        $('#btnToggleRoomEdit').on('click', function() {
            var $panel = $('#bsRoomPickerPanel');
            if ($panel.is(':visible')) {
                $panel.hide();
            } else {
                $('#bsPickerPanel').hide();
                $panel.show();
                $('#bsRoomSearch').val('');
                loadRuanganOptions('');
            }
        });

        $('#btnCancelRoom').on('click', function() {
            $('#bsRoomPickerPanel').hide();
        });

        $('#bsRoomSearch').on('input', function() {
            var q = $(this).val().trim();
            clearTimeout(roomSearchTimer);
            roomSearchTimer = setTimeout(function() {
                loadRuanganOptions(q);
            }, 300);
        });

        $('#bsRoomList').on('click', '.bs-peg-item', function() {
            selectedRuanganId = String($(this).attr('data-room-id') || '').trim();
            $('#bsRoomList .bs-peg-item').removeClass('selected').find('.fa-check-circle').remove();
            $(this).addClass('selected').append('<i class="fa fa-check-circle" style="color:#059669;"></i>');
            $('#btnSaveRoom').prop('disabled', !selectedRuanganId || selectedRuanganId === '0');
        });

        $('#btnSaveRoom').on('click', function() {
            var item = itemCache[activeItemIdx];
            if (!item || !selectedRuanganId || selectedRuanganId === '0') return;

            var $btn = $(this);
            var orig = $btn.html();
            $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Menyimpan...');

            var payload = {
                id: item.id,
                ruangan_id: selectedRuanganId
            };
            payload[csrfName] = csrfHash;

            $.ajax({
                url: '<?= site_url('mobile/updateAsetRuangan/' . $jenis) ?>',
                type: 'POST',
                dataType: 'json',
                data: payload,
                success: function(res) {
                    if (res && res.success) {
                        item.ruangan_id = res.ruangan_id;
                        item.ruangan_nama = res.ruangan_nama;
                        $('#bsRoomName').text(res.ruangan_nama);
                        $('#alFeed .al-card[data-idx="' + activeItemIdx + '"] .al-room-text').text(res.ruangan_nama);
                        $('#bsRoomPickerPanel').hide();

                        if (typeof swal === 'function') {
                            swal({
                                title: 'Berhasil!',
                                text: res.message || 'Ruangan aset berhasil diperbarui.',
                                type: 'success',
                                timer: 1400,
                                showConfirmButton: false
                            });
                        }
                    } else {
                        if (typeof swal === 'function') {
                            swal({
                                title: 'Gagal',
                                text: (res && res.message) ? res.message : 'Gagal memperbarui ruangan aset.',
                                type: 'error',
                                confirmButtonColor: '#0b2d52'
                            });
                        }
                    }
                },
                error: function() {
                    if (typeof swal === 'function') {
                        swal({
                            title: 'Error',
                            text: 'Terjadi kesalahan koneksi ke server.',
                            type: 'error',
                            confirmButtonColor: '#0b2d52'
                        });
                    }
                },
                complete: function() {
                    $btn.prop('disabled', false).html(orig);
                }
            });
        });

        function getItemLabelVal(item) {
            if (!item) return 0;
            if (item.raw && item.raw.status_label !== undefined) return parseInt(item.raw.status_label, 10) === 1 ? 1 : 0;
            return parseInt(item.status_label, 10) === 1 ? 1 : 0;
        }

        function renderSheetLabelBtn(item) {
            var isLabeled = getItemLabelVal(item) === 1;
            var $btn = $('#btnQuickLabelSheet');
            if (isLabeled) {
                $btn.addClass('is-labeled').html('<i class="fa fa-check-circle"></i> <span>Sudah Label</span>');
            } else {
                $btn.removeClass('is-labeled').html('<i class="fa fa-tag"></i> <span>Label Barang</span>');
            }
        }

        function doToggleLabel(idx, $triggerBtn) {
            var item = itemCache[idx];
            if (!item) return;

            var currentVal = getItemLabelVal(item);
            var nextVal = currentVal === 1 ? 0 : 1;

            var origHtml = $triggerBtn.html();
            $triggerBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i>');

            var payload = {
                id: item.id,
                status_label: nextVal
            };
            payload[csrfName] = csrfHash;

            $.ajax({
                url: '<?= site_url('mobile/toggleAsetLabel/' . $jenis) ?>',
                type: 'POST',
                dataType: 'json',
                data: payload,
                success: function(res) {
                    if (res && res.success) {
                        var prevLbl = getItemLabelVal(item);
                        item.status_label = res.status_label;
                        if (item.raw) item.raw.status_label = res.status_label;
                        if (prevLbl !== res.status_label) {
                            var dir = res.status_label === 1 ? 1 : -1;
                            refreshHeaderLabelStats(dir, dir * (parseFloat(item.nilai) || 0));
                        }

                        var $card = $('#alFeed .al-card[data-idx="' + idx + '"]');
                        if ($card.length) {
                            $card.find('.al-veh-media-wrap').html(buildVehicleCardMedia(item, idx));
                        }
                        if (activeItemIdx === idx) {
                            renderSheetLabelBtn(item);
                            if (isKendaraan) $('#ef_status_label').val(res.status_label);
                        }

                        if (typeof swal === 'function') {
                            swal({
                                title: res.status_label === 1 ? 'Sudah Dilabel!' : 'Label Dibatalkan',
                                text: res.message,
                                type: 'success',
                                timer: 1100,
                                showConfirmButton: false
                            });
                        }
                    } else {
                        $triggerBtn.html(origHtml);
                        if (typeof swal === 'function') {
                            swal({
                                title: 'Gagal',
                                text: (res && res.message) ? res.message : 'Gagal memperbarui status label.',
                                type: 'error',
                                confirmButtonColor: '#0b2d52'
                            });
                        }
                    }
                },
                error: function() {
                    $triggerBtn.html(origHtml);
                    if (typeof swal === 'function') {
                        swal({
                            title: 'Error',
                            text: 'Terjadi kesalahan koneksi ke server.',
                            type: 'error',
                            confirmButtonColor: '#0b2d52'
                        });
                    }
                },
                complete: function() {
                    $triggerBtn.prop('disabled', false);
                }
            });
        }

        if (isKibB) {
            // Tombol cepat Label Barang langsung dari kartu daftar
            $('#alFeed').on('click', '.js-card-label-btn', function(e) {
                e.stopPropagation();
                var idx = parseInt($(this).data('idx'), 10);
                doToggleLabel(idx, $(this));
            });

            // Tombol cepat Label Barang dari dalam detail bottom-sheet
            $('#btnQuickLabelSheet').on('click', function() {
                if (activeItemIdx >= 0) {
                    doToggleLabel(activeItemIdx, $(this));
                }
            });
            // Tampilkan pilihan Kamera atau Galeri saat ambil foto aset
            $('.bs-cam-btn').on('click', function() {
                activeUploadField = $(this).data('upload-field');
                if (typeof swal === 'function') {
                    swal({
                        title: 'Pilih Sumber Foto',
                        text: 'Ambil foto langsung dari kamera atau pilih dari galeri?',
                        type: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#0b2d52',
                        cancelButtonColor: '#0284c7',
                        confirmButtonText: '<i class="fa fa-camera"></i> Kamera',
                        cancelButtonText: '<i class="fa fa-image"></i> Galeri'
                    }).then(function(res) {
                        if (res === true || (res && res.value)) {
                            $('#vehPhotoCamInput').val('').trigger('click');
                        }
                    }, function(dismiss) {
                        if (dismiss === 'cancel') {
                            $('#vehPhotoGalInput').val('').trigger('click');
                        }
                    });
                } else {
                    $('#vehPhotoGalInput').val('').trigger('click');
                }
            });

            $('#vehPhotoCamInput, #vehPhotoGalInput').on('change', function() {
                var file = this.files && this.files[0];
                var item = itemCache[activeItemIdx];
                if (!file || !item || !activeUploadField) return;

                var $btn = $('.bs-cam-btn[data-upload-field="' + activeUploadField + '"]');
                var origHtml = $btn.html();
                $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i>');

                var fd = new FormData();
                fd.append('id', item.id);
                fd.append('field', activeUploadField);
                fd.append('photo', file);
                fd.append(csrfName, csrfHash);

                $.ajax({
                    url: '<?= site_url('mobile/uploadAsetFoto/' . $jenis) ?>',
                    type: 'POST',
                    dataType: 'json',
                    data: fd,
                    processData: false,
                    contentType: false,
                    success: function(res) {
                        if (res && res.success) {
                            if (activeUploadField === 'gambar_barang') {
                                item.img_barang = res.url;
                                renderPhotoSlot($('#bsPrevBarang'), res.url, asetIcon);
                            } else if (activeUploadField === 'gambar_stnk') {
                                item.img_stnk = res.url;
                                renderPhotoSlot($('#bsPrevStnk'), res.url, 'fa-id-card-o');
                            } else if (activeUploadField === 'gambar_bpkb') {
                                item.img_bpkb = res.url;
                                renderPhotoSlot($('#bsPrevBpkb'), res.url, 'fa-book');
                            }

                            // Perbarui indikator di kartu daftar
                            var $card = $('#alFeed .al-card[data-idx="' + activeItemIdx + '"]');
                            if ($card.length) {
                                $card.find('.al-veh-media-wrap').html(buildVehicleCardMedia(item, activeItemIdx));
                            }

                            if (typeof swal === 'function') {
                                swal({
                                    title: 'Berhasil!',
                                    text: res.message || 'Foto berhasil diunggah.',
                                    type: 'success',
                                    timer: 1300,
                                    showConfirmButton: false
                                });
                            }
                        } else {
                            if (typeof swal === 'function') {
                                swal({
                                    title: 'Gagal Upload',
                                    text: (res && res.message) ? res.message : 'Gagal mengunggah foto.',
                                    type: 'error',
                                    confirmButtonColor: '#0b2d52'
                                });
                            }
                        }
                    },
                    error: function() {
                        if (typeof swal === 'function') {
                            swal({
                                title: 'Error',
                                text: 'Gagal mengunggah foto ke server.',
                                type: 'error',
                                confirmButtonColor: '#0b2d52'
                            });
                        }
                    },
                    complete: function() {
                        $btn.prop('disabled', false).html(origHtml);
                    }
                });
            });

            // Buat / Perbarui QR Code aset KIB B
            $('#btnGenQr').on('click', function() {
                var item = itemCache[activeItemIdx];
                if (!item) return;

                var $btn = $(this);
                var origHtml = $btn.html();
                $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Proses...');

                var payload = { id: item.id };
                payload[csrfName] = csrfHash;

                $.ajax({
                    url: '<?= site_url('mobile/generateAsetQr/' . $jenis) ?>',
                    type: 'POST',
                    dataType: 'json',
                    data: payload,
                    success: function(res) {
                        if (res && res.success) {
                            item.img_qr = res.url;
                            renderQrSlot(res.url, res.code);
                            var $card = $('#alFeed .al-card[data-idx="' + activeItemIdx + '"]');
                            if ($card.length) {
                                $card.find('.al-veh-media-wrap').html(buildVehicleCardMedia(item, activeItemIdx));
                            }
                            if (typeof swal === 'function') {
                                swal({
                                    title: 'QR Code Dibuat!',
                                    text: res.message || 'QR Code berhasil dibuat.',
                                    type: 'success',
                                    timer: 1300,
                                    showConfirmButton: false
                                });
                            }
                        } else {
                            if (typeof swal === 'function') {
                                swal({
                                    title: 'Gagal',
                                    text: (res && res.message) ? res.message : 'Gagal membuat QR Code.',
                                    type: 'error',
                                    confirmButtonColor: '#0b2d52'
                                });
                            }
                        }
                    },
                    error: function() {
                        if (typeof swal === 'function') {
                            swal({
                                title: 'Error',
                                text: 'Terjadi kesalahan saat membuat QR Code.',
                                type: 'error',
                                confirmButtonColor: '#0b2d52'
                            });
                        }
                    },
                    complete: function() {
                        $btn.prop('disabled', false).html(origHtml);
                    }
                });
            });

            function fillVehEditForm(item) {
                var r = item.raw || {};
                $('#ef_nama').val(r.nama_alat_angkutan || item.name || '');
                $('#ef_nopol').val(r.nomor_polisi || '');
                $('#ef_merk').val(r.merk || '');
                $('#ef_tipe').val(r.tipe || '');
                $('#ef_warna').val(r.warna || '');
                $('#ef_cc').val(r.kapasitas_mesin || '');
                $('#ef_rangka').val(r.nomor_rangka || '');
                $('#ef_mesin').val(r.nomor_mesin || '');
                $('#ef_bpkb').val(r.nomor_bpkb || '');
                $('#ef_tgl_bpkb').val(r.tgl_bpkb || '');
                $('#ef_stnk1').val(r.tgl_stnk_tahunan || '');
                $('#ef_stnk5').val(r.tgl_stnk_lima_tahunan || '');
                $('#ef_thn_buat').val(r.tahun_pembuatan || '');
                $('#ef_thn_oleh').val(r.tahun_perolehan || '');
                $('#ef_kondisi').val(r.kondisi_id || 0);
                $('#ef_asal').val(r.asal_usul || '');
                $('#ef_nilai_baru').val(r.nilai_baru !== undefined ? r.nilai_baru : '');
                $('#ef_nilai').val(r.nilai_perolehan !== undefined ? r.nilai_perolehan : '');
                $('#ef_calon_hapus').val(r.calon_penghapusan ? 1 : 0);
                $('#ef_status_label').val(r.status_label ? 1 : 0);
                $('#ef_ket').val(r.keterangan || '');
            }

            $('#btnToggleVehEdit').on('click', function() {
                var item = itemCache[activeItemIdx];
                if (!item) return;
                var $form = $('#vehEditForm');
                if ($form.is(':visible')) {
                    $form.hide();
                    $(this).removeClass('active').find('span').text('Ubah Data Kendaraan');
                } else {
                    fillVehEditForm(item);
                    $form.show();
                    $(this).addClass('active').find('span').text('Tutup Form Ubah Data');
                }
            });

            $('#btnCancelVehEdit').on('click', function() {
                $('#vehEditForm').hide();
                $('#btnToggleVehEdit').removeClass('active').find('span').text('Ubah Data Kendaraan');
            });

            $('#vehEditForm').on('submit', function(e) {
                e.preventDefault();
                var item = itemCache[activeItemIdx];
                if (!item) return;

                var $btn = $('#btnSaveVehEdit');
                var origHtml = $btn.html();
                $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Menyimpan...');

                var data = $(this).serialize()
                    + '&id=' + encodeURIComponent(item.id)
                    + '&' + encodeURIComponent(csrfName) + '=' + encodeURIComponent(csrfHash);

                $.ajax({
                    url: '<?= site_url('mobile/updateKendaraanData') ?>',
                    type: 'POST',
                    dataType: 'json',
                    data: data,
                    success: function(res) {
                        if (res && res.success) {
                            item.name = res.name;
                            item.subtitle = res.subtitle;
                            item.tahun = res.tahun;
                            item.nilai = res.nilai;
                            item.nilai_fmt = res.nilai_fmt;
                            item.details = res.details;
                            item.raw = res.raw;

                            // Perbarui tampilan bottom-sheet
                            $('#bsTitle').text(item.name);
                            $('#bsPrice').text(item.nilai_fmt);
                            var rowsHtml = '';
                            for (var i = 0; i < item.details.length; i++) {
                                rowsHtml += '<div class="bs-row">'
                                    + '<span class="bs-row-lbl">' + esc(item.details[i].label) + '</span>'
                                    + '<span class="bs-row-val">' + esc(item.details[i].value) + '</span>'
                                    + '</div>';
                            }
                            $('#bsRows').html(rowsHtml);

                            // Perbarui kartu pada daftar
                            var $card = $('#alFeed .al-card[data-idx="' + activeItemIdx + '"]');
                            if ($card.length) {
                                $card.find('.al-name').text(item.name);
                                $card.find('.al-sub').html('<i class="fa fa-info-circle"></i> ' + esc(item.subtitle));
                                $card.find('.al-year').html('<i class="fa fa-calendar-o"></i> ' + esc(item.tahun));
                                $card.find('.al-price').text(item.nilai_fmt);
                                $card.find('.al-veh-media-wrap').html(buildVehicleCardMedia(item, activeItemIdx));
                            }
                            renderSheetLabelBtn(item);

                            $('#vehEditForm').hide();
                            $('#btnToggleVehEdit').removeClass('active').find('span').text('Ubah Data');

                            if (typeof swal === 'function') {
                                swal({
                                    title: 'Berhasil!',
                                    text: res.message || 'Data kendaraan berhasil diperbarui.',
                                    type: 'success',
                                    timer: 1400,
                                    showConfirmButton: false
                                });
                            }
                        } else {
                            if (typeof swal === 'function') {
                                swal({
                                    title: 'Gagal',
                                    text: (res && res.message) ? res.message : 'Gagal memperbarui data kendaraan.',
                                    type: 'error',
                                    confirmButtonColor: '#0b2d52'
                                });
                            }
                        }
                    },
                    error: function() {
                        if (typeof swal === 'function') {
                            swal({
                                title: 'Error',
                                text: 'Terjadi kesalahan koneksi ke server.',
                                type: 'error',
                                confirmButtonColor: '#0b2d52'
                            });
                        }
                    },
                    complete: function() {
                        $btn.prop('disabled', false).html(origHtml);
                    }
                });
            });
        }

        function buildVehicleCardMedia(v, idx) {
            var thumbBarang = v.img_barang
                ? '<div class="al-thumb-item"><img src="' + esc(v.img_barang) + '" alt="Foto" /><span class="al-thumb-tag">' + (isKendaraan ? 'Unit' : 'Foto') + '</span></div>'
                : '<div class="al-thumb-item"><i class="fa ' + esc(asetIcon) + '"></i><span class="al-thumb-tag">' + (isKendaraan ? 'Unit' : 'Foto') + '</span></div>';
            var thumbStnk = isKendaraan
                ? (v.img_stnk
                    ? '<div class="al-thumb-item"><img src="' + esc(v.img_stnk) + '" alt="STNK" /><span class="al-thumb-tag">STNK</span></div>'
                    : '<div class="al-thumb-item"><i class="fa fa-id-card-o"></i><span class="al-thumb-tag">STNK</span></div>')
                : '';
            var isLabeled = getItemLabelVal(v) === 1;
            var labelBtn = '<button type="button" class="al-label-toggle-btn js-card-label-btn ' + (isLabeled ? 'is-labeled' : '') + '" data-idx="' + idx + '">'
                + '<i class="fa ' + (isLabeled ? 'fa-check-circle' : 'fa-tag') + '"></i> '
                + (isLabeled ? 'Sudah Label' : 'Label Barang')
                + '</button>';

            return '<div class="al-veh-thumbs">'
                + thumbBarang
                + thumbStnk
                + '<div class="al-media-pills">'
                    + labelBtn
                    + '<span class="al-mpill ' + (v.img_barang ? 'ok' : '') + '"><i class="fa ' + (v.img_barang ? 'fa-check' : 'fa-camera') + '"></i> Foto</span>'
                    + (isKendaraan ? '<span class="al-mpill ' + (v.img_stnk ? 'ok' : '') + '"><i class="fa ' + (v.img_stnk ? 'fa-check' : 'fa-camera') + '"></i> STNK</span>' : '')
                    + (isKendaraan ? '<span class="al-mpill ' + (v.img_bpkb ? 'ok' : '') + '"><i class="fa ' + (v.img_bpkb ? 'fa-check' : 'fa-camera') + '"></i> BPKB</span>' : '')
                    + '<span class="al-mpill ' + (v.img_qr ? 'ok' : '') + '"><i class="fa fa-qrcode"></i> QR</span>'
                + '</div>'
            + '</div>';
        }

        function buildBastPill(status) {
            var st = status || 'belum';
            var labelMap = {
                aktif: 'BAST: Aktif',
                draft: 'BAST: Draft',
                selesai: 'BAST: Selesai',
                belum: 'BAST: Belum'
            };
            return '<span class="bast-badge ' + esc(st) + ' al-bast-pill">' + (labelMap[st] || 'BAST: Belum') + '</span>';
        }

        function updateCardBastPill(idx, status) {
            if (idx < 0 || !itemCache[idx]) return;
            itemCache[idx].bast_status = status || 'belum';
            var $card = $('#alFeed .al-card[data-idx="' + idx + '"]');
            if ($card.length) {
                $card.find('.al-bast-pill-wrap').html(buildBastPill(status));
            }
        }

        function fetchAset(reset) {
            if (reset) {
                start = 0;
                hasMore = true;
                itemCache = [];
                $('#alFeed').empty();
                $('#alEmpty, #alEnd, #alLoadMore').hide();
            }
            if (loading || !hasMore) return;

            loading = true;
            $('#alLoading').show();
            $('#alLoadMore').hide();

            var payload = {
                start: start,
                length: length,
                fsearch: searchQuery,
                focus_id: (start === 0 && pendingOpenId) ? pendingOpenId : ''
            };
            payload[csrfName] = csrfHash;

            $.ajax({
                url: '<?= site_url('mobile/getAsetFeed/' . $jenis) ?>',
                type: 'POST',
                dataType: 'json',
                data: payload,
                success: function(res) {
                    loading = false;
                    $('#alLoading').hide();

                    var items = (res && res.items) ? res.items : [];
                    total = (res && res.total !== undefined) ? parseInt(res.total, 10) : 0;
                    $('#alTotal').text(total);

                    if (items.length === 0) {
                        hasMore = false;
                        if (start === 0) {
                            $('#alEmpty').show();
                        } else {
                            $('#alEnd').show();
                        }
                        $('#alLoaded').text($('#alFeed .al-card').length);
                        return;
                    }

                    var html = '';
                    for (var i = 0; i < items.length; i++) {
                        var v = items[i];
                        var cacheIdx = itemCache.push(v) - 1;
                        html += '<article class="al-card" data-idx="' + cacheIdx + '">'
                            + '<div class="al-card-top">'
                                + '<span class="al-code">' + esc(v.code) + '</span>'
                                + '<span class="al-year"><i class="fa fa-calendar-o"></i> ' + esc(v.tahun) + '</span>'
                            + '</div>'
                            + '<div class="al-name">' + esc(v.name) + '</div>'
                            + '<div class="al-sub"><i class="fa fa-info-circle"></i> ' + esc(v.subtitle) + '</div>'
                            + '<div class="al-holder-line">'
                                + '<span><i class="fa fa-user-o"></i> <span class="al-holder-text">' + esc(v.pegawai_nama) + '</span></span>'
                                + (!isTanah ? ('<span class="al-room-tag"><i class="fa fa-building-o"></i> <span class="al-room-text">' + esc(v.ruangan_nama) + '</span></span>') : '')
                            + '</div>'
                            + (isKibB ? '<div class="al-veh-media-wrap">' + buildVehicleCardMedia(v, cacheIdx) + '</div>' : '')
                            + '<div class="al-card-foot">'
                                + '<div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">'
                                    + '<span class="al-price">' + esc(v.nilai_fmt) + '</span>'
                                    + '<span class="al-bast-pill-wrap">' + buildBastPill(v.bast_status) + '</span>'
                                    + (isTanah ? ('<span class="al-tanah-map-pill" style="font-size:10px; font-weight:800; padding:2px 7px; border-radius:99px; '
                                        + ((v.lat != null && v.lng != null) ? 'background:#dcfce7; color:#15803d;"><i class="fa fa-map-marker"></i> Terpetakan' : 'background:#f1f5f9; color:#64748b;"><i class="fa fa-map-o"></i> Belum Dipetakan')
                                        + '</span>') : '')
                                + '</div>'
                                + '<span class="al-detail-hint">Detail <i class="fa fa-angle-right"></i></span>'
                            + '</div>'
                            + '</article>';
                    }

                    $('#alFeed').append(html);
                    start += items.length;

                    var loadedCount = $('#alFeed .al-card').length;
                    $('#alLoaded').text(loadedCount);

                    if (loadedCount >= total || items.length < length) {
                        hasMore = false;
                        $('#alEnd').show();
                    } else {
                        $('#alLoadMore').show().html('<i class="fa fa-chevron-down"></i> Muat 20 Data Berikutnya');
                    }

                    // Jika dibuka dari tautan aset pada profil pegawai (?open_id=...), langsung buka detailnya
                    if (pendingOpenId) {
                        var targetId = String(pendingOpenId);
                        pendingOpenId = '';
                        for (var k = 0; k < itemCache.length; k++) {
                            if (String(itemCache[k].id) === targetId) {
                                openDetail(k);
                                break;
                            }
                        }
                    }
                },
                error: function() {
                    loading = false;
                    hasMore = false;
                    $('#alLoading').hide();
                    $('#alLoadMore').show().html('<i class="fa fa-refresh"></i> Gagal memuat. Ketuk untuk coba lagi');
                }
            });
        }

        var activeBast = null;
        var activeBastDocType = '';

        function renderBastPanel(item, active, history) {
            activeBast = active || null;
            $('#bastCreateForm, #bastReturnForm').hide();

            // Sinkronkan badge BAST pada kartu daftar
            var derivedStatus = active ? active.status : ((history && history.length > 0) ? 'selesai' : 'belum');
            if (activeItemIdx >= 0) {
                updateCardBastPill(activeItemIdx, derivedStatus);
            }

            var $badge = $('#bsBastStatusBadge');
            var $body  = $('#bsBastBody');
            var $hist  = $('#bsBastHistory');

            if (active) {
                $badge.show()
                    .removeClass('draft aktif selesai')
                    .addClass(active.status)
                    .text(active.status === 'aktif' ? 'Aktif' : 'Draft');

                var btnSerah = active.url_bast_penyerahan
                    ? '<a href="' + esc(active.url_bast_penyerahan) + '" target="_blank" class="bs-doc-btn view"><i class="fa fa-eye"></i> Lihat</a>'
                      + '<button type="button" class="bs-doc-btn upload js-bast-doc-up" data-doc="bast_penyerahan"><i class="fa fa-upload"></i> Ganti</button>'
                    : '<button type="button" class="bs-doc-btn upload js-bast-doc-up" data-doc="bast_penyerahan"><i class="fa fa-upload"></i> Upload</button>';

                var btnPakta = active.url_pakta_integritas
                    ? '<a href="' + esc(active.url_pakta_integritas) + '" target="_blank" class="bs-doc-btn view"><i class="fa fa-eye"></i> Lihat</a>'
                      + '<button type="button" class="bs-doc-btn upload js-bast-doc-up" data-doc="pakta_integritas"><i class="fa fa-upload"></i> Ganti</button>'
                    : '<button type="button" class="bs-doc-btn upload js-bast-doc-up" data-doc="pakta_integritas"><i class="fa fa-upload"></i> Upload</button>';

                var cetakBastUrl   = '<?= site_url('mobile/cetakBast/') ?>' + active.id_bast;
                var cetakPaktaUrl  = '<?= site_url('mobile/cetakPakta/') ?>' + active.id_bast;
                var cetakKembUrl   = '<?= site_url('mobile/cetakBastKembali/') ?>' + active.id_bast;

                $body.html(
                    '<div class="bs-bast-meta">'
                        + '<div><strong>No. BAST:</strong> ' + esc(active.nomor_bast) + '</div>'
                        + (active.nomor_pakta ? '<div><strong>No. Pakta:</strong> ' + esc(active.nomor_pakta) + '</div>' : '')
                        + '<div><strong>Pemegang:</strong> ' + esc(active.pegawai_nama) + ' Â· <strong>Tgl:</strong> ' + esc(active.tanggal_serah) + '</div>'
                    + '</div>'
                    + '<div style="display:flex; gap:6px; margin-bottom:10px;">'
                        + '<a href="' + cetakBastUrl + '" target="_blank" class="bs-doc-btn view" style="padding:8px 6px; background:#ede9fe; color:#5b21b6;"><i class="fa fa-file-pdf-o"></i> Cetak BAST</a>'
                        + '<a href="' + cetakPaktaUrl + '" target="_blank" class="bs-doc-btn view" style="padding:8px 6px; background:#ede9fe; color:#5b21b6;"><i class="fa fa-file-pdf-o"></i> Cetak Pakta</a>'
                        + '<a href="' + cetakKembUrl + '" target="_blank" class="bs-doc-btn view" style="padding:8px 6px; background:#fef3c7; color:#b45309;"><i class="fa fa-file-pdf-o"></i> Form Kembali</a>'
                    + '</div>'
                    + '<div class="bs-bast-docs">'
                        + '<div class="bs-doc-card"><span class="bs-doc-name">BAST Penyerahan</span><div class="bs-doc-actions">' + btnSerah + '</div></div>'
                        + '<div class="bs-doc-card"><span class="bs-doc-name">Pakta Integritas</span><div class="bs-doc-actions">' + btnPakta + '</div></div>'
                    + '</div>'
                    + '<button type="button" id="btnOpenBastReturn" class="bs-bast-return-btn">'
                        + '<i class="fa fa-undo"></i> Pengembalian Barang (Selesaikan BAST)'
                    + '</button>'
                );
            } else if (item && item.pegawai_id && String(item.pegawai_id) !== '0') {
                $badge.hide();
                $body.html(
                    '<div class="bs-bast-meta">Pemegang aset saat ini: <strong>' + esc(item.pegawai_nama) + '</strong>. '
                    + ((history && history.length > 0) ? 'BAST sebelumnya sudah selesai. Silakan buat BAST baru.' : 'Buat dokumen BAST &amp; Pakta Integritas untuk serah terima resmi.')
                    + '</div>'
                    + '<button type="button" id="btnOpenBastCreate" class="bs-bast-primary-btn">'
                        + '<i class="fa fa-plus-circle"></i> Buat BAST &amp; Pakta Integritas Baru'
                    + '</button>'
                );
            } else {
                $badge.hide();
                $body.html(
                    '<div class="bs-bast-meta">'
                    + ((history && history.length > 0)
                        ? 'BAST sebelumnya sudah <strong>Selesai</strong> (barang telah dikembalikan). Pilih pemegang baru untuk membuat BAST &amp; Pakta Integritas baru.'
                        : 'Isi <strong>Pemegang Aset</strong> terlebih dahulu untuk membuat BAST &amp; Pakta Integritas.')
                    + '</div>'
                    + '<button type="button" id="btnPickHolderForBast" class="bs-bast-primary-btn" style="background:#0b2d52;">'
                        + '<i class="fa fa-user-plus"></i> Pilih Pemegang Aset Baru'
                    + '</button>'
                );
            }

            var $histToggle = $('#btnToggleBastHistory');
            if (history && history.length > 0) {
                $histToggle.show().find('span').text('Riwayat (' + history.length + ')');
                var hHtml = '<div id="bsBastHistoryList" style="display:none;">';
                for (var i = 0; i < history.length; i++) {
                    var h = history[i];
                    var urutan = history.length - i;
                    hHtml += '<div class="bs-bast-hist-item">'
                        + '<div style="display:flex; justify-content:space-between; align-items:center; gap:6px; margin-bottom:3px;">'
                            + '<strong>#' + urutan + ' Â· ' + esc(h.pegawai_nama) + '</strong>'
                            + '<span class="bast-badge selesai">Selesai</span>'
                        + '</div>'
                        + '<div style="font-size:11px; color:#475569;">No. BAST: <strong>' + esc(h.nomor_bast) + '</strong></div>'
                        + '<div style="font-size:10.5px; color:#64748b;">Serah: ' + esc(h.tanggal_serah) + ' &rarr; Kembali: ' + esc(h.tanggal_kembali || '-') + (h.kondisi_kembali ? ' Â· Kondisi: ' + esc(h.kondisi_kembali) : '') + '</div>'
                        + '<div class="bs-bast-hist-links">'
                            + '<a href="<?= site_url('mobile/cetakBast/') ?>' + h.id_bast + '" target="_blank" style="background:#ede9fe; color:#5b21b6;"><i class="fa fa-file-pdf-o"></i> PDF BAST</a>'
                            + '<a href="<?= site_url('mobile/cetakPakta/') ?>' + h.id_bast + '" target="_blank" style="background:#ede9fe; color:#5b21b6;"><i class="fa fa-file-pdf-o"></i> PDF Pakta</a>'
                            + '<a href="<?= site_url('mobile/cetakBastKembali/') ?>' + h.id_bast + '" target="_blank" style="background:#fef3c7; color:#b45309;"><i class="fa fa-file-pdf-o"></i> PDF Kembali</a>'
                            + (h.url_bast_penyerahan ? '<a href="' + esc(h.url_bast_penyerahan) + '" target="_blank"><i class="fa fa-file-o"></i> Scan BAST</a>' : '')
                            + (h.url_pakta_integritas ? '<a href="' + esc(h.url_pakta_integritas) + '" target="_blank"><i class="fa fa-shield"></i> Scan Pakta</a>' : '')
                            + (h.url_bast_pengembalian ? '<a href="' + esc(h.url_bast_pengembalian) + '" target="_blank" style="background:#dcfce7; color:#15803d;"><i class="fa fa-check"></i> Scan Pengembalian</a>' : '')
                        + '</div>'
                    + '</div>';
                }
                hHtml += '</div>';
                $hist.html(hHtml).show();
            } else {
                $histToggle.hide();
                $hist.hide().empty();
            }
        }

        function loadAsetBast(item) {
            if (!item) return;
            $('#bsBastBody').html('<i class="fa fa-spinner fa-spin"></i> Memuat data BAST...');
            $('#bsBastHistory').hide();
            var payload = { aset_id: item.id };
            payload[csrfName] = csrfHash;

            $.ajax({
                url: '<?= site_url('mobile/getAsetBast/' . $jenis) ?>',
                type: 'POST',
                dataType: 'json',
                data: payload,
                success: function(res) {
                    if (res && res.success) {
                        renderBastPanel(item, res.active, res.history);
                    } else {
                        renderBastPanel(item, null, []);
                    }
                },
                error: function() {
                    renderBastPanel(item, null, []);
                }
            });
        }

        $('#bsBastBody').on('click', '#btnOpenBastCreate', function() {
            $('#bastCreateForm').toggle();
        });

        $('#bsBastBody').on('click', '#btnPickHolderForBast', function() {
            $('#bsRoomPickerPanel').hide();
            $('#bsPickerPanel').show();
            $('#bsPegSearch').val('').focus();
            loadPegawaiOptions('');
            var sheet = document.querySelector('#asetDetailSheet .bs-sheet');
            if (sheet) sheet.scrollTop = 0;
        });

        $('#btnToggleBastHistory').on('click', function() {
            var $list = $('#bsBastHistoryList');
            var count = $list.find('.bs-bast-hist-item').length;
            if ($list.is(':visible')) {
                $list.slideUp(180);
                $(this).find('span').text('Riwayat (' + count + ')');
            } else {
                $list.slideDown(180);
                $(this).find('span').text('Tutup Riwayat');
            }
        });

        $('#btnCancelBastCreate').on('click', function() {
            $('#bastCreateForm').hide();
        });

        $('#bastCreateForm').on('submit', function(e) {
            e.preventDefault();
            var item = itemCache[activeItemIdx];
            if (!item) return;

            var $btn = $('#btnSaveBastCreate');
            var orig = $btn.html();
            $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Menyimpan...');

            var data = $(this).serialize()
                + '&aset_id=' + encodeURIComponent(item.id)
                + '&' + encodeURIComponent(csrfName) + '=' + encodeURIComponent(csrfHash);

            $.ajax({
                url: '<?= site_url('mobile/createBast/' . $jenis) ?>',
                type: 'POST',
                dataType: 'json',
                data: data,
                success: function(res) {
                    if (res && res.success) {
                        $('#bastCreateForm')[0].reset();
                        loadAsetBast(item);
                        if (typeof swal === 'function') {
                            swal({ title: 'Berhasil!', text: res.message, type: 'success', timer: 1400, showConfirmButton: false });
                        }
                    } else if (typeof swal === 'function') {
                        swal({ title: 'Gagal', text: (res && res.message) ? res.message : 'Gagal membuat BAST.', type: 'error', confirmButtonColor: '#0b2d52' });
                    }
                },
                error: function() {
                    if (typeof swal === 'function') {
                        swal({ title: 'Error', text: 'Terjadi kesalahan koneksi.', type: 'error', confirmButtonColor: '#0b2d52' });
                    }
                },
                complete: function() {
                    $btn.prop('disabled', false).html(orig);
                }
            });
        });

        $('#bsBastBody').on('click', '.js-bast-doc-up', function() {
            activeBastDocType = $(this).data('doc');
            $('#bastDocUploadInput').val('').trigger('click');
        });

        $('#bastDocUploadInput').on('change', function() {
            var file = this.files && this.files[0];
            var item = itemCache[activeItemIdx];
            if (!file || !activeBast || !activeBastDocType) return;

            var fd = new FormData();
            fd.append('id_bast', activeBast.id_bast);
            fd.append('doc_type', activeBastDocType);
            fd.append('doc_file', file);
            fd.append(csrfName, csrfHash);

            $.ajax({
                url: '<?= site_url('mobile/uploadBastDoc') ?>',
                type: 'POST',
                dataType: 'json',
                data: fd,
                processData: false,
                contentType: false,
                success: function(res) {
                    if (res && res.success) {
                        loadAsetBast(item);
                        if (typeof swal === 'function') {
                            swal({ title: 'Dokumen Diunggah!', text: res.message, type: 'success', timer: 1300, showConfirmButton: false });
                        }
                    } else if (typeof swal === 'function') {
                        swal({ title: 'Gagal Upload', text: (res && res.message) ? res.message : 'Gagal mengunggah dokumen.', type: 'error', confirmButtonColor: '#0b2d52' });
                    }
                },
                error: function() {
                    if (typeof swal === 'function') {
                        swal({ title: 'Error', text: 'Gagal mengunggah dokumen ke server.', type: 'error', confirmButtonColor: '#0b2d52' });
                    }
                }
            });
        });

        $('#bsBastBody').on('click', '#btnOpenBastReturn', function() {
            $('#bastReturnForm').toggle();
        });

        $('#btnCancelBastReturn').on('click', function() {
            $('#bastReturnForm').hide();
        });

        $('#bastReturnForm').on('submit', function(e) {
            e.preventDefault();
            var item = itemCache[activeItemIdx];
            if (!item || !activeBast) return;

            var fileInput = document.getElementById('br_file');
            if (!fileInput || !fileInput.files || !fileInput.files[0]) {
                if (typeof swal === 'function') {
                    swal({ title: 'Dokumen Wajib', text: 'Wajib unggah BAST Pengembalian dari pemegang barang ke pengurus barang.', type: 'warning', confirmButtonColor: '#0b2d52' });
                }
                return;
            }

            var $btn = $('#btnSaveBastReturn');
            var orig = $btn.html();
            $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Memproses...');

            var fd = new FormData(this);
            fd.append('id_bast', activeBast.id_bast);
            fd.append(csrfName, csrfHash);

            $.ajax({
                url: '<?= site_url('mobile/completeBastReturn') ?>',
                type: 'POST',
                dataType: 'json',
                data: fd,
                processData: false,
                contentType: false,
                success: function(res) {
                    if (res && res.success) {
                        $('#bastReturnForm')[0].reset();
                        // Pemegang aset dikosongkan setelah barang dikembalikan
                        item.pegawai_id = 0;
                        item.pegawai_nama = 'Belum ditetapkan';
                        $('#bsHolderName').text('Belum ditetapkan');
                        $('#alFeed .al-card[data-idx="' + activeItemIdx + '"] .al-holder-text').text('Belum ditetapkan');
                        loadAsetBast(item);
                        if (typeof swal === 'function') {
                            swal({ title: 'BAST Selesai!', text: res.message, type: 'success', timer: 1600, showConfirmButton: false });
                        }
                    } else if (typeof swal === 'function') {
                        swal({ title: 'Gagal', text: (res && res.message) ? res.message : 'Gagal menyelesaikan BAST.', type: 'error', confirmButtonColor: '#0b2d52' });
                    }
                },
                error: function() {
                    if (typeof swal === 'function') {
                        swal({ title: 'Error', text: 'Terjadi kesalahan saat memproses pengembalian.', type: 'error', confirmButtonColor: '#0b2d52' });
                    }
                },
                complete: function() {
                    $btn.prop('disabled', false).html(orig);
                }
            });
        });

        // === PETA INTERAKTIF DATA TANAH (LEAFLET OSM + SATELIT) ===
        var DEFAULT_LAT = -7.008300;
        var DEFAULT_LNG = 113.860600;
        var tanahMap = null;
        var tanahMarker = null;
        var tanahPolygonLayer = null;
        var tanahOsmLayer = null;
        var tanahSatLayer = null;
        var tanahIsSat = true;
        var polyDrawMode = false;
        var drawPolyPoints = [];
        var drawPolyShape = null;
        var drawVertexMarkers = [];

        var allTanahMap = null;
        var allTanahMarkersLayer = null;
        var allTanahOsmLayer = null;
        var allTanahSatLayer = null;
        var allTanahIsSat = true;

        function parseLatLngText(raw) {
            if (!raw) return null;
            var m = String(raw).match(/(-?\d{1,2}\.\d+)\s*,\s*(-?\d{1,3}\.\d+)/);
            if (!m) return null;
            var lat = parseFloat(m[1]);
            var lng = parseFloat(m[2]);
            if (isNaN(lat) || isNaN(lng) || lat < -90 || lat > 90 || lng < -180 || lng > 180) return null;
            return { lat: lat, lng: lng };
        }

        function setTanahMarkerPos(lat, lng, panTo) {
            if (!tanahMap || typeof L === 'undefined') return;
            var latFixed = parseFloat(lat).toFixed(6);
            var lngFixed = parseFloat(lng).toFixed(6);
            $('#tanahLatInput').val(latFixed);
            $('#tanahLngInput').val(lngFixed);

            var gmUrl = 'https://www.google.com/maps?q=' + encodeURIComponent(latFixed + ',' + lngFixed);
            $('#btnTanahOpenGmaps').attr('href', gmUrl).css('display', 'inline-flex');

            if (!tanahMarker) {
                tanahMarker = L.marker([lat, lng], { draggable: true }).addTo(tanahMap);
                tanahMarker.on('dragend', function(ev) {
                    var pos = ev.target.getLatLng();
                    setTanahMarkerPos(pos.lat, pos.lng, false);
                });
            } else {
                tanahMarker.setLatLng([lat, lng]);
            }
            if (panTo) {
                tanahMap.setView([lat, lng], Math.max(tanahMap.getZoom(), 16));
            }
        }

        function initTanahDetailMap(item) {
            if (!isTanah || typeof L === 'undefined') return;
            exitPolyDrawMode(true);

            var hasCoord = (item.lat != null && item.lng != null);
            var initLat = hasCoord ? parseFloat(item.lat) : DEFAULT_LAT;
            var initLng = hasCoord ? parseFloat(item.lng) : DEFAULT_LNG;

            $('#tanahPasteLink').val('');
            $('#tanahLetakInput').val(item.letak || '');

            if (hasCoord) {
                $('#tanahMapStatusBadge').text('Terpetakan').css({ background: '#dcfce7', color: '#15803d' });
                $('#tanahLatInput').val(initLat.toFixed(6));
                $('#tanahLngInput').val(initLng.toFixed(6));
                $('#btnTanahOpenGmaps').attr('href', 'https://www.google.com/maps?q=' + encodeURIComponent(initLat.toFixed(6) + ',' + initLng.toFixed(6))).css('display', 'inline-flex');
            } else {
                $('#tanahMapStatusBadge').text('Belum Dipetakan').css({ background: '#e2e8f0', color: '#475569' });
                $('#tanahLatInput').val('');
                $('#tanahLngInput').val('');
                $('#btnTanahOpenGmaps').hide();
            }

            if (!tanahMap) {
                tanahOsmLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 20,
                    maxNativeZoom: 19,
                    attribution: '&copy; OpenStreetMap'
                });
                tanahSatLayer = L.tileLayer('https://mt{s}.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
                    subdomains: ['0', '1', '2', '3'],
                    maxZoom: 20,
                    attribution: '&copy; Google Satellite'
                });
                tanahMap = L.map('tanahDetailMap', {
                    center: [initLat, initLng],
                    zoom: hasCoord ? 18 : 13,
                    layers: [tanahSatLayer]
                });
                tanahIsSat = true;
                $('#btnTanahLayerToggle').html('<i class="fa fa-map-o"></i> Peta Jalan');
                tanahMap.on('click', function(ev) {
                    if (polyDrawMode) {
                        drawPolyPoints.push({ lat: ev.latlng.lat, lng: ev.latlng.lng });
                        renderDrawPolygon();
                    } else {
                        setTanahMarkerPos(ev.latlng.lat, ev.latlng.lng, false);
                    }
                });
            } else {
                tanahMap.setView([initLat, initLng], hasCoord ? 18 : 13);
            }

            if (hasCoord) {
                setTanahMarkerPos(initLat, initLng, false);
            } else if (tanahMarker) {
                tanahMap.removeLayer(tanahMarker);
                tanahMarker = null;
            }

            if (tanahPolygonLayer) {
                tanahMap.removeLayer(tanahPolygonLayer);
                tanahPolygonLayer = null;
            }
            if (item.polygon_geojson) {
                tanahPolygonLayer = L.geoJSON(item.polygon_geojson, {
                    style: { color: '#facc15', weight: 2.5, fillColor: '#10b981', fillOpacity: 0.35 }
                }).addTo(tanahMap);
            }

            if (item.kml_file) {
                $('#tanahKmlInfo').html('<i class="fa fa-check-circle" style="color:#059669;"></i> KML terpasang: <strong>' + esc(item.kml_file) + '</strong>');
                if (item.kml_url) {
                    $('#tanahKmlDownload').attr('href', item.kml_url).css('display', 'inline-flex');
                } else {
                    $('#tanahKmlDownload').hide();
                }
            } else {
                $('#tanahKmlInfo').text('Belum ada file KML diimpor');
                $('#tanahKmlDownload').hide();
            }

            setTimeout(function() {
                if (tanahMap) {
                    tanahMap.invalidateSize();
                    if (tanahPolygonLayer && tanahPolygonLayer.getBounds && tanahPolygonLayer.getBounds().isValid()) {
                        tanahMap.fitBounds(tanahPolygonLayer.getBounds(), { padding: [18, 18], maxZoom: 19 });
                    }
                }
            }, 220);
        }

        if (isTanah) {
            function calcSphericalAreaM2(pts) {
                if (!pts || pts.length < 3) return 0;
                var R = 6378137;
                var rad = Math.PI / 180;
                var area = 0;
                for (var i = 0; i < pts.length; i++) {
                    var p1 = pts[i];
                    var p2 = pts[(i + 1) % pts.length];
                    area += ((p2.lng - p1.lng) * rad) * (2 + Math.sin(p1.lat * rad) + Math.sin(p2.lat * rad));
                }
                return Math.abs(area * R * R / 2);
            }

            function extractRingFromGeojson(gj) {
                if (!gj) return [];
                var ring = null;
                if (gj.type === 'FeatureCollection' && gj.features && gj.features.length) {
                    for (var i = 0; i < gj.features.length; i++) {
                        var g = gj.features[i] && gj.features[i].geometry;
                        if (g && g.type === 'Polygon' && g.coordinates && g.coordinates[0]) {
                            ring = g.coordinates[0];
                            break;
                        }
                        if (g && g.type === 'LineString' && g.coordinates) {
                            ring = g.coordinates;
                            break;
                        }
                    }
                } else if (gj.type === 'Polygon' && gj.coordinates && gj.coordinates[0]) {
                    ring = gj.coordinates[0];
                }
                if (!ring || !ring.length) return [];
                var pts = [];
                for (var j = 0; j < ring.length; j++) {
                    pts.push({ lat: parseFloat(ring[j][1]), lng: parseFloat(ring[j][0]) });
                }
                if (pts.length > 1) {
                    var first = pts[0], last = pts[pts.length - 1];
                    if (Math.abs(first.lat - last.lat) < 1e-7 && Math.abs(first.lng - last.lng) < 1e-7) {
                        pts.pop();
                    }
                }
                return pts;
            }

            function clearDrawLayers() {
                if (drawPolyShape && tanahMap) {
                    tanahMap.removeLayer(drawPolyShape);
                    drawPolyShape = null;
                }
                for (var i = 0; i < drawVertexMarkers.length; i++) {
                    if (tanahMap) tanahMap.removeLayer(drawVertexMarkers[i]);
                }
                drawVertexMarkers = [];
            }

            function renderDrawPolygon() {
                clearDrawLayers();
                $('#polyPtCount').text(drawPolyPoints.length);
                var areaM2 = calcSphericalAreaM2(drawPolyPoints);
                $('#polyAreaEst').text(areaM2 > 0 ? (Math.round(areaM2).toLocaleString('id-ID') + ' m²') : '0 m²');

                if (!tanahMap) return;
                var latlngs = [];
                for (var i = 0; i < drawPolyPoints.length; i++) {
                    latlngs.push([drawPolyPoints[i].lat, drawPolyPoints[i].lng]);
                }
                if (latlngs.length >= 3) {
                    drawPolyShape = L.polygon(latlngs, {
                        color: '#facc15', weight: 2.5, dashArray: '6,4', fillColor: '#10b981', fillOpacity: 0.35
                    }).addTo(tanahMap);
                } else if (latlngs.length === 2) {
                    drawPolyShape = L.polyline(latlngs, {
                        color: '#facc15', weight: 2.5, dashArray: '6,4'
                    }).addTo(tanahMap);
                }

                var vIcon = L.divIcon({ className: 'tanah-vertex-icon', iconSize: [16, 16], iconAnchor: [8, 8] });
                for (var k = 0; k < drawPolyPoints.length; k++) {
                    (function(idx) {
                        var m = L.marker([drawPolyPoints[idx].lat, drawPolyPoints[idx].lng], {
                            draggable: true,
                            icon: vIcon
                        }).addTo(tanahMap);
                        m.on('drag', function(ev) {
                            var p = ev.target.getLatLng();
                            drawPolyPoints[idx] = { lat: p.lat, lng: p.lng };
                            if (drawPolyShape) {
                                var ll = [];
                                for (var n = 0; n < drawPolyPoints.length; n++) ll.push([drawPolyPoints[n].lat, drawPolyPoints[n].lng]);
                                drawPolyShape.setLatLngs(ll);
                            }
                            var a = calcSphericalAreaM2(drawPolyPoints);
                            $('#polyAreaEst').text(a > 0 ? (Math.round(a).toLocaleString('id-ID') + ' m²') : '0 m²');
                        });
                        m.on('click', function(ev) {
                            L.DomEvent.stopPropagation(ev);
                            drawPolyPoints.splice(idx, 1);
                            renderDrawPolygon();
                        });
                        drawVertexMarkers.push(m);
                    })(k);
                }
            }

            function exitPolyDrawMode(silent) {
                polyDrawMode = false;
                clearDrawLayers();
                drawPolyPoints = [];
                $('#tanahPolyToolbar').hide();
                $('#tanahDetailMap').removeClass('drawing');
                $('#btnTanahDrawPoly').html('<i class="fa fa-pencil-square-o"></i> Gambar / Edit Polygon (KML)');
                if (!silent && tanahMap) {
                    var item = itemCache[activeItemIdx];
                    if (item && item.polygon_geojson && !tanahPolygonLayer) {
                        tanahPolygonLayer = L.geoJSON(item.polygon_geojson, {
                            style: { color: '#facc15', weight: 2.5, fillColor: '#10b981', fillOpacity: 0.35 }
                        }).addTo(tanahMap);
                    }
                    setTimeout(function() { if (tanahMap) tanahMap.invalidateSize(); }, 220);
                }
            }

            function enterPolyDrawMode() {
                if (!tanahMap) return;
                polyDrawMode = true;
                var item = itemCache[activeItemIdx];
                if (tanahPolygonLayer) {
                    tanahMap.removeLayer(tanahPolygonLayer);
                    tanahPolygonLayer = null;
                }
                drawPolyPoints = (item && item.polygon_geojson) ? extractRingFromGeojson(item.polygon_geojson) : [];
                $('#tanahPolyToolbar').show();
                $('#tanahDetailMap').addClass('drawing');
                $('#btnTanahDrawPoly').html('<i class="fa fa-times"></i> Tutup Mode Gambar Polygon');
                renderDrawPolygon();
                setTimeout(function() {
                    if (tanahMap) {
                        tanahMap.invalidateSize();
                        if (drawPolyShape && drawPolyShape.getBounds && drawPolyShape.getBounds().isValid()) {
                            tanahMap.fitBounds(drawPolyShape.getBounds(), { padding: [22, 22], maxZoom: 19 });
                        }
                    }
                }, 220);
            }

            $('#btnTanahDrawPoly').on('click', function() {
                if (polyDrawMode) exitPolyDrawMode(false);
                else enterPolyDrawMode();
            });

            $('#btnPolyUndo').on('click', function() {
                if (drawPolyPoints.length > 0) {
                    drawPolyPoints.pop();
                    renderDrawPolygon();
                }
            });

            $('#btnPolyClear').on('click', function() {
                drawPolyPoints = [];
                renderDrawPolygon();
            });

            $('#btnPolyCancel').on('click', function() {
                exitPolyDrawMode(false);
            });

            $('#btnPolySave').on('click', function() {
                var item = itemCache[activeItemIdx];
                if (!item) return;
                if (drawPolyPoints.length < 3) {
                    if (typeof swal === 'function') {
                        swal({ title: 'Titik Kurang', text: 'Ketuk minimal 3 titik sudut pada peta untuk membentuk polygon bidang tanah.', type: 'warning', confirmButtonColor: '#b45309' });
                    }
                    return;
                }

                var wasMapped = (item.lat != null && item.lng != null);
                var $btn = $(this);
                var orig = $btn.html();
                $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Menyimpan Polygon & KML...');

                var payload = {
                    id: item.id,
                    points: JSON.stringify(drawPolyPoints)
                };
                payload[csrfName] = csrfHash;

                $.ajax({
                    url: '<?= site_url('mobile/saveTanahPolygon') ?>',
                    type: 'POST',
                    dataType: 'json',
                    data: payload,
                    success: function(res) {
                        if (res && res.success) {
                            item.kml_file = res.kml_file || '';
                            item.kml_url = res.kml_url || '';
                            item.polygon_geojson = res.polygon_geojson || null;
                            item.lat = res.lat;
                            item.lng = res.lng;
                            item.coords_url = res.coords_url;

                            exitPolyDrawMode(true);
                            if (tanahPolygonLayer && tanahMap) {
                                tanahMap.removeLayer(tanahPolygonLayer);
                                tanahPolygonLayer = null;
                            }
                            if (res.polygon_geojson && tanahMap) {
                                tanahPolygonLayer = L.geoJSON(res.polygon_geojson, {
                                    style: { color: '#facc15', weight: 2.5, fillColor: '#10b981', fillOpacity: 0.35 }
                                }).addTo(tanahMap);
                            }

                            setTanahMarkerPos(res.lat, res.lng, false);
                            setTimeout(function() {
                                if (tanahMap) {
                                    tanahMap.invalidateSize();
                                    if (tanahPolygonLayer && tanahPolygonLayer.getBounds && tanahPolygonLayer.getBounds().isValid()) {
                                        tanahMap.fitBounds(tanahPolygonLayer.getBounds(), { padding: [18, 18], maxZoom: 19 });
                                    }
                                }
                            }, 220);

                            var gmUrl = 'https://www.google.com/maps?q=' + encodeURIComponent(res.lat + ',' + res.lng);
                            $('#bsMapBtn').attr('href', gmUrl).css('display', 'flex');
                            $('#btnTanahOpenGmaps').attr('href', gmUrl).css('display', 'inline-flex');
                            $('#tanahMapStatusBadge').text('Terpetakan').css({ background: '#dcfce7', color: '#15803d' });
                            $('#tanahKmlInfo').html('<i class="fa fa-check-circle" style="color:#059669;"></i> KML terpasang: <strong>' + esc(item.kml_file) + '</strong>');
                            if (item.kml_url) {
                                $('#tanahKmlDownload').attr('href', item.kml_url).css('display', 'inline-flex');
                            }

                            var $card = $('#alFeed .al-card[data-idx="' + activeItemIdx + '"]');
                            if ($card.length) {
                                $card.find('.al-tanah-map-pill')
                                    .css({ background: '#dcfce7', color: '#15803d' })
                                    .html('<i class="fa fa-map-marker"></i> Terpetakan');
                            }
                            if (!wasMapped) {
                                hdrMappedCount += 1;
                                $('#hdrMappedCount').text(hdrMappedCount);
                            }

                            if (typeof swal === 'function') {
                                swal({ title: 'Polygon & KML Tersimpan!', text: res.message, type: 'success', timer: 1600, showConfirmButton: false });
                            }
                        } else if (typeof swal === 'function') {
                            swal({ title: 'Gagal', text: (res && res.message) ? res.message : 'Gagal menyimpan polygon.', type: 'error', confirmButtonColor: '#059669' });
                        }
                    },
                    error: function() {
                        if (typeof swal === 'function') {
                            swal({ title: 'Error', text: 'Terjadi kesalahan saat menyimpan polygon.', type: 'error', confirmButtonColor: '#059669' });
                        }
                    },
                    complete: function() {
                        $btn.prop('disabled', false).html(orig);
                    }
                });
            });

            $('#btnTanahLayerToggle').on('click', function() {
                if (!tanahMap) return;
                if (tanahIsSat) {
                    tanahMap.removeLayer(tanahSatLayer);
                    tanahOsmLayer.addTo(tanahMap);
                    tanahIsSat = false;
                    $(this).html('<i class="fa fa-globe"></i> Satelit');
                } else {
                    tanahMap.removeLayer(tanahOsmLayer);
                    tanahSatLayer.addTo(tanahMap);
                    tanahIsSat = true;
                    $(this).html('<i class="fa fa-map-o"></i> Peta Jalan');
                }
            });

            $('#btnTanahGps').on('click', function() {
                if (!navigator.geolocation) {
                    if (typeof swal === 'function') swal({ title: 'Tidak Didukung', text: 'Browser/perangkat tidak mendukung GPS.', type: 'warning' });
                    return;
                }
                var $b = $(this);
                var orig = $b.html();
                $b.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> GPS...');
                navigator.geolocation.getCurrentPosition(function(pos) {
                    $b.prop('disabled', false).html(orig);
                    setTanahMarkerPos(pos.coords.latitude, pos.coords.longitude, true);
                }, function() {
                    $b.prop('disabled', false).html(orig);
                    if (typeof swal === 'function') swal({ title: 'Gagal GPS', text: 'Pastikan izin lokasi (GPS) aktif di perangkat Anda.', type: 'warning' });
                }, { enableHighAccuracy: true, timeout: 10000 });
            });

            $('#tanahPasteLink').on('input paste', function() {
                var el = this;
                setTimeout(function() {
                    var parsed = parseLatLngText($(el).val());
                    if (parsed) {
                        setTanahMarkerPos(parsed.lat, parsed.lng, true);
                    }
                }, 50);
            });

            $('#tanahLatInput, #tanahLngInput').on('change', function() {
                var lat = parseFloat($('#tanahLatInput').val());
                var lng = parseFloat($('#tanahLngInput').val());
                if (!isNaN(lat) && !isNaN(lng) && lat >= -90 && lat <= 90 && lng >= -180 && lng <= 180) {
                    setTanahMarkerPos(lat, lng, true);
                }
            });

            $('#btnSaveTanahMap').on('click', function() {
                var item = itemCache[activeItemIdx];
                if (!item) return;

                var lat = $.trim($('#tanahLatInput').val());
                var lng = $.trim($('#tanahLngInput').val());
                var letak = $.trim($('#tanahLetakInput').val());

                if (!lat || !lng || isNaN(parseFloat(lat)) || isNaN(parseFloat(lng))) {
                    if (typeof swal === 'function') {
                        swal({ title: 'Titik Belum Dipilih', text: 'Ketuk peta, tekan GPS Saya, atau masukkan Latitude & Longitude terlebih dahulu.', type: 'warning', confirmButtonColor: '#059669' });
                    }
                    return;
                }

                var wasMapped = (item.lat != null && item.lng != null);
                var $btn = $(this);
                var orig = $btn.html();
                $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Menyimpan...');

                var payload = { id: item.id, latitude: lat, longitude: lng, letak: letak };
                payload[csrfName] = csrfHash;

                $.ajax({
                    url: '<?= site_url('mobile/updateTanahLokasi') ?>',
                    type: 'POST',
                    dataType: 'json',
                    data: payload,
                    success: function(res) {
                        if (res && res.success) {
                            item.lat = res.lat;
                            item.lng = res.lng;
                            item.coords_url = res.coords_url;
                            if (res.letak) {
                                item.letak = res.letak;
                                item.subtitle = res.letak;
                            }

                            var gmUrl = 'https://www.google.com/maps?q=' + encodeURIComponent(res.lat + ',' + res.lng);
                            $('#bsMapBtn').attr('href', gmUrl).css('display', 'flex');
                            $('#btnTanahOpenGmaps').attr('href', gmUrl).css('display', 'inline-flex');
                            $('#tanahMapStatusBadge').text('Terpetakan').css({ background: '#dcfce7', color: '#15803d' });

                            var $card = $('#alFeed .al-card[data-idx="' + activeItemIdx + '"]');
                            if ($card.length) {
                                $card.find('.al-tanah-map-pill')
                                    .css({ background: '#dcfce7', color: '#15803d' })
                                    .html('<i class="fa fa-map-marker"></i> Terpetakan');
                                if (res.letak) {
                                    $card.find('.al-sub').html('<i class="fa fa-info-circle"></i> ' + esc(res.letak));
                                }
                            }

                            if (!wasMapped) {
                                hdrMappedCount += 1;
                                $('#hdrMappedCount').text(hdrMappedCount);
                            }

                            if (typeof swal === 'function') {
                                swal({ title: 'Tersimpan!', text: res.message, type: 'success', timer: 1400, showConfirmButton: false });
                            }
                        } else if (typeof swal === 'function') {
                            swal({ title: 'Gagal', text: (res && res.message) ? res.message : 'Gagal menyimpan koordinat.', type: 'error', confirmButtonColor: '#059669' });
                        }
                    },
                    error: function() {
                        if (typeof swal === 'function') {
                            swal({ title: 'Error', text: 'Terjadi kesalahan koneksi.', type: 'error', confirmButtonColor: '#059669' });
                        }
                    },
                    complete: function() {
                        $btn.prop('disabled', false).html(orig);
                    }
                });
            });

            // Import File .KML Data Tanah
            $('#btnUploadTanahKml').on('click', function() {
                $('#tanahKmlInput').val('').trigger('click');
            });

            $('#tanahKmlInput').on('change', function() {
                var file = this.files && this.files[0];
                var item = itemCache[activeItemIdx];
                if (!file || !item) return;

                var wasMapped = (item.lat != null && item.lng != null);
                var $btn = $('#btnUploadTanahKml');
                var orig = $btn.html();
                $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Mengimpor KML...');

                var fd = new FormData();
                fd.append(csrfName, csrfHash);
                fd.append('id', item.id);
                fd.append('kml_file', file);

                $.ajax({
                    url: '<?= site_url('mobile/uploadTanahKml') ?>',
                    type: 'POST',
                    data: fd,
                    processData: false,
                    contentType: false,
                    dataType: 'json',
                    success: function(res) {
                        if (res && res.success) {
                            item.kml_file = res.kml_file || '';
                            item.kml_url = res.kml_url || '';
                            item.polygon_geojson = res.polygon_geojson || null;
                            item.lat = res.lat;
                            item.lng = res.lng;
                            item.coords_url = res.coords_url;

                            if (tanahPolygonLayer && tanahMap) {
                                tanahMap.removeLayer(tanahPolygonLayer);
                                tanahPolygonLayer = null;
                            }
                            if (res.polygon_geojson && tanahMap) {
                                tanahPolygonLayer = L.geoJSON(res.polygon_geojson, {
                                    style: { color: '#facc15', weight: 2.5, fillColor: '#10b981', fillOpacity: 0.35 }
                                }).addTo(tanahMap);
                            }

                            setTanahMarkerPos(res.lat, res.lng, false);
                            if (tanahPolygonLayer && tanahPolygonLayer.getBounds && tanahPolygonLayer.getBounds().isValid()) {
                                tanahMap.fitBounds(tanahPolygonLayer.getBounds(), { padding: [18, 18], maxZoom: 19 });
                            } else if (tanahMap) {
                                tanahMap.setView([res.lat, res.lng], 18);
                            }

                            var gmUrl = 'https://www.google.com/maps?q=' + encodeURIComponent(res.lat + ',' + res.lng);
                            $('#bsMapBtn').attr('href', gmUrl).css('display', 'flex');
                            $('#btnTanahOpenGmaps').attr('href', gmUrl).css('display', 'inline-flex');
                            $('#tanahMapStatusBadge').text('Terpetakan').css({ background: '#dcfce7', color: '#15803d' });
                            $('#tanahKmlInfo').html('<i class="fa fa-check-circle" style="color:#059669;"></i> KML terpasang: <strong>' + esc(item.kml_file) + '</strong>');
                            if (item.kml_url) {
                                $('#tanahKmlDownload').attr('href', item.kml_url).css('display', 'inline-flex');
                            }

                            var $card = $('#alFeed .al-card[data-idx="' + activeItemIdx + '"]');
                            if ($card.length) {
                                $card.find('.al-tanah-map-pill')
                                    .css({ background: '#dcfce7', color: '#15803d' })
                                    .html('<i class="fa fa-map-marker"></i> Terpetakan');
                            }
                            if (!wasMapped) {
                                hdrMappedCount += 1;
                                $('#hdrMappedCount').text(hdrMappedCount);
                            }

                            if (typeof swal === 'function') {
                                swal({ title: 'KML Diimpor!', text: res.message, type: 'success', timer: 1600, showConfirmButton: false });
                            }
                        } else if (typeof swal === 'function') {
                            swal({ title: 'Gagal Import KML', text: (res && res.message) ? res.message : 'Gagal memproses file KML.', type: 'error', confirmButtonColor: '#059669' });
                        }
                    },
                    error: function() {
                        if (typeof swal === 'function') {
                            swal({ title: 'Error', text: 'Terjadi kesalahan saat mengunggah file KML.', type: 'error', confirmButtonColor: '#059669' });
                        }
                    },
                    complete: function() {
                        $btn.prop('disabled', false).html(orig);
                    }
                });
            });

            // Modal Peta Semua Data Tanah
            function openAllTanahMap() {
                $('#allTanahMapSheet').addClass('open');
                $('#allTanahMapInfo').text('Memuat titik lokasi tanah...');

                if (!allTanahMap && typeof L !== 'undefined') {
                    allTanahOsmLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 20, maxNativeZoom: 19, attribution: '&copy; OpenStreetMap' });
                    allTanahSatLayer = L.tileLayer('https://mt{s}.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', { subdomains: ['0', '1', '2', '3'], maxZoom: 20, attribution: '&copy; Google Satellite' });
                    allTanahMap = L.map('tanahAllMap', { center: [DEFAULT_LAT, DEFAULT_LNG], zoom: 13, layers: [allTanahSatLayer] });
                    allTanahIsSat = true;
                    $('#btnAllTanahLayerToggle').html('<i class="fa fa-map-o"></i> Peta Jalan');
                    allTanahMarkersLayer = L.layerGroup().addTo(allTanahMap);
                }

                setTimeout(function() {
                    if (allTanahMap) allTanahMap.invalidateSize();
                }, 220);

                var payload = {};
                payload[csrfName] = csrfHash;
                $.ajax({
                    url: '<?= site_url('mobile/getTanahMapPoints') ?>',
                    type: 'POST',
                    dataType: 'json',
                    data: payload,
                    success: function(res) {
                        var pts = (res && res.points) ? res.points : [];
                        $('#allTanahMapInfo').text(pts.length + ' bidang tanah sudah memiliki titik peta');
                        if (!allTanahMap || !allTanahMarkersLayer) return;

                        allTanahMarkersLayer.clearLayers();
                        if (pts.length === 0) {
                            allTanahMap.setView([DEFAULT_LAT, DEFAULT_LNG], 11);
                            return;
                        }

                        var bounds = L.latLngBounds([]);
                        for (var i = 0; i < pts.length; i++) {
                            var p = pts[i];
                            var gm = (p.lat != null && p.lng != null)
                                ? ('https://www.google.com/maps?q=' + encodeURIComponent(p.lat + ',' + p.lng))
                                : '#';
                            var popupHtml = '<div style="font-size:12px; line-height:1.45; min-width:170px;">'
                                + '<div style="font-weight:800; color:#065f46; margin-bottom:2px;">' + esc(p.name) + '</div>'
                                + '<div style="color:#475569;">' + esc(p.letak) + '</div>'
                                + '<div style="color:#334155; margin-top:3px;">Luas: <strong>' + esc(p.luas) + ' m&sup2;</strong> &middot; Thn ' + esc(p.tahun) + '</div>'
                                + '<div style="font-weight:800; color:#0b2d52; margin-top:2px;">' + esc(p.nilai_fmt) + '</div>'
                                + (gm !== '#' ? ('<div style="margin-top:6px; display:flex; gap:6px;">'
                                    + '<a href="' + gm + '" target="_blank" style="padding:4px 8px; border-radius:6px; background:#059669; color:#fff; text-decoration:none; font-weight:700; font-size:11px;">Google Maps</a>'
                                + '</div>') : '')
                            + '</div>';

                            if (p.polygon_geojson) {
                                var polyLayer = L.geoJSON(p.polygon_geojson, {
                                    style: { color: '#facc15', weight: 2.5, fillColor: '#10b981', fillOpacity: 0.35 }
                                }).bindPopup(popupHtml).addTo(allTanahMarkersLayer);
                                if (polyLayer.getBounds && polyLayer.getBounds().isValid()) {
                                    bounds.extend(polyLayer.getBounds());
                                }
                            }
                            if (p.lat != null && p.lng != null) {
                                bounds.extend([p.lat, p.lng]);
                                L.marker([p.lat, p.lng]).bindPopup(popupHtml).addTo(allTanahMarkersLayer);
                            }
                        }
                        if (bounds.isValid()) {
                            allTanahMap.fitBounds(bounds, { padding: [26, 26], maxZoom: 18 });
                        } else {
                            allTanahMap.setView([DEFAULT_LAT, DEFAULT_LNG], 13);
                        }
                    },
                    error: function() {
                        $('#allTanahMapInfo').text('Gagal memuat titik peta.');
                    }
                });
            }

            $('#btnOpenAllTanahMap').on('click', openAllTanahMap);
            $('#allMapClose').on('click', function() { $('#allTanahMapSheet').removeClass('open'); });
            $('#allTanahMapSheet').on('click', function(e) {
                if (e.target === this) $(this).removeClass('open');
            });
            $('#btnAllTanahLayerToggle').on('click', function() {
                if (!allTanahMap) return;
                if (allTanahIsSat) {
                    allTanahMap.removeLayer(allTanahSatLayer);
                    allTanahOsmLayer.addTo(allTanahMap);
                    allTanahIsSat = false;
                    $(this).html('<i class="fa fa-globe"></i> Satelit');
                } else {
                    allTanahMap.removeLayer(allTanahOsmLayer);
                    allTanahSatLayer.addTo(allTanahMap);
                    allTanahIsSat = true;
                    $(this).html('<i class="fa fa-map-o"></i> Peta Jalan');
                }
            });
        }

        fetchAset(true);

        $('#alFeed').on('click', '.al-card', function() {
            openDetail(parseInt($(this).data('idx'), 10));
        });

        $('#alLoadMore').on('click', function() {
            hasMore = true;
            fetchAset(false);
        });

        $('#alSearch').on('input', function() {
            var val = $(this).val().trim();
            $('#alClear').css('display', val.length ? 'flex' : 'none');
            clearTimeout(searchTimer);
            searchTimer = setTimeout(function() {
                searchQuery = val;
                fetchAset(true);
            }, 350);
        });

        $('#alClear').on('click', function() {
            $('#alSearch').val('');
            $(this).hide();
            searchQuery = '';
            fetchAset(true);
        });
    })(jQuery);
</script>
