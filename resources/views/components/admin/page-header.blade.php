@props([
  'title',
  'subtitle' => null,
  'breadcrumbs' => []
])

<div class="admin-page-header">
  <div>
    <h1 class="admin-page-title">{{ $title }}</h1>
    @if($subtitle)
      <div class="admin-breadcrumb">{{ $subtitle }}</div>
    @elseif(!empty($breadcrumbs))
      <div class="admin-breadcrumb">
        <a href="{{ route('admin.dashboard') }}">Admin</a>
        @foreach($breadcrumbs as $label => $url)
          <span class="mx-1">/</span>
          @if($url)
            <a href="{{ $url }}">{{ $label }}</a>
          @else
            <span>{{ $label }}</span>
          @endif
        @endforeach
      </div>
    @endif
  </div>

  @if(isset($slot) && !empty(trim($slot)))
    <div class="d-flex align-items-center gap-2">
      {{ $slot }}
    </div>
  @endif
</div>
