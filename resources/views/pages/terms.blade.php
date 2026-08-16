@extends('layouts.app')

@section('title', 'Terms & Conditions — Al-Bayan E-Store')

@section('content')
<div class="container py-4">

  <nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-emerald text-decoration-none">Home</a></li>
      <li class="breadcrumb-item active">Terms & Conditions</li>
    </ol>
  </nav>

  <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white max-w-900 mx-auto">
    <h2 class="fw-extrabold text-emerald mb-4">Terms & Conditions</h2>
    <p class="text-muted small mb-4">Last Updated: August 16, 2026</p>

    <div class="text-secondary leading-relaxed space-y-4">
      <h5 class="fw-bold text-dark mb-2">1. Agreement to Terms</h5>
      <p class="small mb-3">By accessing and placing orders on Al-Bayan E-Store, you agree to comply with and be bound by these terms and conditions.</p>

      <h5 class="fw-bold text-dark mb-2">2. Product Pricing & Availability</h5>
      <p class="small mb-3">Prices listed on our site are in Bangladeshi Taka (৳). While we strive to display accurate stock availability, in rare instances an item may become unavailable before processing. In such cases, customer support will notify you immediately.</p>

      <h5 class="fw-bold text-dark mb-2">3. Orders & Cancellations</h5>
      <p class="small mb-3">You may cancel an order before it has been dispatched by contacting our customer care line. Once an order is out for delivery, our return policy applies.</p>

      <h5 class="fw-bold text-dark mb-2">4. Limitation of Liability</h5>
      <p class="small mb-0">Al-Bayan E-Store shall not be liable for indirect damages resulting from courier delay beyond our reasonable control.</p>
    </div>
  </div>

</div>
@endsection
