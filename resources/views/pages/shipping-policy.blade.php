@extends('layouts.app')

@section('title', 'Shipping Policy — Al-Bayan E-Store')

@section('content')
<div class="container py-4">

  <nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-emerald text-decoration-none">Home</a></li>
      <li class="breadcrumb-item active">Shipping Policy</li>
    </ol>
  </nav>

  <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white max-w-900 mx-auto">
    <h2 class="fw-extrabold text-emerald mb-4">Shipping & Delivery Policy</h2>

    <div class="text-secondary leading-relaxed">
      <h5 class="fw-bold text-dark mb-2">Delivery Charges</h5>
      <ul class="small mb-4">
        <li class="mb-1"><strong>Free Delivery:</strong> Applied automatically on all orders above ৳1,500 nationwide.</li>
        <li class="mb-1"><strong>Standard Nationwide Delivery:</strong> Flat rate of ৳80 across all 64 districts in Bangladesh.</li>
        <li class="mb-1"><strong>Express Same-Day Delivery:</strong> ৳150 (Available within Dhaka City for orders placed before 12:00 PM).</li>
      </ul>

      <h5 class="fw-bold text-dark mb-2">Estimated Delivery Timelines</h5>
      <ul class="small mb-4">
        <li class="mb-1"><strong>Dhaka Metropolitan Area:</strong> 24 to 48 hours</li>
        <li class="mb-1"><strong>Suburbs & Other Districts:</strong> 2 to 4 business days</li>
      </ul>

      <h5 class="fw-bold text-dark mb-2">Order Tracking</h5>
      <p class="small mb-0">Upon dispatch, a SMS notification containing your courier tracking code will be sent to your registered mobile number.</p>
    </div>
  </div>

</div>
@endsection
