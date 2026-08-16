@props(['status'])

@php
  $statusLower = strtolower($status);
  $badgeClass = match($statusLower) {
    'delivered', 'completed' => 'badge-status-delivered',
    'processing' => 'badge-status-processing',
    'pending' => 'badge-status-pending',
    'shipped' => 'badge-status-shipped',
    'cancelled', 'failed' => 'badge-status-cancelled',
    default => 'bg-secondary text-white'
  };

  $icon = match($statusLower) {
    'delivered', 'completed' => 'fa-circle-check',
    'processing' => 'fa-spinner fa-spin',
    'pending' => 'fa-clock',
    'shipped' => 'fa-truck-fast',
    'cancelled', 'failed' => 'fa-circle-xmark',
    default => 'fa-circle-info'
  };
@endphp

<span class="badge-status {{ $badgeClass }}">
  <i class="fa-solid {{ $icon }}"></i>
  <span>{{ ucfirst($status) }}</span>
</span>
