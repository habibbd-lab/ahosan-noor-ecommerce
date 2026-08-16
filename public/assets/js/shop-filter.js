/**
 * Interactive Dynamic Shop Filtering System
 */
class ShopFilter {
  constructor(allProducts) {
    this.allProducts = allProducts || [];
    this.filteredProducts = [...this.allProducts];
    this.currentPage = 1;
    this.pageSize = 9;
    this.viewMode = 'grid'; // grid or list

    this.filters = {
      search: '',
      category: '',
      subcategory: '',
      minPrice: 0,
      maxPrice: 10000,
      minRating: 0,
      inStockOnly: false,
      sort: 'default'
    };

    this.init();
  }

  init() {
    this.bindEvents();
    this.applyFilters();
  }

  bindEvents() {
    const searchInput = document.getElementById('filter-search-input');
    if (searchInput) {
      searchInput.addEventListener('input', (e) => {
        this.filters.search = e.target.value.toLowerCase().trim();
        this.applyFilters();
      });
    }

    const categorySelect = document.getElementById('filter-category-select');
    if (categorySelect) {
      categorySelect.addEventListener('change', (e) => {
        this.filters.category = e.target.value;
        this.applyFilters();
      });
    }

    const priceSlider = document.getElementById('filter-price-range');
    const priceOutput = document.getElementById('filter-price-output');
    if (priceSlider && priceOutput) {
      priceSlider.addEventListener('input', (e) => {
        this.filters.maxPrice = parseFloat(e.target.value);
        priceOutput.textContent = `Up to ৳${this.filters.maxPrice}`;
        this.applyFilters();
      });
    }

    const ratingSelect = document.getElementById('filter-rating-select');
    if (ratingSelect) {
      ratingSelect.addEventListener('change', (e) => {
        this.filters.minRating = parseFloat(e.target.value) || 0;
        this.applyFilters();
      });
    }

    const stockCheck = document.getElementById('filter-instock-check');
    if (stockCheck) {
      stockCheck.addEventListener('change', (e) => {
        this.filters.inStockOnly = e.target.checked;
        this.applyFilters();
      });
    }

    const sortSelect = document.getElementById('filter-sort-select');
    if (sortSelect) {
      sortSelect.addEventListener('change', (e) => {
        this.filters.sort = e.target.value;
        this.applyFilters();
      });
    }

    const gridBtn = document.getElementById('btn-view-grid');
    const listBtn = document.getElementById('btn-view-list');
    if (gridBtn && listBtn) {
      gridBtn.addEventListener('click', () => {
        this.viewMode = 'grid';
        gridBtn.classList.add('active');
        listBtn.classList.remove('active');
        this.renderProducts();
      });
      listBtn.addEventListener('click', () => {
        this.viewMode = 'list';
        listBtn.classList.add('active');
        gridBtn.classList.remove('active');
        this.renderProducts();
      });
    }
  }

  applyFilters() {
    this.filteredProducts = this.allProducts.filter(product => {
      // Search
      if (this.filters.search) {
        const titleMatch = product.name.toLowerCase().includes(this.filters.search);
        const descMatch = (product.description || '').toLowerCase().includes(this.filters.search);
        const tagMatch = (product.tags || []).some(t => t.toLowerCase().includes(this.filters.search));
        if (!titleMatch && !descMatch && !tagMatch) return false;
      }

      // Category
      if (this.filters.category && (product.category_slug !== this.filters.category)) {
        return false;
      }

      // Subcategory
      if (this.filters.subcategory && (product.subcategory_slug !== this.filters.subcategory)) {
        return false;
      }

      // Price
      const finalPrice = product.discount_price || product.price;
      if (finalPrice > this.filters.maxPrice) return false;

      // Rating
      if (product.rating < this.filters.minRating) return false;

      // Stock
      if (this.filters.inStockOnly && product.stock_status !== 'in_stock') return false;

      return true;
    });

    // Sort
    if (this.filters.sort === 'price-low-high') {
      this.filteredProducts.sort((a, b) => (a.discount_price || a.price) - (b.discount_price || b.price));
    } else if (this.filters.sort === 'price-high-low') {
      this.filteredProducts.sort((a, b) => (b.discount_price || b.price) - (a.discount_price || a.price));
    } else if (this.filters.sort === 'rating') {
      this.filteredProducts.sort((a, b) => b.rating - a.rating);
    } else if (this.filters.sort === 'newest') {
      this.filteredProducts.sort((a, b) => (b.new_arrival ? 1 : 0) - (a.new_arrival ? 1 : 0));
    }

    this.currentPage = 1;
    this.renderProducts();
  }

