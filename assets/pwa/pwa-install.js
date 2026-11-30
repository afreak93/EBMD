(function() {
  var deferredPrompt = null;

  function isStandalone() {
    return (window.matchMedia && window.matchMedia('(display-mode: standalone)').matches) ||
      window.navigator.standalone === true;
  }

  function isIOS() {
    return /iphone|ipad|ipod/i.test(window.navigator.userAgent);
  }

  function showInstallElements() {
    if (isStandalone()) return;
    var els = document.querySelectorAll('[data-pwa-install-wrap], [data-pwa-install]');
    for (var i = 0; i < els.length; i++) {
      els[i].style.display = els[i].getAttribute('data-pwa-display') || 'inline-flex';
    }
  }

  function hideInstallElements() {
    var els = document.querySelectorAll('[data-pwa-install-wrap], [data-pwa-install]');
    for (var i = 0; i < els.length; i++) {
      els[i].style.display = 'none';
    }
  }

  function showGuide(title, text) {
    if (typeof swal === 'function') {
      swal({
        title: title,
        text: text,
        type: 'info',
        confirmButtonText: 'Mengerti',
        confirmButtonColor: '#0b2d52'
      });
    } else {
      alert(title + '\n\n' + text);
    }
  }

  // Registrasi Service Worker
  if ('serviceWorker' in navigator) {
    window.addEventListener('load', function() {
      var swUrl = window.EBMD_SW_URL || '/sw.js';
      navigator.serviceWorker.register(swUrl).catch(function() {});
    });
  }

  // Tangkap event install resmi (Android Chrome, Edge, Desktop Chrome)
  window.addEventListener('beforeinstallprompt', function(e) {
    e.preventDefault();
    deferredPrompt = e;
    showInstallElements();
  });

  window.addEventListener('appinstalled', function() {
    deferredPrompt = null;
    hideInstallElements();
  });

  // Pada iOS Safari (tidak punya beforeinstallprompt), tetap tampilkan tombol install untuk panduan
  window.addEventListener('DOMContentLoaded', function() {
    if (isStandalone()) {
      hideInstallElements();
      return;
    }

    // Tampilkan tombol install di iOS Safari atau elemen yang ditandai always-show
    if (isIOS()) {
      showInstallElements();
    } else {
      var alwaysEls = document.querySelectorAll('[data-pwa-always="1"]');
      for (var i = 0; i < alwaysEls.length; i++) {
        alwaysEls[i].style.display = alwaysEls[i].getAttribute('data-pwa-display') || 'flex';
      }
    }

    // Handler klik semua tombol [data-pwa-install]
    document.addEventListener('click', function(e) {
      var btn = e.target.closest ? e.target.closest('[data-pwa-install]') : null;
      if (!btn) return;
      e.preventDefault();

      if (deferredPrompt) {
        deferredPrompt.prompt();
        deferredPrompt.userChoice.then(function(choice) {
          if (choice && choice.outcome === 'accepted') {
            hideInstallElements();
          }
          deferredPrompt = null;
        });
      } else if (isIOS()) {
        showGuide(
          'Install E-BMD di iPhone / iPad',
          'Ketuk tombol Bagikan (ikon kotak panah ke atas) di bawah Safari, lalu pilih "Tambahkan ke Layar Utama" (Add to Home Screen).'
        );
      } else {
        showGuide(
          'Install Aplikasi E-BMD',
          'Buka menu browser (ikon titik tiga di pojok kanan atas), lalu pilih "Install aplikasi" atau "Tambahkan ke layar utama".'
        );
      }
    });
  });
})();
