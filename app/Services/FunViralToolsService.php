<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use DOMDocument;
use DOMXPath;

class FunViralToolsService
{
    private const MAX_HTML_BYTES = 1_500_000;
    private const TIMEOUT = 12;

    public function websiteAge(string $rawUrl): array
    {
        $fetched = $this->fetchHtml($rawUrl);
        if ($fetched['error']) {
            return $fetched;
        }

        $html = $fetched['html'];
        $signals = [];
        $score = 2024; // start modern, push older with signals

        $checks = [
            ['pattern' => '/jquery[\/\-]?1\.[0-7]/i', 'year' => 2012, 'label' => 'Ancient jQuery 1.x vibes', 'push' => -8],
            ['pattern' => '/jquery[\/\-]?1\.(8|9|10|11|12)/i', 'year' => 2014, 'label' => 'Classic jQuery era', 'push' => -5],
            ['pattern' => '/bootstrap[\/\-]?[23]\./i', 'year' => 2015, 'label' => 'Bootstrap 2/3 look', 'push' => -5],
            ['pattern' => '/bootstrap[\/\-]?4\./i', 'year' => 2018, 'label' => 'Bootstrap 4 era', 'push' => -2],
            ['pattern' => '/font-awesome[\/\-]?4/i', 'year' => 2016, 'label' => 'Font Awesome 4', 'push' => -3],
            ['pattern' => '/skrollr|parallax\.js|nivo-slider|owl\.carousel\.1/i', 'year' => 2013, 'label' => 'Parallax / slider nostalgia', 'push' => -7],
            ['pattern' => '/flash|swfobject|\.swf/i', 'year' => 2008, 'label' => 'Flash-era leftovers', 'push' => -12],
            ['pattern' => '/table\s+width=["\']?100%|spacer\.gif|marquee/i', 'year' => 2005, 'label' => 'Table-layout / marquee energy', 'push' => -14],
            ['pattern' => '/tailwindcss|cdn\.tailwind/i', 'year' => 2022, 'label' => 'Tailwind utility styling', 'push' => 2],
            ['pattern' => '/next\/static|_next\/|__NEXT_DATA__/i', 'year' => 2023, 'label' => 'Next.js app shell', 'push' => 2],
            ['pattern' => '/react\.production|vue\.global|svelte/i', 'year' => 2021, 'label' => 'Modern SPA framework', 'push' => 1],
            ['pattern' => '/glassmorphism|backdrop-filter/i', 'year' => 2022, 'label' => 'Glassmorphism cues', 'push' => 1],
            ['pattern' => '/gradient.*purple|from-purple|indigo-6/i', 'year' => 2021, 'label' => 'Purple SaaS gradient era', 'push' => 0],
            ['pattern' => '/rounded-xl|rounded-2xl|shadow-lg/i', 'year' => 2020, 'label' => 'Soft card UI language', 'push' => 0],
            ['pattern' => '/web3|nft|metaverse/i', 'year' => 2021, 'label' => 'Web3 buzzword residue', 'push' => 0],
            ['pattern' => '/inter\.css|fonts\.googleapis\.com\/css2\?family=Inter/i', 'year' => 2020, 'label' => 'Inter everywhere', 'push' => 0],
            ['pattern' => '/materialize|foundation-6|purecss/i', 'year' => 2016, 'label' => 'Alternate CSS framework era', 'push' => -3],
            ['pattern' => '/amp-boilerplate|⚡/u', 'year' => 2018, 'label' => 'AMP pages', 'push' => -1],
            ['pattern' => '/wordpress|wp-content|wp-includes/i', 'year' => 2017, 'label' => 'WordPress stack', 'push' => -1],
            ['pattern' => '/wix\.com|squarespace|webflow\.io/i', 'year' => 2019, 'label' => 'Website builder DNA', 'push' => 0],
        ];

        foreach ($checks as $c) {
            if (preg_match($c['pattern'], $html)) {
                $signals[] = ['label' => $c['label'], 'era_hint' => $c['year']];
                $score += $c['push'];
            }
        }

        // Viewport / mobile
        if (!preg_match('/name=["\']viewport["\']/i', $html)) {
            $signals[] = ['label' => 'No viewport meta — pre-mobile-first', 'era_hint' => 2011];
            $score -= 6;
        }

        // Inline style density (older sites often heavy inline)
        $inline = preg_match_all('/style\s*=\s*["\']/i', $html);
        if ($inline > 40) {
            $signals[] = ['label' => 'Heavy inline styles', 'era_hint' => 2014];
            $score -= 2;
        }

        $score = (int) max(2005, min(2025, round($score)));
        // Snap to fun “design years”
        $eras = [2008, 2010, 2012, 2014, 2016, 2018, 2020, 2022, 2024, 2025];
        $nearest = $eras[0];
        foreach ($eras as $y) {
            if (abs($y - $score) < abs($nearest - $score)) {
                $nearest = $y;
            }
        }

        $vibes = [
            2008 => 'GeoCities energy with a LinkedIn profile picture.',
            2010 => 'Skeuomorphism and glossy buttons called your name.',
            2012 => 'Flat-ish, blue links, and a slideshow that autoplays.',
            2014 => 'Bootstrap hero + three feature columns. Reliable.',
            2016 => 'Material shadows and a hamburger that means business.',
            2018 => 'Gradient CTAs and “We are a digital agency.”',
            2020 => 'Inter font, soft cards, and remote-first messaging.',
            2022 => 'Bento grids, blur, and “AI-powered” in the hero.',
            2024 => 'Clean, fast, tasteful — almost suspiciously current.',
            2025 => 'Fresh enough to make other sites feel vintage.',
        ];

        return [
            'error' => false,
            'url' => $fetched['final_url'],
            'estimated_year' => $nearest,
            'raw_score_year' => $score,
            'vibe' => $vibes[$nearest] ?? 'Timelessly confusing.',
            'confidence' => min(92, 45 + count($signals) * 6),
            'signals' => array_slice($signals, 0, 12),
            'title' => $fetched['title'],
        ];
    }

