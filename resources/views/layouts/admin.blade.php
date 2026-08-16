<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Admin Dashboard — Al-Bayan Islamic Store')</title>
  <meta name="description" content="Al-Bayan Islamic E-Commerce Admin Control Panel">

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Bootstrap 5 CSS CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- FontAwesome 6 CDN -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

  <!-- Custom Admin CSS -->
  <link href="{{ asset('assets/css/admin.css') }}" rel="stylesheet">

  <!-- Chart.js CDN -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  @yield('styles')
</head>
<body class="admin-body">

  <!-- Sidebar Backdrop for Mobile -->
  <div id="sidebarBackdrop" class="position-fixed inset-0 bg-dark opacity-50 z-1030 d-none"></div>

  <!-- Responsive Desktop Sidebar Component -->
  <x-admin.sidebar />

  <!-- Main Content Wrapper -->
  <div class="admin-main-wrapper">
    <!-- Top Navbar Component -->
    <x-admin.navbar />

    <!-- Content Container -->
    <main class="admin-content-container">
      @yield('content')
    </main>

    <!-- Admin Footer -->
    <footer class="admin-footer">
      <div>
        <strong>Al-Bayan Islamic E-Commerce Dashboard</strong> &copy; {{ date('Y') }} All Rights Reserved.
      </div>
      <div>
        <span class="badge bg-emerald-subtle text-primary-emerald font-weight-700 px-3 py-1 rounded-pill">v2.4 Pro</span>
      </div>
    </footer>
  </div>

  <!-- Toast Notification Container -->
  <div id="adminToastContainer" class="toast-container position-fixed bottom-0 end-0 p-3 z-1090"></div>

  <!-- Bootstrap 5 Bundle JS CDN -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Admin Custom JS -->
  <script src="{{ asset('assets/js/admin.js') }}"></script>

  @yield('scripts')
</body>
</html>
