@extends('layouts.app')

@section('title', 'Al-Bayan — Premium Islamic E-Commerce Store')

@section('content')
<div class="container">

  <!-- HERO SLIDER SECTION -->
  <div class="row mb-5">
    <div class="col-lg-8 mb-4 mb-lg-0">
      <div id="heroCarousel" class="carousel slide hero-slider-section" data-bs-ride="carousel">
        <div class="carousel-inner">
          @foreach($banners['hero_sliders'] ?? [] as $index => $hero)
            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
              <div class="hero-slide-item" style="background-image: url('{{ $hero['image'] }}');">
                <div class="hero-slide-overlay"></div>
                <div class="hero-content">
                  <span class="hero-badge mb-3 d-inline-block">{{ $hero['badge'] }}</span>
                  <h1 class="display-5 fw-extrabold mb-3">{{ $hero['title'] }}</h1>
                  <p class="fs-6 opacity-90 mb-4">{{ $hero['subtitle'] }}</p>
                  <a href="{{ $hero['button_url'] }}" class="btn btn-gold btn-lg px-4 rounded-pill shadow">
                    {{ $hero['button_text'] }} <i class="fa-solid fa-arrow-right ms-2"></i>
                  </a>
                </div>
              </div>
            </div>
          @endforeach
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
        </button>
      </div>
    </div>

    <!-- Side Promotional Banners -->
    <div class="col-lg-4 d-flex flex-column gap-3">
      @foreach($banners['promo_banners'] ?? [] as $promo)
        <div class="card border-0 rounded-4 overflow-hidden shadow-sm flex-grow-1 position-relative text-white min-h-200" style="background-image: url('{{ $promo['image'] }}'); background-size: cover; background-position: center; min-height: 190px;">
          <div class="position-absolute inset-0 bg-dark opacity-60" style="background: rgba(4, 56, 42, 0.75);"></div>
          <div class="card-body position-relative z-1 d-flex flex-column justify-content-center p-4">
            <h5 class="fw-bold text-warning mb-1">{{ $promo['title'] }}</h5>
            <p class="small mb-3 text-light">{{ $promo['subtitle'] }}</p>
            <div>
              <a href="{{ $promo['url'] }}" class="btn btn-sm btn-outline-light rounded-pill px-3">
                {{ $promo['button_text'] }} <i class="fa-solid fa-arrow-right ms-1"></i>
              </a>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>

  <!-- TRUST & SERVICE FEATURES BAR -->
  <div class="row g-3 mb-5">
    <div class="col-6 col-md-3">
      <div class="feature-box d-flex align-items-center gap-3">
        <div class="feature-icon"><i class="fa-solid fa-shield-halal"></i></div>
        <div>
          <h6 class="fw-bold mb-0">100% Halal & Authentic</h6>
          <small class="text-muted">Direct from publishers</small>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="feature-box d-flex align-items-center gap-3">
        <div class="feature-icon"><i class="fa-solid fa-truck-fast"></i></div>
        <div>
          <h6 class="fw-bold mb-0">Fast Delivery</h6>
          <small class="text-muted">Nationwide shipping</small>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="feature-box d-flex align-items-center gap-3">
        <div class="feature-icon"><i class="fa-solid fa-rotate-left"></i></div>
        <div>
          <h6 class="fw-bold mb-0">7 Days Return</h6>
          <small class="text-muted">Hassle-free exchange</small>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="feature-box d-flex align-items-center gap-3">
        <div class="feature-icon"><i class="fa-solid fa-headset"></i></div>
        <div>
          <h6 class="fw-bold mb-0">Dedicated Support</h6>
          <small class="text-muted">Support team online</small>
        </div>
      </div>
    </div>
  </div>

  <!-- FEATURED CATEGORIES -->
  <section class="mb-5">
    <x-section-header title="Browse Categories" subtitle="Explore our wide range of authentic Islamic collections" icon="fa-layer-group" link="{{ route('categories.index') }}" />

    <div class="row g-3">
      @foreach($categories as $category)
        <div class="col-6 col-md-4 col-lg-2-4">
          <x-category-card :category="$category" />
        </div>
      @endforeach
    </div>
  </section>

  <!-- FLASH DEALS WITH COUNTDOWN -->
  <section class="mb-5 bg-emerald-subtle p-4 rounded-4 border">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4">
      <div>
        <h3 class="fw-extrabold text-emerald mb-1 d-flex align-items-center gap-2">
          <i class="fa-solid fa-bolt text-warning animate-bounce"></i> Flash Deals & Discounts
        </h3>
        <p class="text-muted mb-0 small">Limited time special prices on Quran, Janamaz, Attar & Gift Sets</p>
      </div>
      <div class="d-flex align-items-center gap-2 mt-3 mt-md-0">
        <span class="fw-bold text-dark me-2">Offer Ends In:</span>
        <span class="badge bg-dark fs-6 px-3 py-2">14h : 32m : 45s</span>
      </div>
    </div>

    <div class="row g-3">
      @foreach($flashDeals as $product)
        <div class="col-6 col-md-4 col-lg-3">
          <x-product-card :product="$product" />
        </div>
      @endforeach
    </div>
  </section>

  <!-- BEST SELLERS -->
  <section class="mb-5">
    <x-section-header title="Best Selling Products" subtitle="Most loved and popular items by our valued customers" icon="fa-award" link="{{ route('shop.best-sellers') }}" />

    <div class="row g-3">
      @foreach($bestSellers as $product)
        <div class="col-6 col-md-4 col-lg-3">
          <x-product-card :product="$product" />
        </div>
      @endforeach
    </div>
  </section>

  <!-- SEASONAL ISLAMIC CAMPAIGN BANNER -->
  @if(!empty($banners['seasonal_campaign']))
    @php $campaign = $banners['seasonal_campaign']; @endphp
    <section class="mb-5">
      <div class="card border-0 rounded-4 overflow-hidden shadow-md text-white" style="background-image: url('{{ $campaign['image'] }}'); background-size: cover; background-position: center; min-height: 280px;">
        <div class="position-absolute inset-0" style="background: linear-gradient(90deg, rgba(6, 78, 59, 0.95) 0%, rgba(6, 78, 59, 0.7) 100%);"></div>
        <div class="card-body position-relative z-1 d-flex flex-column justify-content-center p-4 p-md-5 max-w-600">
          <span class="badge bg-warning text-dark font-bold mb-2 align-self-start">Special Campaign</span>
          <h2 class="fw-extrabold mb-2 text-warning">{{ $campaign['title'] }}</h2>
          <p class="fs-6 opacity-90 mb-4">{{ $campaign['subtitle'] }}</p>
          <div>
            <a href="{{ $campaign['url'] }}" class="btn btn-gold btn-lg px-4 rounded-pill fw-bold shadow">
              {{ $campaign['button_text'] }} <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
          </div>
        </div>
      </div>
    </section>
  @endif

  <!-- NEW ARRIVALS -->
  <section class="mb-5">
    <x-section-header title="New Arrivals" subtitle="Recently added products to our store" icon="fa-sparkles" link="{{ route('shop.new-arrivals') }}" />

    <div class="row g-3">
      @foreach($newArrivals as $product)
        <div class="col-6 col-md-4 col-lg-3">
          <x-product-card :product="$product" />
        </div>
      @endforeach
    </div>
  </section>

  <!-- CUSTOMER REVIEWS & TESTIMONIALS -->
  <section class="mb-5 py-4 bg-white rounded-4 border px-4">
    <x-section-header title="Customer Reviews" subtitle="What our brothers & sisters say about Al-Bayan Store" icon="fa-comments" />

    <div class="row g-4">
      @foreach($reviews as $rev)
        <div class="col-md-6 col-lg-3">
          <div class="card h-100 border-0 bg-light p-3 rounded-3">
            <div class="d-flex align-items-center gap-3 mb-2">
              <img src="{{ $rev['avatar'] }}" class="rounded-circle" style="width: 45px; height: 45px; object-fit: cover;">
              <div>
                <h6 class="fw-bold mb-0 text-dark">{{ $rev['user_name'] }}</h6>
                <div class="rating-stars small">⭐ {{ $rev['rating'] }}.0</div>
              </div>
            </div>
            <h6 class="fw-bold small text-emerald mb-1">"{{ $rev['title'] }}"</h6>
            <p class="small text-muted mb-0">"{{ $rev['comment'] }}"</p>
          </div>
        </div>
      @endforeach
    </div>
  </section>

</div>
@endsection
