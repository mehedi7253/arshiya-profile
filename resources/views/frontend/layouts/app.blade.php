<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Dynamic SEO Meta Tags -->
    <title>{{ $setting->meta_title ?: ($setting->company_name . ' — ' . $setting->tagline) }}</title>
    <meta name="description" content="{{ $setting->meta_description }}">
    <meta name="keywords" content="{{ $setting->meta_keywords }}">

    <!-- Open Graph / Social Share Meta -->
    <meta property="og:title" content="{{ $setting->meta_title ?: $setting->company_name }}">
    <meta property="og:description" content="{{ $setting->meta_description }}">
    @if(!empty($setting->og_image))
        <meta property="og:image" content="{{ asset($setting->og_image) }}">
    @endif

    <!-- Dynamic Favicon -->
    @if(!empty($setting->favicon))
        <link rel="icon" type="image/png" href="{{ asset($setting->favicon) }}">
    @endif
    <!-- Google Fonts & Bootstrap 5 -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --navy: #0B132B;
            --cyan: #38B6C9;
            --cyan-dark: #0E9AA7;
            --off-white: #F8FAFC;
        }
        body { font-family: 'Inter', sans-serif; color: #1E293B; scroll-behavior: smooth; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Plus Jakarta Sans', sans-serif; }
        .btn-brand { background: var(--cyan); color: var(--navy); font-weight: 700; border: none; }
        .btn-brand:hover { background: var(--cyan-dark); color: #fff; }

        /* Full Artwork Responsive Hero Banner */
        .hero-slide-frame { background: #ffffff; display: flex; align-items: center; justify-content: center; }
        .hero-slide-frame img { width: 100%; max-height: 520px; object-fit: contain; }

        /* Infinite Marquee */
        .marquee-wrapper { overflow: hidden; white-space: nowrap; background: #fff; border-top: 1px solid #E2E8F0; border-bottom: 1px solid #E2E8F0; }
        .marquee-track { display: inline-flex; animation: marqueeScroll 28s linear infinite; }
        .marquee-track:hover { animation-play-state: paused; }
        @keyframes marqueeScroll { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }

        /* Client Logo Cards */
        .client-card { background: #fff; border: 1px solid #E2E8F0; border-radius: 14px; padding: 20px; text-align: center; transition: .3s; height: 100%; }
        .client-card:hover { transform: translateY(-5px); box-shadow: 0 12px 24px rgba(11,19,43,.08); border-color: var(--cyan); }
        .client-logo-box { height: 75px; display: flex; align-items: center; justify-content: center; margin-bottom: 12px; }
        .client-logo-box img { max-height: 68px; max-width: 100%; object-fit: contain; }

        /* Product Cards */
        .product-card { border: 1px solid #E2E8F0; border-radius: 14px; transition: .3s; background: #fff; }
        .product-card:hover { transform: translateY(-4px); box-shadow: 0 10px 25px rgba(0,0,0,.07); border-color: var(--cyan); }
    </style>
    @stack('styles')
</head>
<body>

    @include('frontend.layouts.navbar')

    <main>
        @yield('content')
    </main>

    @include('frontend.layouts.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
