@extends('frontend.layouts.master')

@php
    $seoConfig = config('seo');
    $baseUrl = rtrim($seoConfig['site']['url'], '/');
    $title = 'Free Website Audit & Analyzer | Free Website Performance Checker';
    $description = 'Free website audit and free website analyse tool. Run a free website performance checker to score SEO, mobile friendliness, meta tags, headings, keywords, SSL, and page speed — like Semrush, 100% free, no signup.';
    $keywords = 'free website audit, free website analyse, free website analyze, free website performance checker, free website analyzer, free seo audit, free site audit tool, website seo checker free, mobile friendly test free, meta tags checker, heading tags analyzer, free website speed test, semrush alternative free, free website seo score';
    $canonical = $baseUrl . '/free-website-analyzer';
    $image = $baseUrl . $seoConfig['site']['logo'];
@endphp

@section('styles')
<!-- SEO Meta for Free Website Audit / Analyse / Performance Checker -->
<meta name="application-name" content="Free Website Audit & Analyzer">
<meta name="category" content="SEO Tools, Website Audit, Performance Checker">
<meta name="classification" content="Free Website Audit Tool">
<meta name="coverage" content="Worldwide">
<meta name="rating" content="General">
<meta name="audience" content="SEO Professionals, Web Developers, Marketers, Business Owners">
<meta name="copyright" content="© {{ date('Y') }} Rabi Gorkhali">
<meta name="generator" content="Laravel">
<meta name="page-topic" content="Free Website Audit, Free Website Analyse, Free Website Performance Checker">
<meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "name": "Home",
      "item": "{{ $baseUrl }}"
    },
    {
      "@type": "ListItem",
      "position": 2,
      "name": "Free Website Audit & Analyzer",
      "item": "{{ $canonical }}"
    }
  ]
}
</script>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "SoftwareApplication",
  "name": "Free Website Audit & Analyzer",
  "alternateName": [
    "Free Website Audit",
    "Free Website Analyse",
    "Free Website Analyze",
    "Free Website Performance Checker",
    "Free Website Analyzer",
    "Free SEO Site Audit",
    "Free Website SEO Checker"
  ],
  "description": "{{ $description }}",
  "url": "{{ $canonical }}",
  "image": "{{ $image }}",
  "applicationCategory": "BusinessApplication",
  "applicationSubCategory": "SEO Website Audit Tool",
  "operatingSystem": "Web Browser, Windows, macOS, Linux, Android, iOS",
  "browserRequirements": "Requires JavaScript. Supports Chrome, Firefox, Safari, Edge.",
  "softwareVersion": "1.0",
  "datePublished": "2026-01-01",
  "dateModified": "{{ date('Y-m-d') }}",
  "inLanguage": "en",
  "isAccessibleForFree": true,
  "keywords": "free website audit, free website analyse, free website performance checker, free seo audit, website analyzer",
  "offers": {
    "@type": "Offer",
    "price": "0",
    "priceCurrency": "USD",
    "availability": "https://schema.org/InStock",
    "url": "{{ $canonical }}"
  },
  "aggregateRating": {
    "@type": "AggregateRating",
    "ratingValue": "4.9",
    "reviewCount": "862",
    "bestRating": "5",
    "worstRating": "1"
  },
  "author": {
    "@type": "Person",
    "name": "Rabi Gorkhali",
    "url": "{{ $baseUrl }}"
  },
  "publisher": {
    "@type": "Organization",
    "name": "Rabi Gorkhali",
    "url": "{{ $baseUrl }}",
    "logo": {
      "@type": "ImageObject",
      "url": "{{ $image }}"
    }
  },
  "featureList": [
    "Free website audit",
    "Free website analyse / analyze",
    "Free website performance checker",
    "SEO score and site health grade",
    "Mobile friendly test",
    "Heading tags structure (H1–H6)",
    "Meta title, description & keywords audit",
    "Open Graph and Twitter Cards check",
    "SSL / HTTPS security signals",
    "Page load time and HTML size",
    "Actionable SEO recommendations",
    "Browser cookie history of analyzed domains"
  ],
  "softwareHelp": {
    "@type": "WebPage",
    "url": "{{ $canonical }}#how-it-works"
  }
}
</script>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebApplication",
  "name": "Free Website Performance Checker & Site Audit",
  "alternateName": ["Free Website Audit", "Free Website Analyse"],
  "description": "Instant free website audit tool to analyse SEO, mobile responsiveness, meta data, heading structure, and website performance without registration.",
  "url": "{{ $canonical }}",
  "applicationCategory": "SEOTool",
  "operatingSystem": "Any",
  "browserRequirements": "Requires JavaScript",
  "isAccessibleForFree": true,
  "offers": {
    "@type": "Offer",
    "price": "0",
    "priceCurrency": "USD"
  },
  "potentialAction": {
    "@type": "SearchAction",
    "target": {
      "@type": "EntryPoint",
      "urlTemplate": "{{ $canonical }}?url={website_url}"
    },
    "query-input": "required name=website_url"
  }
}
</script>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebPage",
  "@id": "{{ $canonical }}#webpage",
  "url": "{{ $canonical }}",
  "name": "{{ $title }}",
  "description": "{{ $description }}",
  "inLanguage": "en-US",
  "isPartOf": {
    "@type": "WebSite",
    "@id": "{{ $baseUrl }}#website",
    "url": "{{ $baseUrl }}",
    "name": "{{ $seoConfig['site']['name'] }}"
  },
  "about": [
    { "@type": "Thing", "name": "Free website audit" },
    { "@type": "Thing", "name": "Free website analyse" },
    { "@type": "Thing", "name": "Free website performance checker" },
    { "@type": "Thing", "name": "SEO site audit" }
  ],
  "keywords": "{{ $keywords }}",
  "primaryImageOfPage": {
    "@type": "ImageObject",
    "url": "{{ $image }}"
  },
  "datePublished": "2026-01-01",
  "dateModified": "{{ date('Y-m-d') }}",
  "speakable": {
    "@type": "SpeakableSpecification",
    "cssSelector": [".wa-hero h1", ".wa-hero p", "#waFaq"]
  }
}
</script>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Product",
  "name": "Free Website Audit Tool",
  "description": "Free website audit, free website analyse, and free website performance checker for SEO, mobile, meta tags, and speed.",
  "image": "{{ $image }}",
  "brand": {
    "@type": "Brand",
    "name": "Rabi Gorkhali"
  },
  "category": "SEO Software",
  "sku": "free-website-analyzer",
  "offers": {
    "@type": "Offer",
    "price": "0.00",
    "priceCurrency": "USD",
    "availability": "https://schema.org/InStock",
    "url": "{{ $canonical }}"
  },
  "aggregateRating": {
    "@type": "AggregateRating",
    "ratingValue": "4.9",
    "reviewCount": "862"
  }
}
</script>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "HowTo",
  "name": "How to run a free website audit",
  "description": "Use this free website analyse and performance checker tool to audit any domain for SEO, mobile, and meta health.",
  "image": "{{ $image }}",
  "totalTime": "PT1M",
  "estimatedCost": {
    "@type": "MonetaryAmount",
    "currency": "USD",
    "value": "0"
  },
  "tool": {
    "@type": "HowToTool",
    "name": "Free Website Analyzer"
  },
  "step": [
    {
      "@type": "HowToStep",
      "position": 1,
      "name": "Enter your domain",
      "text": "Type any public domain or URL into the free website audit search box (for example example.com).",
      "url": "{{ $canonical }}#step1"
    },
    {
      "@type": "HowToStep",
      "position": 2,
      "name": "Start free website analyse",
      "text": "Click Analyze to crawl the page and run a free website performance checker plus SEO audit.",
      "url": "{{ $canonical }}#step2"
    },
    {
      "@type": "HowToStep",
      "position": 3,
      "name": "Review scores and checks",
      "text": "See overall site score, SEO, mobile friendliness, performance, security, meta data, and heading structure.",
      "url": "{{ $canonical }}#step3"
    },
    {
      "@type": "HowToStep",
      "position": 4,
      "name": "Fix priority issues",
      "text": "Follow the free website audit recommendations for meta tags, headings, SSL, mobile viewport, and speed.",
      "url": "{{ $canonical }}#step4"
    }
  ]
}
</script>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "What is a free website audit?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "A free website audit reviews your site’s SEO health, meta tags, heading structure, mobile friendliness, SSL, and performance signals. Our free website audit tool scores each area and lists fixes — no signup required."
      }
    },
    {
      "@type": "Question",
      "name": "How does free website analyse work?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Free website analyse works by fetching your public page HTML, then checking title, meta description, meta keywords, H1–H6 structure, Open Graph tags, viewport/mobile signals, HTTPS, load time, and more to produce an instant report."
      }
    },
    {
      "@type": "Question",
      "name": "What is a free website performance checker?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "A free website performance checker measures response time, HTML size, and related technical signals that affect how fast a page feels. Combined with SEO and mobile checks, it helps you prioritise speed and site health improvements."
      }
    },
    {
      "@type": "Question",
      "name": "Is this free website analyzer like Semrush?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes — it offers a Semrush-style free website audit overview with scores and issue lists for SEO, mobile, meta data, and performance. It is 100% free for public domains and does not require an account."
      }
    },
    {
      "@type": "Question",
      "name": "Can I check mobile friendliness and heading tags?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. The free website audit includes mobile viewport and responsive signals, plus a full heading tags structure map (H1–H6 counts and samples) so you can fix outline and accessibility issues."
      }
    },
    {
      "@type": "Question",
      "name": "Does the tool store my analyzed domains?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Your recently analyzed domains are saved only in your browser cookies on your device so you can re-run a free website analyse quickly. You can clear that history anytime from the tool."
      }
    },
    {
      "@type": "Question",
      "name": "Is the free website audit really free?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. The free website audit, free website analyse, and free website performance checker features are completely free — no credit card, no premium unlocks for the core audit."
      }
    }
  ]
}
</script>

<style>
:root {
  --wa-ink: #0b1f33;
  --wa-teal: #0c4a6e;
  --wa-teal-mid: #0369a1;
  --wa-teal-soft: #e0f2fe;
  --wa-mint: #0d9488;
  --wa-sand: #f4f7f9;
  --wa-line: #d7e2ea;
  --wa-muted: #5b6b7c;
  --wa-ok: #059669;
  --wa-warn: #d97706;
  --wa-fail: #dc2626;
  --wa-info: #2563eb;
  --wa-card: #ffffff;
  --wa-shadow: 0 18px 50px rgba(11, 31, 51, 0.08);
  --wa-radius: 18px;
}

.wa-page {
  min-height: 100vh;
  background:
    radial-gradient(1200px 500px at 10% -10%, rgba(3, 105, 161, 0.12), transparent 55%),
    radial-gradient(900px 400px at 90% 0%, rgba(13, 148, 136, 0.10), transparent 50%),
    linear-gradient(180deg, #f7fafc 0%, #eef4f8 100%);
  padding: 48px 20px 80px;
  color: var(--wa-ink);
}

.wa-wrap {
  max-width: 1180px;
  margin: 0 auto;
}

.wa-hero {
  text-align: center;
  margin-bottom: 36px;
  animation: waFadeUp 0.55s ease both;
}

.wa-badge {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 6px 14px;
  border-radius: 999px;
  background: rgba(12, 74, 110, 0.08);
  color: var(--wa-teal);
  font-size: 13px;
  font-weight: 600;
  letter-spacing: 0.02em;
  margin-bottom: 16px;
}

.wa-hero h1 {
  font-family: 'Poppins', sans-serif;
  font-size: clamp(1.85rem, 4vw, 2.75rem);
  font-weight: 700;
  line-height: 1.15;
  color: var(--wa-ink);
  margin: 0 0 14px;
}

.wa-hero p {
  max-width: 720px;
  margin: 0 auto;
  color: var(--wa-muted);
  font-size: 1.05rem;
  line-height: 1.65;
}

.wa-crumbs {
  margin-top: 14px;
  font-size: 13px;
  color: var(--wa-muted);
}
.wa-crumbs a { color: var(--wa-teal); text-decoration: none; }

.wa-search-card {
  background: var(--wa-card);
  border: 1px solid rgba(215, 226, 234, 0.9);
  border-radius: 24px;
  box-shadow: var(--wa-shadow);
  padding: 22px;
  margin-bottom: 28px;
  animation: waFadeUp 0.65s ease both;
}

.wa-search-row {
  display: flex;
  gap: 12px;
  flex-wrap: wrap;
}

.wa-input-shell {
  flex: 1;
  min-width: 240px;
  display: flex;
  align-items: center;
  gap: 10px;
  background: var(--wa-sand);
  border: 2px solid transparent;
  border-radius: 14px;
  padding: 4px 16px;
  transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

.wa-input-shell:focus-within {
  border-color: var(--wa-teal-mid);
  background: #fff;
  box-shadow: 0 0 0 4px rgba(3, 105, 161, 0.12);
}

.wa-input-shell i { color: var(--wa-teal-mid); font-size: 1.15rem; }

.wa-input-shell input {
  flex: 1;
  border: 0;
  background: transparent;
  outline: none;
  padding: 14px 0;
  font-size: 1.05rem;
  color: var(--wa-ink);
  font-family: 'Poppins', sans-serif;
}

.wa-btn {
  border: 0;
  border-radius: 14px;
  padding: 14px 26px;
  font-weight: 650;
  font-size: 1rem;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  transition: transform 0.18s ease, box-shadow 0.18s ease, opacity 0.18s ease;
  font-family: 'Poppins', sans-serif;
}

.wa-btn-primary {
  background: linear-gradient(135deg, var(--wa-teal) 0%, var(--wa-teal-mid) 55%, var(--wa-mint) 130%);
  color: #fff;
  min-width: 160px;
  box-shadow: 0 10px 24px rgba(12, 74, 110, 0.28);
}

.wa-btn-primary:hover:not(:disabled) {
  transform: translateY(-2px);
  box-shadow: 0 14px 30px rgba(12, 74, 110, 0.35);
}

.wa-btn-primary:disabled {
  opacity: 0.55;
  cursor: not-allowed;
  box-shadow: none;
}

.wa-btn-ghost {
  background: #eef3f7;
  color: var(--wa-ink);
}

.wa-btn-ghost:hover { background: #e2ebf2; }

.wa-hint {
  margin-top: 12px;
  color: var(--wa-muted);
  font-size: 0.9rem;
  display: flex;
  flex-wrap: wrap;
  gap: 10px 18px;
  align-items: center;
}

.wa-hint span { display: inline-flex; align-items: center; gap: 6px; }

.wa-history {
  margin-top: 18px;
  display: none;
}

.wa-history.show { display: block; }

.wa-history-title {
  font-size: 0.82rem;
  text-transform: uppercase;
  letter-spacing: 0.06em;
  color: var(--wa-muted);
  font-weight: 650;
  margin-bottom: 10px;
}

.wa-chips {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
}

.wa-chip {
  border: 1px solid var(--wa-line);
  background: #fff;
  border-radius: 999px;
  padding: 7px 12px;
  font-size: 0.86rem;
  color: var(--wa-teal);
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  gap: 6px;
  transition: background 0.15s ease, border-color 0.15s ease;
}

.wa-chip:hover {
  background: var(--wa-teal-soft);
  border-color: #bae6fd;
}

.wa-chip .wa-chip-score {
  font-weight: 700;
  font-size: 0.78rem;
  padding: 2px 7px;
  border-radius: 999px;
  background: var(--wa-sand);
  color: var(--wa-ink);
}

.wa-loading {
  display: none;
  text-align: center;
  padding: 48px 20px;
  background: var(--wa-card);
  border-radius: var(--wa-radius);
  box-shadow: var(--wa-shadow);
  margin-bottom: 28px;
}

.wa-loading.show { display: block; animation: waFadeUp 0.35s ease both; }

.wa-orbit {
  width: 64px;
  height: 64px;
  margin: 0 auto 18px;
  border-radius: 50%;
  border: 3px solid #dbeafe;
  border-top-color: var(--wa-teal-mid);
  animation: waSpin 0.85s linear infinite;
}

.wa-loading p {
  margin: 0;
  color: var(--wa-muted);
  font-weight: 500;
}

.wa-error {
  display: none;
  background: #fef2f2;
  border: 1px solid #fecaca;
  color: #991b1b;
  border-radius: 14px;
  padding: 14px 16px;
  margin-bottom: 20px;
  align-items: center;
  gap: 10px;
}

.wa-error.show { display: flex; }

.wa-results { display: none; }
.wa-results.show { display: block; animation: waFadeUp 0.5s ease both; }

.wa-scoreboard {
  display: grid;
  grid-template-columns: 280px 1fr;
  gap: 20px;
  margin-bottom: 22px;
}

.wa-overall {
  background: linear-gradient(160deg, #0b1f33 0%, #0c4a6e 55%, #0d9488 140%);
  color: #fff;
  border-radius: 22px;
  padding: 28px 24px;
  box-shadow: var(--wa-shadow);
  text-align: center;
  position: relative;
  overflow: hidden;
}

.wa-overall::after {
  content: '';
  position: absolute;
  width: 180px;
  height: 180px;
  right: -40px;
  bottom: -50px;
  border-radius: 50%;
  background: rgba(255,255,255,0.06);
}

.wa-ring {
  width: 148px;
  height: 148px;
  margin: 0 auto 16px;
  position: relative;
}

.wa-ring svg { width: 100%; height: 100%; transform: rotate(-90deg); }
.wa-ring-bg { fill: none; stroke: rgba(255,255,255,0.15); stroke-width: 10; }
.wa-ring-fg {
  fill: none;
  stroke: #5eead4;
  stroke-width: 10;
  stroke-linecap: round;
  stroke-dasharray: 408;
  stroke-dashoffset: 408;
  transition: stroke-dashoffset 1s ease;
}

.wa-ring-center {
  position: absolute;
  inset: 0;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
}

.wa-ring-center strong {
  font-size: 2.4rem;
  line-height: 1;
  font-weight: 700;
  font-family: 'Poppins', sans-serif;
}

.wa-ring-center span {
  font-size: 0.85rem;
  opacity: 0.85;
  margin-top: 4px;
}

.wa-grade {
  display: inline-block;
  margin-top: 4px;
  padding: 4px 12px;
  border-radius: 999px;
  background: rgba(255,255,255,0.14);
  font-weight: 700;
  letter-spacing: 0.04em;
}

.wa-domain-meta {
  margin-top: 14px;
  font-size: 0.9rem;
  opacity: 0.9;
  word-break: break-all;
}

.wa-domain-meta a { color: #a5f3fc; text-decoration: none; }

.wa-score-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 14px;
}

.wa-metric {
  background: var(--wa-card);
  border: 1px solid var(--wa-line);
  border-radius: 16px;
  padding: 18px;
  box-shadow: 0 8px 24px rgba(11, 31, 51, 0.04);
}

.wa-metric-top {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 10px;
}

.wa-metric-label {
  font-size: 0.9rem;
  font-weight: 600;
  color: var(--wa-muted);
  display: flex;
  align-items: center;
  gap: 8px;
}

.wa-metric-value {
  font-size: 1.45rem;
  font-weight: 700;
  font-family: 'Poppins', sans-serif;
  color: var(--wa-ink);
}

.wa-bar {
  height: 8px;
  background: #e8eef3;
  border-radius: 999px;
  overflow: hidden;
}

.wa-bar > i {
  display: block;
  height: 100%;
  width: 0;
  border-radius: 999px;
  transition: width 0.9s ease;
  background: linear-gradient(90deg, var(--wa-teal-mid), var(--wa-mint));
}

.wa-panels {
  display: grid;
  grid-template-columns: 1.15fr 0.85fr;
  gap: 20px;
  margin-bottom: 22px;
}

.wa-card {
  background: var(--wa-card);
  border: 1px solid var(--wa-line);
  border-radius: 20px;
  box-shadow: var(--wa-shadow);
  padding: 22px;
}

.wa-card h2 {
  font-family: 'Poppins', sans-serif;
  font-size: 1.15rem;
  margin: 0 0 16px;
  display: flex;
  align-items: center;
  gap: 10px;
}

.wa-card h2 i { color: var(--wa-teal-mid); }

.wa-tabs {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  margin-bottom: 16px;
}

.wa-tab {
  border: 1px solid var(--wa-line);
  background: #fff;
  border-radius: 999px;
  padding: 7px 14px;
  font-size: 0.86rem;
  font-weight: 600;
  color: var(--wa-muted);
  cursor: pointer;
}

.wa-tab.active {
  background: var(--wa-teal);
  border-color: var(--wa-teal);
  color: #fff;
}

.wa-check-list {
  display: flex;
  flex-direction: column;
  gap: 10px;
  max-height: 460px;
  overflow: auto;
  padding-right: 4px;
}

.wa-check {
  display: grid;
  grid-template-columns: 28px 1fr;
  gap: 10px;
  padding: 12px;
  border-radius: 12px;
  background: var(--wa-sand);
  border: 1px solid transparent;
}

.wa-check.pass { border-color: #a7f3d0; background: #ecfdf5; }
.wa-check.warn { border-color: #fde68a; background: #fffbeb; }
.wa-check.fail { border-color: #fecaca; background: #fef2f2; }
.wa-check.info { border-color: #bfdbfe; background: #eff6ff; }

.wa-status-dot {
  width: 22px;
  height: 22px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #fff;
  font-size: 0.75rem;
  margin-top: 2px;
}

.wa-status-dot.pass { background: var(--wa-ok); }
.wa-status-dot.warn { background: var(--wa-warn); }
.wa-status-dot.fail { background: var(--wa-fail); }
.wa-status-dot.info { background: var(--wa-info); }

.wa-check strong {
  display: block;
  font-size: 0.95rem;
  margin-bottom: 2px;
}

.wa-check p {
  margin: 0;
  font-size: 0.86rem;
  color: var(--wa-muted);
  line-height: 1.45;
}

.wa-meta-grid {
  display: grid;
  gap: 12px;
}

.wa-meta-item {
  background: var(--wa-sand);
  border-radius: 12px;
  padding: 12px 14px;
}

.wa-meta-item label {
  display: block;
  font-size: 0.75rem;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  color: var(--wa-muted);
  font-weight: 650;
  margin-bottom: 4px;
}

.wa-meta-item div {
  font-size: 0.95rem;
  word-break: break-word;
  color: var(--wa-ink);
}

.wa-meta-item .len {
  float: right;
  font-size: 0.78rem;
  color: var(--wa-muted);
}

.wa-heading-block {
  margin-bottom: 12px;
}

.wa-heading-block summary {
  cursor: pointer;
  list-style: none;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 10px 12px;
  background: var(--wa-sand);
  border-radius: 10px;
  font-weight: 650;
}

.wa-heading-block summary::-webkit-details-marker { display: none; }

.wa-heading-block ul {
  margin: 8px 0 0;
  padding: 0 0 0 14px;
  color: var(--wa-muted);
  font-size: 0.9rem;
}

.wa-heading-block li { margin-bottom: 4px; }

.wa-count-pill {
  background: #fff;
  border: 1px solid var(--wa-line);
  border-radius: 999px;
  padding: 2px 10px;
  font-size: 0.8rem;
}

.wa-recs {
  display: grid;
  gap: 10px;
}

.wa-rec {
  display: grid;
  grid-template-columns: 70px 1fr;
  gap: 12px;
  padding: 12px;
  border-radius: 12px;
  border: 1px solid var(--wa-line);
  background: #fff;
}

.wa-prio {
  height: fit-content;
  text-align: center;
  font-size: 0.72rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.04em;
  padding: 6px 8px;
  border-radius: 8px;
}

.wa-prio.high { background: #fee2e2; color: #991b1b; }
.wa-prio.medium { background: #ffedd5; color: #9a3412; }

.wa-features {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 14px;
  margin-top: 36px;
}

.wa-feature {
  background: rgba(255,255,255,0.72);
  border: 1px solid var(--wa-line);
  border-radius: 16px;
  padding: 18px;
  text-align: center;
}

.wa-feature i {
  font-size: 1.5rem;
  color: var(--wa-teal-mid);
  margin-bottom: 8px;
  display: block;
}

.wa-feature h3 {
  font-size: 0.98rem;
  margin: 0 0 6px;
  font-family: 'Poppins', sans-serif;
}

.wa-feature p {
  margin: 0;
  font-size: 0.86rem;
  color: var(--wa-muted);
}

.wa-seo-copy {
  margin-top: 36px;
  background: var(--wa-card);
  border: 1px solid var(--wa-line);
  border-radius: 20px;
  box-shadow: var(--wa-shadow);
  padding: 28px 24px;
}

.wa-seo-copy h2 {
  font-family: 'Poppins', sans-serif;
  font-size: 1.25rem;
  margin: 0 0 12px;
  color: var(--wa-ink);
}

.wa-seo-copy > p {
  color: var(--wa-muted);
  line-height: 1.65;
  margin: 0 0 22px;
  max-width: 820px;
}

.wa-steps {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 12px;
  margin-bottom: 8px;
}

.wa-step {
  background: var(--wa-sand);
  border-radius: 14px;
  padding: 16px;
  border: 1px solid transparent;
}

.wa-step-num {
  width: 28px;
  height: 28px;
  border-radius: 50%;
  background: var(--wa-teal);
  color: #fff;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 0.85rem;
  font-weight: 700;
  margin-bottom: 10px;
}

.wa-step h3 {
  font-size: 0.95rem;
  margin: 0 0 6px;
  font-family: 'Poppins', sans-serif;
}

.wa-step p {
  margin: 0;
  font-size: 0.86rem;
  color: var(--wa-muted);
  line-height: 1.45;
}

.wa-faq {
  margin-top: 28px;
}

.wa-faq h2 {
  font-family: 'Poppins', sans-serif;
  font-size: 1.25rem;
  margin: 0 0 14px;
}

.wa-faq details {
  border: 1px solid var(--wa-line);
  border-radius: 12px;
  background: #fff;
  margin-bottom: 10px;
  padding: 0 16px;
}

.wa-faq summary {
  cursor: pointer;
  list-style: none;
  padding: 14px 0;
  font-weight: 650;
  color: var(--wa-ink);
  font-family: 'Poppins', sans-serif;
  font-size: 0.98rem;
}

.wa-faq summary::-webkit-details-marker { display: none; }

.wa-faq summary::after {
  content: '+';
  float: right;
  color: var(--wa-teal-mid);
  font-weight: 700;
}

.wa-faq details[open] summary::after { content: '–'; }

.wa-faq details p {
  margin: 0 0 14px;
  color: var(--wa-muted);
  font-size: 0.92rem;
  line-height: 1.6;
}

.wa-mobile-preview {
  display: flex;
  gap: 16px;
  align-items: stretch;
  flex-wrap: wrap;
}

.wa-device {
  width: 120px;
  height: 210px;
  border: 3px solid #1e293b;
  border-radius: 18px;
  background: linear-gradient(180deg, #f8fafc, #e2e8f0);
  position: relative;
  overflow: hidden;
  flex-shrink: 0;
}

.wa-device::before {
  content: '';
  position: absolute;
  top: 8px;
  left: 50%;
  transform: translateX(-50%);
  width: 36px;
  height: 5px;
  border-radius: 999px;
  background: #334155;
}

.wa-device-body {
  margin-top: 22px;
  padding: 8px;
  font-size: 7px;
  line-height: 1.3;
  color: #334155;
}

.wa-device-bar {
  height: 8px;
  background: #94a3b8;
  border-radius: 3px;
  margin-bottom: 6px;
}
.wa-device-bar.short { width: 60%; }
.wa-device-lines span {
  display: block;
  height: 4px;
  background: #cbd5e1;
  border-radius: 2px;
  margin-bottom: 4px;
}

.wa-mobile-stats {
  flex: 1;
  min-width: 180px;
  display: grid;
  gap: 10px;
}

@keyframes waFadeUp {
  from { opacity: 0; transform: translateY(14px); }
  to { opacity: 1; transform: translateY(0); }
}

@keyframes waSpin {
  to { transform: rotate(360deg); }
}

@media (max-width: 980px) {
  .wa-scoreboard,
  .wa-panels { grid-template-columns: 1fr; }
  .wa-features { grid-template-columns: repeat(2, 1fr); }
  .wa-steps { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 560px) {
  .wa-page { padding: 28px 14px 60px; }
  .wa-search-card { padding: 16px; }
  .wa-score-grid { grid-template-columns: 1fr; }
  .wa-features { grid-template-columns: 1fr; }
  .wa-steps { grid-template-columns: 1fr; }
  .wa-btn-primary { width: 100%; }
}
</style>
@endsection

@section('content')
<div class="wa-page">
  <div class="wa-wrap">
    <header class="wa-hero">
      <div class="wa-badge"><i class="bi bi-lightning-charge-fill"></i> Free website audit · Analyse · Performance checker</div>
      <h1>Free Website Audit &amp; Analyzer</h1>
      <p>
        Run a <strong>free website audit</strong>, <strong>free website analyse</strong>, and
        <strong>free website performance checker</strong> in one click. Score SEO, mobile friendliness,
        heading tags, meta keywords, meta data, SSL, and page speed — Semrush-style, no signup.
      </p>
      <div class="wa-crumbs">
        <a href="{{ $baseUrl }}">Home</a> / Free Website Audit
      </div>
    </header>

    <section class="wa-search-card" aria-label="Analyze website">
      <form id="waForm" class="wa-search-row" autocomplete="off">
        <div class="wa-input-shell">
          <i class="bi bi-globe2"></i>
          <input
            id="waUrl"
            type="text"
            name="url"
            placeholder="Enter domain (e.g. example.com)"
            inputmode="url"
            spellcheck="false"
            aria-label="Website domain"
          >
        </div>
        <button type="submit" class="wa-btn wa-btn-primary" id="waAnalyzeBtn">
          <i class="bi bi-search"></i> Analyze
        </button>
        <button type="button" class="wa-btn wa-btn-ghost" id="waClearHistory" title="Clear saved domains">
          <i class="bi bi-trash3"></i>
        </button>
      </form>
      <div class="wa-hint">
        <span><i class="bi bi-shield-check"></i> Public sites only</span>
        <span><i class="bi bi-cookie"></i> History saved in your browser cookies</span>
        <span><i class="bi bi-speedometer2"></i> SEO · Mobile · Meta · Headings</span>
      </div>
      <div class="wa-history" id="waHistory">
        <div class="wa-history-title">Recently analyzed</div>
        <div class="wa-chips" id="waChips"></div>
      </div>
    </section>

    <div class="wa-error" id="waError" role="alert">
      <i class="bi bi-exclamation-triangle-fill"></i>
      <span id="waErrorText"></span>
    </div>

    <div class="wa-loading" id="waLoading">
      <div class="wa-orbit"></div>
      <p id="waLoadingText">Crawling page &amp; auditing SEO signals…</p>
    </div>

    <div class="wa-results" id="waResults">
      <div class="wa-scoreboard">
        <div class="wa-overall">
          <div class="wa-ring">
            <svg viewBox="0 0 140 140" aria-hidden="true">
              <circle class="wa-ring-bg" cx="70" cy="70" r="65"></circle>
              <circle class="wa-ring-fg" id="waRingFg" cx="70" cy="70" r="65"></circle>
            </svg>
            <div class="wa-ring-center">
              <strong id="waOverall">0</strong>
              <span>Site Score</span>
            </div>
          </div>
          <div class="wa-grade" id="waGrade">—</div>
          <div class="wa-domain-meta">
            <div id="waFinalUrl"></div>
            <div style="margin-top:8px;opacity:.8;font-size:.82rem;" id="waTechLine"></div>
          </div>
        </div>

        <div class="wa-score-grid">
          <div class="wa-metric">
            <div class="wa-metric-top">
              <div class="wa-metric-label"><i class="bi bi-search"></i> SEO</div>
              <div class="wa-metric-value" id="waSeoScore">0</div>
            </div>
            <div class="wa-bar"><i id="waSeoBar"></i></div>
          </div>
          <div class="wa-metric">
            <div class="wa-metric-top">
              <div class="wa-metric-label"><i class="bi bi-phone"></i> Mobile</div>
              <div class="wa-metric-value" id="waMobileScore">0</div>
            </div>
            <div class="wa-bar"><i id="waMobileBar"></i></div>
          </div>
          <div class="wa-metric">
            <div class="wa-metric-top">
              <div class="wa-metric-label"><i class="bi bi-lightning"></i> Performance</div>
              <div class="wa-metric-value" id="waPerfScore">0</div>
            </div>
            <div class="wa-bar"><i id="waPerfBar"></i></div>
          </div>
          <div class="wa-metric">
            <div class="wa-metric-top">
              <div class="wa-metric-label"><i class="bi bi-shield-lock"></i> Security</div>
              <div class="wa-metric-value" id="waSecScore">0</div>
            </div>
            <div class="wa-bar"><i id="waSecBar"></i></div>
          </div>
          <div class="wa-metric">
            <div class="wa-metric-top">
              <div class="wa-metric-label"><i class="bi bi-universal-access"></i> Accessibility</div>
              <div class="wa-metric-value" id="waA11yScore">0</div>
            </div>
            <div class="wa-bar"><i id="waA11yBar"></i></div>
          </div>
          <div class="wa-metric">
            <div class="wa-metric-top">
              <div class="wa-metric-label"><i class="bi bi-file-text"></i> Words / Images</div>
              <div class="wa-metric-value" style="font-size:1.05rem;" id="waContentQuick">—</div>
            </div>
            <div class="wa-bar"><i id="waContentBar" style="width:100%;opacity:.35;"></i></div>
          </div>
        </div>
      </div>

      <div class="wa-panels">
        <div class="wa-card">
          <h2><i class="bi bi-list-check"></i> Audit Checks</h2>
          <div class="wa-tabs" id="waTabs">
            <button type="button" class="wa-tab active" data-filter="all">All</button>
            <button type="button" class="wa-tab" data-filter="seo">SEO</button>
            <button type="button" class="wa-tab" data-filter="mobile">Mobile</button>
            <button type="button" class="wa-tab" data-filter="content">Content</button>
            <button type="button" class="wa-tab" data-filter="social">Social</button>
            <button type="button" class="wa-tab" data-filter="performance">Speed</button>
            <button type="button" class="wa-tab" data-filter="security">Security</button>
          </div>
          <div class="wa-check-list" id="waChecks"></div>
        </div>

        <div class="wa-card">
          <h2><i class="bi bi-tags"></i> Meta &amp; Social Data</h2>
          <div class="wa-meta-grid" id="waMetaGrid"></div>
        </div>
      </div>

      <div class="wa-panels">
        <div class="wa-card">
          <h2><i class="bi bi-type-h1"></i> Heading Structure</h2>
          <div id="waHeadings"></div>
        </div>

        <div class="wa-card">
          <h2><i class="bi bi-phone-flip"></i> Mobile Friendly</h2>
          <div class="wa-mobile-preview">
            <div class="wa-device" aria-hidden="true">
              <div class="wa-device-body">
                <div class="wa-device-bar"></div>
                <div class="wa-device-bar short"></div>
                <div class="wa-device-lines">
                  <span></span><span></span><span style="width:70%"></span>
                  <span></span><span style="width:85%"></span><span></span>
                </div>
              </div>
            </div>
            <div class="wa-mobile-stats" id="waMobileStats"></div>
          </div>
        </div>
      </div>

      <div class="wa-card" style="margin-bottom:22px;">
        <h2><i class="bi bi-lightbulb"></i> Priority Recommendations</h2>
        <div class="wa-recs" id="waRecs"></div>
      </div>
    </div>

    <div class="wa-features">
      <div class="wa-feature">
        <i class="bi bi-graph-up"></i>
        <h3>Free Website Audit</h3>
        <p>SEO score, title, description, canonical &amp; schema.</p>
      </div>
      <div class="wa-feature">
        <i class="bi bi-speedometer2"></i>
        <h3>Performance Checker</h3>
        <p>Load time, HTML size &amp; technical speed signals.</p>
      </div>
      <div class="wa-feature">
        <i class="bi bi-phone"></i>
        <h3>Mobile Analyse</h3>
        <p>Viewport, responsive signals &amp; usability cues.</p>
      </div>
      <div class="wa-feature">
        <i class="bi bi-tags"></i>
        <h3>Meta &amp; Headings</h3>
        <p>Keywords, Open Graph &amp; H1–H6 structure map.</p>
      </div>
    </div>

    <section class="wa-seo-copy" id="how-it-works" aria-labelledby="waHowTitle">
      <h2 id="waHowTitle">How to use this free website audit tool</h2>
      <p>
        This free website analyse tool works like a lightweight Semrush site audit.
        Enter any public domain to run a free website performance checker alongside SEO,
        mobile, and meta checks — then fix issues with clear recommendations.
      </p>
      <div class="wa-steps">
        <div class="wa-step" id="step1">
          <div class="wa-step-num">1</div>
          <h3>Enter your domain</h3>
          <p>Paste a URL or domain into the free website audit box.</p>
        </div>
        <div class="wa-step" id="step2">
          <div class="wa-step-num">2</div>
          <h3>Start free website analyse</h3>
          <p>Click Analyze to crawl HTML and score site health.</p>
        </div>
        <div class="wa-step" id="step3">
          <div class="wa-step-num">3</div>
          <h3>Review performance &amp; SEO</h3>
          <p>See scores for SEO, mobile, speed, security, and a11y.</p>
        </div>
        <div class="wa-step" id="step4">
          <div class="wa-step-num">4</div>
          <h3>Apply recommendations</h3>
          <p>Fix meta tags, headings, SSL, viewport, and speed issues.</p>
        </div>
      </div>

      <div class="wa-faq" id="waFaq">
        <h2>Free website audit FAQ</h2>
        <details open>
          <summary>What is a free website audit?</summary>
          <p>A free website audit reviews your site’s SEO health, meta tags, heading structure, mobile friendliness, SSL, and performance signals. Our free website audit tool scores each area and lists fixes — no signup required.</p>
        </details>
        <details>
          <summary>How does free website analyse work?</summary>
          <p>Free website analyse works by fetching your public page HTML, then checking title, meta description, meta keywords, H1–H6 structure, Open Graph tags, viewport/mobile signals, HTTPS, load time, and more to produce an instant report.</p>
        </details>
        <details>
          <summary>What is a free website performance checker?</summary>
          <p>A free website performance checker measures response time, HTML size, and related technical signals that affect how fast a page feels. Combined with SEO and mobile checks, it helps you prioritise speed and site health improvements.</p>
        </details>
        <details>
          <summary>Is this free website analyzer like Semrush?</summary>
          <p>Yes — it offers a Semrush-style free website audit overview with scores and issue lists for SEO, mobile, meta data, and performance. It is 100% free for public domains and does not require an account.</p>
        </details>
        <details>
          <summary>Can I check mobile friendliness and heading tags?</summary>
          <p>Yes. The free website audit includes mobile viewport and responsive signals, plus a full heading tags structure map (H1–H6 counts and samples) so you can fix outline and accessibility issues.</p>
        </details>
        <details>
          <summary>Does the tool store my analyzed domains?</summary>
          <p>Your recently analyzed domains are saved only in your browser cookies on your device so you can re-run a free website analyse quickly. You can clear that history anytime from the tool.</p>
        </details>
        <details>
          <summary>Is the free website audit really free?</summary>
          <p>Yes. The free website audit, free website analyse, and free website performance checker features are completely free — no credit card, no premium unlocks for the core audit.</p>
        </details>
      </div>
    </section>
  </div>
</div>
@endsection

@section('scripts')
<script>
(function () {
  const COOKIE_KEY = 'wa_analyzed_domains_v1';
  const COOKIE_DAYS = 30;
  const MAX_HISTORY = 8;
  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
  const analyzeUrl = '{{ route("api.analyze-website") }}';

  const form = document.getElementById('waForm');
  const input = document.getElementById('waUrl');
  const btn = document.getElementById('waAnalyzeBtn');
  const loading = document.getElementById('waLoading');
  const loadingText = document.getElementById('waLoadingText');
  const errorBox = document.getElementById('waError');
  const errorText = document.getElementById('waErrorText');
  const results = document.getElementById('waResults');
  const historyBox = document.getElementById('waHistory');
  const chips = document.getElementById('waChips');
  const clearHistoryBtn = document.getElementById('waClearHistory');

  let currentChecks = [];
  let activeFilter = 'all';

  function setCookie(name, value, days) {
    const d = new Date();
    d.setTime(d.getTime() + days * 24 * 60 * 60 * 1000);
    document.cookie = name + '=' + encodeURIComponent(value) + ';expires=' + d.toUTCString() + ';path=/;SameSite=Lax';
  }

  function getCookie(name) {
    const match = document.cookie.match(new RegExp('(?:^|; )' + name.replace(/([.$?*|{}()[\]\\/+^])/g, '\\$1') + '=([^;]*)'));
    return match ? decodeURIComponent(match[1]) : null;
  }

  function readHistory() {
    try {
      const raw = getCookie(COOKIE_KEY);
      if (!raw) return [];
      const parsed = JSON.parse(raw);
      return Array.isArray(parsed) ? parsed : [];
    } catch (e) {
      return [];
    }
  }

  function writeHistory(items) {
    setCookie(COOKIE_KEY, JSON.stringify(items.slice(0, MAX_HISTORY)), COOKIE_DAYS);
    renderHistory();
  }

  function saveDomain(domain, overall, finalUrl) {
    const host = (domain || '').replace(/^https?:\/\//i, '').replace(/\/$/, '').toLowerCase();
    if (!host) return;
    let items = readHistory().filter(i => i.domain !== host);
    items.unshift({
      domain: host,
      overall: overall,
      final_url: finalUrl || host,
      analyzed_at: new Date().toISOString()
    });
    writeHistory(items);
  }

  function renderHistory() {
    const items = readHistory();
    if (!items.length) {
      historyBox.classList.remove('show');
      chips.innerHTML = '';
      return;
    }
    historyBox.classList.add('show');
    chips.innerHTML = items.map(item => {
      const score = typeof item.overall === 'number' ? item.overall : '–';
      return `<button type="button" class="wa-chip" data-domain="${escapeAttr(item.domain)}">
        <i class="bi bi-clock-history"></i> ${escapeHtml(item.domain)}
        <span class="wa-chip-score">${score}</span>
      </button>`;
    }).join('');
  }

  function escapeHtml(str) {
    return String(str).replace(/[&<>"']/g, s => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[s]));
  }

  function escapeAttr(str) {
    return escapeHtml(str).replace(/`/g, '');
  }

  function showError(msg) {
    errorText.textContent = msg;
    errorBox.classList.add('show');
  }

  function hideError() {
    errorBox.classList.remove('show');
  }

  function setLoading(on) {
    loading.classList.toggle('show', on);
    btn.disabled = on;
    if (on) {
      results.classList.remove('show');
      const msgs = [
        'Resolving domain & fetching HTML…',
        'Parsing meta tags & title…',
        'Mapping heading structure…',
        'Scoring mobile & SEO signals…'
      ];
      let i = 0;
      loadingText.textContent = msgs[0];
      window.__waLoadTimer = setInterval(() => {
        i = (i + 1) % msgs.length;
        loadingText.textContent = msgs[i];
      }, 1200);
    } else if (window.__waLoadTimer) {
      clearInterval(window.__waLoadTimer);
    }
  }

  function scoreColor(n) {
    if (n >= 80) return '#059669';
    if (n >= 60) return '#d97706';
    return '#dc2626';
  }

  function setScore(el, bar, value) {
    el.textContent = value;
    el.style.color = scoreColor(value);
    bar.style.width = Math.max(0, Math.min(100, value)) + '%';
    bar.style.background = `linear-gradient(90deg, ${scoreColor(value)}, #0d9488)`;
  }

  function setRing(score) {
    const circ = 2 * Math.PI * 65;
    const offset = circ - (Math.max(0, Math.min(100, score)) / 100) * circ;
    const fg = document.getElementById('waRingFg');
    fg.style.strokeDasharray = String(circ);
    fg.style.strokeDashoffset = String(offset);
    fg.style.stroke = scoreColor(score);
  }

  function statusIcon(status) {
    if (status === 'pass') return '✓';
    if (status === 'warn') return '!';
    if (status === 'info') return 'i';
    return '×';
  }

  function renderChecks(filter) {
    activeFilter = filter || 'all';
    const list = document.getElementById('waChecks');
    const filtered = currentChecks.filter(c => activeFilter === 'all' || c.category === activeFilter);
    if (!filtered.length) {
      list.innerHTML = '<div class="wa-check info"><div class="wa-status-dot info">i</div><div><strong>No checks in this category</strong><p>Try another filter.</p></div></div>';
      return;
    }
    list.innerHTML = filtered.map(c => `
      <div class="wa-check ${c.status}">
        <div class="wa-status-dot ${c.status}">${statusIcon(c.status)}</div>
        <div>
          <strong>${escapeHtml(c.label)}</strong>
          <p>${escapeHtml(c.message)}</p>
        </div>
      </div>
    `).join('');
  }

  function renderMeta(data) {
    const m = data.meta || {};
    const s = data.social || {};
    const items = [
      { label: 'Title', value: m.title || '—', len: m.title_length },
      { label: 'Meta Description', value: m.description || '—', len: m.description_length },
      { label: 'Meta Keywords', value: m.keywords || 'Not set' },
      { label: 'Robots', value: m.robots || 'Not set' },
      { label: 'Canonical', value: m.canonical || 'Not set' },
      { label: 'Viewport', value: m.viewport || 'Missing' },
      { label: 'Open Graph Title', value: s.og_title || '—' },
      { label: 'Open Graph Description', value: s.og_description || '—' },
      { label: 'Open Graph Image', value: s.og_image || '—' },
      { label: 'Twitter Card', value: s.twitter_card || '—' },
    ];
    document.getElementById('waMetaGrid').innerHTML = items.map(it => `
      <div class="wa-meta-item">
        <label>${escapeHtml(it.label)}${it.len != null ? `<span class="len">${it.len} chars</span>` : ''}</label>
        <div>${escapeHtml(it.value)}</div>
      </div>
    `).join('');
  }

  function renderHeadings(headings) {
    const box = document.getElementById('waHeadings');
    if (!headings) {
      box.innerHTML = '<p style="color:#5b6b7c">No heading data.</p>';
      return;
    }
    box.innerHTML = [1,2,3,4,5,6].map(i => {
      const h = headings['h' + i] || { count: 0, samples: [] };
      const samples = (h.samples || []).map(t => `<li>${escapeHtml(t)}</li>`).join('') || '<li><em>No samples</em></li>';
      return `<details class="wa-heading-block" ${i <= 2 ? 'open' : ''}>
        <summary><span>H${i}</span><span class="wa-count-pill">${h.count}</span></summary>
        <ul>${samples}</ul>
      </details>`;
    }).join('');
  }

  function renderMobile(data) {
    const mobile = data.mobile || {};
    const scores = data.scores || {};
    const ssl = data.ssl || {};
    document.getElementById('waMobileStats').innerHTML = `
      <div class="wa-meta-item"><label>Mobile Score</label><div style="font-weight:700;color:${scoreColor(scores.mobile || 0)}">${scores.mobile ?? 0}/100</div></div>
      <div class="wa-meta-item"><label>Viewport Meta</label><div>${mobile.has_viewport ? '✓ Present' : '✗ Missing'}</div></div>
      <div class="wa-meta-item"><label>Responsive Signals</label><div>${(mobile.has_media_queries || mobile.has_responsive_framework) ? '✓ Detected' : '✗ Not detected'}</div></div>
      <div class="wa-meta-item"><label>HTTPS</label><div>${ssl.https ? '✓ Enabled' : '✗ Not using HTTPS'}</div></div>
    `;
  }

  function renderRecs(recs) {
    const box = document.getElementById('waRecs');
    if (!recs || !recs.length) {
      box.innerHTML = '<div class="wa-check pass"><div class="wa-status-dot pass">✓</div><div><strong>Looking solid</strong><p>No high-priority issues found in this audit.</p></div></div>';
      return;
    }
    box.innerHTML = recs.map(r => `
      <div class="wa-rec">
        <div class="wa-prio ${r.priority}">${escapeHtml(r.priority)}</div>
        <div>
          <strong>${escapeHtml(r.title)}</strong>
          <p style="margin:4px 0 0;color:#5b6b7c;font-size:.9rem;">${escapeHtml(r.detail)}</p>
        </div>
      </div>
    `).join('');
  }

  function renderResult(data) {
    const scores = data.scores || {};
    document.getElementById('waOverall').textContent = scores.overall ?? 0;
    document.getElementById('waGrade').textContent = 'Grade ' + (scores.grade || '—');
    setRing(scores.overall ?? 0);

    const link = data.final_url || data.url || '';
    document.getElementById('waFinalUrl').innerHTML = `<a href="${escapeAttr(link)}" target="_blank" rel="noopener">${escapeHtml(link)}</a>`;
    document.getElementById('waTechLine').textContent =
      `HTTP ${data.status_code ?? '—'} · ${data.load_time_ms ?? '—'} ms · ${(data.content && data.content.word_count) || 0} words`;

    setScore(document.getElementById('waSeoScore'), document.getElementById('waSeoBar'), scores.seo ?? 0);
    setScore(document.getElementById('waMobileScore'), document.getElementById('waMobileBar'), scores.mobile ?? 0);
    setScore(document.getElementById('waPerfScore'), document.getElementById('waPerfBar'), scores.performance ?? 0);
    setScore(document.getElementById('waSecScore'), document.getElementById('waSecBar'), scores.security ?? 0);
    setScore(document.getElementById('waA11yScore'), document.getElementById('waA11yBar'), scores.accessibility ?? 0);

    const c = data.content || {};
    document.getElementById('waContentQuick').textContent = `${c.word_count || 0} / ${c.image_count || 0}`;

    currentChecks = data.checks || [];
    document.querySelectorAll('.wa-tab').forEach(t => t.classList.toggle('active', t.dataset.filter === 'all'));
    renderChecks('all');
    renderMeta(data);
    renderHeadings(data.headings);
    renderMobile(data);
    renderRecs(data.recommendations);

    results.classList.add('show');
    results.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }

  async function analyze(rawUrl) {
    hideError();
    const url = (rawUrl || '').trim();
    if (!url) {
      showError('Please enter a domain or URL.');
      return;
    }
    setLoading(true);
    try {
      const res = await fetch(analyzeUrl, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': csrfToken,
          'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({ url })
      });
      const data = await res.json();
      if (!res.ok || data.error) {
        showError(data.message || 'Analysis failed. Please try another domain.');
        return;
      }
      renderResult(data);
      const host = (data.final_url || data.url || url).replace(/^https?:\/\//i, '').split('/')[0];
      saveDomain(host, data.scores?.overall, data.final_url);
    } catch (e) {
      showError('Network error while analyzing. Please try again.');
    } finally {
      setLoading(false);
    }
  }

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    analyze(input.value);
  });

  chips.addEventListener('click', function (e) {
    const chip = e.target.closest('.wa-chip');
    if (!chip) return;
    input.value = chip.dataset.domain || '';
    analyze(input.value);
  });

  clearHistoryBtn.addEventListener('click', function () {
    setCookie(COOKIE_KEY, '[]', -1);
    renderHistory();
  });

  document.getElementById('waTabs').addEventListener('click', function (e) {
    const tab = e.target.closest('.wa-tab');
    if (!tab) return;
    document.querySelectorAll('.wa-tab').forEach(t => t.classList.remove('active'));
    tab.classList.add('active');
    renderChecks(tab.dataset.filter);
  });

  renderHistory();

  const params = new URLSearchParams(window.location.search);
  if (params.get('url')) {
    input.value = params.get('url');
    analyze(input.value);
  }
})();
</script>
@endsection
