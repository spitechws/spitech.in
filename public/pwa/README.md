# PWA (Progressive Web App) Files for SpiTech Website

This folder contains all PWA-related files that make the website feel like a native mobile app.

## Files Structure

```
pwa/
├── manifest.json          # App configuration (name, icons, colors)
├── service-worker.js      # Offline caching and performance
├── pwa-mobile.css        # Mobile-specific app-like styles
└── icons/                # App icons (to be added)
    ├── icon-192.png     # 192x192 pixels
    └── icon-512.png     # 512x512 pixels
```

## Features

### 1. Manifest.json
- Defines app name: "SpiTech Web Services"
- Short name: "SpiTech" (for home screen)
- Theme color: #0066cc
- Display mode: standalone (full-screen app feel)
- Icons for home screen

### 2. Service Worker
- Caches important CSS and JS files
- Enables offline functionality
- Faster page loads from cache
- Automatic cache updates

### 3. PWA Mobile CSS
- Touch-friendly interactions
- No tap highlight (cleaner look)
- Smooth scrolling
- Full viewport height support
- iPhone notch support
- Hide scrollbars for app-like feel

## How to Update Icons

1. Create two PNG images:
   - `icon-192.png` (192x192 pixels)
   - `icon-512.png` (512x512 pixels)

2. Place them in `pwa/icons/` folder

3. Update paths in `manifest.json` if needed

## Testing PWA

### Chrome DevTools:
1. Open website in Chrome
2. Press F12 (DevTools)
3. Go to "Application" tab
4. Check "Manifest" section
5. Test "Add to Home Screen"

### Real Device:
1. Open website on mobile
2. Tap browser menu (⋮ or ⚙️)
3. Select "Add to Home Screen"
4. App icon will appear on home screen
5. Open from home screen for full-screen experience

## Future Enhancements

- [ ] Push notifications
- [ ] Background sync
- [ ] More aggressive caching strategies
- [ ] Install prompt customization
- [ ] Share target API

## Notes

- All PWA features only activate on mobile devices (< 768px width)
- Desktop users see normal website behavior
- HTTPS required for production (service workers need secure context)
- Cache version controlled via CACHE_NAME constant
