@extends('layouts.app')

@section('title', 'Contact Us — Al-Bayan E-Store')

@section('content')
<div class="container py-4">

  <nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-emerald text-decoration-none">Home</a></li>
      <li class="breadcrumb-item active">Contact Us</li>
    </ol>
  </nav>

  <div class="row g-4">
    <div class="col-lg-5">
      <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-emerald text-white h-100">
        <h3 class="fw-extrabold text-warning mb-3">Get in Touch</h3>
        <p class="opacity-90 mb-4">Have questions about a Quran edition, size measurements for Jubba/Panjabi, or your order status? We are here to help!</p>

        <ul class="list-unstyled mb-4">
          <li class="d-flex align-items-center gap-3 mb-3">
            <div class="feature-icon bg-warning text-dark m-0" style="width: 40px; height: 40px; font-size: 1rem;"><i class="fa-solid fa-location-dot"></i></div>
            <div>
              <small class="d-block text-warning fw-bold">Office Address</small>
              <span>{{ $settings['address'] ?? 'Level 4, Islamic Tower, Motijheel, Dhaka' }}</span>
            </div>
          </li>
          <li class="d-flex align-items-center gap-3 mb-3">
            <div class="feature-icon bg-warning text-dark m-0" style="width: 40px; height: 40px; font-size: 1rem;"><i class="fa-solid fa-phone"></i></div>
            <div>
              <small class="d-block text-warning fw-bold">Phone Support</small>
              <span>{{ $settings['phone'] ?? '+880 1800-123456' }}</span>
            </div>
          </li>
          <li class="d-flex align-items-center gap-3 mb-3">
            <div class="feature-icon bg-warning text-dark m-0" style="width: 40px; height: 40px; font-size: 1rem;"><i class="fa-solid fa-envelope"></i></div>
            <div>
              <small class="d-block text-warning fw-bold">Email Support</small>
              <span>{{ $settings['email'] ?? 'support@albayanstore.com' }}</span>
            </div>
          </li>
        </ul>

        <div class="mt-auto">
          <small class="text-warning fw-bold d-block mb-2">Customer Care Hours</small>
          <p class="small mb-0">Saturday – Thursday: 9:00 AM – 9:00 PM (Friday Closed)</p>
        </div>
      </div>
    </div>

    <div class="col-lg-7">
      <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
        <h4 class="fw-extrabold text-emerald mb-3">Send Us a Message</h4>

        <form onsubmit="event.preventDefault(); AppStore.showToast('Thank you! Your message has been sent to our support team.'); this.reset();">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label small fw-bold">Your Name *</label>
              <input type="text" class="form-control" required placeholder="Full name">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-bold">Phone Number *</label>
              <input type="tel" class="form-control" required placeholder="+880 1700-000000">
            </div>
            <div class="col-md-12">
              <label class="form-label small fw-bold">Email Address *</label>
              <input type="email" class="form-control" required placeholder="name@example.com">
            </div>
            <div class="col-md-12">
              <label class="form-label small fw-bold">Subject</label>
              <input type="text" class="form-control" placeholder="Order inquiry, bulk Quran purchase, size advice...">
            </div>
            <div class="col-md-12">
              <label class="form-label small fw-bold">Message Details *</label>
              <textarea class="form-control" rows="4" required placeholder="How can we assist you today?"></textarea>
            </div>
          </div>
          <button type="submit" class="btn btn-emerald btn-lg px-4 fw-bold mt-4">Send Message <i class="fa-solid fa-paper-plane ms-1"></i></button>
        </form>
      </div>
    </div>
  </div>

</div>
@endsection
