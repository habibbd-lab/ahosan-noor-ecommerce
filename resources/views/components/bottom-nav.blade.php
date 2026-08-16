<div class="mobile-bottom-nav d-lg-none">
  <a href="{{ route('home') }}" class="mobile-nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
    <i class="fa-solid fa-house"></i>
    <span>Home</span>
  </a>
  <a href="{{ route('shop') }}" class="mobile-nav-item {{ request()->routeIs('shop') ? 'active' : '' }}">
    <i class="fa-solid fa-store"></i>
    <span>Shop</span>
  </a>
  <a href="{{ route('categories.index') }}" class="mobile-nav-item {{ request()->routeIs('categories.*') ? 'active' : '' }}">
    <i class="fa-solid fa-layer-group"></i>
    <span>Categories</span>
  </a>
  <a href="{{ route('wishlist.index') }}" class="mobile-nav-item {{ request()->routeIs('wishlist.*') ? 'active' : '' }}">
    <i class="fa-solid fa-heart"></i>
    <span>Wishlist</span>
  </a>
  <a href="{{ route('cart.index') }}" class="mobile-nav-item {{ request()->routeIs('cart.*') ? 'active' : '' }}">
    <i class="fa-solid fa-basket-shopping"></i>
    <span>Cart</span>
  </a>
</div>
