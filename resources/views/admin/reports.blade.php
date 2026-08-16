@extends('layouts.admin')

@section('title', 'Sales & Analytics Reports — Al-Bayan Admin')

@section('content')

<!-- Page Header -->
<x-admin.page-header title="Sales & Performance Reports" subtitle="Detailed revenue breakdown, order growth metrics, top categories, and financial report summaries.">
  <button class="btn btn-emerald btn-sm" onclick="window.print()">
    <i class="fa-solid fa-print me-1"></i> Print Report
  </button>
  <button class="btn btn-gold btn-sm" onclick="showAdminToast('Sales report downloaded as PDF', 'Downloaded', 'fa-file-pdf text-danger')">
    <i class="fa-solid fa-file-pdf me-1"></i> Download PDF
  </button>
</x-admin.page-header>

<!-- Reports Stats Cards -->
<div class="row g-4 mb-4">
  <div class="col-12 col-sm-6 col-xl-3">
    <x-admin.stat-card
      title="Gross Sales Revenue"
      value="৳{{ number_format($stats['total_revenue']) }}"
      growth="+18.4%"
      icon="fa-money-bill-trend-up"
      variant="gold"
    />
  </div>
  <div class="col-12 col-sm-6 col-xl-3">
    <x-admin.stat-card
      title="Average Order Value"
      value="৳{{ number_format($stats['avg_order_value']) }}"
      growth="+5.2%"
      icon="fa-calculator"
      variant="emerald"
    />
  </div>
  <div class="col-12 col-sm-6 col-xl-3">
    <x-admin.stat-card
      title="Completed Deliveries"
      value="{{ $stats['delivered_orders'] }} Orders"
      growth="+12.0%"
      icon="fa-circle-check"
      variant="blue"
    />
  </div>
  <div class="col-12 col-sm-6 col-xl-3">
    <x-admin.stat-card
      title="Customer Conversion Rate"
      value="4.85%"
      growth="+0.6%"
      icon="fa-chart-line"
      variant="purple"
    />
  </div>
</div>

<!-- Detailed Sales Breakdown Card -->
<div class="admin-card mb-4">
  <div class="admin-card-header">
    <h2 class="admin-card-title">
      <i class="fa-solid fa-table-list"></i> Category Performance Breakdown
    </h2>
  </div>
  <div class="admin-card-body p-0">
    <div class="admin-table-responsive">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Category Name</th>
            <th>Items Listed</th>
            <th>Est. Sales Volume</th>
            <th>Total Revenue Generated</th>
            <th>Share of Store Sales</th>
          </tr>
        </thead>
        <tbody>
          @foreach($categories as $index => $cat)
            @php
              $shares = [35, 25, 20, 12, 8, 5, 4, 3, 2];
              $share = $shares[$index % count($shares)];
              $catRevenue = round(($stats['total_revenue'] * $share) / 100);
            @endphp
            <tr>
              <td>
                <div class="d-flex align-items-center gap-2">
                  <i class="fa-solid {{ $cat['icon'] ?? 'fa-folder' }} text-emerald-light"></i>
                  <span class="fw-bold text-emerald-dark">{{ $cat['name'] }}</span>
                </div>
              </td>
              <td class="fw-semibold">
                {{ count($cat['subcategories'] ?? []) * 4 + 5 }} Products
              </td>
              <td class="fw-semibold">
                {{ round(($share * 4.2)) }} Orders
              </td>
              <td class="font-weight-800 text-emerald-dark">
                ৳{{ number_format($catRevenue) }}
              </td>
              <td>
                <div class="d-flex align-items-center gap-2">
                  <div class="progress flex-grow-1" style="height: 6px;">
                    <div class="progress-bar bg-success" style="width: {{ $share }}%"></div>
                  </div>
                  <span class="fs-8 font-weight-700 text-muted">{{ $share }}%</span>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>

@endsection
