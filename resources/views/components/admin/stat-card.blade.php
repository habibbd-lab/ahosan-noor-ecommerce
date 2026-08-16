@props([
  'title',
  'value',
  'growth' => null,
  'icon' => 'fa-chart-line',
  'variant' => 'emerald',
  'subtitle' => null
])

<div class="kpi-card">
  <div class="d-flex align-items-center justify-content-between mb-2">
    <div class="kpi-title">{{ $title }}</div>
    <div class="kpi-icon-box kpi-icon-{{ $variant }}">
      <i class="fa-solid {{ $icon }}"></i>
    </div>
  </div>
  <div class="kpi-value">{{ $value }}</div>
  @if($growth)
    <div class="kpi-trend {{ str_contains($growth, '-') ? 'trend-down' : 'trend-up' }}">
      <i class="fa-solid {{ str_contains($growth, '-') ? 'fa-arrow-down' : 'fa-arrow-up' }}"></i>
      <span>{{ $growth }}</span>
      <span class="text-muted fw-normal">vs last month</span>
    </div>
  @elseif($subtitle)
    <div class="text-muted fs-8 mt-2 fw-semibold">{{ $subtitle }}</div>
  @endif
</div>
