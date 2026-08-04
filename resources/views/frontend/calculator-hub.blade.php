@extends('frontend.layouts.master')

@php
    $seoConfig = config('seo');
    $baseUrl = rtrim($seoConfig['site']['url'], '/');
    $title = 'Internet Calculator Hub - Salary Tax, VAT, BMI, SIP, Pregnancy & More';
    $description = 'Free Internet Calculator Hub: salary tax, VAT, inflation, BMI, pregnancy due date, age, SIP, compound interest, and carbon footprint calculators — all on one page. Instant, private, no signup.';
    $keywords = 'internet calculator hub, salary tax calculator, vat calculator, inflation calculator, bmi calculator, pregnancy calculator, age calculator, sip calculator, compound interest calculator, carbon footprint calculator, free online calculators';
    $canonical = $baseUrl . '/internet-calculator-hub';
    $image = $baseUrl . $seoConfig['site']['logo'];
@endphp

@section('styles')
<meta name="application-name" content="Internet Calculator Hub">
<meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large">

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    { "@type": "ListItem", "position": 1, "name": "Home", "item": "{{ $baseUrl }}" },
    { "@type": "ListItem", "position": 2, "name": "Internet Calculator Hub", "item": "{{ $canonical }}" }
  ]
}
</script>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebApplication",
  "name": "Internet Calculator Hub",
  "alternateName": ["Online Calculator Hub", "Free Calculator Tools"],
  "url": "{{ $canonical }}",
  "description": "{{ $description }}",
  "applicationCategory": "UtilitiesApplication",
  "operatingSystem": "Any",
  "isAccessibleForFree": true,
  "offers": { "@type": "Offer", "price": "0", "priceCurrency": "USD" },
  "featureList": [
    "Salary tax calculator",
    "VAT calculator",
    "Inflation calculator",
    "BMI calculator",
    "Pregnancy due date calculator",
    "Age calculator",
    "SIP calculator",
    "Compound interest calculator",
    "Carbon footprint calculator"
  ],
  "author": { "@type": "Person", "name": "Rabi Gorkhali", "url": "{{ $baseUrl }}" }
}
</script>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "ItemList",
  "name": "Internet Calculator Hub Tools",
  "numberOfItems": 9,
  "itemListElement": [
    { "@type": "ListItem", "position": 1, "name": "Salary Tax Calculator", "url": "{{ $canonical }}#salary-tax" },
    { "@type": "ListItem", "position": 2, "name": "VAT Calculator", "url": "{{ $canonical }}#vat" },
    { "@type": "ListItem", "position": 3, "name": "Inflation Calculator", "url": "{{ $canonical }}#inflation" },
    { "@type": "ListItem", "position": 4, "name": "BMI Calculator", "url": "{{ $canonical }}#bmi" },
    { "@type": "ListItem", "position": 5, "name": "Pregnancy Calculator", "url": "{{ $canonical }}#pregnancy" },
    { "@type": "ListItem", "position": 6, "name": "Age Calculator", "url": "{{ $canonical }}#age" },
    { "@type": "ListItem", "position": 7, "name": "SIP Calculator", "url": "{{ $canonical }}#sip" },
    { "@type": "ListItem", "position": 8, "name": "Compound Interest Calculator", "url": "{{ $canonical }}#compound" },
    { "@type": "ListItem", "position": 9, "name": "Carbon Footprint Calculator", "url": "{{ $canonical }}#carbon" }
  ]
}
</script>

<style>
:root {
  --ch-ink: #0f172a;
  --ch-muted: #64748b;
  --ch-line: #e2e8f0;
  --ch-card: #ffffff;
  --ch-sand: #f8fafc;
  --ch-accent: #0c4a6e;
  --ch-accent-2: #0d9488;
  --ch-warn: #d97706;
  --ch-ok: #059669;
  --ch-danger: #dc2626;
  --ch-shadow: 0 16px 40px rgba(15, 23, 42, 0.08);
}

