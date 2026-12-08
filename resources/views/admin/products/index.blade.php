@extends('admin.layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Toner & IT Accessories Catalog</h4>
    <button class="btn btn-info fw-bold" data-bs-toggle="modal" data-bs-target="#addProductModal">
        <i class="bi bi-plus-circle me-1"></i> Add Product
    </button>
</div>

<div class="card border-0 shadow-sm rounded-4 p-3 table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr>
                <th>Image</th>
                <th>SKU</th>
                <th>Product Name</th>
                <th>Category</th>
                <th>Brand</th>
                <th>Compatibility / Spec</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td>
                    <img src="{{ $product->image ? asset($product->image) : 'https://placehold.co/60x60?text='.$product->sku }}"
                         width="50" height="50" class="rounded border object-fit-contain bg-white">
                </td>
                <td><span class="badge bg-dark">{{ $product->sku }}</span></td>
                <td class="fw-semibold">{{ $product->name }}</td>
                <td class="text-uppercase small fw-bold text-info">{{ $product->category }}</td>
                <td>{{ $product->brand }}</td>
                <td class="small text-muted">{{ $product->compatibility }} ({{ $product->yield_or_spec }})</td>
                <td>
                    <div class="d-flex gap-1">
                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editProductModal{{ $product->id }}">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                        <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Delete this product?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>

            <!-- Edit Product Modal -->
            <div class="modal fade" id="editProductModal{{ $product->id }}" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="modal-content">
                        @csrf @method('PUT')
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold">Edit Product — {{ $product->sku }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Product Name *</label>
                                <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">SKU / Model Code *</label>
                                <input type="text" name="sku" class="form-control" value="{{ $product->sku }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Category *</label>
                                <select name="category" class="form-select" required>
                                    <option value="toner" {{ $product->category == 'toner' ? 'selected' : '' }}>Laser Toner / Cartridge</option>
                                    <option value="accessories" {{ $product->category == 'accessories' ? 'selected' : '' }}>IT Accessories</option>
                                    <option value="networking" {{ $product->category == 'networking' ? 'selected' : '' }}>Networking & Storage</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Brand *</label>
                                <input type="text" name="brand" class="form-control" value="{{ $product->brand }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Page Yield / Key Spec</label>
                                <input type="text" name="yield_or_spec" class="form-control" value="{{ $product->yield_or_spec }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Compatible Printers / Devices</label>
                                <input type="text" name="compatibility" class="form-control" value="{{ $product->compatibility }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Change Image (Optional)</label>
                                <input type="file" name="image" class="form-control" accept="image/*">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Short Description</label>
                                <textarea name="description" class="form-control" rows="2">{{ $product->description }}</textarea>
                            </div>
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="activeProd{{ $product->id }}" {{ $product->is_active ? 'checked' : '' }}>
                                    <label class="form-check-label" for="activeProd{{ $product->id }}">Active in Catalog</label>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-info fw-bold">Update Product</button>
                        </div>
                    </form>
                </div>
            </div>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Add Product Modal -->
<div class="modal fade" id="addProductModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Add Toner / IT Accessory</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Product Name *</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">SKU / Model Code *</label>
                    <input type="text" name="sku" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Category *</label>
                    <select name="category" class="form-select" required>
                        <option value="toner">Laser Toner / Cartridge</option>
                        <option value="accessories">IT Accessories</option>
                        <option value="networking">Networking & Storage</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Brand *</label>
                    <input type="text" name="brand" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Page Yield / Key Spec</label>
                    <input type="text" name="yield_or_spec" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Compatible Printers / Devices</label>
                    <input type="text" name="compatibility" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Product Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Short Description</label>
                    <textarea name="description" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-info fw-bold">Save Product</button>
            </div>
        </form>
    </div>
</div>
@endsection
