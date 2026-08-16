@extends('layouts.app')

@section('title', 'Customer Login — Al-Bayan E-Store')

@section('content')
<div class="container py-4">

  <div class="card border-0 shadow-lg rounded-4 max-w-500 mx-auto p-4 p-md-5 bg-white">
    <div class="text-center mb-4">
      <i class="fa-solid fa-kaaba text-warning display-4 mb-2"></i>
      <h3 class="fw-extrabold text-emerald mb-1">Welcome Back</h3>
      <p class="text-muted small">Sign in to access your orders, saved wishlist & profile settings</p>
    </div>

    <form onsubmit="event.preventDefault(); AppStore.showToast('Logged in successfully!'); window.location.href='{{ route('account.profile') }}';">
      <div class="mb-3">
        <label class="form-label small fw-bold">Email Address or Phone</label>
        <input type="text" class="form-control" required placeholder="user@example.com or +8801700000000">
      </div>

      <div class="mb-3">
        <div class="d-flex justify-content-between align-items-center mb-1">
          <label class="form-label small fw-bold mb-0">Password</label>
          <a href="#" class="small text-emerald text-decoration-none">Forgot Password?</a>
        </div>
        <input type="password" class="form-control" required placeholder="••••••••">
      </div>

      <div class="form-check mb-4">
        <input class="form-check-input" type="checkbox" id="remember-me" checked>
        <label class="form-check-label small text-muted" for="remember-me">
          Remember me on this browser
        </label>
      </div>

      <button type="submit" class="btn btn-emerald btn-lg w-100 fw-bold shadow-sm mb-3">
        Sign In <i class="fa-solid fa-right-to-bracket ms-1"></i>
      </button>

      <div class="text-center small text-muted">
        Don't have an account yet? <a href="{{ route('register') }}" class="text-emerald fw-bold text-decoration-none">Register Account</a>
      </div>
    </form>
  </div>

</div>
@endsection
