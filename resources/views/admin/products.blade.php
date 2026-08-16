@extends('layouts.admin')

@section('title', 'Product Management — Al-Bayan Admin')

@section('content')

<!-- Page Header -->
<x-admin.page-header title="Product Management" subtitle="Manage Islamic products, inventory stock levels, prices, and categories.">
  <button class="btn btn-emerald btn-sm" data-bs-toggle="modal" data-bs-target="#addProductModal">
    <i class="fa-solid fa-plus me-1"></i> Add New Product
  </button>
</x-admin.page-header>

<!-- Filter & Search Toolbar Card -->
<div class="admin-card mb-4">
  <div class="admin-card-body p-3">
    <div class="row g-3 align-items-center justify-content-between">
      <div class="col-12 col-md-4">
        <div class="position-relative">
          <input type="text" class="form-control admin-table-search ps-5" data-table="productsTable" placeholder="Search by name, SKU, or category...">
          <i class="fa-solid fa-magnifying-glass position-absolute top-50 translate-middle-y ms-3 text-muted"></i>
        </div>
      </div>
      <div class="col-12 col-md-8 d-flex flex-wrap align-items-center justify-content-md-end gap-2">
        <span class="fs-8 text-muted fw-bold">Category:</span>
        <button class="btn btn-sm btn-emerald font-weight-600">All Categories</button>
        <button class="btn btn-sm btn-outline-secondary font-weight-600">Islamic Books</button>
        <button class="btn btn-sm btn-outline-secondary font-weight-600">Prayer Essentials</button>
        <button class="btn btn-sm btn-outline-secondary font-weight-600">Clothing</button>
        <button class="btn btn-sm btn-outline-secondary font-weight-600">Halal Lifestyle</button>
      </div>
    </div>
  </div>
</div>

<!-- Products Table -->
<div class="admin-card">
  <div class="admin-card-header">
    <h2 class="admin-card-title">
      <i class="fa-solid fa-boxes-stacked"></i> All Store Products ({{ count($products) }})
    </h2>
    <span class="badge bg-emerald-subtle text-primary-emerald font-weight-700">Live Inventory</span>
  </div>
  <div class="admin-card-body p-0">
    <div class="admin-table-responsive">
      <table class="admin-table" id="productsTable">
        <thead>
          <tr>
            <th>Product Info</th>
            <th>Category</th>
            <th>Regular Price</th>
            <th>Sale Price</th>
            <th>Stock Status</th>
            <th>Featured</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($products as $product)
            <tr>
              <td>
                <div class="d-flex align-items-center gap-3">
                  <img src="{{ $product['image'] ?? ($product['images'][0] ?? 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?q=80&w=600') }}" alt="{{ $product['name'] }}" class="rounded shadow-sm" style="width: 48px; height: 48px; object-fit: cover;">
                  <div>
                    <div class="fw-bold text-emerald-dark">{{ $product['name'] }}</div>
                    <small class="text-muted fs-8">SKU: {{ $product['sku'] ?? 'BK-ALB-00'.$product['id'] }}</small>
                  </div>
                </div>
              </td>
              <td>
                <span class="badge bg-light text-emerald-dark border">{{ $product['category_name'] ?? 'Islamic Goods' }}</span>
              </td>
              <td class="fw-bold">
                ৳{{ number_format($product['original_price'] ?? $product['price']) }}
              </td>
              <td>
                @if(isset($product['original_price']) && $product['original_price'] > $product['price'])
                  <span class="text-success font-weight-700">৳{{ number_format($product['price']) }}</span>
                  <span class="badge bg-danger-subtle text-danger ms-1">-{{ $product['discount_percentage'] }}%</span>
                @else
                  <span class="text-muted">—</span>
                @endif
              </td>
              <td>
                @if(($product['stock_quantity'] ?? 20) <= 10)
                  <span class="badge bg-warning-subtle text-warning-emphasis font-weight-700">
                    <i class="fa-solid fa-triangle-exclamation me-1"></i> Low ({{ $product['stock_quantity'] ?? 5 }})
                  </span>
                @else
                  <span class="badge bg-success-subtle text-success font-weight-700">
                    <i class="fa-solid fa-check me-1"></i> In Stock ({{ $product['stock_quantity'] ?? 45 }})
                  </span>
                @endif
              </td>
              <td>
                @if(!empty($product['featured']))
                  <span class="badge bg-gold-light text-gold-hover border border-warning font-weight-700">Featured</span>
                @else
                  <span class="text-muted fs-8">Standard</span>
                @endif
              </td>
              <td>
                <div class="d-flex gap-1">
                  <button class="btn btn-sm btn-outline-primary" onclick="showAdminToast('Editing {{ addslashes($product['name']) }}', 'Edit Product', 'fa-pen text-primary')">
                    <i class="fa-solid fa-pen"></i>
                  </button>
                  <button class="btn btn-sm btn-outline-danger" onclick="showAdminToast('Product {{ addslashes($product['name']) }} status toggled', 'Delete Product', 'fa-trash text-danger')">
                    <i class="fa-solid fa-trash"></i>
                  </button>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Add Product Modal -->
<div class="modal fade" id="addProductModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg">
      <div class="modal-header bg-emerald-dark text-white border-bottom border-warning">
        <h5 class="modal-title font-weight-800">
          <i class="fa-solid fa-box-open text-warning me-2"></i> Add New Islamic Product
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form class="admin-action-form" data-action-name="New Islamic product created successfully!">
        <div class="modal-body p-4">
          <div class="row g-3">
            <div class="col-12 col-md-8">
              <label class="form-label font-weight-600">Product Title</label>
              <input type="text" class="form-control" placeholder="e.g. Deluxe Tajweed Quran Sharif" required>
            </div>
            <div class="col-12 col-md-4">
              <label class="form-label font-weight-600">SKU Code</label>
              <input type="text" class="form-control" placeholder="e.g. BK-QUR-099" required>
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label font-weight-600">Category</label>
              <select class="form-select" required>
                <option value="">Select Category</option>
                @foreach($categories as $cat)
                  <option value="{{ $cat['id'] }}">{{ $cat['name'] }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-12 col-md-3">
              <label class="form-label font-weight-600">Regular Price (৳)</label>
              <input type="number" class="form-control" placeholder="1500" required>
            </div>
            <div class="col-12 col-md-3">
              <label class="form-label font-weight-600">Sale Price (৳)</label>
              <input type="number" class="form-control" placeholder="1250">
            </div>
            <div class="col-12 col-md-4">
              <label class="form-label font-weight-600">Stock Quantity</label>
              <input type="number" class="form-control" value="50" required>
            </div>
            <div class="col-12 col-md-8">
              <label class="form-label font-weight-600">Image URL</label>
              <input type="url" class="form-control" placeholder="https://images.unsplash.com/..." required>
            </div>
            <div class="col-12">
              <label class="form-label font-weight-600">Short Description</label>
              <textarea class="form-control" rows="3" placeholder="Enter product details, material, origin..."></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-secondary font-weight-600" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-emerald font-weight-700">Save & Publish Product</button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection
