<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  
  @php
    $seoConfig = config('seo');
    $metaTags = \App\Helper\SeoHelper::generateMetaTags(
      $title ?? null,
      $description ?? null,
      $keywords ?? null,
      $canonical ?? null,
      $image ?? null
    );
  @endphp
  
  <!-- Primary Meta Tags -->
  <title>{{ $metaTags['title'] }}</title>
  <meta name="title" content="{{ $metaTags['title'] }}">
  <meta name="description" content="{{ $metaTags['description'] }}">
  <meta name="keywords" content="{{ $metaTags['keywords'] }}">
  <meta name="author" content="{{ $metaTags['author'] }}">
  <meta name="robots" content="{{ $metaTags['robots'] }}">
  <meta name="language" content="{{ str_replace('_', '-', app()->getLocale()) }}">
  <meta name="revisit-after" content="7 days">
  <meta name="distribution" content="global">
  <meta name="rating" content="general">
  
  <!-- Canonical URL -->
  <link rel="canonical" href="{{ $metaTags['canonical'] }}">
  
  <!-- Open Graph / Facebook -->
  <meta property="og:type" content="{{ $metaTags['og_type'] }}">
  <meta property="og:url" content="{{ $metaTags['og_url'] }}">
  <meta property="og:title" content="{{ $metaTags['og_title'] }}">
  <meta property="og:description" content="{{ $metaTags['og_description'] }}">
  <meta property="og:image" content="{{ $metaTags['og_image'] }}">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:site_name" content="{{ $metaTags['og_site_name'] }}">
  <meta property="og:locale" content="{{ str_replace('_', '-', app()->getLocale()) }}">
  
  <!-- Twitter -->
  <meta property="twitter:card" content="{{ $metaTags['twitter_card'] }}">
  <meta property="twitter:url" content="{{ $metaTags['og_url'] }}">
  <meta property="twitter:title" content="{{ $metaTags['twitter_title'] }}">
  <meta property="twitter:description" content="{{ $metaTags['twitter_description'] }}">
  <meta property="twitter:image" content="{{ $metaTags['twitter_image'] }}">
  <meta property="twitter:site" content="{{ $metaTags['twitter_site'] }}">
  <meta property="twitter:creator" content="{{ $metaTags['twitter_creator'] }}">
  
  <!-- Additional Meta Tags -->
  <meta name="theme-color" content="#0c4a6e">
  <meta name="msapplication-TileColor" content="#0c4a6e">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="default">
  <meta name="apple-mobile-web-app-title" content="{{ $seoConfig['site']['name'] }}">
  
  <!-- Favicons -->
  <link href="{{ asset('assets/img/rabigorkhaliphoto.png') }}" rel="icon">
  <link href="{{ asset('assets/img/rabigorkhaliphoto.png') }}" rel="apple-touch-icon">
  
  <!-- Preconnect to external domains -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="preconnect" href="https://www.google.com">
  <link rel="preconnect" href="https://www.google-analytics.com">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link rel="preload" href="{{ asset('theme/vendor/bootstrap/css/bootstrap.min.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <noscript><link href="{{ asset('theme/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet"></noscript>
  <link rel="preload" href="{{ asset('theme/vendor/bootstrap-icons/bootstrap-icons.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <noscript><link href="{{ asset('theme/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet"></noscript>
  <link rel="preload" href="{{ asset('theme/vendor/aos/aos.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <noscript><link href="{{ asset('theme/vendor/aos/aos.css') }}" rel="stylesheet"></noscript>
  <link rel="preload" href="{{ asset('theme/vendor/glightbox/css/glightbox.min.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <noscript><link href="{{ asset('theme/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet"></noscript>
  <link rel="preload" href="{{ asset('theme/vendor/swiper/swiper-bundle.min.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <noscript><link href="{{ asset('theme/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet"></noscript>

  <!-- Main CSS File -->
  <link rel="preload" href="{{ asset('theme/css/main.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <noscript><link href="{{ asset('theme/css/main.css') }}" rel="stylesheet"></noscript>

  <!-- JSON-LD Schema Markup -->
  <script type="application/ld+json">
  {!! \App\Helper\SeoHelper::generatePersonSchema() !!}
  </script>
  
  <script type="application/ld+json">
  {!! \App\Helper\SeoHelper::generateOrganizationSchema() !!}
  </script>
  
  <script type="application/ld+json">
  {!! \App\Helper\SeoHelper::generateWebsiteSchema() !!}
  </script>
  
  <script type="application/ld+json">
  {!! \App\Helper\SeoHelper::generateProjectsSchema() !!}
  </script>
  
  <script type="application/ld+json">
  {!! \App\Helper\SeoHelper::generateSkillsSchema() !!}
  </script>

  <!-- Additional Schema.org Types -->
  <script type="application/ld+json">
  {!! \App\Helper\SeoHelper::generateProfessionalServiceSchema() !!}
  </script>
  
  <script type="application/ld+json">
  {!! \App\Helper\SeoHelper::generateLocalBusinessSchema() !!}
  </script>
  
  <script type="application/ld+json">
  {!! \App\Helper\SeoHelper::generateContactPointSchema() !!}
  </script>
  
  <script type="application/ld+json">
  {!! \App\Helper\SeoHelper::generateSoftwareApplicationSchema() !!}
  </script>
  
  <script type="application/ld+json">
  {!! \App\Helper\SeoHelper::generateCourseSchema() !!}
  </script>
  
  <script type="application/ld+json">
  {!! \App\Helper\SeoHelper::generateJobPostingSchema() !!}
  </script>
  
  <script type="application/ld+json">
  {!! \App\Helper\SeoHelper::generateDefaultFaqSchema() !!}
  </script>

  @yield('styles')
  @stack('styles')
</head>

<body class="index-page">

  <header id="header" class="header dark-background d-flex flex-column">
    <i class="header-toggle d-xl-none bi bi-list"></i>

    <div class="profile-img">
      <picture>
        <source srcset="{{ asset('assets/img/rabigorkhaliphoto.webp') }}" type="image/webp">
        <source srcset="{{ asset('assets/img/rabigorkhaliphoto.jpeg') }}" type="image/jpeg">
        <img src="{{ asset('assets/img/rabigorkhaliphoto.jpeg') }}" alt="Portrait of Rabi Gorkhali" class="img-fluid rounded-circle" width="800" height="800" loading="lazy">
      </picture>
    </div>

    <a href="{{ route('frontend.home') }}" class="logo d-flex align-items-center justify-content-center">
      <!-- Uncomment the line below if you also wish to use an image logo -->
      <!-- <img src="{{ asset('tassets/img/rabigorkhaliphoto.jpeg') }}" alt=""> -->
      <span class="sitename">Rabi Gorkhali</span>
    </a>

    <div class="social-links text-center">
      <a href="https://x.com/RabiGorkhali" class="twitter"><i class="bi bi-twitter-x"></i></a>
      <a href="https://www.facebook.com/hiRabiGorkhali" class="facebook"><i class="bi bi-facebook"></i></a>
      <a href="https://www.instagram.com/rabi_gorkhali/" class="instagram"><i class="bi bi-instagram"></i></a>
      <a href="https://www.linkedin.com/in/rabi-gorkhali-b47598132/" class="linkedin"><i class="bi bi-linkedin"></i></a>
    </div>

    <nav id="navmenu" class="navmenu">
      <ul>
        @php
          $isToolPage = str_contains(request()->url(), 'ai')
            || str_contains(request()->url(), 'website-analyzer')
            || str_contains(request()->url(), 'calculator-hub')
            || str_contains(request()->url(), 'fun-viral')
            || str_contains(request()->url(), 'file-converter');
          $baseUrl = url('/');
        @endphp
        <li><a href="{{ $isToolPage ? $baseUrl . '#home' : '#home' }}" class="{{ request()->routeIs('frontend.home') ? 'active' : '' }}"><i class="bi bi-house navicon"></i>Home</a></li>
        <li><a href="{{ $isToolPage ? $baseUrl . '#about' : '#about' }}"><i class="bi bi-person navicon"></i> About</a></li>
        <li><a href="{{ $isToolPage ? $baseUrl . '#resume' : '#resume' }}"><i class="bi bi-file-earmark-text navicon"></i> Resume</a></li>
        <li><a href="{{ $isToolPage ? $baseUrl . '#projects' : '#projects' }}"><i class="bi bi-images navicon"></i> Portfolio</a></li>
        <li><a href="{{ $isToolPage ? $baseUrl . '#games' : '#games' }}"><i class="bi bi-controller navicon"></i> Games</a></li>
        <li><a href="{{ route('frontend.ai-text-detector') }}" class="{{ request()->routeIs('frontend.ai-text-detector') ? 'active' : '' }}"><i class="bi bi-robot navicon"></i> AI Text Detector</a></li>
        <li><a href="{{ route('frontend.website-analyzer') }}" class="{{ request()->routeIs('frontend.website-analyzer') ? 'active' : '' }}"><i class="bi bi-graph-up-arrow navicon"></i> Free Website Audit</a></li>
        <li><a href="{{ route('frontend.file-converter') }}" class="{{ request()->routeIs('frontend.file-converter') ? 'active' : '' }}"><i class="bi bi-arrow-left-right navicon"></i> File Converter</a></li>
        <li><a href="{{ route('frontend.calculator-hub') }}" class="{{ request()->routeIs('frontend.calculator-hub') ? 'active' : '' }}"><i class="bi bi-calculator navicon"></i> Calculator Hub</a></li>
        <li><a href="{{ route('frontend.fun-viral-tools') }}" class="{{ request()->routeIs('frontend.fun-viral-tools') ? 'active' : '' }}"><i class="bi bi-stars navicon"></i> Fun Viral Tools</a></li>
        <li><a href="{{ $isToolPage ? $baseUrl . '#contact' : '#contact' }}"><i class="bi bi-envelope navicon"></i> Contact</a></li>
      </ul>
    </nav>

  </header>

  <main class="main">
    @yield('content')
  </main>

  <footer id="footer" class="footer position-relative light-background">
    <div class="container">
      <div class="copyright text-center ">
        <p>© <span>Copyright</span> <strong class="px-1 sitename">@2025</strong> <span>All Rights Reserved</span></p>
      </div>
      <div class="credits">
        <!-- All the links in the footer should remain intact. -->
        <!-- You can delete the links only if you've purchased the pro version. -->
        <!-- Licensing information: https://bootstrapmade.com/license/ -->
        <!-- Purchase the pro version with working PHP/AJAX contact form: [buy-url] -->
        Designed by Rabi Gorkhali
    </div>
  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script defer src="{{ asset('theme/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script defer src="{{ asset('theme/vendor/php-email-form/validate.js') }}"></script>
  <script defer src="{{ asset('theme/vendor/aos/aos.js') }}"></script>
  <script defer src="{{ asset('theme/vendor/typed.js/typed.umd.js') }}"></script>
  <script defer src="{{ asset('theme/vendor/purecounter/purecounter_vanilla.js') }}"></script>
  <script defer src="{{ asset('theme/vendor/waypoints/noframework.waypoints.js') }}"></script>
  <script defer src="{{ asset('theme/vendor/glightbox/js/glightbox.min.js') }}"></script>
  <script defer src="{{ asset('theme/vendor/imagesloaded/imagesloaded.pkgd.min.js') }}"></script>
  <script defer src="{{ asset('theme/vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>
  <script defer src="{{ asset('theme/vendor/swiper/swiper-bundle.min.js') }}"></script>

  <!-- Main JS File -->
  <script defer src="{{ asset('theme/js/main.js') }}"></script>

  <!-- Google reCAPTCHA -->
  @if(config('services.recaptcha.site_key'))
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>
  @endif

  @yield('scripts')
  @stack('scripts')
</body>

</html>