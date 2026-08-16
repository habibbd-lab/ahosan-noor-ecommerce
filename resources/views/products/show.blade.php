@extends('layouts.app')

@section('title', $product['name'] . ' — Al-Bayan E-Store')

@section('content')
<div class="container">

  <!-- Breadcrumb -->
  <nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-emerald text-decoration-none">Home</a></li>
      <li class="breadcrumb-item"><a href="{{ route('shop') }}" class="text-emerald text-decoration-none">Shop</a></li>
      <li class="breadcrumb-item"><a href="{{ route('category.show', $product['category_slug'] ?? '') }}" class="text-emerald text-decoration-none">{{ $product['category'] }}</a></li>
      <li class="breadcrumb-item active">{{ $product['name'] }}</li>
    </ol>
  </nav>

  @php
    $finalPrice = $product['discount_price'] ?? $product['price'];
    $hasDiscount = !empty($product['discount_price']) && $product['discount_price'] < $product['price'];
    $productJson = json_encode($product);
  @endphp

  <!-- PRODUCT OVERVIEW SECTION -->
  <div class="card border-0 shadow-sm rounded-4 p-4 mb-5 bg-white">
    <div class="row g-4 align-items-start">
      <!-- IMAGE GALLERY -->
      <div class="col-lg-5">
        <div class="bg-light rounded-4 p-3 text-center mb-3">
          <img id="main-product-image" src="{{ $product['images'][0] ?? '' }}" alt="{{ $product['name'] }}" class="img-fluid rounded" style="max-height: 380px; object-fit: contain;">
        </div>

        @if(count($product['images'] ?? []) > 1)
          <div class="d-flex gap-2 justify-content-center">
            @foreach($product['images'] as $img)
              <img src="{{ $img }}" class="img-thumbnail cursor-pointer rounded" style="width: 70px; height: 70px; object-fit: cover;" onclick="document.getElementById('main-product-image').src = this.src;">
            @endforeach
          </div>
        @endif
      </div>

      <!-- PRODUCT DETAILS CONTENT -->
      <div class="col-lg-7">
        <span class="badge bg-emerald-subtle text-emerald fw-bold mb-2">{{ $product['category'] }}</span>
        <h2 class="fw-extrabold text-dark mb-2">{{ $product['name'] }}</h2>

        <div class="d-flex align-items-center gap-3 mb-3">
          <div class="rating-stars">
            ⭐ {{ $product['rating'] ?? 5.0 }} <span class="text-muted">({{ $product['review_count'] ?? 10 }} reviews)</span>
          </div>
          <span class="text-muted">|</span>
          <span class="text-muted">SKU: <strong class="text-dark">{{ $product['SKU'] }}</strong></span>
          <span class="text-muted">|</span>
          @if(($product['stock_status'] ?? 'in_stock') === 'in_stock')
            <span class="badge bg-success text-white">In Stock ({{ $product['stock_qty'] ?? 20 }} left)</span>
          @else
            <span class="badge bg-danger text-white">Out of Stock</span>
          @endif
        </div>

        <div class="d-flex align-items-baseline gap-3 mb-4">
          <span class="display-6 fw-extrabold text-emerald">৳{{ $finalPrice }}</span>
          @if($hasDiscount)
            <span class="fs-4 text-muted text-decoration-line-through">৳{{ $product['price'] }}</span>
            <span class="badge bg-danger fs-6">-{{ $product['discount_percentage'] }}% OFF</span>
          @endif
        </div>

        <p class="text-secondary mb-4 fs-6">{{ $product['short_description'] ?? $product['description'] }}</p>

        <!-- PRODUCT VARIATIONS SELECTOR -->
        @if(!empty($product['variations']))
          <div class="mb-4">
            @foreach($product['variations'] as $variant)
              <div class="mb-3">
                <label class="form-label fw-bold text-dark mb-1">{{ $variant['type'] }}:</label>
                <div class="d-flex flex-wrap gap-2" id="variant-group-{{ $loop->index }}">
                  @foreach($variant['options'] as $optIndex => $opt)
                    <button type="button" class="btn btn-outline-dark btn-sm variant-opt-btn {{ $optIndex === 0 ? 'active' : '' }}" onclick="selectVariant(this, '{{ $variant['type'] }}', '{{ $opt }}')">
                      {{ $opt }}
                    </button>
                  @endforeach
                </div>
              </div>
            @endforeach
          </div>
        @endif

        <!-- QUANTITY & ADD TO CART ACTIONS -->
        <div class="d-flex flex-wrap align-items-center gap-3 mb-4">
          <div class="input-group" style="width: 140px;">
            <button class="btn btn-outline-secondary" type="button" onclick="const input = document.getElementById('detail-qty-input'); input.value = Math.max(1, parseInt(input.value)-1);">-</button>
            <input type="number" id="detail-qty-input" class="form-control text-center fw-bold fs-5" value="1" min="1">
            <button class="btn btn-outline-secondary" type="button" onclick="const input = document.getElementById('detail-qty-input'); input.value = parseInt(input.value)+1;">+</button>
          </div>

          <button class="btn btn-emerald btn-lg px-4 py-2 fw-bold shadow-sm flex-grow-1" onclick="addDetailToCart()">
            <i class="fa-solid fa-cart-shopping me-2"></i> Add to Cart
          </button>

          <button class="btn btn-outline-danger btn-lg p-2 px-3" onclick='AppStore.toggleWishlist({!! $productJson !!})' title="Add to Wishlist">
            <i class="fa-regular fa-heart fs-5"></i>
          </button>

          <button class="btn btn-outline-secondary btn-lg p-2 px-3" onclick='AppStore.toggleCompare({!! $productJson !!})' title="Add to Compare">
            <i class="fa-solid fa-code-compare fs-5"></i>
          </button>
        </div>

        <!-- Trust Badges -->
        <div class="border-top pt-3 d-flex flex-wrap gap-4 text-muted small">
          <div><i class="fa-solid fa-shield-halal text-emerald me-1"></i> 100% Authentic Guarantee</div>
          <div><i class="fa-solid fa-truck-fast text-emerald me-1"></i> Nationwide Express Shipping</div>
          <div><i class="fa-solid fa-hand-holding-dollar text-emerald me-1"></i> Cash on Delivery Available</div>
        </div>
      </div>
    </div>
  </div>

  <!-- PRODUCT SPECIFICATION & REVIEWS TABS -->
  <div class="card border-0 shadow-sm rounded-4 p-4 mb-5 bg-white">
    <ul class="nav nav-tabs border-bottom mb-4" id="productTabs" role="tablist">
      <li class="nav-item">
        <button class="nav-link active fw-bold" id="desc-tab" data-bs-toggle="tab" data-bs-target="#desc-pane">Description</button>
      </li>
      <li class="nav-item">
        <button class="nav-link fw-bold" id="spec-tab" data-bs-toggle="tab" data-bs-target="#spec-pane">Specifications</button>
      </li>
      <li class="nav-item">
        <button class="nav-link fw-bold" id="review-tab" data-bs-toggle="tab" data-bs-target="#review-pane">Reviews ({{ count($productReviews) }})</button>
      </li>
      <li class="nav-item">
        <button class="nav-link fw-bold" id="shipping-tab" data-bs-toggle="tab" data-bs-target="#shipping-pane">Delivery & Returns</button>
      </li>
    </ul>

    <div class="tab-content" id="productTabsContent">
      <!-- Description Tab -->
      <div class="tab-pane fade show active" id="desc-pane">
        <p class="text-secondary leading-relaxed fs-6">{{ $product['description'] }}</p>
      </div>

      <!-- Specifications Tab -->
      <div class="tab-pane fade" id="spec-pane">
        <table class="table table-striped table-bordered max-w-600">
          <tbody>
            @foreach($product['specifications'] ?? [] as $key => $val)
              <tr>
                <th class="w-35 text-dark">{{ $key }}</th>
                <td class="text-secondary">{{ $val }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <!-- Reviews Tab -->
      <div class="tab-pane fade" id="review-pane">
        <div class="row g-4">
          <div class="col-lg-7">
            <h5 class="fw-bold mb-3">Customer Feedback</h5>
            @foreach($productReviews as $rev)
              <div class="border-bottom pb-3 mb-3">
                <div class="d-flex align-items-center justify-content-between mb-1">
                  <strong class="text-dark">{{ $rev['user_name'] }}</strong>
                  <small class="text-muted">{{ $rev['date'] }}</small>
                </div>
                <div class="rating-stars small mb-1">⭐ {{ $rev['rating'] }}.0</div>
                <h6 class="fw-bold text-emerald mb-1">{{ $rev['title'] }}</h6>
                <p class="text-muted small mb-0">{{ $rev['comment'] }}</p>
              </div>
            @endforeach
          </div>

          <!-- Add Review Demo Form -->
          <div class="col-lg-5">
            <div class="bg-light p-3 rounded-3">
              <h6 class="fw-bold mb-3">Write a Customer Review</h6>
              <form onsubmit="event.preventDefault(); AppStore.showToast('Thank you! Your review has been submitted for approval.'); this.reset();">
                <div class="mb-2">
                  <label class="form-label small fw-bold">Your Name</label>
                  <input type="text" class="form-control form-control-sm" required>
                </div>
                <div class="mb-2">
                  <label class="form-label small fw-bold">Rating</label>
                  <select class="form-select form-select-sm">
                    <option value="5">⭐⭐⭐⭐⭐ (5/5)</option>
                    <option value="4">⭐⭐⭐⭐ (4/5)</option>
                  </select>
                </div>
                <div class="mb-2">
                  <label class="form-label small fw-bold">Review Title</label>
                  <input type="text" class="form-control form-control-sm" required>
                </div>
                <div class="mb-3">
                  <label class="form-label small fw-bold">Your Comments</label>
                  <textarea class="form-control form-control-sm" rows="3" required></textarea>
                </div>
                <button type="submit" class="btn btn-emerald btn-sm w-100 fw-bold">Submit Review</button>
              </form>
            </div>
          </div>
        </div>
      </div>

      <!-- Shipping Tab -->
      <div class="tab-pane fade" id="shipping-pane">
        <h6 class="fw-bold text-emerald mb-2"><i class="fa-solid fa-truck me-2"></i> Fast Nationwide Delivery</h6>
        <p class="text-secondary small mb-3">We deliver across all 64 districts in Bangladesh. Orders within Dhaka are delivered within 24-48 hours. Outside Dhaka takes 2-4 business days.</p>
        <h6 class="fw-bold text-emerald mb-2"><i class="fa-solid fa-rotate-left me-2"></i> 7 Days Money-Back Guarantee</h6>
        <p class="text-secondary small mb-0">If you receive a defective or damaged product, simply contact our support line within 7 days for an instant replacement or full refund.</p>
      </div>
    </div>
  </div>

  <!-- RELATED PRODUCTS -->
  @if(!empty($relatedProducts))
    <section class="mb-5">
      <x-section-header title="Related Islamic Products" subtitle="You might also like these items from this category" icon="fa-box-open" />
      <div class="row g-3">
        @foreach(array_slice($relatedProducts, 0, 4) as $relItem)
          <div class="col-6 col-md-3">
            <x-product-card :product="$relItem" />
          </div>
        @endforeach
      </div>
    </section>
  @endif

</div>
@endsection

@section('scripts')
<script>
  let selectedVariantValue = null;

  function selectVariant(btn, type, val) {
    const parent = btn.parentElement;
    parent.querySelectorAll('.variant-opt-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    selectedVariantValue = val;
  }

  function addDetailToCart() {
    const product = {!! $productJson !!};
    const qty = parseInt(document.getElementById('detail-qty-input').value) || 1;
    AppStore.addToCart(product, qty, selectedVariantValue);
  }

  document.addEventListener('DOMContentLoaded', () => {
    AppStore.addRecentlyViewed({!! $productJson !!});
  });
</script>
@endsection
