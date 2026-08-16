@extends('layouts.app')

@section('title', 'Register Account — Al-Bayan E-Store')

@section('content')
<div class="container py-4">

  <div class="card border-0 shadow-lg rounded-4 max-w-500 mx-auto p-4 p-md-5 bg-white">
    <div class="text-center mb-4">
      <i class="fa-solid fa-kaaba text-warning display-4 mb-2"></i>
      <h3 class="fw-extrabold text-emerald mb-1">Create Account</h3>
      <p class="text-muted small">Join Al-Bayan Islamic E-Store for exclusive deals & easy tracking</p>
    </div>

    <form onsubmit="event.preventDefault(); AppStore.showToast('Account registered successfully!'); window.location.href='{{ route('account.profile') }}';">
      <div class="row g-3 mb-3">
        <div class="col-md-6">
          <label class="form-label small fw-bold">First Name</label>
          <input type="text" class="form-control" required placeholder="Ahmed">
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-bold">Last Name</label>
          <input type="text" class="form-control" required placeholder="Zubair">
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label small fw-bold">Email Address</label>
        <input type="email" class="form-control" required placeholder="user@example.com">
      </div>

      <div class="mb-3">
        <label class="form-label small fw-bold">Phone Number</label>
        <input type="tel" class="form-control" required placeholder="+880 1700-000000">
      </div>

      <div class="mb-3">
        <label class="form-label small fw-bold">Password</label>
        <input type="password" class="form-control" required placeholder="Minimum 8 characters">
      </div>

      <div class="form-check mb-4">
        <input class="form-check-input" type="checkbox" id="terms-agree" required checked>
        <label class="form-check-label small text-muted" for="terms-agree">
          I agree to the <a href="{{ route('terms') }}" class="text-emerald">Terms & Conditions</a> and <a href="{{ route('privacy') }}" class="text-emerald">Privacy Policy</a>
        </label>
      </div>

      <button type="submit" class="btn btn-emerald btn-lg w-100 fw-bold shadow-sm mb-3">
        Create Account <i class="fa-solid fa-user-plus ms-1"></i>
      </button>

      <div class="text-center small text-muted">
        Already have an account? <a href="{{ route('login') }}" class="text-emerald fw-bold text-decoration-none">Sign In Here</a>
      </div>
    </form>
  </div>

</div>
@endsection
