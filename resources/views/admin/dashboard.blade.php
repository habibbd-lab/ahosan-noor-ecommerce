@extends('layouts.admin')

@section('title', 'Dashboard Overview — Al-Bayan Admin')

@section('content')

<!-- Page Header -->
<x-admin.page-header title="Dashboard Overview" subtitle="Welcome back, Administrator. Here is what is happening with Al-Bayan today.">
  <button class="btn btn-emerald btn-sm" onclick="showAdminToast('Dashboard report refreshed successfully!', 'Refreshed', 'fa-rotate text-emerald-light')">
    <i class="fa-solid fa-rotate me-1"></i> Refresh Data
  </button>
  <a href="{{ route('admin.reports') }}" class="btn btn-gold btn-sm">
    <i class="fa-solid fa-download me-1"></i> Export Report
  </a>
</x-admin.page-header>

<!-- KPI Cards Row -->
<div class="row g-4 mb-4">
  <div class="col-12 col-sm-6 col-xl-3">
    <x-admin.stat-card
      title="Total Revenue"
      value="৳{{ number_format($stats['total_revenue']) }}"
      growth="{{ $stats['revenue_growth'] }}"
      icon="fa-bangladeshi-taka-sign"
      variant="gold"
    />
  </div>

  <div class="col-12 col-sm-6 col-xl-3">
    <x-admin.stat-card
      title="Total Orders"
      value="{{ $stats['total_orders'] }}"
      growth="{{ $stats['orders_growth'] }}"
      icon="fa-shopping-bag"
      variant="emerald"
    />
  </div>

  <div class="col-12 col-sm-6 col-xl-3">
    <x-admin.stat-card
      title="Active Customers"
      value="{{ $stats['total_customers'] }}"
      growth="{{ $stats['customers_growth'] }}"
      icon="fa-users"
      variant="blue"
    />
  </div>

  <div class="col-12 col-sm-6 col-xl-3">
    <x-admin.stat-card
      title="Low Stock Alert"
      value="{{ $stats['low_stock_count'] }} items"
      subtitle="Requires urgent restock"
      icon="fa-triangle-exclamation"
      variant="purple"
    />
  </div>
</div>

