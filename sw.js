// Smart Upsell SaaS - Service Worker
// Provides offline functionality and caching for PWA features

const CACHE_NAME = 'smart-upsell-v1.0.0';
const STATIC_CACHE = 'static-v1.0.0';
const DYNAMIC_CACHE = 'dynamic-v1.0.0';

// Files to cache for offline functionality
const STATIC_FILES = [
  '/',
  '/assets/css/style.css',
  '/assets/js/main.js',
  '/assets/images/placeholder.jpg',
  '/manifest.json',
  'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css',
  'https://cdn.jsdelivr.net/npm/chart.js'
];

// API endpoints to cache
const API_ENDPOINTS = [
  '/api/recommendations.php',
  '/api/search.php'
];

// Install event - cache static files
self.addEventListener('install', (event) => {
  console.log('Service Worker: Installing...');
  
  event.waitUntil(
    caches.open(STATIC_CACHE)
      .then((cache) => {
        console.log('Service Worker: Caching static files');
        return cache.addAll(STATIC_FILES);
      })
      .then(() => {
        console.log('Service Worker: Static files cached successfully');
        return self.skipWaiting();
      })
      .catch((error) => {
        console.error('Service Worker: Error caching static files', error);
      })
  );
});

// Activate event - clean up old caches
self.addEventListener('activate', (event) => {
  console.log('Service Worker: Activating...');
  
  event.waitUntil(
    caches.keys()
      .then((cacheNames) => {
        return Promise.all(
          cacheNames.map((cacheName) => {
            if (cacheName !== STATIC_CACHE && cacheName !== DYNAMIC_CACHE) {
              console.log('Service Worker: Deleting old cache', cacheName);
              return caches.delete(cacheName);
            }
          })
        );
      })
      .then(() => {
        console.log('Service Worker: Activated successfully');
        return self.clients.claim();
      })
  );
});

// Fetch event - serve cached files or fetch from network
self.addEventListener('fetch', (event) => {
  const { request } = event;
  const url = new URL(request.url);
  
  // Skip non-GET requests
  if (request.method !== 'GET') {
    return;
  }
  
  // Skip chrome-extension and other non-http requests
  if (!request.url.startsWith('http')) {
    return;
  }
  
  // Handle different types of requests
  if (STATIC_FILES.includes(url.pathname) || url.pathname.includes('/assets/')) {
    // Static files - cache first strategy
    event.respondWith(cacheFirst(request));
  } else if (API_ENDPOINTS.some(endpoint => url.pathname.includes(endpoint))) {
    // API endpoints - network first strategy
    event.respondWith(networkFirst(request));
  } else if (url.pathname.endsWith('.php') || url.pathname === '/') {
    // HTML pages - network first with cache fallback
    event.respondWith(networkFirstWithFallback(request));
  } else {
    // Other requests - network first
    event.respondWith(networkFirst(request));
  }
});

// Cache first strategy - for static assets
async function cacheFirst(request) {
  try {
    const cachedResponse = await caches.match(request);
    if (cachedResponse) {
      return cachedResponse;
    }
    
    const networkResponse = await fetch(request);
    if (networkResponse.ok) {
      const cache = await caches.open(STATIC_CACHE);
      cache.put(request, networkResponse.clone());
    }
    
    return networkResponse;
  } catch (error) {
    console.error('Cache first strategy failed:', error);
    return new Response('Offline - Resource not available', {
      status: 503,
      statusText: 'Service Unavailable'
    });
  }
}

// Network first strategy - for API calls
async function networkFirst(request) {
  try {
    const networkResponse = await fetch(request);
    
    if (networkResponse.ok) {
      const cache = await caches.open(DYNAMIC_CACHE);
      cache.put(request, networkResponse.clone());
    }
    
    return networkResponse;
  } catch (error) {
    console.log('Network failed, trying cache:', error);
    
    const cachedResponse = await caches.match(request);
    if (cachedResponse) {
      return cachedResponse;
    }
    
    return new Response(JSON.stringify({
      error: 'Offline - Network request failed',
      offline: true
    }), {
      status: 503,
      statusText: 'Service Unavailable',
      headers: { 'Content-Type': 'application/json' }
    });
  }
}

// Network first with fallback - for HTML pages
async function networkFirstWithFallback(request) {
  try {
    const networkResponse = await fetch(request);
    
    if (networkResponse.ok) {
      const cache = await caches.open(DYNAMIC_CACHE);
      cache.put(request, networkResponse.clone());
    }
    
    return networkResponse;
  } catch (error) {
    console.log('Network failed for HTML page, trying cache:', error);
    
    const cachedResponse = await caches.match(request);
    if (cachedResponse) {
      return cachedResponse;
    }
    
    // Return offline page if available
    const offlinePage = await caches.match('/offline.html');
    if (offlinePage) {
      return offlinePage;
    }
    
    // Return basic offline response
    return new Response(`
      <!DOCTYPE html>
      <html>
      <head>
        <title>Offline - Smart Upsell SaaS</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <style>
          body { 
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            text-align: center; 
            padding: 50px; 
            background: #f8fafc;
            color: #1e293b;
          }
          .offline-container {
            max-width: 400px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
          }
          .offline-icon {
            font-size: 4rem;
            margin-bottom: 20px;
            color: #6366f1;
          }
          h1 { color: #1e293b; margin-bottom: 10px; }
          p { color: #64748b; margin-bottom: 20px; }
          .retry-btn {
            background: #6366f1;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
          }
          .retry-btn:hover { background: #4f46e5; }
        </style>
      </head>
      <body>
        <div class="offline-container">
          <div class="offline-icon">📱</div>
          <h1>You're Offline</h1>
          <p>Please check your internet connection and try again.</p>
          <button class="retry-btn" onclick="window.location.reload()">
            Try Again
          </button>
        </div>
      </body>
      </html>
    `, {
      status: 503,
      statusText: 'Service Unavailable',
      headers: { 'Content-Type': 'text/html' }
    });
  }
}

