<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arshiya Technology — Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #F1F5F9; }
        .sidebar { min-height: 100vh; background: #0B132B; color: #fff; }
        .sidebar .nav-link { color: #94A3B8; border-radius: 8px; margin-bottom: 4px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #38B6C9; color: #0B132B; font-weight: 600; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <aside class="col-md-3 col-lg-2 sidebar p-3">
            <h5 class="fw-bold text-info border-bottom border-secondary pb-3 mb-3">Arshiya CMS</h5>
            <ul class="nav flex-column">
                <li class="nav-item"><a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a></li>
                <li class="nav-item"><a href="{{ route('admin.rfq.index') }}" class="nav-link {{ request()->routeIs('admin.rfq.*') ? 'active' : '' }}"><i class="bi bi-file-earmark-text me-2"></i> RFQ Quotes</a></li>
                <li class="nav-item"><a href="{{ route('admin.banners.index') }}" class="nav-link {{ request()->routeIs('admin.banners.*') ? 'active' : '' }}"><i class="bi bi-images me-2"></i> Hero Banners</a></li>
                <li class="nav-item"><a href="{{ route('admin.products.index') }}" class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}"><i class="bi bi-printer me-2"></i> Products</a></li>
                <li class="nav-item"><a href="{{ route('admin.clients.index') }}" class="nav-link {{ request()->routeIs('admin.clients.*') ? 'active' : '' }}"><i class="bi bi-building me-2"></i> Corporate Clients</a></li>
                <li class="nav-item"><a href="{{ route('admin.reviews.index') }}" class="nav-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}"><i class="bi bi-star me-2"></i> Reviews</a></li>
                <li class="nav-item"><a href="{{ route('admin.settings.edit') }}" class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}"><i class="bi bi-gear me-2"></i> Mission & Settings</a></li>
                <li class="nav-item mt-3"><a href="{{ route('home') }}" target="_blank" class="nav-link border border-info text-info text-center">Visit Live Site</a></li>
            </ul>
        </aside>
        <main class="col-md-9 col-lg-10 p-4">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
