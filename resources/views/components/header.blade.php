@props(['categories' => [], 'settings' => [], 'allProducts' => []])

<header class="main-header border-bottom">
  <div class="container py-3">
    <div class="row align-items-center">
      <!-- Mobile menu trigger & Logo -->
      <div class="col-6 col-lg-3 d-flex align-items-center gap-3">
        <button class="btn btn-outline-secondary d-lg-none border-0 fs-4 p-1" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileNavOffcanvas">
          <i class="fa-solid fa-bars"></i>
        </button>
        <a href="{{ route('home') }}" class="brand-logo-text d-flex align-items-center gap-2">
          <i class="fa-solid fa-kaaba text-warning fs-3"></i>
          <span>Ahosan Noor Mart</span> <small class="fs-6 text-muted font-normal">Store</small>
        </a>
      </div>

      <!-- Desktop Search Bar with Live Suggestions -->
      <div class="col-12 col-lg-6 my-2 my-lg-0 position-relative">
        <form action="{{ route('shop') }}" method="GET" class="position-relative">
          <div class="input-group">
            <input type="text" name="search" id="header-search-input" class="form-control form-control-lg border-emerald shadow-none ps-4 rounded-start-pill" placeholder="Search Quran, Panjabi, Prayer Mat, Dates, Attar..." autocomplete="off">
            <button class="btn btn-emerald btn-lg px-4 rounded-end-pill" type="submit">
              <i class="fa-solid fa-magnifying-glass me-1"></i> Search
            </button>
          </div>
        </form>
        <!-- Live search results container -->
        <div id="header-search-results" class="position-absolute top-100 start-0 end-0 bg-white shadow-lg rounded-3 mt-1 overflow-hidden" style="display: none; z-index: 1050; max-height: 380px; overflow-y: auto;">
        </div>
      </div>

      <!-- Account & Cart Actions -->
      <div class="col-6 col-lg-3 d-flex align-items-center justify-content-end gap-3">
        <a href="{{ route('compare.index') }}" class="btn btn-light position-relative rounded-circle p-2 px-3 border" title="Compare">
          <i class="fa-solid fa-code-compare text-emerald"></i>
          <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark compare-counter-badge">0</span>
        </a>

        <a href="{{ route('wishlist.index') }}" class="btn btn-light position-relative rounded-circle p-2 px-3 border" title="Wishlist">
          <i class="fa-regular fa-heart text-danger"></i>
          <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger text-white wishlist-counter-badge">0</span>
        </a>

        <button class="btn btn-emerald rounded-pill px-3 py-2 d-flex align-items-center gap-2 shadow-sm" type="button" data-bs-toggle="offcanvas" data-bs-target="#miniCartOffcanvas">
          <i class="fa-solid fa-basket-shopping fs-5"></i>
          <span class="d-none d-sm-inline fw-bold">Cart</span>
          <span class="badge bg-warning text-dark rounded-circle cart-counter-badge">0</span>
        </button>

        <div class="dropdown d-none d-lg-block">
          <button class="btn btn-outline-dark rounded-circle p-2 px-3 dropdown-toggle shadow-none" type="button" data-bs-toggle="dropdown">
            <i class="fa-regular fa-user"></i>
          </button>
          <ul class="dropdown-menu dropdown-menu-end shadow-md border-0 mt-2">
            <li><a class="dropdown-item py-2" href="{{ route('account.profile') }}"><i class="fa-solid fa-user-circle me-2 text-emerald"></i> My Profile</a></li>
            <li><a class="dropdown-item py-2" href="{{ route('account.orders') }}"><i class="fa-solid fa-box-archive me-2 text-emerald"></i> Order History</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item py-2" href="{{ route('login') }}"><i class="fa-solid fa-right-to-bracket me-2 text-primary"></i> Login</a></li>
            <li><a class="dropdown-item py-2" href="{{ route('register') }}"><i class="fa-solid fa-user-plus me-2 text-success"></i> Register</a></li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</header>
