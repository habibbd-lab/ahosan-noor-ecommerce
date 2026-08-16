@extends('layouts.admin')

@section('title', 'Banners & Hero Sliders — Al-Bayan Admin')

@section('content')

<!-- Page Header -->
<x-admin.page-header title="Banners & Hero Sliders" subtitle="Manage homepage hero carousel sliders, promotional announcement banners, and seasonal campaign graphics.">
  <button class="btn btn-emerald btn-sm" data-bs-toggle="modal" data-bs-target="#addBannerModal">
    <i class="fa-solid fa-plus me-1"></i> Add New Banner
  </button>
</x-admin.page-header>

<!-- Banner Cards Grid -->
<div class="row g-4">
  @foreach($banners as $banner)
    <div class="col-12 col-md-6">
      <div class="admin-card overflow-hidden h-100 mb-0">
        <div class="position-relative" style="height: 180px;">
          <img src="{{ $banner['image'] ?? 'https://images.unsplash.com/photo-1519817650390-64a93db51149?q=80&w=1200' }}" alt="{{ $banner['title'] ?? 'Banner' }}" class="w-100 h-100 object-fit-cover">
          <div class="position-absolute inset-0 bg-dark opacity-40"></div>
          <div class="position-absolute top-0 start-0 m-3">
            <span class="badge bg-gold-accent text-emerald-dark font-weight-700">
              {{ $banner['position'] ?? ($banner['badge'] ?? 'Promotional Banner') }}
            </span>
          </div>
          <div class="position-absolute bottom-0 start-0 p-3 text-white">
            <h3 class="h5 font-weight-800 text-white mb-1">{{ $banner['title'] ?? 'Islamic Campaign' }}</h3>
            <p class="fs-8 text-white-50 mb-0">{{ $banner['subtitle'] ?? 'Limited time Islamic store promotional banner' }}</p>
          </div>
        </div>
        <div class="admin-card-body p-3 d-flex align-items-center justify-content-between">
          <div>
            <span class="fs-8 text-muted fw-bold me-2">Status:</span>
            @if(!empty($banner['active']))
              <span class="badge bg-success-subtle text-success font-weight-700">Active Live</span>
            @else
              <span class="badge bg-secondary-subtle text-secondary">Draft</span>
            @endif
          </div>
          <div class="d-flex gap-2">
            <button class="btn btn-sm btn-outline-secondary" onclick="showAdminToast('Banner toggle updated', 'Banner Status', 'fa-toggle-on text-success')">
              <i class="fa-solid fa-toggle-on text-success"></i> Toggle
            </button>
            <button class="btn btn-sm btn-outline-danger" onclick="showAdminToast('Banner removed', 'Deleted', 'fa-trash text-danger')">
              <i class="fa-solid fa-trash"></i>
            </button>
          </div>
        </div>
      </div>
    </div>
  @endforeach
</div>

<!-- Add Banner Modal -->
<div class="modal fade" id="addBannerModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg">
      <div class="modal-header bg-emerald-dark text-white border-bottom border-warning">
        <h5 class="modal-title font-weight-800">
          <i class="fa-solid fa-image text-warning me-2"></i> Add New Promo Banner
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form class="admin-action-form" data-action-name="Banner published successfully!">
        <div class="modal-body p-4">
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label font-weight-600">Banner Title</label>
              <input type="text" class="form-control" placeholder="e.g. Holy Ramadan Specials 2026" required>
            </div>
            <div class="col-12">
              <label class="form-label font-weight-600">Subtitle / Tagline</label>
              <input type="text" class="form-control" placeholder="Up to 40% Off on Prayer Mats & Attar" required>
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label font-weight-600">Button Text</label>
              <input type="text" class="form-control" placeholder="Shop Deals Now" required>
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label font-weight-600">Button Link URL</label>
              <input type="text" class="form-control" placeholder="/deals" required>
            </div>
            <div class="col-12">
              <label class="form-label font-weight-600">Background Image URL</label>
              <input type="url" class="form-control" placeholder="https://images.unsplash.com/..." required>
            </div>
          </div>
        </div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-secondary font-weight-600" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-emerald font-weight-700">Save & Publish Banner</button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection
