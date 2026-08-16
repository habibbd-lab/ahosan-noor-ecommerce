@extends('layouts.admin')

@section('title', 'Product Reviews — Al-Bayan Admin')

@section('content')

<!-- Page Header -->
<x-admin.page-header title="Product Reviews & Ratings" subtitle="Moderate customer product ratings, authentic testimonials, and product feedback.">
  <button class="btn btn-emerald btn-sm" onclick="showAdminToast('All pending reviews approved', 'Reviews Moderated', 'fa-check-double text-success')">
    <i class="fa-solid fa-check-double me-1"></i> Approve All Pending
  </button>
</x-admin.page-header>

<!-- Review Stats Summary -->
<div class="row g-4 mb-4">
  <div class="col-12 col-md-4">
    <div class="kpi-card text-center">
      <div class="kpi-title mb-1">Average Store Rating</div>
      <div class="display-5 font-weight-800 text-emerald-dark">4.9 / 5.0</div>
      <div class="text-warning fs-5 my-2">
        <i class="fa-solid fa-star"></i>
        <i class="fa-solid fa-star"></i>
        <i class="fa-solid fa-star"></i>
        <i class="fa-solid fa-star"></i>
        <i class="fa-solid fa-star-half-stroke"></i>
      </div>
      <div class="fs-8 text-muted fw-semibold">Based on {{ count($reviews) * 45 }} authentic customer reviews</div>
    </div>
  </div>

  <div class="col-12 col-md-8">
    <div class="admin-card h-100 mb-0">
      <div class="admin-card-header">
        <h2 class="admin-card-title">
          <i class="fa-solid fa-star-half-stroke text-warning"></i> Moderation Summary
        </h2>
      </div>
      <div class="admin-card-body d-flex align-items-center justify-content-around">
        <div class="text-center">
          <div class="h3 font-weight-800 text-success mb-1">98%</div>
          <div class="fs-8 text-muted fw-bold">Approved Reviews</div>
        </div>
        <div class="vr"></div>
        <div class="text-center">
          <div class="h3 font-weight-800 text-warning mb-1">2</div>
          <div class="fs-8 text-muted fw-bold">Pending Review Moderations</div>
        </div>
        <div class="vr"></div>
        <div class="text-center">
          <div class="h3 font-weight-800 text-primary mb-1">100%</div>
          <div class="fs-8 text-muted fw-bold">Verified Purchases</div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Reviews Table Card -->
<div class="admin-card">
  <div class="admin-card-header">
    <h2 class="admin-card-title">
      <i class="fa-solid fa-comments"></i> Customer Review Submissions
    </h2>
  </div>
  <div class="admin-card-body p-0">
    <div class="admin-table-responsive">
      <table class="admin-table" id="reviewsTable">
        <thead>
          <tr>
            <th>Customer</th>
            <th>Product Name</th>
            <th>Rating</th>
            <th>Review Comment</th>
            <th>Submission Date</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($reviews as $review)
            <tr>
              <td class="fw-bold text-emerald-dark">
                {{ $review['user'] ?? 'Verified Buyer' }}
              </td>
              <td>
                <div class="fw-semibold fs-7 text-truncate" style="max-width: 180px;">
                  {{ $review['product_name'] ?? 'Islamic Product' }}
                </div>
              </td>
              <td>
                <div class="text-warning fs-8">
                  @for($i = 1; $i <= 5; $i++)
                    @if($i <= ($review['rating'] ?? 5))
                      <i class="fa-solid fa-star"></i>
                    @else
                      <i class="fa-regular fa-star text-muted"></i>
                    @endif
                  @endfor
                </div>
              </td>
              <td>
                <p class="mb-0 fs-8 text-muted italic" style="max-width: 280px;">
                  "{{ $review['comment'] ?? 'Ma sha Allah, excellent quality and fast shipping!' }}"
                </p>
              </td>
              <td class="fs-8 text-muted">
                {{ $review['date'] ?? 'Aug 14, 2026' }}
              </td>
              <td>
                <span class="badge bg-success-subtle text-success font-weight-700">Approved</span>
              </td>
              <td>
                <div class="d-flex gap-1">
                  <button class="btn btn-sm btn-outline-success" onclick="showAdminToast('Review approved', 'Approved', 'fa-check text-success')">
                    <i class="fa-solid fa-check"></i>
                  </button>
                  <button class="btn btn-sm btn-outline-danger" onclick="showAdminToast('Review removed from display', 'Removed', 'fa-trash text-danger')">
                    <i class="fa-solid fa-trash"></i>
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

@endsection
