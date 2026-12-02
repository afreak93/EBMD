/**
 * Global Mobile Viewport & Zoom Guard
 * - Jika halaman adalah tampilan Mobile (data-ebmd-mobile-view="1" pada app_shell & v_login_mobile),
 *   zoom in / zoom out SELALU dinonaktifkan meskipun browser mendeteksi device sebagai Desktop
 *   (mis. Android mode Desktop Site, Chrome DevTools mode Desktop, maupun akses dari Desktop).
 * - Pada tampilan Desktop (v_bo_template, v_login, dll.), zoom tetap berjalan normal di Desktop,
 *   dan hanya dikunci jika diakses dari perangkat smartphone sentuh sejati (pointer: coarse + hover: none).
 * - Peta interaktif Leaflet (.leaflet-container) tetap dikecualikan agar zoom peta Data Tanah tetap bekerja.
 */
(function () {
    'use strict';

    var MOBILE_VIEWPORT = 'width=device-width, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0, user-scalable=no, viewport-fit=cover';
    var DESKTOP_VIEWPORT = 'width=device-width, initial-scale=1.0';
    var zoomLocked = false;
    var lastTouchEnd = 0;

    function isMobileViewPage() {
        var root = document.documentElement;
        if (root && root.getAttribute('data-ebmd-mobile-view') === '1') {
            return true;
        }
        if (document.querySelector && document.querySelector('.app-frame, .mobile-app')) {
            return true;
        }
        return false;
    }

    function detectTouchMobile() {
        var coarse = !!(window.matchMedia && window.matchMedia('(pointer: coarse)').matches);
        var noHover = !!(window.matchMedia && window.matchMedia('(hover: none)').matches);
        var hasTouch = (navigator.maxTouchPoints > 0) || ('ontouchstart' in window);
        var shortSide = Math.min(window.screen ? window.screen.width : 9999, window.screen ? window.screen.height : 9999);

        return coarse && noHover && hasTouch && shortSide <= 900;
    }

    function ensureSingleViewportMeta(contentValue) {
        var head = document.head || document.getElementsByTagName('head')[0];
        if (!head) return;

        var metas = head.querySelectorAll('meta[name="viewport"]');
        var target = null;
        for (var i = 0; i < metas.length; i++) {
            if (i === 0) {
                target = metas[i];
            } else if (metas[i].parentNode) {
                metas[i].parentNode.removeChild(metas[i]);
            }
        }
        if (!target) {
            target = document.createElement('meta');
            target.setAttribute('name', 'viewport');
            head.appendChild(target);
        }
        if (target.getAttribute('content') !== contentValue) {
            target.setAttribute('content', contentValue);
        }
    }

    function syncDeviceMode() {
        zoomLocked = isMobileViewPage() || detectTouchMobile();
        var root = document.documentElement;
        if (zoomLocked) {
            root.classList.add('ebmd-mobile-lock');
            ensureSingleViewportMeta(MOBILE_VIEWPORT);
        } else {
            root.classList.remove('ebmd-mobile-lock');
            ensureSingleViewportMeta(DESKTOP_VIEWPORT);
        }
    }

    function isInsideZoomableWidget(target) {
        if (!target || !target.closest) return false;
        return !!target.closest('.leaflet-container');
    }

    // 1. Blokir pinch-to-zoom Safari iOS (gesturestart/change/end)
    function onGesture(e) {
        if (!zoomLocked || isInsideZoomableWidget(e.target)) return;
        e.preventDefault();
    }
    document.addEventListener('gesturestart', onGesture, { passive: false });
    document.addEventListener('gesturechange', onGesture, { passive: false });
    document.addEventListener('gestureend', onGesture, { passive: false });

    // 2. Blokir pinch 2-jari (Android normal, Android Desktop Site, iOS) tanpa mengganggu scroll 1-jari
    document.addEventListener('touchmove', function (e) {
        if (!zoomLocked || isInsideZoomableWidget(e.target)) return;
        if (e.touches && e.touches.length > 1) {
            e.preventDefault();
        }
    }, { passive: false });

    // 3. Cegah double-tap zoom pada mobile tanpa memblokir interaksi input/form
    document.addEventListener('touchend', function (e) {
        if (!zoomLocked || isInsideZoomableWidget(e.target)) return;
        if (e.touches && e.touches.length > 0) return;

        var now = Date.now();
        if (now - lastTouchEnd <= 280) {
            var tag = e.target && e.target.tagName ? e.target.tagName.toUpperCase() : '';
            if (tag !== 'INPUT' && tag !== 'TEXTAREA' && tag !== 'SELECT' && tag !== 'OPTION') {
                e.preventDefault();
            }
        }
        lastTouchEnd = now;
    }, { passive: false });

    // 4. Blokir Ctrl + Scroll / Trackpad Pinch-Zoom pada tampilan mobile saat terdeteksi sebagai Desktop
    window.addEventListener('wheel', function (e) {
        if (!zoomLocked || isInsideZoomableWidget(e.target)) return;
        if (e.ctrlKey || e.metaKey) {
            e.preventDefault();
        }
    }, { passive: false });

    // 5. Blokir shortcut keyboard Ctrl/Cmd + (+ / - / = / 0) pada tampilan mobile
    window.addEventListener('keydown', function (e) {
        if (!zoomLocked) return;
        if (e.ctrlKey || e.metaKey) {
            var k = e.key;
            if (k === '+' || k === '-' || k === '=' || k === '_' || k === '0' ||
                e.keyCode === 187 || e.keyCode === 189 || e.keyCode === 48 || e.keyCode === 107 || e.keyCode === 109) {
                e.preventDefault();
            }
        }
    }, { passive: false });

    // Jalankan segera & pantau perubahan mode perangkat (mis. Chrome DevTools)
    syncDeviceMode();
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', syncDeviceMode);
    }

    if (window.matchMedia) {
        var mqCoarse = window.matchMedia('(pointer: coarse)');
        var mqHover = window.matchMedia('(hover: none)');
        if (typeof mqCoarse.addEventListener === 'function') {
            mqCoarse.addEventListener('change', syncDeviceMode);
            mqHover.addEventListener('change', syncDeviceMode);
        } else if (typeof mqCoarse.addListener === 'function') {
            mqCoarse.addListener(syncDeviceMode);
            mqHover.addListener(syncDeviceMode);
        }
    }
    window.addEventListener('orientationchange', syncDeviceMode);
})();