    public function startupRoast(string $rawUrl): array
    {
        $fetched = $this->fetchHtml($rawUrl);
        if ($fetched['error']) {
            return $fetched;
        }

        $html = $fetched['html'];
        $title = $fetched['title'] ?: 'Untitled Startup';
        $text = $this->visibleText($html);
        $lower = strtolower($html.' '.$text);

        $roasts = [];
        $score = 72;

        $buzz = ['synergy', 'disrupt', 'leverage', 'ai-powered', 'next-gen', 'revolutionary', 'seamless', 'cutting-edge', 'ecosystem', 'paradigm', 'game-changer', 'empower'];
        $buzzHits = [];
        foreach ($buzz as $b) {
            if (str_contains($lower, $b)) {
                $buzzHits[] = $b;
            }
        }
        if (count($buzzHits) >= 3) {
            $roasts[] = 'Your homepage is a buzzword buffet: '.implode(', ', array_slice($buzzHits, 0, 5)).'. The product is hiding behind the thesaurus.';
            $score -= 8;
        } elseif (count($buzzHits) > 0) {
            $roasts[] = 'Spotted “'.$buzzHits[0].'” — cute, but tell us what the product actually does in one human sentence.';
            $score -= 3;
        }

        if (preg_match('/coming soon|launching soon|join waitlist/i', $html)) {
            $roasts[] = '“Coming soon” energy detected. Bold of you to roast-proof a page that barely exists.';
            $score -= 5;
        }

        if (!preg_match('/name=["\']viewport["\']/i', $html)) {
            $roasts[] = 'No mobile viewport? Your landing page ghosted half the internet.';
            $score -= 10;
        }

        $h1Count = preg_match_all('/<h1\b/i', $html);
        if ($h1Count === 0) {
            $roasts[] = 'Zero H1s. Even your headline filed for remote work.';
            $score -= 6;
        } elseif ($h1Count > 2) {
            $roasts[] = $h1Count.' H1 tags — everyone wants to be the main character.';
            $score -= 4;
        }

        if (!preg_match('/<meta[^>]+name=["\']description["\']/i', $html)) {
            $roasts[] = 'Missing meta description. Search engines shrugged and walked away.';
            $score -= 4;
        }

        if (preg_match('/lorem ipsum/i', $html)) {
            $roasts[] = 'Lorem ipsum on a live page? Peak “designer left for lunch in 2019.”';
            $score -= 12;
        }

        if (preg_match('/book a demo|get started|start free|try free|sign up/i', $html)) {
            $roasts[] = 'CTA exists — good. Now make sure it doesn’t lead to a 14-field form from 2009.';
            $score += 3;
        } else {
            $roasts[] = 'No obvious CTA. Visitors arrived, applauded politely, and left.';
            $score -= 7;
        }

        if (strlen($text) < 200) {
            $roasts[] = 'Barely any copy. Is this a startup or a mysterious art installation?';
            $score -= 8;
        } elseif (strlen($text) > 12000) {
            $roasts[] = 'War-and-Peace homepage. Ship a product, not a novel.';
            $score -= 5;
        }

        if (preg_match('/#0{2,}f{2,}|#6{2,}0{2,}d{2,}|purple|indigo/i', $html) && preg_match('/gradient/i', $html)) {
            $roasts[] = 'Purple gradient spotted. Congratulations, you are legally indistinguishable from 40,000 other SaaS sites.';
            $score -= 3;
        }

        if (!$roasts) {
            $roasts[] = 'Weirdly competent. Either you hired well, or our roast algorithms need coffee.';
            $score += 5;
        }

        $constructive = [
            'Lead with a concrete outcome in the hero (“Save 6 hours/week”), not vibes.',
            'Show a product screenshot or 12-second Loom above the fold.',
            'Replace buzzwords with one customer sentence.',
            'One primary CTA. Make secondary links quieter.',
            'Add social proof with names, faces, or logos — not “Trusted by teams.”',
        ];

        $score = max(15, min(98, $score));

        return [
            'error' => false,
            'url' => $fetched['final_url'],
            'title' => $title,
            'roast_score' => $score,
            'verdict' => $score >= 80 ? 'Surprisingly roast-resistant' : ($score >= 60 ? 'Mildly crispy' : ($score >= 40 ? 'Well done' : 'Charred')),
            'roasts' => array_values(array_unique($roasts)),
            'constructive' => array_slice($constructive, 0, 4),
            'tagline_guess' => mb_substr(trim(preg_replace('/\s+/', ' ', $text)), 0, 140),
        ];
    }

