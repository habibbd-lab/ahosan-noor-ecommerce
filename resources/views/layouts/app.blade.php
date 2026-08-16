<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Al-Bayan — Premium Islamic E-Commerce Store')</title>
  <meta name="description" content="@yield('meta_description', 'Authentic Islamic E-Commerce platform for Quran Sharif, Prayer Mats, Jubba, Attar, Halal Food, Ramadan & Hajj Essentials.')">
  
  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Bootstrap 5 CSS CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- FontAwesome 6 CDN -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  
  <!-- Custom Design System CSS -->
  <link href="{{ asset('assets/css/custom.css') }}" rel="stylesheet">

  @yield('styles')
</head>
<body>

  <!-- Top Announcement Bar -->
  <x-announcement-bar :settings="$settings ?? []" />

  <!-- Main Header -->
  <x-header :categories="$categories ?? []" :settings="$settings ?? []" />

  <!-- Mega Menu Navigation (Desktop) -->
  <x-mega-menu :categories="$categories ?? []" />

  <!-- Page Content Container -->
  <main class="py-4">
    @yield('content')
  </main>

  <!-- Site Footer -->
  <x-footer :settings="$settings ?? []" :categories="$categories ?? []" />

  <!-- Offcanvas Components & Modals -->
  <x-mobile-nav :categories="$categories ?? []" />
  <x-mini-cart-drawer />
  <x-quick-view-modal />
  <x-toast-container />
  <x-bottom-nav />

  <!-- Inject static products data into JavaScript global context for live search -->
  <script>
    window.allProductsData = {!! json_encode($allProducts ?? \App\Services\StaticDataService::getProducts()) !!};
  </script>

  <!-- Bootstrap 5 JS Bundle CDN -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  
  <!-- Store & UI JavaScript -->
  <script src="{{ asset('assets/js/store.js') }}"></script>
  <script src="{{ asset('assets/js/app.js') }}"></script>

  @yield('scripts')
</body>
</html>
