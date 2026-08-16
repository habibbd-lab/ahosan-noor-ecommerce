@extends('layouts.admin')

@section('title', 'Store Management — Al-Bayan Admin')

@section('content')

<!-- Page Header -->
<x-admin.page-header title="Store Management" subtitle="Manage warehouse stock thresholds, administrator accounts, maintenance mode, and store operations.">
  <button class="btn btn-emerald btn-sm" onclick="showAdminToast('System cache cleared successfully!', 'Cache Cleared', 'fa-broom text-success')">
    <i class="fa-solid fa-broom me-1"></i> Clear Cache
  </button>
</x-admin.page-header>

<div class="row g-4">
  <!-- Left Side: Operations Config -->
  <div class="col-12 col-lg-6">
    <!-- Maintenance Mode Card -->
    <div class="admin-card mb-4">
      <div class="admin-card-header">
        <h2 class="admin-card-title">
          <i class="fa-solid fa-power-off text-danger"></i> Store Status & Maintenance
        </h2>
      </div>
      <div class="admin-card-body">
        <div class="d-flex align-items-center justify-content-between">
          <div>
            <h3 class="h6 font-weight-800 text-emerald-dark mb-1">Maintenance Mode</h3>
            <p class="fs-8 text-muted mb-0">Temporarily display a coming soon page to customers while updating.</p>
          </div>
          <div class="form-check form-switch fs-4">
            <input class="form-check-input" type="checkbox" role="switch" id="maintenanceSwitch" onchange="showAdminToast('Maintenance mode toggled', 'Store Mode', 'fa-power-off text-warning')">
          </div>
        </div>
      </div>
    </div>

    <!-- Stock Threshold Configuration -->
    <div class="admin-card mb-0">
      <div class="admin-card-header">
        <h2 class="admin-card-title">
          <i class="fa-solid fa-bell-concierge"></i> Inventory Alert Settings
        </h2>
      </div>
      <div class="admin-card-body">
        <form class="admin-action-form" data-action-name="Low stock thresholds updated!">
          <div class="mb-3">
            <label class="form-label font-weight-600">Low Stock Warning Threshold</label>
            <input type="number" class="form-control" value="15" required>
            <small class="text-muted fs-8">Products below this quantity trigger dashboard warning badges.</small>
          </div>
          <div class="mb-3">
            <label class="form-label font-weight-600">Out of Stock Auto-Hide</label>
            <div class="form-check form-switch mt-1">
              <input class="form-check-input" type="checkbox" id="autoHideSwitch" checked>
              <label class="form-check-label fs-8 font-weight-600 text-muted" for="autoHideSwitch">Keep out-of-stock items visible with "Sold Out" badge</label>
            </div>
          </div>
          <button type="submit" class="btn btn-emerald font-weight-700">Save Inventory Rules</button>
        </form>
      </div>
    </div>
  </div>

  <!-- Right Side: Staff Roles & Warehouses -->
  <div class="col-12 col-lg-6">
    <!-- Staff Roles Table -->
    <div class="admin-card mb-4">
      <div class="admin-card-header">
        <h2 class="admin-card-title">
          <i class="fa-solid fa-user-shield text-emerald-light"></i> Staff Administrator Roles
        </h2>
        <button class="btn btn-sm btn-outline-success font-weight-700" onclick="showAdminToast('Invite sent to new manager', 'Staff Invite', 'fa-envelope text-primary')">+ Add Staff</button>
      </div>
      <div class="admin-card-body p-0">
        <ul class="list-group list-group-flush border-0">
          <li class="list-group-item d-flex align-items-center justify-content-between p-3 border-bottom">
            <div class="d-flex align-items-center gap-3">
              <div class="bg-primary-emerald text-white rounded-circle fw-bold d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">SA</div>
              <div>
                <div class="fw-bold fs-7">Super Administrator</div>
                <div class="text-muted fs-8">admin@albayanbd.com</div>
              </div>
            </div>
            <span class="badge bg-gold-light text-gold-hover border border-warning font-weight-700">Full Access</span>
          </li>
          <li class="list-group-item d-flex align-items-center justify-content-between p-3 border-bottom">
            <div class="d-flex align-items-center gap-3">
              <div class="bg-emerald-subtle text-primary-emerald rounded-circle fw-bold d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">IM</div>
              <div>
                <div class="fw-bold fs-7">Inventory Manager</div>
                <div class="text-muted fs-8">stock@albayanbd.com</div>
              </div>
            </div>
            <span class="badge bg-light text-dark border">Catalog Only</span>
          </li>
        </ul>
      </div>
    </div>

    <!-- Warehouse Locations -->
    <div class="admin-card mb-0">
      <div class="admin-card-header">
        <h2 class="admin-card-title">
          <i class="fa-solid fa-warehouse text-warning"></i> Active Fulfillment Warehouses
        </h2>
      </div>
      <div class="admin-card-body p-0">
        <ul class="list-group list-group-flush border-0">
          <li class="list-group-item p-3 border-bottom">
            <div class="d-flex align-items-center justify-content-between mb-1">
              <span class="fw-bold text-emerald-dark">Central Dhaka Warehouse (Main Hub)</span>
              <span class="badge bg-success-subtle text-success font-weight-700">Primary</span>
            </div>
            <div class="fs-8 text-muted">Dhanmondi Road 12, Dhaka 1209 • 8,400 Units Stocked</div>
          </li>
          <li class="list-group-item p-3">
            <div class="d-flex align-items-center justify-content-between mb-1">
              <span class="fw-bold text-emerald-dark">Chittagong Regional Depot</span>
              <span class="badge bg-light text-dark border">Secondary</span>
            </div>
            <div class="fs-8 text-muted">Agrabad Commercial Area, Chittagong • 2,100 Units Stocked</div>
          </li>
        </ul>
      </div>
    </div>
  </div>
</div>

@endsection
