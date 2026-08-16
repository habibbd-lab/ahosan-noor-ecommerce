@extends('layouts.app')

@section('title', 'My Order History — Al-Bayan E-Store')

@section('content')
<div class="container">

  <nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-emerald text-decoration-none">Home</a></li>
      <li class="breadcrumb-item"><a href="{{ route('account.profile') }}" class="text-emerald text-decoration-none">My Account</a></li>
      <li class="breadcrumb-item active">Order History</li>
    </ol>
  </nav>

  <div class="row g-4">
    <div class="col-lg-3">
      <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
        <div class="list-group list-group-flush">
          <a href="{{ route('account.profile') }}" class="list-group-item list-group-item-action fw-bold"><i class="fa-solid fa-user-circle me-2 text-emerald"></i> Profile Overview</a>
          <a href="{{ route('account.orders') }}" class="list-group-item list-group-item-action fw-bold active text-emerald"><i class="fa-solid fa-box-archive me-2"></i> Order History</a>
          <a href="{{ route('wishlist.index') }}" class="list-group-item list-group-item-action fw-bold"><i class="fa-solid fa-heart me-2 text-danger"></i> Wishlist</a>
          <a href="{{ route('compare.index') }}" class="list-group-item list-group-item-action fw-bold"><i class="fa-solid fa-code-compare me-2 text-primary"></i> Compare Items</a>
        </div>
      </div>
    </div>

    <div class="col-lg-9">
      <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
        <h5 class="fw-bold text-emerald border-bottom pb-2 mb-3">Order History</h5>

        <div class="table-responsive">
          <table class="table align-middle">
            <thead class="table-light">
              <tr>
                <th>Order Reference</th>
                <th>Date</th>
                <th>Items</th>
                <th>Total</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              @foreach($orders as $ord)
                <tr>
                  <td><strong class="text-emerald">{{ $ord['id'] }}</strong></td>
                  <td>{{ $ord['date'] }}</td>
                  <td>{{ $ord['items_count'] }} item(s)</td>
                  <td class="fw-bold text-dark">৳{{ $ord['total'] }}</td>
                  <td>
                    @if($ord['status'] === 'Processing')
                      <span class="badge bg-warning text-dark">Processing</span>
                    @else
                      <span class="badge bg-success">Delivered</span>
                    @endif
                  </td>
                  <td>
                    <a href="{{ route('account.order-detail', $ord['id']) }}" class="btn btn-sm btn-outline-emerald fw-bold">
                      View Details
                    </a>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

</div>
@endsection
