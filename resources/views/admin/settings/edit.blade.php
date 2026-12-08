@extends('admin.layouts.app')

@section('content')
<h4 class="fw-bold mb-4">Company Profile, Mission & Vision Settings</h4>
<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="card border-0 shadow-sm p-4">
    @csrf @method('PUT')
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label fw-semibold">Company Name</label>
            <input type="text" name="company_name" class="form-control" value="{{ $setting->company_name }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold">Tagline</label>
            <input type="text" name="tagline" class="form-control" value="{{ $setting->tagline }}">
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold">Phone</label>
            <input type="text" name="phone" class="form-control" value="{{ $setting->phone }}" required>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold">Email</label>
            <input type="email" name="email" class="form-control" value="{{ $setting->email }}" required>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold">Company Logo</label>
            <input type="file" name="logo" class="form-control">
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold">Our Mission</label>
            <textarea name="mission" class="form-control" rows="3" required>{{ $setting->mission }}</textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold">Our Vision</label>
            <textarea name="vision" class="form-control" rows="3" required>{{ $setting->vision }}</textarea>
        </div>
        <div class="col-12">
            <label class="form-label fw-semibold">About Us Description</label>
            <textarea name="about_description" class="form-control" rows="3">{{ $setting->about_description }}</textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold">Daraz Store URL</label>
            <input type="url" name="daraz_url" class="form-control" value="{{ $setting->daraz_url }}">
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold">Facebook Page URL</label>
            <input type="url" name="facebook_url" class="form-control" value="{{ $setting->facebook_url }}">
        </div>
        <div class="col-12">
            <button class="btn btn-info fw-bold px-4">Save Changes</button>
        </div>
    </div>
</form>
@endsection