<!-- Charts Section Row -->
<div class="row g-4 mb-4">
  <!-- Sales & Revenue Growth Chart -->
  <div class="col-12 col-lg-8">
    <div class="admin-card h-100 mb-0">
      <div class="admin-card-header">
        <h2 class="admin-card-title">
          <i class="fa-solid fa-chart-line"></i> Sales & Orders Overview
        </h2>
        <div class="dropdown">
          <button class="btn btn-sm btn-outline-secondary dropdown-toggle py-1 px-2 fs-8 font-weight-600" type="button" data-bs-toggle="dropdown">
            This Week
          </button>
          <ul class="dropdown-menu dropdown-menu-end fs-8">
            <li><a class="dropdown-item" href="#">This Week</a></li>
            <li><a class="dropdown-item" href="#">This Month</a></li>
            <li><a class="dropdown-item" href="#">This Year</a></li>
          </ul>
        </div>
      </div>
      <div class="admin-card-body">
        <div style="height: 320px; position: relative;">
          <canvas id="salesOverviewChart"></canvas>
        </div>
      </div>
    </div>
  </div>

  <!-- Category Performance Distribution -->
  <div class="col-12 col-lg-4">
    <div class="admin-card h-100 mb-0">
      <div class="admin-card-header">
        <h2 class="admin-card-title">
          <i class="fa-solid fa-chart-pie"></i> Top Categories Share
        </h2>
      </div>
      <div class="admin-card-body d-flex flex-column align-items-center justify-content-center">
        <div style="height: 240px; width: 100%; position: relative;">
          <canvas id="categoryShareChart"></canvas>
        </div>
        <div class="mt-3 text-center fs-8 text-muted fw-semibold">
          Islamic Books & Prayer Essentials lead 60% of total revenue.
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Main Data Tables Section -->
<div class="row g-4">
  <!-- Recent Orders Table -->
  <div class="col-12 col-xl-8">
    <div class="admin-card mb-0">
      <div class="admin-card-header">
        <h2 class="admin-card-title">
          <i class="fa-solid fa-receipt"></i> Recent Orders
        </h2>
        <a href="{{ route('admin.orders') }}" class="btn btn-sm btn-outline-success font-weight-700">
          View All Orders <i class="fa-solid fa-arrow-right ms-1"></i>
        </a>
      </div>
      <div class="admin-card-body p-0">
        <div class="admin-table-responsive">
          <table class="admin-table">
            <thead>
              <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Payment</th>
                <th>Total</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              @foreach($recentOrders as $order)
                <tr>
                  <td class="font-weight-700 text-emerald-dark">
                    <a href="{{ route('admin.orders') }}" class="text-decoration-none text-emerald-dark">
                      {{ $order['order_number'] }}
                    </a>
                  </td>
                  <td>
                    <div class="fw-bold">{{ $order['customer_name'] }}</div>
                    <small class="text-muted fs-8">{{ $order['customer_email'] }}</small>
                  </td>
                  <td>
                    <span class="badge bg-light text-dark border">{{ $order['payment_method'] }}</span>
                  </td>
                  <td class="font-weight-700 text-emerald-dark">
                    ৳{{ number_format($order['total']) }}
                  </td>
                  <td>
                    <x-admin.order-status-badge :status="$order['order_status']" />
                  </td>
                  <td>
                    <button class="btn btn-sm btn-light border" onclick="showAdminToast('Viewing order {{ $order['order_number'] }} details', 'Order Info', 'fa-eye text-primary')">
                      <i class="fa-solid fa-eye text-muted"></i>
                    </button>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Sidebar Widgets: Top Products & Low Stock -->
  <div class="col-12 col-xl-4">
    <!-- Top Selling Products -->
    <div class="admin-card mb-4">
      <div class="admin-card-header">
        <h2 class="admin-card-title">
          <i class="fa-solid fa-fire text-danger"></i> Top Selling Products
        </h2>
      </div>
      <div class="admin-card-body p-0">
        <ul class="list-group list-group-flush border-0">
          @foreach($topProducts as $product)
            <li class="list-group-item d-flex align-items-center justify-content-between p-3 border-bottom">
              <div class="d-flex align-items-center gap-3">
                <img src="{{ $product['image'] ?? ($product['images'][0] ?? 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?q=80&w=600') }}" alt="{{ $product['name'] }}" class="rounded shadow-sm" style="width: 44px; height: 44px; object-fit: cover;">
                <div>
                  <div class="fw-bold fs-7 text-truncate" style="max-width: 180px;">{{ $product['name'] }}</div>
                  <div class="text-muted fs-8">৳{{ number_format($product['price']) }}</div>
                </div>
              </div>
              <span class="badge bg-emerald-subtle text-primary-emerald font-weight-700">
                {{ $product['reviews_count'] }} sold
              </span>
            </li>
          @endforeach
        </ul>
      </div>
    </div>

    <!-- Low Stock Alert Box -->
    <div class="admin-card mb-0">
      <div class="admin-card-header">
        <h2 class="admin-card-title">
          <i class="fa-solid fa-boxes-stacked text-warning"></i> Low Stock Alerts
        </h2>
        <a href="{{ route('admin.products') }}" class="btn btn-sm btn-light text-muted">Manage</a>
      </div>
      <div class="admin-card-body p-0">
        <ul class="list-group list-group-flush border-0">
          @foreach($lowStockProducts as $product)
            <li class="list-group-item d-flex align-items-center justify-content-between p-3 border-bottom">
              <div class="d-flex align-items-center gap-3">
                <div class="bg-warning-subtle text-warning p-2 rounded">
                  <i class="fa-solid fa-box"></i>
                </div>
                <div>
                  <div class="fw-bold fs-7 text-truncate" style="max-width: 160px;">{{ $product['name'] }}</div>
                  <div class="text-danger fs-8 font-weight-700">Only {{ $product['stock_quantity'] }} remaining</div>
                </div>
              </div>
              <button class="btn btn-sm btn-outline-primary" onclick="showAdminToast('Restock order generated for {{ $product['name'] }}', 'Restock Triggered', 'fa-boxes-stacked text-primary')">Restock</button>
            </li>
          @endforeach
        </ul>
      </div>
    </div>
  </div>
</div>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
  // Sales Overview Chart (Line Chart)
  const salesCtx = document.getElementById('salesOverviewChart').getContext('2d');
  new Chart(salesCtx, {
    type: 'line',
    data: {
      labels: {!! json_encode($salesChart['labels']) !!},
      datasets: [{
        label: 'Revenue (৳)',
        data: {!! json_encode($salesChart['revenue']) !!},
        borderColor: '#064e3b',
        backgroundColor: 'rgba(6, 78, 59, 0.08)',
        borderWidth: 3,
        fill: true,
        tension: 0.4,
        pointBackgroundColor: '#d4af37',
        pointRadius: 5
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false }
      },
      scales: {
        y: {
          beginAtZero: true,
          grid: { color: '#e5e7eb' },
          ticks: {
            callback: function(value) { return '৳' + value.toLocaleString(); }
          }
        },
        x: { grid: { display: false } }
      }
    }
  });

  // Category Share Chart (Doughnut Chart)
  const categoryCtx = document.getElementById('categoryShareChart').getContext('2d');
  new Chart(categoryCtx, {
    type: 'doughnut',
    data: {
      labels: {!! json_encode($categoryChart['labels']) !!},
      datasets: [{
        data: {!! json_encode($categoryChart['data']) !!},
        backgroundColor: [
          '#064e3b',
          '#d4af37',
          '#0f766e',
          '#3b82f6',
          '#8b5cf6'
        ],
        borderWidth: 2,
        borderColor: '#ffffff'
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          position: 'bottom',
          labels: { boxWidth: 12, font: { size: 11 } }
        }
      }
    }
  });
});
</script>
@endsection
