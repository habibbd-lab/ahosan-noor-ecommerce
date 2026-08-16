@extends('layouts.admin')

@section('title', 'Categories — Al-Bayan Admin')

@section('content')

<!-- Page Header -->
<x-admin.page-header title="Category Management" subtitle="Organize Islamic books, prayer items, clothing, gifts, and sunnah lifestyle categories.">
  <button class="btn btn-emerald btn-sm" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
    <i class="fa-solid fa-plus me-1"></i> Add New Category
  </button>
</x-admin.page-header>

<!-- Categories Overview Grid -->
<div class="row g-4 mb-4">
  @foreach($categories as $category)
    <div class="col-12 col-md-6 col-xl-4">
      <div class="admin-card h-100 mb-0">
        <div class="admin-card-body">
          <div class="d-flex align-items-start justify-content-between mb-3">
            <div class="d-flex align-items-center gap-3">
              <div class="bg-emerald-subtle text-primary-emerald p-3 rounded-circle fs-4">
                <i class="fa-solid {{ $category['icon'] ?? 'fa-layer-group' }}"></i>
              </div>
              <div>
                <h3 class="h5 font-weight-800 text-emerald-dark mb-1">{{ $category['name'] }}</h3>
                <span class="badge bg-light text-muted border">/category/{{ $category['slug'] }}</span>
              </div>
            </div>
            <div class="dropdown">
              <button class="btn btn-sm btn-light border" type="button" data-bs-toggle="dropdown">
                <i class="fa-solid fa-ellipsis-vertical"></i>
              </button>
              <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                <li><a class="dropdown-item py-2 fs-8" href="#" onclick="showAdminToast('Editing category {{ addslashes($category['name']) }}', 'Edit Category', 'fa-pen text-primary')"><i class="fa-solid fa-pen me-2"></i> Edit Category</a></li>
                <li><a class="dropdown-item py-2 fs-8 text-danger" href="#" onclick="showAdminToast('Category archived', 'Archived', 'fa-box text-warning')"><i class="fa-solid fa-box-archive me-2"></i> Archive</a></li>
              </ul>
            </div>
          </div>
          
          <p class="text-muted fs-8 mb-3" style="min-height: 40px;">
            {{ $category['description'] ?? 'Authentic Islamic merchandise, prayer items, and sunnah lifestyle essentials.' }}
          </p>

          <div class="border-top pt-3">
            <div class="d-flex align-items-center justify-content-between mb-2">
              <span class="fs-8 text-muted fw-bold">Subcategories ({{ count($category['subcategories'] ?? []) }}):</span>
              <span class="badge bg-success-subtle text-success font-weight-700">Active</span>
            </div>
            <div class="d-flex flex-wrap gap-1">
              @foreach(array_slice($category['subcategories'] ?? [], 0, 4) as $sub)
                <span class="badge bg-light text-dark border fs-8">{{ $sub['name'] }}</span>
              @endforeach
              @if(count($category['subcategories'] ?? []) > 4)
                <span class="badge bg-secondary-subtle text-secondary fs-8">+{{ count($category['subcategories']) - 4 }} more</span>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  @endforeach
</div>

<!-- Add Category Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg">
      <div class="modal-header bg-emerald-dark text-white border-bottom border-warning">
        <h5 class="modal-title font-weight-800">
          <i class="fa-solid fa-folder-plus text-warning me-2"></i> Add New Category
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form class="admin-action-form" data-action-name="Category created successfully!">
        <div class="modal-body p-4">
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label font-weight-600">Category Name</label>
              <input type="text" class="form-control" placeholder="e.g. Halal Food & Sunnah Remedies" required>
            </div>
            <div class="col-12">
              <label class="form-label font-weight-600">Slug</label>
              <input type="text" class="form-control" placeholder="halal-food-sunnah-remedies" required>
            </div>
            <div class="col-12">
              <label class="form-label font-weight-600">FontAwesome Icon Class</label>
              <input type="text" class="form-control" placeholder="fa-mortar-pestle" required>
            </div>
            <div class="col-12">
              <label class="form-label font-weight-600">Description</label>
              <textarea class="form-control" rows="3" placeholder="Brief summary of what items belong in this category..."></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-secondary font-weight-600" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-emerald font-weight-700">Save Category</button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection
