@extends('layouts.app')

@section('title', 'Return & Refund Policy — Al-Bayan E-Store')

@section('content')
<div class="container py-4">

  <nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-emerald text-decoration-none">Home</a></li>
      <li class="breadcrumb-item active">Return & Refund Policy</li>
    </ol>
  </nav>

  <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white max-w-900 mx-auto">
    <h2 class="fw-extrabold text-emerald mb-4">Return & Refund Policy</h2>

    <div class="text-secondary leading-relaxed">
      <h5 class="fw-bold text-dark mb-2">7-Day Return Guarantee</h5>
      <p class="small mb-3">We want you to be completely satisfied with your purchase. If you receive a product that is damaged, defective in printing, wrong size, or incorrect, you may request a return or exchange within 7 days of delivery.</p>

      <h5 class="fw-bold text-dark mb-2">Conditions for Return</h5>
      <ul class="small mb-3">
        <li class="mb-1">The product must be unused and in original condition.</li>
        <li class="mb-1">Original tags, labels, and packaging must be intact.</li>
        <li class="mb-1">For digital products (PDF/eBooks), returns are not applicable once downloaded.</li>
      </ul>

      <h5 class="fw-bold text-dark mb-2">Refund Process</h5>
      <p class="small mb-0">Once the returned item is inspected and verified, refunds will be issued within 3 to 5 business days via your preferred payment method (bKash/Nagad or Bank transfer).</p>
    </div>
  </div>

</div>
@endsection
