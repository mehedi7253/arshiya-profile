@extends('frontend.layouts.app')

@section('content')

<!-- 1. DYNAMIC HERO BANNER SLIDER -->
<section id="home" class="bg-white border-bottom">
    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4500">
        <div class="carousel-indicators">
            @foreach($banners as $index => $banner)
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $index }}" class="{{ $index === 0 ? 'active' : '' }}"></button>
            @endforeach
        </div>
        <div class="carousel-inner">
            @forelse($banners as $index => $banner)
                <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                    <div class="hero-slide-frame">
                        <img src="{{ asset($banner->image) }}" alt="{{ $banner->title }}">
                    </div>
                </div>
            @empty
                <div class="carousel-item active py-5 text-center">
                    <h2>Welcome to {{ $setting->company_name ?? 'Arshiya Technology' }}</h2>
                </div>
            @endforelse
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon bg-dark rounded-circle p-3"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon bg-dark rounded-circle p-3"></span>
        </button>
    </div>

    <!-- Quick Action Bar -->
    <div class="container py-3">
        <div class="bg-light rounded-4 p-3 d-flex flex-wrap justify-content-between align-items-center gap-3 border">
            <div>
                <span class="badge bg-info text-dark me-2">Authorized Distributor</span>
                <span class="fw-semibold text-dark">Genuine & High-Yield ASTA Laser Toners, Cartridges & Corporate IT Accessories</span>
            </div>
            <div class="d-flex gap-2">
                <a href="#products" class="btn btn-brand btn-sm px-3 py-2">Browse Catalog</a>
                <button class="btn btn-outline-dark btn-sm px-3 py-2" data-bs-toggle="offcanvas" data-bs-target="#rfqDrawer">Request Bulk Quote</button>
            </div>
        </div>
    </div>
</section>

<!-- 2. DYNAMIC PARTNER & CLIENT LOGO MARQUEE -->
<section class="marquee-wrapper py-3">
    <div class="marquee-track align-items-center">
        @for($loopCount = 0; $loopCount < 2; $loopCount++)
            @foreach($clients as $client)
                <div class="d-inline-flex align-items-center gap-2 mx-4 px-3 py-1 bg-light rounded-pill border">
                    <img src="{{ asset($client->logo) }}" alt="{{ $client->name }}" height="30" style="object-fit:contain;">
                    <span class="fw-semibold small text-secondary">{{ $client->name }}</span>
                </div>
            @endforeach
        @endfor
    </div>
</section>

