@extends('frontend.layouts.master')

@section('title', 'Pricing - ' . config('app.name'))
@section('description', 'Choose the perfect plan for your business needs')

@section('styles')
<link rel="stylesheet" href="{{ asset('theme/vendor/css/pages/front-page-pricing.css') }}" />
@endsection

@section('content')
<!-- Pricing: Start -->
<section class="section-py pricing-section">
  <div class="container">
    <div class="text-center mb-5">
      <span class="badge bg-label-primary mb-2">Pricing</span>
      <h3 class="mb-2">Simple, transparent pricing</h3>
      <p class="mb-0">Choose the perfect plan for your business needs</p>
    </div>

    <!-- Pricing Cards -->
    <div class="row g-4">
      <!-- Basic Plan -->
      <div class="col-lg-4 col-md-6">
        <div class="card pricing-card border-0 shadow-sm h-100">
          <div class="card-body p-4">
            <div class="text-center mb-4">
              <h5 class="card-title">Basic</h5>
              <div class="pricing-price">
                <span class="h1 text-primary">$0</span>
                <span class="text-muted">/month</span>
              </div>
            </div>
            <ul class="list-unstyled pricing-features">
              <li class="mb-2">
                <i class="ti ti-check text-success me-2"></i>
                Up to 5 projects
              </li>
              <li class="mb-2">
                <i class="ti ti-check text-success me-2"></i>
                Basic support
              </li>
              <li class="mb-2">
                <i class="ti ti-check text-success me-2"></i>
                1GB storage
              </li>
              <li class="mb-2">
                <i class="ti ti-check text-success me-2"></i>
                Community access
              </li>
            </ul>
            <div class="text-center mt-4">
              <a href="{{ route('register') }}" class="btn btn-outline-primary w-100">Get Started</a>
            </div>
          </div>
        </div>
      </div>

      <!-- Pro Plan -->
      <div class="col-lg-4 col-md-6">
        <div class="card pricing-card border-0 shadow-sm h-100 border-primary">
          <div class="card-body p-4">
            <div class="text-center mb-4">
              <div class="badge bg-primary mb-2">Most Popular</div>
              <h5 class="card-title">Pro</h5>
              <div class="pricing-price">
                <span class="h1 text-primary">$29</span>
                <span class="text-muted">/month</span>
              </div>
            </div>
            <ul class="list-unstyled pricing-features">
              <li class="mb-2">
                <i class="ti ti-check text-success me-2"></i>
                Unlimited projects
              </li>
              <li class="mb-2">
                <i class="ti ti-check text-success me-2"></i>
                Priority support
              </li>
              <li class="mb-2">
                <i class="ti ti-check text-success me-2"></i>
                10GB storage
              </li>
              <li class="mb-2">
                <i class="ti ti-check text-success me-2"></i>
                Advanced features
              </li>
              <li class="mb-2">
                <i class="ti ti-check text-success me-2"></i>
                API access
              </li>
            </ul>
            <div class="text-center mt-4">
              <a href="{{ route('register') }}" class="btn btn-primary w-100">Get Started</a>
            </div>
          </div>
        </div>
      </div>

      <!-- Enterprise Plan -->
      <div class="col-lg-4 col-md-6">
        <div class="card pricing-card border-0 shadow-sm h-100">
          <div class="card-body p-4">
            <div class="text-center mb-4">
              <h5 class="card-title">Enterprise</h5>
              <div class="pricing-price">
                <span class="h1 text-primary">$99</span>
                <span class="text-muted">/month</span>
              </div>
            </div>
            <ul class="list-unstyled pricing-features">
              <li class="mb-2">
                <i class="ti ti-check text-success me-2"></i>
                Everything in Pro
              </li>
              <li class="mb-2">
                <i class="ti ti-check text-success me-2"></i>
                24/7 phone support
              </li>
              <li class="mb-2">
                <i class="ti ti-check text-success me-2"></i>
                Unlimited storage
              </li>
              <li class="mb-2">
                <i class="ti ti-check text-success me-2"></i>
                Custom integrations
              </li>
              <li class="mb-2">
                <i class="ti ti-check text-success me-2"></i>
                Dedicated account manager
              </li>
            </ul>
            <div class="text-center mt-4">
              <a href="{{ route('frontend.contact') }}" class="btn btn-outline-primary w-100">Contact Sales</a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- FAQ Section -->
    <div class="row mt-5">
      <div class="col-lg-8 mx-auto">
        <div class="text-center mb-4">
          <h4>Frequently Asked Questions</h4>
          <p class="text-muted">Everything you need to know about our pricing</p>
        </div>
        <div class="accordion" id="pricingFaqAccordion">
          <div class="accordion-item border-0 shadow-sm mb-3">
            <h2 class="accordion-header">
              <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#pricingFaq1">
                Can I change plans anytime?
              </button>
            </h2>
            <div id="pricingFaq1" class="accordion-collapse collapse show" data-bs-parent="#pricingFaqAccordion">
              <div class="accordion-body">
                Yes, you can upgrade or downgrade your plan at any time. Changes will be reflected in your next billing cycle.
              </div>
            </div>
          </div>
          <div class="accordion-item border-0 shadow-sm mb-3">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#pricingFaq2">
                What payment methods do you accept?
              </button>
            </h2>
            <div id="pricingFaq2" class="accordion-collapse collapse" data-bs-parent="#pricingFaqAccordion">
              <div class="accordion-body">
                We accept all major credit cards, PayPal, and bank transfers for enterprise customers.
              </div>
            </div>
          </div>
          <div class="accordion-item border-0 shadow-sm mb-3">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#pricingFaq3">
                Is there a free trial?
              </button>
            </h2>
            <div id="pricingFaq3" class="accordion-collapse collapse" data-bs-parent="#pricingFaqAccordion">
              <div class="accordion-body">
                Yes! We offer a 14-day free trial for all paid plans. No credit card required to start.
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- Pricing: End -->
@endsection

@section('scripts')
<script src="{{ asset('theme/js/front-page-pricing.js') }}"></script>
@endsection
