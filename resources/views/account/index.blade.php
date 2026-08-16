@extends('layouts.app')

@section('title', 'My Profile Account — Al-Bayan E-Store')

@section('content')
<div class="container">

  <nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-emerald text-decoration-none">Home</a></li>
      <li class="breadcrumb-item active">My Account</li>
    </ol>
  </nav>

  <div class="row g-4">
    <!-- Account Menu Sidebar -->
    <div class="col-lg-3">
      <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
        <div class="text-center py-3 border-bottom mb-3">
          <div class="rounded-circle bg-emerald text-white d-inline-flex align-items-center justify-content-center fs-2 fw-bold mb-2" style="width: 70px; height: 70px;">
            AZ
          </div>
          <h6 class="fw-bold mb-0">Ahmed Zubair</h6>
          <small class="text-muted">ahmed.zubair@example.com</small>
        </div>
        <div class="list-group list-group-flush">
          <a href="{{ route('account.profile') }}" class="list-group-item list-group-item-action fw-bold active text-emerald"><i class="fa-solid fa-user-circle me-2"></i> Profile Overview</a>
          <a href="{{ route('account.orders') }}" class="list-group-item list-group-item-action fw-bold"><i class="fa-solid fa-box-archive me-2 text-emerald"></i> Order History</a>
          <a href="{{ route('wishlist.index') }}" class="list-group-item list-group-item-action fw-bold"><i class="fa-solid fa-heart me-2 text-danger"></i> Wishlist</a>
          <a href="{{ route('compare.index') }}" class="list-group-item list-group-item-action fw-bold"><i class="fa-solid fa-code-compare me-2 text-primary"></i> Compare Items</a>
        </div>
      </div>
    </div>

    <!-- Account Details Content -->
    <div class="col-lg-9">
      <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
        <h5 class="fw-bold text-emerald border-bottom pb-2 mb-3">Account Personal Information</h5>

        <form onsubmit="event.preventDefault(); AppStore.showToast('Profile updated successfully!');">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label small fw-bold">First Name</label>
              <input type="text" class="form-control" value="Ahmed">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-bold">Last Name</label>
              <input type="text" class="form-control" value="Zubair">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-bold">Email Address</label>
              <input type="email" class="form-control" value="ahmed.zubair@example.com">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-bold">Phone Number</label>
              <input type="tel" class="form-control" value="+880 1711-223344">
            </div>
            <div class="col-md-12">
              <label class="form-label small fw-bold">Default Delivery Address</label>
              <textarea class="form-control" rows="2">House 42, Road 11, Block D, Banani, Dhaka-1213</textarea>
            </div>
          </div>
          <button type="submit" class="btn btn-emerald fw-bold mt-4 px-4">Save Changes</button>
        </form>
      </div>
    </div>
  </div>

</div>
@endsection