<!-- 3. DYNAMIC MISSION & VISION -->
<section id="mission-vision" class="py-5" style="background: var(--off-white);">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge bg-info-subtle text-info-emphasis px-3 py-2 rounded-pill mb-2">OUR PURPOSE</span>
            <h2 class="fw-bold">Mission & Vision</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100 p-4 rounded-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="p-3 rounded-3 text-white" style="background: var(--navy);">
                            <i class="bi bi-bullseye fs-4 text-info"></i>
                        </div>
                        <h4 class="fw-bold mb-0">Our Mission</h4>
                    </div>
                    <p class="text-secondary fs-6 lh-lg mb-0">
                        {{ $setting->mission ?? 'The Click of Confidence Customer reliability is our main assets. We want make our Customer happy with confidence.' }}
                    </p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100 p-4 rounded-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="p-3 rounded-3 text-white" style="background: var(--cyan-dark);">
                            <i class="bi bi-eye fs-4"></i>
                        </div>
                        <h4 class="fw-bold mb-0">Our Vision</h4>
                    </div>
                    <p class="text-secondary fs-6 lh-lg mb-0">
                        {{ $setting->vision ?? 'To achieve customer satisfaction, confidence by providing premium quality products and professional service on time in the most cost effective and environment friendly manner.' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 4. DYNAMIC ABOUT US -->
<section id="about" class="py-5 bg-white">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <img src="{{ !empty($setting->about_image) ? asset($setting->about_image) : asset('uploads/banners/66207046.webp') }}"
                     alt="About Arshiya Technology" class="img-fluid rounded-4 shadow">
            </div>
            <div class="col-lg-6">
                <span class="badge bg-info-subtle text-info-emphasis px-3 py-2 rounded-pill mb-2">ABOUT US</span>
                <h2 class="fw-bold mb-3">{{ $setting->about_title ?? 'Your Trusted Partner for Genuine & Compatible Printing Solutions' }}</h2>
                <p class="text-secondary lh-lg mb-4">
                    {{ $setting->about_description }}
                </p>
                <div class="row g-3">
                    <div class="col-6">
                        <div class="p-3 bg-light rounded-3 border-start border-4 border-info">
                            <h4 class="fw-bold mb-0">100%</h4>
                            <small class="text-muted">Genuine & Tested Toners</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-light rounded-3 border-start border-4 border-dark">
                            <h4 class="fw-bold mb-0">24/7</h4>
                            <small class="text-muted">Corporate B2B Support</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 5. DYNAMIC TONER & IT ACCESSORIES CATALOG -->
<section id="products" class="py-5" style="background: var(--off-white);">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-3">
            <div>
                <span class="badge bg-info-subtle text-info-emphasis px-3 py-2 rounded-pill mb-2">E-COMMERCE & B2B CATALOG</span>
                <h2 class="fw-bold mb-0">Toners, Cartridges & IT Accessories</h2>
            </div>
            <!-- Category Filter Buttons -->
            <div class="btn-group" role="group">
                <button class="btn btn-dark active filter-btn" data-filter="all">All</button>
                <button class="btn btn-outline-dark filter-btn" data-filter="toner">Laser Toners</button>
                <button class="btn btn-outline-dark filter-btn" data-filter="accessories">IT Accessories</button>
                <button class="btn btn-outline-dark filter-btn" data-filter="networking">Networking</button>
            </div>
        </div>

        <div class="row g-4" id="productGrid">
            @foreach($products as $product)
                <div class="col-sm-6 col-lg-3 product-item" data-category="{{ $product->category }}">
                    <div class="product-card h-100 p-3 d-flex flex-column">
                        <div class="bg-light rounded-3 p-3 text-center mb-3" style="height:170px;">
                            <img src="{{ $product->image ? asset($product->image) : 'https://placehold.co/300x200?text='.$product->sku }}"
                                 alt="{{ $product->name }}" class="img-fluid h-100" style="object-fit:contain;">
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="badge bg-secondary">{{ $product->brand }}</span>
                            <small class="text-muted fw-semibold">{{ $product->sku }}</small>
                        </div>
                        <h6 class="fw-bold mt-1">{{ $product->name }}</h6>
                        <p class="small text-muted mb-2">{{ $product->compatibility }}</p>
                        @if($product->yield_or_spec)
                            <span class="badge bg-info-subtle text-dark mb-3 align-self-start">{{ $product->yield_or_spec }}</span>
                        @endif
                        <button class="btn btn-brand btn-sm w-100 mt-auto add-rfq-btn"
                                data-sku="{{ $product->sku }}"
                                data-name="{{ $product->name }}">
                            <i class="bi bi-plus-circle me-1"></i> Add to RFQ Quote
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- 6. DYNAMIC CORPORATE CLIENTS -->
<section id="clients" class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge bg-info-subtle text-info-emphasis px-3 py-2 rounded-pill mb-2">TRUSTED BY LEADERS</span>
            <h2 class="fw-bold">Our Corporate Clients & Partners</h2>
        </div>
        <div class="row g-4 justify-content-center">
            @foreach($clients as $client)
                <div class="col-6 col-md-4 col-lg">
                    <div class="client-card">
                        <div class="client-logo-box">
                            <img src="{{ asset($client->logo) }}" alt="{{ $client->name }}">
                        </div>
                        <h6 class="fw-bold mb-1">{{ $client->name }}</h6>
                        <small class="text-muted d-block">{{ $client->sector }}</small>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- 7. DYNAMIC CLIENT REVIEWS -->
<section id="reviews" class="py-5" style="background: var(--off-white);">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge bg-info-subtle text-info-emphasis px-3 py-2 rounded-pill mb-2">TESTIMONIALS</span>
            <h2 class="fw-bold">What Our Corporate Clients Say</h2>
        </div>
        <div class="row g-4">
            @foreach($reviews as $review)
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm h-100 p-4 rounded-4">
                        <div class="text-warning mb-2">
                            @for($i = 0; $i < $review->rating; $i++)
                                <i class="bi bi-star-fill"></i>
                            @endfor
                        </div>
                        <p class="text-secondary fst-italic mb-4">"{{ $review->review_text }}"</p>
                        <div class="d-flex align-items-center gap-3 mt-auto">
                            <img src="{{ $review->avatar ? asset($review->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($review->client_name).'&background=38B6C9&color=0B132B' }}"
                                 class="rounded-circle" width="48" height="48" style="object-fit:cover;">
                            <div>
                                <h6 class="fw-bold mb-0">{{ $review->client_name }}</h6>
                                <small class="text-muted">{{ $review->designation }}, {{ $review->company_name }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@endsection
