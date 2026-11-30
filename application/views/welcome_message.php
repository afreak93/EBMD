<?php
// Kalkulasi Nilai & Persentase KIB
$val_a = isset($ttlkiba->total) ? floatval($ttlkiba->total) : 0;
$val_b = isset($ttlkibb->total) ? floatval($ttlkibb->total) : 0;
$val_c = isset($ttlkibc->total) ? floatval($ttlkibc->total) : 0;
$val_d = isset($ttlkibd->total) ? floatval($ttlkibd->total) : 0;
$val_e = isset($ttlkibe->total) ? floatval($ttlkibe->total) : 0;
$val_total = $val_a + $val_b + $val_c + $val_d + $val_e;

$pct_a = $val_total > 0 ? round(($val_a / $val_total) * 100, 1) : 0;
$pct_b = $val_total > 0 ? round(($val_b / $val_total) * 100, 1) : 0;
$pct_c = $val_total > 0 ? round(($val_c / $val_total) * 100, 1) : 0;
$pct_d = $val_total > 0 ? round(($val_d / $val_total) * 100, 1) : 0;
$pct_e = $val_total > 0 ? round(($val_e / $val_total) * 100, 1) : 0;
?>

<style type="text/css">
    /* Harmonisasi dengan Metronic Page Head */
    .page-head {
        margin-bottom: 10px !important;
    }
    .page-head .page-title h1 {
        font-size: 24px !important;
        font-weight: 700 !important;
        color: #1e293b !important;
        letter-spacing: -0.5px !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    /* Global Dashboard Scoped Styles */
    .kib-dashboard {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        color: #1e293b;
        margin-top: 10px;
        margin-bottom: 30px;
    }

    /* Welcome Hero Banner (Presisi Grid Bootstrap) */
    .kib-hero-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #1e3a8a 100%);
        border-radius: 14px;
        padding: 24px 28px;
        color: #ffffff;
        box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.35);
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
    .kib-hero-banner::before {
        content: "";
        position: absolute;
        top: -60px;
        right: -60px;
        width: 240px;
        height: 240px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(59, 130, 246, 0.25) 0%, rgba(255, 255, 255, 0) 70%);
        pointer-events: none;
    }
    .kib-hero-banner::after {
        content: "";
        position: absolute;
        bottom: -40px;
        left: 20%;
        width: 180px;
        height: 180px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(16, 185, 129, 0.2) 0%, rgba(255, 255, 255, 0) 70%);
        pointer-events: none;
    }
    .kib-hero-content {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        position: relative;
        z-index: 2;
    }
    .kib-hero-text {
        flex: 1 1 500px;
        min-width: 280px;
        padding-right: 15px;
    }
    .kib-hero-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(8px);
        padding: 5px 14px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        color: #38bdf8;
        border: 1px solid rgba(255, 255, 255, 0.15);
        margin-bottom: 10px;
    }
    .kib-hero-title {
        font-size: 20px;
        font-weight: 700;
        margin: 0 0 6px 0;
        color: #ffffff;
        letter-spacing: -0.3px;
        line-height: 1.3;
    }
    .kib-hero-subtitle {
        font-size: 13px;
        color: #cbd5e1;
        margin: 0;
        max-width: 650px;
        line-height: 1.5;
    }
    .kib-hero-stat-wrap {
        flex: 0 0 auto;
        margin-top: 10px;
    }
    .kib-hero-stat-card {
        background: rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 12px;
        padding: 16px 22px;
        text-align: right;
        min-width: 260px;
    }
    .kib-hero-stat-label {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.7px;
        color: #94a3b8;
        margin-bottom: 4px;
    }
    .kib-hero-stat-value {
        font-size: 22px;
        font-weight: 800;
        color: #38bdf8;
        margin: 0;
        letter-spacing: -0.5px;
    }
    .kib-hero-stat-meta {
        font-size: 11px;
        color: #94a3b8;
        margin-top: 4px;
    }

    /* KIB 5-Column Grid Presisi */
    .kib-card-col {
        position: relative;
        min-height: 1px;
        padding-left: 15px;
        padding-right: 15px;
        margin-bottom: 20px;
    }
    @media (min-width: 1200px) {
        .kib-card-col {
            width: 20%;
            float: left;
        }
    }
    @media (min-width: 992px) and (max-width: 1199px) {
        .kib-card-col {
            width: 33.333%;
            float: left;
        }
    }
    @media (min-width: 768px) and (max-width: 991px) {
        .kib-card-col {
            width: 50%;
            float: left;
        }
    }

    .kib-card {
        border-radius: 14px;
        color: #ffffff;
        padding: 20px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
        transition: transform 0.25s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 160px;
        text-decoration: none !important;
        border: 1px solid rgba(255, 255, 255, 0.15);
    }
    .kib-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.18);
        color: #ffffff;
    }

    /* KIB Color Themes */
    .kib-card-a {
        background: linear-gradient(135deg, #059669 0%, #10b981 100%);
    }
    .kib-card-b {
        background: linear-gradient(135deg, #1d4ed8 0%, #3b82f6 100%);
    }
    .kib-card-c {
        background: linear-gradient(135deg, #6d28d9 0%, #8b5cf6 100%);
    }
    .kib-card-d {
        background: linear-gradient(135deg, #b45309 0%, #f59e0b 100%);
    }
    .kib-card-e {
        background: linear-gradient(135deg, #be185d 0%, #ec4899 100%);
    }

    .kib-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }
    .kib-card-badge {
        background: rgba(255, 255, 255, 0.22);
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }
    .kib-card-pct {
        font-size: 11px;
        font-weight: 600;
        background: rgba(0, 0, 0, 0.18);
        padding: 2px 8px;
        border-radius: 12px;
    }
    .kib-card-title {
        font-size: 13px;
        font-weight: 600;
        color: rgba(255, 255, 255, 0.95);
        margin: 0 0 4px 0;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .kib-card-desc {
        font-size: 11px;
        color: rgba(255, 255, 255, 0.8);
        margin: 0 0 10px 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .kib-card-value {
        font-size: 18px;
        font-weight: 800;
        letter-spacing: -0.3px;
        color: #ffffff;
        margin: 0;
        line-height: 1.2;
    }
    .kib-card-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 14px;
        padding-top: 10px;
        border-top: 1px solid rgba(255, 255, 255, 0.2);
        font-size: 11px;
        color: rgba(255, 255, 255, 0.9);
        font-weight: 500;
    }
    .kib-card-footer i {
        transition: transform 0.2s ease;
    }
    .kib-card:hover .kib-card-footer i {
        transform: translateX(4px);
    }
    .kib-card-bg-icon {
        position: absolute;
        bottom: -12px;
        right: -8px;
        font-size: 68px;
        color: rgba(255, 255, 255, 0.12);
        pointer-events: none;
    }

    /* Modern Card Sections */
    .kib-box {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
        margin-bottom: 25px;
        overflow: hidden;
    }
    .kib-box-header {
        padding: 18px 24px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #ffffff;
    }
    .kib-box-title {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .kib-box-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
    }
    .kib-box-icon.icon-blue {
        background: #eff6ff;
        color: #2563eb;
    }
    .kib-box-icon.icon-purple {
        background: #f5f3ff;
        color: #7c3aed;
    }
    .kib-box-icon.icon-amber {
        background: #fffbeb;
        color: #d97706;
    }
    .kib-box-title h3 {
        font-size: 16px;
        font-weight: 700;
        margin: 0;
        color: #0f172a;
    }
    .kib-box-title p {
        font-size: 12px;
        color: #64748b;
        margin: 2px 0 0 0;
    }
    .kib-box-body {
        padding: 22px 24px;
    }

    /* Legend Pills for Table */
    .kib-legend-wrap {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .kib-legend-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }
    .pill-danger {
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fee2e2;
    }
    .pill-warning {
        background: #fffbeb;
        color: #b45309;
        border: 1px solid #fef3c7;
    }

    /* DataTable Refinements (Desktop) */
    #tableDataAlatAngkutan {
        border-collapse: separate !important;
        border-spacing: 0 !important;
        width: 100% !important;
    }
    #tableDataAlatAngkutan thead th {
        background: #1e293b !important;
        color: #f8fafc !important;
        font-weight: 600 !important;
        font-size: 12px !important;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 12px 14px !important;
        border: none !important;
    }
    #tableDataAlatAngkutan thead th:first-child {
        border-top-left-radius: 8px;
    }
    #tableDataAlatAngkutan thead th:last-child {
        border-top-right-radius: 8px;
    }
    #tableDataAlatAngkutan tbody td {
        padding: 12px 14px !important;
        vertical-align: middle !important;
        border-bottom: 1px solid #f1f5f9 !important;
        font-size: 12px !important;
        color: #334155;
    }
    #tableDataAlatAngkutan tbody tr:hover td {
        background-color: #f8fafc !important;
    }
    .badge-danger {
        background: #fee2e2 !important;
        color: #dc2626 !important;
        font-weight: 700 !important;
        padding: 4px 9px !important;
        border-radius: 20px !important;
        border: 1px solid #fca5a5 !important;
        font-size: 11px !important;
        display: inline-block;
    }
    .badge-warning {
        background: #fef3c7 !important;
        color: #b45309 !important;
        font-weight: 700 !important;
        padding: 4px 9px !important;
        border-radius: 20px !important;
        border: 1px solid #fde68a !important;
        font-size: 11px !important;
        display: inline-block;
    }
    .btn.green-jungle.btn-circle {
        background: linear-gradient(135deg, #25D366, #128C7E) !important;
        border: none !important;
        color: #ffffff !important;
        width: 32px;
        height: 32px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50% !important;
        box-shadow: 0 2px 6px rgba(37, 211, 102, 0.4);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .btn.green-jungle.btn-circle:hover {
        transform: scale(1.12);
        box-shadow: 0 4px 12px rgba(37, 211, 102, 0.6);
        color: #ffffff !important;
    }

    /* Chart Containers */
    .chart-container-wrap {
        position: relative;
        height: 290px;
        width: 100%;
    }
    .chart-legend-table {
        width: 100%;
        margin-top: 15px;
        font-size: 12px;
    }
    .chart-legend-table td {
        padding: 6px 4px;
        border-bottom: 1px dashed #f1f5f9;
    }
    .chart-dot {
        display: inline-block;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        margin-right: 6px;
    }

    /* ===================================================
       MOBILE OPTIMIZATIONS (Lebar Layar <= 767px)
       =================================================== */
    @media (max-width: 767px) {
        /* Hero Banner Mobile */
        .kib-hero-banner {
            padding: 18px 16px;
            border-radius: 12px;
        }
        .kib-hero-text {
            padding-right: 0;
            min-width: 100%;
        }
        .kib-hero-title {
            font-size: 16px;
            line-height: 1.35;
        }
        .kib-hero-subtitle {
            font-size: 12px;
            line-height: 1.45;
        }
        .kib-hero-stat-wrap {
            width: 100%;
            margin-top: 14px;
        }
        .kib-hero-stat-card {
            text-align: left;
            width: 100%;
            min-width: unset;
            padding: 14px 16px;
        }
        .kib-hero-stat-value {
            font-size: 19px;
        }

        /* 5 KIB Cards Mobile (2 Kolom Compact & Touch-Friendly) */
        .kib-card-col {
            width: 50% !important;
            float: left;
            padding-left: 6px !important;
            padding-right: 6px !important;
            margin-bottom: 12px !important;
        }
        .kib-card-col:last-child {
            width: 100% !important;
        }
        .kib-card {
            padding: 14px 12px;
            min-height: 135px;
            border-radius: 12px;
        }
        .kib-card-title {
            font-size: 11px;
            margin-bottom: 2px;
        }
        .kib-card-desc {
            display: none;
        }
        .kib-card-value {
            font-size: 14px;
            font-weight: 800;
        }
        .kib-card-badge {
            font-size: 9px;
            padding: 2px 7px;
        }
        .kib-card-pct {
            font-size: 9px;
            padding: 1px 6px;
        }
        .kib-card-footer {
            margin-top: 8px;
            padding-top: 6px;
            font-size: 10px;
        }
        .kib-card-bg-icon {
            font-size: 48px;
            right: -6px;
            bottom: -8px;
        }

        /* Charts Mobile */
        .chart-container-wrap {
            height: 240px;
        }
        .kib-box-header {
            padding: 14px 16px;
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }
        .kib-box-body {
            padding: 16px;
        }
        .chart-legend-table {
            font-size: 11px;
        }

        /* Tampilkan Mobile Feed STNK, Sembunyikan Tabel Desktop */
        #desktopStnkWrapper {
            display: none !important;
        }
        #mobileStnkWrapper {
            display: block !important;
        }
    }

    /* Default (Desktop & Tablet >= 768px) */
    @media (min-width: 768px) {
        #desktopStnkWrapper {
            display: block !important;
        }
        #mobileStnkWrapper {
            display: none !important;
        }
    }

    /* ===================================================
       STNK MOBILE CARD FEED STYLES (NO TABLE)
       =================================================== */
    .mobile-stnk-filter-panel {
        background: #f8fafc;
        border-radius: 12px;
        padding: 14px;
        margin-bottom: 16px;
        border: 1px solid #e2e8f0;
    }
    .mobile-search-box {
        position: relative;
        margin-bottom: 12px;
    }
    .mobile-search-box i.search-icon {
        position: absolute;
        left: 12px;
        top: 11px;
        color: #94a3b8;
        font-size: 14px;
    }
    .mobile-search-input {
        width: 100%;
        padding: 9px 34px 9px 36px !important;
        border-radius: 10px !important;
        border: 1px solid #cbd5e1 !important;
        font-size: 13px !important;
        background: #ffffff !important;
        box-shadow: none !important;
        height: auto !important;
        color: #1e293b;
    }
    .mobile-search-input:focus {
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15) !important;
    }
    .mobile-clear-btn {
        position: absolute;
        right: 8px;
        top: 6px;
        background: none;
        border: none;
        font-size: 16px;
        color: #94a3b8;
        cursor: pointer;
        display: none;
        padding: 3px 6px;
    }
    .mobile-filter-pills {
        display: flex;
        gap: 6px;
        overflow-x: auto;
        padding-bottom: 2px;
        -webkit-overflow-scrolling: touch;
    }
    .mobile-filter-pill {
        flex: 0 0 auto;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #475569;
        cursor: pointer;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .mobile-filter-pill.active {
        background: #1e293b;
        color: #ffffff;
        border-color: #1e293b;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.2);
    }
    .mobile-filter-pill.pill-danger.active {
        background: #dc2626;
        border-color: #dc2626;
        color: #ffffff;
    }
    .mobile-filter-pill.pill-warning.active {
        background: #d97706;
        border-color: #d97706;
        color: #ffffff;
    }
    .mobile-meta-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 10px;
        padding-top: 8px;
        border-top: 1px dashed #e2e8f0;
        font-size: 11px;
        color: #64748b;
    }

    /* Mobile Vehicle Card */
    .mobile-v-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px;
        margin-bottom: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        position: relative;
        transition: transform 0.15s ease, border-color 0.15s ease;
    }
    .mobile-v-card:active {
        transform: scale(0.99);
        border-color: #94a3b8;
    }
    .mobile-v-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-bottom: 10px;
        border-bottom: 1px solid #f1f5f9;
        gap: 10px;
    }
    .mobile-v-nopol-wrap {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .mobile-v-nopol {
        background: #0f172a;
        color: #38bdf8;
        font-weight: 700;
        font-family: monospace;
        font-size: 13px;
        padding: 3px 8px;
        border-radius: 6px;
        letter-spacing: 0.5px;
    }
    .mobile-v-merk {
        font-size: 11px;
        color: #64748b;
        font-weight: 600;
    }
    .mobile-v-wa-btn {
        background: linear-gradient(135deg, #25D366, #128C7E) !important;
        color: #ffffff !important;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        text-decoration: none !important;
        box-shadow: 0 2px 6px rgba(37, 211, 102, 0.35);
        white-space: nowrap;
    }
    .mobile-v-wa-btn:hover, .mobile-v-wa-btn:active {
        color: #ffffff !important;
        opacity: 0.92;
    }
    .mobile-v-body {
        padding-top: 10px;
    }
    .mobile-v-name {
        font-size: 14px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 4px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .mobile-v-driver {
        font-size: 12px;
        color: #475569;
        background: #f8fafc;
        padding: 6px 10px;
        border-radius: 8px;
        border: 1px solid #f1f5f9;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .mobile-v-dates-grid {
        display: flex;
        gap: 8px;
    }
    .mobile-v-date-item {
        flex: 1;
        background: #f8fafc;
        border-radius: 8px;
        padding: 8px 10px;
        border: 1px solid #f1f5f9;
    }
    .mobile-v-date-lbl {
        display: block;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        color: #64748b;
        margin-bottom: 3px;
        letter-spacing: 0.3px;
    }
    .mobile-v-date-val {
        font-size: 11px;
        font-weight: 600;
        color: #1e293b;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 4px;
    }

    /* Loading Spinner & Status Notices */
    .mobile-loading-spinner {
        text-align: center;
        padding: 16px;
        color: #2563eb;
        font-size: 13px;
        font-weight: 600;
        display: none;
    }
    .mobile-end-badge {
        text-align: center;
        padding: 14px;
        font-size: 12px;
        color: #64748b;
        background: #f8fafc;
        border-radius: 10px;
        border: 1px dashed #cbd5e1;
        margin-top: 10px;
        display: none;
    }
    .mobile-empty-state {
        text-align: center;
        padding: 30px 16px;
        color: #94a3b8;
        display: none;
    }
    .mobile-empty-state i {
        font-size: 36px;
        margin-bottom: 10px;
        color: #cbd5e1;
    }
    .mobile-btn-load-more {
        width: 100%;
        padding: 10px;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 700;
        color: #2563eb;
        margin-top: 10px;
        display: none;
        cursor: pointer;
        text-align: center;
        transition: background 0.2s ease;
    }
    .mobile-btn-load-more:active {
        background: #f1f5f9;
    }
</style>

<div class="kib-dashboard">

    <!-- WELCOME HERO BANNER (Presisi sejajar dengan Grid & Page Title) -->
    <div class="row" style="margin-bottom: 20px;">
        <div class="col-xs-12">
            <div class="kib-hero-banner">
                <div class="kib-hero-content">
                    <div class="kib-hero-text">
                        <span class="kib-hero-pill">
                            <i class="fa fa-shield"></i> SISTEM MANAJEMEN ASET BMD
                        </span>
                        <h2 class="kib-hero-title">Rekapitulasi Inventaris KIB & Monitoring STNK</h2>
                        <p class="kib-hero-subtitle">
                            Pemantauan terpusat nilai inventaris barang daerah (KIB A s/d E) dan monitoring kepatuhan masa berlaku pajak serta STNK kendaraan operasional.
                        </p>
                    </div>
                    <div class="kib-hero-stat-wrap">
                        <div class="kib-hero-stat-card">
                            <div class="kib-hero-stat-label">Total Nilai Aset (KIB A - E)</div>
                            <div class="kib-hero-stat-value">Rp <?= rp($val_total) ?></div>
                            <div class="kib-hero-stat-meta">
                                <i class="fa fa-calendar-check-o text-info"></i> <?= date('d M Y') ?> &bull; Semua Kategori
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 5 KIB STAT CARDS (Responsive Grid: 5 Kolom Desktop / 2 Kolom Mobile) -->
    <div class="row" style="margin-bottom: 10px;">
        <!-- KIB A -->
        <div class="kib-card-col">
            <a href="<?php echo site_url('dataTanah') ?>" class="kib-card kib-card-a" title="Klik untuk membuka data KIB A">
                <i class="fa fa-globe kib-card-bg-icon"></i>
                <div>
                    <div class="kib-card-header">
                        <span class="kib-card-badge">KIB A</span>
                        <span class="kib-card-pct"><?= $pct_a ?>%</span>
                    </div>
                    <div class="kib-card-title">Tanah</div>
                    <div class="kib-card-desc">Persil, alas hak & bidang tanah</div>
                    <div class="kib-card-value">Rp <?= rp($val_a) ?></div>
                </div>
                <div class="kib-card-footer">
                    <span>Lihat Detail Data</span>
                    <i class="fa fa-arrow-right"></i>
                </div>
            </a>
        </div>

        <!-- KIB B -->
        <div class="kib-card-col">
            <a href="<?php echo site_url('dataAlatAngkutan') ?>" class="kib-card kib-card-b" title="Klik untuk membuka data KIB B">
                <i class="fa fa-cogs kib-card-bg-icon"></i>
                <div>
                    <div class="kib-card-header">
                        <span class="kib-card-badge">KIB B</span>
                        <span class="kib-card-pct"><?= $pct_b ?>%</span>
                    </div>
                    <div class="kib-card-title">Peralatan & Mesin</div>
                    <div class="kib-card-desc">Kendaraan, alat kantor & mesin</div>
                    <div class="kib-card-value">Rp <?= rp($val_b) ?></div>
                </div>
                <div class="kib-card-footer">
                    <span>Lihat Detail Data</span>
                    <i class="fa fa-arrow-right"></i>
                </div>
            </a>
        </div>

        <!-- KIB C -->
        <div class="kib-card-col">
            <a href="<?php echo site_url('dataBangunanGedung') ?>" class="kib-card kib-card-c" title="Klik untuk membuka data KIB C">
                <i class="fa fa-building kib-card-bg-icon"></i>
                <div>
                    <div class="kib-card-header">
                        <span class="kib-card-badge">KIB C</span>
                        <span class="kib-card-pct"><?= $pct_c ?>%</span>
                    </div>
                    <div class="kib-card-title">Gedung & Bangunan</div>
                    <div class="kib-card-desc">Kantor, rumah dinas & fisik</div>
                    <div class="kib-card-value">Rp <?= rp($val_c) ?></div>
                </div>
                <div class="kib-card-footer">
                    <span>Lihat Detail Data</span>
                    <i class="fa fa-arrow-right"></i>
                </div>
            </a>
        </div>

        <!-- KIB D -->
        <div class="kib-card-col">
            <a href="<?php echo site_url('dataJalan') ?>" class="kib-card kib-card-d" title="Klik untuk membuka data KIB D">
                <i class="fa fa-road kib-card-bg-icon"></i>
                <div>
                    <div class="kib-card-header">
                        <span class="kib-card-badge">KIB D</span>
                        <span class="kib-card-pct"><?= $pct_d ?>%</span>
                    </div>
                    <div class="kib-card-title">Jalan & Jaringan</div>
                    <div class="kib-card-desc">Jalan, jembatan, irigasi & air</div>
                    <div class="kib-card-value">Rp <?= rp($val_d) ?></div>
                </div>
                <div class="kib-card-footer">
                    <span>Lihat Detail Data</span>
                    <i class="fa fa-arrow-right"></i>
                </div>
            </a>
        </div>

        <!-- KIB E -->
        <div class="kib-card-col">
            <a href="<?php echo site_url('laporanKib') ?>" class="kib-card kib-card-e" title="Klik untuk membuka data KIB E">
                <i class="fa fa-cubes kib-card-bg-icon"></i>
                <div>
                    <div class="kib-card-header">
                        <span class="kib-card-badge">KIB E</span>
                        <span class="kib-card-pct"><?= $pct_e ?>%</span>
                    </div>
                    <div class="kib-card-title">Aset Tetap Lainnya</div>
                    <div class="kib-card-desc">Buku, seni, flora & fauna</div>
                    <div class="kib-card-value">Rp <?= rp($val_e) ?></div>
                </div>
                <div class="kib-card-footer">
                    <span>Lihat Detail Data</span>
                    <i class="fa fa-arrow-right"></i>
                </div>
            </a>
        </div>
    </div>

    <!-- CHARTS SECTION -->
    <div class="row">
        <!-- DONUT CHART: DISTRIBUSI PERSENTASE -->
        <div class="col-lg-6 col-md-6 col-xs-12">
            <div class="kib-box">
                <div class="kib-box-header">
                    <div class="kib-box-title">
                        <div class="kib-box-icon icon-purple">
                            <i class="fa fa-pie-chart"></i>
                        </div>
                        <div>
                            <h3>Distribusi Proporsi Nilai Aset</h3>
                            <p>Komposisi persentase nilai aset daerah berdasarkan klasifikasi KIB</p>
                        </div>
                    </div>
                </div>
                <div class="kib-box-body">
                    <div class="chart-container-wrap">
                        <canvas id="chartKibDoughnut"></canvas>
                    </div>
                    <table class="chart-legend-table">
                        <tbody>
                            <tr>
                                <td><span class="chart-dot" style="background:#10b981;"></span><strong>KIB A: Tanah</strong></td>
                                <td class="text-right">Rp <?= rp($val_a) ?></td>
                                <td class="text-right" style="width: 50px;"><strong><?= $pct_a ?>%</strong></td>
                            </tr>
                            <tr>
                                <td><span class="chart-dot" style="background:#3b82f6;"></span><strong>KIB B: Peralatan & Mesin</strong></td>
                                <td class="text-right">Rp <?= rp($val_b) ?></td>
                                <td class="text-right"><strong><?= $pct_b ?>%</strong></td>
                            </tr>
                            <tr>
                                <td><span class="chart-dot" style="background:#8b5cf6;"></span><strong>KIB C: Gedung & Bangunan</strong></td>
                                <td class="text-right">Rp <?= rp($val_c) ?></td>
                                <td class="text-right"><strong><?= $pct_c ?>%</strong></td>
                            </tr>
                            <tr>
                                <td><span class="chart-dot" style="background:#f59e0b;"></span><strong>KIB D: Jalan, Irigasi & Jaringan</strong></td>
                                <td class="text-right">Rp <?= rp($val_d) ?></td>
                                <td class="text-right"><strong><?= $pct_d ?>%</strong></td>
                            </tr>
                            <tr>
                                <td><span class="chart-dot" style="background:#ec4899;"></span><strong>KIB E: Aset Tetap Lainnya</strong></td>
                                <td class="text-right">Rp <?= rp($val_e) ?></td>
                                <td class="text-right"><strong><?= $pct_e ?>%</strong></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- BAR CHART: PERBANDINGAN NILAI -->
        <div class="col-lg-6 col-md-6 col-xs-12">
            <div class="kib-box">
                <div class="kib-box-header">
                    <div class="kib-box-title">
                        <div class="kib-box-icon icon-blue">
                            <i class="fa fa-bar-chart"></i>
                        </div>
                        <div>
                            <h3>Perbandingan Nilai Aset Antar KIB</h3>
                            <p>Komparasi nominal akumulasi nilai aset daerah per kategori</p>
                        </div>
                    </div>
                </div>
                <div class="kib-box-body">
                    <div class="chart-container-wrap" style="height: 380px;">
                        <canvas id="chartKibBar"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SECTION: MONITORING STNK KENDARAAN (ADAPTIVE DESKTOP & MOBILE) -->
    <div class="row">
        <div class="col-lg-12 col-md-12 col-xs-12">
            <div class="kib-box">
                <div class="kib-box-header">
                    <div class="kib-box-title">
                        <div class="kib-box-icon icon-amber">
                            <i class="fa fa-car"></i>
                        </div>
                        <div>
                            <h3>Monitoring Masa Berlaku STNK Kendaraan Dinas</h3>
                            <p>Daftar peringatan perpanjangan STNK tahunan dan lima tahunan kendaraan operasional</p>
                        </div>
                    </div>
                    <div class="kib-legend-wrap hidden-xs">
                        <span class="kib-legend-pill pill-danger">
                            <i class="fa fa-exclamation-triangle"></i> Lewat Jatuh Tempo
                        </span>
                        <span class="kib-legend-pill pill-warning">
                            <i class="fa fa-clock-o"></i> Mendekati Jatuh Tempo
                        </span>
                    </div>
                </div>
                <div class="kib-box-body">

                    <!-- ==========================================
                         TAMPILAN 1: DESKTOP TABEL (hidden-xs)
                         ========================================== -->
                    <div id="desktopStnkWrapper" class="table-responsive">
                        <table class="table display nowrap" id="tableDataAlatAngkutan" style="width:100%">
                            <thead>
                                <tr role="row">
                                    <th>Kendaraan</th>
                                    <th>Merk</th>
                                    <th>Tipe</th>
                                    <th>Nopol</th>
                                    <th>Penanggung Jawab</th>
                                    <th>STNK Tahunan</th>
                                    <th>STNK 5 Tahunan</th>
                                    <th>Aksi WA</th> 
                                </tr>
                            </thead>
                            <tbody> </tbody>
                        </table>
                    </div>

                    <!-- ==========================================
                         TAMPILAN 2: MOBILE CARD FEED (visible-xs)
                         TANPA TABEL, TAMPIL 20 DATA + SCROLL KE BAWAH + FILTER
                         ========================================== -->
                    <div id="mobileStnkWrapper">
                        <!-- Panel Filter & Pencarian Mobile -->
                        <div class="mobile-stnk-filter-panel">
                            <!-- Input Pencarian -->
                            <div class="mobile-search-box">
                                <i class="fa fa-search search-icon"></i>
                                <input type="text" id="mobileSearchInput" class="form-control mobile-search-input" placeholder="Cari nopol, kendaraan, pegawai...">
                                <button type="button" id="mobileSearchClear" class="mobile-clear-btn" title="Hapus pencarian">&times;</button>
                            </div>

                            <!-- Tombol Filter Status -->
                            <div class="mobile-filter-pills">
                                <button type="button" class="mobile-filter-pill active" data-status="">
                                    <i class="fa fa-list"></i> Semua
                                </button>
                                <button type="button" class="mobile-filter-pill pill-danger" data-status="danger">
                                    <i class="fa fa-exclamation-triangle text-danger"></i> Lewat Tempo
                                </button>
                                <button type="button" class="mobile-filter-pill pill-warning" data-status="warning">
                                    <i class="fa fa-clock-o text-warning"></i> Mendekati
                                </button>
                            </div>

                            <!-- Meta Counter -->
                            <div class="mobile-meta-bar">
                                <span>Menampilkan <strong id="mobileLoadedCount">0</strong> dari <strong id="mobileTotalCount">0</strong> kendaraan</span>
                                <span><i class="fa fa-refresh"></i> Scroll untuk muat lagi</span>
                            </div>
                        </div>

                        <!-- Daftar Kartu Kendaraan Mobile -->
                        <div id="mobileVehicleList"></div>

                        <!-- Indikator Loading Saat Scroll -->
                        <div id="mobileSpinner" class="mobile-loading-spinner">
                            <i class="fa fa-circle-o-notch fa-spin"></i> Memuat 20 data berikutnya...
                        </div>

                        <!-- Tombol Manual Load More -->
                        <button type="button" id="btnManualLoadMore" class="mobile-btn-load-more">
                            <i class="fa fa-chevron-down"></i> Muat 20 Kendaraan Lagi
                        </button>

                        <!-- Pesan Akhir Data -->
                        <div id="mobileEndNotice" class="mobile-end-badge">
                            <i class="fa fa-check-circle text-success"></i> Seluruh data telah ditampilkan (<span id="mobileEndTotal">0</span> kendaraan)
                        </div>

                        <!-- Pesan Jika Tidak Ditemukan -->
                        <div id="mobileEmptyState" class="mobile-empty-state">
                            <i class="fa fa-search"></i>
                            <p>Tidak ada kendaraan yang sesuai dengan kriteria pencarian atau filter.</p>
                        </div>

                        <!-- Trigger Sentinel untuk Scroll -->
                        <div id="mobileScrollSentinel" style="height: 10px;"></div>
                    </div>

                </div>
            </div>
        </div>
    </div>

</div>

<!-- DataTables Responsive Script -->
<script src="https://cdn.datatables.net/responsive/2.2.7/js/dataTables.responsive.min.js"></script>

<script type="text/javascript">
    $(document).ready(function() {
        var csrfName = '<?= $this->security->get_csrf_token_name() ?>';
        var csrfHash = '<?= $this->security->get_csrf_hash() ?>';

        // ========================================================
        // 1. Inisialisasi DataTable HANYA untuk Layar Desktop (> 767px)
        // ========================================================
        var desktopTableInitialized = false;
        function initDesktopTable() {
            if (desktopTableInitialized || $(window).width() <= 767) return;
            desktopTableInitialized = true;

            var datatableAjax = new Datatable();
            datatableAjax.setDefaultParam(csrfName, csrfHash);
            datatableAjax.init({
                src: $("#tableDataAlatAngkutan"),
                dataTable: {
                    "ajax": {
                        "url": "<?php echo site_url('dashboard/getDatatablePerpanjanganStnk/') ?>"
                    },
                    "order": [
                        [1, "asc"]
                    ],
                    "columnDefs": [
                        {
                            targets: [3, 5, 6, 7],
                            className: 'dt-body-center',
                            orderable: true
                        },
                        {
                            targets: [4],
                            className: 'dt-body-left',
                            orderable: true
                        },
                        {
                            targets: [0],
                            orderable: false
                        },
                        { responsivePriority: 0, targets: 0 },
                        { responsivePriority: 1, targets: 4 },
                        { responsivePriority: 5, targets: -2 }
                    ],
                }
            });
        }
        initDesktopTable();

        // ========================================================
        // 2. Inisialisasi Grafik Chart.js
        // ========================================================
        var ctxDoughnut = document.getElementById('chartKibDoughnut');
        if (ctxDoughnut) {
            new Chart(ctxDoughnut.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: [
                        'KIB A (Tanah)',
                        'KIB B (Peralatan & Mesin)',
                        'KIB C (Gedung & Bangunan)',
                        'KIB D (Jalan & Jaringan)',
                        'KIB E (Aset Tetap Lainnya)'
                    ],
                    datasets: [{
                        data: [<?= $val_a ?>, <?= $val_b ?>, <?= $val_c ?>, <?= $val_d ?>, <?= $val_e ?>],
                        backgroundColor: [
                            '#10b981',
                            '#3b82f6',
                            '#8b5cf6',
                            '#f59e0b',
                            '#ec4899'
                        ],
                        borderColor: '#ffffff',
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutoutPercentage: 70,
                    legend: {
                        display: false
                    },
                    tooltips: {
                        callbacks: {
                            label: function(tooltipItem, data) {
                                var dataset = data.datasets[tooltipItem.datasetIndex];
                                var total = dataset.data.reduce(function(a, b) { return a + b; }, 0);
                                var value = dataset.data[tooltipItem.index];
                                var pct = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                return data.labels[tooltipItem.index] + ': Rp ' + Number(value).toLocaleString('id-ID') + ' (' + pct + '%)';
                            }
                        }
                    }
                }
            });
        }

        var ctxBar = document.getElementById('chartKibBar');
        if (ctxBar) {
            new Chart(ctxBar.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: ['KIB A', 'KIB B', 'KIB C', 'KIB D', 'KIB E'],
                    datasets: [{
                        label: 'Total Nilai (Rp)',
                        data: [<?= $val_a ?>, <?= $val_b ?>, <?= $val_c ?>, <?= $val_d ?>, <?= $val_e ?>],
                        backgroundColor: [
                            'rgba(16, 185, 129, 0.85)',
                            'rgba(59, 130, 246, 0.85)',
                            'rgba(139, 92, 246, 0.85)',
                            'rgba(245, 158, 11, 0.85)',
                            'rgba(236, 72, 153, 0.85)'
                        ],
                        borderColor: [
                            '#10b981',
                            '#3b82f6',
                            '#8b5cf6',
                            '#f59e0b',
                            '#ec4899'
                        ],
                        borderWidth: 1.5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    legend: {
                        display: false
                    },
                    scales: {
                        yAxes: [{
                            ticks: {
                                beginAtZero: true,
                                callback: function(value) {
                                    if (value >= 1e12) {
                                        return 'Rp ' + (value / 1e12).toFixed(1) + ' T';
                                    } else if (value >= 1e9) {
                                        return 'Rp ' + (value / 1e9).toFixed(1) + ' M';
                                    } else if (value >= 1e6) {
                                        return 'Rp ' + (value / 1e6).toFixed(1) + ' Jt';
                                    }
                                    return 'Rp ' + Number(value).toLocaleString('id-ID');
                                }
                            },
                            gridLines: {
                                color: 'rgba(226, 232, 240, 0.7)',
                                zeroLineColor: 'rgba(203, 213, 225, 0.9)'
                            }
                        }],
                        xAxes: [{
                            gridLines: {
                                display: false
                            }
                        }]
                    },
                    tooltips: {
                        callbacks: {
                            label: function(tooltipItem, data) {
                                return 'Total Nilai: Rp ' + Number(tooltipItem.yLabel).toLocaleString('id-ID');
                            }
                        }
                    }
                }
            });
        }

        // ========================================================
        // 3. Mobile Feed STNK: Infinite Scroll & Filter (20 per page)
        // ========================================================
        var mobileStart = 0;
        var mobileLength = 20;
        var mobileLoading = false;
        var mobileHasMore = true;
        var mobileTotal = 0;
        var mobileSearchTimer = null;
        var currentStatusFilter = '';
        var currentSearchQuery = '';

        function loadMobileStnkData(reset) {
            if (reset) {
                mobileStart = 0;
                mobileHasMore = true;
                $('#mobileVehicleList').empty();
                $('#mobileEndNotice').hide();
                $('#mobileEmptyState').hide();
                $('#btnManualLoadMore').hide();
            }

            if (mobileLoading || !mobileHasMore) return;

            mobileLoading = true;
            $('#mobileSpinner').show();
            $('#btnManualLoadMore').hide();

            var postData = {
                start: mobileStart,
                length: mobileLength,
                fsearch: currentSearchQuery,
                fstatus: currentStatusFilter
            };
            postData[csrfName] = csrfHash;

            $.ajax({
                url: "<?php echo site_url('dashboard/getDatatablePerpanjanganStnk/') ?>",
                type: "POST",
                dataType: "json",
                data: postData,
                success: function(res) {
                    mobileLoading = false;
                    $('#mobileSpinner').hide();

                    var rows = res.data || [];
                    mobileTotal = res.recordsFiltered !== undefined ? res.recordsFiltered : (res.recordsTotal || 0);

                    $('#mobileTotalCount').text(mobileTotal);

                    if (rows.length === 0) {
                        mobileHasMore = false;
                        if (mobileStart === 0) {
                            $('#mobileEmptyState').show();
                        } else {
                            $('#mobileEndNotice').show();
                            $('#mobileEndTotal').text($('#mobileVehicleList .mobile-v-card').length);
                        }
                        $('#mobileLoadedCount').text($('#mobileVehicleList .mobile-v-card').length);
                        return;
                    }

                    var html = '';
                    for (var i = 0; i < rows.length; i++) {
                        var item = rows[i];
                        var waUrl = '';
                        if (item[7]) {
                            var match = item[7].match(/href="([^"]+)"/);
                            if (match && match[1]) {
                                waUrl = match[1];
                            }
                        }

                        var waBtn = waUrl ? 
                            '<a href="' + waUrl + '" target="_blank" class="mobile-v-wa-btn"><i class="fa fa-whatsapp"></i> Ingatkan WA</a>' :
                            '<span class="text-muted" style="font-size:11px;"><i class="fa fa-phone"></i> -</span>';

                        html += '<div class="mobile-v-card">' +
                            '<div class="mobile-v-header">' +
                                '<div class="mobile-v-nopol-wrap">' +
                                    '<span class="mobile-v-nopol">' + (item[3] || '-') + '</span>' +
                                    '<span class="mobile-v-merk">' + (item[1] || '') + ' ' + (item[2] || '') + '</span>' +
                                '</div>' +
                                '<div class="mobile-v-action">' + waBtn + '</div>' +
                            '</div>' +
                            '<div class="mobile-v-body">' +
                                '<div class="mobile-v-name"><i class="fa fa-car text-primary"></i> <strong>' + (item[0] || '-') + '</strong></div>' +
                                '<div class="mobile-v-driver"><i class="fa fa-user-circle text-muted"></i> PJ: <span>' + (item[4] || 'Tidak ada') + '</span></div>' +
                                '<div class="mobile-v-dates-grid">' +
                                    '<div class="mobile-v-date-item">' +
                                        '<span class="mobile-v-date-lbl">STNK Tahunan</span>' +
                                        '<div class="mobile-v-date-val">' + (item[5] || '-') + '</div>' +
                                    '</div>' +
                                    '<div class="mobile-v-date-item">' +
                                        '<span class="mobile-v-date-lbl">STNK 5 Tahunan</span>' +
                                        '<div class="mobile-v-date-val">' + (item[6] || '-') + '</div>' +
                                    '</div>' +
                                '</div>' +
                            '</div>' +
                        '</div>';
                    }

                    $('#mobileVehicleList').append(html);
                    mobileStart += rows.length;

                    var currentCount = $('#mobileVehicleList .mobile-v-card').length;
                    $('#mobileLoadedCount').text(currentCount);

                    if (currentCount >= mobileTotal || rows.length < mobileLength) {
                        mobileHasMore = false;
                        $('#mobileEndNotice').show();
                        $('#mobileEndTotal').text(currentCount);
                        $('#btnManualLoadMore').hide();
                    } else {
                        $('#btnManualLoadMore').show();
                    }
                },
                error: function() {
                    mobileLoading = false;
                    mobileHasMore = false;
                    $('#mobileSpinner').hide();
                    $('#btnManualLoadMore').show().html('<i class="fa fa-refresh"></i> Gagal memuat. Ketuk untuk coba lagi.');
                }
            });
        }

        // Inisialisasi awal feed mobile HANYA jika di layar mobile (<= 767px)
        var mobileFeedInitialized = false;
        function initMobileFeed() {
            if (mobileFeedInitialized || $(window).width() > 767) return;
            mobileFeedInitialized = true;
            loadMobileStnkData(true);
        }
        initMobileFeed();

        // Saat ukuran layar berubah antara desktop & mobile, inisialisasi sekali saja
        $(window).on('resize', function() {
            if ($(window).width() <= 767) {
                initMobileFeed();
            } else {
                initDesktopTable();
            }
        });

        // Infinite Scroll Handler (Hanya saat scroll, tidak pada resize address bar HP)
        var scrollThrottle = null;
        $(window).on('scroll', function() {
            if ($(window).width() > 767) return;
            if (!mobileHasMore || mobileLoading) return;

            if (scrollThrottle) return;
            scrollThrottle = setTimeout(function() {
                scrollThrottle = null;
                if (!mobileHasMore || mobileLoading) return;

                var scrollTop = $(window).scrollTop();
                if (scrollTop < 100) return;

                var sentinel = document.getElementById('mobileScrollSentinel');
                if (sentinel) {
                    var rect = sentinel.getBoundingClientRect();
                    if (rect.top <= window.innerHeight + 200) {
                        loadMobileStnkData(false);
                    }
                }
            }, 200);
        });

        // Trigger Tombol Manual Load More (termasuk retry jika sempat gagal)
        $('#btnManualLoadMore').on('click', function() {
            mobileHasMore = true;
            $(this).html('<i class="fa fa-chevron-down"></i> Muat 20 Kendaraan Lagi');
            loadMobileStnkData(false);
        });

        // Event Klik Filter Pills
        $('.mobile-filter-pill').on('click', function() {
            $('.mobile-filter-pill').removeClass('active');
            $(this).addClass('active');
            currentStatusFilter = $(this).data('status') || '';
            loadMobileStnkData(true);
        });

        // Event Input Pencarian (Debounce 350ms)
        $('#mobileSearchInput').on('input', function() {
            var val = $(this).val().trim();
            if (val.length > 0) {
                $('#mobileSearchClear').show();
            } else {
                $('#mobileSearchClear').hide();
            }

            clearTimeout(mobileSearchTimer);
            mobileSearchTimer = setTimeout(function() {
                currentSearchQuery = val;
                loadMobileStnkData(true);
            }, 350);
        });

        // Event Tombol Bersihkan Pencarian
        $('#mobileSearchClear').on('click', function() {
            $('#mobileSearchInput').val('');
            $(this).hide();
            currentSearchQuery = '';
            loadMobileStnkData(true);
        });
    });
</script>