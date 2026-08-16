@extends('layouts.app')

@section('title', 'Checkout — Al-Bayan E-Store')

@section('content')
<div class="container">

  <!-- Breadcrumb -->
  <nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-emerald text-decoration-none">Home</a></li>
      <li class="breadcrumb-item"><a href="{{ route('cart.index') }}" class="text-emerald text-decoration-none">Cart</a></li>
      <li class="breadcrumb-item active">Checkout</li>
    </ol>
  </nav>

  <h2 class="fw-extrabold text-emerald mb-4">
    <i class="fa-solid fa-lock text-warning me-2"></i> Secure Order Checkout
  </h2>

  <form onsubmit="handleOrderSubmission(event)">
    <div class="row g-4">
      <!-- CUSTOMER & SHIPPING FORM -->
      <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
          <h5 class="fw-bold text-emerald border-bottom pb-2 mb-3">1. Customer & Delivery Information</h5>
          
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label small fw-bold">Full Name *</label>
              <input type="text" class="form-control" required placeholder="E.g. Tanvir Ahmed">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-bold">Phone Number *</label>
              <input type="tel" class="form-control" required placeholder="+880 1700-000000">
            </div>
            <div class="col-md-12">
              <label class="form-label small fw-bold">Email Address *</label>
              <input type="email" class="form-control" required placeholder="tanvir@example.com">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-bold">District / City *</label>
              <select class="form-select" required>
                <option value="Dhaka" selected>Dhaka</option>
                <option value="Chittagong">Chittagong</option>
                <option value="Sylhet">Sylhet</option>
                <option value="Rajshahi">Rajshahi</option>
                <option value="Khulna">Khulna</option>
                <option value="Barisal">Barisal</option>
                <option value="Rangpur">Rangpur</option>
                <option value="Mymensingh">Mymensingh</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-bold">Thana / Area *</label>
              <input type="text" class="form-control" required placeholder="E.g. Mirpur, Uttara, Dhanmondi">
            </div>
            <div class="col-md-12">
              <label class="form-label small fw-bold">Full Street Address *</label>
              <textarea class="form-control" rows="2" required placeholder="House number, Road number, Flat/Block details"></textarea>
            </div>
          </div>
        </div>

        <!-- DELIVERY METHOD -->
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
          <h5 class="fw-bold text-emerald border-bottom pb-2 mb-3">2. Delivery Options</h5>
          <div class="form-check mb-3 p-3 border rounded-3 bg-light">
            <input class="form-check-input mt-1" type="radio" name="deliveryMethod" id="del-standard" value="80" checked onchange="updateCheckoutTotal()">
            <label class="form-check-label w-100" for="del-standard">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <strong class="d-block text-dark">Standard Home Delivery (৳80)</strong>
                  <small class="text-muted">2-3 Days Nationwide Delivery</small>
                </div>
                <span class="fw-bold text-emerald">৳80</span>
              </div>
            </label>
          </div>
          <div class="form-check p-3 border rounded-3 bg-light">
            <input class="form-check-input mt-1" type="radio" name="deliveryMethod" id="del-express" value="150" onchange="updateCheckoutTotal()">
            <label class="form-check-label w-100" for="del-express">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <strong class="d-block text-dark">Express Same-Day Delivery (৳150)</strong>
                  <small class="text-muted">Dhaka Metropolitan Area Only</small>
                </div>
                <span class="fw-bold text-emerald">৳150</span>
              </div>
            </label>
          </div>
        </div>

        <!-- PAYMENT METHOD -->
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
          <h5 class="fw-bold text-emerald border-bottom pb-2 mb-3">3. Payment Selection (Demo)</h5>
          
          <div class="form-check p-3 border rounded-3 mb-2">
            <input class="form-check-input" type="radio" name="paymentMethod" id="pay-cod" value="COD" checked>
            <label class="form-check-label fw-bold text-dark" for="pay-cod">
              <i class="fa-solid fa-hand-holding-dollar text-emerald me-2"></i> Cash on Delivery (Pay when you receive)
            </label>
          </div>
          <div class="form-check p-3 border rounded-3 mb-2">
            <input class="form-check-input" type="radio" name="paymentMethod" id="pay-bkash" value="BKASH">
            <label class="form-check-label fw-bold text-dark" for="pay-bkash">
              <i class="fa-solid fa-mobile-screen text-primary me-2"></i> bKash / Nagad Mobile Wallet (Demo)
            </label>
          </div>
          <div class="form-check p-3 border rounded-3">
            <input class="form-check-input" type="radio" name="paymentMethod" id="pay-card" value="CARD">
            <label class="form-check-label fw-bold text-dark" for="pay-card">
              <i class="fa-regular fa-credit-card text-success me-2"></i> Debit / Credit Card (Demo Gateway)
            </label>
          </div>
        </div>
      </div>

      <!-- ORDER SUMMARY SIDEBAR -->
      <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white sticky-top" style="top: 90px;">
          <h5 class="fw-bold text-emerald border-bottom pb-2 mb-3">Order Items</h5>

          <div id="checkout-items-list" class="mb-3 max-h-300 overflow-auto">
            <!-- Populated via JS -->
          </div>

          <div class="border-top pt-3">
            <div class="d-flex justify-content-between mb-2">
              <span class="text-muted">Subtotal:</span>
              <span id="chk-subtotal" class="fw-bold">৳0</span>
            </div>
            <div class="d-flex justify-content-between mb-2">
              <span class="text-muted">Delivery Fee:</span>
              <span id="chk-shipping" class="fw-bold">৳80</span>
            </div>

            <hr class="my-3">

            <div class="d-flex justify-content-between align-items-center mb-4">
              <span class="fs-5 fw-bold">Total Amount:</span>
              <span id="chk-total" class="fs-3 fw-extrabold text-emerald">৳0</span>
            </div>

            <button type="submit" class="btn btn-emerald btn-lg w-100 fw-bold shadow-sm py-3">
              <i class="fa-solid fa-check-circle me-2"></i> Place Order Now
            </button>
          </div>
        </div>
      </div>
    </div>
  </form>

