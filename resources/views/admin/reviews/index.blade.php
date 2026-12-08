@extends('admin.layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Client Reviews & Testimonials</h4>
    <button class="btn btn-info fw-bold" data-bs-toggle="modal" data-bs-target="#addReviewModal">
        <i class="bi bi-plus-circle me-1"></i> Add Client Review
    </button>
</div>

<div class="row g-4">
    @foreach($reviews as $review)
    <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div class="text-warning">
                    @for($i = 0; $i < $review->rating; $i++) <i class="bi bi-star-fill"></i> @endfor
                </div>
                <div class="d-flex gap-1">
                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editReviewModal{{ $review->id }}">
                        <i class="bi bi-pencil-square"></i>
                    </button>
                    <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST" onsubmit="return confirm('Delete this review?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            </div>
            <p class="small text-secondary fst-italic">"{{ $review->review_text }}"</p>
            <div class="d-flex align-items-center gap-2 mt-auto pt-3 border-top">
                <img src="{{ $review->avatar ? asset($review->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($review->client_name).'&background=38B6C9&color=0B132B' }}"
                     width="42" height="42" class="rounded-circle object-fit-cover">
                <div>
                    <h6 class="fw-bold mb-0 small">{{ $review->client_name }}</h6>
                    <small class="text-muted" style="font-size: 0.75rem;">{{ $review->designation }}, {{ $review->company_name }}</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Review Modal -->
    <div class="modal fade" id="editReviewModal{{ $review->id }}" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('admin.reviews.update', $review->id) }}" method="POST" enctype="multipart/form-data" class="modal-content">
                @csrf @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Edit Client Testimonial</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Client Name *</label>
                        <input type="text" name="client_name" class="form-control" value="{{ $review->client_name }}" required>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Designation *</label>
                            <input type="text" name="designation" class="form-control" value="{{ $review->designation }}" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Company *</label>
                            <input type="text" name="company_name" class="form-control" value="{{ $review->company_name }}" required>
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Rating (1-5)</label>
                            <select name="rating" class="form-select">
                                @for($r = 5; $r >= 1; $r--)
                                    <option value="{{ $r }}" {{ $review->rating == $r ? 'selected' : '' }}>{{ $r }} Stars</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Change Photo</label>
                            <input type="file" name="avatar" class="form-control" accept="image/*">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Review Message *</label>
                        <textarea name="review_text" class="form-control" rows="3" required>{{ $review->review_text }}</textarea>
                    </div>
                    <div class="form-check mt-2">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="activeRev{{ $review->id }}" {{ $review->is_active ? 'checked' : '' }}>
                        <label class="form-check-label" for="activeRev{{ $review->id }}">Active on Homepage</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-info fw-bold">Update Review</button>
                </div>
            </form>
        </div>
    </div>
    @endforeach
</div>

<!-- Add Review Modal -->
<div class="modal fade" id="addReviewModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('admin.reviews.store') }}" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Add Client Testimonial</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2">
                    <label class="form-label fw-semibold">Client Name *</label>
                    <input type="text" name="client_name" class="form-control" required>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label fw-semibold">Designation *</label>
                        <input type="text" name="designation" class="form-control" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold">Company *</label>
                        <input type="text" name="company_name" class="form-control" required>
                    </div>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label fw-semibold">Rating (1-5)</label>
                        <select name="rating" class="form-select">
                            <option value="5" selected>5 Stars</option>
                            <option value="4">4 Stars</option>
                            <option value="3">3 Stars</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold">Client Photo</label>
                        <input type="file" name="avatar" class="form-control" accept="image/*">
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label fw-semibold">Review Message *</label>
                    <textarea name="review_text" class="form-control" rows="3" required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-info fw-bold">Save Review</button>
            </div>
        </form>
    </div>
</div>
@endsection
