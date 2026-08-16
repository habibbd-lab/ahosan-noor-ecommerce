@props(['categories' => []])

<nav class="mega-menu-nav d-none d-lg-block">
  <div class="container">
    <ul class="nav">
      <li class="nav-item">
        <a class="nav-link active" href="{{ route('home') }}">
          <i class="fa-solid fa-house me-1 text-warning"></i> Home
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="{{ route('shop') }}">
          <i class="fa-solid fa-store me-1"></i> All Products
        </a>
      </li>

      <!-- Categories Mega Menu Dropdown -->
      <li class="nav-item dropdown position-static">
        <a class="nav-link dropdown-toggle" href="{{ route('categories.index') }}" data-bs-toggle="dropdown">
          <i class="fa-solid fa-layer-group me-1 text-warning"></i> Categories
        </a>
        <div class="dropdown-menu mega-dropdown-menu">
          <div class="row g-4">
            @foreach($categories as $category)
              <div class="col-3">
                <h6 class="fw-bold text-emerald border-bottom pb-2 mb-2 d-flex align-items-center gap-2">
                  <i class="fa-solid {{ $category['icon'] ?? 'fa-cube' }} text-warning"></i>
                  <a href="{{ route('category.show', $category['slug']) }}" class="text-emerald text-decoration-none">{{ $category['name'] }}</a>
                </h6>
                <ul class="list-unstyled mb-0">
                  @foreach(array_slice($category['subcategories'], 0, 5) as $sub)
                    <li class="py-1">
                      <a href="{{ route('category.subcategory', [$category['slug'], $sub['slug']]) }}" class="text-muted text-decoration-none small hover-emerald">
                        • {{ $sub['name'] }}
                      </a>
                    </li>
                  @endforeach
                </ul>
              </div>
            @endforeach
          </div>
        </div>
      </li>

      <li class="nav-item">
        <a class="nav-link text-warning fw-bold" href="{{ route('shop.deals') }}">
          <i class="fa-solid fa-bolt me-1"></i> Flash Deals
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="{{ route('shop.new-arrivals') }}">
          <i class="fa-solid fa-sparkles me-1"></i> New Arrivals
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="{{ route('shop.best-sellers') }}">
          <i class="fa-solid fa-award me-1"></i> Best Sellers
        </a>
      </li>
      <li class="nav-item ms-auto">
        <a class="nav-link text-light" href="{{ route('contact') }}">
          <i class="fa-solid fa-headset me-1 text-warning"></i> Help & Support
        </a>
      </li>
    </ul>
  </div>
</nav>
