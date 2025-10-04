@extends('frontend.layouts.master')

@section('title', 'Help Center - ' . config('app.name'))
@section('description', 'Find answers to common questions and get help')

@section('content')
<!-- Help Center: Start -->
<section class="section-py help-center-section">
  <div class="container">
    <div class="text-center mb-5">
      <span class="badge bg-label-primary mb-2">Help Center</span>
      <h3 class="mb-2">How can we help you?</h3>
      <p class="mb-0">Find answers to common questions and get the support you need</p>
    </div>

    <!-- Search Bar -->
    <div class="row justify-content-center mb-5">
      <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
          <div class="card-body p-4">
            <div class="input-group">
              <span class="input-group-text bg-transparent border-0">
                <i class="ti ti-search"></i>
              </span>
              <input type="text" class="form-control border-0" placeholder="Search for help articles...">
              <button class="btn btn-primary" type="button">Search</button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Categories -->
    <div class="row g-4 mb-5">
      <div class="col-lg-3 col-md-6">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-body text-center p-4">
            <div class="avatar avatar-lg mx-auto mb-3">
              <span class="avatar-initial rounded bg-label-primary">
                <i class="ti ti-rocket fs-1"></i>
              </span>
            </div>
            <h5 class="card-title">Getting Started</h5>
            <p class="text-muted">Learn the basics and get up and running quickly</p>
            <a href="#" class="btn btn-outline-primary">View Articles</a>
          </div>
        </div>
      </div>

      <div class="col-lg-3 col-md-6">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-body text-center p-4">
            <div class="avatar avatar-lg mx-auto mb-3">
              <span class="avatar-initial rounded bg-label-primary">
                <i class="ti ti-settings fs-1"></i>
              </span>
            </div>
            <h5 class="card-title">Account & Billing</h5>
            <p class="text-muted">Manage your account settings and billing information</p>
            <a href="#" class="btn btn-outline-primary">View Articles</a>
          </div>
        </div>
      </div>

      <div class="col-lg-3 col-md-6">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-body text-center p-4">
            <div class="avatar avatar-lg mx-auto mb-3">
              <span class="avatar-initial rounded bg-label-primary">
                <i class="ti ti-shield fs-1"></i>
              </span>
            </div>
            <h5 class="card-title">Security & Privacy</h5>
            <p class="text-muted">Keep your account secure and understand our privacy policy</p>
            <a href="#" class="btn btn-outline-primary">View Articles</a>
          </div>
        </div>
      </div>

      <div class="col-lg-3 col-md-6">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-body text-center p-4">
            <div class="avatar avatar-lg mx-auto mb-3">
              <span class="avatar-initial rounded bg-label-primary">
                <i class="ti ti-headset fs-1"></i>
              </span>
            </div>
            <h5 class="card-title">Technical Support</h5>
            <p class="text-muted">Get help with technical issues and troubleshooting</p>
            <a href="#" class="btn btn-outline-primary">View Articles</a>
          </div>
        </div>
      </div>
    </div>

    <!-- Popular Articles -->
    <div class="row">
      <div class="col-lg-8">
        <h4 class="mb-4">Popular Articles</h4>
        <div class="accordion" id="helpAccordion">
          <div class="accordion-item border-0 shadow-sm mb-3">
            <h2 class="accordion-header">
              <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#help1">
                How do I create my first project?
              </button>
            </h2>
            <div id="help1" class="accordion-collapse collapse show" data-bs-parent="#helpAccordion">
              <div class="accordion-body">
                <p>Creating your first project is easy! Follow these simple steps:</p>
                <ol>
                  <li>Log in to your account</li>
                  <li>Click on "New Project" in the dashboard</li>
                  <li>Fill in the project details</li>
                  <li>Click "Create Project"</li>
                </ol>
                <p>Your project will be created and you can start adding content right away.</p>
              </div>
            </div>
          </div>

          <div class="accordion-item border-0 shadow-sm mb-3">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#help2">
                How do I change my password?
              </button>
            </h2>
            <div id="help2" class="accordion-collapse collapse" data-bs-parent="#helpAccordion">
              <div class="accordion-body">
                <p>To change your password:</p>
                <ol>
                  <li>Go to your account settings</li>
                  <li>Click on "Security" tab</li>
                  <li>Enter your current password</li>
                  <li>Enter your new password twice</li>
                  <li>Click "Update Password"</li>
                </ol>
              </div>
            </div>
          </div>

          <div class="accordion-item border-0 shadow-sm mb-3">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#help3">
                How do I contact support?
              </button>
            </h2>
            <div id="help3" class="accordion-collapse collapse" data-bs-parent="#helpAccordion">
              <div class="accordion-body">
                <p>You can contact our support team in several ways:</p>
                <ul>
                  <li>Email: support@example.com</li>
                  <li>Phone: +1 (555) 123-4567</li>
                  <li>Live chat: Available 24/7</li>
                  <li>Contact form: <a href="{{ route('frontend.contact') }}">Contact Us</a></li>
                </ul>
              </div>
            </div>
          </div>

          <div class="accordion-item border-0 shadow-sm mb-3">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#help4">
                What are the system requirements?
              </button>
            </h2>
            <div id="help4" class="accordion-collapse collapse" data-bs-parent="#helpAccordion">
              <div class="accordion-body">
                <p>Our system works on all modern browsers and devices:</p>
                <ul>
                  <li>Chrome 90+</li>
                  <li>Firefox 88+</li>
                  <li>Safari 14+</li>
                  <li>Edge 90+</li>
                </ul>
                <p>For mobile devices, we support iOS 12+ and Android 8+.</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Sidebar -->
      <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
          <div class="card-body p-4">
            <h5 class="card-title mb-4">Still need help?</h5>
            <p class="text-muted mb-4">Can't find what you're looking for? Our support team is here to help.</p>
            
            <div class="d-grid gap-2">
              <a href="{{ route('frontend.contact') }}" class="btn btn-primary">
                <i class="ti ti-mail me-2"></i>Contact Support
              </a>
              <a href="mailto:support@example.com" class="btn btn-outline-primary">
                <i class="ti ti-phone me-2"></i>Email Us
              </a>
            </div>

            <hr class="my-4">

            <h6 class="mb-3">Quick Links</h6>
            <ul class="list-unstyled">
              <li class="mb-2">
                <a href="{{ route('frontend.pricing') }}" class="text-decoration-none">
                  <i class="ti ti-arrow-right me-2"></i>Pricing Plans
                </a>
              </li>
              <li class="mb-2">
                <a href="{{ route('register') }}" class="text-decoration-none">
                  <i class="ti ti-arrow-right me-2"></i>Create Account
                </a>
              </li>
              <li class="mb-2">
                <a href="{{ route('login') }}" class="text-decoration-none">
                  <i class="ti ti-arrow-right me-2"></i>Login
                </a>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- Help Center: End -->
@endsection
