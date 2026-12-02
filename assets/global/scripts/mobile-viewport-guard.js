/**
 * Global Mobile Viewport & Zoom Guard
 * - Scroll vertikal 1-jari 100% mulus (tidak memasang listener touchmove non-passive pada document
 *   sehingga GPU compositor browser bekerja penuh; pinch-zoom dicegah lewat CSS touch-action: pan-y
 *   + gesturestart/change/end untuk Safari iOS + wheel/keydown untuk mode Desktop).
 * - Pada tampilan Mobile (data-ebmd-mobile-view="1"), zoom in/out selalu nonaktif meski terdeteksi Desktop.
 * - Pada tampilan Desktop, zoom browser desktop tetap berjalan normal.
 * - Peta interaktif Leaflet (.leaflet-container) tetap dikecualikan agar zoom peta Data Tanah bekerja.
 */
(function () {
    'use strict';

    var MOBILE_VIEWPORT = 'width=device-width, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0, user-scalable=no, viewport-fit=cover';
    var DESKTOP_VIEWPORT = 'width=device-width, initial-scale=1.0';
    var zoomLocked = false;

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

    // 1. Blokir pinch-to-zoom Safari iOS (gesturestart/change/end tidak menghambat scroll vertikal)
    function onGesture(e) {
        if (!zoomLocked || isInsideZoomableWidget(e.target)) return;
        e.preventDefault();
    }
    document.addEventListener('gesturestart', onGesture, { passive: false });
    document.addEventListener('gesturechange', onGesture, { passive: false });
    document.addEventListener('gestureend', onGesture, { passive: false });

    // 2. Blokir Ctrl + Scroll / Trackpad Pinch-Zoom pada tampilan mobile saat terdeteksi sebagai Desktop
    window.addEventListener('wheel', function (e) {
        if (!zoomLocked || isInsideZoomableWidget(e.target)) return;
        if (e.ctrlKey || e.metaKey) {
            e.preventDefault();
        }
    }, { passive: false });

    // 3. Blokir shortcut keyboard Ctrl/Cmd + (+ / - / = / 0) pada tampilan mobile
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
