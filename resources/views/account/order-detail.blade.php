@extends('layouts.app')

@section('title', 'Order Details ' . $order['id'] . ' — Al-Bayan E-Store')

@section('content')
<div class="container">

  <nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-emerald text-decoration-none">Home</a></li>
      <li class="breadcrumb-item"><a href="{{ route('account.orders') }}" class="text-emerald text-decoration-none">Order History</a></li>
      <li class="breadcrumb-item active">{{ $order['id'] }}</li>
    </ol>
  </nav>

  <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
    <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4 flex-wrap gap-2">
      <div>
        <h4 class="fw-bold text-emerald mb-1">Invoice / Order #{{ $order['id'] }}</h4>
        <small class="text-muted">Placed on {{ $order['date'] }}</small>
      </div>
      <div>
        <span class="badge bg-warning text-dark fs-6 px-3 py-2 me-2">Status: {{ $order['status'] }}</span>
        <button class="btn btn-outline-secondary btn-sm" onclick="window.print()"><i class="fa-solid fa-print me-1"></i> Print Invoice</button>
      </div>
    </div>

    <!-- Customer & Delivery Summary -->
    <div class="row g-4 mb-4">
      <div class="col-md-6">
        <h6 class="fw-bold text-dark border-bottom pb-2">Customer Info</h6>
        <p class="small text-muted mb-1"><strong>Name:</strong> {{ $order['customer_name'] }}</p>
        <p class="small text-muted mb-1"><strong>Email:</strong> {{ $order['email'] }}</p>
        <p class="small text-muted mb-1"><strong>Phone:</strong> {{ $order['phone'] }}</p>
      </div>
      <div class="col-md-6">
        <h6 class="fw-bold text-dark border-bottom pb-2">Shipping Address</h6>
        <p class="small text-muted mb-1">{{ $order['address'] }}</p>
        <p class="small text-muted mb-1">{{ $order['area'] }}, {{ $order['city'] }}</p>
        <p class="small text-muted mb-1"><strong>Payment:</strong> {{ $order['payment_method'] }} ({{ $order['payment_status'] }})</p>
      </div>
    </div>

    <!-- Order Items Table -->
    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">Order Items</h6>
    <div class="table-responsive mb-4">
      <table class="table align-middle">
        <thead class="table-light">
          <tr>
            <th>Item</th>
            <th>Unit Price</th>
            <th>Quantity</th>
            <th class="text-end">Total</th>
          </tr>
        </thead>
        <tbody>
          @foreach($order['items'] as $item)
            @if($item['product'])
              <tr>
                <td>
                  <div class="d-flex align-items-center gap-3">
                    <img src="{{ $item['product']['images'][0] ?? '' }}" class="rounded" style="width: 50px; height: 50px; object-fit: cover;">
                    <div>
                      <a href="{{ route('product.show', $item['product']['slug']) }}" class="fw-bold text-dark text-decoration-none">{{ $item['product']['name'] }}</a>
                      <small class="text-muted d-block">SKU: {{ $item['product']['SKU'] }}</small>
                    </div>
                  </div>
                </td>
                <td class="fw-bold text-emerald">৳{{ $item['price'] }}</td>
                <td>{{ $item['quantity'] }}</td>
                <td class="text-end fw-bold text-dark">৳{{ $item['price'] * $item['quantity'] }}</td>
              </tr>
            @endif
          @endforeach
        </tbody>
      </table>
    </div>

    <!-- Breakdown -->
    <div class="row justify-content-end">
      <div class="col-md-5">
        <div class="bg-light p-3 rounded-3">
          <div class="d-flex justify-content-between mb-2 small">
            <span class="text-muted">Subtotal:</span>
            <strong class="text-dark">৳{{ $order['subtotal'] }}</strong>
          </div>
          <div class="d-flex justify-content-between mb-2 small">
            <span class="text-muted">Delivery Fee:</span>
            <strong class="text-dark">৳{{ $order['shipping'] }}</strong>
          </div>
          <hr class="my-2">
          <div class="d-flex justify-content-between fs-5 fw-bold">
            <span class="text-emerald">Grand Total:</span>
            <span class="text-emerald">৳{{ $order['total'] }}</span>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>
@endsection
