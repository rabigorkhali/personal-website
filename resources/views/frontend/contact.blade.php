@extends('frontend.layouts.master')

@section('title', 'Contact Us - ' . config('app.name'))
@section('description', 'Get in touch with us for any questions or support')

@section('content')
<!-- Contact: Start -->
<section class="section-py contact-section">
  <div class="container">
    <div class="text-center mb-5">
      <span class="badge bg-label-primary mb-2">Contact</span>
      <h3 class="mb-2">Get in touch</h3>
      <p class="mb-0">Have questions? We'd love to hear from you.</p>
    </div>

    <div class="row g-4">
      <!-- Contact Form -->
      <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
          <div class="card-body p-4">
            <h5 class="card-title mb-4">Send us a message</h5>
            
            @if(session('success'))
              <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>
            @endif

            @if($errors->any())
              <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                  @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>
            @endif

            <form action="{{ route('frontend.contact.submit') }}" method="POST">
              @csrf
              <div class="row g-3">
                <div class="col-md-6">
                  <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
                </div>
                <div class="col-md-6">
                  <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                  <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required>
                </div>
                <div class="col-12">
                  <label for="subject" class="form-label">Subject <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="subject" name="subject" value="{{ old('subject') }}" required>
                </div>
                <div class="col-12">
                  <label for="message" class="form-label">Message <span class="text-danger">*</span></label>
                  <textarea class="form-control" id="message" name="message" rows="5" required>{{ old('message') }}</textarea>
                </div>
                <div class="col-12">
                  <button type="submit" class="btn btn-primary">
                    <i class="ti ti-send me-2"></i>Send Message
                  </button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- Contact Information -->
      <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-body p-4">
            <h5 class="card-title mb-4">Contact Information</h5>
            
            <div class="d-flex align-items-start mb-4">
              <div class="avatar avatar-sm flex-shrink-0 me-3">
                <span class="avatar-initial rounded bg-label-primary">
                  <i class="ti ti-map-pin"></i>
                </span>
              </div>
              <div>
                <h6 class="mb-1">Address</h6>
                <p class="text-muted mb-0">123 Business Street<br>City, State 12345</p>
              </div>
            </div>

            <div class="d-flex align-items-start mb-4">
              <div class="avatar avatar-sm flex-shrink-0 me-3">
                <span class="avatar-initial rounded bg-label-primary">
                  <i class="ti ti-phone"></i>
                </span>
              </div>
              <div>
                <h6 class="mb-1">Phone</h6>
                <p class="text-muted mb-0">+1 (555) 123-4567</p>
              </div>
            </div>

            <div class="d-flex align-items-start mb-4">
              <div class="avatar avatar-sm flex-shrink-0 me-3">
                <span class="avatar-initial rounded bg-label-primary">
                  <i class="ti ti-mail"></i>
                </span>
              </div>
              <div>
                <h6 class="mb-1">Email</h6>
                <p class="text-muted mb-0">info@example.com</p>
              </div>
            </div>

            <div class="d-flex align-items-start">
              <div class="avatar avatar-sm flex-shrink-0 me-3">
                <span class="avatar-initial rounded bg-label-primary">
                  <i class="ti ti-clock"></i>
                </span>
              </div>
              <div>
                <h6 class="mb-1">Business Hours</h6>
                <p class="text-muted mb-0">Mon - Fri: 9:00 AM - 6:00 PM<br>Sat - Sun: Closed</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Map Section -->
    <div class="row mt-5">
      <div class="col-12">
        <div class="card border-0 shadow-sm">
          <div class="card-body p-0">
            <div class="map-container" style="height: 400px; background: #f8f9fa; display: flex; align-items: center; justify-content: center;">
              <div class="text-center">
                <i class="ti ti-map-pin fs-1 text-muted mb-3"></i>
                <h5 class="text-muted">Interactive Map</h5>
                <p class="text-muted">Map integration can be added here</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- Contact: End -->
@endsection
