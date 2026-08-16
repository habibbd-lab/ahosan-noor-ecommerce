@extends('layouts.app')

@section('title', 'Privacy Policy — Al-Bayan E-Store')

@section('content')
<div class="container py-4">

  <nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-emerald text-decoration-none">Home</a></li>
      <li class="breadcrumb-item active">Privacy Policy</li>
    </ol>
  </nav>

  <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white max-w-900 mx-auto">
    <h2 class="fw-extrabold text-emerald mb-4">Privacy Policy</h2>
    <p class="text-muted small mb-4">Effective Date: August 16, 2026</p>

    <div class="text-secondary leading-relaxed space-y-4">
      <h5 class="fw-bold text-dark mb-2">1. Data Collection</h5>
      <p class="small mb-3">We collect personal information necessary to fulfill your orders and provide customer support, such as your name, shipping address, phone number, and email address. We do not store sensitive payment card details on our servers.</p>

      <h5 class="fw-bold text-dark mb-2">2. How We Use Your Information</h5>
      <p class="small mb-3">Your information is strictly used for processing orders, communicating delivery updates, answering customer inquiries, and improving website performance. We will never sell or lease your personal data to third parties.</p>

      <h5 class="fw-bold text-dark mb-2">3. Cookies & Local Storage</h5>
      <p class="small mb-3">We utilize browser local storage to maintain your active shopping cart items, wishlist choices, and comparison selections for a seamless user experience across sessions.</p>

      <h5 class="fw-bold text-dark mb-2">4. Data Security</h5>
      <p class="small mb-0">We implement industry-standard technical measures to prevent unauthorized access, alteration, or disclosure of your customer records.</p>
    </div>
  </div>

</div>
@endsection
