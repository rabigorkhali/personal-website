<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use DOMDocument;
use DOMXPath;

class WebsiteAnalyzerService
{
    private const MAX_HTML_BYTES = 2_000_000;
    private const TIMEOUT_SECONDS = 15;

    /**
     * Analyze a website URL for SEO, mobile, metadata, and structure.
     */
    public function analyze(string $rawUrl): array
    {
        $url = $this->normalizeUrl($rawUrl);

        if (!$url) {
            return $this->error('Please enter a valid domain or URL (e.g. example.com).');
        }

        if ($blocked = $this->guardAgainstSsrf($url)) {
            return $this->error($blocked);
        }

        $started = microtime(true);

        try {
            $response = Http::withHeaders([
                'User-Agent' => 'Mozilla/5.0 (compatible; RabiGorkhaliSEOAnalyzer/1.0; +https://rabigorkhali.com)',
                'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                'Accept-Language' => 'en-US,en;q=0.9',
            ])
                ->timeout(self::TIMEOUT_SECONDS)
                ->withOptions([
                    'allow_redirects' => [
                        'max' => 5,
                        'track_redirects' => true,
                    ],
                    'verify' => true,
                ])
                ->get($url);
        } catch (\Throwable $e) {
            // Retry once without SSL verify for misconfigured certs (still report SSL issue)
            try {
                $response = Http::withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (compatible; RabiGorkhaliSEOAnalyzer/1.0)',
                    'Accept' => 'text/html,application/xhtml+xml',
                ])
                    ->timeout(self::TIMEOUT_SECONDS)
                    ->withOptions(['verify' => false, 'allow_redirects' => ['max' => 5]])
                    ->get($url);
                $sslValid = false;
            } catch (\Throwable $e2) {
                return $this->error('Unable to reach this website. Check the domain and try again.');
            }
        }

        $loadTimeMs = (int) round((microtime(true) - $started) * 1000);
        $sslValid = $sslValid ?? true;
        $finalUrl = (string) ($response->effectiveUri() ?? $url);
        $statusCode = $response->status();
        $html = $response->body();

        if (strlen($html) > self::MAX_HTML_BYTES) {
            $html = substr($html, 0, self::MAX_HTML_BYTES);
        }

        if ($statusCode >= 400 && trim($html) === '') {
            return $this->error("Website returned HTTP {$statusCode}. Unable to analyze.");
        }

        $parsed = $this->parseHtml($html, $finalUrl);
        $checks = $this->buildChecks($parsed, $finalUrl, $statusCode, $loadTimeMs, $sslValid, strlen($html));
        $scores = $this->calculateScores($checks, $parsed, $loadTimeMs, $sslValid, $statusCode);

        return [
            'error' => false,
            'url' => $url,
            'final_url' => $finalUrl,
            'analyzed_at' => now()->toIso8601String(),
            'status_code' => $statusCode,
            'load_time_ms' => $loadTimeMs,
            'ssl' => [
                'valid' => $sslValid,
                'https' => str_starts_with(strtolower($finalUrl), 'https://'),
            ],
            'scores' => $scores,
            'meta' => $parsed['meta'],
            'headings' => $parsed['headings'],
            'mobile' => $parsed['mobile'],
            'technical' => $parsed['technical'],
            'content' => $parsed['content'],
            'social' => $parsed['social'],
            'checks' => $checks,
            'recommendations' => $this->recommendations($checks, $scores),
        ];
    }

    private function normalizeUrl(string $raw): ?string
    {
        $raw = trim($raw);
        $raw = preg_replace('/\s+/', '', $raw);
        if ($raw === '') {
            return null;
        }

        if (!preg_match('#^https?://#i', $raw)) {
            $raw = 'https://' . $raw;
        }

        $parts = parse_url($raw);
        if (!$parts || empty($parts['host'])) {
            return null;
        }

        $host = strtolower($parts['host']);
        if (!preg_match('/^[a-z0-9.-]+\.[a-z]{2,}$/i', $host) && $host !== 'localhost') {
            // Allow IP hosts for public IPs only (validated later)
            if (!filter_var($host, FILTER_VALIDATE_IP)) {
                return null;
            }
        }

        $scheme = strtolower($parts['scheme'] ?? 'https');
        if (!in_array($scheme, ['http', 'https'], true)) {
            return null;
        }

        $path = $parts['path'] ?? '/';
        $query = isset($parts['query']) ? '?' . $parts['query'] : '';

        return $scheme . '://' . $host . ($path ?: '/') . $query;
    }

    private function guardAgainstSsrf(string $url): ?string
    {
        $host = parse_url($url, PHP_URL_HOST);
        if (!$host) {
            return 'Invalid host.';
        }

        $host = strtolower($host);
        if (in_array($host, ['localhost', '127.0.0.1', '::1', '0.0.0.0'], true)) {
            return 'Localhost URLs cannot be analyzed.';
        }

        if (str_ends_with($host, '.local') || str_ends_with($host, '.internal') || str_ends_with($host, '.localhost')) {
            return 'Internal domains cannot be analyzed.';
        }

        $ips = [];
        if (filter_var($host, FILTER_VALIDATE_IP)) {
            $ips[] = $host;
        } else {
            $resolved = @gethostbynamel($host);
            if (is_array($resolved)) {
                $ips = $resolved;
            }
        }

        foreach ($ips as $ip) {
            if ($this->isPrivateIp($ip)) {
                return 'Private or reserved IP addresses cannot be analyzed.';
            }
        }

        return null;
    }

    private function isPrivateIp(string $ip): bool
    {
        return filter_var(
            $ip,
            FILTER_VALIDATE_IP,
            FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
        ) === false;
    }

    private function parseHtml(string $html, string $baseUrl): array
    {
        libxml_use_internal_errors(true);
        $dom = new DOMDocument();
        @$dom->loadHTML('<?xml encoding="UTF-8">' . $html);
        libxml_clear_errors();
        $xpath = new DOMXPath($dom);

        $getMeta = function (string $name) use ($xpath): ?string {
            $nodes = $xpath->query("//meta[translate(@name,'ABCDEFGHIJKLMNOPQRSTUVWXYZ','abcdefghijklmnopqrstuvwxyz')='{$name}']/@content");
            if ($nodes && $nodes->length > 0) {
                return trim($nodes->item(0)->nodeValue);
            }
            return null;
        };

        $getProperty = function (string $prop) use ($xpath): ?string {
            $nodes = $xpath->query("//meta[@property='{$prop}']/@content");
            if ($nodes && $nodes->length > 0) {
                return trim($nodes->item(0)->nodeValue);
            }
            return null;
        };

        $title = '';
        $titleNodes = $xpath->query('//title');
        if ($titleNodes && $titleNodes->length > 0) {
            $title = trim(preg_replace('/\s+/', ' ', $titleNodes->item(0)->textContent));
        }

        $description = $getMeta('description');
        $keywords = $getMeta('keywords');
        $robots = $getMeta('robots');
        $viewport = $getMeta('viewport');
        $canonical = null;
        $canonicalNodes = $xpath->query("//link[translate(@rel,'ABCDEFGHIJKLMNOPQRSTUVWXYZ','abcdefghijklmnopqrstuvwxyz')='canonical']/@href");
        if ($canonicalNodes && $canonicalNodes->length > 0) {
            $canonical = trim($canonicalNodes->item(0)->nodeValue);
        }

        $headings = [];
        for ($i = 1; $i <= 6; $i++) {
            $nodes = $xpath->query("//h{$i}");
            $items = [];
            if ($nodes) {
                foreach ($nodes as $idx => $node) {
                    if ($idx >= 20) {
                        break;
                    }
                    $text = trim(preg_replace('/\s+/', ' ', $node->textContent));
                    if ($text !== '') {
                        $items[] = mb_substr($text, 0, 120);
                    }
                }
            }
            $headings["h{$i}"] = [
                'count' => $nodes ? $nodes->length : 0,
                'samples' => $items,
            ];
        }

        $images = $xpath->query('//img');
        $imageCount = $images ? $images->length : 0;
        $imagesMissingAlt = 0;
        if ($images) {
            foreach ($images as $img) {
                $alt = $img->getAttribute('alt');
                if ($alt === null || trim($alt) === '') {
                    $imagesMissingAlt++;
                }
            }
        }

        $links = $xpath->query('//a[@href]');
        $internal = 0;
        $external = 0;
        $host = parse_url($baseUrl, PHP_URL_HOST);
        if ($links) {
            foreach ($links as $link) {
                $href = trim($link->getAttribute('href'));
                if ($href === '' || str_starts_with($href, '#') || str_starts_with(strtolower($href), 'javascript:') || str_starts_with(strtolower($href), 'mailto:')) {
                    continue;
                }
                if (str_starts_with($href, '/') || str_starts_with($href, './') || ($host && stripos($href, $host) !== false)) {
                    $internal++;
                } elseif (preg_match('#^https?://#i', $href)) {
                    $external++;
                } else {
                    $internal++;
                }
            }
        }

        $bodyText = '';
        $bodyNodes = $xpath->query('//body');
        if ($bodyNodes && $bodyNodes->length > 0) {
            $bodyText = trim(preg_replace('/\s+/', ' ', $bodyNodes->item(0)->textContent));
        }
        $wordCount = str_word_count($bodyText);

        $hasLang = false;
        $htmlNodes = $xpath->query('//html[@lang]');
        if ($htmlNodes && $htmlNodes->length > 0) {
            $hasLang = true;
        }

        $favicon = false;
        $iconNodes = $xpath->query("//link[contains(translate(@rel,'ABCDEFGHIJKLMNOPQRSTUVWXYZ','abcdefghijklmnopqrstuvwxyz'),'icon')]");
        if ($iconNodes && $iconNodes->length > 0) {
            $favicon = true;
        }

        $hasCharset = (bool) $xpath->query('//meta[@charset]')->length
            || (bool) $xpath->query("//meta[translate(@http-equiv,'ABCDEFGHIJKLMNOPQRSTUVWXYZ','abcdefghijklmnopqrstuvwxyz')='content-type']")->length;

        $ogTitle = $getProperty('og:title');
        $ogDesc = $getProperty('og:description');
        $ogImage = $getProperty('og:image');
        $ogUrl = $getProperty('og:url');
        $twitterCard = $getMeta('twitter:card') ?: $getProperty('twitter:card');
        $twitterTitle = $getMeta('twitter:title') ?: $getProperty('twitter:title');

        $hasMediaQueries = (bool) preg_match('/@media\s*[^{]*(max-width|min-width)/i', $html);
        $hasViewport = $viewport !== null && stripos($viewport, 'width') !== false;
        $hasResponsiveFramework = (bool) preg_match('/bootstrap|tailwind|foundation|bulma|materialize/i', $html);

        $schemaTypes = [];
        $scripts = $xpath->query("//script[@type='application/ld+json']");
        if ($scripts) {
            foreach ($scripts as $script) {
                $json = json_decode(trim($script->textContent), true);
                if (is_array($json)) {
                    $type = $json['@type'] ?? ($json[0]['@type'] ?? null);
                    if (is_string($type)) {
                        $schemaTypes[] = $type;
                    } elseif (is_array($type)) {
                        $schemaTypes = array_merge($schemaTypes, $type);
                    }
                }
            }
        }

        return [
            'meta' => [
                'title' => $title,
                'title_length' => mb_strlen($title),
                'description' => $description,
                'description_length' => $description ? mb_strlen($description) : 0,
                'keywords' => $keywords,
                'robots' => $robots,
                'canonical' => $canonical,
                'viewport' => $viewport,
                'charset' => $hasCharset,
                'lang' => $hasLang,
                'favicon' => $favicon,
            ],
            'headings' => $headings,
            'mobile' => [
                'has_viewport' => $hasViewport,
                'viewport_content' => $viewport,
                'has_media_queries' => $hasMediaQueries,
                'has_responsive_framework' => $hasResponsiveFramework,
                'score_hint' => ($hasViewport ? 50 : 0) + ($hasMediaQueries || $hasResponsiveFramework ? 50 : ($hasViewport ? 25 : 0)),
            ],
            'technical' => [
                'has_canonical' => !empty($canonical),
                'has_robots_meta' => !empty($robots),
                'has_favicon' => $favicon,
                'has_charset' => $hasCharset,
                'has_lang' => $hasLang,
                'schema_types' => array_values(array_unique($schemaTypes)),
                'schema_count' => count(array_unique($schemaTypes)),
            ],
            'content' => [
                'word_count' => $wordCount,
                'image_count' => $imageCount,
                'images_missing_alt' => $imagesMissingAlt,
                'internal_links' => $internal,
                'external_links' => $external,
            ],
            'social' => [
                'og_title' => $ogTitle,
                'og_description' => $ogDesc,
                'og_image' => $ogImage,
                'og_url' => $ogUrl,
                'twitter_card' => $twitterCard,
                'twitter_title' => $twitterTitle,
                'has_open_graph' => !empty($ogTitle) || !empty($ogDesc) || !empty($ogImage),
                'has_twitter_cards' => !empty($twitterCard) || !empty($twitterTitle),
            ],
        ];
    }

    private function buildChecks(array $parsed, string $url, int $status, int $loadMs, bool $sslValid, int $htmlSize): array
    {
        $meta = $parsed['meta'];
        $headings = $parsed['headings'];
        $mobile = $parsed['mobile'];
        $content = $parsed['content'];
        $social = $parsed['social'];
        $technical = $parsed['technical'];

        $titleLen = $meta['title_length'];
        $descLen = $meta['description_length'];
        $h1Count = $headings['h1']['count'];

        $checks = [];

        $checks[] = $this->check(
            'https_ssl',
            'HTTPS / SSL',
            str_starts_with(strtolower($url), 'https://') && $sslValid,
            str_starts_with(strtolower($url), 'https://') && $sslValid
                ? 'Site is served over HTTPS with a valid certificate.'
                : (str_starts_with(strtolower($url), 'https://')
                    ? 'HTTPS is used but the SSL certificate may be invalid or misconfigured.'
                    : 'Site is not using HTTPS. Search engines prefer secure sites.'),
            'security'
        );

        $checks[] = $this->check(
            'status_code',
            'HTTP Status',
            $status >= 200 && $status < 400,
            "HTTP status code: {$status}.",
            'technical'
        );

        $checks[] = $this->check(
            'title_tag',
            'Title Tag',
            $titleLen >= 30 && $titleLen <= 60,
            $titleLen === 0
                ? 'Missing title tag.'
                : ($titleLen < 30
                    ? "Title is short ({$titleLen} chars). Aim for 30–60 characters."
                    : ($titleLen > 60
                        ? "Title is long ({$titleLen} chars). Aim for 30–60 characters."
                        : "Title length is optimal ({$titleLen} characters).")),
            'seo',
            $titleLen === 0 ? 'fail' : (($titleLen >= 30 && $titleLen <= 60) ? 'pass' : 'warn')
        );

        $checks[] = $this->check(
            'meta_description',
            'Meta Description',
            $descLen >= 120 && $descLen <= 160,
            $descLen === 0
                ? 'Missing meta description.'
                : ($descLen < 120
                    ? "Description is short ({$descLen} chars). Aim for 120–160."
                    : ($descLen > 160
                        ? "Description is long ({$descLen} chars). Aim for 120–160."
                        : "Description length is good ({$descLen} characters).")),
            'seo',
            $descLen === 0 ? 'fail' : (($descLen >= 120 && $descLen <= 160) ? 'pass' : 'warn')
        );

        $checks[] = $this->check(
            'meta_keywords',
            'Meta Keywords',
            !empty($meta['keywords']),
            !empty($meta['keywords'])
                ? 'Meta keywords present (low SEO impact today, but useful for inventory).'
                : 'No meta keywords found. Optional for modern SEO.',
            'seo',
            !empty($meta['keywords']) ? 'pass' : 'info'
        );

        $checks[] = $this->check(
            'h1_structure',
            'H1 Heading',
            $h1Count === 1,
            $h1Count === 0
                ? 'No H1 found. Every page should have exactly one H1.'
                : ($h1Count === 1
                    ? 'Exactly one H1 heading found.'
                    : "Multiple H1 tags found ({$h1Count}). Prefer a single H1."),
            'content',
            $h1Count === 1 ? 'pass' : ($h1Count === 0 ? 'fail' : 'warn')
        );

        $headingDepth = 0;
        for ($i = 2; $i <= 6; $i++) {
            if ($headings["h{$i}"]['count'] > 0) {
                $headingDepth++;
            }
        }
        $checks[] = $this->check(
            'heading_hierarchy',
            'Heading Hierarchy',
            $h1Count >= 1 && $headingDepth >= 1,
            $h1Count >= 1 && $headingDepth >= 1
                ? 'Heading structure uses multiple levels (good for outline & accessibility).'
                : 'Weak heading hierarchy. Use H2–H6 to structure content under H1.',
            'content'
        );

        $checks[] = $this->check(
            'viewport',
            'Mobile Viewport',
            $mobile['has_viewport'],
            $mobile['has_viewport']
                ? 'Viewport meta tag is present.'
                : 'Missing viewport meta tag — critical for mobile friendliness.',
            'mobile'
        );

        $checks[] = $this->check(
            'responsive',
            'Responsive Design Signals',
            $mobile['has_media_queries'] || $mobile['has_responsive_framework'],
            ($mobile['has_media_queries'] || $mobile['has_responsive_framework'])
                ? 'Responsive CSS / framework signals detected.'
                : 'No clear responsive CSS signals detected in HTML.',
            'mobile',
            ($mobile['has_media_queries'] || $mobile['has_responsive_framework']) ? 'pass' : 'warn'
        );

        $checks[] = $this->check(
            'image_alt',
            'Image Alt Attributes',
            $content['image_count'] === 0 || $content['images_missing_alt'] === 0,
            $content['image_count'] === 0
                ? 'No images found on the page.'
                : ($content['images_missing_alt'] === 0
                    ? "All {$content['image_count']} images have alt attributes."
                    : "{$content['images_missing_alt']} of {$content['image_count']} images are missing alt text."),
            'accessibility',
            ($content['image_count'] === 0 || $content['images_missing_alt'] === 0) ? 'pass' : ($content['images_missing_alt'] > $content['image_count'] / 2 ? 'fail' : 'warn')
        );

        $checks[] = $this->check(
            'canonical',
            'Canonical URL',
            $technical['has_canonical'],
            $technical['has_canonical']
                ? 'Canonical link tag is present.'
                : 'No canonical URL found.',
            'seo',
            $technical['has_canonical'] ? 'pass' : 'warn'
        );

        $checks[] = $this->check(
            'open_graph',
            'Open Graph Tags',
            $social['has_open_graph'],
            $social['has_open_graph']
                ? 'Open Graph tags detected for social sharing.'
                : 'Missing Open Graph tags (og:title, og:description, og:image).',
            'social'
        );

        $checks[] = $this->check(
            'twitter_cards',
            'Twitter Cards',
            $social['has_twitter_cards'],
            $social['has_twitter_cards']
                ? 'Twitter Card meta tags detected.'
                : 'No Twitter Card tags found.',
            'social',
            $social['has_twitter_cards'] ? 'pass' : 'info'
        );

        $checks[] = $this->check(
            'schema',
            'Structured Data',
            $technical['schema_count'] > 0,
            $technical['schema_count'] > 0
                ? 'JSON-LD schema found: ' . implode(', ', $technical['schema_types'])
                : 'No JSON-LD structured data detected.',
            'seo',
            $technical['schema_count'] > 0 ? 'pass' : 'warn'
        );

        $checks[] = $this->check(
            'content_length',
            'Content Length',
            $content['word_count'] >= 300,
            $content['word_count'] < 100
                ? "Very thin content ({$content['word_count']} words)."
                : ($content['word_count'] < 300
                    ? "Light content ({$content['word_count']} words). Aim for 300+."
                    : "Solid content length ({$content['word_count']} words)."),
            'content',
            $content['word_count'] >= 300 ? 'pass' : ($content['word_count'] >= 100 ? 'warn' : 'fail')
        );

        $checks[] = $this->check(
            'page_speed',
            'Load Time',
            $loadMs < 2000,
            $loadMs < 1000
                ? "Fast response ({$loadMs} ms)."
                : ($loadMs < 3000
                    ? "Acceptable response ({$loadMs} ms)."
                    : "Slow response ({$loadMs} ms). Optimize server & assets."),
            'performance',
            $loadMs < 1000 ? 'pass' : ($loadMs < 3000 ? 'warn' : 'fail')
        );

        $checks[] = $this->check(
            'html_lang',
            'HTML Lang Attribute',
            $technical['has_lang'],
            $technical['has_lang']
                ? 'html lang attribute is set.'
                : 'Missing lang attribute on <html>.',
            'accessibility',
            $technical['has_lang'] ? 'pass' : 'warn'
        );

        $checks[] = $this->check(
            'favicon',
            'Favicon',
            $technical['has_favicon'],
            $technical['has_favicon']
                ? 'Favicon is present.'
                : 'No favicon detected.',
            'technical',
            $technical['has_favicon'] ? 'pass' : 'info'
        );

        $sizeKb = (int) round($htmlSize / 1024);
        $checks[] = $this->check(
            'html_size',
            'HTML Document Size',
            $sizeKb < 500,
            "HTML size is approximately {$sizeKb} KB.",
            'performance',
            $sizeKb < 300 ? 'pass' : ($sizeKb < 800 ? 'warn' : 'fail')
        );

        return $checks;
    }

    private function check(string $id, string $label, bool $ok, string $message, string $category, ?string $status = null): array
    {
        return [
            'id' => $id,
            'label' => $label,
            'category' => $category,
            'passed' => $ok,
            'status' => $status ?? ($ok ? 'pass' : 'fail'),
            'message' => $message,
        ];
    }

    private function calculateScores(array $checks, array $parsed, int $loadMs, bool $sslValid, int $status): array
    {
        $weight = [
            'pass' => 100,
            'warn' => 55,
            'info' => 70,
            'fail' => 15,
        ];

        $byCat = [];
        foreach ($checks as $c) {
            $cat = $c['category'];
            $byCat[$cat][] = $weight[$c['status']] ?? 50;
        }

        $categoryScores = [];
        foreach ($byCat as $cat => $vals) {
            $categoryScores[$cat] = (int) round(array_sum($vals) / max(count($vals), 1));
        }

        $seo = (int) round((
            ($categoryScores['seo'] ?? 50) * 0.45 +
            ($categoryScores['content'] ?? 50) * 0.25 +
            ($categoryScores['social'] ?? 50) * 0.15 +
            ($categoryScores['technical'] ?? 50) * 0.15
        ));

        $mobile = (int) round((
            ($categoryScores['mobile'] ?? 40) * 0.7 +
            ($parsed['mobile']['score_hint'] ?? 0) * 0.3
        ));

        $performance = (int) ($categoryScores['performance'] ?? 50);
        $security = (int) ($categoryScores['security'] ?? ($sslValid ? 90 : 30));
        $accessibility = (int) ($categoryScores['accessibility'] ?? 50);

        $overall = (int) round(
            $seo * 0.35 +
            $mobile * 0.2 +
            $performance * 0.15 +
            $security * 0.15 +
            $accessibility * 0.15
        );

        if ($status >= 400) {
            $overall = min($overall, 40);
        }

        $grade = match (true) {
            $overall >= 90 => 'A+',
            $overall >= 80 => 'A',
            $overall >= 70 => 'B',
            $overall >= 60 => 'C',
            $overall >= 50 => 'D',
            default => 'F',
        };

        return [
            'overall' => max(0, min(100, $overall)),
            'grade' => $grade,
            'seo' => max(0, min(100, $seo)),
            'mobile' => max(0, min(100, $mobile)),
            'performance' => max(0, min(100, $performance)),
            'security' => max(0, min(100, $security)),
            'accessibility' => max(0, min(100, $accessibility)),
            'categories' => $categoryScores,
        ];
    }

    private function recommendations(array $checks, array $scores): array
    {
        $recs = [];
        foreach ($checks as $c) {
            if (in_array($c['status'], ['fail', 'warn'], true)) {
                $recs[] = [
                    'priority' => $c['status'] === 'fail' ? 'high' : 'medium',
                    'title' => $c['label'],
                    'detail' => $c['message'],
                    'category' => $c['category'],
                ];
            }
        }

        usort($recs, fn ($a, $b) => ($a['priority'] === 'high' ? 0 : 1) <=> ($b['priority'] === 'high' ? 0 : 1));

        return array_slice($recs, 0, 12);
    }

    private function error(string $message): array
    {
        return [
            'error' => true,
            'message' => $message,
        ];
    }
}
