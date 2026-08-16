<header class="admin-navbar">
  <div class="d-flex align-items-center gap-3">
    <!-- Sidebar Mobile Toggle -->
    <button id="sidebarToggleBtn" class="sidebar-toggle-btn" type="button" aria-label="Toggle Sidebar">
      <i class="fa-solid fa-bars"></i>
    </button>

    <!-- Admin Global Search -->
    <div class="admin-search-box">
      <i class="fa-solid fa-magnifying-glass"></i>
      <input type="text" placeholder="Search orders, products, customers..." class="form-control">
    </div>
  </div>

  <!-- Right Actions & User Profile -->
  <div class="admin-header-actions">
    <!-- Hijri Calendar Indicator -->
    <div class="hijri-badge d-none d-md-flex">
      <i class="fa-solid fa-moon text-warning"></i>
      <span>29 Safar 1448 AH</span>
    </div>

    <!-- Notification Dropdown -->
    <div class="dropdown">
      <button class="icon-badge-btn" type="button" id="notificationsDropdown" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="fa-solid fa-bell"></i>
        <span class="badge-dot"></span>
      </button>
      <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-2 p-0" style="width: 320px;" aria-labelledby="notificationsDropdown">
        <li class="dropdown-header bg-emerald-subtle text-primary-emerald fw-bold py-3 px-3 d-flex justify-content-between align-items-center">
          <span>Notifications (3)</span>
          <a href="#" class="text-decoration-none text-muted fs-7">Mark all read</a>
        </li>
        <li>
          <a class="dropdown-item py-2 px-3 border-bottom d-flex align-items-start gap-3" href="{{ route('admin.orders') }}">
            <div class="bg-warning-subtle text-warning p-2 rounded-circle mt-1">
              <i class="fa-solid fa-cart-shopping"></i>
            </div>
            <div>
              <div class="fw-bold fs-7">New Order #ORD-2026-1002</div>
              <small class="text-muted">Ayesha Siddiqua placed ৳4,260 order</small>
              <div class="fs-8 text-muted mt-1">5 minutes ago</div>
            </div>
          </a>
        </li>
        <li>
          <a class="dropdown-item py-2 px-3 border-bottom d-flex align-items-start gap-3" href="{{ route('admin.products') }}">
            <div class="bg-danger-subtle text-danger p-2 rounded-circle mt-1">
              <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <div>
              <div class="fw-bold fs-7">Low Stock Warning</div>
              <small class="text-muted">Digital Tasbih Counter has 5 items left</small>
              <div class="fs-8 text-muted mt-1">1 hour ago</div>
            </div>
          </a>
        </li>
        <li>
          <a class="dropdown-item py-2 px-3 d-flex align-items-start gap-3" href="{{ route('admin.reviews') }}">
            <div class="bg-success-subtle text-success p-2 rounded-circle mt-1">
              <i class="fa-solid fa-star"></i>
            </div>
            <div>
              <div class="fw-bold fs-7">New 5-Star Review</div>
              <small class="text-muted">Tariqul I. reviewed Tajweed Quran</small>
              <div class="fs-8 text-muted mt-1">3 hours ago</div>
            </div>
          </a>
        </li>
      </ul>
    </div>

    <!-- Quick Action Dropdown -->
    <div class="dropdown">
      <button class="btn btn-emerald btn-sm dropdown-toggle font-weight-700 px-3 py-2" type="button" id="quickAddDropdown" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="fa-solid fa-plus me-1"></i> Quick Add
      </button>
      <ul class="dropdown-menu dropdown-menu-end shadow-md border-0 mt-2" aria-labelledby="quickAddDropdown">
        <li><a class="dropdown-item py-2" href="{{ route('admin.products') }}"><i class="fa-solid fa-box text-emerald-light me-2"></i> New Product</a></li>
        <li><a class="dropdown-item py-2" href="{{ route('admin.categories') }}"><i class="fa-solid fa-folder text-warning me-2"></i> New Category</a></li>
        <li><a class="dropdown-item py-2" href="{{ route('admin.coupons') }}"><i class="fa-solid fa-ticket text-info me-2"></i> New Coupon</a></li>
        <li><a class="dropdown-item py-2" href="{{ route('admin.banners') }}"><i class="fa-solid fa-image text-purple me-2"></i> New Banner</a></li>
      </ul>
    </div>

    <!-- User Profile Dropdown -->
    <div class="dropdown">
      <div class="admin-user-profile" id="userProfileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
        <div class="admin-avatar">
          <i class="fa-solid fa-user"></i>
        </div>
        <div class="d-none d-lg-block">
          <div class="fw-bold text-emerald-dark fs-7 leading-tight">Administrator</div>
          <div class="fs-8 text-muted">Super Admin</div>
        </div>
      </div>
      <ul class="dropdown-menu dropdown-menu-end shadow-md border-0 mt-2" aria-labelledby="userProfileDropdown">
        <li class="dropdown-header text-emerald-dark font-weight-700">Signed in as Admin</li>
        <li><a class="dropdown-item py-2" href="{{ route('admin.settings') }}"><i class="fa-solid fa-user-gear me-2"></i> Account Settings</a></li>
        <li><a class="dropdown-item py-2" href="{{ route('admin.store-management') }}"><i class="fa-solid fa-warehouse me-2"></i> Store Config</a></li>
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item py-2 text-danger" href="{{ route('home') }}"><i class="fa-solid fa-power-off me-2"></i> Exit Admin</a></li>
      </ul>
    </div>
  </div>
</header>
