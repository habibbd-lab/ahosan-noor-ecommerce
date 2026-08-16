@extends('layouts.app')

@section('title', 'My Saved Wishlist — Al-Bayan E-Store')

@section('content')
<div class="container">

  <nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-emerald text-decoration-none">Home</a></li>
      <li class="breadcrumb-item"><a href="{{ route('account.profile') }}" class="text-emerald text-decoration-none">My Account</a></li>
      <li class="breadcrumb-item active">Wishlist</li>
    </ol>
  </nav>

  <h2 class="fw-extrabold text-emerald mb-4 d-flex align-items-center gap-2">
    <i class="fa-regular fa-heart text-danger"></i> My Saved Wishlist Items
  </h2>

  <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
    <div id="wishlist-items-container">
      <div class="text-center py-5 text-muted">
        <i class="fa-solid fa-spinner fa-spin display-4 text-emerald"></i>
        <p class="mt-2">Loading wishlist items...</p>
      </div>
    </div>
  </div>

</div>
@endsection

@section('scripts')
<script>
  function renderWishlistPage() {
    const container = document.getElementById('wishlist-items-container');
    const wishlist = AppStore.getWishlist();
    if (!container) return;

    if (wishlist.length === 0) {
      container.innerHTML = `
        <div class="text-center py-5">
          <i class="fa-regular fa-heart display-1 text-muted mb-3"></i>
          <h4 class="fw-bold text-dark">Your Wishlist is Currently Empty</h4>
          <p class="text-muted">Save your favorite Islamic books, clothing and items here to view them later.</p>
          <a href="{{ route('shop') }}" class="btn btn-emerald rounded-pill px-4 mt-2">Explore Products</a>
        </div>
      `;
      return;
    }

    let html = '<div class="row g-4">';
    wishlist.forEach(item => {
      html += `
        <div class="col-6 col-md-4 col-lg-3">
          <div class="card product-card p-3">
            <img src="${item.image}" class="img-fluid rounded mb-2" style="height: 180px; object-fit: cover;">
            <span class="product-category-link">${item.category || ''}</span>
            <h6 class="fw-bold mb-2"><a href="/product/${item.slug}" class="text-dark text-decoration-none">${item.name}</a></h6>
            <div class="fw-bold text-emerald fs-5 mb-3">৳${item.price}</div>
            <div class="d-grid gap-2">
              <button class="btn btn-sm btn-emerald fw-bold" onclick='AppStore.addToCart(${JSON.stringify(item).replace(/'/g, "&apos;")})'>
                <i class="fa-solid fa-cart-shopping me-1"></i> Add to Cart
              </button>
              <button class="btn btn-sm btn-outline-danger" onclick='AppStore.toggleWishlist({ id: ${item.id}, name: "${item.name}" }); renderWishlistPage();'>
                Remove Item
              </button>
            </div>
          </div>
        </div>
      `;
    });
    html += '</div>';

    container.innerHTML = html;
  }

  document.addEventListener('DOMContentLoaded', renderWishlistPage);
</script>
@endsection
