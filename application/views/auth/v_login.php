<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <title>Login | E-BMD Setda Inventori</title>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0, user-scalable=no" />
    <link href="<?php echo base_url('assets/global/css/mobile-responsive-guard.css') ?>" rel="stylesheet" type="text/css" />
    <script src="<?php echo base_url('assets/global/scripts/mobile-viewport-guard.js') ?>" type="text/javascript"></script>
    <meta name="description" content="Sistem Informasi Manajemen Barang Milik Daerah - Setda Inventori" />
    <link rel="shortcut icon" href="<?php echo base_url('favicon.ico') ?>" />
    <link rel="manifest" href="<?php echo base_url('manifest.json') ?>" />
    <link rel="apple-touch-icon" href="<?php echo base_url('assets/pwa/icon-192.png') ?>" />
    <meta name="theme-color" content="#07162b" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

    <!-- Required Plugins CSS -->
    <link href="<?php echo base_url('assets/global/plugins/font-awesome/css/font-awesome.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url('assets/global/plugins/sweetalert2/sweetalert2.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url('assets/global/plugins/bootstrap-toastr/toastr.min.css') ?>" rel="stylesheet" type="text/css" />

    <style>
        :root {
            --navy-950: #061326;
            --navy-900: #0b1f3a;
            --navy-800: #102d54;
            --teal-700: #0f5c6e;
            --cyan-400: #38bdf8;
            --amber-400: #fbbf24;
            --amber-500: #f59e0b;
            --emerald-400: #34d399;
            --slate-50: #f8fafc;
            --slate-100: #f1f5f9;
            --slate-200: #e2e8f0;
            --slate-400: #94a3b8;
            --slate-500: #64748b;
            --slate-700: #334155;
            --slate-900: #0f172a;
            --danger: #ef4444;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            min-height: 100vh;
            background: var(--navy-950);
            color: var(--slate-900);
            display: flex;
            overflow-x: hidden;
        }

        .auth-shell {
            display: flex;
            width: 100%;
            min-height: 100vh;
        }

        /* ================= LEFT SHOWCASE PANEL ================= */
        .bmd-showcase {
            position: relative;
            flex: 1.15;
            background:
                radial-gradient(circle at 18% 20%, rgba(56, 189, 248, 0.20), transparent 45%),
                radial-gradient(circle at 82% 80%, rgba(245, 158, 11, 0.16), transparent 42%),
                linear-gradient(145deg, var(--navy-950) 0%, var(--navy-900) 48%, #0d3b52 100%);
            color: #ffffff;
            padding: 44px 52px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
        }

        /* Subtle blueprint grid */
        .bmd-showcase::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(148, 163, 184, 0.06) 1px, transparent 1px),
                linear-gradient(90deg, rgba(148, 163, 184, 0.06) 1px, transparent 1px);
            background-size: 42px 42px;
            mask-image: radial-gradient(circle at center, black 45%, transparent 90%);
            pointer-events: none;
        }

        .brand-bar {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .brand-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .brand-logo-wrap {
            background: rgba(255, 255, 255, 0.10);
            border: 1px solid rgba(255, 255, 255, 0.16);
            backdrop-filter: blur(10px);
            border-radius: 14px;
            padding: 8px 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .brand-logo-wrap img {
            height: 44px;
            width: auto;
            object-fit: contain;
            display: block;
        }

        .brand-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 14px;
            border-radius: 999px;
            background: rgba(56, 189, 248, 0.12);
            border: 1px solid rgba(56, 189, 248, 0.28);
            color: #bae6fd;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.3px;
        }

        .brand-pill .pulse-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--emerald-400);
            box-shadow: 0 0 0 0 rgba(52, 211, 153, 0.7);
            animation: pulseDot 2s infinite;
        }

        /* ================= ANIMATED BMD STAGE ================= */
        .bmd-stage {
            position: relative;
            z-index: 2;
            margin: 24px 0;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .bmd-scene {
            position: relative;
            width: 100%;
            max-width: 520px;
            height: 310px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .radar-ring {
            position: absolute;
            border-radius: 50%;
            border: 1px dashed rgba(148, 163, 184, 0.22);
            pointer-events: none;
        }
        .radar-ring.r1 {
            width: 220px;
            height: 220px;
            animation: spinSlow 28s linear infinite;
        }
        .radar-ring.r2 {
            width: 340px;
            height: 340px;
            border-color: rgba(56, 189, 248, 0.14);
            animation: spinReverse 42s linear infinite;
        }

        /* Center Isometric Hub */
        .bmd-hub {
            position: relative;
            width: 196px;
            height: 196px;
            border-radius: 28px;
            background: linear-gradient(155deg, rgba(255,255,255,0.14), rgba(255,255,255,0.04));
            border: 1px solid rgba(255, 255, 255, 0.22);
            backdrop-filter: blur(14px);
            box-shadow:
                0 24px 50px rgba(0, 0, 0, 0.35),
                inset 0 1px 0 rgba(255, 255, 255, 0.25);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            animation: floatHub 6s ease-in-out infinite;
        }

        /* Scanning laser beam across the BMD hub */
        .scan-beam {
            position: absolute;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, transparent, var(--cyan-400), #ffffff, var(--cyan-400), transparent);
            box-shadow: 0 0 16px 3px rgba(56, 189, 248, 0.65);
            animation: scanMove 3.4s ease-in-out infinite;
        }

        .hub-svg {
            width: 98px;
            height: 98px;
            filter: drop-shadow(0 8px 18px rgba(0, 0, 0, 0.35));
        }

        .hub-caption {
            margin-top: 10px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            color: #e0f2fe;
        }

        .hub-sub {
            font-size: 10px;
            color: #93c5fd;
            margin-top: 2px;
        }

        /* Floating BMD Asset Cards */
        .asset-card {
            position: absolute;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 14px;
            border-radius: 16px;
            background: rgba(15, 34, 62, 0.78);
            border: 1px solid rgba(255, 255, 255, 0.16);
            backdrop-filter: blur(12px);
            box-shadow: 0 14px 30px rgba(0, 0, 0, 0.28);
            min-width: 168px;
        }

        .asset-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            flex-shrink: 0;
        }

        .asset-icon.tanah { background: rgba(52, 211, 153, 0.18); color: var(--emerald-400); }
        .asset-icon.kendaraan { background: rgba(56, 189, 248, 0.18); color: var(--cyan-400); }
        .asset-icon.gedung { background: rgba(251, 191, 36, 0.18); color: var(--amber-400); }
        .asset-icon.inventaris { background: rgba(167, 139, 250, 0.20); color: #c4b5fd; }

        .asset-meta strong {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #ffffff;
        }

        .asset-meta span {
            display: block;
            font-size: 10.5px;
            color: #cbd5e1;
            margin-top: 1px;
        }

        .asset-card.c-top-left {
            top: 16px;
            left: 4px;
            animation: floatCardA 5.2s ease-in-out infinite;
        }

        .asset-card.c-top-right {
            top: 24px;
            right: 4px;
            animation: floatCardB 5.8s ease-in-out infinite;
        }

        .asset-card.c-bottom-left {
            bottom: 18px;
            left: 12px;
            animation: floatCardB 6.1s ease-in-out infinite;
        }

        .asset-card.c-bottom-right {
            bottom: 12px;
            right: 10px;
            animation: floatCardA 5.5s ease-in-out infinite;
        }

        /* Showcase Headline */
        .showcase-copy {
            position: relative;
            z-index: 2;
            max-width: 520px;
        }

        .showcase-copy h1 {
            font-size: 30px;
            font-weight: 800;
            line-height: 1.25;
            letter-spacing: -0.5px;
            color: #ffffff;
        }

        .showcase-copy h1 span {
            background: linear-gradient(90deg, #38bdf8, #fbbf24);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .showcase-copy p {
            margin-top: 10px;
            font-size: 14px;
            line-height: 1.65;
            color: #cbd5e1;
        }

        .kib-strip {
            margin-top: 20px;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .kib-tag {
            font-size: 11.5px;
            font-weight: 600;
            color: #e2e8f0;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.14);
            padding: 6px 12px;
            border-radius: 10px;
        }

        /* ================= RIGHT LOGIN PANEL ================= */
        .auth-panel {
            flex: 0.85;
            min-width: 440px;
            background: #f8fafc;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px 48px;
            position: relative;
        }

        .auth-card {
            width: 100%;
            max-width: 400px;
            background: #ffffff;
            border-radius: 24px;
            padding: 38px 34px 32px;
            box-shadow:
                0 20px 50px rgba(15, 23, 42, 0.08),
                0 1px 3px rgba(15, 23, 42, 0.04);
            border: 1px solid var(--slate-200);
            animation: cardEnter 0.6s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .card-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 11px;
            border-radius: 999px;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 11.5px;
            font-weight: 700;
            margin-bottom: 14px;
        }

        .auth-header h2 {
            font-size: 24px;
            font-weight: 800;
            color: var(--slate-900);
            letter-spacing: -0.4px;
        }

        .auth-header p {
            margin-top: 6px;
            font-size: 13.5px;
            color: var(--slate-500);
            line-height: 1.5;
        }

        .flash-message {
            margin-top: 16px;
            font-size: 13px;
            color: var(--danger);
        }

        .auth-form {
            margin-top: 24px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-label {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--slate-700);
            margin-bottom: 7px;
        }

        .input-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            color: var(--slate-400);
            font-size: 15px;
            pointer-events: none;
            transition: color 0.2s ease;
        }

        .form-control {
            width: 100%;
            height: 48px;
            padding: 0 44px 0 42px;
            border: 1.5px solid var(--slate-200);
            border-radius: 13px;
            background: var(--slate-50);
            font-family: inherit;
            font-size: 14px;
            color: var(--slate-900);
            outline: none;
            transition: all 0.2s ease;
        }

        .form-control::placeholder {
            color: var(--slate-400);
        }

        .form-control:focus {
            background: #ffffff;
            border-color: #0284c7;
            box-shadow: 0 0 0 4px rgba(2, 132, 199, 0.12);
        }

        .input-wrap:focus-within .input-icon {
            color: #0284c7;
        }

        .toggle-pass {
            position: absolute;
            right: 12px;
            background: transparent;
            border: none;
            color: var(--slate-400);
            width: 32px;
            height: 32px;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color 0.2s, background 0.2s;
        }

        .toggle-pass:hover {
            color: var(--slate-700);
            background: var(--slate-100);
        }

        .form-group.has-error .form-control {
            border-color: var(--danger);
            background: #fef2f2;
        }

        .help-block-error {
            display: block;
            margin-top: 6px;
            font-size: 12px;
            color: var(--danger);
            font-weight: 500;
        }

        .form-row-between {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 22px;
        }

        .remember-check {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            color: var(--slate-700);
            user-select: none;
        }

        .remember-check input {
            width: 17px;
            height: 17px;
            accent-color: #0b4f78;
            cursor: pointer;
        }

        .btn-submit {
            width: 100%;
            height: 50px;
            border: none;
            border-radius: 13px;
            background: linear-gradient(135deg, #0b2d52 0%, #0e5a7a 100%);
            color: #ffffff;
            font-family: inherit;
            font-size: 14.5px;
            font-weight: 700;
            letter-spacing: 0.3px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 10px 24px rgba(11, 45, 82, 0.28);
            transition: transform 0.18s ease, box-shadow 0.18s ease, filter 0.18s ease;
        }

        .btn-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 14px 28px rgba(11, 45, 82, 0.35);
            filter: brightness(1.06);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .btn-secondary-outline {
            height: 44px;
            padding: 0 18px;
            border-radius: 11px;
            border: 1.5px solid var(--slate-200);
            background: #ffffff;
            color: var(--slate-700);
            font-family: inherit;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
        }

        .forget-form,
        .register-form {
            display: none;
        }

        .create-account {
            margin-top: 20px;
            padding-top: 18px;
            border-top: 1px solid var(--slate-100);
            text-align: center;
            font-size: 13px;
            color: var(--slate-500);
        }

        .create-account a {
            color: #0284c7;
            font-weight: 700;
            text-decoration: none;
        }

        .auth-footer {
            margin-top: 24px;
            text-align: center;
            font-size: 12px;
            color: var(--slate-400);
        }

        /* ================= KEYFRAMES ================= */
        @keyframes floatHub {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        @keyframes floatCardA {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
        }
        @keyframes floatCardB {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(8px); }
        }
        @keyframes scanMove {
            0% { top: 8%; opacity: 0; }
            15% { opacity: 1; }
            85% { opacity: 1; }
            100% { top: 90%; opacity: 0; }
        }
        @keyframes spinSlow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        @keyframes spinReverse {
            from { transform: rotate(360deg); }
            to { transform: rotate(0deg); }
        }
        @keyframes pulseDot {
            0% { box-shadow: 0 0 0 0 rgba(52, 211, 153, 0.7); }
            70% { box-shadow: 0 0 0 8px rgba(52, 211, 153, 0); }
            100% { box-shadow: 0 0 0 0 rgba(52, 211, 153, 0); }
        }
        @keyframes cardEnter {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Responsive tablet fallback */
        @media (max-width: 992px) {
            .auth-shell {
                flex-direction: column;
            }
            .bmd-showcase {
                padding: 28px 24px;
            }
            .bmd-scene {
                height: 240px;
            }
            .asset-card {
                min-width: 140px;
                padding: 8px 10px;
            }
            .auth-panel {
                min-width: 100%;
                padding: 28px 20px 36px;
            }
        }
    </style>
</head>
<body>
    <div class="auth-shell">
        <!-- LEFT PANEL: BMD ANIMATED SHOWCASE -->
        <section class="bmd-showcase">
            <div class="brand-bar">
                <div class="brand-left">
                    <div class="brand-logo-wrap">
                        <img src="<?php echo base_url('assets/pages/img/logoqe.png') ?>" alt="Logo Setda Inventori" />
                    </div>
                </div>
                <div style="display:flex; align-items:center; gap:10px;">
                    <button type="button" data-pwa-install data-pwa-display="inline-flex" style="display:none; align-items:center; gap:7px; padding:7px 14px; border-radius:999px; background:rgba(251,191,36,0.18); border:1px solid rgba(251,191,36,0.45); color:#fde68a; font-family:inherit; font-size:12px; font-weight:700; cursor:pointer;">
                        <i class="fa fa-download"></i> Install App
                    </button>
                    <div class="brand-pill">
                        <span class="pulse-dot"></span>
                        E-BMD · Sistem Aktif
                    </div>
                </div>
            </div>

            <!-- Animated Barang Milik Daerah Scene -->
            <div class="bmd-stage" aria-hidden="true">
                <div class="bmd-scene">
                    <div class="radar-ring r1"></div>
                    <div class="radar-ring r2"></div>

                    <!-- Center Hub: Digital Asset Vault & Scanner -->
                    <div class="bmd-hub">
                        <div class="scan-beam"></div>
                        <svg class="hub-svg" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <!-- Isometric Building / Asset Tower -->
                            <path d="M60 14L102 36V84L60 106L18 84V36L60 14Z" fill="url(#bmdGrad1)" fill-opacity="0.22" stroke="#38BDF8" stroke-width="2"/>
                            <path d="M60 14L102 36L60 58L18 36L60 14Z" fill="url(#bmdGrad2)" fill-opacity="0.45"/>
                            <path d="M60 58V106" stroke="#38BDF8" stroke-width="2" stroke-dasharray="4 3"/>
                            <!-- Building silhouette inside -->
                            <rect x="44" y="42" width="32" height="38" rx="4" fill="#0F294A" stroke="#FBBF24" stroke-width="2"/>
                            <rect x="51" y="50" width="6" height="6" rx="1" fill="#38BDF8"/>
                            <rect x="63" y="50" width="6" height="6" rx="1" fill="#38BDF8"/>
                            <rect x="51" y="61" width="6" height="6" rx="1" fill="#FBBF24"/>
                            <rect x="63" y="61" width="6" height="6" rx="1" fill="#34D399"/>
                            <rect x="56" y="71" width="8" height="9" rx="1" fill="#38BDF8"/>
                            <!-- Verified shield badge -->
                            <circle cx="88" cy="34" r="12" fill="#10B981" stroke="#061326" stroke-width="2.5"/>
                            <path d="M83.5 34L86.7 37.2L93 30.8" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                            <defs>
                                <linearGradient id="bmdGrad1" x1="18" y1="14" x2="102" y2="106" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#38BDF8"/>
                                    <stop offset="1" stop-color="#0F5C6E"/>
                                </linearGradient>
                                <linearGradient id="bmdGrad2" x1="18" y1="14" x2="102" y2="58" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#FBBF24"/>
                                    <stop offset="1" stop-color="#38BDF8"/>
                                </linearGradient>
                            </defs>
                        </svg>
                        <div class="hub-caption">Aset Daerah</div>
                        <div class="hub-sub">Terdata &amp; Terverifikasi</div>
                    </div>

                    <!-- Floating KIB Cards -->
                    <div class="asset-card c-top-left">
                        <div class="asset-icon tanah"><i class="fa fa-map-o"></i></div>
                        <div class="asset-meta">
                            <strong>KIB A · Tanah</strong>
                            <span>Sertifikat &amp; Lokasi</span>
                        </div>
                    </div>

                    <div class="asset-card c-top-right">
                        <div class="asset-icon kendaraan"><i class="fa fa-car"></i></div>
                        <div class="asset-meta">
                            <strong>KIB B · Peralatan</strong>
                            <span>Kendaraan &amp; Mesin</span>
                        </div>
                    </div>

                    <div class="asset-card c-bottom-left">
                        <div class="asset-icon gedung"><i class="fa fa-building-o"></i></div>
                        <div class="asset-meta">
                            <strong>KIB C · Gedung</strong>
                            <span>Bangunan &amp; Kantor</span>
                        </div>
                    </div>

                    <div class="asset-card c-bottom-right">
                        <div class="asset-icon inventaris"><i class="fa fa-qrcode"></i></div>
                        <div class="asset-meta">
                            <strong>Audit &amp; KIB</strong>
                            <span>Pelaporan Real-time</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="showcase-copy">
                <h1>Kelola <span>Barang Milik Daerah</span> Lebih Akurat &amp; Transparan</h1>
                <p>Platform terpadu pencatatan, inventarisasi, mutasi, dan pelaporan Kartu Inventaris Barang (KIB) Sekretariat Daerah secara cepat dan akuntabel.</p>
                <div class="kib-strip">
                    <span class="kib-tag"><i class="fa fa-check-circle"></i> Inventarisasi KIB A–F</span>
                    <span class="kib-tag"><i class="fa fa-shield"></i> Akses Terotorisasi</span>
                    <span class="kib-tag"><i class="fa fa-file-text-o"></i> Laporan PDF &amp; Excel</span>
                </div>
            </div>
        </section>

        <!-- RIGHT PANEL: LOGIN FORM -->
        <section class="auth-panel">
            <div class="auth-card">
                <!-- BEGIN LOGIN FORM -->
                <?= form_open(site_url('auth/login_action'), 'class="login-form"', ''); ?>
                    <div class="auth-header">
                        <span class="card-badge"><i class="fa fa-lock"></i> Portal Autentikasi</span>
                        <h2>Selamat Datang</h2>
                        <p>Masuk menggunakan akun terdaftar untuk mengakses dashboard inventori BMD.</p>
                    </div>

                    <?php if ($this->session->flashdata('message')): ?>
                    <div class="flash-message">
                        <?php echo $this->session->flashdata('message'); ?>
                    </div>
                    <?php endif; ?>

                    <div class="auth-form">
                        <div class="form-group">
                            <label class="form-label" for="identity">Email / Username</label>
                            <div class="input-wrap">
                                <i class="fa fa-envelope-o input-icon"></i>
                                <input id="identity" class="form-control" type="text" autocomplete="username" placeholder="Masukkan email anda" name="identity" required />
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="password">Password</label>
                            <div class="input-wrap">
                                <i class="fa fa-key input-icon"></i>
                                <input id="password" class="form-control" type="password" autocomplete="current-password" placeholder="Masukkan password anda" name="password" required />
                                <button type="button" class="toggle-pass" id="togglePassword" aria-label="Tampilkan password">
                                    <i class="fa fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="form-row-between">
                            <label class="remember-check">
                                <input type="checkbox" name="remember" value="1" />
                                <span>Ingat saya di perangkat ini</span>
                            </label>
                        </div>

                        <button type="submit" class="btn-submit">
                            <span>Masuk ke Sistem</span>
                            <i class="fa fa-arrow-right"></i>
                        </button>
                    </div>

                    <?php if ($this->config->item('auth_login_social')): ?>
                    <div class="create-account">
                        Belum punya akun? <a href="javascript:;" id="register-btn">Daftar Disini</a>
                    </div>
                    <?php endif; ?>
                <?= form_close(); ?>
                <!-- END LOGIN FORM -->

                <!-- BEGIN FORGOT PASSWORD FORM -->
                <?= form_open(site_url('auth/forgot_password'), 'class="forget-form"', ''); ?>
                    <div class="auth-header">
                        <h2>Lupa Password?</h2>
                        <p>Masukkan email yang Anda gunakan untuk mereset password.</p>
                    </div>
                    <div class="auth-form">
                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <div class="input-wrap">
                                <i class="fa fa-envelope-o input-icon"></i>
                                <input class="form-control" type="text" autocomplete="off" placeholder="Email" name="email" />
                            </div>
                        </div>
                        <div class="form-row-between" style="gap: 10px;">
                            <button type="button" id="back-btn" class="btn-secondary-outline">Kembali</button>
                            <button type="submit" class="btn-submit" style="flex: 1;">Kirim Kode</button>
                        </div>
                    </div>
                <?= form_close(); ?>
                <!-- END FORGOT PASSWORD FORM -->

                <?php if ($this->config->item('auth_login_social')): ?>
                <!-- BEGIN REGISTRATION FORM -->
                <?= form_open(site_url('auth/create_user'), 'class="register-form"', ''); ?>
                    <div class="auth-header">
                        <h2>Daftar Member</h2>
                        <p>Lengkapi data diri dan detail akun Anda.</p>
                    </div>
                    <div class="auth-form">
                        <div class="form-group">
                            <label class="form-label">Nama</label>
                            <div class="input-wrap">
                                <i class="fa fa-user-o input-icon"></i>
                                <input class="form-control" type="text" placeholder="Nama lengkap" name="first_name" />
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">No HP</label>
                            <div class="input-wrap">
                                <i class="fa fa-phone input-icon"></i>
                                <input class="form-control" type="text" placeholder="No HP" name="phone" />
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <div class="input-wrap">
                                <i class="fa fa-envelope-o input-icon"></i>
                                <input class="form-control" type="text" placeholder="Email" name="email" />
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Password</label>
                            <div class="input-wrap">
                                <i class="fa fa-key input-icon"></i>
                                <input class="form-control" type="password" autocomplete="off" id="register_password" placeholder="Password" name="password" />
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Ulangi Password</label>
                            <div class="input-wrap">
                                <i class="fa fa-key input-icon"></i>
                                <input class="form-control" type="password" autocomplete="off" placeholder="Ulangi Password" name="password_confirm" />
                            </div>
                        </div>
                        <div class="form-row-between" style="gap: 10px;">
                            <button type="button" id="register-back-btn" class="btn-secondary-outline">Kembali</button>
                            <button type="submit" id="register-submit-btn" class="btn-submit" style="flex: 1;">Daftar</button>
                        </div>
                    </div>
                <?= form_close(); ?>
                <!-- END REGISTRATION FORM -->
                <?php endif; ?>
            </div>

            <div class="auth-footer">
                <?= date('Y') ?> &copy; KIB · Sistem Informasi Barang Milik Daerah
            </div>
        </section>
    </div>

    <!-- CORE & PAGE PLUGINS -->
    <script src="<?php echo base_url('assets/global/plugins/jquery.min.js') ?>" type="text/javascript"></script>
    <script src="<?php echo base_url('assets/global/plugins/bootstrap/js/bootstrap.min.js') ?>" type="text/javascript"></script>
    <script src="<?php echo base_url('assets/global/plugins/js.cookie.min.js') ?>" type="text/javascript"></script>
    <script src="<?php echo base_url('assets/global/plugins/jquery.blockui.min.js') ?>" type="text/javascript"></script>
    <script src="<?php echo base_url('assets/global/plugins/jquery-validation/js/jquery.validate.min.js') ?>" type="text/javascript"></script>
    <script src="<?php echo base_url('assets/global/plugins/jquery-validation/js/additional-methods.min.js') ?>" type="text/javascript"></script>
    <script src="<?php echo base_url('assets/global/plugins/sweetalert2/sweetalert2.min.js') ?>" type="text/javascript"></script>
    <script src="<?php echo base_url('assets/global/plugins/bootstrap-toastr/toastr.min.js') ?>" type="text/javascript"></script>
    <script src="<?php echo base_url('assets/global/scripts/app.min.js') ?>" type="text/javascript"></script>
    <script src="<?php echo base_url('assets/global/scripts/main.js') ?>" type="text/javascript"></script>

    <script>
        (function($) {
            function stripHtml(html) {
                return $('<div>').html(html || '').text().trim();
            }

            function showAlert(type, rawMessage, redirectUrl) {
                var cleanMsg = stripHtml(rawMessage) || (type === 'success' ? 'Login berhasil' : 'Username atau password salah');
                if (typeof swal === 'function') {
                    if (type === 'success') {
                        swal({
                            title: 'Berhasil!',
                            text: cleanMsg,
                            type: 'success',
                            timer: 1200,
                            showConfirmButton: false
                        }).then(function() {
                            if (redirectUrl) window.location.replace(redirectUrl);
                        }, function() {
                            if (redirectUrl) window.location.replace(redirectUrl);
                        });
                    } else {
                        swal({
                            title: 'Login Gagal',
                            text: cleanMsg,
                            type: 'error',
                            confirmButtonText: 'Coba Lagi',
                            confirmButtonColor: '#0b2d52'
                        });
                    }
                } else if (typeof toastr !== 'undefined') {
                    toastr[type === 'success' ? 'success' : 'error'](cleanMsg);
                    if (type === 'success' && redirectUrl) {
                        setTimeout(function() { window.location.replace(redirectUrl); }, 900);
                    }
                } else {
                    alert(cleanMsg);
                    if (type === 'success' && redirectUrl) window.location.replace(redirectUrl);
                }
            }

            $('#togglePassword').on('click', function() {
                var $input = $('#password');
                var $icon = $(this).find('i');
                if ($input.attr('type') === 'password') {
                    $input.attr('type', 'text');
                    $icon.removeClass('fa-eye').addClass('fa-eye-slash');
                } else {
                    $input.attr('type', 'password');
                    $icon.removeClass('fa-eye-slash').addClass('fa-eye');
                }
            });

            $('form').on('submit', function(e) {
                e.preventDefault();
                var $form = $(this);
                var $btn = $form.find('button[type="submit"]');
                var originalHtml = $btn.html();

                $form.find('.help-block-error').remove();
                $form.find('.form-group').removeClass('has-error');

                $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> <span>Memproses...</span>');

                $.ajax({
                    url: $form.attr('action'),
                    type: 'POST',
                    dataType: 'json',
                    data: $form.serialize(),
                    success: function(res) {
                        if (res && res.success) {
                            showAlert('success', res.message, res.url);
                        } else {
                            if (res && res.field_error) {
                                $.each(res.field_error, function(field, msg) {
                                    var $group = $form.find('[name="' + field + '"]').closest('.form-group');
                                    $group.addClass('has-error');
                                    $group.append('<span class="help-block-error">' + stripHtml(msg) + '</span>');
                                });
                            }
                            showAlert('error', res ? res.message : 'Login gagal, silakan coba lagi.');
                        }
                    },
                    error: function() {
                        showAlert('error', 'Terjadi kesalahan koneksi ke server. Silakan coba lagi.');
                    },
                    complete: function() {
                        $btn.prop('disabled', false).html(originalHtml);
                    }
                });
            });

            $('#back-btn').on('click', function() {
                $('.login-form').show();
                $('.forget-form').hide();
            });

            $('#register-btn').on('click', function() {
                $('.login-form').hide();
                $('.register-form').show();
            });

            $('#register-back-btn').on('click', function() {
                $('.login-form').show();
                $('.register-form').hide();
            });
        })(jQuery);
    </script>
    <script>window.EBMD_SW_URL = '<?php echo base_url('sw.js') ?>';</script>
    <script src="<?php echo base_url('assets/pwa/pwa-install.js') ?>" type="text/javascript"></script>
</body>
</html>
