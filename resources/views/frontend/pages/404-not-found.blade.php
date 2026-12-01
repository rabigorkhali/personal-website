@extends('frontend.layouts.master')

@section('title', 'Page Not Found - ' . config('app.name'))
@section('description', 'The page you requested could not be found.')

@section('content')
<section class="section-py">
  <div class="container text-center py-5">
    <h1 class="mb-3">404</h1>
    <p class="mb-4">The page you requested could not be found.</p>
    <a href="{{ url('/') }}" class="btn btn-primary">Back to Home</a>
  </div>
</section>
@endsection
