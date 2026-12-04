const CACHE_NAME = 'thegables-v1';
const urlsToCache = [
  '/',
  '/index.php',
  '/about.php',
  '/directory2.php',
  '/events.php',
  '/gallery.php',
  '/privacy-policy.php',
  '/terms-conditions.php',
  '/style.css',
  '/img/the-gables-logo.png'
];

self.addEventListener('install', event => {
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then(cache => cache.addAll(urlsToCache))
  );
});

self.addEventListener('fetch', event => {
  event.respondWith(
    caches.match(event.request)
      .then(response => response || fetch(event.request))
  );
});
