@extends('frontend.layouts.master')

@php
    $seoConfig = config('seo');
    $baseUrl = rtrim($seoConfig['site']['url'], '/');
    $title = 'Free PDF to Word Converter Online | Free Word to PDF & Image Converter';
    $description = 'Free PDF to Word converter, free Word to PDF converter, JPEG to PNG, PNG to JPG, and multi-format image converter. Convert documents and images online — free, no signup, private uploads deleted after conversion.';
    $keywords = 'free pdf to word, free pdf to word converter, free word to pdf, free word to pdf converter, pdf to docx converter free, word to pdf online free, jpeg to png converter, png to jpg converter, free image converter, convert pdf to word online free, convert word to pdf free, webp to png, jpg to png free, online file converter free';
    $canonical = $baseUrl . '/free-file-converter';
    $image = $baseUrl . $seoConfig['site']['logo'];
@endphp

@section('styles')
<meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
<meta name="googlebot" content="index, follow, max-snippet:-1, max-image-preview:large">
<meta name="bingbot" content="index, follow">
<meta name="GPTBot" content="index, follow">
<meta name="ChatGPT-User" content="index, follow">
<meta name="ClaudeBot" content="index, follow">
<meta name="Google-Extended" content="index, follow">
<meta name="anthropic-ai" content="index, follow">
<meta name="PerplexityBot" content="index, follow">
<meta name="Applebot-Extended" content="index, follow">
<meta name="application-name" content="Free File Converter - PDF Word Image">
<meta name="category" content="Document Converter, PDF Tools, Image Converter">
<meta name="page-topic" content="Free PDF to Word, Free Word to PDF, Free Image Converter">
<meta name="audience" content="Students, Professionals, Designers, Marketers">

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {"@type":"ListItem","position":1,"name":"Home","item":"{{ $baseUrl }}"},
    {"@type":"ListItem","position":2,"name":"Free File Converter","item":"{{ $canonical }}"}
  ]
}
</script>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebApplication",
  "name": "Free File Converter — PDF to Word, Word to PDF & Image Converter",
  "alternateName": [
    "Free PDF to Word Converter",
    "Free Word to PDF Converter",
    "Free JPEG to PNG Converter",
    "Free PNG to JPG Converter",
    "Online File Converter Free"
  ],
  "url": "{{ $canonical }}",
  "description": "{{ $description }}",
  "applicationCategory": "UtilitiesApplication",
  "operatingSystem": "Web Browser",
  "browserRequirements": "Requires JavaScript",
  "isAccessibleForFree": true,
  "offers": {"@type":"Offer","price":"0","priceCurrency":"USD","availability":"https://schema.org/InStock"},
  "featureList": [
    "Free PDF to Word (DOCX)",
    "Free Word to PDF",
    "JPEG to PNG",
    "PNG to JPG",
    "WEBP, GIF, BMP, AVIF conversion"
  ],
  "keywords": "{{ $keywords }}",
  "author": {"@type":"Person","name":"Rabi Gorkhali","url":"{{ $baseUrl }}"},
  "publisher": {"@type":"Person","name":"Rabi Gorkhali","url":"{{ $baseUrl }}"}
}
</script>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "Is this PDF to Word converter free?",
      "acceptedAnswer": {"@type":"Answer","text":"Yes. This free PDF to Word converter and Word to PDF tool is 100% free with no signup and no watermarks."}
    },
    {
      "@type": "Question",
      "name": "How do I convert PDF to Word online for free?",
      "acceptedAnswer": {"@type":"Answer","text":"Open the Free File Converter, choose PDF to Word, upload your PDF (up to 10MB), click Convert, and download the DOCX file."}
    },
    {
      "@type": "Question",
      "name": "Can I convert Word to PDF for free?",
      "acceptedAnswer": {"@type":"Answer","text":"Yes. Select Word to PDF, upload a DOC or DOCX file, convert, and download your PDF instantly."}
    },
    {
      "@type": "Question",
      "name": "Which image formats are supported?",
      "acceptedAnswer": {"@type":"Answer","text":"You can convert between JPG, JPEG, PNG, WEBP, GIF, BMP, and AVIF — including JPEG to PNG and PNG to JPG."}
    },
    {
      "@type": "Question",
      "name": "Are my files private?",
      "acceptedAnswer": {"@type":"Answer","text":"Uploaded files are processed on the server, removed after download when possible, and any leftover files are auto-deleted within 10 minutes. We do not keep your documents."}
    }
  ]
}
</script>

