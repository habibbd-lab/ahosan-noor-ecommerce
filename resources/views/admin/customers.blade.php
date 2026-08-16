@extends('layouts.admin')

@section('title', 'Customers Management — Al-Bayan Admin')

@section('content')

<!-- Page Header -->
<x-admin.page-header title="Customer Management" subtitle="View registered store customers, purchase history, order totals, and customer tier tags.">
  <button class="btn btn-emerald btn-sm" onclick="showAdminToast('Customer list exported to CSV', 'Export Completed', 'fa-file-excel text-success')">
    <i class="fa-solid fa-file-csv me-1"></i> Export Customers
  </button>
</x-admin.page-header>

<!-- Customer Metrics Cards -->
<div class="row g-4 mb-4">
  <div class="col-12 col-md-4">
    <x-admin.stat-card
      title="Total Registered Customers"
      value="{{ count($customers) }}"
      growth="+9.2%"
      icon="fa-users"
      variant="emerald"
    />
  </div>
  <div class="col-12 col-md-4">
    <x-admin.stat-card
      title="VIP / Repeat Buyers"
      value="4 Customers"
      subtitle="Orders 5+ items"
      icon="fa-crown"
      variant="gold"
    />
  </div>
  <div class="col-12 col-md-4">
    <x-admin.stat-card
      title="Average Customer Lifetime Spend"
      value="৳19,850"
      growth="+14.1%"
      icon="fa-wallet"
      variant="blue"
    />
  </div>
</div>

<!-- Search Toolbar Card -->
<div class="admin-card mb-4">
  <div class="admin-card-body p-3">
    <div class="row g-3 align-items-center justify-content-between">
      <div class="col-12 col-md-5">
        <div class="position-relative">
          <input type="text" class="form-control admin-table-search ps-5" data-table="customersTable" placeholder="Search customer name, email, city, phone...">
          <i class="fa-solid fa-magnifying-glass position-absolute top-50 translate-middle-y ms-3 text-muted"></i>
        </div>
      </div>
      <div class="col-12 col-md-7 text-md-end">
        <span class="fs-8 text-muted fw-bold">Filter Tier:</span>
        <button class="btn btn-sm btn-emerald font-weight-600 ms-1">All Customers</button>
        <button class="btn btn-sm btn-outline-warning font-weight-600">VIP Members</button>
        <button class="btn btn-sm btn-outline-secondary font-weight-600">New Signups</button>
      </div>
    </div>
  </div>
</div>

<!-- Customers Table -->
<div class="admin-card">
  <div class="admin-card-header">
    <h2 class="admin-card-title">
      <i class="fa-solid fa-user-group"></i> Customer Profiles Directory
    </h2>
  </div>
  <div class="admin-card-body p-0">
    <div class="admin-table-responsive">
      <table class="admin-table" id="customersTable">
        <thead>
          <tr>
            <th>Customer Name</th>
            <th>Contact Email & Phone</th>
            <th>City / Location</th>
            <th>Total Orders</th>
            <th>Total Lifetime Spend</th>
            <th>Tier Badge</th>
            <th>Account Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($customers as $customer)
            <tr>
              <td>
                <div class="d-flex align-items-center gap-3">
                  <div class="rounded-circle bg-emerald-subtle text-primary-emerald fw-bold d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                    {{ strtoupper(substr($customer['name'], 0, 1)) }}
                  </div>
                  <div>
                    <div class="fw-bold text-emerald-dark">{{ $customer['name'] }}</div>
                    <small class="text-muted fs-8">Member since {{ date('M Y', strtotime($customer['created_at'])) }}</small>
                  </div>
                </div>
              </td>
              <td>
                <div class="fw-bold fs-7">{{ $customer['email'] }}</div>
                <div class="text-muted fs-8">{{ $customer['phone'] }}</div>
              </td>
              <td>
                <span class="badge bg-light text-dark border">{{ $customer['city'] }}</span>
              </td>
              <td class="font-weight-700 text-center">
                {{ $customer['total_orders'] }}
              </td>
              <td class="font-weight-800 text-emerald-dark">
                ৳{{ number_format($customer['total_spent']) }}
              </td>
              <td>
                @if(str_contains($customer['badge'], 'VIP'))
                  <span class="badge bg-gold-light text-gold-hover border border-warning font-weight-700">
                    <i class="fa-solid fa-crown me-1"></i> {{ $customer['badge'] }}
                  </span>
                @else
                  <span class="badge bg-light text-secondary border fs-8">{{ $customer['badge'] }}</span>
                @endif
              </td>
              <td>
                @if($customer['status'] === 'Active')
                  <span class="badge bg-success-subtle text-success font-weight-700">Active</span>
                @else
                  <span class="badge bg-secondary-subtle text-secondary font-weight-700">Inactive</span>
                @endif
              </td>
              <td>
                <button class="btn btn-sm btn-outline-primary" onclick="showAdminToast('Viewing profile of {{ addslashes($customer['name']) }}', 'Customer Info', 'fa-user text-primary')">
                  <i class="fa-solid fa-eye me-1"></i> Details
                </button>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>

@endsection
