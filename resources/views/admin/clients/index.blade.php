@extends('admin.layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Corporate Clients & Marquee Logos</h4>
    <button class="btn btn-info fw-bold" data-bs-toggle="modal" data-bs-target="#addClientModal">
        <i class="bi bi-plus-circle me-1"></i> Add Corporate Client
    </button>
</div>

<div class="row g-4">
    @foreach($clients as $client)
    <div class="col-6 col-md-4 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 text-center h-100">
            <div class="d-flex align-items-center justify-content-center mb-3" style="height: 80px;">
                <img src="{{ asset($client->logo) }}" style="max-height: 70px; max-width: 100%; object-fit: contain;" alt="{{ $client->name }}">
            </div>
            <h6 class="fw-bold mb-1">{{ $client->name }}</h6>
            <small class="text-muted mb-3">{{ $client->sector }}</small>
            <div class="d-flex gap-2 mt-auto">
                <button class="btn btn-sm btn-outline-primary flex-grow-1" data-bs-toggle="modal" data-bs-target="#editClientModal{{ $client->id }}">
                    <i class="bi bi-pencil-square"></i> Edit
                </button>
                <form action="{{ route('admin.clients.destroy', $client->id) }}" method="POST" onsubmit="return confirm('Remove this client?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Client Modal -->
    <div class="modal fade" id="editClientModal{{ $client->id }}" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('admin.clients.update', $client->id) }}" method="POST" enctype="multipart/form-data" class="modal-content">
                @csrf @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Edit Corporate Client</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    {{-- <div class="mb-3">
                        <label class="form-label fw-semibold">Organization Name *</label>
                        <input type="text" name="name" class="form-control" value="{{ $client->name }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Industry / Sector</label>
                        <input type="text" name="sector" class="form-control" value="{{ $client->sector }}">
                    </div> --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Change Logo (Optional)</label>
                        <input type="file" name="logo" class="form-control" accept="image/*">
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="activeClient{{ $client->id }}" {{ $client->is_active ? 'checked' : '' }}>
                        <label class="form-check-label" for="activeClient{{ $client->id }}">Show on Website</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-info fw-bold">Update Client</button>
                </div>
            </form>
        </div>
    </div>
    @endforeach
</div>

<!-- Add Client Modal -->
<div class="modal fade" id="addClientModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('admin.clients.store') }}" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Add Corporate Client</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                {{-- <div class="mb-3">
                    <label class="form-label fw-semibold">Organization / Company Name *</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Industry / Sector</label>
                    <input type="text" name="sector" class="form-control">
                </div> --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Company Logo *</label>
                    <input type="file" name="logo" class="form-control" accept="image/*" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-info fw-bold">Save Client</button>
            </div>
        </form>
    </div>
</div>
@endsection