.ch-page {
  min-height: 100vh;
  padding: 44px 18px 72px;
  background:
    radial-gradient(900px 420px at 0% -10%, rgba(12, 74, 110, 0.10), transparent 55%),
    radial-gradient(700px 380px at 100% 0%, rgba(13, 148, 136, 0.10), transparent 50%),
    linear-gradient(180deg, #f8fafc, #eef2f7);
  color: var(--ch-ink);
}

.ch-wrap { max-width: 1180px; margin: 0 auto; }

.ch-hero { text-align: center; margin-bottom: 28px; animation: chIn .5s ease both; }
.ch-badge {
  display: inline-flex; align-items: center; gap: 8px;
  background: rgba(12,74,110,.08); color: var(--ch-accent);
  padding: 6px 14px; border-radius: 999px; font-size: 13px; font-weight: 650; margin-bottom: 12px;
}
.ch-hero h1 {
  font-family: 'Poppins', sans-serif;
  font-size: clamp(1.8rem, 4vw, 2.6rem);
  font-weight: 700; margin: 0 0 12px; line-height: 1.15;
}
.ch-hero p { max-width: 720px; margin: 0 auto; color: var(--ch-muted); font-size: 1.05rem; line-height: 1.6; }
.ch-crumbs { margin-top: 12px; font-size: 13px; color: var(--ch-muted); }
.ch-crumbs a { color: var(--ch-accent); text-decoration: none; }

.ch-grid {
  display: grid;
  grid-template-columns: 280px 1fr;
  gap: 18px;
  align-items: start;
}

.ch-nav {
  background: var(--ch-card);
  border: 1px solid var(--ch-line);
  border-radius: 20px;
  box-shadow: var(--ch-shadow);
  padding: 14px;
  position: sticky;
  top: 18px;
  animation: chIn .55s ease both;
}

.ch-nav-title {
  font-size: .75rem; text-transform: uppercase; letter-spacing: .06em;
  color: var(--ch-muted); font-weight: 700; padding: 6px 10px 10px;
}

.ch-nav button {
  width: 100%;
  display: flex; align-items: center; gap: 10px;
  border: 0; background: transparent;
  padding: 11px 12px; border-radius: 12px;
  text-align: left; cursor: pointer;
  color: var(--ch-ink); font-weight: 600; font-size: .92rem;
  transition: background .15s ease, color .15s ease;
  font-family: 'Poppins', sans-serif;
}
.ch-nav button i { width: 18px; color: var(--ch-accent); }
.ch-nav button:hover { background: var(--ch-sand); }
.ch-nav button.active {
  background: linear-gradient(135deg, #0c4a6e, #0d9488);
  color: #fff;
}
.ch-nav button.active i { color: #fff; }

.ch-stage {
  background: var(--ch-card);
  border: 1px solid var(--ch-line);
  border-radius: 22px;
  box-shadow: var(--ch-shadow);
  padding: 26px;
  min-height: 520px;
  animation: chIn .6s ease both;
}

.ch-panel { display: none; }
.ch-panel.active { display: block; animation: chIn .35s ease both; }

.ch-panel-head { margin-bottom: 20px; }
.ch-panel-head h2 {
  font-family: 'Poppins', sans-serif;
  font-size: 1.35rem; margin: 0 0 6px;
  display: flex; align-items: center; gap: 10px;
}
.ch-panel-head h2 i { color: var(--ch-accent); }
.ch-panel-head p { margin: 0; color: var(--ch-muted); font-size: .95rem; line-height: 1.5; }

.ch-form {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 14px;
}

.ch-field { display: flex; flex-direction: column; gap: 6px; }
.ch-field.full { grid-column: 1 / -1; }
.ch-field label { font-size: .82rem; font-weight: 650; color: var(--ch-muted); text-transform: uppercase; letter-spacing: .04em; }
.ch-field input, .ch-field select {
  border: 1.5px solid var(--ch-line);
  background: var(--ch-sand);
  border-radius: 12px;
  padding: 12px 14px;
  font-size: 1rem;
  color: var(--ch-ink);
  outline: none;
  font-family: 'Poppins', sans-serif;
  transition: border-color .15s ease, box-shadow .15s ease;
}
.ch-field input:focus, .ch-field select:focus {
  border-color: #0369a1;
  background: #fff;
  box-shadow: 0 0 0 4px rgba(3,105,161,.12);
}

.ch-actions { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 16px; }
.ch-btn {
  border: 0; border-radius: 12px; padding: 12px 20px;
  font-weight: 650; cursor: pointer; font-family: 'Poppins', sans-serif;
  display: inline-flex; align-items: center; gap: 8px;
  transition: transform .15s ease, box-shadow .15s ease;
}
.ch-btn-primary {
  background: linear-gradient(135deg, #0c4a6e, #0d9488);
  color: #fff; box-shadow: 0 10px 22px rgba(12,74,110,.25);
}
.ch-btn-primary:hover { transform: translateY(-1px); }
.ch-btn-ghost { background: #eef2f7; color: var(--ch-ink); }

.ch-result {
  margin-top: 20px;
  border-radius: 16px;
  background: linear-gradient(160deg, #0b1f33, #0c4a6e 60%, #0d9488);
  color: #fff;
  padding: 20px;
  display: none;
}
.ch-result.show { display: block; animation: chIn .35s ease both; }
.ch-result-label { font-size: .8rem; opacity: .85; text-transform: uppercase; letter-spacing: .05em; }
.ch-result-main { font-size: clamp(1.5rem, 3vw, 2.1rem); font-weight: 700; font-family: 'Poppins', sans-serif; margin: 4px 0 12px; }
.ch-result-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 10px; }
.ch-result-item {
  background: rgba(255,255,255,.1);
  border-radius: 12px;
  padding: 12px;
}
.ch-result-item span { display: block; font-size: .75rem; opacity: .8; margin-bottom: 4px; }
.ch-result-item strong { font-size: 1.05rem; font-family: 'Poppins', sans-serif; }

.ch-note {
  margin-top: 12px; font-size: .82rem; color: var(--ch-muted);
  background: #fffbeb; border: 1px solid #fde68a; color: #92400e;
  padding: 10px 12px; border-radius: 10px;
}

.ch-bmi-bar {
  height: 10px; border-radius: 999px; margin-top: 12px;
  background: linear-gradient(90deg, #38bdf8 0%, #22c55e 25%, #eab308 50%, #f97316 75%, #ef4444 100%);
  position: relative;
}
.ch-bmi-marker {
  position: absolute; top: -6px; width: 4px; height: 22px;
  background: #fff; border-radius: 4px; box-shadow: 0 0 0 2px #0f172a;
  transform: translateX(-50%);
}

.ch-mobile-select {
  display: none;
  margin-bottom: 16px;
}

.ch-faq {
  margin-top: 28px;
  background: var(--ch-card);
  border: 1px solid var(--ch-line);
  border-radius: 20px;
  padding: 22px;
  box-shadow: var(--ch-shadow);
}
.ch-faq h2 { font-family: 'Poppins', sans-serif; font-size: 1.2rem; margin: 0 0 12px; }
.ch-faq details { border: 1px solid var(--ch-line); border-radius: 12px; padding: 0 14px; margin-bottom: 8px; background: #fff; }
.ch-faq summary { cursor: pointer; padding: 12px 0; font-weight: 650; font-family: 'Poppins', sans-serif; list-style: none; }
.ch-faq summary::-webkit-details-marker { display: none; }
.ch-faq p { margin: 0 0 12px; color: var(--ch-muted); font-size: .92rem; line-height: 1.55; }

@keyframes chIn {
  from { opacity: 0; transform: translateY(10px); }
  to { opacity: 1; transform: none; }
}

@media (max-width: 900px) {
  .ch-grid { grid-template-columns: 1fr; }
  .ch-nav { position: static; display: none; }
  .ch-mobile-select { display: block; }
  .ch-form { grid-template-columns: 1fr; }
}
</style>
@endsection

@section('content')
<div class="ch-page">
  <div class="ch-wrap">
    <header class="ch-hero">
      <div class="ch-badge"><i class="bi bi-calculator"></i> Not a normal calculator</div>
      <h1>Internet Calculator Hub</h1>
      <p>
        Nine practical calculators in one place — salary tax, VAT, inflation, BMI, pregnancy,
        age, SIP, compound interest, and carbon footprint. Instant results, private in your browser.
      </p>
      <div class="ch-crumbs"><a href="{{ $baseUrl }}">Home</a> / Internet Calculator Hub</div>
    </header>

    <div class="ch-mobile-select">
      <div class="ch-field">
        <label for="chMobileNav">Choose calculator</label>
        <select id="chMobileNav">
          <option value="salary-tax">Salary Tax</option>
          <option value="vat">VAT</option>
          <option value="inflation">Inflation</option>
          <option value="bmi">BMI</option>
          <option value="pregnancy">Pregnancy</option>
          <option value="age">Age</option>
          <option value="sip">SIP</option>
          <option value="compound">Compound Interest</option>
          <option value="carbon">Carbon Footprint</option>
        </select>
      </div>
    </div>

    <div class="ch-grid">
      <aside class="ch-nav" aria-label="Calculators">
        <div class="ch-nav-title">Calculators</div>
        <button type="button" class="active" data-tool="salary-tax"><i class="bi bi-cash-stack"></i> Salary Tax</button>
        <button type="button" data-tool="vat"><i class="bi bi-receipt"></i> VAT</button>
        <button type="button" data-tool="inflation"><i class="bi bi-graph-up-arrow"></i> Inflation</button>
        <button type="button" data-tool="bmi"><i class="bi bi-heart-pulse"></i> BMI</button>
        <button type="button" data-tool="pregnancy"><i class="bi bi-calendar-heart"></i> Pregnancy</button>
        <button type="button" data-tool="age"><i class="bi bi-hourglass-split"></i> Age</button>
        <button type="button" data-tool="sip"><i class="bi bi-piggy-bank"></i> SIP</button>
        <button type="button" data-tool="compound"><i class="bi bi-percent"></i> Compound Interest</button>
        <button type="button" data-tool="carbon"><i class="bi bi-globe-americas"></i> Carbon Footprint</button>
      </aside>

      <div class="ch-stage">
        {{-- Salary Tax --}}
        <section class="ch-panel active" id="panel-salary-tax" data-tool="salary-tax">
          <div class="ch-panel-head">
            <h2><i class="bi bi-cash-stack"></i> Salary Tax Calculator</h2>
            <p>Estimate income tax on annual salary. Includes Nepal progressive slabs and custom flat rate.</p>
          </div>
          <div class="ch-form">
            <div class="ch-field">
              <label for="taxMode">Tax mode</label>
              <select id="taxMode">
                <option value="nepal">Nepal (illustrative slabs)</option>
                <option value="flat">Custom flat rate</option>
              </select>
            </div>
            <div class="ch-field">
              <label for="taxSalary">Annual taxable income</label>
              <input id="taxSalary" type="number" min="0" step="1000" placeholder="e.g. 800000" value="800000">
            </div>
            <div class="ch-field" id="taxRateWrap" style="display:none;">
              <label for="taxRate">Tax rate (%)</label>
              <input id="taxRate" type="number" min="0" max="100" step="0.1" value="15">
            </div>
            <div class="ch-field">
              <label for="taxCurrency">Currency label</label>
              <input id="taxCurrency" type="text" value="NPR" maxlength="6">
            </div>
          </div>
          <div class="ch-actions">
            <button type="button" class="ch-btn ch-btn-primary" data-calc="salary-tax"><i class="bi bi-calculator"></i> Calculate tax</button>
            <button type="button" class="ch-btn ch-btn-ghost" data-reset="salary-tax">Reset</button>
          </div>
          <div class="ch-result" id="res-salary-tax"></div>
          <div class="ch-note">Nepal slabs are simplified for estimation only — not official tax advice. Verify with IRD / a tax professional.</div>
        </section>

        {{-- VAT --}}
        <section class="ch-panel" id="panel-vat" data-tool="vat">
          <div class="ch-panel-head">
            <h2><i class="bi bi-receipt"></i> VAT Calculator</h2>
            <p>Add or remove VAT from an amount. Default 13% (Nepal) — change to any rate.</p>
          </div>
          <div class="ch-form">
            <div class="ch-field">
              <label for="vatAmount">Amount</label>
              <input id="vatAmount" type="number" min="0" step="0.01" value="1000">
            </div>
            <div class="ch-field">
              <label for="vatRate">VAT rate (%)</label>
              <input id="vatRate" type="number" min="0" max="100" step="0.01" value="13">
            </div>
            <div class="ch-field full">
              <label for="vatMode">Calculation</label>
              <select id="vatMode">
                <option value="add">Amount is exclusive — add VAT</option>
                <option value="remove">Amount includes VAT — extract VAT</option>
              </select>
            </div>
          </div>
          <div class="ch-actions">
            <button type="button" class="ch-btn ch-btn-primary" data-calc="vat"><i class="bi bi-calculator"></i> Calculate VAT</button>
          </div>
          <div class="ch-result" id="res-vat"></div>
        </section>

        {{-- Inflation --}}
        <section class="ch-panel" id="panel-inflation" data-tool="inflation">
          <div class="ch-panel-head">
            <h2><i class="bi bi-graph-up-arrow"></i> Inflation Calculator</h2>
            <p>See how purchasing power changes over time at a given inflation rate.</p>
          </div>
          <div class="ch-form">
            <div class="ch-field">
              <label for="infAmount">Amount today</label>
              <input id="infAmount" type="number" min="0" step="0.01" value="100000">
            </div>
            <div class="ch-field">
              <label for="infRate">Annual inflation (%)</label>
              <input id="infRate" type="number" step="0.01" value="6">
            </div>
            <div class="ch-field">
              <label for="infYears">Years</label>
              <input id="infYears" type="number" min="0" step="1" value="10">
            </div>
            <div class="ch-field">
              <label for="infDir">Direction</label>
              <select id="infDir">
                <option value="future">Future value needed</option>
                <option value="past">Past purchasing power</option>
              </select>
            </div>
          </div>
          <div class="ch-actions">
            <button type="button" class="ch-btn ch-btn-primary" data-calc="inflation"><i class="bi bi-calculator"></i> Calculate</button>
          </div>
          <div class="ch-result" id="res-inflation"></div>
        </section>

        {{-- BMI --}}
        <section class="ch-panel" id="panel-bmi" data-tool="bmi">
          <div class="ch-panel-head">
            <h2><i class="bi bi-heart-pulse"></i> BMI Calculator</h2>
            <p>Body Mass Index from height and weight — metric or imperial units.</p>
          </div>
          <div class="ch-form">
            <div class="ch-field">
              <label for="bmiUnits">Units</label>
              <select id="bmiUnits">
                <option value="metric">Metric (cm / kg)</option>
                <option value="imperial">Imperial (ft-in / lb)</option>
              </select>
            </div>
            <div class="ch-field" id="bmiHCmWrap">
              <label for="bmiHeightCm">Height (cm)</label>
              <input id="bmiHeightCm" type="number" min="50" max="275" value="170">
            </div>
            <div class="ch-field" id="bmiHFtWrap" style="display:none;">
              <label for="bmiHeightFt">Height (ft)</label>
              <input id="bmiHeightFt" type="number" min="3" max="8" value="5">
            </div>
            <div class="ch-field" id="bmiHInWrap" style="display:none;">
              <label for="bmiHeightIn">Height (in)</label>
              <input id="bmiHeightIn" type="number" min="0" max="11" value="7">
            </div>
            <div class="ch-field" id="bmiWKgWrap">
              <label for="bmiWeightKg">Weight (kg)</label>
              <input id="bmiWeightKg" type="number" min="10" max="400" step="0.1" value="65">
            </div>
            <div class="ch-field" id="bmiWLbWrap" style="display:none;">
              <label for="bmiWeightLb">Weight (lb)</label>
              <input id="bmiWeightLb" type="number" min="20" max="900" step="0.1" value="143">
            </div>
          </div>
          <div class="ch-actions">
            <button type="button" class="ch-btn ch-btn-primary" data-calc="bmi"><i class="bi bi-calculator"></i> Calculate BMI</button>
          </div>
          <div class="ch-result" id="res-bmi"></div>
          <div class="ch-note">BMI is a screening tool only — it does not measure body fat or overall health.</div>
        </section>

        {{-- Pregnancy --}}
        <section class="ch-panel" id="panel-pregnancy" data-tool="pregnancy">
          <div class="ch-panel-head">
            <h2><i class="bi bi-calendar-heart"></i> Pregnancy Calculator</h2>
            <p>Estimate due date and pregnancy week from last menstrual period (LMP) or conception date.</p>
          </div>
          <div class="ch-form">
            <div class="ch-field">
              <label for="pregMode">Based on</label>
              <select id="pregMode">
                <option value="lmp">Last menstrual period (LMP)</option>
                <option value="conception">Conception date</option>
              </select>
            </div>
            <div class="ch-field">
              <label for="pregDate">Date</label>
              <input id="pregDate" type="date">
            </div>
            <div class="ch-field">
              <label for="pregCycle">Average cycle length (days)</label>
              <input id="pregCycle" type="number" min="21" max="45" value="28">
            </div>
          </div>
          <div class="ch-actions">
            <button type="button" class="ch-btn ch-btn-primary" data-calc="pregnancy"><i class="bi bi-calculator"></i> Estimate due date</button>
          </div>
          <div class="ch-result" id="res-pregnancy"></div>
          <div class="ch-note">Estimates only (Naegele’s rule). Confirm with your doctor / ultrasound.</div>
        </section>

        {{-- Age --}}
        <section class="ch-panel" id="panel-age" data-tool="age">
          <div class="ch-panel-head">
            <h2><i class="bi bi-hourglass-split"></i> Age Calculator</h2>
            <p>Exact age in years, months, days — plus next birthday countdown.</p>
          </div>
          <div class="ch-form">
            <div class="ch-field">
              <label for="ageDob">Date of birth</label>
              <input id="ageDob" type="date">
            </div>
            <div class="ch-field">
              <label for="ageOn">Age on date</label>
              <input id="ageOn" type="date">
            </div>
          </div>
          <div class="ch-actions">
            <button type="button" class="ch-btn ch-btn-primary" data-calc="age"><i class="bi bi-calculator"></i> Calculate age</button>
          </div>
          <div class="ch-result" id="res-age"></div>
        </section>

        {{-- SIP --}}
        <section class="ch-panel" id="panel-sip" data-tool="sip">
          <div class="ch-panel-head">
            <h2><i class="bi bi-piggy-bank"></i> SIP Calculator</h2>
            <p>Project mutual fund Systematic Investment Plan maturity value and wealth gained.</p>
          </div>
          <div class="ch-form">
            <div class="ch-field">
              <label for="sipAmount">Monthly investment</label>
              <input id="sipAmount" type="number" min="0" step="100" value="5000">
            </div>
            <div class="ch-field">
              <label for="sipRate">Expected annual return (%)</label>
              <input id="sipRate" type="number" step="0.1" value="12">
            </div>
            <div class="ch-field">
              <label for="sipYears">Duration (years)</label>
              <input id="sipYears" type="number" min="1" max="50" value="10">
            </div>
          </div>
          <div class="ch-actions">
            <button type="button" class="ch-btn ch-btn-primary" data-calc="sip"><i class="bi bi-calculator"></i> Calculate SIP</button>
          </div>
          <div class="ch-result" id="res-sip"></div>
          <div class="ch-note">Assumes constant returns compounded monthly. Markets vary — not investment advice.</div>
        </section>

        {{-- Compound Interest --}}
        <section class="ch-panel" id="panel-compound" data-tool="compound">
          <div class="ch-panel-head">
            <h2><i class="bi bi-percent"></i> Compound Interest Calculator</h2>
            <p>Grow a principal with optional regular contributions at different compounding frequencies.</p>
          </div>
          <div class="ch-form">
            <div class="ch-field">
              <label for="ciPrincipal">Principal</label>
              <input id="ciPrincipal" type="number" min="0" step="100" value="100000">
            </div>
            <div class="ch-field">
              <label for="ciRate">Annual rate (%)</label>
              <input id="ciRate" type="number" step="0.01" value="8">
            </div>
            <div class="ch-field">
              <label for="ciYears">Years</label>
              <input id="ciYears" type="number" min="0" step="0.5" value="5">
            </div>
            <div class="ch-field">
              <label for="ciFreq">Compounding</label>
              <select id="ciFreq">
                <option value="1">Annually</option>
                <option value="2">Semi-annually</option>
                <option value="4">Quarterly</option>
                <option value="12" selected>Monthly</option>
                <option value="365">Daily</option>
              </select>
            </div>
            <div class="ch-field">
              <label for="ciContrib">Extra monthly deposit (optional)</label>
              <input id="ciContrib" type="number" min="0" step="100" value="0">
            </div>
          </div>
          <div class="ch-actions">
            <button type="button" class="ch-btn ch-btn-primary" data-calc="compound"><i class="bi bi-calculator"></i> Calculate</button>
          </div>
          <div class="ch-result" id="res-compound"></div>
        </section>

        {{-- Carbon --}}
        <section class="ch-panel" id="panel-carbon" data-tool="carbon">
          <div class="ch-panel-head">
            <h2><i class="bi bi-globe-americas"></i> Carbon Footprint Calculator</h2>
            <p>Quick lifestyle estimate of annual CO₂e from travel, home energy, and diet.</p>
          </div>
          <div class="ch-form">
            <div class="ch-field">
              <label for="coCar">Car km / year</label>
              <input id="coCar" type="number" min="0" value="8000">
            </div>
            <div class="ch-field">
              <label for="coFlight">Short flights / year</label>
              <input id="coFlight" type="number" min="0" value="2">
            </div>
            <div class="ch-field">
              <label for="coElectric">Home electricity (kWh / year)</label>
              <input id="coElectric" type="number" min="0" value="1800">
            </div>
            <div class="ch-field">
              <label for="coDiet">Diet</label>
              <select id="coDiet">
                <option value="1.5">Meat-heavy</option>
                <option value="1.1" selected>Average / mixed</option>
                <option value="0.8">Vegetarian</option>
                <option value="0.5">Vegan</option>
              </select>
            </div>
          </div>
          <div class="ch-actions">
            <button type="button" class="ch-btn ch-btn-primary" data-calc="carbon"><i class="bi bi-calculator"></i> Estimate footprint</button>
          </div>
          <div class="ch-result" id="res-carbon"></div>
          <div class="ch-note">Simplified factors for education. Real footprints vary by region, grid mix, and lifestyle.</div>
        </section>
      </div>
    </div>

    <section class="ch-faq">
      <h2>Calculator Hub FAQ</h2>
      <details open>
        <summary>What is the Internet Calculator Hub?</summary>
        <p>A free collection of practical calculators — salary tax, VAT, inflation, BMI, pregnancy, age, SIP, compound interest, and carbon footprint — running entirely in your browser on one page.</p>
      </details>
      <details>
        <summary>Is my data stored?</summary>
        <p>Calculations run locally in your browser. We only remember which calculator you last opened (cookie) so the hub can reopen on that tool.</p>
      </details>
      <details>
        <summary>Are tax and pregnancy results official?</summary>
        <p>No. Tax slabs and due-date estimates are illustrative helpers. Always confirm with a tax professional or healthcare provider.</p>
      </details>
    </section>
  </div>
</div>
@endsection

@section('scripts')
<script>
(function () {
  const COOKIE = 'ch_last_tool_v1';
  const tools = ['salary-tax','vat','inflation','bmi','pregnancy','age','sip','compound','carbon'];

  const money = (n, cur) => {
    const v = Number(n);
    if (!isFinite(v)) return '—';
    try {
      return new Intl.NumberFormat(undefined, { maximumFractionDigits: 2 }).format(v) + (cur ? ' ' + cur : '');
    } catch (e) {
      return v.toFixed(2) + (cur ? ' ' + cur : '');
    }
  };

  const setCookie = (name, value, days) => {
    const d = new Date();
    d.setTime(d.getTime() + days * 864e5);
    document.cookie = name + '=' + encodeURIComponent(value) + ';expires=' + d.toUTCString() + ';path=/;SameSite=Lax';
  };
  const getCookie = (name) => {
    const m = document.cookie.match(new RegExp('(?:^|; )' + name + '=([^;]*)'));
    return m ? decodeURIComponent(m[1]) : null;
  };

  function showResult(id, mainLabel, mainValue, items) {
    const el = document.getElementById(id);
    el.innerHTML = `
      <div class="ch-result-label">${mainLabel}</div>
      <div class="ch-result-main">${mainValue}</div>
      <div class="ch-result-grid">
        ${items.map(i => `<div class="ch-result-item"><span>${i.label}</span><strong>${i.value}</strong></div>`).join('')}
      </div>`;
    el.classList.add('show');
  }

  function switchTool(tool) {
    if (!tools.includes(tool)) tool = 'salary-tax';
    document.querySelectorAll('.ch-nav button').forEach(b => b.classList.toggle('active', b.dataset.tool === tool));
    document.querySelectorAll('.ch-panel').forEach(p => p.classList.toggle('active', p.dataset.tool === tool));
    const mobile = document.getElementById('chMobileNav');
    if (mobile) mobile.value = tool;
    setCookie(COOKIE, tool, 30);
    history.replaceState(null, '', '#' + tool);
  }

  // Nepal illustrative individual tax slabs (annual taxable income)
  function nepalTax(income) {
    const slabs = [
      { upto: 500000, rate: 0.01 },
      { upto: 700000, rate: 0.10 },
      { upto: 1000000, rate: 0.20 },
      { upto: 2000000, rate: 0.30 },
      { upto: Infinity, rate: 0.36 }
    ];
    let remaining = Math.max(0, income);
    let prev = 0;
    let tax = 0;
    const breakdown = [];
    for (const s of slabs) {
      const span = Math.min(remaining, s.upto - prev);
      if (span <= 0) break;
      const t = span * s.rate;
      tax += t;
      breakdown.push({ band: prev + 1 + '–' + (s.upto === Infinity ? '∞' : s.upto), rate: (s.rate * 100) + '%', tax: t });
      remaining -= span;
      prev = s.upto;
      if (remaining <= 0) break;
    }
    return { tax, breakdown };
  }

  document.getElementById('taxMode').addEventListener('change', function () {
    document.getElementById('taxRateWrap').style.display = this.value === 'flat' ? '' : 'none';
  });

  document.getElementById('bmiUnits').addEventListener('change', function () {
    const imperial = this.value === 'imperial';
    document.getElementById('bmiHCmWrap').style.display = imperial ? 'none' : '';
    document.getElementById('bmiWKgWrap').style.display = imperial ? 'none' : '';
    document.getElementById('bmiHFtWrap').style.display = imperial ? '' : 'none';
    document.getElementById('bmiHInWrap').style.display = imperial ? '' : 'none';
    document.getElementById('bmiWLbWrap').style.display = imperial ? '' : 'none';
  });

  // Default dates
  const today = new Date();
  const iso = (d) => d.toISOString().slice(0, 10);
  document.getElementById('ageOn').value = iso(today);
  const dobDefault = new Date(today); dobDefault.setFullYear(today.getFullYear() - 25);
  document.getElementById('ageDob').value = iso(dobDefault);
  const lmp = new Date(today); lmp.setDate(lmp.getDate() - 60);
  document.getElementById('pregDate').value = iso(lmp);

  const calcs = {
    'salary-tax'() {
      const income = Number(document.getElementById('taxSalary').value) || 0;
      const cur = (document.getElementById('taxCurrency').value || '').trim() || 'NPR';
      const mode = document.getElementById('taxMode').value;
      let tax = 0;
      if (mode === 'flat') {
        const rate = Number(document.getElementById('taxRate').value) || 0;
        tax = income * (rate / 100);
      } else {
        tax = nepalTax(income).tax;
      }
      const net = income - tax;
      const eff = income > 0 ? (tax / income) * 100 : 0;
      showResult('res-salary-tax', 'Estimated annual tax', money(tax, cur), [
        { label: 'Gross income', value: money(income, cur) },
        { label: 'Net after tax', value: money(net, cur) },
        { label: 'Effective rate', value: eff.toFixed(2) + '%' },
        { label: 'Monthly net (÷12)', value: money(net / 12, cur) }
      ]);
    },

    vat() {
      const amount = Number(document.getElementById('vatAmount').value) || 0;
      const rate = Number(document.getElementById('vatRate').value) || 0;
      const mode = document.getElementById('vatMode').value;
      let net, vat, gross;
      if (mode === 'add') {
        net = amount;
        vat = amount * (rate / 100);
        gross = net + vat;
      } else {
        gross = amount;
        net = amount / (1 + rate / 100);
        vat = gross - net;
      }
      showResult('res-vat', mode === 'add' ? 'Total with VAT' : 'Net (ex-VAT)', money(mode === 'add' ? gross : net), [
        { label: 'Net amount', value: money(net) },
        { label: 'VAT amount', value: money(vat) },
        { label: 'Gross total', value: money(gross) },
        { label: 'VAT rate', value: rate + '%' }
      ]);
    },

    inflation() {
      const a = Number(document.getElementById('infAmount').value) || 0;
      const r = Number(document.getElementById('infRate').value) || 0;
      const y = Number(document.getElementById('infYears').value) || 0;
      const dir = document.getElementById('infDir').value;
      const factor = Math.pow(1 + r / 100, y);
      const result = dir === 'future' ? a * factor : a / factor;
      const loss = dir === 'future' ? result - a : a - result;
      showResult('res-inflation', dir === 'future' ? 'Future equivalent' : 'Past purchasing power', money(result), [
        { label: 'Starting amount', value: money(a) },
        { label: 'Inflation rate', value: r + '% / yr' },
        { label: 'Years', value: String(y) },
        { label: dir === 'future' ? 'Extra needed' : 'Value eroded', value: money(Math.abs(loss)) }
      ]);
    },

    bmi() {
      const units = document.getElementById('bmiUnits').value;
      let kg, m;
      if (units === 'metric') {
        const cm = Number(document.getElementById('bmiHeightCm').value) || 0;
        kg = Number(document.getElementById('bmiWeightKg').value) || 0;
        m = cm / 100;
      } else {
        const ft = Number(document.getElementById('bmiHeightFt').value) || 0;
        const inch = Number(document.getElementById('bmiHeightIn').value) || 0;
        const lb = Number(document.getElementById('bmiWeightLb').value) || 0;
        m = ((ft * 12) + inch) * 0.0254;
        kg = lb * 0.45359237;
      }
      if (m <= 0 || kg <= 0) return;
      const bmi = kg / (m * m);
      let cat = 'Obesity class III';
      if (bmi < 18.5) cat = 'Underweight';
      else if (bmi < 25) cat = 'Normal';
      else if (bmi < 30) cat = 'Overweight';
      else if (bmi < 35) cat = 'Obesity class I';
      else if (bmi < 40) cat = 'Obesity class II';
      const marker = Math.min(100, Math.max(0, ((bmi - 15) / 25) * 100));
      const el = document.getElementById('res-bmi');
      el.innerHTML = `
        <div class="ch-result-label">Your BMI</div>
        <div class="ch-result-main">${bmi.toFixed(1)} <span style="font-size:1rem;opacity:.85">· ${cat}</span></div>
        <div class="ch-bmi-bar"><div class="ch-bmi-marker" style="left:${marker}%"></div></div>
        <div class="ch-result-grid" style="margin-top:14px">
          <div class="ch-result-item"><span>Category</span><strong>${cat}</strong></div>
          <div class="ch-result-item"><span>Healthy BMI</span><strong>18.5 – 24.9</strong></div>
          <div class="ch-result-item"><span>Height</span><strong>${m.toFixed(2)} m</strong></div>
          <div class="ch-result-item"><span>Weight</span><strong>${kg.toFixed(1)} kg</strong></div>
        </div>`;
      el.classList.add('show');
    },

    pregnancy() {
      const mode = document.getElementById('pregMode').value;
      const dateStr = document.getElementById('pregDate').value;
      const cycle = Number(document.getElementById('pregCycle').value) || 28;
      if (!dateStr) return;
      const base = new Date(dateStr + 'T00:00:00');
      let lmp = new Date(base);
      if (mode === 'conception') {
        lmp.setDate(lmp.getDate() - 14 - (cycle - 28));
      }
      // Naegele: LMP + 280 days, adjust for cycle
      const due = new Date(lmp);
      due.setDate(due.getDate() + 280 + (cycle - 28));
      const today = new Date();
      today.setHours(0,0,0,0);
      const dayMs = 864e5;
      const gestationalDays = Math.floor((today - lmp) / dayMs);
      const weeks = Math.floor(gestationalDays / 7);
      const days = gestationalDays % 7;
      const remaining = Math.ceil((due - today) / dayMs);
      const fmt = (d) => d.toLocaleDateString(undefined, { year: 'numeric', month: 'short', day: 'numeric' });
      showResult('res-pregnancy', 'Estimated due date', fmt(due), [
        { label: 'Gestational age', value: gestationalDays >= 0 ? `${weeks}w ${days}d` : 'Before LMP' },
        { label: 'Days remaining', value: remaining > 0 ? remaining + ' days' : (remaining === 0 ? 'Due today' : 'Past due estimate') },
        { label: 'LMP used', value: fmt(lmp) },
        { label: 'Trimester', value: gestationalDays < 0 ? '—' : (weeks < 13 ? '1st' : weeks < 27 ? '2nd' : '3rd') }
      ]);
    },

    age() {
      const dobStr = document.getElementById('ageDob').value;
      const onStr = document.getElementById('ageOn').value;
      if (!dobStr || !onStr) return;
      let a = new Date(dobStr + 'T00:00:00');
      let b = new Date(onStr + 'T00:00:00');
      if (b < a) return;
      let years = b.getFullYear() - a.getFullYear();
      let months = b.getMonth() - a.getMonth();
      let days = b.getDate() - a.getDate();
      if (days < 0) {
        months -= 1;
        const prev = new Date(b.getFullYear(), b.getMonth(), 0).getDate();
        days += prev;
      }
      if (months < 0) {
        years -= 1;
        months += 12;
      }
      const totalDays = Math.floor((b - a) / 864e5);
      const next = new Date(b.getFullYear(), a.getMonth(), a.getDate());
      if (next <= b) next.setFullYear(next.getFullYear() + 1);
      const toNext = Math.ceil((next - b) / 864e5);
      showResult('res-age', 'Exact age', `${years} years, ${months} months, ${days} days`, [
        { label: 'Total days lived', value: totalDays.toLocaleString() },
        { label: 'Total weeks', value: Math.floor(totalDays / 7).toLocaleString() },
        { label: 'Next birthday in', value: toNext + ' days' },
        { label: 'Turning', value: String(years + (toNext === 0 ? 0 : 1)) }
      ]);
    },

    sip() {
      const P = Number(document.getElementById('sipAmount').value) || 0;
      const annual = Number(document.getElementById('sipRate').value) || 0;
      const years = Number(document.getElementById('sipYears').value) || 0;
      const n = years * 12;
      const i = annual / 100 / 12;
      let fv = 0;
      if (i === 0) fv = P * n;
      else fv = P * ((Math.pow(1 + i, n) - 1) / i) * (1 + i);
      const invested = P * n;
      const gain = fv - invested;
      showResult('res-sip', 'Expected maturity value', money(fv), [
        { label: 'Total invested', value: money(invested) },
        { label: 'Est. wealth gain', value: money(gain) },
        { label: 'Months', value: String(n) },
        { label: 'Monthly SIP', value: money(P) }
      ]);
    },

    compound() {
      const P = Number(document.getElementById('ciPrincipal').value) || 0;
      const r = Number(document.getElementById('ciRate').value) || 0;
      const t = Number(document.getElementById('ciYears').value) || 0;
      const n = Number(document.getElementById('ciFreq').value) || 12;
      const pmt = Number(document.getElementById('ciContrib').value) || 0;
      const rate = r / 100;
      let amount = P * Math.pow(1 + rate / n, n * t);
      // Future value of monthly contributions approximated with monthly rate
      if (pmt > 0) {
        const i = rate / 12;
        const months = t * 12;
        if (i === 0) amount += pmt * months;
        else amount += pmt * ((Math.pow(1 + i, months) - 1) / i);
      }
      const contribTotal = pmt * t * 12;
      const interest = amount - P - contribTotal;
      showResult('res-compound', 'Future value', money(amount), [
        { label: 'Principal', value: money(P) },
        { label: 'Contributions', value: money(contribTotal) },
        { label: 'Interest earned', value: money(interest) },
        { label: 'Effective growth', value: P > 0 ? (((amount / (P + contribTotal)) - 1) * 100).toFixed(1) + '%' : '—' }
      ]);
    },

    carbon() {
      const carKm = Number(document.getElementById('coCar').value) || 0;
      const flights = Number(document.getElementById('coFlight').value) || 0;
      const kwh = Number(document.getElementById('coElectric').value) || 0;
      const diet = Number(document.getElementById('coDiet').value) || 1.1;
      // Rough factors (tonnes CO2e)
      const car = (carKm * 0.17) / 1000; // ~170 g/km
      const air = flights * 0.25; // short-haul approx
      const home = (kwh * 0.4) / 1000; // ~400 g/kWh mixed grid
      const food = diet;
      const total = car + air + home + food;
      let level = 'Low';
      if (total > 4) level = 'Average';
      if (total > 8) level = 'High';
      if (total > 14) level = 'Very high';
      showResult('res-carbon', 'Est. annual CO₂e', total.toFixed(2) + ' tonnes', [
        { label: 'Transport (car)', value: car.toFixed(2) + ' t' },
        { label: 'Flights', value: air.toFixed(2) + ' t' },
        { label: 'Home energy', value: home.toFixed(2) + ' t' },
        { label: 'Diet + lifestyle', value: food.toFixed(2) + ' t · ' + level }
      ]);
    }
  };

  document.querySelectorAll('.ch-nav button').forEach(btn => {
    btn.addEventListener('click', () => switchTool(btn.dataset.tool));
  });
  document.getElementById('chMobileNav').addEventListener('change', (e) => switchTool(e.target.value));

  document.querySelectorAll('[data-calc]').forEach(btn => {
    btn.addEventListener('click', () => {
      const key = btn.dataset.calc;
      if (calcs[key]) calcs[key]();
    });
  });

  document.querySelector('[data-reset="salary-tax"]').addEventListener('click', () => {
    document.getElementById('taxSalary').value = 800000;
    document.getElementById('taxRate').value = 15;
    document.getElementById('taxMode').value = 'nepal';
    document.getElementById('taxRateWrap').style.display = 'none';
    document.getElementById('res-salary-tax').classList.remove('show');
  });

  // Init from hash / cookie
  const hash = (location.hash || '').replace('#', '');
  const saved = getCookie(COOKIE);
  switchTool(tools.includes(hash) ? hash : (tools.includes(saved) ? saved : 'salary-tax'));
})();
</script>
@endsection
