<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    {{-- PWA Meta Tags --}}
    <meta name="theme-color" content="#0066cc">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="SpiTech">
    <link rel="manifest" href="{{ asset('pwa/manifest.json') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/img/favicons/favicon.png') }}">
    
    {{-- SEO Meta Tags --}}
    <title>@yield('title', 'Spitech Web Services - IT Solutions, Software Development & Digital Marketing Company in Bilaspur')</title>
    <meta name="author" content="Spitech Web Services Pvt. Ltd.">
    <meta name="description" content="@yield('description', 'Spitech Web Services - Leading Software Product & IT Solution Provider in Bilaspur, Chhattisgarh. Expert in Web Development, App Development, Digital Marketing, SEO, Business Intelligence, Data Warehousing & Enterprise Solutions.')">
    <meta name="keywords" content="@yield('keywords', 'Spitech Web Services, IT Solutions Bilaspur, Software Development Chhattisgarh, Web Development Company, Digital Marketing Agency, SEO Services, App Development, Business Intelligence, Data Warehousing, Enterprise Software Solutions, E-commerce Development, WordPress Development, Laravel Development')">
    <meta name="robots" content="index, follow">
    <meta name="language" content="English">
    <meta name="revisit-after" content="7 days">
    <meta name="rating" content="general">
    <meta name="distribution" content="global">
    
    {{-- Open Graph Meta Tags --}}
    <meta property="og:title" content="Spitech Web Services - IT Solutions & Software Development Company">
    <meta property="og:description" content="Complete range of Software Services & Solutions including Web Development, App Development, Digital Marketing & Enterprise Solutions">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://spitech.in/">
    <meta property="og:image" content="{{ asset('assets/img/spitech/logo.png') }}">
    
    {{-- Twitter Card Meta Tags --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Spitech Web Services - IT Solutions & Software Development">
    <meta name="twitter:description" content="Leading IT Solution Provider specializing in Web Development, App Development & Digital Marketing">
    <meta name="twitter:image" content="{{ asset('assets/img/spitech/logo.png') }}">
    
    {{-- Favicons --}}
    <link rel="icon" href="{{ asset('assets/img/favicons/favicon-192x192.png') }}" type="image/png" sizes="192x192">
    <link rel="icon" href="{{ asset('assets/img/favicons/favicon-512x512.png') }}" type="image/png" sizes="512x512">
    <link rel="shortcut icon" href="{{ asset('assets/img/favicons/favicon.ico') }}" type="image/x-icon">
    <link rel="apple-touch-icon" href="{{ asset('assets/img/favicons/favicon-180x180.png') }}">
    
    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Unbounded:wght@200..900&display=swap" rel="stylesheet">
    
    {{-- CSS Files --}}
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/slick.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/nice-select.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/animate.min.css') }}">
    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    {{-- Mobile Styles --}}
    <link rel="stylesheet" href="{{ asset('assets/css/mobile.css') }}">
    <link rel="stylesheet" href="{{ asset('pwa/pwa-mobile.css') }}">
    
    @stack('styles')
</head>

<body>
    
    {{-- Header --}}
    @include('frontend.partials.header')
    
    {{-- Main Content --}}
    <main class="main-content">
        @yield('content')
    </main>
    
    {{-- Footer --}}
    @include('frontend.partials.footer')
    
    {{-- JS Files --}}
    <script src="{{ asset('assets/js/vendor/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/slick.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.nice-select.min.js') }}"></script>
    <script src="{{ asset('assets/js/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('assets/js/gsap.min.js') }}"></script>
    <script src="{{ asset('assets/js/ScrollTrigger.min.js') }}"></script>
    <script src="{{ asset('assets/js/gsap-scroll-to-plugin.js') }}"></script>
    <script src="{{ asset('assets/js/SplitText.js') }}"></script>
    <script src="{{ asset('assets/js/lenis.min.js') }}"></script>
    <script src="{{ asset('assets/js/wow.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    
    {{-- PWA Service Worker Registration --}}
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/pwa/service-worker.js')
                    .then(registration => {
                        console.log('ServiceWorker registration successful:', registration.scope);
                    })
                    .catch(err => {
                        console.log('ServiceWorker registration failed:', err);
                    });
            });
        }
        
        // Prevent zoom on double tap (app-like behavior)
        document.addEventListener('dblclick', function(event) {
            event.preventDefault();
        }, { passive: false });
        
        // Disable pull-to-refresh (app-like behavior)
        document.addEventListener('scroll', function(e) {
            if (window.scrollY === 0) {
                document.body.style.overflow = 'auto';
            }
        }, { passive: true });
    </script>
    
    @stack('scripts')
    
</body>
</html>