// Background sync for offline actions
self.addEventListener('sync', (event) => {
  console.log('Service Worker: Background sync triggered', event.tag);
  
  if (event.tag === 'cart-sync') {
    event.waitUntil(syncCart());
  } else if (event.tag === 'activity-sync') {
    event.waitUntil(syncActivity());
  }
});

// Sync cart data when back online
async function syncCart() {
  try {
    // Get pending cart actions from IndexedDB or localStorage
    const pendingActions = JSON.parse(localStorage.getItem('pendingCartActions') || '[]');
    
    for (const action of pendingActions) {
      try {
        await fetch('/api/cart-sync.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(action)
        });
      } catch (error) {
        console.error('Failed to sync cart action:', error);
      }
    }
    
    // Clear pending actions after successful sync
    localStorage.removeItem('pendingCartActions');
    console.log('Cart sync completed');
  } catch (error) {
    console.error('Cart sync failed:', error);
  }
}

// Sync user activity when back online
async function syncActivity() {
  try {
    const pendingActivity = JSON.parse(localStorage.getItem('pendingActivity') || '[]');
    
    for (const activity of pendingActivity) {
      try {
        await fetch('/api/track-activity.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(activity)
        });
      } catch (error) {
        console.error('Failed to sync activity:', error);
      }
    }
    
    localStorage.removeItem('pendingActivity');
    console.log('Activity sync completed');
  } catch (error) {
    console.error('Activity sync failed:', error);
  }
}

// Push notification handling
self.addEventListener('push', (event) => {
  console.log('Service Worker: Push notification received');
  
  const options = {
    body: 'Check out our new AI-recommended products!',
    icon: '/assets/images/icon-192x192.png',
    badge: '/assets/images/badge-72x72.png',
    vibrate: [100, 50, 100],
    data: {
      dateOfArrival: Date.now(),
      primaryKey: 1
    },
    actions: [
      {
        action: 'explore',
        title: 'Explore Products',
        icon: '/assets/images/action-explore.png'
      },
      {
        action: 'close',
        title: 'Close',
        icon: '/assets/images/action-close.png'
      }
    ]
  };
  
  if (event.data) {
    const data = event.data.json();
    options.body = data.body || options.body;
    options.title = data.title || 'Smart Upsell SaaS';
  }
  
  event.waitUntil(
    self.registration.showNotification('Smart Upsell SaaS', options)
  );
});

// Handle notification clicks
self.addEventListener('notificationclick', (event) => {
  console.log('Service Worker: Notification clicked', event);
  
  event.notification.close();
  
  if (event.action === 'explore') {
    event.waitUntil(
      clients.openWindow('/products.php')
    );
  } else if (event.action === 'close') {
    // Just close the notification
    return;
  } else {
    // Default action - open the app
    event.waitUntil(
      clients.openWindow('/')
    );
  }
});

// Handle notification close
self.addEventListener('notificationclose', (event) => {
  console.log('Service Worker: Notification closed', event);
  
  // Track notification dismissal
  event.waitUntil(
    fetch('/api/track-activity.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        action_type: 'notification_dismissed',
        metadata: { notification_tag: event.notification.tag }
      })
    }).catch(() => {
      // Store for later sync if offline
      const pendingActivity = JSON.parse(localStorage.getItem('pendingActivity') || '[]');
      pendingActivity.push({
        action_type: 'notification_dismissed',
        metadata: { notification_tag: event.notification.tag },
        timestamp: Date.now()
      });
      localStorage.setItem('pendingActivity', JSON.stringify(pendingActivity));
    })
  );
});

// Message handling from main thread
self.addEventListener('message', (event) => {
  console.log('Service Worker: Message received', event.data);
  
  if (event.data && event.data.type === 'SKIP_WAITING') {
    self.skipWaiting();
  } else if (event.data && event.data.type === 'CACHE_URLS') {
    event.waitUntil(
      caches.open(DYNAMIC_CACHE)
        .then(cache => cache.addAll(event.data.urls))
    );
  }
});

// Periodic background sync (if supported)
self.addEventListener('periodicsync', (event) => {
  console.log('Service Worker: Periodic sync triggered', event.tag);
  
  if (event.tag === 'update-recommendations') {
    event.waitUntil(updateRecommendations());
  }
});

// Update recommendations in background
async function updateRecommendations() {
  try {
    const response = await fetch('/api/recommendations.php?background=1');
    if (response.ok) {
      const cache = await caches.open(DYNAMIC_CACHE);
      cache.put('/api/recommendations.php', response.clone());
      console.log('Recommendations updated in background');
    }
  } catch (error) {
    console.error('Failed to update recommendations:', error);
  }
}

console.log('Service Worker: Registered successfully');