  renderProducts() {
    const container = document.getElementById('shop-products-grid');
    const countEl = document.getElementById('products-result-count');
    const emptyState = document.getElementById('shop-empty-state');

    if (!container) return;

    if (countEl) {
      countEl.textContent = `Showing ${this.filteredProducts.length} product(s)`;
    }

    if (this.filteredProducts.length === 0) {
      container.style.display = 'none';
      if (emptyState) emptyState.style.display = 'block';
      return;
    } else {
      container.style.display = 'flex';
      if (emptyState) emptyState.style.display = 'none';
    }

    const startIndex = (this.currentPage - 1) * this.pageSize;
    const paginatedItems = this.filteredProducts.slice(startIndex, startIndex + this.pageSize);

    let html = '';
    paginatedItems.forEach(product => {
      const price = product.discount_price || product.price;
      const hasDiscount = product.discount_price && product.discount_price < product.price;

      if (this.viewMode === 'list') {
        html += `
          <div class="col-12 mb-3">
            <div class="card product-card flex-row p-3 align-items-center">
              <img src="${product.images[0]}" class="rounded" style="width: 120px; height: 120px; object-fit: cover;" alt="${product.name}">
              <div class="card-body ms-3 p-0">
                <span class="product-category-link">${product.category}</span>
                <h5 class="card-title mb-1"><a href="/product/${product.slug}" class="product-title-link">${product.name}</a></h5>
                <div class="rating-stars mb-2">⭐ ${product.rating} (${product.review_count} reviews)</div>
                <div class="price-wrapper mb-2">
                  <span class="current-price">৳${price}</span>
                  ${hasDiscount ? `<span class="original-price">৳${product.price}</span>` : ''}
                </div>
                <button class="btn btn-sm btn-emerald" onclick='AppStore.addToCart(${JSON.stringify(product).replace(/'/g, "&apos;")})'>
                  <i class="fa-solid fa-cart-shopping me-1"></i> Add to Cart
                </button>
              </div>
            </div>
          </div>
        `;
      } else {
        html += `
          <div class="col-6 col-md-4 col-lg-4 mb-4">
            <div class="product-card">
              <div class="product-badge-group">
                ${hasDiscount ? `<span class="badge-discount">-${product.discount_percentage}%</span>` : ''}
                ${product.featured ? `<span class="badge-featured">Featured</span>` : ''}
              </div>
              <div class="product-action-buttons">
                <button class="btn-action-icon" onclick='AppStore.toggleWishlist(${JSON.stringify(product).replace(/'/g, "&apos;")})' title="Wishlist">
                  <i class="fa-regular fa-heart"></i>
                </button>
                <button class="btn-action-icon" onclick='AppStore.toggleCompare(${JSON.stringify(product).replace(/'/g, "&apos;")})' title="Compare">
                  <i class="fa-solid fa-code-compare"></i>
                </button>
              </div>
              <a href="/product/${product.slug}" class="product-img-wrapper">
                <img src="${product.images[0]}" alt="${product.name}">
              </a>
              <div class="product-card-body">
                <a href="/category/${product.category_slug}" class="product-category-link">${product.category}</a>
                <a href="/product/${product.slug}" class="product-title-link">${product.name}</a>
                <div class="rating-stars mb-2">⭐ ${product.rating} (${product.review_count})</div>
                <div class="price-wrapper">
                  <span class="current-price">৳${price}</span>
                  ${hasDiscount ? `<span class="original-price">৳${product.price}</span>` : ''}
                </div>
                <button class="btn btn-add-cart" onclick='AppStore.addToCart(${JSON.stringify(product).replace(/'/g, "&apos;")})'>
                  <i class="fa-solid fa-cart-shopping me-1"></i> Add to Cart
                </button>
              </div>
            </div>
          </div>
        `;
      }
    });

    container.innerHTML = html;
  }
}
