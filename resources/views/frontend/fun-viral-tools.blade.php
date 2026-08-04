@extends('frontend.layouts.master')

@php
    $seoConfig = config('seo');
    $baseUrl = rtrim($seoConfig['site']['url'], '/');
    $title = 'Fun Viral Tools - Website Age, Startup Roast, Color Palette & More';
    $description = 'Free fun viral web tools: how old does your website look, startup roast, first impression test, logo similarity, font finder, screenshot color palette, screenshot to HTML, website time machine, business name evaluator, SaaS pricing analyzer, and why is my website slow.';
    $keywords = 'fun viral tools, how old does your website look, startup roast, website first impression test, logo similarity checker, font finder, screenshot to color palette, screenshot to html, website time machine, business name evaluator, saas pricing analyzer, why is my website slow';
    $canonical = $baseUrl . '/fun-viral-tools';
    $image = $baseUrl . $seoConfig['site']['logo'];
@endphp

@section('styles')
<meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large">
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebApplication",
  "name": "Fun Viral Tools",
  "url": "{{ $canonical }}",
  "description": "{{ $description }}",
  "applicationCategory": "UtilitiesApplication",
  "isAccessibleForFree": true,
  "offers": { "@type": "Offer", "price": "0", "priceCurrency": "USD" },
  "featureList": [
    "How Old Does Your Website Look",
    "Startup Roast",
    "Website First Impression Test",
    "Logo Similarity Checker",
    "Font Finder",
    "Screenshot to Color Palette",
    "Screenshot to HTML",
    "Website Time Machine",
    "AI Business Name Evaluator",
    "SaaS Pricing Analyzer",
    "Why Is My Website Slow"
  ]
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "ItemList",
  "name": "Fun Viral Tools",
  "numberOfItems": 11,
  "itemListElement": [
    {"@type":"ListItem","position":1,"name":"How Old Does Your Website Look","url":"{{ $canonical }}#website-age"},
    {"@type":"ListItem","position":2,"name":"Startup Roast","url":"{{ $canonical }}#startup-roast"},
    {"@type":"ListItem","position":3,"name":"Website First Impression Test","url":"{{ $canonical }}#first-impression"},
    {"@type":"ListItem","position":4,"name":"Logo Similarity Checker","url":"{{ $canonical }}#logo-similarity"},
    {"@type":"ListItem","position":5,"name":"Font Finder","url":"{{ $canonical }}#font-finder"},
    {"@type":"ListItem","position":6,"name":"Screenshot to Color Palette","url":"{{ $canonical }}#color-palette"},
    {"@type":"ListItem","position":7,"name":"Screenshot to HTML","url":"{{ $canonical }}#screenshot-html"},
    {"@type":"ListItem","position":8,"name":"Website Time Machine","url":"{{ $canonical }}#time-machine"},
    {"@type":"ListItem","position":9,"name":"AI Business Name Evaluator","url":"{{ $canonical }}#business-name"},
    {"@type":"ListItem","position":10,"name":"SaaS Pricing Analyzer","url":"{{ $canonical }}#pricing"},
    {"@type":"ListItem","position":11,"name":"Why Is My Website Slow","url":"{{ $canonical }}#slow"}
  ]
}
</script>
<style>
:root{
  --fv-ink:#0f172a;--fv-muted:#64748b;--fv-line:#e2e8f0;--fv-card:#fff;
  --fv-sand:#f8fafc;--fv-a:#7c2d12;--fv-b:#c2410c;--fv-c:#0f766e;
  --fv-shadow:0 18px 44px rgba(15,23,42,.08);
}
.fv-page{min-height:100vh;padding:42px 16px 70px;color:var(--fv-ink);background:
  radial-gradient(900px 420px at 10% -10%,rgba(194,65,12,.12),transparent 55%),
  radial-gradient(800px 400px at 100% 0%,rgba(15,118,110,.12),transparent 50%),
  linear-gradient(180deg,#fff7ed,#f8fafc);}
.fv-wrap{max-width:1180px;margin:0 auto}
.fv-hero{text-align:center;margin-bottom:26px;animation:fvIn .45s ease both}
.fv-badge{display:inline-flex;gap:8px;align-items:center;padding:6px 14px;border-radius:999px;background:rgba(194,65,12,.1);color:#9a3412;font-weight:650;font-size:13px;margin-bottom:12px}
.fv-hero h1{font-family:Poppins,sans-serif;font-size:clamp(1.7rem,4vw,2.55rem);margin:0 0 10px;line-height:1.15}
.fv-hero p{max-width:760px;margin:0 auto;color:var(--fv-muted);line-height:1.6}
.fv-crumbs{margin-top:10px;font-size:13px;color:var(--fv-muted)}.fv-crumbs a{color:#9a3412;text-decoration:none}
.fv-grid{display:grid;grid-template-columns:290px 1fr;gap:16px;align-items:start}
.fv-nav{background:var(--fv-card);border:1px solid var(--fv-line);border-radius:20px;box-shadow:var(--fv-shadow);padding:12px;position:sticky;top:16px;max-height:calc(100vh - 32px);overflow:auto}
.fv-nav-title{font-size:.72rem;text-transform:uppercase;letter-spacing:.06em;color:var(--fv-muted);font-weight:700;padding:6px 10px 8px}
.fv-nav button{width:100%;border:0;background:transparent;display:flex;gap:10px;align-items:flex-start;text-align:left;padding:10px 11px;border-radius:12px;cursor:pointer;font-family:Poppins,sans-serif;font-size:.86rem;font-weight:600;color:var(--fv-ink);transition:.15s background}
.fv-nav button span{display:block;font-size:.72rem;font-weight:500;color:var(--fv-muted);margin-top:2px}
.fv-nav button i{margin-top:2px;color:#c2410c}
.fv-nav button:hover{background:var(--fv-sand)}
.fv-nav button.active{background:linear-gradient(135deg,#7c2d12,#c2410c 55%,#0f766e);color:#fff}
.fv-nav button.active i,.fv-nav button.active span{color:rgba(255,255,255,.85)}
.fv-stage{background:var(--fv-card);border:1px solid var(--fv-line);border-radius:22px;box-shadow:var(--fv-shadow);padding:24px;min-height:540px}
.fv-panel{display:none}.fv-panel.active{display:block;animation:fvIn .3s ease both}
.fv-panel h2{font-family:Poppins,sans-serif;font-size:1.3rem;margin:0 0 6px;display:flex;gap:10px;align-items:center}
.fv-panel h2 i{color:#c2410c}.fv-panel .lead{color:var(--fv-muted);margin:0 0 18px;line-height:1.5}
.fv-form{display:grid;grid-template-columns:1fr auto;gap:10px;align-items:end}
.fv-form.stack{grid-template-columns:1fr}
.fv-field label{display:block;font-size:.78rem;font-weight:650;text-transform:uppercase;letter-spacing:.04em;color:var(--fv-muted);margin-bottom:6px}
.fv-field input[type=text],.fv-field input[type=url],.fv-field input[type=file],.fv-field textarea,.fv-field select{
  width:100%;border:1.5px solid var(--fv-line);background:var(--fv-sand);border-radius:12px;padding:12px 14px;font-size:1rem;outline:none;font-family:Poppins,sans-serif}
.fv-field input:focus,.fv-field textarea:focus{border-color:#c2410c;background:#fff;box-shadow:0 0 0 4px rgba(194,65,12,.12)}
.fv-btn{border:0;border-radius:12px;padding:12px 18px;font-weight:650;cursor:pointer;font-family:Poppins,sans-serif;display:inline-flex;gap:8px;align-items:center;white-space:nowrap}
.fv-btn-primary{background:linear-gradient(135deg,#7c2d12,#c2410c 60%,#0f766e);color:#fff;box-shadow:0 10px 22px rgba(194,65,12,.25)}
.fv-btn-ghost{background:#ffedd5;color:#7c2d12}
.fv-btn:disabled{opacity:.55;cursor:not-allowed}
.fv-dual{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:12px}
.fv-result{display:none;margin-top:18px;border-radius:16px;padding:18px;background:linear-gradient(160deg,#1c1917,#7c2d12 70%,#0f766e);color:#fff}
.fv-result.show{display:block;animation:fvIn .3s ease both}
.fv-result h3{margin:0 0 8px;font-family:Poppins,sans-serif;font-size:1.4rem}
.fv-result .meta{opacity:.85;font-size:.9rem;margin-bottom:12px}
.fv-kpis{display:grid;grid-template-columns:repeat(auto-fit,minmax(120px,1fr));gap:8px;margin:12px 0}
.fv-kpi{background:rgba(255,255,255,.12);border-radius:12px;padding:10px}
.fv-kpi span{display:block;font-size:.72rem;opacity:.8}.fv-kpi strong{font-size:1.1rem;font-family:Poppins,sans-serif}
.fv-list{margin:0;padding-left:18px}.fv-list li{margin:6px 0;line-height:1.45}
.fv-note{margin-top:12px;font-size:.82rem;background:#fff7ed;border:1px solid #fed7aa;color:#9a3412;padding:10px 12px;border-radius:10px}
.fv-loading{display:none;margin-top:14px;color:var(--fv-muted);font-weight:600}
.fv-loading.show{display:flex;gap:10px;align-items:center}
.fv-spin{width:18px;height:18px;border:2px solid #fed7aa;border-top-color:#c2410c;border-radius:50%;animation:fvSpin .7s linear infinite}
.fv-swatches{display:flex;flex-wrap:wrap;gap:10px;margin-top:12px}
.fv-swatch{width:86px;border-radius:12px;overflow:hidden;border:1px solid rgba(255,255,255,.2);background:rgba(0,0,0,.15)}
.fv-swatch i{display:block;height:54px}.fv-swatch code{display:block;padding:6px;font-size:.72rem;text-align:center}
.fv-preview-frame{position:relative;border:1px solid var(--fv-line);border-radius:14px;overflow:hidden;background:#0f172a;min-height:220px;margin-top:12px}
.fv-preview-frame img{width:100%;display:block;max-height:360px;object-fit:contain;background:#111}
.fv-overlay-timer{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;background:rgba(0,0,0,.55);color:#fff;font-size:3rem;font-family:Poppins,sans-serif;font-weight:700}
.fv-quiz{display:none;margin-top:12px}.fv-quiz.show{display:block}
.fv-code{margin-top:12px;background:#0f172a;color:#e2e8f0;border-radius:12px;padding:14px;font-size:.82rem;overflow:auto;max-height:280px;white-space:pre-wrap}
.fv-snaps{display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:10px;margin-top:12px}
.fv-snap{background:rgba(255,255,255,.1);border-radius:12px;padding:12px;text-decoration:none;color:#fff;display:block}
.fv-snap strong{display:block;font-family:Poppins,sans-serif}
.fv-mobile{display:none;margin-bottom:14px}
.fv-err{display:none;margin-top:12px;background:#fef2f2;border:1px solid #fecaca;color:#991b1b;padding:10px 12px;border-radius:10px}
.fv-err.show{display:block}
@keyframes fvIn{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:none}}
@keyframes fvSpin{to{transform:rotate(360deg)}}
@media(max-width:960px){
  .fv-grid{grid-template-columns:1fr}.fv-nav{display:none}.fv-mobile{display:block}
  .fv-form{grid-template-columns:1fr}.fv-dual{grid-template-columns:1fr}
}
</style>
@endsection

@section('content')
<div class="fv-page">
  <div class="fv-wrap">
    <header class="fv-hero">
      <div class="fv-badge"><i class="bi bi-stars"></i> Tools 90–100 · Built to go viral</div>
      <h1>Fun Viral Tools</h1>
      <p>Website age guesses, startup roasts, 5-second first impressions, logo &amp; font toys, color palettes, HTML from screenshots, Wayback time travel, name scoring, pricing patterns, and plain-English “why is my site slow?”</p>
      <div class="fv-crumbs"><a href="{{ $baseUrl }}">Home</a> / Fun Viral Tools</div>
    </header>

    <div class="fv-mobile">
      <div class="fv-field">
        <label for="fvMobile">Choose tool</label>
        <select id="fvMobile"></select>
      </div>
    </div>

    <div class="fv-grid">
      <aside class="fv-nav" id="fvNav"></aside>
      <div class="fv-stage">

        <section class="fv-panel active" data-tool="website-age">
          <h2><i class="bi bi-hourglass"></i> How Old Does Your Website Look?</h2>
          <p class="lead">AI-ish heuristics guess whether the design feels like 2012, 2018, 2022…</p>
          <div class="fv-form">
            <div class="fv-field"><label>Website URL</label><input type="url" id="ageUrl" placeholder="example.com"></div>
            <button class="fv-btn fv-btn-primary" data-api="website-age" data-input="ageUrl">Guess the era</button>
          </div>
          <div class="fv-loading" data-load="website-age"><div class="fv-spin"></div> Scanning design DNA…</div>
          <div class="fv-err" data-err="website-age"></div>
          <div class="fv-result" id="res-website-age"></div>
        </section>

        <section class="fv-panel" data-tool="startup-roast">
          <h2><i class="bi bi-fire"></i> Startup Roast</h2>
          <p class="lead">Paste a homepage URL. Get humorous, constructive feedback — not just mean tweets.</p>
          <div class="fv-form">
            <div class="fv-field"><label>Startup homepage</label><input type="url" id="roastUrl" placeholder="https://yourstartup.com"></div>
            <button class="fv-btn fv-btn-primary" data-api="startup-roast" data-input="roastUrl">Roast it</button>
          </div>
          <div class="fv-loading" data-load="startup-roast"><div class="fv-spin"></div> Heating the roast…</div>
          <div class="fv-err" data-err="startup-roast"></div>
          <div class="fv-result" id="res-startup-roast"></div>
        </section>

        <section class="fv-panel" data-tool="first-impression">
          <h2><i class="bi bi-eye"></i> Website First Impression Test</h2>
          <p class="lead">Upload a homepage screenshot. We’ll show it for 5 seconds, then quiz what you remember.</p>
          <div class="fv-field"><label>Homepage screenshot</label><input type="file" id="fiFile" accept="image/*"></div>
          <div class="fv-actions" style="margin-top:12px;display:flex;gap:8px;flex-wrap:wrap">
            <button class="fv-btn fv-btn-primary" id="fiStart" disabled><i class="bi bi-play-fill"></i> Start 5s test</button>
            <button class="fv-btn fv-btn-ghost" id="fiReset">Reset</button>
          </div>
          <div class="fv-preview-frame" id="fiFrame" style="display:none">
            <img id="fiImg" alt="Homepage preview">
            <div class="fv-overlay-timer" id="fiTimer" style="display:none">5</div>
          </div>
          <div class="fv-quiz" id="fiQuiz">
            <div class="fv-field" style="margin-top:8px"><label>What was the main headline / product name?</label><input type="text" id="fiQ1"></div>
            <div class="fv-field" style="margin-top:8px"><label>Primary CTA text you remember?</label><input type="text" id="fiQ2"></div>
            <div class="fv-field" style="margin-top:8px"><label>Dominant color vibe?</label>
              <select id="fiQ3"><option>Blue / tech</option><option>Orange / energetic</option><option>Green / calm</option><option>Dark / premium</option><option>White / minimal</option><option>Not sure</option></select>
            </div>
            <button class="fv-btn fv-btn-primary" id="fiScore" style="margin-top:12px">Score my memory</button>
            <div class="fv-result" id="res-first-impression"></div>
          </div>
          <div class="fv-note">Tip: sharpness of recall = clarity of your design hierarchy.</div>
        </section>

        <section class="fv-panel" data-tool="logo-similarity">
          <h2><i class="bi bi-intersect"></i> Logo Similarity Checker</h2>
          <p class="lead">Upload two logos. We compare color DNA + perceptual hash similarity (browser-side).</p>
          <div class="fv-dual">
            <div class="fv-field"><label>Logo A</label><input type="file" id="logoA" accept="image/*"></div>
            <div class="fv-field"><label>Logo B</label><input type="file" id="logoB" accept="image/*"></div>
          </div>
          <button class="fv-btn fv-btn-primary" id="logoCmp" style="margin-top:12px">Compare logos</button>
          <div class="fv-result" id="res-logo-similarity"></div>
        </section>

        <section class="fv-panel" data-tool="font-finder">
          <h2><i class="bi bi-type"></i> Font Finder</h2>
          <p class="lead">Upload text/logo lettering. We classify style and suggest lookalike Google Fonts (heuristic — not exact OCR match).</p>
          <div class="fv-field"><label>Image with text</label><input type="file" id="fontFile" accept="image/*"></div>
          <button class="fv-btn fv-btn-primary" id="fontRun" style="margin-top:12px">Identify style</button>
          <div class="fv-result" id="res-font-finder"></div>
          <div class="fv-note">For exact font names, follow up with WhatTheFont / Fontspring Matcherator — this tool is the viral “close enough” cousin.</div>
        </section>

        <section class="fv-panel" data-tool="color-palette">
          <h2><i class="bi bi-palette"></i> Screenshot to Color Palette</h2>
          <p class="lead">Extract brand colors from any screenshot — fully private in your browser.</p>
          <div class="fv-field"><label>Screenshot</label><input type="file" id="palFile" accept="image/*"></div>
          <button class="fv-btn fv-btn-primary" id="palRun" style="margin-top:12px">Extract palette</button>
          <div class="fv-result" id="res-color-palette"></div>
        </section>

        <section class="fv-panel" data-tool="screenshot-html">
          <h2><i class="bi bi-code-slash"></i> Screenshot to HTML</h2>
          <p class="lead">Turn a screenshot into a starter HTML/CSS mock using detected colors &amp; layout bands (editable starter, not pixel-perfect).</p>
          <div class="fv-field"><label>UI screenshot</label><input type="file" id="htmlFile" accept="image/*"></div>
          <button class="fv-btn fv-btn-primary" id="htmlRun" style="margin-top:12px">Generate HTML</button>
          <div class="fv-result" id="res-screenshot-html"></div>
        </section>

        <section class="fv-panel" data-tool="time-machine">
          <h2><i class="bi bi-clock-history"></i> Website Time Machine</h2>
          <p class="lead">Pull Wayback Machine snapshots across years so you can watch a site evolve.</p>
          <div class="fv-form">
            <div class="fv-field"><label>Website URL</label><input type="url" id="tmUrl" placeholder="example.com"></div>
            <button class="fv-btn fv-btn-primary" data-api="time-machine" data-input="tmUrl">Open time machine</button>
          </div>
          <div class="fv-loading" data-load="time-machine"><div class="fv-spin"></div> Searching archives…</div>
          <div class="fv-err" data-err="time-machine"></div>
          <div class="fv-result" id="res-time-machine"></div>
        </section>

        <section class="fv-panel" data-tool="business-name">
          <h2><i class="bi bi-bookmark-star"></i> AI Business Name Evaluator</h2>
          <p class="lead">Score memorability, pronunciation, branding, and rough domain availability.</p>
          <div class="fv-form">
            <div class="fv-field"><label>Business name</label><input type="text" id="bnName" placeholder="e.g. Nimbly"></div>
            <button class="fv-btn fv-btn-primary" id="bnRun">Score name</button>
          </div>
          <div class="fv-loading" data-load="business-name"><div class="fv-spin"></div> Scoring…</div>
          <div class="fv-err" data-err="business-name"></div>
          <div class="fv-result" id="res-business-name"></div>
        </section>

        <section class="fv-panel" data-tool="pricing">
          <h2><i class="bi bi-tags"></i> SaaS Pricing Analyzer</h2>
          <p class="lead">Fetch a pricing page and summarize tiers, price points, and common SaaS patterns.</p>
          <div class="fv-form">
            <div class="fv-field"><label>Pricing page URL</label><input type="url" id="priceUrl" placeholder="https://saas.com/pricing"></div>
            <button class="fv-btn fv-btn-primary" data-api="pricing" data-input="priceUrl">Analyze pricing</button>
          </div>
          <div class="fv-loading" data-load="pricing"><div class="fv-spin"></div> Reading the price list…</div>
          <div class="fv-err" data-err="pricing"></div>
          <div class="fv-result" id="res-pricing"></div>
        </section>

        <section class="fv-panel" data-tool="slow">
          <h2><i class="bi bi-speedometer2"></i> Why Is My Website Slow?</h2>
          <p class="lead">Plain-English performance diagnosis with prioritized fixes — not a wall of Lighthouse jargon.</p>
          <div class="fv-form">
            <div class="fv-field"><label>Website URL</label><input type="url" id="slowUrl" placeholder="example.com"></div>
            <button class="fv-btn fv-btn-primary" data-api="slow" data-input="slowUrl">Diagnose</button>
          </div>
          <div class="fv-loading" data-load="slow"><div class="fv-spin"></div> Checking response &amp; weight…</div>
          <div class="fv-err" data-err="slow"></div>
          <div class="fv-result" id="res-slow"></div>
        </section>

      </div>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script>
(function(){
  const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}';
  const apiBase = '{{ url("/api/fun-viral") }}';
  const COOKIE = 'fv_last_tool_v1';
  const tools = [
    {id:'website-age', icon:'bi-hourglass', title:'Website Age', sub:'Design era guess'},
    {id:'startup-roast', icon:'bi-fire', title:'Startup Roast', sub:'Funny + useful'},
    {id:'first-impression', icon:'bi-eye', title:'First Impression', sub:'5-second memory test'},
    {id:'logo-similarity', icon:'bi-intersect', title:'Logo Similarity', sub:'Compare two marks'},
    {id:'font-finder', icon:'bi-type', title:'Font Finder', sub:'Style + lookalikes'},
    {id:'color-palette', icon:'bi-palette', title:'Color Palette', sub:'From any screenshot'},
    {id:'screenshot-html', icon:'bi-code-slash', title:'Screenshot → HTML', sub:'Starter mock code'},
    {id:'time-machine', icon:'bi-clock-history', title:'Time Machine', sub:'Wayback snapshots'},
    {id:'business-name', icon:'bi-bookmark-star', title:'Name Evaluator', sub:'Brand + domain score'},
    {id:'pricing', icon:'bi-tags', title:'Pricing Analyzer', sub:'SaaS patterns'},
    {id:'slow', icon:'bi-speedometer2', title:'Why So Slow?', sub:'Plain-English perf'}
  ];

  const nav = document.getElementById('fvNav');
  const mobile = document.getElementById('fvMobile');
  nav.innerHTML = '<div class="fv-nav-title">Fun Viral Tools</div>' + tools.map(t =>
    `<button type="button" data-tool="${t.id}"><i class="bi ${t.icon}"></i><div>${t.title}<span>${t.sub}</span></div></button>`
  ).join('');
  mobile.innerHTML = tools.map(t => `<option value="${t.id}">${t.title}</option>`).join('');

  function setCookie(n,v,d){const x=new Date();x.setTime(x.getTime()+d*864e5);document.cookie=n+'='+encodeURIComponent(v)+';expires='+x.toUTCString()+';path=/;SameSite=Lax';}
  function getCookie(n){const m=document.cookie.match(new RegExp('(?:^|; )'+n+'=([^;]*)'));return m?decodeURIComponent(m[1]):null;}

  function switchTool(id){
    if(!tools.find(t=>t.id===id)) id='website-age';
    document.querySelectorAll('.fv-nav button').forEach(b=>b.classList.toggle('active', b.dataset.tool===id));
    document.querySelectorAll('.fv-panel').forEach(p=>p.classList.toggle('active', p.dataset.tool===id));
    mobile.value=id; setCookie(COOKIE,id,30); history.replaceState(null,'','#'+id);
  }
  nav.addEventListener('click', e=>{const b=e.target.closest('button[data-tool]'); if(b) switchTool(b.dataset.tool);});
  mobile.addEventListener('change', e=>switchTool(e.target.value));

  async function callApi(tool, body){
    const load=document.querySelector(`[data-load="${tool}"]`);
    const err=document.querySelector(`[data-err="${tool}"]`);
    if(load) load.classList.add('show');
    if(err){err.classList.remove('show'); err.textContent='';}
    try{
      const res=await fetch(apiBase+'/'+tool,{
        method:'POST',
        headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':csrf,'X-Requested-With':'XMLHttpRequest'},
        body:JSON.stringify(body)
      });
      const data=await res.json();
      if(!res.ok || data.error) throw new Error(data.message||'Request failed');
      return data;
    }catch(e){
      if(err){err.textContent=e.message; err.classList.add('show');}
      return null;
    }finally{ if(load) load.classList.remove('show'); }
  }

  function esc(s){return String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));}

  document.querySelectorAll('[data-api]').forEach(btn=>{
    btn.addEventListener('click', async ()=>{
      const tool=btn.dataset.api;
      const input=document.getElementById(btn.dataset.input);
      const url=(input?.value||'').trim();
      if(!url) return;
      btn.disabled=true;
      const data=await callApi(tool,{url});
      btn.disabled=false;
      if(!data) return;
      renderApi(tool, data);
    });
  });

  document.getElementById('bnRun').addEventListener('click', async ()=>{
    const name=document.getElementById('bnName').value.trim();
    if(!name) return;
    const data=await callApi('business-name',{name});
    if(data) renderApi('business-name', data);
  });

  function renderApi(tool, d){
    const el=document.getElementById('res-'+tool);
    if(!el) return;
    if(tool==='website-age'){
      el.innerHTML=`<h3>Feels like <strong>${esc(d.estimated_year)}</strong></h3>
        <div class="meta">${esc(d.vibe)} · Confidence ${esc(d.confidence)}%</div>
        <div class="fv-kpis"><div class="fv-kpi"><span>Title</span><strong>${esc(d.title||'—')}</strong></div>
        <div class="fv-kpi"><span>Raw year score</span><strong>${esc(d.raw_score_year)}</strong></div></div>
        <ul class="fv-list">${(d.signals||[]).map(s=>`<li>${esc(s.label)} <em>(~${esc(s.era_hint)})</em></li>`).join('')||'<li>Few strong era signals — design is ambiguous.</li>'}</ul>`;
    } else if(tool==='startup-roast'){
      el.innerHTML=`<h3>${esc(d.verdict)} · ${esc(d.roast_score)}/100</h3>
        <div class="meta">${esc(d.title)} · ${esc(d.url)}</div>
        <p style="opacity:.9">${esc(d.tagline_guess||'')}</p>
        <h4 style="margin:12px 0 6px;font-family:Poppins,sans-serif">The roast</h4>
        <ul class="fv-list">${(d.roasts||[]).map(r=>`<li>${esc(r)}</li>`).join('')}</ul>
        <h4 style="margin:12px 0 6px;font-family:Poppins,sans-serif">Constructive fixes</h4>
        <ul class="fv-list">${(d.constructive||[]).map(r=>`<li>${esc(r)}</li>`).join('')}</ul>`;
    } else if(tool==='time-machine'){
      el.innerHTML=`<h3>Time span: ${esc(d.year_span||'—')}</h3>
        <div class="meta">${esc(d.message)} · ${esc(d.snapshot_count||0)} collapse groups</div>
        <div class="fv-snaps">${(d.snapshots||[]).map(s=>`
          <a class="fv-snap" href="${esc(s.archive_url)}" target="_blank" rel="noopener">
            <strong>${esc(s.year)}</strong>
            <span style="opacity:.85;font-size:.8rem">${esc(s.date)}</span>
          </a>`).join('')||'<p>No snapshots.</p>'}</div>`;
    } else if(tool==='business-name'){
      const s=d.scores||{};
      el.innerHTML=`<h3>${esc(d.verdict)} · ${esc(s.overall)}/100</h3>
        <div class="fv-kpis">
          <div class="fv-kpi"><span>Memorability</span><strong>${esc(s.memorability)}</strong></div>
          <div class="fv-kpi"><span>Pronunciation</span><strong>${esc(s.pronunciation)}</strong></div>
          <div class="fv-kpi"><span>Branding</span><strong>${esc(s.branding)}</strong></div>
          <div class="fv-kpi"><span>Domain</span><strong>${esc(s.domain)}</strong></div>
        </div>
        <ul class="fv-list">${(d.domains||[]).map(x=>`<li><strong>${esc(x.domain)}</strong> — ${x.available_guess===true?'likely free':x.available_guess===false?'appears taken':'unknown'}</li>`).join('')}
        ${(d.notes||[]).map(n=>`<li>${esc(n)}</li>`).join('')}</ul>`;
    } else if(tool==='pricing'){
      el.innerHTML=`<h3>Pricing patterns</h3><div class="meta">${esc(d.summary)}</div>
        <div class="fv-kpis"><div class="fv-kpi"><span>Prices found</span><strong>${esc((d.prices_found||[]).slice(0,6).join(', ')||'—')}</strong></div>
        <div class="fv-kpi"><span>Tiers</span><strong>${esc((d.tiers||[]).join(', ')||'—')}</strong></div></div>
        <ul class="fv-list">${(d.patterns||[]).map(p=>`<li>${esc(p)}</li>`).join('')}<li>${esc(d.tip||'')}</li></ul>`;
    } else if(tool==='slow'){
      el.innerHTML=`<h3>Grade ${esc(d.grade)}</h3><div class="meta">${esc(d.plain_english)}</div>
        <div class="fv-kpis">
          <div class="fv-kpi"><span>TTFB</span><strong>${esc(d.ttfb_ms)} ms</strong></div>
          <div class="fv-kpi"><span>HTML</span><strong>${esc(d.html_kb)} KB</strong></div>
          <div class="fv-kpi"><span>Scripts</span><strong>${esc(d.script_tags)}</strong></div>
          <div class="fv-kpi"><span>CSS files</span><strong>${esc(d.stylesheet_links)}</strong></div>
        </div>
        <h4 style="margin:10px 0 6px;font-family:Poppins,sans-serif">Do this first</h4>
        <ul class="fv-list">${(d.priority_fixes||[]).map(p=>`<li>${esc(p)}</li>`).join('')}</ul>
        <h4 style="margin:10px 0 6px;font-family:Poppins,sans-serif">Diagnosis</h4>
        <ul class="fv-list">${(d.issues||[]).map(i=>`<li><strong>[${esc(i.level)}]</strong> ${esc(i.title)} — ${esc(i.why)} <em>Fix: ${esc(i.fix)}</em></li>`).join('')}</ul>`;
    }
    el.classList.add('show');
  }

  // ---- Image helpers ----
  function loadImg(file){return new Promise((resolve,reject)=>{
    const url=URL.createObjectURL(file);
    const img=new Image();
    img.onload=()=>{URL.revokeObjectURL(url); resolve(img);};
    img.onerror=reject; img.src=url;
  });}

  function canvasFrom(img, max=160){
    const s=Math.min(1, max/Math.max(img.width,img.height));
    const w=Math.max(1,Math.round(img.width*s)), h=Math.max(1,Math.round(img.height*s));
    const c=document.createElement('canvas'); c.width=w; c.height=h;
    const ctx=c.getContext('2d'); ctx.drawImage(img,0,0,w,h);
    return {c, ctx, w, h, data: ctx.getImageData(0,0,w,h).data};
  }

  function quantPalette(data, k=6){
    const buckets={};
    for(let i=0;i<data.length;i+=4){
      if(data[i+3]<200) continue;
      const r=data[i]>>4<<4, g=data[i+1]>>4<<4, b=data[i+2]>>4<<4;
      const key=r+','+g+','+b; buckets[key]=(buckets[key]||0)+1;
    }
    return Object.entries(buckets).sort((a,b)=>b[1]-a[1]).slice(0,k).map(([k,count])=>{
      const [r,g,b]=k.split(',').map(Number);
      const hex='#'+[r,g,b].map(x=>x.toString(16).padStart(2,'0')).join('');
      return {hex,r,g,b,count};
    });
  }

  function aHash(data,w,h){
    // average hash 8x8 grayscale
    const c=document.createElement('canvas'); c.width=8; c.height=8;
    const t=document.createElement('canvas'); t.width=w; t.height=h;
    const td=t.getContext('2d'); const id=td.createImageData(w,h); id.data.set(data); td.putImageData(id,0,0);
    c.getContext('2d').drawImage(t,0,0,8,8);
    const px=c.getContext('2d').getImageData(0,0,8,8).data;
    let sum=0; const gray=[];
    for(let i=0;i<px.length;i+=4){const g=(px[i]+px[i+1]+px[i+2])/3; gray.push(g); sum+=g;}
    const avg=sum/gray.length; return gray.map(g=>g>=avg?1:0).join('');
  }
  function hamming(a,b){let n=0; for(let i=0;i<a.length;i++) if(a[i]!==b[i]) n++; return n;}

  // First impression
  let fiObjectUrl=null;
  document.getElementById('fiFile').addEventListener('change', e=>{
    const f=e.target.files?.[0]; document.getElementById('fiStart').disabled=!f;
  });
  document.getElementById('fiStart').addEventListener('click', async ()=>{
    const f=document.getElementById('fiFile').files?.[0]; if(!f) return;
    if(fiObjectUrl) URL.revokeObjectURL(fiObjectUrl);
    fiObjectUrl=URL.createObjectURL(f);
    const frame=document.getElementById('fiFrame');
    const img=document.getElementById('fiImg');
    const timer=document.getElementById('fiTimer');
    const quiz=document.getElementById('fiQuiz');
    quiz.classList.remove('show'); document.getElementById('res-first-impression').classList.remove('show');
    img.src=fiObjectUrl; frame.style.display='block'; timer.style.display='flex';
    let left=5; timer.textContent=left;
    const tick=setInterval(()=>{
      left--; timer.textContent=left;
      if(left<=0){
        clearInterval(tick); timer.style.display='none'; frame.style.display='none';
        quiz.classList.add('show');
      }
    },1000);
  });
  document.getElementById('fiReset').addEventListener('click', ()=>{
    document.getElementById('fiFrame').style.display='none';
    document.getElementById('fiQuiz').classList.remove('show');
    document.getElementById('fiStart').disabled=!document.getElementById('fiFile').files?.length;
  });
  document.getElementById('fiScore').addEventListener('click', ()=>{
    const a=[document.getElementById('fiQ1').value.trim(), document.getElementById('fiQ2').value.trim(), document.getElementById('fiQ3').value];
    let score=20;
    if(a[0].length>2) score+=35;
    if(a[1].length>1) score+=30;
    if(a[2] && a[2]!=='Not sure') score+=15;
    const tip=score>=80?'Sharp hierarchy — your page communicates fast.':score>=50?'Decent recall. Make the headline & CTA louder.':'Foggy memory = foggy UX. Bigger type, fewer competing elements.';
    const el=document.getElementById('res-first-impression');
    el.innerHTML=`<h3>Memory score: ${score}/100</h3><div class="meta">${esc(tip)}</div>
      <ul class="fv-list"><li>Headline recall: ${a[0]?esc(a[0]):'blank'}</li><li>CTA recall: ${a[1]?esc(a[1]):'blank'}</li><li>Color vibe: ${esc(a[2])}</li></ul>`;
    el.classList.add('show');
  });

  // Logo similarity
  document.getElementById('logoCmp').addEventListener('click', async ()=>{
    const a=document.getElementById('logoA').files?.[0], b=document.getElementById('logoB').files?.[0];
    if(!a||!b) return;
    const ia=await loadImg(a), ib=await loadImg(b);
    const ca=canvasFrom(ia,64), cb=canvasFrom(ib,64);
    const ha=aHash(ca.data,ca.w,ca.h), hb=aHash(cb.data,cb.w,cb.h);
    const dist=hamming(ha,hb);
    const hashSim=Math.max(0, Math.round((1-dist/64)*100));
    const pa=quantPalette(ca.data,5), pb=quantPalette(cb.data,5);
    // color distance between top colors
    let colorScore=0, pairs=0;
    pa.slice(0,3).forEach((c1,i)=>{
      const c2=pb[i]; if(!c2) return;
      const d=Math.sqrt((c1.r-c2.r)**2+(c1.g-c2.g)**2+(c1.b-c2.b)**2);
      colorScore += Math.max(0, 100 - d/2.55); pairs++;
    });
    colorScore = pairs? Math.round(colorScore/pairs):0;
    const overall=Math.round(hashSim*0.55 + colorScore*0.45);
    const verdict=overall>=80?'Suspiciously similar':overall>=60?'Related family vibes':overall>=40?'Loose resemblance':'Quite different';
    const el=document.getElementById('res-logo-similarity');
    el.innerHTML=`<h3>${verdict} · ${overall}%</h3>
      <div class="fv-kpis"><div class="fv-kpi"><span>Shape/hash similarity</span><strong>${hashSim}%</strong></div>
      <div class="fv-kpi"><span>Color similarity</span><strong>${colorScore}%</strong></div></div>
      <div class="meta">Not legal advice — use for creative inspiration &amp; rough checks.</div>`;
    el.classList.add('show');
  });

  // Font finder
  document.getElementById('fontRun').addEventListener('click', async ()=>{
    const f=document.getElementById('fontFile').files?.[0]; if(!f) return;
    const img=await loadImg(f);
    const {data,w,h}=canvasFrom(img,120);
    // edge density + dark pixel structure as crude serif/sans heuristic
    let edges=0, dark=0, total=0;
    for(let y=1;y<h-1;y++){
      for(let x=1;x<w-1;x++){
        const i=(y*w+x)*4;
        const g=(data[i]+data[i+1]+data[i+2])/3;
        const g2=(data[i+4]+data[i+5]+data[i+6])/3;
        if(Math.abs(g-g2)>28) edges++;
        if(g<90) dark++;
        total++;
      }
    }
    const edgeRatio=edges/total, darkRatio=dark/total;
    let style='Sans-serif', suggests=['Inter','DM Sans','Poppins'];
    if(edgeRatio>0.18 && darkRatio>0.12){ style='Serif / display'; suggests=['Playfair Display','Merriweather','Libre Baskerville']; }
    else if(edgeRatio<0.08){ style='Geometric sans'; suggests=['Montserrat','Futura-like: Nunito Sans','Outfit']; }
    else if(darkRatio<0.05){ style='Thin / light sans'; suggests=['Raleway','Assistant','Manrope']; }
    if(w/h>3.2){ style='Wide display / logo wordmark'; suggests=['Bebas Neue','Oswald','Anton']; }
    const el=document.getElementById('res-font-finder');
    el.innerHTML=`<h3>${esc(style)}</h3><div class="meta">Heuristic classification from stroke density (not exact font ID).</div>
      <ul class="fv-list"><li>Try: <strong>${suggests.map(esc).join('</strong>, <strong>')}</strong></li>
      <li>Edge density ${(edgeRatio*100).toFixed(1)}% · ink ${(darkRatio*100).toFixed(1)}%</li></ul>`;
    el.classList.add('show');
  });

  // Color palette
  document.getElementById('palRun').addEventListener('click', async ()=>{
    const f=document.getElementById('palFile').files?.[0]; if(!f) return;
    const img=await loadImg(f);
    const {data}=canvasFrom(img,180);
    const pal=quantPalette(data,8);
    const el=document.getElementById('res-color-palette');
    el.innerHTML=`<h3>Brand palette</h3><div class="fv-swatches">${pal.map(p=>`
      <div class="fv-swatch"><i style="background:${p.hex}"></i><code>${p.hex}</code></div>`).join('')}</div>
      <div class="meta" style="margin-top:10px">Click hex to copy from the list mentally — or select &amp; copy.</div>`;
    el.classList.add('show');
  });

  // Screenshot to HTML
  document.getElementById('htmlRun').addEventListener('click', async ()=>{
    const f=document.getElementById('htmlFile').files?.[0]; if(!f) return;
    const img=await loadImg(f);
    const {c,ctx,w,h,data}=canvasFrom(img,320);
    const pal=quantPalette(data,5);
    const bg=pal[0]?.hex||'#0f172a', accent=pal[1]?.hex||'#38bdf8', surface=pal[2]?.hex||'#1e293b', text=pal[3]?.hex||'#f8fafc';
    // horizontal bands by average luminance rows
    const bands=[];
    const rows=8;
    for(let b=0;b<rows;b++){
      let sum=0,n=0;
      const y0=Math.floor(h*b/rows), y1=Math.floor(h*(b+1)/rows);
      for(let y=y0;y<y1;y++) for(let x=0;x<w;x++){const i=(y*w+x)*4; sum+=(data[i]+data[i+1]+data[i+2])/3; n++;}
      bands.push(sum/n);
    }
    const html = `<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Generated from screenshot</title>
<style>
:root{--bg:${bg};--accent:${accent};--surface:${surface};--text:${text};}
*{box-sizing:border-box}body{margin:0;font-family:system-ui,sans-serif;background:var(--bg);color:var(--text)}
.hero{padding:64px 24px;text-align:center;background:linear-gradient(180deg,var(--surface),var(--bg))}
.hero h1{font-size:clamp(1.8rem,4vw,3rem);margin:0 0 12px}
.hero p{opacity:.85;max-width:560px;margin:0 auto 20px}
.btn{display:inline-block;background:var(--accent);color:#041016;padding:12px 20px;border-radius:999px;font-weight:700;text-decoration:none}
.grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;padding:32px 24px;max-width:960px;margin:0 auto}
.card{background:var(--surface);border-radius:16px;padding:18px;min-height:120px}
@media(max-width:700px){.grid{grid-template-columns:1fr}}
</style></head><body>
<header class="hero"><h1>Your headline here</h1><p>Editable starter layout generated from screenshot colors.</p><a class="btn" href="#">Primary CTA</a></header>
<main class="grid"><div class="card">Feature one</div><div class="card">Feature two</div><div class="card">Feature three</div></main>
</body></html>`;
    const el=document.getElementById('res-screenshot-html');
    el.innerHTML=`<h3>Starter HTML ready</h3><div class="meta">Palette-driven layout scaffold · luminance bands: ${bands.map(x=>x.toFixed(0)).join(' / ')}</div>
      <div class="fv-swatches">${pal.map(p=>`<div class="fv-swatch"><i style="background:${p.hex}"></i><code>${p.hex}</code></div>`).join('')}</div>
      <pre class="fv-code" id="genHtml">${esc(html)}</pre>
      <button class="fv-btn fv-btn-ghost" id="copyHtml" style="margin-top:10px">Copy HTML</button>`;
    el.classList.add('show');
    document.getElementById('copyHtml').onclick=()=>{navigator.clipboard?.writeText(html);};
  });

  const hash=(location.hash||'').replace('#','');
  const saved=getCookie(COOKIE);
  switchTool(tools.some(t=>t.id===hash)?hash:(tools.some(t=>t.id===saved)?saved:'website-age'));
})();
</script>
@endsection
