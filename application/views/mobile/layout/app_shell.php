<!DOCTYPE html>
<html lang="id" data-ebmd-mobile-view="1">
<head>
    <meta charset="utf-8" />
    <title><?= htmlspecialchars($page_title ?? 'E-BMD Mobile', ENT_QUOTES, 'UTF-8') ?></title>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0, user-scalable=no, viewport-fit=cover" />
    <link href="<?= base_url('assets/global/css/mobile-responsive-guard.css?v=3') ?>" rel="stylesheet" type="text/css" />
    <script src="<?= base_url('assets/global/scripts/mobile-viewport-guard.js?v=3') ?>" type="text/javascript"></script>
    <meta name="theme-color" content="#07162b" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent" />
    <link rel="shortcut icon" href="<?= base_url('favicon.ico') ?>" />
    <link rel="manifest" href="<?= base_url('manifest.json') ?>" />
    <link rel="apple-touch-icon" href="<?= base_url('assets/pwa/icon-192.png') ?>" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

    <!-- Lightweight Icons & Alerts -->
    <link href="<?= base_url('assets/global/plugins/font-awesome/css/font-awesome.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/global/plugins/sweetalert2/sweetalert2.min.css') ?>" rel="stylesheet" type="text/css" />

    <script src="<?= base_url('assets/global/plugins/jquery.min.js') ?>" type="text/javascript"></script>
    <script src="<?= base_url('assets/global/plugins/sweetalert2/sweetalert2.min.js') ?>" type="text/javascript"></script>

    <style>
        :root {
            --navy-950: #07162b;
            --navy-900: #0c2340;
            --navy-800: #11345e;
            --teal-700: #0e5a74;
            --cyan-400: #38bdf8;
            --amber-400: #fbbf24;
            --emerald-500: #10b981;
            --rose-500: #ef4444;
            --bg-app: #f1f5f9;
            --card-bg: #ffffff;
            --ink-900: #0f172a;
            --ink-700: #334155;
            --ink-500: #64748b;
            --ink-400: #94a3b8;
            --border: #e2e8f0;
            --nav-height: 68px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            -webkit-tap-highlight-color: transparent;
        }

        html, body {
            min-height: 100%;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #e2e8f0;
            color: var(--ink-900);
            overscroll-behavior-y: none;
        }

        .app-frame {
            width: 100%;
            max-width: 480px;
            min-height: 100dvh;
            min-height: 100vh;
            margin: 0 auto;
            background: var(--bg-app);
            position: relative;
            display: flex;
            flex-direction: column;
            box-shadow: 0 0 40px rgba(15, 23, 42, 0.14);
        }

        /* ================= TOP APP BAR ================= */
        .app-topbar {
            position: sticky;
            top: 0;
            z-index: 50;
            background: linear-gradient(135deg, var(--navy-950) 0%, var(--navy-900) 60%, var(--teal-700) 100%);
            color: #ffffff;
            padding: calc(env(safe-area-inset-top, 10px) + 12px) 18px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            box-shadow: 0 4px 18px rgba(7, 22, 43, 0.22);
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 0;
        }

        .user-avatar {
            width: 38px;
            height: 38px;
            border-radius: 13px;
            background: linear-gradient(135deg, #38bdf8, #0284c7);
            color: #ffffff;
            font-weight: 800;
            font-size: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border: 1.5px solid rgba(255, 255, 255, 0.28);
            text-transform: uppercase;
        }

        .topbar-meta {
            min-width: 0;
        }

        .topbar-greet {
            font-size: 11px;
            color: #bae6fd;
            font-weight: 600;
            letter-spacing: 0.2px;
        }

        .topbar-name {
            font-size: 14.5px;
            font-weight: 800;
            color: #ffffff;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 210px;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        .topbar-icon-btn {
            width: 36px;
            height: 36px;
            border-radius: 11px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.16);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 15px;
            transition: background 0.15s;
        }

        .topbar-icon-btn:active {
            background: rgba(255, 255, 255, 0.24);
        }

        /* ================= MAIN CONTENT ================= */
        .app-content {
            flex: 1;
            padding: 16px 16px calc(var(--nav-height) + env(safe-area-inset-bottom, 12px) + 22px);
        }

        /* Shared utility classes for mobile pages */
        .m-section-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 20px 2px 12px;
        }

        .m-section-title {
            font-size: 15px;
            font-weight: 800;
            color: var(--ink-900);
            letter-spacing: -0.2px;
        }

        .m-section-link {
            font-size: 12.5px;
            font-weight: 700;
            color: #0284c7;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .m-card {
            background: var(--card-bg);
            border-radius: 18px;
            border: 1px solid var(--border);
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
        }

        /* ================= BOTTOM NAVIGATION BAR ================= */
        .app-bottom-nav {
            position: fixed;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            max-width: 480px;
            height: calc(var(--nav-height) + env(safe-area-inset-bottom, 0px));
            padding-bottom: env(safe-area-inset-bottom, 0px);
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(14px);
            border-top: 1px solid #e2e8f0;
            box-shadow: 0 -6px 24px rgba(15, 23, 42, 0.08);
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            align-items: center;
            z-index: 60;
        }

        .nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 4px;
            text-decoration: none;
            color: var(--ink-400);
            font-size: 10.5px;
            font-weight: 700;
            height: 100%;
            position: relative;
            transition: color 0.16s ease;
        }

        .nav-item i {
            font-size: 19px;
            line-height: 1;
        }

        .nav-item.active {
            color: #0b4f78;
        }

        .nav-item.active::before {
            content: '';
            position: absolute;
            top: 0;
            width: 28px;
            height: 3px;
            border-radius: 0 0 4px 4px;
            background: linear-gradient(90deg, #0b2d52, #0284c7);
        }

        /* Center Floating Scan / Cek Button */
        .nav-item.nav-center {
            overflow: visible;
        }

        .nav-center-fab {
            width: 52px;
            height: 52px;
            margin-top: -22px;
            border-radius: 18px;
            background: linear-gradient(135deg, #0b2d52 0%, #0284c7 100%);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 22px rgba(2, 132, 199, 0.38);
            border: 3px solid #ffffff;
            transition: transform 0.15s ease;
        }

        .nav-center-fab i {
            font-size: 21px;
        }

        .nav-item.nav-center:active .nav-center-fab {
            transform: scale(0.93);
        }

        .nav-item.nav-center span {
            margin-top: 2px;
            color: #0b4f78;
        }
    </style>
</head>
<body>
    <?php
        $initials = 'U';
        if (!empty($display_name)) {
            $parts = preg_split('/\s+/', trim($display_name));
            $initials = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
        }
        $active_tab = isset($active_tab) ? $active_tab : 'home';
    ?>
    <div class="app-frame">
        <!-- STICKY TOP APP BAR -->
        <header class="app-topbar">
            <div class="topbar-left">
                <div class="user-avatar"><?= htmlspecialchars($initials, ENT_QUOTES, 'UTF-8') ?></div>
                <div class="topbar-meta">
                    <div class="topbar-greet">E-BMD · Setda Inventori</div>
                    <div class="topbar-name"><?= htmlspecialchars($display_name ?? 'Pengguna', ENT_QUOTES, 'UTF-8') ?></div>
                </div>
            </div>
            <div class="topbar-actions">
                <button type="button" data-pwa-install data-pwa-display="flex" class="topbar-icon-btn" title="Install Aplikasi" aria-label="Install Aplikasi" style="display:none; background:rgba(251,191,36,0.22); border-color:rgba(251,191,36,0.45); color:#fde68a; cursor:pointer;">
                    <i class="fa fa-download"></i>
                </button>
                <a href="<?= site_url('mobile/stnk') ?>" class="topbar-icon-btn" title="Notifikasi STNK" aria-label="Perpanjangan STNK">
                    <i class="fa fa-bell-o"></i>
                </a>
                <a href="<?= site_url('dashboard') ?>" class="topbar-icon-btn" title="Buka Mode Desktop" aria-label="Mode Desktop">
                    <i class="fa fa-desktop"></i>
                </a>
            </div>
        </header>

        <!-- PAGE CONTENT -->
        <main class="app-content">
            <div data-pwa-install-wrap data-pwa-display="flex" style="display:none; align-items:center; justify-content:space-between; gap:10px; background:linear-gradient(135deg,#0b2d52,#0284c7); color:#fff; border-radius:14px; padding:10px 14px; margin-bottom:14px; box-shadow:0 6px 16px rgba(2,132,199,0.22);">
                <div style="display:flex; align-items:center; gap:10px; min-width:0;">
                    <img src="<?= base_url('assets/pwa/icon-192.png') ?>" alt="E-BMD" style="width:34px; height:34px; border-radius:9px; flex-shrink:0;" />
                    <div style="min-width:0;">
                        <div style="font-size:12.5px; font-weight:800;">Install E-BMD di HP</div>
                        <div style="font-size:10.5px; color:#e0f2fe;">Akses lebih cepat seperti aplikasi</div>
                    </div>
                </div>
                <button type="button" data-pwa-install style="border:none; background:#ffffff; color:#0b2d52; font-family:inherit; font-size:12px; font-weight:800; padding:7px 12px; border-radius:10px; cursor:pointer; flex-shrink:0;">
                    Install
                </button>
            </div>
            <?php $this->load->view($content_view); ?>
        </main>

        <!-- FIXED BOTTOM NAVIGATION BAR -->
        <nav class="app-bottom-nav" aria-label="Navigasi Utama Mobile">
            <a href="<?= site_url('mobile') ?>" class="nav-item <?= $active_tab === 'home' ? 'active' : '' ?>">
                <i class="fa fa-home"></i>
                <span>Beranda</span>
            </a>
            <a href="<?= site_url('mobile/aset') ?>" class="nav-item <?= $active_tab === 'aset' ? 'active' : '' ?>">
                <i class="fa fa-cubes"></i>
                <span>Aset</span>
            </a>
            <a href="<?= site_url('mobile/scan') ?>" class="nav-item nav-center <?= $active_tab === 'scan' ? 'active' : '' ?>">
                <div class="nav-center-fab">
                    <i class="fa fa-qrcode"></i>
                </div>
                <span>Cek QR</span>
            </a>
            <a href="<?= site_url('mobile/stnk') ?>" class="nav-item <?= $active_tab === 'stnk' ? 'active' : '' ?>">
                <i class="fa fa-car"></i>
                <span>STNK</span>
            </a>
            <a href="<?= site_url('mobile/menu') ?>" class="nav-item <?= $active_tab === 'menu' ? 'active' : '' ?>">
                <i class="fa fa-th-large"></i>
                <span>Menu</span>
            </a>
        </nav>
    </div>
    <script>window.EBMD_SW_URL = '<?= base_url('sw.js') ?>';</script>
    <script src="<?= base_url('assets/pwa/pwa-install.js') ?>" type="text/javascript"></script>
</body>
</html>
