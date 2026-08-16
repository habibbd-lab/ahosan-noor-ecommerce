@extends('layouts.app')

@section('title', 'About Us — Al-Bayan E-Store')

@section('content')
<div class="container py-4">

  <nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-emerald text-decoration-none">Home</a></li>
      <li class="breadcrumb-item active">About Us</li>
    </ol>
  </nav>

  <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white mb-5">
    <div class="row align-items-center g-4">
      <div class="col-lg-6">
        <span class="badge bg-gold-accent text-dark fw-bold mb-2">Our Mission & Ethics</span>
        <h2 class="fw-extrabold text-emerald mb-3">Serving the Ummah with Authentic Islamic Products</h2>
        <p class="text-secondary leading-relaxed mb-3">
          Al-Bayan E-Store was established with a singular objective: to provide Muslim individuals and families with easy, trustworthy access to authentic Islamic books, Tajweed Qurans, Sunnah apparel, Ramadan & Hajj gear, pure Halal products, and spiritual gifts.
        </p>
        <p class="text-secondary leading-relaxed mb-0">
          We work directly with verified publishers, traditional artisans, and ethical producers to ensure that every single item on our platform meets strict standards of authenticity and craftsmanship.
        </p>
      </div>
      <div class="col-lg-6 text-center">
        <img src="https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?q=80&w=800" class="img-fluid rounded-4 shadow-sm" style="max-height: 350px; object-fit: cover;">
      </div>
    </div>
  </div>

  <div class="row g-4 mb-5">
    <div class="col-md-4">
      <div class="card border-0 shadow-sm rounded-4 p-4 text-center h-100 bg-white">
        <div class="feature-icon mx-auto mb-3"><i class="fa-solid fa-book-quran"></i></div>
        <h5 class="fw-bold text-dark">Authentic Knowledge</h5>
        <p class="small text-muted mb-0">All Qurans, Tafsirs, and Hadith books are reviewed for printing accuracy and authentic translation.</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card border-0 shadow-sm rounded-4 p-4 text-center h-100 bg-white">
        <div class="feature-icon mx-auto mb-3"><i class="fa-solid fa-shield-halal"></i></div>
        <h5 class="fw-bold text-dark">100% Halal Ethics</h5>
        <p class="small text-muted mb-0">Zero alcohol in attars/perfumes, organic sunnah food products, and ethical business dealings.</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card border-0 shadow-sm rounded-4 p-4 text-center h-100 bg-white">
        <div class="feature-icon mx-auto mb-3"><i class="fa-solid fa-heart text-danger"></i></div>
        <h5 class="fw-bold text-dark">Customer Satisfaction</h5>
        <p class="small text-muted mb-0">Hassle-free 7-day returns, fast nationwide delivery, and dedicated customer support.</p>
      </div>
    </div>
  </div>

</div>
@endsection
