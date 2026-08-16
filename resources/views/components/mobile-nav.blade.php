@props(['categories' => []])

<div class="offcanvas offcanvas-start" tabindex="-1" id="mobileNavOffcanvas" aria-labelledby="mobileNavLabel">
  <div class="offcanvas-header bg-emerald text-white">
    <h5 class="offcanvas-title d-flex align-items-center gap-2" id="mobileNavLabel">
      <i class="fa-solid fa-kaaba text-warning"></i> Al-Bayan Navigation
    </h5>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body p-0">
    <div class="list-group list-group-flush">
      <a href="{{ route('home') }}" class="list-group-item list-group-item-action py-3 fw-bold">
        <i class="fa-solid fa-house me-2 text-emerald"></i> Home
      </a>
      <a href="{{ route('shop') }}" class="list-group-item list-group-item-action py-3 fw-bold">
        <i class="fa-solid fa-store me-2 text-emerald"></i> Shop All Products
      </a>
      <a href="{{ route('shop.deals') }}" class="list-group-item list-group-item-action py-3 fw-bold text-danger">
        <i class="fa-solid fa-bolt me-2 text-warning"></i> Flash Deals
      </a>
      <a href="{{ route('shop.new-arrivals') }}" class="list-group-item list-group-item-action py-3 fw-bold">
        <i class="fa-solid fa-sparkles me-2 text-emerald"></i> New Arrivals
      </a>
      <a href="{{ route('shop.best-sellers') }}" class="list-group-item list-group-item-action py-3 fw-bold">
        <i class="fa-solid fa-award me-2 text-emerald"></i> Best Sellers
      </a>

      <!-- Category Accordion for Mobile -->
      <div class="px-3 pt-3 pb-1 text-muted small fw-bold text-uppercase">Categories</div>
      @foreach($categories as $cat)
        <div class="accordion accordion-flush" id="acc-cat-{{ $cat['id'] }}">
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed py-2 text-dark font-normal" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-cat-{{ $cat['id'] }}">
                <i class="fa-solid {{ $cat['icon'] ?? 'fa-folder' }} me-2 text-emerald"></i> {{ $cat['name'] }}
              </button>
            </h2>
            <div id="collapse-cat-{{ $cat['id'] }}" class="accordion-collapse collapse">
              <div class="accordion-body py-1 ps-4">
                <ul class="list-unstyled mb-0">
                  <li class="py-1">
                    <a href="{{ route('category.show', $cat['slug']) }}" class="text-emerald fw-bold text-decoration-none small">
                      All {{ $cat['name'] }}
                    </a>
                  </li>
                  @foreach($cat['subcategories'] as $sub)
                    <li class="py-1">
                      <a href="{{ route('category.subcategory', [$cat['slug'], $sub['slug']]) }}" class="text-secondary text-decoration-none small">
                        • {{ $sub['name'] }}
                      </a>
                    </li>
                  @endforeach
                </ul>
              </div>
            </div>
          </div>
        </div>
      @endforeach

      <div class="px-3 pt-3 pb-1 text-muted small fw-bold text-uppercase">Account & Support</div>
      <a href="{{ route('account.profile') }}" class="list-group-item list-group-item-action py-2"><i class="fa-solid fa-user me-2 text-emerald"></i> My Account</a>
      <a href="{{ route('account.orders') }}" class="list-group-item list-group-item-action py-2"><i class="fa-solid fa-box-archive me-2 text-emerald"></i> My Orders</a>
      <a href="{{ route('about') }}" class="list-group-item list-group-item-action py-2"><i class="fa-solid fa-circle-info me-2 text-emerald"></i> About Us</a>
      <a href="{{ route('contact') }}" class="list-group-item list-group-item-action py-2"><i class="fa-solid fa-headset me-2 text-emerald"></i> Contact Support</a>
    </div>
  </div>
</div>