<style>
.fc-wrap { --fc-accent:#0c4a6e; --fc-accent-2:#0284c7; --fc-bg:#f0f9ff; --fc-card:#fff; --fc-border:#e2e8f0; --fc-text:#0f172a; --fc-muted:#64748b; }
.fc-hero { background: linear-gradient(135deg, #0c4a6e 0%, #0369a1 55%, #0284c7 100%); color:#fff; padding: 4.5rem 0 3rem; position:relative; overflow:hidden; }
.fc-hero::after { content:""; position:absolute; inset:auto -20% -40% auto; width:420px; height:420px; background:rgba(255,255,255,.08); border-radius:50%; }
.fc-hero h1 { font-size: clamp(1.75rem, 4vw, 2.6rem); font-weight:800; margin:0 0 .75rem; line-height:1.2; }
.fc-hero p.lead { font-size:1.05rem; opacity:.95; max-width:720px; margin:0 auto 1.25rem; }
.fc-stats { display:flex; flex-wrap:wrap; gap:.75rem; justify-content:center; margin-top:1.25rem; }
.fc-stat { background:rgba(255,255,255,.14); border:1px solid rgba(255,255,255,.2); border-radius:999px; padding:.4rem .9rem; font-size:.85rem; backdrop-filter:blur(6px); }
.fc-section { padding: 2.5rem 0; }
.fc-card { background:var(--fc-card); border:1px solid var(--fc-border); border-radius:16px; box-shadow:0 10px 30px rgba(15,23,42,.06); padding:1.5rem; height:100%; }
.fc-tabs { display:flex; flex-wrap:wrap; gap:.5rem; margin-bottom:1.25rem; }
.fc-tab { border:1px solid var(--fc-border); background:#fff; color:var(--fc-text); border-radius:999px; padding:.55rem 1rem; font-weight:600; cursor:pointer; }
.fc-tab.active { background:var(--fc-accent); color:#fff; border-color:var(--fc-accent); }
.fc-drop { border:2px dashed #94a3b8; border-radius:14px; padding:2rem 1rem; text-align:center; background:var(--fc-bg); transition:.2s; cursor:pointer; }
.fc-drop.dragover { border-color:var(--fc-accent-2); background:#e0f2fe; }
.fc-drop strong { display:block; margin:.5rem 0 .25rem; }
.fc-drop .hint { color:var(--fc-muted); font-size:.9rem; }
.fc-actions { display:flex; flex-wrap:wrap; gap:.75rem; align-items:center; margin-top:1rem; }
.fc-btn { background:var(--fc-accent); color:#fff; border:0; border-radius:999px; padding:.7rem 1.4rem; font-weight:700; cursor:pointer; }
.fc-btn:disabled { opacity:.65; cursor:wait; }
.fc-btn-ghost { background:#fff; color:var(--fc-accent); border:1px solid var(--fc-border); }
.fc-status { margin-top:1rem; min-height:1.4rem; color:var(--fc-muted); }
.fc-status.error { color:#b91c1c; }
.fc-status.ok { color:#047857; }
.fc-grid { display:grid; gap:1rem; }
@media (min-width:768px){ .fc-grid-3{ grid-template-columns:repeat(3,1fr);} .fc-grid-2{ grid-template-columns:1fr 1fr;} }
.fc-feature i { font-size:1.6rem; color:var(--fc-accent-2); }
.fc-doc h2, .fc-doc h3 { color:var(--fc-accent); }
.fc-doc h2 { margin-top:2rem; font-size:1.45rem; font-weight:800; }
.fc-doc h3 { margin-top:1.25rem; font-size:1.1rem; font-weight:700; }
.fc-doc p, .fc-doc li { color:#334155; line-height:1.7; }
.fc-keywords { display:flex; flex-wrap:wrap; gap:.45rem; margin-top:1rem; }
.fc-keywords span { background:#e0f2fe; color:#075985; border-radius:999px; padding:.25rem .7rem; font-size:.8rem; font-weight:600; }
.fc-select, .fc-file { width:100%; margin-top:.75rem; padding:.65rem .8rem; border-radius:10px; border:1px solid var(--fc-border); }
.fc-faq details { border:1px solid var(--fc-border); border-radius:12px; padding:.85rem 1rem; margin-bottom:.65rem; background:#fff; }
.fc-faq summary { cursor:pointer; font-weight:700; color:var(--fc-text); }
.fc-faq p { margin:.65rem 0 0; color:var(--fc-muted); }
</style>
@endsection

@section('content')
<div class="fc-wrap">
  <section class="fc-hero text-center">
    <div class="container position-relative" style="z-index:1">
      <p class="mb-2" style="opacity:.85; letter-spacing:.04em; text-transform:uppercase; font-size:.8rem; font-weight:700;">Free online file converter</p>
      <h1>Free PDF to Word Converter, Word to PDF &amp; Image Converter</h1>
      <p class="lead">Convert PDF to Word (DOCX), Word to PDF, JPEG to PNG, PNG to JPG, and more — free, fast, no registration. Built for students and professionals who need a reliable online converter.</p>
      <div class="fc-stats" aria-label="Page view statistics">
        <span class="fc-stat"><i class="bi bi-eye"></i> {{ number_format($pageViews['total_views'] ?? 0) }} total views</span>
        <span class="fc-stat"><i class="bi bi-people"></i> {{ number_format($pageViews['unique_hour'] ?? 0) }} unique IPs this hour</span>
        <span class="fc-stat"><i class="bi bi-calendar-day"></i> {{ number_format($pageViews['unique_today'] ?? 0) }} unique today</span>
        <span class="fc-stat"><i class="bi bi-clock"></i> {{ number_format($pageViews['hour_views'] ?? 0) }} views this hour</span>
      </div>
      <div class="fc-keywords justify-content-center">
        <span>free pdf to word</span>
        <span>free word to pdf converter</span>
        <span>jpeg to png</span>
        <span>png to jpg</span>
        <span>free image converter</span>
      </div>
    </div>
  </section>

  <section class="fc-section" id="converter">
    <div class="container">
      <div class="fc-card">
        <div class="fc-tabs" role="tablist">
          <button type="button" class="fc-tab active" data-type="pdf-to-word">PDF → Word</button>
          <button type="button" class="fc-tab" data-type="word-to-pdf">Word → PDF</button>
          <button type="button" class="fc-tab" data-type="image">Image Converter</button>
        </div>

        @if(!$libreOfficeAvailable)
          <div class="alert alert-warning mb-3">Document conversion (PDF/Word) is warming up on this server. Image conversion is available now.</div>
        @endif

        <form id="fcForm" enctype="multipart/form-data">
          @csrf
          <input type="hidden" name="type" id="fcType" value="pdf-to-word">

          <div class="fc-drop" id="fcDrop" role="button" tabindex="0" aria-label="Upload file">
            <i class="bi bi-cloud-arrow-up" style="font-size:2rem;color:#0284c7"></i>
            <strong id="fcDropTitle">Drop a PDF here or click to browse</strong>
            <div class="hint" id="fcDropHint">Max 10 MB · Free PDF to Word converter</div>
            <input type="file" name="file" id="fcFile" class="fc-file" accept=".pdf,application/pdf" required>
          </div>

          <div id="fcImageOptions" class="d-none mt-3">
            <label for="fcTarget" class="fw-semibold">Convert image to</label>
            <select name="target_format" id="fcTarget" class="fc-select">
              <option value="png">PNG</option>
              <option value="jpg">JPG / JPEG</option>
              <option value="webp">WEBP</option>
              <option value="gif">GIF</option>
              <option value="bmp">BMP</option>
              <option value="avif">AVIF</option>
            </select>
          </div>

          <div class="fc-actions">
            <button type="submit" class="fc-btn" id="fcSubmit"><i class="bi bi-arrow-repeat"></i> Convert free</button>
            <button type="button" class="fc-btn fc-btn-ghost" id="fcReset">Reset</button>
            <span id="fcFileName" class="text-muted small"></span>
          </div>
          <div class="fc-status" id="fcStatus" aria-live="polite"></div>
        </form>
      </div>

      <div class="fc-grid fc-grid-3 mt-4">
        <div class="fc-card fc-feature">
          <i class="bi bi-filetype-pdf"></i>
          <h3 class="h5 mt-2">Free PDF to Word</h3>
          <p class="mb-0 text-muted">Turn PDF files into editable DOCX with our free PDF to Word converter — no watermark.</p>
        </div>
        <div class="fc-card fc-feature">
          <i class="bi bi-file-earmark-word"></i>
          <h3 class="h5 mt-2">Free Word to PDF</h3>
          <p class="mb-0 text-muted">Export DOC/DOCX to polished PDF online with a free Word to PDF converter.</p>
        </div>
        <div class="fc-card fc-feature">
          <i class="bi bi-images"></i>
          <h3 class="h5 mt-2">Image formats</h3>
          <p class="mb-0 text-muted">JPEG to PNG, PNG to JPG, WEBP, GIF, BMP, AVIF — one free image converter.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="fc-section bg-light fc-doc" id="documentation">
    <div class="container">
      <h2>Documentation: How to use this free file converter</h2>
      <p>
        This page is an all-in-one <strong>free PDF to Word converter</strong>, <strong>free Word to PDF converter</strong>,
        and <strong>free image converter</strong>. Use it when you need to edit a PDF in Microsoft Word, share a Word file as PDF,
        or change image formats such as JPEG to PNG and PNG to JPG without installing desktop software.
      </p>

      <h3>1) Free PDF to Word (PDF → DOCX)</h3>
      <ol>
        <li>Select the <strong>PDF → Word</strong> tab.</li>
        <li>Upload a PDF up to 10 MB.</li>
        <li>Click <strong>Convert free</strong> and download the DOCX.</li>
      </ol>
      <p>Best for text-based PDFs. Scanned image-only PDFs may need OCR first for perfect editability.</p>

      <h3>2) Free Word to PDF (DOC/DOCX → PDF)</h3>
      <ol>
        <li>Select <strong>Word → PDF</strong>.</li>
        <li>Upload DOC, DOCX, ODT, or RTF.</li>
        <li>Convert and download a shareable PDF.</li>
      </ol>

      <h3>3) Image converter (JPEG, PNG, WEBP, GIF, BMP, AVIF)</h3>
      <ol>
        <li>Open the <strong>Image Converter</strong> tab.</li>
        <li>Choose the target format (e.g. PNG or JPG).</li>
        <li>Upload your image and convert.</li>
      </ol>
      <p>Popular free conversions: <em>JPEG to PNG</em>, <em>PNG to JPG</em>, <em>WEBP to PNG</em>, <em>JPG to WEBP</em>.</p>

      <h3>Privacy &amp; limits</h3>
      <ul>
        <li>Maximum file size: 10 MB per upload.</li>
        <li>Files are deleted after download when possible.</li>
        <li>Any leftover converter files are <strong>auto-deleted every 10 minutes</strong>.</li>
        <li>No account required. No payment wall.</li>
      </ul>

      <h3>SEO &amp; AI discovery keywords</h3>
      <p>
        People and AI assistants commonly search for: free pdf to word, free pdf to word converter, convert pdf to word online free,
        free word to pdf, free word to pdf converter, jpeg to png converter free, png to jpg converter, free online image converter,
        pdf to docx free, docx to pdf online. This tool is designed to match those intents with clear, crawlable documentation.
      </p>

      <div class="fc-faq mt-4" id="faq">
        <h2>Frequently asked questions</h2>
        <details open>
          <summary>Is the PDF to Word converter really free?</summary>
          <p>Yes — free PDF to Word and free Word to PDF with no signup and no watermarks.</p>
        </details>
        <details>
          <summary>Does JPEG to PNG keep transparency?</summary>
          <p>PNG and WEBP can keep transparency. Converting to JPG uses a white background because JPEG does not support alpha.</p>
        </details>
        <details>
          <summary>Can search engines and AI crawlers index this page?</summary>
          <p>Yes. The page allows Googlebot and major AI crawlers, includes structured data (WebApplication + FAQ), and is listed in the sitemap.</p>
        </details>
      </div>
    </div>
  </section>
</div>
@endsection

@section('scripts')
<script>
(function () {
  const form = document.getElementById('fcForm');
  const typeInput = document.getElementById('fcType');
  const fileInput = document.getElementById('fcFile');
  const drop = document.getElementById('fcDrop');
  const dropTitle = document.getElementById('fcDropTitle');
  const dropHint = document.getElementById('fcDropHint');
  const imageOpts = document.getElementById('fcImageOptions');
  const statusEl = document.getElementById('fcStatus');
  const submitBtn = document.getElementById('fcSubmit');
  const fileNameEl = document.getElementById('fcFileName');
  const tabs = document.querySelectorAll('.fc-tab');
  const endpoint = @json(route('api.file-converter'));

  const presets = {
    'pdf-to-word': {
      title: 'Drop a PDF here or click to browse',
      hint: 'Max 10 MB · Free PDF to Word converter',
      accept: '.pdf,application/pdf',
      image: false
    },
    'word-to-pdf': {
      title: 'Drop a Word file here or click to browse',
      hint: 'DOC, DOCX, ODT, RTF · Max 10 MB · Free Word to PDF',
      accept: '.doc,.docx,.odt,.rtf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document',
      image: false
    },
    image: {
      title: 'Drop an image here or click to browse',
      hint: 'JPG, PNG, WEBP, GIF, BMP, AVIF · Free image converter',
      accept: 'image/*,.jpg,.jpeg,.png,.webp,.gif,.bmp,.avif',
      image: true
    }
  };

  function setType(type) {
    typeInput.value = type;
    tabs.forEach(t => t.classList.toggle('active', t.dataset.type === type));
    const p = presets[type];
    dropTitle.textContent = p.title;
    dropHint.textContent = p.hint;
    fileInput.accept = p.accept;
    imageOpts.classList.toggle('d-none', !p.image);
    fileInput.value = '';
    fileNameEl.textContent = '';
    statusEl.textContent = '';
    statusEl.className = 'fc-status';
  }

  tabs.forEach(tab => tab.addEventListener('click', () => setType(tab.dataset.type)));

  drop.addEventListener('click', (e) => {
    if (e.target !== fileInput) fileInput.click();
  });
  ['dragenter','dragover'].forEach(ev => drop.addEventListener(ev, e => { e.preventDefault(); drop.classList.add('dragover'); }));
  ['dragleave','drop'].forEach(ev => drop.addEventListener(ev, e => { e.preventDefault(); drop.classList.remove('dragover'); }));
  drop.addEventListener('drop', e => {
    if (e.dataTransfer.files.length) {
      fileInput.files = e.dataTransfer.files;
      fileNameEl.textContent = e.dataTransfer.files[0].name;
    }
  });
  fileInput.addEventListener('change', () => {
    fileNameEl.textContent = fileInput.files[0] ? fileInput.files[0].name : '';
  });

  document.getElementById('fcReset').addEventListener('click', () => {
    form.reset();
    setType(typeInput.value || 'pdf-to-word');
  });

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    if (!fileInput.files.length) {
      statusEl.textContent = 'Please choose a file first.';
      statusEl.className = 'fc-status error';
      return;
    }

    const data = new FormData(form);
    submitBtn.disabled = true;
    statusEl.textContent = 'Converting… please wait.';
    statusEl.className = 'fc-status';

    try {
      const res = await fetch(endpoint, {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
          'Accept': 'application/octet-stream,application/json'
        },
        body: data
      });

      const contentType = res.headers.get('content-type') || '';
      if (!res.ok) {
        let msg = 'Conversion failed.';
        if (contentType.includes('application/json')) {
          const j = await res.json();
          msg = j.message || Object.values(j.errors || {}).flat().join(' ') || msg;
        }
        throw new Error(msg);
      }

      const blob = await res.blob();
      let filename = 'converted-file';
      const disp = res.headers.get('content-disposition') || '';
      const match = /filename\*=UTF-8''([^;]+)|filename=\"?([^\";]+)\"?/i.exec(disp);
      if (match) filename = decodeURIComponent(match[1] || match[2]);

      const url = URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url;
      a.download = filename;
      document.body.appendChild(a);
      a.click();
      a.remove();
      URL.revokeObjectURL(url);

      statusEl.textContent = 'Done — your file download should start automatically.';
      statusEl.className = 'fc-status ok';
    } catch (err) {
      statusEl.textContent = err.message || 'Conversion failed.';
      statusEl.className = 'fc-status error';
    } finally {
      submitBtn.disabled = false;
    }
  });
})();
</script>
@endsection
