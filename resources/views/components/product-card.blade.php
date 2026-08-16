@props(['product'])

@php
  $finalPrice = $product['discount_price'] ?? $product['price'];
  $hasDiscount = !empty($product['discount_price']) && $product['discount_price'] < $product['price'];
  $productJson = json_encode($product);
@endphp

<div class="product-card">
  <div class="product-badge-group">
    @if($hasDiscount)
      <span class="badge-discount">-{{ $product['discount_percentage'] }}%</span>
    @endif
    @if(!empty($product['featured']))
      <span class="badge-featured">Featured</span>
    @endif
  </div>

  <div class="product-action-buttons">
    <button class="btn-action-icon" onclick='AppStore.toggleWishlist({!! $productJson !!})' title="Wishlist">
      <i class="fa-regular fa-heart"></i>
    </button>
    <button class="btn-action-icon" onclick='AppStore.toggleCompare({!! $productJson !!})' title="Compare">
      <i class="fa-solid fa-code-compare"></i>
    </button>
    <button class="btn-action-icon" onclick='openQuickView({!! $productJson !!})' title="Quick View">
      <i class="fa-regular fa-eye"></i>
    </button>
  </div>

  <a href="{{ route('product.show', $product['slug']) }}" class="product-img-wrapper">
    <img src="{{ $product['images'][0] ?? 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?q=80&w=600' }}" alt="{{ $product['name'] }}" loading="lazy">
  </a>

  <div class="product-card-body">
    <a href="{{ route('category.show', $product['category_slug'] ?? '') }}" class="product-category-link">
      {{ $product['category'] }}
    </a>
    <a href="{{ route('product.show', $product['slug']) }}" class="product-title-link">
      {{ $product['name'] }}
    </a>

    <div class="rating-stars mb-2">
      ⭐ {{ $product['rating'] ?? 5.0 }} <small class="text-muted">({{ $product['review_count'] ?? 12 }})</small>
    </div>

    <div class="price-wrapper">
      <span class="current-price">৳{{ $finalPrice }}</span>
      @if($hasDiscount)
        <span class="original-price">৳{{ $product['price'] }}</span>
      @endif
    </div>

    <button class="btn btn-add-cart" onclick='AppStore.addToCart({!! $productJson !!})'>
      <i class="fa-solid fa-cart-shopping me-1"></i> Add to Cart
    </button>
  </div>
</div>
