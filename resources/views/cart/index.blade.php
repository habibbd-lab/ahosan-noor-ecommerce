@extends('layouts.app')

@section('title', 'Shopping Cart — Al-Bayan E-Store')

@section('content')
<div class="container">

  <!-- Breadcrumb -->
  <nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-emerald text-decoration-none">Home</a></li>
      <li class="breadcrumb-item active">Shopping Cart</li>
    </ol>
  </nav>

  <h2 class="fw-extrabold text-emerald mb-4 d-flex align-items-center gap-2">
    <i class="fa-solid fa-basket-shopping text-warning"></i> Your Shopping Cart
  </h2>

  <div class="row g-4">
    <!-- Cart Items Table Container -->
    <div class="col-lg-8">
      <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
        <div id="full-cart-items-container">
          <div class="text-center py-5 text-muted">
            <i class="fa-solid fa-spinner fa-spin display-4 mb-3 text-emerald"></i>
            <p>Loading cart items...</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Cart Summary Sidebar -->
    <div class="col-lg-4">
      <div class="card border-0 shadow-sm rounded-4 p-4 bg-white sticky-top" style="top: 90px;">
        <h5 class="fw-bold text-emerald border-bottom pb-2 mb-3">Order Summary</h5>

        <!-- Promo Coupon Form -->
        <div class="mb-3">
          <label class="form-label small fw-bold">Have a Promo Coupon Code?</label>
          <div class="input-group">
            <input type="text" id="coupon-code-input" class="form-control form-control-sm text-uppercase" placeholder="E.g. EID15 or RAMADAN100">
            <button class="btn btn-emerald btn-sm" type="button" onclick="applyCartCoupon()">Apply</button>
          </div>
          <small class="text-muted d-block mt-1">Try codes: <strong class="text-emerald">EID15</strong> (15% off) or <strong class="text-emerald">RAMADAN100</strong> (৳100 off)</small>
        </div>

        <div class="border-top pt-3">
          <div class="d-flex justify-content-between mb-2">
            <span class="text-muted">Subtotal:</span>
            <span id="cart-summary-subtotal" class="fw-bold text-dark">৳0</span>
          </div>

          <div class="d-flex justify-content-between mb-2">
            <span class="text-muted">Coupon Discount:</span>
            <span id="cart-summary-discount" class="fw-bold text-danger">-৳0</span>
          </div>

          <div class="d-flex justify-content-between mb-2">
            <span class="text-muted">Delivery Charge:</span>
            <span id="cart-summary-shipping" class="fw-bold text-dark">৳80</span>
          </div>

          <hr class="my-3">

          <div class="d-flex justify-content-between align-items-center mb-4">
            <span class="fs-5 fw-bold text-dark">Grand Total:</span>
            <span id="cart-summary-grandtotal" class="fs-3 fw-extrabold text-emerald">৳0</span>
          </div>

          <a href="{{ route('checkout.index') }}" class="btn btn-emerald btn-lg w-100 fw-bold shadow-sm mb-2">
            Proceed to Checkout <i class="fa-solid fa-arrow-right ms-2"></i>
          </a>
          <a href="{{ route('shop') }}" class="btn btn-outline-secondary btn-sm w-100">
            Continue Shopping
          </a>
        </div>
      </div>
    </div>
  </div>

</div>
@endsection

