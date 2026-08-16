@extends('layouts.app')

@section('title', 'Frequently Asked Questions — Al-Bayan E-Store')

@section('content')
<div class="container py-4">

  <nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-emerald text-decoration-none">Home</a></li>
      <li class="breadcrumb-item active">FAQ</li>
    </ol>
  </nav>

  <div class="text-center mb-5 max-w-700 mx-auto">
    <h2 class="fw-extrabold text-emerald mb-2">Frequently Asked Questions</h2>
    <p class="text-muted">Find quick answers to common questions about ordering, delivery, authenticity, and returns.</p>
  </div>

  <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white max-w-800 mx-auto">
    <div class="accordion accordion-flush" id="faqAccordion">
      
      <div class="accordion-item mb-3 border rounded-3 overflow-hidden">
        <h2 class="accordion-header">
          <button class="accordion-button fw-bold text-emerald" type="button" data-bs-toggle="collapse" data-bs-target="#faq-1">
            <i class="fa-solid fa-circle-question me-2 text-warning"></i> Are all Quran Sharifs and Islamic books 100% authentic?
          </button>
        </h2>
        <div id="faq-1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
          <div class="accordion-body text-secondary small">
            Yes, absolutely. All Qurans, Tafsirs, and Hadith volumes sold on Al-Bayan E-Store are sourced directly from renowned publishers (such as Al-Quran Academy, Islamic Foundation Bangladesh, and Darussalam) and undergo strict proofreading verification.
          </div>
        </div>
      </div>

      <div class="accordion-item mb-3 border rounded-3 overflow-hidden">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed fw-bold text-emerald" type="button" data-bs-toggle="collapse" data-bs-target="#faq-2">
            <i class="fa-solid fa-truck-fast me-2 text-warning"></i> How long does delivery take?
          </button>
        </h2>
        <div id="faq-2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body text-secondary small">
            Delivery within Dhaka Metropolitan area takes 24 to 48 hours. Orders outside Dhaka take 2 to 4 business days depending on the district. Express same-day delivery is available in Dhaka upon request.
          </div>
        </div>
      </div>

      <div class="accordion-item mb-3 border rounded-3 overflow-hidden">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed fw-bold text-emerald" type="button" data-bs-toggle="collapse" data-bs-target="#faq-3">
            <i class="fa-solid fa-hand-holding-dollar me-2 text-warning"></i> Do you accept Cash on Delivery (COD)?
          </button>
        </h2>
        <div id="faq-3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body text-secondary small">
            Yes! Cash on Delivery is available across all 64 districts in Bangladesh. You can inspect the package upon arrival before making payment to the courier agent.
          </div>
        </div>
      </div>

      <div class="accordion-item mb-3 border rounded-3 overflow-hidden">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed fw-bold text-emerald" type="button" data-bs-toggle="collapse" data-bs-target="#faq-4">
            <i class="fa-solid fa-rotate-left me-2 text-warning"></i> What is your return and exchange policy?
          </button>
        </h2>
        <div id="faq-4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body text-secondary small">
            We offer a 7-day hassle-free return or exchange policy. If you receive an item with printing defects, incorrect size, or damage during transit, we will exchange it free of cost or provide a 100% full refund.
          </div>
        </div>
      </div>

      <div class="accordion-item mb-3 border rounded-3 overflow-hidden">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed fw-bold text-emerald" type="button" data-bs-toggle="collapse" data-bs-target="#faq-5">
            <i class="fa-solid fa-bottle-droplet me-2 text-warning"></i> Are the Attar and Oud perfumes 100% alcohol-free?
          </button>
        </h2>
        <div id="faq-5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body text-secondary small">
            Yes, all our Attar and Oud oils are 100% pure, concentrated, alcohol-free (Halal) fragrances suitable for application prior to Salah.
          </div>
        </div>
      </div>

    </div>
  </div>

</div>
@endsection
