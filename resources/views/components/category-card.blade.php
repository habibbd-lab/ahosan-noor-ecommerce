@props(['category'])

<a href="{{ route('category.show', $category['slug']) }}" class="category-card-item">
  <div class="category-icon-bg">
    <i class="fa-solid {{ $category['icon'] ?? 'fa-kaaba' }}"></i>
  </div>
  <h6 class="fw-bold mb-1">{{ $category['name'] }}</h6>
  <small class="text-muted d-block mb-2">{{ count($category['subcategories'] ?? []) }} Subcategories</small>
  <span class="badge bg-light text-emerald border">Explore Collection <i class="fa-solid fa-arrow-right ms-1"></i></span>
</a>
