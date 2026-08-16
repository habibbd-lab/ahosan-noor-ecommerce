@extends('layouts.admin')

@section('title', 'Orders Management — Al-Bayan Admin')

@section('content')

<!-- Page Header -->
<x-admin.page-header title="Order Management" subtitle="Track customer purchases, fulfillment status, payment confirmation, and invoice downloads.">
  <button class="btn btn-emerald btn-sm" onclick="showAdminToast('Invoice batch printing simulated', 'Print Invoices', 'fa-print text-primary')">
    <i class="fa-solid fa-print me-1"></i> Print Batch Invoices
  </button>
</x-admin.page-header>

<!-- Filter Toolbar Card -->
<div class="admin-card mb-4">
  <div class="admin-card-body p-3">
    <div class="row g-3 align-items-center justify-content-between">
      <div class="col-12 col-md-4">
        <div class="position-relative">
          <input type="text" class="form-control admin-table-search ps-5" data-table="ordersTable" placeholder="Search by Order #, Customer, Phone...">
          <i class="fa-solid fa-magnifying-glass position-absolute top-50 translate-middle-y ms-3 text-muted"></i>
        </div>
      </div>
      <div class="col-12 col-md-8 d-flex flex-wrap align-items-center justify-content-md-end gap-2">
        <span class="fs-8 text-muted fw-bold">Filter Status:</span>
        <button class="btn btn-sm btn-emerald font-weight-600">All Orders ({{ count($orders) }})</button>
        <button class="btn btn-sm btn-outline-warning font-weight-600">Pending</button>
        <button class="btn btn-sm btn-outline-info font-weight-600">Processing</button>
        <button class="btn btn-sm btn-outline-purple font-weight-600">Shipped</button>
        <button class="btn btn-sm btn-outline-success font-weight-600">Delivered</button>
      </div>
    </div>
  </div>
</div>

<!-- Orders Table -->
<div class="admin-card">
  <div class="admin-card-header">
    <h2 class="admin-card-title">
      <i class="fa-solid fa-shopping-cart"></i> Recent Orders List
    </h2>
    <span class="badge bg-gold-light text-gold-hover border border-warning font-weight-700">Live Orders</span>
  </div>
  <div class="admin-card-body p-0">
    <div class="admin-table-responsive">
      <table class="admin-table" id="ordersTable">
        <thead>
          <tr>
            <th>Order #</th>
            <th>Customer Info</th>
            <th>Shipping Address</th>
            <th>Payment Method</th>
            <th>Payment Status</th>
            <th>Order Status</th>
            <th>Total Amount</th>
            <th>Order Date</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($orders as $order)
            <tr>
              <td class="font-weight-700 text-emerald-dark">
                {{ $order['order_number'] }}
              </td>
              <td>
                <div class="fw-bold">{{ $order['customer_name'] }}</div>
                <div class="text-muted fs-8">{{ $order['customer_phone'] }}</div>
              </td>
              <td>
                <div class="text-truncate fs-8 text-muted" style="max-width: 180px;" title="{{ $order['shipping_address'] }}">
                  {{ $order['shipping_address'] }}
                </div>
              </td>
              <td>
                <span class="badge bg-light text-dark border">{{ $order['payment_method'] }}</span>
              </td>
              <td>
                @if($order['payment_status'] === 'Paid')
                  <span class="badge bg-success-subtle text-success font-weight-700">Paid</span>
                @else
                  <span class="badge bg-warning-subtle text-warning-emphasis font-weight-700">Pending</span>
                @endif
              </td>
              <td>
                <x-admin.order-status-badge :status="$order['order_status']" />
              </td>
              <td class="font-weight-800 text-emerald-dark fs-7">
                ৳{{ number_format($order['total']) }}
              </td>
              <td class="fs-8 text-muted">
                {{ date('M d, Y', strtotime($order['created_at'])) }}
              </td>
              <td>
                <div class="dropdown">
                  <button class="btn btn-sm btn-light border" type="button" data-bs-toggle="dropdown">
                    <i class="fa-solid fa-ellipsis-vertical"></i>
                  </button>
                  <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li>
                      <a class="dropdown-item py-2 fs-8" href="#" onclick="showAdminToast('Updating Order {{ $order['order_number'] }} status', 'Order Action', 'fa-pen text-primary')">
                        <i class="fa-solid fa-pen text-emerald-light me-2"></i> Update Status
                      </a>
                    </li>
                    <li>
                      <a class="dropdown-item py-2 fs-8" href="#" onclick="showAdminToast('Invoice PDF generated for {{ $order['order_number'] }}', 'Invoice', 'fa-file-pdf text-danger')">
                        <i class="fa-solid fa-file-pdf text-danger me-2"></i> Download Invoice
                      </a>
                    </li>
                  </ul>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>

@endsection
