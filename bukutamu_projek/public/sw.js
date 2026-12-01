/* Service worker: jaga halaman buku tamu tetap terbuka saat offline.
   Halaman admin & feed live tidak di-cache. Data tamu offline diantrekan di IndexedDB (guestbook.js). */
const CACHE = 'gb-v1';
self.addEventListener('install', () => self.skipWaiting());
self.addEventListener('activate', (e) => e.waitUntil(
  caches.keys().then((keys) => Promise.all(keys.filter((k) => k !== CACHE).map((k) => caches.delete(k)))).then(() => clients.claim())
));
self.addEventListener('fetch', (e) => {
  const req = e.request;
  if (req.method !== 'GET') return;
  const u = new URL(req.url);
  if (u.origin === location.origin && (u.pathname.startsWith('/admin') || u.pathname.endsWith('/feed') || u.pathname === '/login')) return;
  e.respondWith(
    fetch(req).then((res) => {
      if (res.ok || res.type === 'opaque') { const copy = res.clone(); caches.open(CACHE).then((c) => c.put(req, copy)); }
      return res;
    }).catch(() => caches.match(req).then((m) => m || new Response('Offline', { status: 503 })))
  );
});