    public function slowDiagnosis(string $rawUrl): array
    {
        $url = $this->normalizeUrl($rawUrl);
        if (!$url) {
            return $this->error('Enter a valid URL.');
        }
        if ($blocked = $this->guardAgainstSsrf($url)) {
            return $this->error($blocked);
        }

        $started = microtime(true);
        try {
            $response = Http::withHeaders([
                'User-Agent' => 'Mozilla/5.0 (compatible; RabiGorkhaliPerfDoctor/1.0)',
                'Accept' => 'text/html',
            ])->timeout(self::TIMEOUT)->withOptions(['verify' => true, 'allow_redirects' => ['max' => 5]])->get($url);
        } catch (\Throwable $e) {
            try {
                $response = Http::withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (compatible; RabiGorkhaliPerfDoctor/1.0)',
                ])->timeout(self::TIMEOUT)->withOptions(['verify' => false])->get($url);
            } catch (\Throwable $e2) {
                return $this->error('Could not reach that site.');
            }
        }

        $ttfb = (int) round((microtime(true) - $started) * 1000);
        $html = $response->body();
        if (strlen($html) > self::MAX_HTML_BYTES) {
            $html = substr($html, 0, self::MAX_HTML_BYTES);
        }
        $sizeKb = (int) round(strlen($html) / 1024);
        $final = (string) ($response->effectiveUri() ?? $url);

        $issues = [];
        $priority = [];

        if ($ttfb > 1800) {
            $issues[] = ['level' => 'high', 'title' => 'Slow server response', 'why' => "First byte took about {$ttfb} ms. Users feel this before anything paints.", 'fix' => 'Enable caching/CDN, optimize backend queries, upgrade hosting if TTFB stays >1s.'];
            $priority[] = 'Fix TTFB / hosting first';
        } elseif ($ttfb > 800) {
            $issues[] = ['level' => 'medium', 'title' => 'Server is a bit sleepy', 'why' => "TTFB ~{$ttfb} ms — okay, not great.", 'fix' => 'Add page cache or edge CDN for HTML where possible.'];
        } else {
            $issues[] = ['level' => 'ok', 'title' => 'Server responded quickly', 'why' => "TTFB ~{$ttfb} ms.", 'fix' => 'Keep caching healthy as traffic grows.'];
        }

        if ($sizeKb > 600) {
            $issues[] = ['level' => 'high', 'title' => 'Huge HTML document', 'why' => "HTML is ~{$sizeKb} KB before CSS/JS/images.", 'fix' => 'Remove unused markup, defer heavy widgets, paginate huge lists.'];
            $priority[] = 'Shrink HTML payload';
        } elseif ($sizeKb > 250) {
            $issues[] = ['level' => 'medium', 'title' => 'HTML is heavier than ideal', 'why' => "~{$sizeKb} KB of HTML.", 'fix' => 'Trim third-party embeds and duplicate sections.'];
        }

        $scripts = preg_match_all('/<script\b/i', $html);
        if ($scripts > 25) {
            $issues[] = ['level' => 'high', 'title' => 'Script party in the DOM', 'why' => "Detected ~{$scripts} script tags.", 'fix' => 'Defer non-critical JS, remove dead tags, consolidate analytics.'];
            $priority[] = 'Cut / defer JavaScript';
        } elseif ($scripts > 12) {
            $issues[] = ['level' => 'medium', 'title' => 'Quite a few scripts', 'why' => "~{$scripts} script tags found.", 'fix' => 'Audit each tag — if you can’t name it, delete it.'];
        }

        $cssLinks = preg_match_all('/<link[^>]+rel=["\']stylesheet["\']/i', $html);
        if ($cssLinks > 10) {
            $issues[] = ['level' => 'medium', 'title' => 'Many CSS files', 'why' => "~{$cssLinks} stylesheet links can block render.", 'fix' => 'Bundle critical CSS, preload one main file, drop unused themes.'];
            $priority[] = 'Reduce render-blocking CSS';
        }

        if (preg_match_all('/<img\b/i', $html) > 0) {
            $imgs = preg_match_all('/<img\b/i', $html);
            $lazy = preg_match_all('/loading=["\']lazy["\']/i', $html);
            if ($imgs > 8 && $lazy < max(1, (int) ($imgs * 0.3))) {
                $issues[] = ['level' => 'medium', 'title' => 'Images may load eagerly', 'why' => "Found ~{$imgs} images with little lazy-loading.", 'fix' => 'Add loading="lazy", compress to WebP/AVIF, set width/height.'];
                $priority[] = 'Optimize images';
            }
        }

        if (!preg_match('/name=["\']viewport["\']/i', $html)) {
            $issues[] = ['level' => 'medium', 'title' => 'Missing viewport', 'why' => 'Mobile browsers may layout oddly and feel “broken-slow.”', 'fix' => 'Add a proper viewport meta tag.'];
        }

        if (!str_starts_with(strtolower($final), 'https://')) {
            $issues[] = ['level' => 'high', 'title' => 'Not on HTTPS', 'why' => 'Browsers throttle or warn on insecure pages.', 'fix' => 'Force HTTPS and redirect HTTP → HTTPS.'];
            array_unshift($priority, 'Enable HTTPS');
        }

        if (!$priority) {
            $priority = ['Keep monitoring Core Web Vitals', 'Compress images proactively', 'Watch third-party scripts'];
        }

        $grade = 'A';
        $high = count(array_filter($issues, fn ($i) => $i['level'] === 'high'));
        $med = count(array_filter($issues, fn ($i) => $i['level'] === 'medium'));
        if ($high >= 2) {
            $grade = 'D';
        } elseif ($high === 1) {
            $grade = 'C';
        } elseif ($med >= 2) {
            $grade = 'B';
        }

        $plain = match ($grade) {
            'A' => 'Honestly? Not bad. Your site responds like it drank an espresso.',
            'B' => 'Mostly fine — a few weight-loss tips and you’ll feel snappier.',
            'C' => 'Users are waiting. Fix the high-priority items first; don’t rearrange deck chairs.',
            default => 'This page is dragging a suitcase full of bricks. Start with the top fixes today.',
        };

        return [
            'error' => false,
            'url' => $final,
            'ttfb_ms' => $ttfb,
            'html_kb' => $sizeKb,
            'script_tags' => $scripts,
            'stylesheet_links' => $cssLinks,
            'grade' => $grade,
            'plain_english' => $plain,
            'priority_fixes' => array_values(array_unique(array_slice($priority, 0, 5))),
            'issues' => $issues,
        ];
    }

    public function pricingAnalyzer(string $rawUrl): array
    {
        $fetched = $this->fetchHtml($rawUrl);
        if ($fetched['error']) {
            return $fetched;
        }

        $html = $fetched['html'];
        $text = $this->visibleText($html);

        preg_match_all('/(?:USD|EUR|GBP|NPR|INR|\$|€|£)\s?(\d{1,3}(?:,\d{3})*(?:\.\d{2})?|\d+(?:\.\d{2})?)/u', $text, $m1);
        preg_match_all('/(\d{1,3}(?:,\d{3})*(?:\.\d{2})?|\d+(?:\.\d{2})?)\s?(?:USD|EUR|GBP|\/mo|\/yr|per month|per year)/iu', $text, $m2);

        $prices = [];
        foreach (array_merge($m1[1] ?? [], $m2[1] ?? []) as $p) {
            $n = (float) str_replace(',', '', $p);
            if ($n > 0 && $n < 100000) {
                $prices[] = $n;
            }
        }
        $prices = array_values(array_unique(array_map(fn ($x) => round($x, 2), $prices)));
        sort($prices);

        $tiers = [];
        foreach (['free', 'starter', 'basic', 'pro', 'plus', 'business', 'team', 'enterprise', 'premium', 'growth', 'scale'] as $tier) {
            if (preg_match('/\b'.preg_quote($tier, '/').'\b/i', $text)) {
                $tiers[] = ucfirst($tier);
            }
        }
        $tiers = array_values(array_unique($tiers));

        $patterns = [];
        if (preg_match('/\/\s*mo|per month|monthly/i', $text)) {
            $patterns[] = 'Monthly pricing highlighted';
        }
        if (preg_match('/\/\s*yr|per year|annual|billed yearly|save\s+\d+%/i', $text)) {
            $patterns[] = 'Annual billing / savings angle';
        }
        if (preg_match('/\bfree\b|\$0|gratis/i', $text)) {
            $patterns[] = 'Free tier or $0 entry';
        }
        if (preg_match('/per\s+user|\/user|seat/i', $text)) {
            $patterns[] = 'Per-seat / per-user model';
        }
        if (preg_match('/custom|contact sales|talk to sales/i', $text)) {
            $patterns[] = 'Enterprise “contact sales” path';
        }
        if (preg_match('/14[\-\s]?day|30[\-\s]?day|trial/i', $text)) {
            $patterns[] = 'Free trial mentioned';
        }
        if (count($tiers) >= 3) {
            $patterns[] = 'Classic 3+ tier good/better/best ladder';
        }

        $summary = 'Pricing page signals are thin — might be dynamic JS.';
        if ($prices) {
            $min = min($prices);
            $max = max($prices);
            $summary = 'Detected price points from '. $min .' to '. $max .'. ';
            if (count($tiers)) {
                $summary .= 'Named tiers: '.implode(', ', array_slice($tiers, 0, 6)).'. ';
            }
            if ($patterns) {
                $summary .= 'Patterns: '.implode('; ', array_slice($patterns, 0, 4)).'.';
            }
        } elseif ($tiers || $patterns) {
            $summary = 'No clear currency amounts parsed (often client-rendered), but found: '.implode('; ', array_merge($tiers, $patterns));
        }

        return [
            'error' => false,
            'url' => $fetched['final_url'],
            'title' => $fetched['title'],
            'prices_found' => array_slice($prices, 0, 12),
            'tiers' => $tiers,
            'patterns' => $patterns,
            'summary' => $summary,
            'tip' => 'Compare 2–3 competitors: note entry price, annual discount %, and whether enterprise is opaque.',
        ];
    }

    public function timeMachine(string $rawUrl): array
    {
        $url = $this->normalizeUrl($rawUrl);
        if (!$url) {
            return $this->error('Enter a valid URL.');
        }
        if ($blocked = $this->guardAgainstSsrf($url)) {
            return $this->error($blocked);
        }

        $host = parse_url($url, PHP_URL_HOST);
        try {
            $cdx = Http::timeout(12)
                ->withHeaders(['User-Agent' => 'RabiGorkhaliTimeMachine/1.0'])
                ->get('https://web.archive.org/cdx/search/cdx', [
                    'url' => $host,
                    'output' => 'json',
                    'fl' => 'timestamp,original,statuscode,mime',
                    'filter' => 'statuscode:200',
                    'collapse' => 'timestamp:6',
                    'limit' => 40,
                ]);
        } catch (\Throwable $e) {
            return $this->error('Wayback Machine is unreachable right now. Try again later.');
        }

        if (!$cdx->ok()) {
            return $this->error('Could not query Wayback Machine.');
        }

        $rows = $cdx->json();
        if (!is_array($rows) || count($rows) < 2) {
            return [
                'error' => false,
                'url' => $url,
                'snapshots' => [],
                'message' => 'No public Wayback snapshots found for this host yet.',
            ];
        }

        // First row is header
        array_shift($rows);
        $snapshots = [];
        foreach ($rows as $row) {
            if (!is_array($row) || count($row) < 1) {
                continue;
            }
            $ts = $row[0];
            if (!preg_match('/^\d{14}$/', $ts)) {
                continue;
            }
            $year = substr($ts, 0, 4);
            $snapshots[] = [
                'timestamp' => $ts,
                'year' => $year,
                'date' => substr($ts, 0, 4).'-'.substr($ts, 4, 2).'-'.substr($ts, 6, 2),
                'archive_url' => 'https://web.archive.org/web/'.$ts.'/'.$url,
                'screenshot_guess' => 'https://web.archive.org/web/'.$ts.'if_/'.$url,
            ];
        }

        // Prefer diverse years
        $byYear = [];
        foreach ($snapshots as $s) {
            $byYear[$s['year']] = $s;
        }
        ksort($byYear);
        $picked = array_values($byYear);
        if (count($picked) > 12) {
            $picked = array_merge(array_slice($picked, 0, 6), array_slice($picked, -6));
        }

        return [
            'error' => false,
            'url' => $url,
            'host' => $host,
            'snapshot_count' => count($snapshots),
            'year_span' => $picked ? ($picked[0]['year'].' → '.$picked[count($picked) - 1]['year']) : null,
            'snapshots' => $picked,
            'message' => $picked ? 'Open snapshots to visually compare how the site evolved.' : 'No usable snapshots.',
        ];
    }

    public function evaluateBusinessName(string $name): array
    {
        $name = trim(preg_replace('/\s+/', ' ', $name));
        if ($name === '' || mb_strlen($name) > 80) {
            return $this->error('Enter a business name (1–80 characters).');
        }

        $compact = preg_replace('/[^a-z0-9]/i', '', strtolower($name));
        $words = preg_split('/\s+/', $name) ?: [];

        $memorability = 70;
        $pronounce = 70;
        $branding = 70;

        $len = mb_strlen($compact);
        if ($len >= 4 && $len <= 10) {
            $memorability += 15;
        } elseif ($len <= 3) {
            $memorability -= 5;
            $branding += 5;
        } elseif ($len > 16) {
            $memorability -= 20;
            $pronounce -= 10;
        }

        if (count($words) === 1) {
            $memorability += 8;
            $branding += 5;
        } elseif (count($words) === 2) {
            $memorability += 5;
        } elseif (count($words) > 3) {
            $memorability -= 12;
            $pronounce -= 8;
        }

        if (preg_match('/[aeiou]/i', $compact)) {
            $pronounce += 8;
        }
        if (preg_match('/(.)\1\1/', $compact)) {
            $pronounce -= 10;
        }
        if (preg_match('/[xqz]{2}|[bcdfghjklmnpqrstvwxyz]{5,}/i', $compact)) {
            $pronounce -= 15;
        }
        if (preg_match('/ly$|ify$|able$|hub$|ly$/i', $compact)) {
            $branding -= 5; // slightly generic startup suffix fatigue
            $memorability += 3;
        }
        if (preg_match('/ai$|io$|ly$/i', $compact)) {
            $branding -= 3;
        }

        $generic = ['solutions', 'services', 'global', 'tech', 'digital', 'company', 'enterprise'];
        foreach ($generic as $g) {
            if (str_contains(strtolower($name), $g)) {
                $branding -= 8;
                $memorability -= 5;
            }
        }

        $memorability = max(10, min(98, $memorability));
        $pronounce = max(10, min(98, $pronounce));
        $branding = max(10, min(98, $branding));

        // Domain guesses — DNS A record check for .com
        $domainCom = $compact.'.com';
        $domainIo = $compact.'.io';
        $avail = [
            'com' => $this->domainLooksAvailable($domainCom),
            'io' => $this->domainLooksAvailable($domainIo),
        ];

        $domainScore = 40;
        if ($avail['com'] === true) {
            $domainScore = 95;
        } elseif ($avail['com'] === false && $avail['io'] === true) {
            $domainScore = 70;
        } elseif ($avail['com'] === false) {
            $domainScore = 35;
        }

        $overall = (int) round($memorability * 0.3 + $pronounce * 0.25 + $branding * 0.25 + $domainScore * 0.2);

        $notes = [];
        if ($len > 14) {
            $notes[] = 'A bit long for verbal referral — consider a shorter brandable form.';
        }
        if ($avail['com'] === false) {
            $notes[] = '.com appears taken (DNS resolves). Try a twist or different TLD.';
        } elseif ($avail['com'] === true) {
            $notes[] = '.com does not resolve — may be available (verify with a registrar).';
        } else {
            $notes[] = 'Domain check inconclusive — verify manually.';
        }
        if (count($words) > 2) {
            $notes[] = 'Multi-word names are harder to trademark as a single brand mark.';
        }

        return [
            'error' => false,
            'name' => $name,
            'slug' => $compact,
            'scores' => [
                'overall' => $overall,
                'memorability' => $memorability,
                'pronunciation' => $pronounce,
                'branding' => $branding,
                'domain' => $domainScore,
            ],
            'domains' => [
                ['domain' => $domainCom, 'available_guess' => $avail['com']],
                ['domain' => $domainIo, 'available_guess' => $avail['io']],
            ],
            'verdict' => $overall >= 80 ? 'Strong contender' : ($overall >= 65 ? 'Promising with tweaks' : ($overall >= 50 ? 'Needs work' : 'Hard pass (as-is)')),
            'notes' => $notes,
        ];
    }

    private function domainLooksAvailable(string $domain): ?bool
    {
        // true = likely available (no DNS), false = taken-ish, null = unknown
        if (!preg_match('/^[a-z0-9]([a-z0-9\-]*[a-z0-9])?(\.[a-z]{2,})$/i', $domain)) {
            return null;
        }
        $records = @dns_get_record($domain, DNS_A + DNS_AAAA + DNS_CNAME);
        if ($records === false) {
            return null;
        }
        return count($records) === 0;
    }

    private function fetchHtml(string $rawUrl): array
    {
        $url = $this->normalizeUrl($rawUrl);
        if (!$url) {
            return $this->error('Enter a valid URL or domain.');
        }
        if ($blocked = $this->guardAgainstSsrf($url)) {
            return $this->error($blocked);
        }

        try {
            $response = Http::withHeaders([
                'User-Agent' => 'Mozilla/5.0 (compatible; RabiGorkhaliViralTools/1.0)',
                'Accept' => 'text/html,application/xhtml+xml',
            ])->timeout(self::TIMEOUT)->withOptions(['allow_redirects' => ['max' => 5]])->get($url);
        } catch (\Throwable $e) {
            try {
                $response = Http::timeout(self::TIMEOUT)->withOptions(['verify' => false])->get($url);
            } catch (\Throwable $e2) {
                return $this->error('Unable to fetch that website.');
            }
        }

        $html = $response->body();
        if (strlen($html) > self::MAX_HTML_BYTES) {
            $html = substr($html, 0, self::MAX_HTML_BYTES);
        }

        $title = '';
        if (preg_match('/<title[^>]*>(.*?)<\/title>/is', $html, $m)) {
            $title = trim(html_entity_decode(strip_tags($m[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        }

        return [
            'error' => false,
            'html' => $html,
            'final_url' => (string) ($response->effectiveUri() ?? $url),
            'title' => $title,
            'status' => $response->status(),
        ];
    }

    private function visibleText(string $html): string
    {
        $html = preg_replace('/<script\b[^>]*>.*?<\/script>/is', ' ', $html);
        $html = preg_replace('/<style\b[^>]*>.*?<\/style>/is', ' ', $html);
        $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        return trim(preg_replace('/\s+/', ' ', $text) ?? '');
    }

    private function normalizeUrl(string $raw): ?string
    {
        $raw = trim($raw);
        if ($raw === '') {
            return null;
        }
        if (!preg_match('#^https?://#i', $raw)) {
            $raw = 'https://'.$raw;
        }
        $parts = parse_url($raw);
        if (!$parts || empty($parts['host'])) {
            return null;
        }
        $host = strtolower($parts['host']);
        $scheme = strtolower($parts['scheme'] ?? 'https');
        if (!in_array($scheme, ['http', 'https'], true)) {
            return null;
        }
        $path = $parts['path'] ?? '/';
        $query = isset($parts['query']) ? '?'.$parts['query'] : '';

        return $scheme.'://'.$host.($path ?: '/').$query;
    }

    private function guardAgainstSsrf(string $url): ?string
    {
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));
        if ($host === '' || in_array($host, ['localhost', '127.0.0.1', '::1'], true)) {
            return 'Local addresses cannot be analyzed.';
        }
        if (str_ends_with($host, '.local') || str_ends_with($host, '.internal')) {
            return 'Internal hosts are blocked.';
        }
        $ips = filter_var($host, FILTER_VALIDATE_IP) ? [$host] : (@gethostbynamel($host) ?: []);
        foreach ($ips as $ip) {
            if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
                return 'Private/reserved IPs cannot be analyzed.';
            }
        }

        return null;
    }

    private function error(string $message): array
    {
        return ['error' => true, 'message' => $message];
    }
}
