@props(['settings' => [], 'categories' => []])

<footer class="site-footer">
  <div class="container">
    <div class="row g-4">
      <!-- Store Info -->
      <div class="col-lg-4 col-md-6">
        <a href="{{ route('home') }}" class="d-inline-flex align-items-center gap-2 text-white text-decoration-none fs-3 fw-bold mb-3">
          <i class="fa-solid fa-kaaba text-warning"></i> Ahosan Noor Mart
        </a>
        <p class="small text-white-50 mb-3">
          {{ $settings['tagline'] ?? 'Your Trusted Destination for Authentic Islamic Products & Sunnah Lifestyle.' }}
        </p>
        <ul class="list-unstyled small text-white-50">
          <li class="mb-2"><i class="fa-solid fa-location-dot me-2 text-warning"></i> {{ $settings['address'] ?? 'Sirajganj, Rajshahi, Bangladesh 🇧🇩' }}</li>
          <li class="mb-2"><i class="fa-solid fa-phone me-2 text-warning"></i> {{ $settings['phone'] ?? '+880 1742-757448' }}</li>
          <li class="mb-2"><i class="fa-solid fa-envelope me-2 text-warning"></i> {{ $settings['email'] ?? 'mdhasanhabibh@gmail.com' }}</li>
<li class="mb-2">
    <i class="fa-solid fa-globe me-2 text-warning"></i>
    <a href="{{ $settings['website'] ?? 'https://hasan1h2.github.io/portfolio/' }}"
       target="_blank"
       rel="noopener noreferrer"
       class="text-white-50 text-decoration-none">
        {{ $settings['website'] ?? 'https://hasan1h2.github.io/portfolio/' }}
    </a>
</li>
        </ul>
      </div>

      <!-- Quick Navigation Links -->
      <div class="col-lg-2 col-md-6">
        <h5>Quick Links</h5>
        <ul class="list-unstyled small mb-0">
          <li class="mb-2"><a href="{{ route('home') }}">Home</a></li>
          <li class="mb-2"><a href="{{ route('shop') }}">Shop All Products</a></li>
          <li class="mb-2"><a href="{{ route('categories.index') }}">Categories</a></li>
          <li class="mb-2"><a href="{{ route('shop.deals') }}">Flash Deals</a></li>
          <li class="mb-2"><a href="{{ route('shop.new-arrivals') }}">New Arrivals</a></li>
          <li class="mb-2"><a href="{{ route('about') }}">About Us</a></li>
        </ul>
      </div>

      <!-- Top Categories -->
      <div class="col-lg-3 col-md-6">
        <h5>Product Categories</h5>
        <ul class="list-unstyled small mb-0">
          @foreach(array_slice($categories, 0, 6) as $cat)
            <li class="mb-2"><a href="{{ route('category.show', $cat['slug']) }}">{{ $cat['name'] }}</a></li>
          @endforeach
        </ul>
      </div>

      <!-- Customer Support & Newsletter -->
      <div class="col-lg-3 col-md-6">
        <h5>Newsletter</h5>
        <p class="small text-white-50 mb-3">Subscribe for spiritual tips, new Quran arrivals & Ramadan special discounts.</p>
        <form onsubmit="event.preventDefault(); AppStore.showToast('Thank you for subscribing to our newsletter!'); this.reset();">
          <div class="input-group mb-3">
            <input type="email" class="form-control form-control-sm border-0" placeholder="Your Email Address" required>
            <button class="btn btn-gold btn-sm px-3" type="submit">Join</button>
          </div>
        </form>

        <h5 class="mt-4 mb-2">Customer Care</h5>
        <ul class="list-unstyled small text-white-50">
          <li class="mb-1"><a href="{{ route('faq') }}">FAQ</a></li>
          <li class="mb-1"><a href="{{ route('shipping') }}">Shipping Policy</a></li>
          <li class="mb-1"><a href="{{ route('return-policy') }}">Return & Refund Policy</a></li>
          <li class="mb-1"><a href="{{ route('terms') }}">Terms & Conditions</a></li>
        </ul>
      </div>
    </div>

    <!-- Footer Bottom Bar -->
    <div class="footer-bottom d-flex flex-column flex-md-row align-items-center justify-content-between text-white-50">
      <div>
        © {{ date('Y') }} <strong>Ahosan Noor Mart Islamic E-Commerce</strong>. All rights reserved.
      </div>
     <div class="d-flex gap-3 fs-5 mt-3 mt-md-0">
  <a href="https://facebook.com/" target="_blank" rel="noopener noreferrer" class="text-warning">
    <i class="fa-brands fa-facebook"></i>
  </a>

  <a href="https://youtube.com/" target="_blank" rel="noopener noreferrer" class="text-warning">
    <i class="fa-brands fa-youtube"></i>
  </a>

  <a href="https://instagram.com/" target="_blank" rel="noopener noreferrer" class="text-warning">
    <i class="fa-brands fa-instagram"></i>
  </a>

  <a href="https://wa.me/8801742757448" target="_blank" rel="noopener noreferrer" class="text-warning">
    <i class="fa-brands fa-whatsapp"></i>
  </a>
</div>
    </div>
  </div>
</footer>
