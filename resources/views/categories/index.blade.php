@extends('layouts.app')

@section('title', 'All Product Categories — Al-Bayan E-Store')

@section('content')
<div class="container">

  <!-- Breadcrumb -->
  <nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-emerald text-decoration-none">Home</a></li>
      <li class="breadcrumb-item active">Categories</li>
    </ol>
  </nav>

  <div class="text-center mb-5 max-w-700 mx-auto">
    <h2 class="fw-extrabold text-emerald mb-2">Explore Islamic Product Categories</h2>
    <p class="text-muted">Browse our complete collection categorized carefully for your convenience and spiritual needs.</p>
  </div>

  <div class="row g-4">
    @foreach($categories as $category)
      <div class="col-md-6 col-lg-4 mb-4">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 bg-white">
          <div class="card-body p-4">
            <div class="d-flex align-items-center gap-3 mb-3">
              <div class="category-icon-bg m-0">
                <i class="fa-solid {{ $category['icon'] ?? 'fa-folder' }}"></i>
              </div>
              <div>
                <h5 class="fw-bold mb-0">
                  <a href="{{ route('category.show', $category['slug']) }}" class="text-emerald text-decoration-none">{{ $category['name'] }}</a>
                </h5>
                <small class="text-muted">{{ count($category['subcategories'] ?? []) }} Subcategories</small>
              </div>
            </div>

            <p class="small text-muted mb-3">{{ $category['description'] }}</p>

            <h6 class="fw-bold small text-dark border-bottom pb-2 mb-2">Subcategories:</h6>
            <div class="d-flex flex-wrap gap-1">
              @foreach($category['subcategories'] as $sub)
                <a href="{{ route('category.subcategory', [$category['slug'], $sub['slug']]) }}" class="badge bg-light text-dark border text-decoration-none py-2 px-2 hover-bg-emerald">
                  {{ $sub['name'] }}
                </a>
              @endforeach
            </div>
          </div>
          <div class="card-footer bg-light border-0 p-3 text-end">
            <a href="{{ route('category.show', $category['slug']) }}" class="btn btn-sm btn-emerald font-bold">
              View Category <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
          </div>
        </div>
      </div>
    @endforeach
  </div>

</div>
@endsection
