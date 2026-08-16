@extends('layouts.app')

@section('title', 'Order Placed Successfully — Al-Bayan E-Store')

@section('content')
<div class="container py-5 text-center">

  <div class="card border-0 shadow-lg rounded-4 p-5 max-w-600 mx-auto bg-white">
    <div class="mb-4">
      <div class="rounded-circle bg-emerald-subtle d-inline-flex align-items-center justify-content-center" style="width: 90px; height: 90px;">
        <i class="fa-solid fa-circle-check display-3 text-emerald"></i>
      </div>
    </div>

    <h2 class="fw-extrabold text-emerald mb-2">Jazakallah Khair!</h2>
    <h5 class="fw-bold text-dark mb-3">Your order has been placed successfully</h5>

    <div class="alert alert-light border py-3 mb-4 text-start">
      <div class="d-flex justify-content-between mb-2">
        <span class="text-muted">Order ID:</span>
        <strong class="text-emerald">{{ $orderId }}</strong>
      </div>
      <div class="d-flex justify-content-between mb-2">
        <span class="text-muted">Order Date:</span>
        <strong class="text-dark">{{ date('F d, Y') }}</strong>
      </div>
      <div class="d-flex justify-content-between">
        <span class="text-muted">Payment Status:</span>
        <span class="badge bg-warning text-dark">Cash on Delivery</span>
      </div>
    </div>

    <p class="text-muted small mb-4">We have sent a confirmation message to your phone. Our customer executive will call you shortly to confirm delivery details.</p>

    <div class="d-flex gap-3 justify-content-center">
      <a href="{{ route('account.orders') }}" class="btn btn-outline-emerald fw-bold">
        <i class="fa-solid fa-box-archive me-1"></i> View Order Details
      </a>
      <a href="{{ route('home') }}" class="btn btn-emerald fw-bold px-4">
        Return to Homepage
      </a>
    </div>
  </div>

</div>
@endsection
