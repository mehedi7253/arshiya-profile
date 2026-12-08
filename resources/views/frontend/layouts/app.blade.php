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
    <link href="{{ asset('style/style.css') }}" rel="stylesheet">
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