@section('scripts')
<script>
  let appliedDiscountAmount = 0;

  function renderFullCart() {
    const container = document.getElementById('full-cart-items-container');
    if (!container) return;

    const cart = AppStore.getCart();

    if (cart.length === 0) {
      container.innerHTML = `
        <div class="text-center py-5">
          <i class="fa-solid fa-basket-shopping display-1 text-muted mb-3"></i>
          <h4 class="fw-bold text-dark">Your Cart is Currently Empty</h4>
          <p class="text-muted">Explore our Islamic books, prayer mats, clothing and gifts to add items.</p>
          <a href="{{ route('shop') }}" class="btn btn-emerald rounded-pill px-4 mt-2">Start Shopping Now</a>
        </div>
      `;
      updateSummary(0);
      return;
    }

    let subtotal = 0;
    let html = `
      <div class="table-responsive">
        <table class="table align-middle">
          <thead class="table-light">
            <tr>
              <th>Product</th>
              <th>Price</th>
              <th style="width: 130px;">Quantity</th>
              <th>Total</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
    `;

    cart.forEach(item => {
      const itemTotal = item.price * item.qty;
      subtotal += itemTotal;
      html += `
        <tr>
          <td>
            <div class="d-flex align-items-center gap-3">
              <img src="${item.image}" class="rounded" style="width: 60px; height: 60px; object-fit: cover;">
              <div>
                <a href="/product/${item.slug}" class="fw-bold text-dark text-decoration-none d-block">${item.name}</a>
                ${item.variant ? `<small class="text-muted">Variant: ${item.variant}</small>` : ''}
              </div>
            </div>
          </td>
          <td class="fw-bold text-emerald">৳${item.price}</td>
          <td>
            <div class="input-group input-group-sm">
              <button class="btn btn-outline-secondary" onclick="AppStore.updateCartQty(${item.id}, ${item.qty - 1}, '${item.variant || ''}'); renderFullCart();">-</button>
              <input type="number" class="form-control text-center fw-bold" value="${item.qty}" readonly>
              <button class="btn btn-outline-secondary" onclick="AppStore.updateCartQty(${item.id}, ${item.qty + 1}, '${item.variant || ''}'); renderFullCart();">+</button>
            </div>
          </td>
          <td class="fw-bold text-dark">৳${itemTotal}</td>
          <td>
            <button class="btn btn-sm btn-link text-danger" onclick="AppStore.removeFromCart(${item.id}, '${item.variant || ''}'); renderFullCart();">
              <i class="fa-solid fa-trash-can fs-5"></i>
            </button>
          </td>
        </tr>
      `;
    });

    html += `
          </tbody>
        </table>
      </div>
      <div class="d-flex justify-content-between align-items-center mt-3">
        <button class="btn btn-outline-danger btn-sm" onclick="AppStore.clearCart(); renderFullCart();">
          <i class="fa-solid fa-trash-can me-1"></i> Clear Shopping Cart
        </button>
      </div>
    `;

    container.innerHTML = html;
    updateSummary(subtotal);
  }

  function updateSummary(subtotal) {
    const shipping = subtotal >= 1500 || subtotal === 0 ? 0 : 80;
    const grandTotal = Math.max(0, subtotal - appliedDiscountAmount + shipping);

    document.getElementById('cart-summary-subtotal').textContent = `৳${subtotal}`;
    document.getElementById('cart-summary-discount').textContent = `-৳${appliedDiscountAmount}`;
    document.getElementById('cart-summary-shipping').textContent = shipping === 0 ? 'FREE' : `৳${shipping}`;
    document.getElementById('cart-summary-grandtotal').textContent = `৳${grandTotal}`;
  }

  function applyCartCoupon() {
    const code = document.getElementById('coupon-code-input').value.toUpperCase().trim();
    const cart = AppStore.getCart();
    const subtotal = cart.reduce((sum, i) => sum + (i.price * i.qty), 0);

    if (code === 'EID15') {
      appliedDiscountAmount = Math.round(subtotal * 0.15);
      AppStore.showToast('Promo Code EID15 applied! 15% discount granted.');
    } else if (code === 'RAMADAN100') {
      appliedDiscountAmount = 100;
      AppStore.showToast('Promo Code RAMADAN100 applied! ৳100 discount granted.');
    } else if (code === 'FREESHIP') {
      AppStore.showToast('Promo Code FREESHIP applied! Free shipping enabled.');
    } else {
      AppStore.showToast('Invalid promo coupon code.', 'danger');
      appliedDiscountAmount = 0;
    }
    updateSummary(subtotal);
  }

  document.addEventListener('DOMContentLoaded', () => {
    renderFullCart();
  });
</script>
@endsection
