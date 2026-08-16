<div class="offcanvas offcanvas-end mini-cart-offcanvas" tabindex="-1" id="miniCartOffcanvas" aria-labelledby="miniCartLabel">
  <div class="offcanvas-header bg-emerald text-white">
    <h5 class="offcanvas-title d-flex align-items-center gap-2" id="miniCartLabel">
      <i class="fa-solid fa-basket-shopping text-warning"></i> Your Cart Drawer
    </h5>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  
  <div class="offcanvas-body d-flex flex-column p-3">
    <!-- Free Shipping Progress Indicator -->
    <div class="alert alert-warning py-2 mb-3 small d-flex align-items-center gap-2">
      <i class="fa-solid fa-truck-fast text-emerald fs-5"></i>
      <div>Add items to qualify for <strong>Free Delivery</strong> over ৳1,500!</div>
    </div>

    <!-- Items list populated dynamically via JavaScript store.js -->
    <div id="mini-cart-items-list" class="flex-grow-1 overflow-auto pe-1">
      <div class="text-center py-5 text-muted">
        <i class="fa-solid fa-spinner fa-spin display-5"></i>
        <p class="mt-2">Loading cart items...</p>
      </div>
    </div>

    <!-- Mini Cart Footer Summary -->
    <div class="border-top pt-3 mt-auto">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <span class="fs-6 fw-bold text-secondary">Subtotal:</span>
        <span id="mini-cart-subtotal" class="fs-4 fw-extrabold text-emerald">৳0</span>
      </div>
      <div class="d-grid gap-2">
        <a href="{{ route('cart.index') }}" class="btn btn-outline-dark fw-bold">
          View Shopping Cart
        </a>
        <a href="{{ route('checkout.index') }}" class="btn btn-emerald btn-lg fw-bold shadow-sm">
          Proceed to Checkout <i class="fa-solid fa-arrow-right ms-1"></i>
        </a>
      </div>
    </div>
  </div>
</div>
