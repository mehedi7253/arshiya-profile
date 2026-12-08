<!-- Compact Top Utility Bar -->
<div style="background: var(--navy);" class="text-white py-1 small">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-3" style="font-size: 0.8rem;">
            <a href="tel:{{ $setting->phone ?? '01632652745' }}" class="text-white text-decoration-none">
                <i class="bi bi-telephone-fill text-info me-1"></i>{{ $setting->phone ?? '01632652745' }}
            </a>
            <span class="d-none d-md-inline text-light opacity-75">
                <i class="bi bi-envelope-fill text-info me-1"></i>{{ $setting->email ?? 'arshiyatechnology@gmail.com' }}
            </span>
        </div>

        <div class="d-flex align-items-center gap-2 gap-sm-3" style="font-size: 0.8rem;">
            <a href="{{ $setting->daraz_url ?? '#products' }}" target="_blank" class="text-warning text-decoration-none fw-semibold">
                <i class="bi bi-bag-check-fill me-1"></i>Shop Now
            </a>
            <a href="{{ $setting->facebook_url ?? '#' }}" target="_blank" class="text-white text-decoration-none" aria-label="Facebook">
                <i class="bi bi-facebook"></i>
            </a>
            <a href="{{ route('admin.dashboard') }}" class="badge bg-info text-dark text-decoration-none py-1 px-2">
                <i class="bi bi-shield-lock me-1"></i>Admin
            </a>
        </div>
    </div>
</div>

<!-- Slim & Single-Line Responsive Navbar -->
<nav class="navbar navbar-expand-lg bg-white sticky-top shadow-sm py-2">
    <div class="container">
        <!-- Compact Logo -->
        <a class="navbar-brand d-flex align-items-center gap-2 py-0 me-2" href="{{ route('home') }}">
            @if(!empty($setting->logo))
                <img src="{{ asset($setting->logo) }}" alt="{{ $setting->company_name }}" style="height: 36px; width: auto; object-fit: contain;">
            @else
                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white" style="width:34px;height:34px;background:var(--cyan);font-size:0.85rem;">AT</div>
                <div>
                    <span class="fw-bold d-block lh-1" style="color:var(--navy);font-size:1.05rem;">{{ $setting->company_name ?? 'Arshiya Technology' }}</span>
                    <small class="text-muted d-none d-sm-block" style="font-size:0.68rem;">{{ $setting->tagline ?? 'The Click of Confidence' }}</small>
                </div>
            @endif
        </a>

        <!-- Mobile Right Controls (Compact RFQ Button + Hamburger Toggler) -->
        <div class="d-flex align-items-center gap-2 order-lg-3">
            <button class="btn btn-brand btn-sm px-2 px-sm-3 py-1 d-inline-flex align-items-center gap-1 text-nowrap"
                    style="font-size: 0.84rem;"
                    data-bs-toggle="offcanvas" data-bs-target="#rfqDrawer">
                <i class="bi bi-file-earmark-text"></i>
                <span>RFQ Quote</span>
                <span id="rfqBadge" class="badge bg-danger rounded-pill">0</span>
            </button>

            <button class="navbar-toggler border-0 shadow-none p-1" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon" style="width: 1.35em; height: 1.35em;"></span>
            </button>
        </div>

        <!-- Single-Line Navigation Links -->
        <div class="collapse navbar-collapse order-lg-2" id="mainNav">
            <ul class="navbar-nav mx-auto fw-medium gap-lg-1 mt-2 mt-lg-0" style="font-size: 0.9rem;">
                <li class="nav-item"><a class="nav-link px-2 text-nowrap" href="#home">Home</a></li>
                <li class="nav-item"><a class="nav-link px-2 text-nowrap" href="#about">About Us</a></li>
                <li class="nav-item"><a class="nav-link px-2 text-nowrap" href="#mission-vision">Mission & Vision</a></li>
                <li class="nav-item"><a class="nav-link px-2 text-nowrap" href="#products">Products</a></li>
                <li class="nav-item"><a class="nav-link px-2 text-nowrap" href="#clients">Clients</a></li>
                <li class="nav-item"><a class="nav-link px-2 text-nowrap" href="#reviews">Reviews</a></li>
            </ul>
        </div>
    </div>
</nav>

<script>
    // মোবাইলে কোনো মেনু লিংকে ক্লিক করলে যেন মেনুটি অটোমেটিক বন্ধ হয়ে যায়
    document.querySelectorAll('#mainNav .nav-link').forEach(link => {
        link.addEventListener('click', () => {
            const navCollapse = document.getElementById('mainNav');
            if (navCollapse.classList.contains('show')) {
                bootstrap.Collapse.getInstance(navCollapse)?.hide();
            }
        });
    });
</script>
