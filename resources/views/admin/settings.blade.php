@extends('layouts.admin')

@section('title', 'Store Settings — Al-Bayan Admin')

@section('content')

<!-- Page Header -->
<x-admin.page-header title="Store Settings" subtitle="Configure Islamic store profile, branding, currency format, shipping rates, and VAT settings.">
  <button class="btn btn-emerald btn-sm" onclick="showAdminToast('Store settings saved successfully!', 'Settings Saved', 'fa-floppy-disk text-success')">
    <i class="fa-solid fa-floppy-disk me-1"></i> Save Changes
  </button>
</x-admin.page-header>

<div class="row g-4">
  <!-- Navigation Nav Tabs -->
  <div class="col-12 col-md-3">
    <div class="admin-card mb-0">
      <div class="admin-card-body p-2">
        <div class="nav flex-column nav-pills" id="settingsTabs" role="tablist">
          <button class="nav-link active text-start py-3 px-3 font-weight-700 rounded-2" id="tab-general" data-bs-toggle="pill" data-bs-target="#content-general" type="button" role="tab">
            <i class="fa-solid fa-store me-2 text-warning"></i> Store Profile & Info
          </button>
          <button class="nav-link text-start py-3 px-3 font-weight-700 rounded-2" id="tab-shipping" data-bs-toggle="pill" data-bs-target="#content-shipping" type="button" role="tab">
            <i class="fa-solid fa-truck-fast me-2 text-info"></i> Shipping & Delivery
          </button>
          <button class="nav-link text-start py-3 px-3 font-weight-700 rounded-2" id="tab-tax" data-bs-toggle="pill" data-bs-target="#content-tax" type="button" role="tab">
            <i class="fa-solid fa-calculator me-2 text-emerald-light"></i> Currency & VAT Tax
          </button>
          <button class="nav-link text-start py-3 px-3 font-weight-700 rounded-2" id="tab-theme" data-bs-toggle="pill" data-bs-target="#content-theme" type="button" role="tab">
            <i class="fa-solid fa-palette me-2 text-purple"></i> Branding & Aesthetics
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Settings Content Tab Panes -->
  <div class="col-12 col-md-9">
    <div class="tab-content" id="settingsTabContent">
      
      <!-- Store Profile & Info -->
      <div class="tab-pane fade show active" id="content-general" role="tabpanel">
        <div class="admin-card">
          <div class="admin-card-header">
            <h2 class="admin-card-title">
              <i class="fa-solid fa-store"></i> General Store Information
            </h2>
          </div>
          <div class="admin-card-body">
            <form class="admin-action-form" data-action-name="Store profile updated!">
              <div class="row g-3">
                <div class="col-12 col-md-6">
                  <label class="form-label font-weight-600">Store Name</label>
                  <input type="text" class="form-control" value="{{ $settings['site_name'] ?? 'Al-Bayan Islamic E-Commerce' }}" required>
                </div>
                <div class="col-12 col-md-6">
                  <label class="form-label font-weight-600">Arabic Store Name</label>
                  <input type="text" class="form-control arabic-text" value="البيان للمنتجات الإسلامية" required>
                </div>
                <div class="col-12">
                  <label class="form-label font-weight-600">Tagline / Slogan</label>
                  <input type="text" class="form-control" value="{{ $settings['tagline'] ?? 'Premium Authentic Islamic Books, Prayer Essentials & Sunnah Lifestyle' }}" required>
                </div>
                <div class="col-12 col-md-6">
                  <label class="form-label font-weight-600">Support Email</label>
                  <input type="email" class="form-control" value="{{ $settings['contact_email'] ?? 'support@albayanbd.com' }}" required>
                </div>
                <div class="col-12 col-md-6">
                  <label class="form-label font-weight-600">Helpline Phone</label>
                  <input type="text" class="form-control" value="{{ $settings['contact_phone'] ?? '+880 1700-000000' }}" required>
                </div>
                <div class="col-12">
                  <label class="form-label font-weight-600">Physical Office Address</label>
                  <textarea class="form-control" rows="2">{{ $settings['address'] ?? 'Level 4, Al-Bayan Tower, Dhanmondi, Dhaka 1209, Bangladesh' }}</textarea>
                </div>
                <div class="col-12 text-end">
                  <button type="submit" class="btn btn-emerald font-weight-700">Save General Info</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- Shipping & Delivery -->
      <div class="tab-pane fade" id="content-shipping" role="tabpanel">
        <div class="admin-card">
          <div class="admin-card-header">
            <h2 class="admin-card-title">
              <i class="fa-solid fa-truck-fast"></i> Shipping Rates & Logistics
            </h2>
          </div>
          <div class="admin-card-body">
            <form class="admin-action-form" data-action-name="Shipping rules saved!">
              <div class="row g-3">
                <div class="col-12 col-md-6">
                  <label class="form-label font-weight-600">Inside Dhaka Standard Delivery (৳)</label>
                  <input type="number" class="form-control" value="60" required>
                </div>
                <div class="col-12 col-md-6">
                  <label class="form-label font-weight-600">Outside Dhaka Express Delivery (৳)</label>
                  <input type="number" class="form-control" value="120" required>
                </div>
                <div class="col-12 col-md-6">
                  <label class="form-label font-weight-600">Free Shipping Minimum Threshold (৳)</label>
                  <input type="number" class="form-control" value="3000" required>
                </div>
                <div class="col-12 text-end">
                  <button type="submit" class="btn btn-emerald font-weight-700">Save Shipping Rates</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- Currency & VAT Tax -->
      <div class="tab-pane fade" id="content-tax" role="tabpanel">
        <div class="admin-card">
          <div class="admin-card-header">
            <h2 class="admin-card-title">
              <i class="fa-solid fa-calculator"></i> Currency & VAT Setup
            </h2>
          </div>
          <div class="admin-card-body">
            <form class="admin-action-form" data-action-name="Currency and tax saved!">
              <div class="row g-3">
                <div class="col-12 col-md-6">
                  <label class="form-label font-weight-600">Currency Symbol</label>
                  <input type="text" class="form-control" value="৳ (BDT)" required>
                </div>
                <div class="col-12 col-md-6">
                  <label class="form-label font-weight-600">Default VAT Tax (%)</label>
                  <input type="number" class="form-control" value="0" required>
                </div>
                <div class="col-12 text-end">
                  <button type="submit" class="btn btn-emerald font-weight-700">Save Currency Settings</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- Branding & Aesthetics -->
      <div class="tab-pane fade" id="content-theme" role="tabpanel">
        <div class="admin-card">
          <div class="admin-card-header">
            <h2 class="admin-card-title">
              <i class="fa-solid fa-palette"></i> Islamic Design Aesthetics
            </h2>
          </div>
          <div class="admin-card-body">
            <div class="row g-3">
              <div class="col-12 col-md-4">
                <div class="p-3 rounded border text-center" style="background-color: #064e3b; color: white;">
                  <div class="fw-bold mb-1">Primary Emerald</div>
                  <small>#064E3B</small>
                </div>
              </div>
              <div class="col-12 col-md-4">
                <div class="p-3 rounded border text-center" style="background-color: #d4af37; color: #04382a;">
                  <div class="fw-bold mb-1">Warm Gold Accent</div>
                  <small>#D4AF37</small>
                </div>
              </div>
              <div class="col-12 col-md-4">
                <div class="p-3 rounded border text-center" style="background-color: #faf9f6; color: #1f2937;">
                  <div class="fw-bold mb-1">Soft Cream Canvas</div>
                  <small>#FAF9F6</small>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

@endsection
