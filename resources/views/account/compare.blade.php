@extends('layouts.app')

@section('title', 'Product Comparison Matrix — Al-Bayan E-Store')

@section('content')
<div class="container">

  <nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-emerald text-decoration-none">Home</a></li>
      <li class="breadcrumb-item active">Compare Products</li>
    </ol>
  </nav>

  <h2 class="fw-extrabold text-emerald mb-4 d-flex align-items-center gap-2">
    <i class="fa-solid fa-code-compare text-primary"></i> Product Specification Comparison Matrix
  </h2>

  <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
    <div id="compare-matrix-container">
      <div class="text-center py-5 text-muted">
        <i class="fa-solid fa-spinner fa-spin display-4 text-emerald"></i>
        <p class="mt-2">Loading comparison matrix...</p>
      </div>
    </div>
  </div>

</div>
@endsection

@section('scripts')
<script>
  function renderComparePage() {
    const container = document.getElementById('compare-matrix-container');
    const compare = AppStore.getCompare();
    if (!container) return;

    if (compare.length === 0) {
      container.innerHTML = `
        <div class="text-center py-5">
          <i class="fa-solid fa-code-compare display-1 text-muted mb-3"></i>
          <h4 class="fw-bold text-dark">No Products Selected for Comparison</h4>
          <p class="text-muted">You can select up to 4 items while browsing the shop to compare specifications side-by-side.</p>
          <a href="{{ route('shop') }}" class="btn btn-emerald rounded-pill px-4 mt-2">Browse Shop</a>
        </div>
      `;
      return;
    }

    let html = `
      <div class="table-responsive">
        <table class="table table-bordered align-middle">
          <thead>
            <tr>
              <th style="width: 200px;" class="bg-light">Specification</th>
    `;

    compare.forEach(p => {
      html += `
        <th class="text-center p-3" style="min-width: 220px;">
          <button class="btn btn-sm btn-link text-danger float-end p-0" onclick='AppStore.toggleCompare({ id: ${p.id}, name: "${p.name}" }); renderComparePage();'>
            <i class="fa-solid fa-xmark fs-5"></i>
          </button>
          <img src="${p.images[0]}" class="rounded mb-2" style="width: 100px; height: 100px; object-fit: cover;">
          <h6 class="fw-bold text-dark mb-1"><a href="/product/${p.slug}" class="text-dark text-decoration-none">${p.name}</a></h6>
          <div class="fw-bold text-emerald fs-5 mb-2">৳${p.discount_price || p.price}</div>
          <button class="btn btn-emerald btn-sm w-100 fw-bold" onclick='AppStore.addToCart(${JSON.stringify(p).replace(/'/g, "&apos;")})'>
            <i class="fa-solid fa-cart-shopping me-1"></i> Add to Cart
          </button>
        </th>
      `;
    });

    html += `
            </tr>
          </thead>
          <tbody>
            <tr>
              <th class="bg-light">Category</th>
              ${compare.map(p => `<td class="text-center">${p.category || '-'}</td>`).join('')}
            </tr>
            <tr>
              <th class="bg-light">SKU</th>
              ${compare.map(p => `<td class="text-center font-monospace">${p.SKU || '-'}</td>`).join('')}
            </tr>
            <tr>
              <th class="bg-light">Rating</th>
              ${compare.map(p => `<td class="text-center">⭐ ${p.rating || 5.0} (${p.review_count || 0})</td>`).join('')}
            </tr>
            <tr>
              <th class="bg-light">Stock Status</th>
              ${compare.map(p => `<td class="text-center"><span class="badge bg-success">${p.stock_status || 'In Stock'}</span></td>`).join('')}
            </tr>
            <tr>
              <th class="bg-light">Short Description</th>
              ${compare.map(p => `<td class="text-center small text-muted">${p.short_description || p.description || '-'}</td>`).join('')}
            </tr>
          </tbody>
        </table>
      </div>
    `;

    container.innerHTML = html;
  }

  document.addEventListener('DOMContentLoaded', renderComparePage);
</script>
@endsection
