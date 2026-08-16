/**
 * Al-Bayan Islamic E-Commerce Store Manager (localStorage)
 */
const AppStore = {
  getCart() {
    return JSON.parse(localStorage.getItem('albayan_cart')) || [];
  },

  setCart(cart) {
    localStorage.setItem('albayan_cart', JSON.stringify(cart));
    this.updateCounters();
    window.dispatchEvent(new CustomEvent('cart-updated', { detail: cart }));
  },

  addToCart(product, qty = 1, selectedVariant = null) {
    let cart = this.getCart();
    let existingIndex = cart.findIndex(item => item.id === product.id && item.variant === selectedVariant);

    if (existingIndex > -1) {
      cart[existingIndex].qty += parseInt(qty);
    } else {
      cart.push({
        id: product.id,
        name: product.name,
        slug: product.slug,
        price: product.discount_price || product.price,
        original_price: product.price,
        image: product.images ? product.images[0] : '',
        qty: parseInt(qty),
        variant: selectedVariant,
        SKU: product.SKU
      });
    }

    this.setCart(cart);
    this.showToast(`" ${product.name} " added to Cart!`);
  },

  updateCartQty(productId, qty, variant = null) {
    let cart = this.getCart();
    let item = cart.find(item => item.id === productId && item.variant === variant);
    if (item) {
      item.qty = Math.max(1, parseInt(qty));
      this.setCart(cart);
    }
  },

  removeFromCart(productId, variant = null) {
    let cart = this.getCart();
    cart = cart.filter(item => !(item.id === productId && item.variant === variant));
    this.setCart(cart);
    this.showToast('Item removed from Cart');
  },

  clearCart() {
    this.setCart([]);
  },

  getWishlist() {
    return JSON.parse(localStorage.getItem('albayan_wishlist')) || [];
  },

  toggleWishlist(product) {
    let wishlist = this.getWishlist();
    let index = wishlist.findIndex(item => item.id === product.id);

    if (index > -1) {
      wishlist.splice(index, 1);
      this.showToast('Removed from Wishlist');
    } else {
      wishlist.push({
        id: product.id,
        name: product.name,
        slug: product.slug,
        price: product.discount_price || product.price,
        image: product.images ? product.images[0] : '',
        category: product.category,
        stock_status: product.stock_status
      });
      this.showToast(`" ${product.name} " added to Wishlist!`);
    }

    localStorage.setItem('albayan_wishlist', JSON.stringify(wishlist));
    this.updateCounters();
    window.dispatchEvent(new CustomEvent('wishlist-updated', { detail: wishlist }));
  },

  getCompare() {
    return JSON.parse(localStorage.getItem('albayan_compare')) || [];
  },

  toggleCompare(product) {
    let compare = this.getCompare();
    let index = compare.findIndex(item => item.id === product.id);

    if (index > -1) {
      compare.splice(index, 1);
      this.showToast('Removed from Compare');
    } else {
      if (compare.length >= 4) {
        this.showToast('You can compare a maximum of 4 products at once.');
        return;
      }
      compare.push(product);
      this.showToast(`" ${product.name} " added to Compare!`);
    }

    localStorage.setItem('albayan_compare', JSON.stringify(compare));
    this.updateCounters();
    window.dispatchEvent(new CustomEvent('compare-updated', { detail: compare }));
  },

  getRecentlyViewed() {
    return JSON.parse(localStorage.getItem('albayan_recent')) || [];
  },

  addRecentlyViewed(product) {
    let recent = this.getRecentlyViewed();
    recent = recent.filter(item => item.id !== product.id);
    recent.unshift(product);
    if (recent.length > 8) recent.pop();
    localStorage.setItem('albayan_recent', JSON.stringify(recent));
  },

  updateCounters() {
    const cart = this.getCart();
    const wishlist = this.getWishlist();
    const compare = this.getCompare();

    const totalCartCount = cart.reduce((sum, item) => sum + item.qty, 0);

    document.querySelectorAll('.cart-counter-badge').forEach(el => el.textContent = totalCartCount);
    document.querySelectorAll('.wishlist-counter-badge').forEach(el => el.textContent = wishlist.length);
    document.querySelectorAll('.compare-counter-badge').forEach(el => el.textContent = compare.length);
  },

  showToast(message, type = 'success') {
    const container = document.getElementById('toast-container');
    if (!container) return;

    const toast = document.createElement('div');
    toast.className = `toast align-items-center text-white bg-${type === 'success' ? 'dark' : 'danger'} border-0 show shadow-lg mb-2`;
    toast.setAttribute('role', 'alert');
    toast.innerHTML = `
      <div class="d-flex">
        <div class="toast-body d-flex align-items-center gap-2">
          <i class="fa-solid fa-circle-check text-warning"></i>
          <span>${message}</span>
        </div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
      </div>
    `;
    container.appendChild(toast);
    setTimeout(() => {
      toast.remove();
    }, 3500);
  }
};

document.addEventListener('DOMContentLoaded', () => {
  AppStore.updateCounters();
});
