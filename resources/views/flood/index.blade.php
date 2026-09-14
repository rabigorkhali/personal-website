<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Flood Nepal — Live Bhotekoshi Updates &amp; Named Lists</title>
  <meta name="description" content="Live Bhotekoshi flood tracker with published names of injured, missing and rescued people from Nepal Police / hospital reports, plus official PM relief accounts.">
  <link rel="canonical" href="https://flood-nepal.rabigorkhali.com.np/">
  <meta name="theme-color" content="#14353f">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
  <style>
    :root{--ink:#12262c;--muted:#5a727a;--paper:#eef4f5;--deep:#14353f;--water:#2a7a86;--copper:#b85a2a;--safe:#1d6b4f;--line:rgba(20,53,63,.12);--shadow:0 20px 48px rgba(20,53,63,.08);--display:"Bricolage Grotesque",Georgia,serif;--body:"Figtree",system-ui,sans-serif}
    *{box-sizing:border-box}html{scroll-behavior:smooth}
    body{margin:0;font-family:var(--body);color:var(--ink);background:
      linear-gradient(180deg,rgba(238,244,245,.92),rgba(244,248,248,.96)),
      url('/flood/photos/bhotekoshi_valley.jpg') center top / cover no-repeat fixed;
      line-height:1.55}
    a{color:var(--water);text-underline-offset:3px}.wrap{width:min(1080px,calc(100% - 2rem));margin-inline:auto}
    .hero{position:relative;min-height:min(88vh,720px);display:grid;align-items:end;padding:1.25rem 0 3.25rem;overflow:hidden;color:#f4f8f8;
      background:#0d242b url('/flood/photos/gyirong_mudslide_2026.jpg') center 42% / cover no-repeat}
    .hero::before{content:"";position:absolute;inset:0;background:
      linear-gradient(100deg,rgba(8,22,28,.82) 0%,rgba(8,22,28,.55) 42%,rgba(8,22,28,.28) 70%,rgba(8,22,28,.45) 100%),
      linear-gradient(180deg,rgba(8,22,28,.35) 0%,transparent 28%,rgba(8,22,28,.75) 100%);
      animation:veil 16s ease-in-out infinite alternate}
    @keyframes veil{from{opacity:.92}to{opacity:1}}
    .tide{position:absolute;left:-8%;right:-8%;bottom:-10%;height:42%;z-index:1;pointer-events:none;background:radial-gradient(ellipse 70% 55% at 25% 70%,rgba(42,122,134,.28),transparent 70%),radial-gradient(ellipse 60% 50% at 80% 85%,rgba(184,90,42,.18),transparent 65%);animation:tide 14s ease-in-out infinite alternate}
    @keyframes tide{from{transform:translateY(10px)}to{transform:translateY(-12px)}}
    .top{position:relative;z-index:2;display:flex;justify-content:space-between;align-items:center;margin-bottom:3.5rem}
    .pill{display:inline-flex;align-items:center;gap:.45rem;font-size:.78rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase;background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.28);color:#fff;padding:.4rem .75rem;border-radius:999px;backdrop-filter:blur(6px)}
    .pill i{width:8px;height:8px;border-radius:50%;background:#ff6b6b;animation:pulse 1.8s infinite}
    @keyframes pulse{70%{box-shadow:0 0 0 10px rgba(255,107,107,0)}}
    .top a{color:rgba(244,248,248,.8)!important}
    .hero-copy{position:relative;z-index:2;max-width:40rem}
    .brand{font-family:var(--display);font-size:clamp(2.6rem,8vw,4.6rem);font-weight:800;line-height:.95;letter-spacing:-.03em;color:#fff;margin:0 0 .75rem;text-shadow:0 8px 28px rgba(0,0,0,.35)}
    .brand span{display:block;margin-top:.4rem;font-size:.38em;font-weight:500;color:#9fd4db}
    .lede{margin:0 0 1.3rem;color:rgba(238,244,245,.88);font-size:clamp(1.05rem,2vw,1.18rem)}
    .cta{display:flex;flex-wrap:wrap;gap:.7rem}
    .btn{display:inline-flex;padding:.75rem 1.15rem;border-radius:999px;font-weight:700;text-decoration:none;border:1px solid transparent}
    .btn-main{background:#fff;color:var(--deep)}.btn-ghost{background:rgba(255,255,255,.12);border-color:rgba(255,255,255,.35);color:#fff;backdrop-filter:blur(4px)}
    .meta{margin-top:1rem;font-size:.9rem;color:rgba(238,244,245,.72)}.meta strong{color:#fff}
    .hero-credit{position:absolute;right:1rem;bottom:.75rem;z-index:2;font-size:.68rem;color:rgba(255,255,255,.55);max-width:16rem;text-align:right}
    .hero-credit a{color:rgba(255,255,255,.7)}
    .band{position:relative;padding:3rem 0;color:#f4f8f8;overflow:hidden;
      background:#102830 url('/flood/photos/hero_flood.jpg') center / cover no-repeat}
    .band::before{content:"";position:absolute;inset:0;background:linear-gradient(90deg,rgba(8,22,28,.88),rgba(8,22,28,.55))}
    .band .wrap{position:relative;z-index:1}
    .band h2{font-family:var(--display);font-size:clamp(1.5rem,3vw,2rem);margin:0 0 .4rem;color:#fff}
    .band p{margin:0;max-width:36rem;color:rgba(238,244,245,.82)}
    section{padding:2.4rem 0}.head{margin-bottom:1.1rem}
    .head h2{font-family:var(--display);font-size:clamp(1.5rem,3vw,2rem);margin:0 0 .35rem}
    .head p{margin:0;color:var(--muted);max-width:42rem}
    .metrics{display:grid;grid-template-columns:repeat(4,1fr);gap:1rem}
    .metric{background:rgba(255,255,255,.85);border:1px solid var(--line);border-radius:16px;padding:1.1rem 1.15rem;box-shadow:var(--shadow)}
    .metric .label{font-size:.72rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--muted)}
    .metric .value{font-family:var(--display);font-size:clamp(2rem,4vw,2.6rem);font-weight:800;line-height:1;margin-top:.3rem}
    .metric.dead .value{color:#8f2d2d}.metric.miss .value{color:var(--copper)}.metric.ok .value{color:var(--safe)}
    .metric.damage .value{color:var(--deep);font-size:clamp(1.5rem,3vw,2.1rem)}
    .metrics.damage-summary{grid-template-columns:repeat(2,1fr);max-width:36rem}
    .metrics.fund-summary{grid-template-columns:repeat(2,1fr);max-width:42rem}
    .metric.fund .value{color:var(--safe);font-size:clamp(1.5rem,3vw,2.1rem)}
    .note,.warn{margin-top:1.1rem;padding:.9rem 1rem;border-radius:0 12px 12px 0;font-size:.9rem}
    .note{border-left:3px solid var(--water);background:rgba(42,122,134,.08);color:var(--muted)}
    .warn{border-left:3px solid var(--copper);background:#fff5ee;color:#6b3a1a}
    .panel{background:rgba(255,255,255,.86);border:1px solid var(--line);border-radius:16px;padding:1.2rem 1.3rem;box-shadow:var(--shadow);margin-bottom:1rem}
    .panel h3{font-family:var(--display);margin:0 0 .8rem;font-size:1.25rem}
    .tabs{display:flex;flex-wrap:wrap;gap:.5rem;margin-bottom:1rem}
    .tabs a{padding:.45rem .85rem;border-radius:999px;border:1px solid var(--line);background:#fff;text-decoration:none;color:var(--ink);font-weight:700;font-size:.85rem}
    .tabs a:hover{background:var(--deep);color:#fff;border-color:var(--deep)}
    table{width:100%;border-collapse:collapse;font-size:.9rem}
    th,td{text-align:left;padding:.65rem .4rem;border-bottom:1px solid var(--line);vertical-align:top}
    th{font-size:.7rem;text-transform:uppercase;letter-spacing:.05em;color:var(--muted)}
    .dataTables_wrapper{margin-top:.35rem;font-family:var(--body);color:var(--ink)}
    .dataTables_wrapper .dataTables_filter{margin-bottom:.75rem}
    .dataTables_wrapper .dataTables_filter label{font-weight:700;font-size:.85rem;color:var(--muted);display:flex;align-items:center;gap:.55rem;justify-content:flex-end;flex-wrap:wrap}
    .dataTables_wrapper .dataTables_filter input{border:1px solid var(--line);border-radius:999px;padding:.55rem .9rem;font:inherit;min-width:min(100%,220px);background:#fff;color:var(--ink)}
    .dataTables_wrapper .dataTables_filter input:focus{outline:2px solid rgba(42,122,134,.35);border-color:var(--water)}
    .dataTables_wrapper .dataTables_info{color:var(--muted);font-size:.82rem;padding-top:.85rem}
    .dataTables_wrapper .dataTables_paginate{padding-top:.85rem}
    .dataTables_wrapper .dataTables_paginate .paginate_button{border-radius:999px!important;border:1px solid var(--line)!important;background:#fff!important;color:var(--ink)!important;padding:.35rem .7rem!important;margin:0 .15rem!important}
    .dataTables_wrapper .dataTables_paginate .paginate_button.current{background:var(--deep)!important;border-color:var(--deep)!important;color:#fff!important}
    .dataTables_wrapper .dataTables_paginate .paginate_button:hover{background:rgba(42,122,134,.1)!important;border-color:var(--water)!important;color:var(--ink)!important}
    .dataTables_wrapper .dataTables_paginate .paginate_button.disabled{opacity:.45}
    .dataTables_wrapper .dataTables_length{display:none}
    table.dataTable{border-collapse:collapse!important}
    table.dataTable thead th{border-bottom:1px solid var(--line)!important}
    table.dataTable.no-footer{border-bottom:0!important}
    table.dataTable tbody tr{background:transparent}
    .tag{display:inline-block;font-size:.7rem;font-weight:800;padding:.15rem .45rem;border-radius:999px}
    .tag.injured{background:#fff1e8;color:var(--copper)}.tag.missing{background:#fde8ec;color:#9b2c2c}.tag.rescued{background:#e6f6ef;color:var(--safe)}.tag.deceased{background:#f3e8e8;color:#7f1d1d}
    .split{display:grid;grid-template-columns:1.15fr .85fr;gap:1.2rem}
    .news a{display:block;padding:.9rem 0;border-bottom:1px solid var(--line);text-decoration:none;color:inherit}
    .news h4{margin:0 0 .25rem;font-size:1.02rem}.news a:hover h4{color:var(--water)}
    .news p{margin:0;color:var(--muted);font-size:.9rem}.news .by{margin-top:.35rem;font-size:.72rem;font-weight:700;text-transform:uppercase;color:var(--water);letter-spacing:.04em}
    .help-sec{padding:2.6rem 0;background:linear-gradient(180deg,rgba(20,53,63,.06),transparent 70%)}
    .help-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:.85rem;margin-top:.35rem}
    .help-call{display:flex;flex-direction:column;justify-content:space-between;gap:.85rem;min-height:9.5rem;padding:1.15rem 1.2rem;background:#fff;border:1px solid var(--line);border-radius:16px;text-decoration:none;color:inherit;box-shadow:var(--shadow);transition:transform .2s ease,border-color .2s ease}
    .help-call:hover{transform:translateY(-2px);border-color:var(--water)}
    .help-call.priority{background:var(--deep);color:#f4f8f8;border-color:transparent}
    .help-call.priority:hover{border-color:transparent;background:#1a4552}
    .help-call .who{font-family:var(--display);font-size:1.05rem;font-weight:700;line-height:1.2}
    .help-call .why{margin-top:.35rem;font-size:.84rem;color:var(--muted)}
    .help-call.priority .why{color:rgba(244,248,248,.72)}
    .help-call .num{font-family:var(--display);font-size:clamp(1.8rem,4vw,2.35rem);font-weight:800;letter-spacing:-.02em;color:var(--deep);line-height:1}
    .help-call.priority .num{color:#fff}
    .help-call .tap{font-size:.72rem;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:var(--water)}
    .help-call.priority .tap{color:#9fd4db}
    .help-extra{display:grid;grid-template-columns:repeat(2,1fr);gap:.65rem;margin-top:1rem}
    .help-link{display:flex;justify-content:space-between;align-items:center;gap:1rem;padding:.85rem 1rem;background:rgba(255,255,255,.9);border:1px solid var(--line);border-radius:12px;text-decoration:none;color:inherit;font-weight:600}
    .help-link:hover{border-color:var(--water)}
    .help-link small{color:var(--muted);font-weight:500}
    .help-link .go{color:var(--water);font-weight:800;white-space:nowrap}
    .qr-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;margin:1rem 0}
    .qr{background:rgba(255,255,255,.9);border:1px solid var(--line);border-radius:16px;padding:1rem;text-align:center;box-shadow:var(--shadow)}
    .qr img{width:130px;height:130px;object-fit:contain;margin:0 auto .5rem}
    .copy{margin-top:.45rem;border:1px solid var(--line);background:#e8f2f3;color:var(--deep);font:inherit;font-size:.78rem;font-weight:700;border-radius:999px;padding:.35rem .7rem;cursor:pointer}
    #flood-map{height:min(62vh,520px);width:100%;border-radius:16px;border:1px solid var(--line);z-index:1}
    .map-legend{display:flex;flex-wrap:wrap;gap:.75rem 1.25rem;margin:.9rem 0 0;font-size:.85rem;font-weight:600;color:var(--muted)}
    .map-legend span{display:inline-flex;align-items:center;gap:.4rem}
    .dot{width:10px;height:10px;border-radius:50%;display:inline-block}
    .dot.critical{background:#9b2c2c}.dot.high{background:#c45c26}.dot.medium{background:#2a7a86}
    .leaflet-popup-content{font-family:var(--body);font-size:14px;line-height:1.45;margin:10px 12px}
    .leaflet-popup-content strong{font-family:var(--display);font-size:15px}
    .area-list{display:grid;grid-template-columns:repeat(2,1fr);gap:.65rem;margin-top:1rem}
    .area-card{border:1px solid var(--line);border-radius:12px;padding:.75rem .85rem;background:#fff;cursor:pointer;text-align:left;font:inherit}
    .area-card:hover{border-color:var(--water)}
    .area-card b{display:block;font-size:.95rem}
    .area-card small{color:var(--muted);font-size:.8rem}
    .pm-timeline{position:relative;margin:1.1rem 0 0;padding-left:1.35rem;border-left:2px solid rgba(42,122,134,.35)}
    .pm-item{position:relative;padding:0 0 1.35rem 0}
    .pm-item:last-child{padding-bottom:0}
    .pm-item::before{content:"";position:absolute;left:-1.48rem;top:.35rem;width:12px;height:12px;border-radius:50%;background:var(--water);border:2px solid #fff;box-shadow:0 0 0 2px rgba(42,122,134,.35)}
    .pm-item.highlight::before{background:var(--copper);box-shadow:0 0 0 2px rgba(184,90,42,.35)}
    .pm-when{font-size:.72rem;font-weight:800;letter-spacing:.05em;text-transform:uppercase;color:var(--water);margin-bottom:.25rem}
    .pm-item h3{font-family:var(--display);font-size:1.15rem;margin:0 0 .4rem;line-height:1.25}
    .pm-item p{margin:0;color:var(--muted);font-size:.95rem}
    .pm-src{display:inline-block;margin-top:.45rem;font-size:.78rem;font-weight:700}
    .pm-banner{display:flex;flex-wrap:wrap;justify-content:space-between;gap:1rem;align-items:flex-end;padding:1.1rem 1.2rem;margin-bottom:1rem;background:var(--deep);color:#f4f8f8;border-radius:16px}
    .pm-banner strong{display:block;font-family:var(--display);font-size:1.25rem;margin-bottom:.25rem}
    .pm-banner span{color:rgba(244,248,248,.75);font-size:.9rem}
    .pm-banner a{color:#9fd4db;font-weight:700}
    @media(max-width:900px){
      .metrics{grid-template-columns:repeat(2,1fr)}.split,.qr-grid,.area-list,.help-grid,.help-extra{grid-template-columns:1fr}
      body{background-attachment:scroll}
      .help-grid{grid-template-columns:repeat(2,1fr)}
    }
    @media(max-width:560px){.help-grid{grid-template-columns:1fr}}
  </style>
</head>
<body>
@php
  $tz=$timezone??'Asia/Kathmandu';
  $fmt=fn($dt)=>$dt?$dt->copy()->timezone($tz)->format('d M Y, g:i A').' NPT':'—';
  $deaths=$stats->deaths??0; $missing=$stats->missing??0; $injured=$stats->injured??0; $rescued=$stats->rescued??0;
  $injuredPeople=$people->get('injured', collect());
  $missingPeople=$people->get('missing', collect());
  $rescuedPeople=$people->get('rescued', collect());
  $deceasedPeople=$people->get('deceased', collect());
@endphp

<header class="hero">
  <div class="tide" aria-hidden="true"></div>
  <div class="wrap">
    <div class="top">
      <span class="pill"><i></i> Live · every 5 min</span>
      <a href="https://rabigorkhali.com.np" style="text-decoration:none;font-weight:600">rabigorkhali.com.np</a>
    </div>
    <div class="hero-copy">
      <h1 class="brand">Flood Nepal<span>{{ $eventName }} · August 2026</span></h1>
      <p class="lede">Independent tracker with live tallies, published name lists (injured / missing / rescued), helplines, and official PM relief accounts — from multiple legitimate news sources.</p>
      <div class="cta">
        <a class="btn btn-main" href="#help">Helplines</a>
        <a class="btn btn-ghost" href="#pm">PM updates</a>
        <a class="btn btn-ghost" href="#country-stats">By country</a>
        <a class="btn btn-ghost" href="#damage">Damage cost</a>
        <a class="btn btn-ghost" href="#relief-fund">PM fund</a>
        <a class="btn btn-ghost" href="#donate">Donate</a>
      </div>
      <p class="meta">Last refresh: <strong>{{ $fmt($stats?->updated_at ?? $lastCrawl?->created_at) }}</strong></p>
    </div>
  </div>
  <p class="hero-credit">Background: CCTV of the Aug 2026 surge near Gyirong / Rasuwa border · <a href="https://commons.wikimedia.org/wiki/File:Mudslide_at_Gyirong_Port_2_(screenshot).png" target="_blank" rel="noopener">Wikimedia</a></p>
</header>

<main>
  <section id="figures">
    <div class="wrap">
      <div class="head"><h2>Current figures</h2><p>Single coherent snapshot from NDRRMA-aligned news (not mixed across feeds). Cross-check <a href="https://bipad.gov.np" target="_blank" rel="noopener">NDRRMA / BIPAD</a>.</p></div>
      <div class="metrics">
        <div class="metric dead"><div class="label">Confirmed dead</div><div class="value">{{ number_format($deaths) }}</div></div>
        <div class="metric miss"><div class="label">Missing</div><div class="value">{{ number_format($missing) }}</div></div>
        <div class="metric"><div class="label">Injured</div><div class="value">{{ number_format($injured) }}</div></div>
        <div class="metric ok"><div class="label">Rescued</div><div class="value">{{ number_format($rescued) }}</div></div>
      </div>
      @if($stats?->source_name)
        <p class="note" style="margin-top:.85rem">
          Source:
          @if($stats->source_url)
            <a href="{{ $stats->source_url }}" target="_blank" rel="noopener">{{ $stats->source_name }}</a>
          @else
            {{ $stats->source_name }}
          @endif
          @if($stats->summary)
            · {{ \Illuminate\Support\Str::limit($stats->summary, 120) }}
          @endif
        </p>
      @endif
      <p class="warn"><strong>Important:</strong> Most recovered bodies are <em>not yet publicly identified</em>. Rising Nepal / police reports say identities of many deceased are still being confirmed. Named lists below are only what media have published.</p>
    </div>
  </section>

  <section id="country-stats">
    <div class="wrap">
      <div class="head">
        <h2>Missing &amp; deceased by country</h2>
        <p>Counts reported by embassies, tourism boards and foreign ministries in flood news — refreshed every 5 minutes. Not an official government breakdown; figures differ across agencies.</p>
      </div>
      <div class="panel">
        <div style="overflow-x:auto">
          <table id="table-country-stats" class="country-dt" style="width:100%">
            <thead>
              <tr>
                <th>Country</th>
                <th>Missing</th>
                <th>Deceased</th>
                <th>Source</th>
                <th>Reported</th>
              </tr>
            </thead>
            <tbody>
              @forelse($countryStats as $c)
                <tr>
                  <td><strong>{{ $c->name }}</strong>@if($c->country_code)<br><small>{{ $c->country_code }}</small>@endif</td>
                  <td>{{ $c->missing > 0 ? number_format($c->missing) : '—' }}</td>
                  <td>{{ $c->deaths > 0 ? number_format($c->deaths) : '—' }}</td>
                  <td>@if($c->source_url)<a href="{{ $c->source_url }}" target="_blank" rel="noopener">{{ $c->source_name ?? 'Source' }}</a>@else{{ $c->source_name ?? '—' }}@endif</td>
                  <td>{{ $c->reported_at?->copy()->timezone($tz)->format('d M Y H:i') ?? '—' }}</td>
                </tr>
              @empty
                <tr><td colspan="5">No country-wise figures extracted yet — check back after the next crawl.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
        <p class="note">Tourists and workers from 30+ countries were in the corridor. Only countries with published numeric counts appear here. For embassy assistance call Tourist Police <strong>1144</strong> or your embassy in Kathmandu.</p>
      </div>
    </div>
  </section>

  <section id="damage">
    <div class="wrap">
      <div class="head">
        <h2>Infrastructure damage (NPR &amp; USD)</h2>
        <p>Preliminary government and media estimates for roads, bridges, hydropower, customs and tourism — refreshed every 5 minutes from flood news. Amounts shown in Nepali units (kharba / arba). USD converted at Rs {{ number_format($usdNprRate, 2) }}/$ (reference rate, not live FX).</p>
      </div>
      @if($damageTotal)
        <div class="metrics damage-summary" style="margin-bottom:1.2rem">
          <div class="metric damage">
            <div class="label">Preliminary total (NPR)</div>
            <div class="value">{{ \App\Models\FloodDamageEstimate::formatNpr($damageTotal->amount_npr) }}</div>
          </div>
          <div class="metric damage">
            <div class="label">Approx. USD equivalent</div>
            <div class="value">{{ $damageTotal->amount_usd ? \App\Models\FloodDamageEstimate::formatUsd($damageTotal->amount_usd) : '—' }}</div>
          </div>
        </div>
      @endif
      <div class="panel">
        <div style="overflow-x:auto">
          <table id="table-damage" class="damage-dt" style="width:100%">
            <thead>
              <tr>
                <th>Sector</th>
                <th>NPR</th>
                <th>USD (approx.)</th>
                <th>Details</th>
                <th>Source</th>
                <th>Reported</th>
              </tr>
            </thead>
            <tbody>
              @forelse($damageEstimates as $d)
                <tr>
                  <td><strong>{{ $d->label }}</strong></td>
                  <td>{{ \App\Models\FloodDamageEstimate::formatNpr($d->amount_npr) }}</td>
                  <td>{{ $d->amount_usd ? \App\Models\FloodDamageEstimate::formatUsd($d->amount_usd) : '—' }}</td>
                  <td>{{ $d->details ?? '—' }}</td>
                  <td>@if($d->source_url)<a href="{{ $d->source_url }}" target="_blank" rel="noopener">{{ $d->source_name ?? 'Source' }}</a>@else{{ $d->source_name ?? '—' }}@endif</td>
                  <td>{{ $d->reported_at?->copy()->timezone($tz)->format('d M Y H:i') ?? '—' }}</td>
                </tr>
              @empty
                <tr><td colspan="6">No damage cost estimates extracted yet — check back after the next crawl.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
        <p class="note">These are early preliminary figures from Minister Sunil Lamsal, NDRRMA and media reports — not a final Post-Disaster Needs Assessment. NDRRMA also reports 80+ bridges swept away, 431 MW of hydropower offline, and Rasuwagadhi customs destroyed; sector totals will be revised as surveys complete.</p>
      </div>
    </div>
  </section>

  <section id="help" class="help-sec">
    <div class="wrap">
      <div class="head">
        <h2>Emergency helplines</h2>
        <p>Tap a number to call. Use these official lines for rescue, missing-person reports, medical help, and disaster coordination.</p>
      </div>
      @php
        $priorityPhones = ['1234','100','102','1149'];
        $callLines = $helplines->filter(fn($l) => filled($l->phone));
        $linkLines = $helplines->filter(fn($l) => blank($l->phone) && filled($l->url));
      @endphp
      <div class="help-grid">
        @foreach($callLines as $line)
          @php $isPriority = in_array($line->phone, $priorityPhones, true); @endphp
          <a class="help-call {{ $isPriority ? 'priority' : '' }}" href="tel:{{ preg_replace('/[^\d+]/', '', $line->phone) }}">
            <div>
              <div class="who">{{ $line->name }}</div>
              @if($line->notes)<div class="why">{{ $line->notes }}</div>@endif
            </div>
            <div>
              <div class="num">{{ $line->phone }}</div>
              <div class="tap">Tap to call</div>
            </div>
          </a>
        @endforeach
      </div>
      @if($linkLines->isNotEmpty())
        <div class="help-extra">
          @foreach($linkLines as $line)
            <a class="help-link" href="{{ $line->url }}" target="_blank" rel="noopener">
              <span>{{ $line->name }}@if($line->notes)<br><small>{{ $line->notes }}</small>@endif</span>
              <span class="go">Open →</span>
            </a>
          @endforeach
        </div>
      @endif
      <p class="note" style="margin-top:1rem">Stay away from riverbanks until authorities clear the area. For missing persons, contact Nepal Police (<strong>100</strong>) or NEOC (<strong>1149</strong>) with the traveler’s last known location.</p>
    </div>
  </section>

  <section class="band" aria-label="Corridor context">
    <div class="wrap">
      <h2>Along the Bhotekoshi → Trishuli corridor</h2>
      <p>From Timure and Syabrubesi through Nuwakot and Dhading toward Chitwan — communities, roads, bridges and hydropower sites were hit as the surge moved downstream.</p>
    </div>
  </section>

  <section id="map">
    <div class="wrap">
      <div class="head">
        <h2>Affected flood areas</h2>
        <p>Approximate map of the Bhotekoshi → Trishuli corridor. Place severity refreshes every 5 minutes from how often each area is named in live flood news. Points are indicative, not surveyed flood polygons.</p>
      </div>
      <div class="panel" style="padding:0;overflow:hidden">
        <div id="flood-map" role="img" aria-label="Map of flood-affected areas in Nepal"></div>
      </div>
      <div class="map-legend">
        <span><i class="dot critical"></i> Critical (Timure / Syabrubesi)</span>
        <span><i class="dot high"></i> High impact</span>
        <span><i class="dot medium"></i> Downstream / monitoring</span>
      </div>
      <div class="area-list" id="area-list">
        @foreach($mapAreas ?? [] as $i => $area)
          <button type="button" class="area-card" data-idx="{{ $i }}">
            <b>{{ $area['name'] }}</b>
            <small>{{ $area['district'] }} · {{ ucfirst($area['severity']) }}{{ !empty($area['mention_count']) ? ' · '.$area['mention_count'].' news hits' : '' }}</small>
          </button>
        @endforeach
      </div>
      <p class="note">Map tiles © <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a>. Stay away from riverbanks; follow local administration and NDRRMA guidance.</p>
    </div>
  </section>

  <section id="people">
    <div class="wrap">
      <div class="head">
        <h2>Named people (published details)</h2>
        <p>Compiled from Ratopati, Rising Nepal, Nepal Press, local municipality notices and police statements. Incomplete by nature — update as more names are released.</p>
      </div>
      <div class="tabs">
        <a href="#injured-list">Injured ({{ $injuredPeople->count() }})</a>
        <a href="#missing-list">Missing named ({{ $missingPeople->count() }})</a>
        <a href="#rescued-list">Rescued ({{ $rescuedPeople->count() }})</a>
        <a href="#deceased-list">Deceased named ({{ $deceasedPeople->count() }})</a>
      </div>

      <div class="panel" id="injured-list">
        <h3><span class="tag injured">Injured</span> Hospital / police-published names</h3>
        <div style="overflow-x:auto">
          <table id="table-injured" class="people-dt" style="width:100%">
            <thead><tr><th>Name</th><th>Age</th><th>Address</th><th>Hospital</th><th>Injury</th><th>Source</th></tr></thead>
            <tbody>
              @foreach($injuredPeople as $p)
                <tr>
                  <td><strong>{{ $p->name }}</strong></td>
                  <td>{{ $p->age === 0 ? 'Infant' : ($p->age ?? '—') }}</td>
                  <td>{{ $p->address ?? '—' }}</td>
                  <td>{{ $p->hospital ?? '—' }}</td>
                  <td>{{ $p->injury_detail ?? '—' }}</td>
                  <td>@if($p->source_url)<a href="{{ $p->source_url }}" target="_blank" rel="noopener">{{ $p->source_name }}</a>@else{{ $p->source_name }}@endif</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        <p class="note">Dozens more injured are at Rasuwa Hospital, Trishuli Hospital and other centres without published individual names.</p>
      </div>

      <div class="panel" id="missing-list">
        <h3><span class="tag missing">Missing</span> Named in district / family reports</h3>
        <div style="overflow-x:auto">
          <table id="table-missing" class="people-dt" style="width:100%">
            <thead><tr><th>Name</th><th>Age</th><th>Address / district</th><th>Notes</th><th>Source</th></tr></thead>
            <tbody>
              @foreach($missingPeople as $p)
                <tr>
                  <td><strong>{{ $p->name }}</strong></td>
                  <td>{{ $p->age ?? '—' }}</td>
                  <td>{{ $p->address ?? '—' }}@if($p->district)<br><small>{{ $p->district }}</small>@endif</td>
                  <td>{{ $p->notes ?? '—' }}</td>
                  <td>@if($p->source_url)<a href="{{ $p->source_url }}" target="_blank" rel="noopener">{{ $p->source_name }}</a>@else{{ $p->source_name }}@endif</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        <p class="note">Hundreds more are missing (tourists, security personnel, hydropower workers) without public individual name lists in the sources we track.</p>
      </div>

      <div class="panel" id="rescued-list">
        <h3><span class="tag rescued">Rescued</span> Published individuals / groups</h3>
        <div style="overflow-x:auto">
          <table id="table-rescued" class="people-dt" style="width:100%">
            <thead><tr><th>Name / group</th><th>Details</th><th>Notes</th><th>Source</th></tr></thead>
            <tbody>
              @foreach($rescuedPeople as $p)
                <tr>
                  <td><strong>{{ $p->name }}</strong></td>
                  <td>{{ $p->address ?? '—' }}@if($p->hospital)<br>{{ $p->hospital }}@endif</td>
                  <td>{{ $p->notes ?? '—' }}</td>
                  <td>@if($p->source_url)<a href="{{ $p->source_url }}" target="_blank" rel="noopener">{{ $p->source_name }}</a>@else{{ $p->source_name }}@endif</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>

      <div class="panel" id="deceased-list">
        <h3><span class="tag deceased">Deceased</span> Publicly named</h3>
        @if($deceasedPeople->isEmpty())
          <p style="margin:0;color:var(--muted)">No publicly named deceased individuals are in our verified source set yet. Police have recovered {{ number_format($deaths) }} bodies; many identities are still being confirmed. We will not invent names.</p>
        @else
          <div style="overflow-x:auto">
            <table id="table-deceased" class="people-dt" style="width:100%">
              <thead><tr><th>Name</th><th>Details</th><th>Source</th></tr></thead>
              <tbody>
                @foreach($deceasedPeople as $p)
                  <tr>
                    <td><strong>{{ $p->name }}</strong></td>
                    <td>{{ $p->address }} {{ $p->notes }}</td>
                    <td><a href="{{ $p->source_url }}" target="_blank" rel="noopener">{{ $p->source_name }}</a></td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
      </div>
    </div>
  </section>

  <section id="news">
    <div class="wrap split">
      <div class="panel news">
        <h3>Latest news</h3>
        @foreach($news as $item)
          <a href="{{ $item->url }}" target="_blank" rel="noopener">
            <h4>{{ $item->title }}</h4>
            @if($item->summary)<p>{{ \Illuminate\Support\Str::limit(strip_tags($item->summary), 140) }}</p>@endif
            <div class="by">{{ $item->source_name }} · {{ $item->published_at?->copy()->timezone($tz)->format('d M H:i') }}</div>
          </a>
        @endforeach
      </div>
      <div>
        <div class="panel">
          <h3>Official links</h3>
          <ul style="margin:0;padding-left:1.1em;font-weight:600">
            @foreach($officialLinks as $link)
              <li style="margin-bottom:.5rem"><a href="{{ $link['url'] }}" target="_blank" rel="noopener">{{ $link['name'] }}</a></li>
            @endforeach
            <li style="margin-bottom:.5rem"><a href="#help">Emergency helplines</a></li>
            <li><a href="/api/status" target="_blank">JSON API (includes people)</a></li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <section id="pm">
    <div class="wrap">
      @php $pm = $pmUpdates ?? []; @endphp
      <div class="head">
        <h2>{{ $pm['title'] ?? 'Prime Minister’s flood response' }}</h2>
        <p>{{ $pm['subtitle'] ?? '' }}</p>
      </div>
      <div class="pm-banner">
        <div>
          <strong>{{ $pm['pm_name'] ?? 'Prime Minister of Nepal' }}</strong>
          <span>Office of the Prime Minister &amp; Council of Ministers — official channel for disaster direction and PM relief funds.</span>
        </div>
        <div>
          <a href="{{ $pm['office_url'] ?? 'https://www.opmcm.gov.np' }}" target="_blank" rel="noopener">OPMCM website →</a>
          · <a href="#donate">Donate to PM funds</a>
        </div>
      </div>
      <div class="pm-timeline">
        @foreach(($pm['items'] ?? []) as $i => $item)
          <article class="pm-item {{ $i === 0 ? 'highlight' : '' }}">
            <div class="pm-when">{{ $item['date'] }}{{ !empty($item['time']) ? ' · '.$item['time'] : '' }}{{ !empty($item['auto']) ? ' · Auto' : '' }}</div>
            <h3>{{ $item['title'] }}</h3>
            <p>{{ $item['body'] }}</p>
            @if(!empty($item['source_url']))
              <a class="pm-src" href="{{ $item['source_url'] }}" target="_blank" rel="noopener">Source: {{ $item['source'] }} →</a>
            @endif
          </article>
        @endforeach
      </div>
      <p class="note">This timeline mixes curated PM actions with auto-captured flood news about the Prime Minister (refreshed every 5 minutes). Not an official OPMCM page — confirm with NDRRMA / OPMCM for formal directives.</p>
    </div>
  </section>

  <section id="relief-fund">
    <div class="wrap">
      <div class="head">
        <h2>PM Disaster Relief Fund — collections</h2>
        <p>Amounts reported by the Ministry of Finance under the one-door policy (प्रधानमन्त्री दैवी प्रकोप उद्धार कोष). Refreshed every 5 minutes from flood news. Shown in kharba / arba / crore.</p>
      </div>
      @if($reliefFundBalance)
        <div class="metrics fund-summary" style="margin-bottom:1.2rem">
          <div class="metric fund">
            <div class="label">Total fund balance (NPR)</div>
            <div class="value">{{ \App\Models\FloodDamageEstimate::formatNpr($reliefFundBalance->amount_npr) }}</div>
          </div>
          <div class="metric fund">
            <div class="label">Approx. USD</div>
            <div class="value">{{ $reliefFundBalance->amount_usd ? \App\Models\FloodDamageEstimate::formatUsd($reliefFundBalance->amount_usd) : '—' }}</div>
          </div>
        </div>
      @endif
      <div class="panel">
        <div style="overflow-x:auto">
          <table id="table-relief-fund" class="fund-dt" style="width:100%">
            <thead>
              <tr>
                <th>Metric</th>
                <th>Amount (NPR)</th>
                <th>USD (approx.)</th>
                <th>Period</th>
                <th>Source</th>
                <th>Reported</th>
              </tr>
            </thead>
            <tbody>
              @forelse($reliefFundStats as $r)
                <tr>
                  <td><strong>{{ $r->label }}</strong>@if($r->details)<br><small>{{ $r->details }}</small>@endif</td>
                  <td>{{ \App\Models\FloodDamageEstimate::formatNpr($r->amount_npr) }}</td>
                  <td>{{ $r->amount_usd ? \App\Models\FloodDamageEstimate::formatUsd($r->amount_usd) : '—' }}</td>
                  <td>{{ $r->period_note ?? '—' }}</td>
                  <td>@if($r->source_url)<a href="{{ $r->source_url }}" target="_blank" rel="noopener">{{ $r->source_name ?? 'Source' }}</a>@else{{ $r->source_name ?? '—' }}@endif</td>
                  <td>{{ $r->reported_at?->copy()->timezone($tz)->format('d M Y H:i') ?? '—' }}</td>
                </tr>
              @empty
                <tr><td colspan="6">No relief fund figures extracted yet — check back after the next crawl.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
      @if($reliefFundDonors->isNotEmpty())
        <div class="panel" style="margin-top:1rem">
          <h3>Major institutional donors (first tranche)</h3>
          <div style="overflow-x:auto">
            <table id="table-relief-donors" class="fund-dt" style="width:100%">
              <thead><tr><th>Donor</th><th>Amount (NPR)</th><th>Source</th></tr></thead>
              <tbody>
                @foreach($reliefFundDonors as $d)
                  <tr>
                    <td><strong>{{ $d['donor'] }}</strong></td>
                    <td>{{ \App\Models\FloodDamageEstimate::formatNpr((int) $d['amount_npr']) }}</td>
                    <td>{{ $d['source_name'] ?? 'Ministry of Finance' }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
          <p class="note">Early corporate/bank handovers to Finance Minister Swarnim Wagle — not the full donor list. Foreign aid pledges and public bank transfers are reported separately. Donate via official accounts below.</p>
        </div>
      @endif
    </div>
  </section>

  <section id="donate">
    <div class="wrap">
      <div class="head"><h2>Donate — PM funds</h2><p>Official accounts only. Avoid random social-media QR codes.</p></div>
      <div class="qr-grid">
        @foreach($donateFunds as $fund)
          @foreach($fund['accounts'] as $account)
            @continue(empty($account['qr']))
            <div class="qr">
              <img src="{{ asset($account['qr']) }}" alt="QR {{ $account['bank'] }}" width="130" height="130" loading="lazy">
              <div style="font-size:.7rem;font-weight:800;color:var(--water);text-transform:uppercase">{{ $fund['name'] }}</div>
              <div style="font-weight:700">{{ $account['bank'] }}</div>
              <div style="font-family:ui-monospace,Menlo,monospace;font-size:.8rem;word-break:break-all">{{ $account['account'] }}</div>
              <button type="button" class="copy" data-copy="{{ $account['account'] }}">Copy</button>
            </div>
          @endforeach
        @endforeach
      </div>
    </div>
  </section>
</main>

<footer>
  <div class="wrap">
    <p><strong style="color:var(--ink)">Flood Nepal</strong> by <a href="https://rabigorkhali.com.np">Rabi Gorkhali</a>. Named people are only those published by media citing police/hospitals. Not a government site.</p>
  </div>
</footer>
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
setTimeout(function(){location.reload()},5*60*1000);
document.querySelectorAll('[data-copy]').forEach(function(btn){
  btn.addEventListener('click',function(){
    var v=btn.getAttribute('data-copy');
    if(navigator.clipboard){navigator.clipboard.writeText(v).then(function(){var t=btn.textContent;btn.textContent='Copied';setTimeout(function(){btn.textContent=t},1200)});}
    else{prompt('Copy:',v);}
  });
});

jQuery(function ($) {
  $('.people-dt, .country-dt, .damage-dt, .fund-dt').each(function () {
    var $table = $(this);
    if ($table.find('tbody tr').length === 0 || ($table.find('tbody tr').length === 1 && $table.find('tbody td[colspan]').length)) {
      return;
    }
    var isCountry = $table.hasClass('country-dt');
    var isDamage = $table.hasClass('damage-dt');
    var isFund = $table.hasClass('fund-dt');
    $table.DataTable({
      pageLength: 20,
      lengthChange: false,
      searching: true,
      ordering: true,
      info: true,
      autoWidth: false,
      order: isCountry ? [[1, 'desc'], [2, 'desc']] : ((isDamage || isFund) ? [[1, 'desc']] : []),
      language: {
        search: 'Search:',
        searchPlaceholder: isFund ? 'Donor, metric…' : (isDamage ? 'Sector, source…' : (isCountry ? 'Country, source…' : 'Name, hospital, district…')),
        emptyTable: isFund ? 'No fund figures yet.' : (isDamage ? 'No damage estimates yet.' : (isCountry ? 'No country figures yet.' : 'No named records in this list yet.')),
        zeroRecords: isFund ? 'No matching entries found.' : (isDamage ? 'No matching sectors found.' : (isCountry ? 'No matching countries found.' : 'No matching names found.')),
        info: 'Showing _START_–_END_ of _TOTAL_',
        infoEmpty: 'No records',
        infoFiltered: '(filtered from _MAX_)',
        paginate: { previous: 'Prev', next: 'Next' }
      }
    });
  });
});

(function () {
  var areas = @json($mapAreas ?? []);
  if (!areas.length || !document.getElementById('flood-map')) return;

  var colors = { critical: '#9b2c2c', high: '#c45c26', medium: '#2a7a86' };
  var map = L.map('flood-map', { scrollWheelZoom: false }).setView([27.95, 85.0], 8);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 18,
    attribution: '&copy; OpenStreetMap'
  }).addTo(map);

  // Approximate corridor path Timure → Syabrubesi → Betrawati → Bidur → Dhading → Chitwan → Nawalparasi
  var corridor = [
    [28.2786, 85.3785],
    [28.1608, 85.3456],
    [28.1167, 85.3000],
    [27.9700, 85.1800],
    [27.9131, 85.1467],
    [27.8667, 85.1333],
    [27.9167, 84.9833],
    [27.8167, 84.7833],
    [27.7460, 84.4180],
    [27.6500, 84.3500],
    [27.5500, 83.9000]
  ];
  L.polyline(corridor, { color: '#2a7a86', weight: 4, opacity: 0.55, dashArray: '8 10' }).addTo(map);

  var markers = [];
  areas.forEach(function (a, idx) {
    var color = colors[a.severity] || colors.medium;
    var marker = L.circleMarker([a.lat, a.lng], {
      radius: a.severity === 'critical' ? 11 : (a.severity === 'high' ? 9 : 7),
      color: '#fff',
      weight: 2,
      fillColor: color,
      fillOpacity: 0.92
    }).addTo(map);
    marker.bindPopup(
      '<strong>' + a.name + '</strong><br>' +
      '<span style="color:#5a727a">' + a.district + ' · ' + a.severity + '</span><br>' +
      a.note
    );
    markers.push(marker);
  });

  if (markers.length) {
    var group = L.featureGroup(markers);
    map.fitBounds(group.getBounds().pad(0.18));
  }

  document.querySelectorAll('.area-card').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var i = parseInt(btn.getAttribute('data-idx'), 10);
      if (!markers[i]) return;
      map.setView(markers[i].getLatLng(), 11, { animate: true });
      markers[i].openPopup();
    });
  });

  // Fix grey tiles if map was in a hidden/flex layout
  setTimeout(function () { map.invalidateSize(); }, 200);
})();
</script>
</body>
</html>
