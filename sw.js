const CACHE_NAME = 'ebmd-pwa-v2';
const STATIC_ASSETS = [
  './manifest.json',
  './assets/pwa/icon-192.png',
  './assets/pwa/icon-512.png',
  './assets/pwa/pwa-install.js',
  './assets/pages/img/logoqe.png'
];

self.addEventListener('install', function(event) {
  event.waitUntil(
    caches.open(CACHE_NAME).then(function(cache) {
      return cache.addAll(STATIC_ASSETS).catch(function() {
        return Promise.resolve();
      });
    })
  );
  self.skipWaiting();
});

self.addEventListener('activate', function(event) {
  event.waitUntil(
    caches.keys().then(function(keys) {
      return Promise.all(
        keys.filter(function(key) {
          return key !== CACHE_NAME;
        }).map(function(key) {
          return caches.delete(key);
        })
      );
    })
  );
  self.clients.claim();
});

self.addEventListener('fetch', function(event) {
  var req = event.request;

  // Jangan pernah cache POST/PUT/DELETE (login, CSRF, AJAX feed)
  if (req.method !== 'GET') {
    return;
  }

  var url = new URL(req.url);
  if (url.origin !== self.location.origin) {
    return;
  }

  // Static assets: Cache-First dengan pembaruan latar
  var isStatic = /\.(png|jpg|jpeg|svg|ico|webp|woff2?|ttf|eot|css|js)$/i.test(url.pathname);
  if (isStatic) {
    event.respondWith(
      caches.match(req).then(function(cached) {
        var fetchPromise = fetch(req).then(function(networkRes) {
          if (networkRes && networkRes.status === 200) {
            var clone = networkRes.clone();
            caches.open(CACHE_NAME).then(function(cache) {
              cache.put(req, clone);
            });
          }
          return networkRes;
        }).catch(function() {
          return cached;
        });
        return cached || fetchPromise;
      })
    );
    return;
  }

  // Halaman HTML / navigasi: Network-First agar data & sesi selalu terbaru
  if (req.mode === 'navigate') {
    event.respondWith(
      fetch(req).catch(function() {
        return new Response(
          '<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Offline · E-BMD</title><style>body{font-family:sans-serif;background:#07162b;color:#fff;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0;padding:24px;text-align:center}.box{max-width:340px;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.15);border-radius:20px;padding:28px 22px}h2{margin:0 0 8px;font-size:18px}p{margin:0 0 18px;font-size:13.5px;color:#cbd5e1;line-height:1.5}button{background:#38bdf8;color:#07162b;border:none;padding:12px 20px;border-radius:12px;font-weight:700;font-size:14px;cursor:pointer}</style></head><body><div class="box"><h2>Koneksi Terputus</h2><p>E-BMD membutuhkan koneksi internet untuk memuat data aset terbaru.</p><button onclick="location.reload()">Coba Lagi</button></div></body></html>',
          { headers: { 'Content-Type': 'text/html; charset=utf-8' } }
        );
      })
    );
  }
});
