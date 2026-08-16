@extends('layouts.admin')

@section('title', 'Coupons & Discounts — Al-Bayan Admin')

@section('content')

<!-- Page Header -->
<x-admin.page-header title="Coupons & Promo Codes" subtitle="Create Ramadan specials, Eid promo codes, and customer discount vouchers.">
  <button class="btn btn-emerald btn-sm" data-bs-toggle="modal" data-bs-target="#addCouponModal">
    <i class="fa-solid fa-plus me-1"></i> Create New Coupon
  </button>
</x-admin.page-header>

<!-- Coupons Grid / Table Card -->
<div class="admin-card">
  <div class="admin-card-header">
    <h2 class="admin-card-title">
      <i class="fa-solid fa-ticket text-warning"></i> Active & Expired Store Vouchers
    </h2>
    <span class="badge bg-gold-light text-gold-hover border border-warning font-weight-700">Ramadan & Eid Vouchers</span>
  </div>
  <div class="admin-card-body p-0">
    <div class="admin-table-responsive">
      <table class="admin-table" id="couponsTable">
        <thead>
          <tr>
            <th>Coupon Code</th>
            <th>Discount Type</th>
            <th>Discount Value</th>
            <th>Min Spend Required</th>
            <th>Usage Progress</th>
            <th>Valid Until</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($coupons as $coupon)
            <tr>
              <td>
                <span class="font-mono fw-bold fs-6 text-emerald-dark px-3 py-1 bg-emerald-subtle rounded border border-success border-opacity-25">
                  {{ $coupon['code'] }}
                </span>
              </td>
              <td>
                <span class="badge bg-light text-dark border">{{ $coupon['discount_type'] }}</span>
              </td>
              <td class="font-weight-800 text-emerald-dark">
                @if($coupon['discount_type'] === 'Percentage')
                  {{ $coupon['value'] }}% Off
                @elseif($coupon['discount_type'] === 'Free Shipping')
                  Free Delivery
                @else
                  ৳{{ number_format($coupon['value']) }} Off
                @endif
              </td>
              <td class="fw-semibold text-muted">
                ৳{{ number_format($coupon['min_spend']) }}
              </td>
              <td>
                <div class="d-flex align-items-center gap-2">
                  <div class="progress flex-grow-1" style="height: 6px;">
                    <div class="progress-bar bg-success" style="width: {{ round(($coupon['used_count'] / $coupon['usage_limit']) * 100) }}%"></div>
                  </div>
                  <span class="fs-8 text-muted fw-bold">{{ $coupon['used_count'] }}/{{ $coupon['usage_limit'] }}</span>
                </div>
              </td>
              <td class="fs-8 text-muted fw-semibold">
                <i class="fa-regular fa-calendar me-1"></i> {{ date('M d, Y', strtotime($coupon['valid_until'])) }}
              </td>
              <td>
                @if($coupon['status'] === 'Active')
                  <span class="badge bg-success-subtle text-success font-weight-700">Active</span>
                @else
                  <span class="badge bg-secondary-subtle text-secondary font-weight-700">Expired</span>
                @endif
              </td>
              <td>
                <div class="d-flex gap-1">
                  <button class="btn btn-sm btn-outline-primary" onclick="showAdminToast('Coupon code copied to clipboard', 'Copied', 'fa-copy text-primary')">
                    <i class="fa-solid fa-copy"></i>
                  </button>
                  <button class="btn btn-sm btn-outline-danger" onclick="showAdminToast('Coupon {{ $coupon['code'] }} deactivated', 'Deactivated', 'fa-ban text-danger')">
                    <i class="fa-solid fa-ban"></i>
                  </button>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Add Coupon Modal -->
<div class="modal fade" id="addCouponModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg">
      <div class="modal-header bg-emerald-dark text-white border-bottom border-warning">
        <h5 class="modal-title font-weight-800">
          <i class="fa-solid fa-ticket text-warning me-2"></i> Create New Discount Coupon
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form class="admin-action-form" data-action-name="New coupon generated successfully!">
        <div class="modal-body p-4">
          <div class="row g-3">
            <div class="col-12 col-md-6">
              <label class="form-label font-weight-600">Coupon Code</label>
              <input type="text" class="form-control font-mono text-uppercase" placeholder="e.g. RAMADAN15" required>
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label font-weight-600">Discount Type</label>
              <select class="form-select" required>
                <option value="Percentage">Percentage Discount (%)</option>
                <option value="Fixed Amount">Fixed Amount (৳)</option>
                <option value="Free Shipping">Free Shipping</option>
              </select>
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label font-weight-600">Discount Value</label>
              <input type="number" class="form-control" placeholder="15" required>
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label font-weight-600">Min Spend (৳)</label>
              <input type="number" class="form-control" placeholder="1000" required>
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label font-weight-600">Usage Limit Count</label>
              <input type="number" class="form-control" value="500" required>
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label font-weight-600">Expiry Date</label>
              <input type="date" class="form-control" value="2026-10-31" required>
            </div>
          </div>
        </div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-secondary font-weight-600" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-emerald font-weight-700">Save & Publish Coupon</button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection
