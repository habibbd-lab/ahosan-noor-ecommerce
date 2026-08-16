@props(['settings' => []])

<div id="top-announcement-bar" class="top-announcement-bar text-center">
  <div class="container d-flex align-items-center justify-content-between">
    <div class="flex-grow-1 text-center small fw-bold">
      <i class="fa-solid fa-star-and-crescent me-2 text-warning"></i>
      {{ $settings['announcement_text'] ?? '✨ Special Ramadan & Eid Offer: Free Delivery on Orders Over ৳1,500! Use Code: EID15' }}
    </div>
    <button type="button" class="btn-close btn-close-white btn-sm ms-2" id="close-announcement-btn" aria-label="Close"></button>
  </div>
</div>
