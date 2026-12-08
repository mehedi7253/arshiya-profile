@extends('admin.layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Admin Dashboard</h3>
        <small class="text-muted">Welcome back, {{ auth()->user()->name ?? 'Admin' }}! Here is your Arshiya Technology overview.</small>
    </div>
    <a href="{{ route('admin.products.index') }}" class="btn btn-info fw-bold">
        <i class="bi bi-plus-lg me-1"></i> Add New Product
    </a>
</div>

<!-- Summary Cards -->
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm p-3 rounded-4 border-start border-4 border-danger">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted fw-semibold">Pending RFQs</small>
                    <h3 class="fw-bold mb-0 mt-1">{{ $pendingRfq ?? 0 }}</h3>
                </div>
                <div class="bg-danger-subtle text-danger p-3 rounded-3">
                    <i class="bi bi-file-earmark-text fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm p-3 rounded-4 border-start border-4 border-info">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted fw-semibold">Total Products</small>
                    <h3 class="fw-bold mb-0 mt-1">{{ $totalProducts ?? 0 }}</h3>
                </div>
                <div class="bg-info-subtle text-info-emphasis p-3 rounded-3">
                    <i class="bi bi-printer fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm p-3 rounded-4 border-start border-4 border-success">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted fw-semibold">Corporate Clients</small>
                    <h3 class="fw-bold mb-0 mt-1">{{ $totalClients ?? 0 }}</h3>
                </div>
                <div class="bg-success-subtle text-success p-3 rounded-3">
                    <i class="bi bi-building fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm p-3 rounded-4 border-start border-4 border-warning">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted fw-semibold">Active Banners</small>
                    <h3 class="fw-bold mb-0 mt-1">{{ $totalBanners ?? 0 }}</h3>
                </div>
                <div class="bg-warning-subtle text-warning-emphasis p-3 rounded-3">
                    <i class="bi bi-images fs-4"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Corporate RFQ Requests Table -->
<div class="card border-0 shadow-sm rounded-4 p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Recent Quotation Requests (RFQ)</h5>
        <a href="{{ route('admin.rfq.index') }}" class="btn btn-sm btn-outline-dark">View All RFQs</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>RFQ ID</th>
                    <th>Company Name</th>
                    <th>Contact Person</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentRfqs ?? [] as $rfq)
                <tr>
                    <td class="fw-bold">#RFQ-{{ 1000 + $rfq->id }}</td>
                    <td>{{ $rfq->company_name }}</td>
                    <td>{{ $rfq->contact_person }}</td>
                    <td>{{ $rfq->phone }}</td>
                    <td>
                        <span class="badge {{ $rfq->status == 'pending' ? 'bg-warning text-dark' : ($rfq->status == 'quoted' ? 'bg-info text-dark' : 'bg-success') }}">
                            {{ ucfirst($rfq->status) }}
                        </span>
                    </td>
                    <td class="small text-muted">{{ $rfq->created_at->format('d M, Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">No RFQ requests received yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
