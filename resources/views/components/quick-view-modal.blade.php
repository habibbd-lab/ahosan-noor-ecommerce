<div class="modal fade" id="quickViewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
      <div class="modal-header border-0 pb-0">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        <div class="row g-4 align-items-center">
          <div class="col-md-6">
            <div class="bg-light rounded-3 p-3 text-center">
              <img id="qv-image" src="" alt="Product Image" class="img-fluid rounded" style="max-height: 320px; object-fit: contain;">
            </div>
          </div>
          <div class="col-md-6">
            <span id="qv-category" class="badge bg-emerald-subtle text-emerald mb-2">Category</span>
            <h4 id="qv-title" class="fw-bold mb-2">Product Title</h4>
            
            <div class="d-flex align-items-baseline gap-2 mb-3">
              <span id="qv-price" class="fs-3 fw-bold text-emerald">৳0</span>
              <span id="qv-original-price" class="text-muted text-decoration-line-through"></span>
            </div>

            <p id="qv-description" class="text-muted small mb-4">Product short description will appear here.</p>
            
            <div class="mb-3">
              <small class="text-muted d-block mb-1">SKU: <span id="qv-sku" class="text-dark fw-bold"></span></small>
              <small class="text-success fw-bold"><i class="fa-solid fa-circle-check me-1"></i> In Stock & Ready to Ship</small>
            </div>

            <div class="d-flex align-items-center gap-3 mb-4">
              <div class="input-group" style="width: 120px;">
                <button class="btn btn-outline-secondary" type="button" onclick="const input = document.getElementById('qv-qty-input'); input.value = Math.max(1, parseInt(input.value)-1);">-</button>
                <input type="number" id="qv-qty-input" class="form-control text-center fw-bold" value="1" min="1">
                <button class="btn btn-outline-secondary" type="button" onclick="const input = document.getElementById('qv-qty-input'); input.value = parseInt(input.value)+1;">+</button>
              </div>
              
              <button id="qv-add-btn" class="btn btn-emerald flex-grow-1 py-2 fw-bold">
                <i class="fa-solid fa-cart-shopping me-1"></i> Add to Cart
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
