@props(['title', 'subtitle' => '', 'icon' => '', 'link' => '', 'linkText' => 'View All'])

<div class="d-flex align-items-end justify-content-between section-title-wrapper mb-4">
  <div>
    <h3 class="section-title mb-1 d-flex align-items-center gap-2">
      @if($icon)
        <i class="fa-solid {{ $icon }} text-warning"></i>
      @endif
      {{ $title }}
    </h3>
    @if($subtitle)
      <p class="text-muted small mb-0">{{ $subtitle }}</p>
    @endif
  </div>

  @if($link)
    <a href="{{ $link }}" class="btn btn-sm btn-outline-emerald fw-bold d-none d-sm-inline-flex align-items-center gap-1">
      {{ $linkText }} <i class="fa-solid fa-arrow-right"></i>
    </a>
  @endif
</div>
