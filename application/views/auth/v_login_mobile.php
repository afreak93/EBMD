<!DOCTYPE html>
<html lang="id" data-ebmd-mobile-view="1">

<head>
    <meta charset="utf-8" />
    <title>Login | E-BMD Mobile</title>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0, user-scalable=no, viewport-fit=cover" />
    <link href="<?php echo base_url('assets/global/css/mobile-responsive-guard.css?v=3') ?>" rel="stylesheet" type="text/css" />
    <script src="<?php echo base_url('assets/global/scripts/mobile-viewport-guard.js?v=3') ?>" type="text/javascript"></script>
    <meta name="theme-color" content="#081a33" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent" />
    <meta name="description" content="Login Mobile Sistem Informasi Barang Milik Daerah - Setda Inventori" />
    <link rel="shortcut icon" href="<?php echo base_url('favicon.ico') ?>" />
    <link rel="manifest" href="<?php echo base_url('manifest.json') ?>" />
    <link rel="apple-touch-icon" href="<?php echo base_url('assets/pwa/icon-192.png') ?>" />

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
            --bg-top: #07162b;
            --bg-mid: #0d2a4d;
            --bg-accent: #0f566b;
            --cyan: #38bdf8;
            --amber: #fbbf24;
            --emerald: #34d399;
            --ink-900: #0f172a;
            --ink-700: #334155;
            --ink-500: #64748b;
            --ink-400: #94a3b8;
            --border: #e2e8f0;
            --surface: #f8fafc;
            --danger: #ef4444;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            -webkit-tap-highlight-color: transparent;
        }

        html,
        body {
            height: 100%;
            height: 100dvh;
            width: 100%;
            overflow: hidden;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--bg-top);
            color: var(--ink-900);
            overscroll-behavior: none;
            touch-action: none;
        }

        .mobile-app {
            height: 100vh;
            height: 100dvh;
            max-height: 100dvh;
            width: 100%;
            max-width: 480px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            background:
                radial-gradient(circle at 15% 10%, rgba(56, 189, 248, 0.24), transparent 50%),
                radial-gradient(circle at 88% 24%, rgba(251, 191, 36, 0.18), transparent 46%),
                linear-gradient(160deg, var(--bg-top) 0%, var(--bg-mid) 52%, var(--bg-accent) 100%);
            position: relative;
            overflow: hidden;
        }

        /* ================= TOP HERO WITH BMD ANIMATION ================= */
        .m-hero {
            position: relative;
            padding: calc(env(safe-area-inset-top, 10px) + 12px) 20px 16px;
            color: #ffffff;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            flex-shrink: 0;
        }

        .m-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(148, 163, 184, 0.06) 1px, transparent 1px),
                linear-gradient(90deg, rgba(148, 163, 184, 0.06) 1px, transparent 1px);
            background-size: 28px 28px;
            pointer-events: none;
        }

        .m-topbar {
            position: relative;
            z-index: 2;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 14px;
        }

        .m-logo {
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(8px);
            border-radius: 12px;
            padding: 5px 10px;
            display: inline-flex;
            align-items: center;
        }

        .m-logo img {
            height: 30px;
            width: auto;
            display: block;
            object-fit: contain;
        }

        .m-status-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 11px;
            border-radius: 999px;
            background: rgba(56, 189, 248, 0.14);
            border: 1px solid rgba(56, 189, 248, 0.30);
            color: #bae6fd;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.3px;
        }

        .m-status-chip .dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--emerald);
            animation: pulseDot 2s infinite;
        }

        /* Animated BMD Mobile Stage */
        .m-bmd-stage {
            position: relative;
            z-index: 2;
            width: 100%;
            height: 152px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 2px 0 8px;
        }

        .m-ring {
            position: absolute;
            width: 142px;
            height: 142px;
            border-radius: 50%;
            border: 1px dashed rgba(56, 189, 248, 0.28);
            animation: spinSlow 24s linear infinite;
        }

        .m-hub {
            position: relative;
            width: 104px;
            height: 104px;
            border-radius: 24px;
            background: linear-gradient(155deg, rgba(255, 255, 255, 0.16), rgba(255, 255, 255, 0.05));
            border: 1px solid rgba(255, 255, 255, 0.24);
            backdrop-filter: blur(10px);
            box-shadow: 0 14px 32px rgba(0, 0, 0, 0.32);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            animation: floatY 5s ease-in-out infinite;
        }

        .m-scan {
            position: absolute;
            left: 0;
            right: 0;
            height: 2.5px;
            background: linear-gradient(90deg, transparent, var(--cyan), #ffffff, var(--cyan), transparent);
            box-shadow: 0 0 12px 2px rgba(56, 189, 248, 0.7);
            animation: scanY 3s ease-in-out infinite;
        }

        .m-hub svg {
            width: 68px;
            height: 68px;
        }

        /* Floating mini BMD chips */
        .m-chip {
            position: absolute;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 12px;
            background: rgba(11, 29, 54, 0.82);
            border: 1px solid rgba(255, 255, 255, 0.16);
            backdrop-filter: blur(8px);
            font-size: 10.5px;
            font-weight: 700;
            color: #f1f5f9;
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.24);
        }

        .m-chip i {
            font-size: 12px;
        }

        .m-chip.c1 {
            top: 8px;
            left: 6px;
            color: #6ee7b7;
            animation: floatChipA 4.6s ease-in-out infinite;
        }

        .m-chip.c2 {
            top: 12px;
            right: 6px;
            color: #7dd3fc;
            animation: floatChipB 5.1s ease-in-out infinite;
        }

        .m-chip.c3 {
            bottom: 8px;
            left: 10px;
            color: #fcd34d;
            animation: floatChipB 5.4s ease-in-out infinite;
        }

        .m-chip.c4 {
            bottom: 10px;
            right: 10px;
            color: #ddd6fe;
            animation: floatChipA 4.8s ease-in-out infinite;
        }

        .m-hero-title {
            position: relative;
            z-index: 2;
            font-size: 20px;
            font-weight: 800;
            letter-spacing: -0.3px;
            line-height: 1.25;
        }

        .m-hero-title span {
            background: linear-gradient(90deg, #38bdf8, #fbbf24);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .m-hero-sub {
            position: relative;
            z-index: 2;
            margin-top: 4px;
            font-size: 12.5px;
            color: #cbd5e1;
        }

        /* ================= BOTTOM SHEET LOGIN CARD ================= */
        .m-sheet {
            position: relative;
            z-index: 3;
            flex: 1 1 auto;
            min-height: 0;
            background: #ffffff;
            border-radius: 28px 28px 0 0;
            padding: 12px 22px calc(env(safe-area-inset-bottom, 12px) + 14px);
            box-shadow: 0 -14px 40px rgba(0, 0, 0, 0.28);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            animation: sheetRise 0.55s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .sheet-handle {
            width: 44px;
            height: 5px;
            border-radius: 999px;
            background: #e2e8f0;
            margin: 0 auto 12px;
            flex-shrink: 0;
        }

        /* Penyesuaian otomatis untuk layar HP pendek agar 100% pas tanpa scroll */
        @media (max-height: 760px) {
            .m-topbar { margin-bottom: 8px; }
            .m-bmd-stage { height: 118px; margin: 0 0 6px; transform: scale(0.86); }
            .m-hero { padding: calc(env(safe-area-inset-top, 8px) + 8px) 18px 12px; }
            .m-hero-title { font-size: 18px; }
            .m-hero-sub { font-size: 11.5px; }
            .m-form { margin-top: 12px; }
            .form-group { margin-bottom: 11px; }
            .m-input { height: 46px; }
            .m-btn-submit { height: 46px; }
        }

        @media (max-height: 660px) {
            .m-bmd-stage { height: 92px; transform: scale(0.72); margin: 0 0 2px; }
            .m-hero-sub { display: none; }
            .sheet-handle { margin-bottom: 8px; }
            .sheet-head h2 { font-size: 18px; }
            .sheet-head p { font-size: 12px; }
            .m-form { margin-top: 10px; }
            .form-group { margin-bottom: 9px; }
            .m-input { height: 44px; }
            .m-btn-submit { height: 44px; }
        }

        .sheet-head h2 {
            font-size: 21px;
            font-weight: 800;
            color: var(--ink-900);
            letter-spacing: -0.3px;
        }

        .sheet-head p {
            margin-top: 4px;
            font-size: 13px;
            color: var(--ink-500);
        }

        .flash-box {
            margin-top: 12px;
            font-size: 13px;
            color: var(--danger);
        }

        .m-form {
            margin-top: 20px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .m-label {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--ink-700);
            margin-bottom: 7px;
        }

        .m-input-box {
            position: relative;
            display: flex;
            align-items: center;
        }

        .m-input-box .m-icon {
            position: absolute;
            left: 16px;
            color: var(--ink-400);
            font-size: 16px;
            pointer-events: none;
            transition: color 0.2s;
        }

        /* 16px font-size prevents iOS Safari auto-zoom */
        .m-input {
            width: 100%;
            height: 52px;
            padding: 0 48px 0 46px;
            border: 1.5px solid var(--border);
            border-radius: 15px;
            background: var(--surface);
            font-family: inherit;
            font-size: 16px;
            color: var(--ink-900);
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
        }

        .m-input::placeholder {
            color: var(--ink-400);
            font-size: 14.5px;
        }

        .m-input:focus {
            background: #ffffff;
            border-color: #0284c7;
            box-shadow: 0 0 0 4px rgba(2, 132, 199, 0.12);
        }

        .m-input-box:focus-within .m-icon {
            color: #0284c7;
        }

        .m-eye {
            position: absolute;
            right: 6px;
            width: 42px;
            height: 42px;
            border: none;
            background: transparent;
            color: var(--ink-400);
            border-radius: 12px;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .form-group.has-error .m-input {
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

        /* iOS-style switch for Remember Me */
        .m-remember-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 6px 0 22px;
        }

        .m-switch-label {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 13.5px;
            font-weight: 600;
            color: var(--ink-700);
            cursor: pointer;
            user-select: none;
        }

        .m-switch {
            position: relative;
            width: 44px;
            height: 25px;
            display: inline-block;
        }

        .m-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .m-slider {
            position: absolute;
            inset: 0;
            background: #cbd5e1;
            border-radius: 999px;
            transition: background 0.22s ease;
        }

        .m-slider::before {
            content: '';
            position: absolute;
            width: 19px;
            height: 19px;
            left: 3px;
            top: 3px;
            border-radius: 50%;
            background: #ffffff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            transition: transform 0.22s ease;
        }

        .m-switch input:checked+.m-slider {
            background: #0b4f78;
        }

        .m-switch input:checked+.m-slider::before {
            transform: translateX(19px);
        }

        /* Thumb-friendly primary CTA */
        .m-btn-login {
            width: 100%;
            height: 54px;
            border: none;
            border-radius: 16px;
            background: linear-gradient(135deg, #0b2d52 0%, #0e5a7a 100%);
            color: #ffffff;
            font-family: inherit;
            font-size: 15.5px;
            font-weight: 700;
            letter-spacing: 0.2px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 12px 24px rgba(11, 45, 82, 0.28);
            cursor: pointer;
            transition: transform 0.14s ease, filter 0.14s ease;
        }

        .m-btn-login:active {
            transform: scale(0.98);
            filter: brightness(0.95);
        }

        /* Swipeable KIB Info Strip */
        .m-kib-scroller {
            margin-top: 22px;
            padding-top: 16px;
            border-top: 1px solid #f1f5f9;
            display: flex;
            gap: 8px;
            overflow-x: auto;
            scrollbar-width: none;
            -webkit-overflow-scrolling: touch;
        }

        .m-kib-scroller::-webkit-scrollbar {
            display: none;
        }

        .m-kib-pill {
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 12px;
            border-radius: 11px;
            background: #f1f5f9;
            color: #334155;
            font-size: 11.5px;
            font-weight: 600;
        }

        .m-kib-pill i {
            color: #0284c7;
        }

        .m-footer {
            margin-top: auto;
            padding-top: 18px;
            text-align: center;
            font-size: 11.5px;
            color: var(--ink-400);
        }

        .forget-form,
        .register-form {
            display: none;
        }

        /* ================= KEYFRAMES ================= */
        @keyframes floatY {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-7px);
            }
        }

        @keyframes floatChipA {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-5px);
            }
        }

        @keyframes floatChipB {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(5px);
            }
        }

        @keyframes scanY {
            0% {
                top: 8%;
                opacity: 0;
            }

            15% {
                opacity: 1;
            }

            85% {
                opacity: 1;
            }

            100% {
                top: 90%;
                opacity: 0;
            }
        }

        @keyframes spinSlow {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        @keyframes pulseDot {
            0% {
                box-shadow: 0 0 0 0 rgba(52, 211, 153, 0.7);
            }

            70% {
                box-shadow: 0 0 0 7px rgba(52, 211, 153, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(52, 211, 153, 0);
            }
        }

        @keyframes sheetRise {
            from {
                opacity: 0;
                transform: translateY(24px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>
    <main class="mobile-app">
        <!-- MOBILE HERO + ANIMASI BMD -->
        <header class="m-hero">
            <div class="m-topbar">
                <div class="m-logo">
                    <img src="<?php echo base_url('assets/pages/img/logoqe.png') ?>" alt="Logo Setda Inventori" />
                </div>
                <div class="m-status-chip">
                    <span class="dot"></span>
                    E-BMD Mobile
                </div>
            </div>

            <div class="m-bmd-stage" aria-hidden="true">
                <div class="m-ring"></div>
                <div class="m-hub">
                    <div class="m-scan"></div>
                    <svg viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M60 14L102 36V84L60 106L18 84V36L60 14Z" fill="#38BDF8" fill-opacity="0.18" stroke="#38BDF8" stroke-width="2.2" />
                        <rect x="44" y="42" width="32" height="38" rx="4" fill="#0F294A" stroke="#FBBF24" stroke-width="2.2" />
                        <rect x="51" y="50" width="6" height="6" rx="1" fill="#38BDF8" />
                        <rect x="63" y="50" width="6" height="6" rx="1" fill="#38BDF8" />
                        <rect x="51" y="61" width="6" height="6" rx="1" fill="#FBBF24" />
                        <rect x="63" y="61" width="6" height="6" rx="1" fill="#34D399" />
                        <rect x="56" y="71" width="8" height="9" rx="1" fill="#38BDF8" />
                        <circle cx="88" cy="34" r="12" fill="#10B981" stroke="#07162B" stroke-width="2.5" />
                        <path d="M83.5 34L86.7 37.2L93 30.8" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>

                <span class="m-chip c1"><i class="fa fa-map-o"></i> KIB A</span>
                <span class="m-chip c2"><i class="fa fa-car"></i> KIB B</span>
                <span class="m-chip c3"><i class="fa fa-building-o"></i> KIB C</span>
                <span class="m-chip c4"><i class="fa fa-qrcode"></i> Audit</span>
            </div>

            <h1 class="m-hero-title">Inventori <span>Barang Milik Daerah</span></h1>
            <p class="m-hero-sub">Pencatatan &amp; pemantauan aset daerah dalam genggaman</p>
        </header>

        <!-- MOBILE BOTTOM SHEET FORM -->
        <section class="m-sheet">
            <div class="sheet-handle" aria-hidden="true"></div>

            <?= form_open(site_url('auth/login_action'), 'class="login-form"', ''); ?>
                <input type="hidden" name="mobile_mode" value="1" />
            <div class="sheet-head">
                <h2>Masuk Akun</h2>
                <p>Gunakan email dan password terdaftar Anda.</p>
            </div>

            <?php if ($this->session->flashdata('message')): ?>
                <div class="flash-box">
                    <?php echo $this->session->flashdata('message'); ?>
                </div>
            <?php endif; ?>

            <div class="m-form">
                <div class="form-group">
                    <label class="m-label" for="m_identity">Email / Username</label>
                    <div class="m-input-box">
                        <i class="fa fa-envelope-o m-icon"></i>
                        <input id="m_identity" class="m-input" type="text" inputmode="email" autocomplete="username" autocapitalize="none" placeholder="Masukkan email anda" name="identity" required />
                    </div>
                </div>

                <div class="form-group">
                    <label class="m-label" for="m_password">Password</label>
                    <div class="m-input-box">
                        <i class="fa fa-key m-icon"></i>
                        <input id="m_password" class="m-input" type="password" autocomplete="current-password" placeholder="Masukkan password anda" name="password" required />
                        <button type="button" class="m-eye" id="mTogglePass" aria-label="Tampilkan password">
                            <i class="fa fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="m-remember-row">
                    <label class="m-switch-label">
                        <span class="m-switch">
                            <input type="checkbox" name="remember" value="1" />
                            <span class="m-slider"></span>
                        </span>
                        <span>Ingat saya</span>
                    </label>
                </div>

                <button type="submit" class="m-btn-login">
                    <span>Masuk</span>
                    <i class="fa fa-arrow-right"></i>
                </button>

                <button type="button" data-pwa-install data-pwa-always="1" data-pwa-display="flex" style="display:none; width:100%; height:46px; margin-top:12px; border:1.5px solid #cbd5e1; border-radius:14px; background:#f8fafc; color:#0b2d52; font-family:inherit; font-size:13.5px; font-weight:700; align-items:center; justify-content:center; gap:8px; cursor:pointer;">
                    <i class="fa fa-download"></i>
                    <span>Install Aplikasi E-BMD</span>
                </button>
            </div>
            <?= form_close(); ?>

            <div class="m-kib-scroller" aria-label="Kategori Barang Milik Daerah">
                <span class="m-kib-pill"><i class="fa fa-map-marker"></i> KIB A · Tanah</span>
                <span class="m-kib-pill"><i class="fa fa-car"></i> KIB B · Peralatan</span>
                <span class="m-kib-pill"><i class="fa fa-building"></i> KIB C · Gedung</span>
                <span class="m-kib-pill"><i class="fa fa-road"></i> KIB D · Infrastruktur</span>
                <span class="m-kib-pill"><i class="fa fa-book"></i> KIB E · Aset Tetap</span>
            </div>

            <footer class="m-footer">
                <?= date('Y') ?> &copy; KIB · Setda Inventori BMD
            </footer>
        </section>
    </main>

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
                        setTimeout(function() {
                            window.location.replace(redirectUrl);
                        }, 900);
                    }
                } else {
                    alert(cleanMsg);
                    if (type === 'success' && redirectUrl) window.location.replace(redirectUrl);
                }
            }

            $('#mTogglePass').on('click', function() {
                var $input = $('#m_password');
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
        })(jQuery);
    </script>
    <script>window.EBMD_SW_URL = '<?php echo base_url('sw.js') ?>';</script>
    <script src="<?php echo base_url('assets/pwa/pwa-install.js') ?>" type="text/javascript"></script>
</body>

</html>