</div>
@endsection

@section('scripts')
<script>
  let checkoutSubtotal = 0;

  function renderCheckoutItems() {
    const container = document.getElementById('checkout-items-list');
    const cart = AppStore.getCart();
    if (!container) return;

    if (cart.length === 0) {
      container.innerHTML = '<p class="text-muted text-center py-3">Your cart is empty.</p>';
      return;
    }

    checkoutSubtotal = 0;
    let html = '';
    cart.forEach(item => {
      const itemTotal = item.price * item.qty;
      checkoutSubtotal += itemTotal;
      html += `
        <div class="d-flex align-items-center gap-3 py-2 border-bottom">
          <img src="${item.image}" class="rounded" style="width: 50px; height: 50px; object-fit: cover;">
          <div class="flex-grow-1">
            <small class="fw-bold d-block text-truncate" style="max-width: 200px;">${item.name}</small>
            <small class="text-muted">Qty: ${item.qty} x ৳${item.price}</small>
          </div>
          <span class="fw-bold text-dark small">৳${itemTotal}</span>
        </div>
      `;
    });

    container.innerHTML = html;
    updateCheckoutTotal();
  }

  function updateCheckoutTotal() {
    const selectedDel = document.querySelector('input[name="deliveryMethod"]:checked');
    const deliveryFee = selectedDel ? parseInt(selectedDel.value) : 80;
    const grandTotal = checkoutSubtotal + deliveryFee;

    document.getElementById('chk-subtotal').textContent = `৳${checkoutSubtotal}`;
    document.getElementById('chk-shipping').textContent = `৳${deliveryFee}`;
    document.getElementById('chk-total').textContent = `৳${grandTotal}`;
  }

  function handleOrderSubmission(e) {
    e.preventDefault();
    AppStore.clearCart();
    window.location.href = "{{ route('checkout.success') }}";
  }

  document.addEventListener('DOMContentLoaded', () => {
    renderCheckoutItems();
  });
</script>
@endsection
