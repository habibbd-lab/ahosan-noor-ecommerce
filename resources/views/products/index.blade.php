@extends('layouts.app')

@section('title', ($pageTitle ?? 'Shop Products') . ' — Al-Bayan E-Store')

@section('content')
<div class="container">

  <!-- Breadcrumb -->
  <nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-emerald text-decoration-none">Home</a></li>
      <li class="breadcrumb-item"><a href="{{ route('shop') }}" class="text-emerald text-decoration-none">Shop</a></li>
      @if(!empty($category))
        <li class="breadcrumb-item active">{{ $category['name'] }}</li>
      @elseif(!empty($pageTitle))
        <li class="breadcrumb-item active">{{ $pageTitle }}</li>
      @endif
    </ol>
  </nav>

  <div class="row g-4">
    <!-- FILTER SIDEBAR -->
    <div class="col-lg-3">
      <div class="card border-0 shadow-sm rounded-4 p-3 bg-white sticky-top" style="top: 90px; z-index: 100;">
        <h5 class="fw-bold text-emerald border-bottom pb-2 mb-3 d-flex align-items-center justify-content-between">
          <span><i class="fa-solid fa-filter me-2 text-warning"></i> Filter Products</span>
          <button type="button" class="btn btn-sm btn-link text-muted p-0 text-decoration-none" onclick="window.location.href='{{ route('shop') }}'">Reset All</button>
        </h5>

        <!-- Keyword Search -->
        <div class="mb-3">
          <label class="form-label small fw-bold text-dark">Search Keyword</label>
          <input type="text" id="filter-search-input" class="form-control form-control-sm" placeholder="Title, SKU, tag..." value="{{ $searchQuery ?? '' }}">
        </div>

        <!-- Category Select -->
        <div class="mb-3">
          <label class="form-label small fw-bold text-dark">Category</label>
          <select id="filter-category-select" class="form-select form-select-sm">
            <option value="">All Categories</option>
            @foreach($categories as $cat)
              <option value="{{ $cat['slug'] }}" {{ ($selectedCategory ?? '') === $cat['slug'] || (($category['slug'] ?? '') === $cat['slug']) ? 'selected' : '' }}>
                {{ $cat['name'] }}
              </option>
            @endforeach
          </select>
        </div>

        <!-- Price Range Slider -->
        <div class="mb-4">
          <div class="d-flex justify-content-between align-items-center mb-1">
            <label class="form-label small fw-bold text-dark mb-0">Max Price</label>
            <span id="filter-price-output" class="small fw-bold text-emerald">Up to ৳10,000</span>
          </div>
          <input type="range" id="filter-price-range" class="form-range" min="100" max="10000" step="100" value="10000">
        </div>

        <!-- Minimum Star Rating -->
        <div class="mb-3">
          <label class="form-label small fw-bold text-dark">Minimum Rating</label>
          <select id="filter-rating-select" class="form-select form-select-sm">
            <option value="0">All Ratings</option>
            <option value="4.8">4.8 Stars & Above</option>
            <option value="4.5">4.5 Stars & Above</option>
            <option value="4.0">4.0 Stars & Above</option>
          </select>
        </div>

        <!-- In-Stock Checkbox -->
        <div class="form-check mb-3">
          <input class="form-check-input" type="checkbox" id="filter-instock-check">
          <label class="form-check-label small fw-bold text-dark" for="filter-instock-check">
            In-Stock Items Only
          </label>
        </div>
      </div>
    </div>

    <!-- MAIN PRODUCT LISTING AREA -->
    <div class="col-lg-9">
      <!-- Controls bar -->
      <div class="card border-0 shadow-sm rounded-4 p-3 mb-4 bg-white d-flex flex-row align-items-center justify-content-between flex-wrap gap-3">
        <div>
          <h4 class="fw-bold mb-0 text-emerald">{{ $pageTitle ?? 'All Islamic Products' }}</h4>
          <small id="products-result-count" class="text-muted">Showing all products</small>
        </div>

        <div class="d-flex align-items-center gap-3">
          <!-- View switch -->
          <div class="btn-group btn-group-sm" role="group">
            <button id="btn-view-grid" class="btn btn-outline-secondary active" title="Grid View"><i class="fa-solid fa-border-all"></i></button>
            <button id="btn-view-list" class="btn btn-outline-secondary" title="List View"><i class="fa-solid fa-list"></i></button>
          </div>

          <!-- Sorting -->
          <select id="filter-sort-select" class="form-select form-select-sm" style="width: auto;">
            <option value="default">Default Sorting</option>
            <option value="price-low-high">Price: Low to High</option>
            <option value="price-high-low">Price: High to Low</option>
            <option value="rating">Highest Rated</option>
            <option value="newest">Newest Arrivals</option>
          </select>
        </div>
      </div>

      <!-- Empty State Container -->
      <div id="shop-empty-state" class="text-center py-5 bg-white rounded-4 shadow-sm" style="display: none;">
        <i class="fa-solid fa-box-open display-3 text-muted mb-3"></i>
        <h4 class="fw-bold text-dark">No Products Found</h4>
        <p class="text-muted">We couldn't find any products matching your current filters.</p>
        <button class="btn btn-emerald rounded-pill px-4" onclick="window.location.href='{{ route('shop') }}'">Reset All Filters</button>
      </div>

      <!-- Product Cards Container -->
      <div id="shop-products-grid" class="row g-3">
        @foreach($products as $product)
          <div class="col-6 col-md-4 col-lg-4 mb-4">
            <x-product-card :product="$product" />
          </div>
        @endforeach
      </div>
    </div>
  </div>

</div>
@endsection

@section('scripts')
<script src="{{ asset('assets/js/shop-filter.js') }}"></script>
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const productsData = {!! json_encode(array_values($products)) !!};
    window.shopFilterInstance = new ShopFilter(productsData);
  });
</script>
@endsection
