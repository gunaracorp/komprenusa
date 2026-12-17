/* KOMPRESA CMS — Service Worker (PWA lite, Roadmap #45)
   Cache-first untuk aset statis & gambar; halaman HTML tetap network-first
   agar konten katalog selalu segar. Panel /admin TIDAK pernah di-cache. */
const CACHE   = 'kompresa-v1.0.1';
const STATIC  = [
  '/assets/manifest.webmanifest',
  '/assets/img/brand/icon-192.png',
  '/assets/img/brand/icon-512.png'
];

self.addEventListener('install', (ev) => {
  ev.waitUntil(caches.open(CACHE).then((c) => c.addAll(STATIC)).then(() => self.skipWaiting()));
});

self.addEventListener('activate', (ev) => {
  ev.waitUntil(
    caches.keys().then((keys) =>
      Promise.all(keys.filter((k) => k !== CACHE).map((k) => caches.delete(k)))
    ).then(() => self.clients.claim())
  );
});

self.addEventListener('fetch', (ev) => {
  const url = new URL(ev.request.url);
  if (ev.request.method !== 'GET') return;
  if (url.pathname.startsWith('/admin') || url.pathname.startsWith('/api')) return;

  // aset statis & gambar: cache-first + refresh di latar belakang
  if (url.pathname.startsWith('/assets/') || /\.(png|jpe?g|webp|svg|css|js|woff2?)$/.test(url.pathname)) {
    ev.respondWith(
      caches.match(ev.request).then((hit) => {
        const net = fetch(ev.request).then((res) => {
          if (res.ok) caches.open(CACHE).then((c) => c.put(ev.request, res.clone()));
          return res;
        }).catch(() => hit);
        return hit || net;
      })
    );
    return;
  }

  // halaman HTML: network-first, gagal → cache terakhir
  if (ev.request.headers.get('accept')?.includes('text/html')) {
    ev.respondWith(
      fetch(ev.request).then((res) => {
        if (res.ok) caches.open(CACHE).then((c) => c.put(ev.request, res.clone()));
        return res;
      }).catch(() => caches.match(ev.request))
    );
  }
});
