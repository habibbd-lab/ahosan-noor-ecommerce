@php
  $currentRoute = Route::currentRouteName();
@endphp

<aside id="adminSidebar" class="admin-sidebar">
  <!-- Brand Header -->
  <div class="admin-sidebar-brand">
    <a href="{{ route('admin.dashboard') }}" class="admin-brand-logo">
      <i class="fa-solid fa-kaaba text-warning"></i>
      <span class="custom-brand-name">Ahosan Noor MartStore</span> <small class="text-white-50 font-weight-normal">Admin</small>
    </a>
  </div>

  <!-- Navigation Items -->
  <nav class="admin-sidebar-nav">
    <div class="nav-category-header">Main Overview</div>
    <a href="{{ route('admin.dashboard') }}" class="admin-nav-item {{ $currentRoute == 'admin.dashboard' ? 'active' : '' }}">
      <i class="fa-solid fa-chart-pie"></i>
      <span>Dashboard</span>
    </a>

    <div class="nav-category-header">Catalog & Inventory</div>
    <a href="{{ route('admin.products') }}" class="admin-nav-item {{ $currentRoute == 'admin.products' ? 'active' : '' }}">
      <i class="fa-solid fa-box-open"></i>
      <span>Products</span>
    </a>
    <a href="{{ route('admin.categories') }}" class="admin-nav-item {{ $currentRoute == 'admin.categories' ? 'active' : '' }}">
      <i class="fa-solid fa-layer-group"></i>
      <span>Categories</span>
    </a>

    <div class="nav-category-header">Sales & Customers</div>
    <a href="{{ route('admin.orders') }}" class="admin-nav-item {{ $currentRoute == 'admin.orders' ? 'active' : '' }}">
      <i class="fa-solid fa-cart-shopping"></i>
      <span>Orders</span>
    </a>
    <a href="{{ route('admin.customers') }}" class="admin-nav-item {{ $currentRoute == 'admin.customers' ? 'active' : '' }}">
      <i class="fa-solid fa-users"></i>
      <span>Customers</span>
    </a>

    <div class="nav-category-header">Marketing & Engagement</div>
    <a href="{{ route('admin.coupons') }}" class="admin-nav-item {{ $currentRoute == 'admin.coupons' ? 'active' : '' }}">
      <i class="fa-solid fa-ticket"></i>
      <span>Coupons</span>
    </a>
    <a href="{{ route('admin.reviews') }}" class="admin-nav-item {{ $currentRoute == 'admin.reviews' ? 'active' : '' }}">
      <i class="fa-solid fa-star"></i>
      <span>Product Reviews</span>
    </a>
    <a href="{{ route('admin.banners') }}" class="admin-nav-item {{ $currentRoute == 'admin.banners' ? 'active' : '' }}">
      <i class="fa-solid fa-images"></i>
      <span>Banners & Sliders</span>
    </a>

    <div class="nav-category-header">Analytics & Store</div>
    <a href="{{ route('admin.reports') }}" class="admin-nav-item {{ $currentRoute == 'admin.reports' ? 'active' : '' }}">
      <i class="fa-solid fa-chart-column"></i>
      <span>Reports & Sales</span>
    </a>
    <a href="{{ route('admin.store-management') }}" class="admin-nav-item {{ $currentRoute == 'admin.store-management' ? 'active' : '' }}">
      <i class="fa-solid fa-store"></i>
      <span>Store Management</span>
    </a>
    <a href="{{ route('admin.settings') }}" class="admin-nav-item {{ $currentRoute == 'admin.settings' ? 'active' : '' }}">
      <i class="fa-solid fa-sliders"></i>
      <span>Settings</span>
    </a>
  </nav>

  <!-- Footer Quick Actions -->
  <div class="admin-sidebar-footer">
    <a href="{{ route('home') }}" target="_blank" class="btn btn-outline-light btn-sm w-100 font-weight-700">
      <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> Visit Live Store
    </a>
  </div>
</aside>
