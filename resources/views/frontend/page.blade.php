@extends('frontend.layouts.master')

@section('title', ($page->meta_title ?: $page->title) . ' - ' . config('app.name'))
@section('description', $page->meta_description ?: \Illuminate\Support\Str::limit(strip_tags($page->body), 155))

@section('content')
<section class="section-py">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-9">
        <div class="mb-4">
          <h1 class="mb-2">{{ $page->title }}</h1>
          <p class="text-muted mb-0">The Ranking Journal</p>
        </div>
        <div class="card border-0 shadow-sm">
          <div class="card-body p-4 p-md-5 legal-page-content">
            {!! $page->body !!}
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<style>
  .legal-page-content h2 { font-size: 1.5rem; margin-bottom: 1rem; }
  .legal-page-content h3 { font-size: 1.15rem; margin-top: 1.5rem; margin-bottom: .75rem; }
  .legal-page-content p, .legal-page-content li { line-height: 1.7; }
  .legal-page-content ul { padding-left: 1.25rem; }
</style>
@endsection
