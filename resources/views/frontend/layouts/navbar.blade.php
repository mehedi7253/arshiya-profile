<!-- Top Utility Bar -->
<div style="background: var(--navy);" class="text-white py-2 small">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-3">
            <span><i class="bi bi-telephone-fill text-info me-1"></i> {{ $setting->phone ?? '01632652745' }}</span>
            <span class="d-none d-md-inline"><i class="bi bi-envelope-fill text-info me-1"></i> {{ $setting->email ?? 'arshiyatechnology@gmail.com' }}</span>
        </div>
        <div class="d-flex align-items-center gap-3">
            <a href="{{ $setting->daraz_url ?? '#' }}" target="_blank" class="text-warning text-decoration-none fw-semibold">
                <i class="bi bi-bag-check-fill me-1"></i> Shop on Daraz
            </a>
            <a href="{{ $setting->facebook_url ?? '#' }}" target="_blank" class="text-white text-decoration-none">
                <i class="bi bi-facebook"></i>
            </a>
            <a href="{{ route('admin.dashboard') }}" class="badge bg-info text-dark text-decoration-none">
                <i class="bi bi-shield-lock me-1"></i> Admin Panel
            </a>
        </div>
    </div>
</div>

<!-- Sticky Main Navbar -->
<nav class="navbar navbar-expand-lg bg-white sticky-top shadow-sm py-3">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
            @if(!empty($setting->logo))
                <img src="{{ asset($setting->logo) }}" alt="{{ $setting->company_name }}" height="44">
            @else
                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white" style="width:42px;height:42px;background:var(--cyan);">AT</div>
                <div>
                    <span class="fw-bold d-block lh-1" style="color:var(--navy);font-size:1.2rem;">{{ $setting->company_name ?? 'Arshiya Technology' }}</span>
                    <small class="text-muted" style="font-size:0.75rem;">{{ $setting->tagline ?? 'The Click of Confidence' }}</small>
                </div>
            @endif
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav mx-auto fw-medium gap-lg-2">
                <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#about">About Us</a></li>
                <li class="nav-item"><a class="nav-link" href="#mission-vision">Mission & Vision</a></li>
                <li class="nav-item"><a class="nav-link" href="#products">Toners & IT Gear</a></li>
                <li class="nav-item"><a class="nav-link" href="#clients">Corporate Clients</a></li>
                <li class="nav-item"><a class="nav-link" href="#reviews">Reviews</a></li>
            </ul>

            <button class="btn btn-brand position-relative px-3" data-bs-toggle="offcanvas" data-bs-target="#rfqDrawer">
                <i class="bi bi-file-earmark-text me-1"></i> RFQ Quote
                <span id="rfqBadge" class="badge bg-danger rounded-pill ms-1">0</span>
            </button>
        </div>
    </div>
</nav>
