/**
 * Al-Bayan UI Interactivity & Dynamic Drawer Management
 */
document.addEventListener('DOMContentLoaded', () => {
  // Render Mini Cart Drawer
  const renderMiniCart = () => {
    const miniCartList = document.getElementById('mini-cart-items-list');
    const miniCartSubtotal = document.getElementById('mini-cart-subtotal');
    if (!miniCartList || !miniCartSubtotal) return;

    const cart = AppStore.getCart();
    if (cart.length === 0) {
      miniCartList.innerHTML = `
        <div class="text-center py-5 text-muted">
          <i class="fa-solid fa-basket-shopping display-4 mb-3 text-secondary"></i>
          <p class="mb-0">Your shopping cart is currently empty.</p>
          <a href="/shop" class="btn btn-sm btn-emerald mt-3">Start Shopping</a>
        </div>
      `;
      miniCartSubtotal.textContent = '৳0';
      return;
    }

    let subtotal = 0;
    let html = '';

    cart.forEach(item => {
      const itemTotal = item.price * item.qty;
      subtotal += itemTotal;
      html += `
        <div class="cart-item-row">
          <img src="${item.image}" class="cart-item-img" alt="${item.name}">
          <div class="flex-grow-1">
            <h6 class="mb-1 text-truncate" style="max-width: 200px;"><a href="/product/${item.slug}" class="text-dark text-decoration-none">${item.name}</a></h6>
            ${item.variant ? `<small class="text-muted d-block mb-1">Variant: ${item.variant}</small>` : ''}
            <div class="d-flex align-items-center justify-content-between">
              <span class="fw-bold text-success">৳${item.price} x ${item.qty}</span>
              <button class="btn btn-link text-danger p-0 fs-6" onclick="AppStore.removeFromCart(${item.id}, '${item.variant || ''}')">
                <i class="fa-solid fa-trash-can"></i>
              </button>
            </div>
          </div>
        </div>
      `;
    });

    miniCartList.innerHTML = html;
    miniCartSubtotal.textContent = `৳${subtotal}`;
  };

  // Listen for cart changes
  window.addEventListener('cart-updated', renderMiniCart);
  renderMiniCart();

  // Announcement bar dismiss
  const closeAnnouncementBtn = document.getElementById('close-announcement-btn');
  const announcementBar = document.getElementById('top-announcement-bar');
  if (closeAnnouncementBtn && announcementBar) {
    closeAnnouncementBtn.addEventListener('click', () => {
      announcementBar.style.display = 'none';
    });
  }

  // Header Live Search Suggestions
  const headerSearchInput = document.getElementById('header-search-input');
  const searchResultsDropdown = document.getElementById('header-search-results');
  if (headerSearchInput && searchResultsDropdown && window.allProductsData) {
    headerSearchInput.addEventListener('input', (e) => {
      const query = e.target.value.toLowerCase().trim();
      if (query.length < 2) {
        searchResultsDropdown.style.display = 'none';
        return;
      }

      const matches = window.allProductsData.filter(p => p.name.toLowerCase().includes(query) || (p.category || '').toLowerCase().includes(query)).slice(0, 5);

      if (matches.length === 0) {
        searchResultsDropdown.innerHTML = '<div class="p-3 text-muted text-center">No matching products found</div>';
      } else {
        let html = '';
        matches.forEach(item => {
          html += `
            <a href="/product/${item.slug}" class="d-flex align-items-center p-2 text-decoration-none border-bottom bg-white hover-bg-light">
              <img src="${item.images[0]}" class="rounded me-2" style="width: 40px; height: 40px; object-fit: cover;">
              <div>
                <div class="text-dark fw-bold small text-truncate" style="max-width: 260px;">${item.name}</div>
                <div class="text-emerald small fw-bold">৳${item.discount_price || item.price}</div>
              </div>
            </a>
          `;
        });
        searchResultsDropdown.innerHTML = html;
      }
      searchResultsDropdown.style.display = 'block';
    });

    document.addEventListener('click', (e) => {
      if (!headerSearchInput.contains(e.target) && !searchResultsDropdown.contains(e.target)) {
        searchResultsDropdown.style.display = 'none';
      }
    });
  }
});

// Quick View Modal Opener
function openQuickView(product) {
  const modalEl = document.getElementById('quickViewModal');
  if (!modalEl) return;

  document.getElementById('qv-title').textContent = product.name;
  document.getElementById('qv-category').textContent = product.category;
  document.getElementById('qv-price').textContent = `৳${product.discount_price || product.price}`;
  document.getElementById('qv-original-price').textContent = product.discount_price ? `৳${product.price}` : '';
  document.getElementById('qv-description').textContent = product.short_description || product.description;
  document.getElementById('qv-sku').textContent = product.SKU;
  document.getElementById('qv-image').src = product.images ? product.images[0] : '';

  const addBtn = document.getElementById('qv-add-btn');
  addBtn.onclick = () => {
    const qty = parseInt(document.getElementById('qv-qty-input').value) || 1;
    AppStore.addToCart(product, qty);
    bootstrap.Modal.getInstance(modalEl).hide();
  };

  const modal = new bootstrap.Modal(modalEl);
  modal.show();
}
