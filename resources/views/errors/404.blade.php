@extends('frontend.layouts.master')

@php
  $seoConfig = config('seo');
  $title = 'Page Not Found | ' . $seoConfig['site']['name'];
  $description = 'Sorry, we could not find the page you were looking for. Explore recent projects, read about Rabi Gorkhali, or get in touch for a new project.';
  $canonicalBase = rtrim($seoConfig['site']['url'], '/');
  $canonical = $canonicalBase . '/404';
@endphp

@section('title', $title)
@section('description', $description)

@section('content')
  <section class="section py-5" id="error-404">
    <div class="container text-center" data-aos="fade-up">
      <h1 class="display-4 fw-bold mb-4">Oops! That page has moved.</h1>
      <p class="lead mb-5">
        The URL you visited may have changed or no longer exists. Try one of the helpful links below or return to the homepage to continue exploring.
      </p>
      <div class="d-flex flex-wrap justify-content-center gap-3 mb-5">
        <a class="btn btn-primary px-4" href="{{ route('frontend.home') }}">Back to Home</a>
        <a class="btn btn-outline-primary px-4" href="{{ route('frontend.home') }}#projects">View Projects</a>
        <a class="btn btn-outline-secondary px-4" href="{{ route('frontend.home') }}#contact">Contact Rabi</a>
      </div>
      <div class="row gy-4 justify-content-center">
        <div class="col-md-4">
          <div class="card shadow-sm h-100">
            <div class="card-body">
              <h2 class="h5 fw-semibold">Popular Sections</h2>
              <ul class="list-unstyled mt-3 mb-0">
                <li><a href="{{ route('frontend.home') }}#about">About Rabi</a></li>
                <li><a href="{{ route('frontend.home') }}#skills">Skills & Expertise</a></li>
                <li><a href="{{ route('frontend.home') }}#resume">Professional Timeline</a></li>
              </ul>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card shadow-sm h-100">
            <div class="card-body">
              <h2 class="h5 fw-semibold">Need a Hand?</h2>
              <p class="mb-3">Reach out directly via email or phone and we will guide you to the right place.</p>
              <p class="mb-1"><i class="bi bi-envelope me-2"></i><a href="mailto:{{ $seoConfig['site']['contact_email'] }}">{{ $seoConfig['site']['contact_email'] }}</a></p>
              <p class="mb-0"><i class="bi bi-telephone me-2"></i><a href="tel:{{ preg_replace('/\\D+/', '', $seoConfig['site']['contact_phone']) }}">{{ $seoConfig['site']['contact_phone'] }}</a></p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection

