@extends('admin.layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Global Website Settings</h4>
        <small class="text-muted">Manage Logo, Favicon, Company Info, About Us, SEO Meta & SMTP Email</small>
    </div>
</div>

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<!-- Navigation Tabs -->
<ul class="nav nav-pills bg-white p-2 rounded-4 shadow-sm mb-4 gap-2" id="settingsTab" role="tablist">
    <li class="nav-item">
        <button class="nav-link active fw-semibold" data-bs-toggle="pill" data-bs-target="#tabCompany" type="button">
            <i class="bi bi-building me-1"></i> Company, Logo & Favicon
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link fw-semibold" data-bs-toggle="pill" data-bs-target="#tabAbout" type="button">
            <i class="bi bi-bullseye me-1"></i> About, Mission & Vision
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link fw-semibold" data-bs-toggle="pill" data-bs-target="#tabSeo" type="button">
            <i class="bi bi-search me-1"></i> SEO Meta Data
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link fw-semibold" data-bs-toggle="pill" data-bs-target="#tabMail" type="button">
            <i class="bi bi-envelope-at me-1"></i> SMTP Email Settings
        </button>
    </li>
</ul>

<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="tab-content">
        <!-- TAB 1: COMPANY INFO, LOGO & FAVICON -->
        <div class="tab-pane fade show active" id="tabCompany">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold mb-3 border-bottom pb-2">Branding & Contact Details</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Company Name *</label>
                        <input type="text" name="company_name" class="form-control" value="{{ $setting->company_name }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tagline / Slogan</label>
                        <input type="text" name="tagline" class="form-control" value="{{ $setting->tagline }}">
                    </div>

                    <!-- Logo Upload + Preview -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Website Logo (PNG/SVG/WEBP)</label>
                        <input type="file" name="logo" class="form-control" accept="image/*">
                        @if($setting->logo)
                            <div class="mt-2 p-2 bg-light rounded border d-inline-block">
                                <img src="{{ asset($setting->logo) }}" height="42" alt="Current Logo">
                            </div>
                        @endif
                    </div>

                    <!-- Favicon Upload + Preview -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Browser Favicon (32x32 or 64x64 PNG/ICO)</label>
                        <input type="file" name="favicon" class="form-control" accept="image/*">
                        @if($setting->favicon)
                            <div class="mt-2 p-2 bg-light rounded border d-inline-block">
                                <img src="{{ asset($setting->favicon) }}" height="32" width="32" alt="Current Favicon">
                            </div>
                        @endif
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Phone Number *</label>
                        <input type="text" name="phone" class="form-control" value="{{ $setting->phone }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">WhatsApp Number (with 88)</label>
                        <input type="text" name="whatsapp" class="form-control" value="{{ $setting->whatsapp }}" placeholder="8801632652745">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Official Contact Email *</label>
                        <input type="email" name="email" class="form-control" value="{{ $setting->email }}" required>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Office Address</label>
                        <input type="text" name="address" class="form-control" value="{{ $setting->address }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Facebook Page URL</label>
                        <input type="url" name="facebook_url" class="form-control" value="{{ $setting->facebook_url }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Daraz Online Store URL</label>
                        <input type="url" name="daraz_url" class="form-control" value="{{ $setting->daraz_url }}">
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 2: ABOUT, MISSION & VISION -->
        <div class="tab-pane fade" id="tabAbout">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold mb-3 border-bottom pb-2">About Us, Mission & Vision</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Our Mission *</label>
                        <textarea name="mission" class="form-control" rows="4" required>{{ $setting->mission }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Our Vision *</label>
                        <textarea name="vision" class="form-control" rows="4" required>{{ $setting->vision }}</textarea>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">About Section Headline</label>
                        <input type="text" name="about_title" class="form-control" value="{{ $setting->about_title }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">About Section Image</label>
                        <input type="file" name="about_image" class="form-control" accept="image/*">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">About Us Description</label>
                        <textarea name="about_description" class="form-control" rows="4">{{ $setting->about_description }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 3: SEO META DATA -->
        <div class="tab-pane fade" id="tabSeo">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold mb-3 border-bottom pb-2">Search Engine Optimization (SEO)</h5>
                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Meta Title (Browser Tab & Google Title)</label>
                        <input type="text" name="meta_title" class="form-control" value="{{ $setting->meta_title ?? 'Arshiya Technology — Genuine Laser Toners & IT Accessories in Bangladesh' }}">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Meta Description (Max 160 Characters Recommended)</label>
                        <textarea name="meta_description" class="form-control" rows="3">{{ $setting->meta_description ?? 'Arshiya Technology supplies genuine HP, Canon, Brother and high-yield ASTA laser toner cartridges, printers, and corporate IT accessories across Bangladesh.' }}</textarea>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Meta Keywords (Comma Separated)</label>
                        <input type="text" name="meta_keywords" class="form-control" value="{{ $setting->meta_keywords ?? 'Arshiya Technology, ASTA Toner Bangladesh, Laser Toner Cartridge Dhaka, HP Toner, IT Accessories' }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Social Share / OG Banner Image</label>
                        <input type="file" name="og_image" class="form-control" accept="image/*">
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 4: SMTP EMAIL SETTINGS -->
        <div class="tab-pane fade" id="tabMail">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold mb-1">SMTP Mail Server Configuration</h5>
                <p class="small text-muted border-bottom pb-3">Configure Gmail App Password or cPanel Webmail SMTP to receive RFQ quotation alerts via email.</p>

                <div class="row g-3">
                    <div class="col-md-5">
                        <label class="form-label fw-semibold">SMTP Host</label>
                        <input type="text" name="mail_host" class="form-control" value="{{ $setting->mail_host }}" placeholder="smtp.gmail.com or mail.yourdomain.com">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">SMTP Port</label>
                        <input type="text" name="mail_port" class="form-control" value="{{ $setting->mail_port ?? '587' }}" placeholder="587 or 465">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Encryption</label>
                        <select name="mail_encryption" class="form-select">
                            <option value="tls" {{ ($setting->mail_encryption ?? '') == 'tls' ? 'selected' : '' }}>TLS (Port 587)</option>
                            <option value="ssl" {{ ($setting->mail_encryption ?? '') == 'ssl' ? 'selected' : '' }}>SSL (Port 465)</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">SMTP Username (Email)</label>
                        <input type="text" name="mail_username" class="form-control" value="{{ $setting->mail_username }}" placeholder="arshiyatechnology@gmail.com">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">SMTP Password / App Password</label>
                        <input type="password" name="mail_password" class="form-control" placeholder="{{ $setting->mail_password ? '•••••••••••• (Saved - leave blank to keep)' : 'Enter SMTP password' }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Mail From Address</label>
                        <input type="email" name="mail_from_address" class="form-control" value="{{ $setting->mail_from_address }}" placeholder="noreply@arshiyatechnology.com">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Mail From Name</label>
                        <input type="text" name="mail_from_name" class="form-control" value="{{ $setting->mail_from_name ?? 'Arshiya Technology' }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Admin RFQ Notification Receiver Email</label>
                        <input type="email" name="admin_notify_email" class="form-control" value="{{ $setting->admin_notify_email ?? $setting->email }}">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4 d-flex justify-content-end">
        <button type="submit" class="btn btn-info fw-bold px-5 py-2 shadow-sm">
            <i class="bi bi-check-circle me-1"></i> Save All Settings
        </button>
    </div>
</form>

<!-- Separate Test Email Box -->
<div class="card border-0 shadow-sm rounded-4 p-4 mt-4">
    <h6 class="fw-bold mb-2"><i class="bi bi-send-check text-info me-1"></i> Test SMTP Email Configuration</h6>
    <form action="{{ route('admin.settings.test_mail') }}" method="POST" class="row g-2 align-items-center">
        @csrf
        <div class="col-md-5">
            <input type="email" name="test_email" class="form-control" placeholder="Enter receiver email to test..." required>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-dark">Send Test Email</button>
        </div>
    </form>
</div>
@endsection
