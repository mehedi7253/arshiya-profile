@extends('admin.layouts.app')

@section('content')
<h4 class="fw-bold mb-4">Corporate Quotation Requests (RFQ)</h4>
<div class="card border-0 shadow-sm p-3 table-responsive">
    <table class="table align-middle">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Company & Contact</th>
                <th>Requested Toners / IT Items</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rfqs as $rfq)
            <tr>
                <td class="fw-bold">#RFQ-{{ 1000 + $rfq->id }}</td>
                <td>
                    <div class="fw-semibold">{{ $rfq->company_name }}</div>
                    <small class="text-muted">{{ $rfq->contact_person }} | {{ $rfq->phone }}</small>
                </td>
                <td>
                    @foreach($rfq->items as $item)
                        <span class="badge bg-light text-dark border mb-1">{{ $item['name'] }} ({{ $item['sku'] }}) × {{ $item['qty'] }}</span>
                    @endforeach
                </td>
                <td>
                    <form action="{{ route('admin.rfq.status', $rfq->id) }}" method="POST">
                        @csrf @method('PATCH')
                        <select name="status" onchange="this.form.submit()" class="form-select form-select-sm">
                            <option value="pending" {{ $rfq->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="quoted" {{ $rfq->status == 'quoted' ? 'selected' : '' }}>Quoted</option>
                            <option value="delivered" {{ $rfq->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                        </select>
                    </form>
                </td>
                <td>
                    <form action="{{ route('admin.rfq.destroy', $rfq->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
