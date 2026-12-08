@extends('admin.layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Hero Slider Banners</h4>
    <button class="btn btn-info fw-bold" data-bs-toggle="modal" data-bs-target="#addBannerModal">
        <i class="bi bi-plus-circle me-1"></i> Add New Banner
    </button>
</div>

<div class="row g-4">
    @foreach($banners as $banner)
    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <img src="{{ asset($banner->image) }}" class="w-100 bg-white" style="height: 190px; object-fit: contain;" alt="{{ $banner->title }}">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <span class="badge bg-dark me-1">Order: {{ $banner->sort_order }}</span>
                    <span class="badge {{ $banner->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $banner->is_active ? 'Active' : 'Hidden' }}</span>
                    <h6 class="fw-bold mt-2 mb-0">{{ $banner->title }}</h6>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editBannerModal{{ $banner->id }}">
                        <i class="bi bi-pencil-square"></i> Edit
                    </button>
                    <form action="{{ route('admin.banners.destroy', $banner->id) }}" method="POST" onsubmit="return confirm('Delete this banner?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Banner Modal -->
    <div class="modal fade" id="editBannerModal{{ $banner->id }}" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('admin.banners.update', $banner->id) }}" method="POST" enctype="multipart/form-data" class="modal-content">
                @csrf @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Edit Banner</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Banner Title *</label>
                        <input type="text" name="title" class="form-control" value="{{ $banner->title }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control" value="{{ $banner->sort_order }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Change Banner Image (Optional)</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="activeBanner{{ $banner->id }}" {{ $banner->is_active ? 'checked' : '' }}>
                        <label class="form-check-label" for="activeBanner{{ $banner->id }}">Active on Homepage</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-info fw-bold">Update Banner</button>
                </div>
            </form>
        </div>
    </div>
    @endforeach
</div>

<!-- Add Banner Modal -->
<div class="modal fade" id="addBannerModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Upload Hero Banner</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Banner Title *</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="1">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Banner Image *</label>
                    <input type="file" name="image" class="form-control" accept="image/*" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-info fw-bold">Save Banner</button>
            </div>
        </form>
    </div>
</div>
@endsection
