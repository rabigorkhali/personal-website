<?php

namespace App\Services;

use App\Models\FloodCountryStat;
use App\Models\FloodCrawlLog;
use App\Models\FloodDamageEstimate;
use App\Models\FloodReliefFundStat;
use App\Models\FloodHelpline;
use App\Models\FloodMapArea;
use App\Models\FloodNews;
use App\Models\FloodPerson;
use App\Models\FloodPmUpdate;
use App\Models\FloodStat;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class FloodCrawlService
{
    public function crawl(): array
    {
        $results = [];
        foreach (config('flood.rss_sources', []) as $source) {
            $results[] = $this->crawlRss($source);
        }
        $this->recomputeStats();
        $this->ensureHelplines();
        $this->syncPublishedPeople();
        $this->syncPmUpdates();
        $this->syncMapAreas();
        $this->syncCountryStats();
        $this->syncDamageEstimates();
        $this->syncReliefFundStats();

        return $results;
    }

    public function ensureHelplines(): void
    {
        foreach (config('flood.default_helplines', []) as $row) {
            $existing = FloodHelpline::query()->where('name', $row['name'])->first();
            if (! $existing && ! empty($row['phone'])) {
                $existing = FloodHelpline::query()->where('phone', $row['phone'])->first();
            }
            if ($existing) {
                $existing->fill($row)->save();
            } else {
                FloodHelpline::create($row);
            }
        }
    }

    public function syncPublishedPeople(): int
    {
        $count = 0;
        foreach (config('flood.published_people', []) as $row) {
            FloodPerson::updateOrCreate(
                ['status' => $row['status'], 'name' => $row['name']],
                [
                    'age' => $row['age'] ?? null,
                    'gender' => $row['gender'] ?? null,
                    'address' => $row['address'] ?? null,
                    'district' => $row['district'] ?? null,
                    'hospital' => $row['hospital'] ?? null,
                    'injury_detail' => $row['injury_detail'] ?? null,
                    'notes' => $row['notes'] ?? null,
                    'source_name' => $row['source_name'] ?? null,
                    'source_url' => $row['source_url'] ?? null,
                    'reported_at' => now(),
                    'is_identified' => $row['is_identified'] ?? true,
                ]
            );
            $count++;
        }

        return $count;
    }

    public function syncPmUpdates(): int
    {
        $seeded = 0;
        foreach (config('flood.pm_updates.items', []) as $item) {
            $fingerprint = hash('sha256', 'manual|'.Str::lower($item['title'] ?? ''));
            FloodPmUpdate::updateOrCreate(
                ['fingerprint' => $fingerprint],
                [
                    'title' => Str::limit($item['title'] ?? 'PM update', 250, ''),
                    'body' => $item['body'] ?? null,
                    'source_name' => $item['source'] ?? null,
                    'source_url' => $item['source_url'] ?? null,
                    'happened_at' => $this->parsePmDate($item['date'] ?? null, $item['time'] ?? null),
                    'is_manual' => true,
                ]
            );
            $seeded++;
        }

        $keywords = array_map(fn ($k) => Str::lower($k), config('flood.pm_keywords', []));
        $news = FloodNews::query()
            ->where('is_flood_related', true)
            ->where('published_at', '>=', now()->subDays(7))
            ->orderByDesc('published_at')
            ->limit(120)
            ->get();

        $fromNews = 0;
        foreach ($news as $item) {
            $hay = Str::lower(($item->title ?? '').' '.($item->summary ?? ''));
            $matched = false;
            foreach ($keywords as $kw) {
                if ($kw !== '' && Str::contains($hay, $kw)) {
                    $matched = true;
                    break;
                }
            }
            if (! $matched) {
                continue;
            }
            $fingerprint = hash('sha256', 'news|'.Str::lower(Str::limit($item->url, 500, '')));
            $body = $item->summary
                ? Str::limit(strip_tags($item->summary), 500, '')
                : 'Auto-captured from live news about the Prime Minister’s flood response.';
            FloodPmUpdate::updateOrCreate(
                ['fingerprint' => $fingerprint],
                [
                    'title' => Str::limit($item->title, 250, ''),
                    'body' => $body,
                    'source_name' => $item->source_name,
                    'source_url' => $item->url,
                    'happened_at' => $item->published_at ?? now(),
                    'is_manual' => false,
                ]
            );
            $fromNews++;
        }

        FloodPmUpdate::query()->where('happened_at', '<', now()->subDays(21))->where('is_manual', false)->delete();

        return $seeded + $fromNews;
    }

    public function syncMapAreas(): int
    {
        $rank = ['medium' => 1, 'high' => 2, 'critical' => 3];
        $news = FloodNews::query()
            ->where('is_flood_related', true)
            ->where('published_at', '>=', now()->subDays(5))
            ->orderByDesc('published_at')
            ->limit(150)
            ->get();

        $count = 0;
        foreach (config('flood.map_areas', []) as $area) {
            $slug = $area['slug'] ?? Str::slug($area['name']);
            $aliases = array_map(fn ($a) => Str::lower($a), $area['aliases'] ?? [Str::lower($area['name'])]);
            $mentions = 0;
            $lastAt = null;
            foreach ($news as $item) {
                $hay = Str::lower(($item->title ?? '').' '.($item->summary ?? ''));
                foreach ($aliases as $alias) {
                    if ($alias !== '' && Str::contains($hay, $alias)) {
                        $mentions++;
                        $at = $item->published_at;
                        if ($at && ($lastAt === null || $at->gt($lastAt))) {
                            $lastAt = $at;
                        }
                        break;
                    }
                }
            }

            $severity = $area['severity'] ?? 'medium';
            if ($mentions >= 8) {
                $severity = $this->maxSeverity($severity, 'critical', $rank);
            } elseif ($mentions >= 3) {
                $severity = $this->maxSeverity($severity, 'high', $rank);
            } elseif ($mentions >= 1 && ($rank[$severity] ?? 1) < 2) {
                $severity = 'high';
            }

            $note = $area['note'] ?? null;
            if ($mentions > 0) {
                $note = trim(($note ? $note.' ' : '').'(Mentioned in '.$mentions.' recent flood news item'.($mentions === 1 ? '' : 's').'.)');
            }

            FloodMapArea::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $area['name'],
                    'district' => $area['district'] ?? null,
                    'lat' => $area['lat'],
                    'lng' => $area['lng'],
                    'severity' => $severity,
                    'note' => $note,
                    'mention_count' => $mentions,
                    'last_mentioned_at' => $lastAt,
                    'is_active' => true,
                ]
            );
            $count++;
        }

        return $count;
    }

    public function syncCountryStats(): int
    {
        $definitions = collect(config('flood.country_definitions', []))->keyBy('slug');
        $aggregated = [];

        foreach (config('flood.country_stats_baseline', []) as $row) {
            $slug = $row['slug'] ?? null;
            if (! $slug || ! $definitions->has($slug)) {
                continue;
            }
            $this->mergeCountryStat($aggregated, $slug, [
                'missing' => (int) ($row['missing'] ?? 0),
                'deaths' => (int) ($row['deaths'] ?? 0),
                'source_name' => $row['source_name'] ?? null,
                'source_url' => $row['source_url'] ?? null,
                'reported_at' => isset($row['reported_at']) ? Carbon::parse($row['reported_at']) : now(),
            ]);
        }

        $news = FloodNews::query()
            ->where('is_flood_related', true)
            ->where('published_at', '>=', now()->subDays(7))
            ->orderByDesc('published_at')
            ->limit(150)
            ->get();

        foreach ($news as $item) {
            $extracted = $this->extractCountryStats(($item->title ?? '').' '.($item->summary ?? ''));
            foreach ($extracted as $slug => $stats) {
                if (! $definitions->has($slug)) {
                    continue;
                }
                $this->mergeCountryStat($aggregated, $slug, [
                    'missing' => (int) ($stats['missing'] ?? 0),
                    'deaths' => (int) ($stats['deaths'] ?? 0),
                    'source_name' => $item->source_name,
                    'source_url' => $item->url,
                    'reported_at' => $item->published_at ?? now(),
                ]);
            }
        }

        $activeSlugs = [];
        $count = 0;
        foreach ($aggregated as $slug => $stats) {
            if (($stats['missing'] ?? 0) < 1 && ($stats['deaths'] ?? 0) < 1) {
                continue;
            }
            $def = $definitions->get($slug);
            FloodCountryStat::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $def['name'] ?? Str::title(str_replace('_', ' ', $slug)),
                    'country_code' => $def['code'] ?? null,
                    'missing' => (int) $stats['missing'],
                    'deaths' => (int) $stats['deaths'],
                    'source_name' => $stats['source_name'],
                    'source_url' => $stats['source_url'],
                    'reported_at' => $stats['reported_at'],
                    'is_active' => true,
                ]
            );
            $activeSlugs[] = $slug;
            $count++;
        }

        if ($activeSlugs !== []) {
            FloodCountryStat::query()->whereNotIn('slug', $activeSlugs)->update(['is_active' => false]);
        }

        return $count;
    }

    protected function mergeCountryStat(array &$aggregated, string $slug, array $incoming): void
    {
        $current = $aggregated[$slug] ?? ['missing' => 0, 'deaths' => 0, 'source_name' => null, 'source_url' => null, 'reported_at' => null];

        if (($incoming['missing'] ?? 0) >= ($current['missing'] ?? 0)) {
            if (($incoming['missing'] ?? 0) > ($current['missing'] ?? 0)) {
                $current['missing'] = (int) $incoming['missing'];
                $current['source_name'] = $incoming['source_name'] ?? $current['source_name'];
                $current['source_url'] = $incoming['source_url'] ?? $current['source_url'];
                $current['reported_at'] = $incoming['reported_at'] ?? $current['reported_at'];
            } elseif (($incoming['missing'] ?? 0) === ($current['missing'] ?? 0) && $incoming['reported_at'] && (! $current['reported_at'] || $incoming['reported_at']->gt($current['reported_at']))) {
                $current['source_name'] = $incoming['source_name'] ?? $current['source_name'];
                $current['source_url'] = $incoming['source_url'] ?? $current['source_url'];
                $current['reported_at'] = $incoming['reported_at'];
            }
        }

        if (($incoming['deaths'] ?? 0) >= ($current['deaths'] ?? 0)) {
            if (($incoming['deaths'] ?? 0) > ($current['deaths'] ?? 0)) {
                $current['deaths'] = (int) $incoming['deaths'];
            }
        }

        $aggregated[$slug] = $current;
    }

    public function extractCountryStats(string $text): array
    {
        $normalized = Str::lower(html_entity_decode($text));
        $normalized = strtr($normalized, [
            '०' => '0', '१' => '1', '२' => '2', '३' => '3', '४' => '4',
            '५' => '5', '६' => '6', '७' => '7', '८' => '8', '९' => '9',
        ]);
        $normalized = preg_replace('/\s+/u', ' ', $normalized) ?? $normalized;

        $results = [];
        foreach (config('flood.country_definitions', []) as $def) {
            $slug = $def['slug'] ?? null;
            if (! $slug) {
                continue;
            }
            $aliases = array_filter($def['aliases'] ?? [], fn ($a) => $a !== '');
            if ($aliases === []) {
                continue;
            }
            $aliasPattern = implode('|', array_map(fn ($a) => preg_quote($a, '/'), $aliases));

            $missingPatterns = [
                '/(?:nearly|around|about|at least|over|up to|some)?\s*(\d{1,4})\s+(?:'.$aliasPattern.')\s*(?:nationals?|citizens?|tourists?)?\s*(?:remain(?:ing)?\s+)?(?:missing|unaccounted(?:\s+for)?|uncontactable|out of contact)/i',
                '/(\d{1,4})\s+(?:'.$aliasPattern.')\s*(?:nationals?|citizens?|tourists?)?\s*(?:were\s+)?(?:reported\s+)?(?:missing|unaccounted|uncontactable)/i',
                '/(\d{1,4})\s+(?:'.$aliasPattern.')\s*(?:nationals?|citizens?|tourists?)?\s*(?:are|were)\s+(?:still\s+)?(?:missing|unaccounted|uncontactable)/i',
                '/(\d{1,4})\s+of\s+(?:those\s+)?(?:missing|unaccounted)[^.\n]{0,40}(?:'.$aliasPattern.')/i',
                '/(?:'.$aliasPattern.')\s*(?:nationals?|citizens?|tourists?)?\s*[:-]?\s*(\d{1,4})\b/i',
            ];

            $deathPatterns = [
                '/(\d{1,4})\s+(?:'.$aliasPattern.')\s*(?:nationals?|citizens?|tourists?)?\s*(?:have been\s+)?(?:killed|dead|deceased|died)/i',
                '/(\d{1,4})\s+(?:'.$aliasPattern.')\s*(?:bodies?|deaths?|fatalities)/i',
                '/(\d{1,4})\s+(?:'.$aliasPattern.')\s*(?:nationals?|citizens?)?\s*(?:confirmed\s+)?(?:killed|dead)/i',
            ];

            $missing = $this->bestStatMatch($normalized, $missingPatterns);
            $deaths = $this->bestStatMatch($normalized, $deathPatterns);

            if ($missing !== null || $deaths !== null) {
                $results[$slug] = [
                    'missing' => $missing ?? 0,
                    'deaths' => $deaths ?? 0,
                ];
            }
        }

        return $results;
    }

    protected function bestStatMatch(string $normalized, array $patterns): ?int
    {
        $best = null;
        foreach ($patterns as $pattern) {
            if (! preg_match_all($pattern, $normalized, $matches, PREG_OFFSET_CAPTURE)) {
                continue;
            }
            foreach ($matches[1] as $match) {
                $n = (int) $match[0];
                $offset = $match[1];
                if ($n < 1 || $n > 5000) {
                    continue;
                }
                $window = substr($normalized, max(0, $offset - 12), 24);
                if (preg_match('/\b(?:jan|feb|mar|apr|may|jun|jul|aug|sep|oct|nov|dec)[a-z]*\s*'.$n.'\b/', $window)) {
                    continue;
                }
                if (preg_match('/\b'.$n.'\s*भदौ\b/u', $window)) {
                    continue;
                }
                $best = $best === null ? $n : max($best, $n);
            }
        }

        return $best;
    }

    public function syncDamageEstimates(): int
    {
        $categories = collect(config('flood.damage_categories', []))->keyBy('slug');
        $aggregated = [];
        $rate = (float) config('flood.usd_npr_rate', 133.50);

        foreach (config('flood.damage_baseline', []) as $row) {
            $slug = $row['slug'] ?? null;
            if (! $slug || ! $categories->has($slug)) {
                continue;
            }
            $this->mergeDamageEstimate($aggregated, $slug, [
                'label' => $row['label'] ?? $categories->get($slug)['label'] ?? Str::title(str_replace('_', ' ', $slug)),
                'amount_npr' => (int) ($row['amount_npr'] ?? 0),
                'details' => $row['details'] ?? null,
                'source_name' => $row['source_name'] ?? null,
                'source_url' => $row['source_url'] ?? null,
                'reported_at' => isset($row['reported_at']) ? Carbon::parse($row['reported_at']) : now(),
            ]);
        }

        $news = FloodNews::query()
            ->where('is_flood_related', true)
            ->where('published_at', '>=', now()->subDays(7))
            ->orderByDesc('published_at')
            ->limit(150)
            ->get();

        foreach ($news as $item) {
            $extracted = $this->extractDamageEstimates(($item->title ?? '').' '.($item->summary ?? ''));
            foreach ($extracted as $slug => $stats) {
                if (! $categories->has($slug)) {
                    continue;
                }
                $this->mergeDamageEstimate($aggregated, $slug, [
                    'label' => $categories->get($slug)['label'] ?? Str::title(str_replace('_', ' ', $slug)),
                    'amount_npr' => (int) ($stats['amount_npr'] ?? 0),
                    'details' => $stats['details'] ?? null,
                    'source_name' => $item->source_name,
                    'source_url' => $item->url,
                    'reported_at' => $item->published_at ?? now(),
                ]);
            }
        }

        $activeSlugs = [];
        $count = 0;
        foreach ($aggregated as $slug => $stats) {
            if (($stats['amount_npr'] ?? 0) < 1) {
                continue;
            }
            $amountUsd = $rate > 0 ? (int) round($stats['amount_npr'] / $rate) : null;
            FloodDamageEstimate::updateOrCreate(
                ['slug' => $slug],
                [
                    'label' => $stats['label'],
                    'amount_npr' => (int) $stats['amount_npr'],
                    'amount_usd' => $amountUsd,
                    'details' => $stats['details'],
                    'source_name' => $stats['source_name'],
                    'source_url' => $stats['source_url'],
                    'reported_at' => $stats['reported_at'],
                    'is_active' => true,
                ]
            );
            $activeSlugs[] = $slug;
            $count++;
        }

        if ($activeSlugs !== []) {
            FloodDamageEstimate::query()->whereNotIn('slug', $activeSlugs)->update(['is_active' => false]);
        }

        return $count;
    }

    protected function mergeDamageEstimate(array &$aggregated, string $slug, array $incoming): void
    {
        $current = $aggregated[$slug] ?? [
            'label' => $incoming['label'] ?? $slug,
            'amount_npr' => 0,
            'details' => null,
            'source_name' => null,
            'source_url' => null,
            'reported_at' => null,
        ];

        if (($incoming['amount_npr'] ?? 0) > ($current['amount_npr'] ?? 0)) {
            $current['amount_npr'] = (int) $incoming['amount_npr'];
            $current['source_name'] = $incoming['source_name'] ?? $current['source_name'];
            $current['source_url'] = $incoming['source_url'] ?? $current['source_url'];
            $current['reported_at'] = $incoming['reported_at'] ?? $current['reported_at'];
            if (! empty($incoming['details'])) {
                $current['details'] = $incoming['details'];
            }
        } elseif (($incoming['amount_npr'] ?? 0) === ($current['amount_npr'] ?? 0)
            && $incoming['reported_at']
            && (! $current['reported_at'] || $incoming['reported_at']->gt($current['reported_at']))) {
            $current['source_name'] = $incoming['source_name'] ?? $current['source_name'];
            $current['source_url'] = $incoming['source_url'] ?? $current['source_url'];
            $current['reported_at'] = $incoming['reported_at'];
        }

        if (! empty($incoming['label'])) {
            $current['label'] = $incoming['label'];
        }

        $aggregated[$slug] = $current;
    }

    public function extractDamageEstimates(string $text): array
    {
        $normalized = Str::lower(html_entity_decode($text));
        $normalized = strtr($normalized, [
            '०' => '0', '१' => '1', '२' => '2', '३' => '3', '४' => '4',
            '५' => '5', '६' => '6', '७' => '7', '८' => '8', '९' => '9',
        ]);
        $normalized = preg_replace('/\s+/u', ' ', $normalized) ?? $normalized;

        if (! Str::contains($normalized, ['damage', 'loss', 'billion', 'crore', 'arba', 'kharba', 'rupees', 'infrastructure', 'destroyed', 'swept'])) {
            return [];
        }

        $matches = [];
        $patterns = [
            ['re' => '/(?:over|more than|exceeding|surpassing|at least|around|about|nearly|estimated at|estimate of|initial estimate of?)\s*(?:rs\.?|npr)?\s*(\d+(?:\.\d+)?)\s*(kharba|kharb|billion|bn|arba|arab|crore|cr|trillion|tn)\b/i', 'num' => 1, 'unit' => 2],
            ['re' => '/(?:rs\.?|npr)\s*(\d+(?:\.\d+)?)\s*(kharba|kharb|billion|bn|arba|arab|crore|cr|trillion|tn)\b/i', 'num' => 1, 'unit' => 2],
            ['re' => '/(\d+(?:\.\d+)?)\s*(kharba|kharb|billion|bn|arba|arab|crore|cr|trillion|tn)\s*(?:npr|rupees|rs\.?)\b/i', 'num' => 1, 'unit' => 2],
            ['re' => '/(\d+(?:\.\d+)?)\s*(billion|bn)\s*(?:usd|us dollars?|\$)\b/i', 'num' => 1, 'unit' => 2, 'currency' => 'usd'],
            ['re' => '/\$\s*(\d+(?:\.\d+)?)\s*(billion|bn|million|mn)\b/i', 'num' => 1, 'unit' => 2, 'currency' => 'usd'],
        ];

        foreach ($patterns as $pattern) {
            if (! preg_match_all($pattern['re'], $normalized, $found, PREG_OFFSET_CAPTURE)) {
                continue;
            }
            foreach ($found[$pattern['num']] as $i => $numMatch) {
                $num = (float) $numMatch[0];
                $offset = $numMatch[1];
                $unit = Str::lower($found[$pattern['unit']][$i][0] ?? 'billion');
                $currency = $pattern['currency'] ?? 'npr';
                $amountNpr = $currency === 'usd'
                    ? $this->convertUsdToNpr($num, $unit)
                    : $this->convertToNpr($num, $unit);
                if ($amountNpr === null || $amountNpr < 1_000_000) {
                    continue;
                }
                if ($amountNpr > 500_000_000_000) {
                    continue;
                }
                $context = substr($normalized, max(0, $offset - 80), 180);
                // Reject stock-market / unrelated finance hits (e.g. NEPSE “hydropower” market value).
                if (Str::contains($context, ['nepse', 'market value', 'index slips', 'stock market', 'share price', 'trading and weak'])) {
                    continue;
                }
                $slug = $this->classifyDamageCategory($context);
                if (! isset($matches[$slug]) || $amountNpr > $matches[$slug]['amount_npr']) {
                    $matches[$slug] = [
                        'amount_npr' => $amountNpr,
                        'details' => Str::limit(trim($context), 200, '…'),
                    ];
                }
            }
        }

        return $matches;
    }

    protected function convertToNpr(float $num, string $unit): ?int
    {
        return match (true) {
            in_array($unit, ['kharba', 'kharb'], true) => (int) round($num * 100_000_000_000),
            in_array($unit, ['billion', 'bn', 'arba', 'arab'], true) => (int) round($num * 1_000_000_000),
            in_array($unit, ['crore', 'cr'], true) => (int) round($num * 10_000_000),
            in_array($unit, ['trillion', 'tn'], true) => ($num <= 1 ? (int) round($num * 1_000_000_000_000) : null),
            default => null,
        };
    }

    protected function convertUsdToNpr(float $num, string $unit): ?int
    {
        $rate = (float) config('flood.usd_npr_rate', 133.50);
        $usd = match (true) {
            in_array($unit, ['billion', 'bn'], true) => $num * 1_000_000_000,
            in_array($unit, ['million', 'mn'], true) => $num * 1_000_000,
            default => null,
        };

        return $usd !== null ? (int) round($usd * $rate) : null;
    }

    protected function classifyDamageCategory(string $context): string
    {
        $categories = config('flood.damage_categories', []);
        foreach ($categories as $cat) {
            foreach ($cat['keywords'] ?? [] as $kw) {
                if ($kw !== '' && Str::contains($context, Str::lower($kw))) {
                    return $cat['slug'];
                }
            }
        }

        return 'total_infrastructure';
    }

    public function syncReliefFundStats(): int
    {
        $metrics = collect(config('flood.relief_fund_metrics', []))->keyBy('slug');
        $aggregated = [];
        $rate = (float) config('flood.usd_npr_rate', 133.50);

        foreach (config('flood.relief_fund_metrics', []) as $row) {
            $slug = $row['slug'] ?? null;
            if (! $slug) {
                continue;
            }
            $this->mergeReliefFundStat($aggregated, $slug, [
                'label' => $row['label'] ?? $slug,
                'amount_npr' => (int) ($row['amount_npr'] ?? 0),
                'period_note' => $row['period_note'] ?? null,
                'details' => $row['details'] ?? null,
                'source_name' => $row['source_name'] ?? null,
                'source_url' => $row['source_url'] ?? null,
                'reported_at' => isset($row['reported_at']) ? Carbon::parse($row['reported_at']) : now(),
                'sort_order' => (int) ($row['sort_order'] ?? 99),
            ]);
        }

        $news = FloodNews::query()
            ->where('is_flood_related', true)
            ->where('published_at', '>=', now()->subDays(7))
            ->orderByDesc('published_at')
            ->limit(150)
            ->get();

        foreach ($news as $item) {
            $extracted = $this->extractReliefFundStats(($item->title ?? '').' '.($item->summary ?? ''));
            foreach ($extracted as $slug => $stats) {
                if (! $metrics->has($slug)) {
                    continue;
                }
                $base = $metrics->get($slug);
                $this->mergeReliefFundStat($aggregated, $slug, [
                    'label' => $base['label'] ?? $slug,
                    'amount_npr' => (int) ($stats['amount_npr'] ?? 0),
                    'period_note' => $stats['period_note'] ?? ($base['period_note'] ?? null),
                    'details' => $stats['details'] ?? null,
                    'source_name' => $item->source_name,
                    'source_url' => $item->url,
                    'reported_at' => $item->published_at ?? now(),
                    'sort_order' => (int) ($base['sort_order'] ?? 99),
                ]);
            }
        }

        $activeSlugs = [];
        $count = 0;
        foreach ($aggregated as $slug => $stats) {
            if (($stats['amount_npr'] ?? 0) < 1) {
                continue;
            }
            $amountUsd = $rate > 0 ? (int) round($stats['amount_npr'] / $rate) : null;
            FloodReliefFundStat::updateOrCreate(
                ['slug' => $slug],
                [
                    'label' => $stats['label'],
                    'amount_npr' => (int) $stats['amount_npr'],
                    'amount_usd' => $amountUsd,
                    'period_note' => $stats['period_note'],
                    'details' => $stats['details'],
                    'source_name' => $stats['source_name'],
                    'source_url' => $stats['source_url'],
                    'reported_at' => $stats['reported_at'],
                    'sort_order' => (int) ($stats['sort_order'] ?? 99),
                    'is_active' => true,
                ]
            );
            $activeSlugs[] = $slug;
            $count++;
        }

        if ($activeSlugs !== []) {
            FloodReliefFundStat::query()->whereNotIn('slug', $activeSlugs)->update(['is_active' => false]);
        }

        return $count;
    }

    protected function mergeReliefFundStat(array &$aggregated, string $slug, array $incoming): void
    {
        $current = $aggregated[$slug] ?? [
            'label' => $incoming['label'] ?? $slug,
            'amount_npr' => 0,
            'period_note' => null,
            'details' => null,
            'source_name' => null,
            'source_url' => null,
            'reported_at' => null,
            'sort_order' => 99,
        ];

        if (($incoming['amount_npr'] ?? 0) >= ($current['amount_npr'] ?? 0)) {
            if (($incoming['amount_npr'] ?? 0) > ($current['amount_npr'] ?? 0)) {
                $current['amount_npr'] = (int) $incoming['amount_npr'];
                $current['source_name'] = $incoming['source_name'] ?? $current['source_name'];
                $current['source_url'] = $incoming['source_url'] ?? $current['source_url'];
                $current['reported_at'] = $incoming['reported_at'] ?? $current['reported_at'];
                if (! empty($incoming['details'])) {
                    $current['details'] = $incoming['details'];
                }
                if (! empty($incoming['period_note'])) {
                    $current['period_note'] = $incoming['period_note'];
                }
            } elseif ($incoming['reported_at'] && (! $current['reported_at'] || $incoming['reported_at']->gt($current['reported_at']))) {
                $current['source_name'] = $incoming['source_name'] ?? $current['source_name'];
                $current['source_url'] = $incoming['source_url'] ?? $current['source_url'];
                $current['reported_at'] = $incoming['reported_at'];
            }
        }

        if (! empty($incoming['label'])) {
            $current['label'] = $incoming['label'];
        }
        if (isset($incoming['sort_order'])) {
            $current['sort_order'] = (int) $incoming['sort_order'];
        }

        $aggregated[$slug] = $current;
    }

    public function extractReliefFundStats(string $text): array
    {
        $normalized = Str::lower(html_entity_decode($text));
        $normalized = strtr($normalized, [
            '०' => '0', '१' => '1', '२' => '2', '३' => '3', '४' => '4',
            '५' => '5', '६' => '6', '७' => '7', '८' => '8', '९' => '9',
        ]);
        $normalized = preg_replace('/\s+/u', ' ', $normalized) ?? $normalized;

        if (! Str::contains($normalized, ['relief fund', 'disaster relief', 'disaster fund', 'prime minister', 'pm\'s', 'pms', 'उद्धार कोष', 'दैवी'])) {
            return [];
        }

        $results = [];
        $patterns = [
            '/fund(?:\'s|s)?\s+balance\s+(?:has\s+)?(?:reached|is|stood\s+at)\s*(?:rs\.?|npr)?\s*(\d+(?:\.\d+)?)\s*(kharba|kharb|billion|bn|arba|arab|crore|cr|million|mn)\b/i',
            '/(?:balance|reached)\s*(?:rs\.?|npr)?\s*(\d+(?:\.\d+)?)\s*(kharba|kharb|billion|bn|arba|arab|crore|cr|million|mn)\b[^.\n]{0,60}(?:relief fund|disaster fund|disaster relief)/i',
            '/(?:more than|over|nearly|about|rs\.?|npr)?\s*(\d+(?:\.\d+)?)\s*(kharba|kharb|billion|bn|arba|arab|crore|cr|million|mn)\s+(?:has been\s+)?(?:collected|raised|deposited|received)[^.\n]{0,100}(?:prime minister|pm|disaster relief|natural disaster|relief fund)/i',
            '/(\d+(?:\.\d+)?)\s*(kharba|kharb|billion|bn|arba|arab|crore|cr|million|mn)\s+(?:raised|collected)[^.\n]{0,80}(?:prime minister|pm\'s|disaster relief|relief fund)/i',
            '/(\d+(?:\.\d+)?)\s*(kharba|kharb|billion|bn|arba|arab|crore|cr|million|mn)\s+(?:raised|collected)\s+for\s+(?:the\s+)?pm/i',
        ];

        foreach ($patterns as $pattern) {
            if (! preg_match_all($pattern, $normalized, $found, PREG_OFFSET_CAPTURE)) {
                continue;
            }
            foreach ($found[1] as $i => $numMatch) {
                $num = (float) $numMatch[0];
                $offset = $numMatch[1];
                $unit = Str::lower($found[2][$i][0] ?? 'billion');
                $amountNpr = $this->convertMoneyToNpr($num, $unit);
                if ($amountNpr === null || $amountNpr < 100_000) {
                    continue;
                }
                $context = substr($normalized, max(0, $offset - 90), 200);
                $slug = $this->classifyReliefFundMetric($context);
                if (! isset($results[$slug]) || $amountNpr > $results[$slug]['amount_npr']) {
                    $results[$slug] = [
                        'amount_npr' => $amountNpr,
                        'period_note' => $this->extractReliefFundPeriod($context),
                        'details' => Str::limit(trim($context), 200, '…'),
                    ];
                }
            }
        }

        return $results;
    }

    protected function convertMoneyToNpr(float $num, string $unit): ?int
    {
        return match (true) {
            in_array($unit, ['kharba', 'kharb'], true) => (int) round($num * 100_000_000_000),
            in_array($unit, ['billion', 'bn', 'arba', 'arab'], true) => (int) round($num * 1_000_000_000),
            in_array($unit, ['crore', 'cr'], true) => (int) round($num * 10_000_000),
            in_array($unit, ['million', 'mn'], true) => (int) round($num * 1_000_000),
            in_array($unit, ['lakh', 'lac'], true) => (int) round($num * 100_000),
            default => null,
        };
    }

    protected function classifyReliefFundMetric(string $context): string
    {
        if (Str::contains($context, ['balance', 'reached', 'up from', 'previously'])) {
            return 'fund_balance';
        }
        if (Str::contains($context, ['six hour', '6 hour', '6-hour', 'first six', 'private sector'])) {
            return 'private_sector_burst';
        }
        if (Str::contains($context, ['36 hour', '36-hour', 'thirty-six', '36 hours'])) {
            return 'flood_contributions';
        }

        return 'flood_contributions';
    }

    protected function extractReliefFundPeriod(string $context): ?string
    {
        if (preg_match('/(\d+)\s*-?\s*hour/', $context, $m)) {
            return $m[1].' hours';
        }

        return null;
    }

    protected function maxSeverity(string $a, string $b, array $rank): string
    {
        return ($rank[$a] ?? 0) >= ($rank[$b] ?? 0) ? $a : $b;
    }

    protected function parsePmDate(?string $date, ?string $time = null): Carbon
    {
        if (! $date) {
            return now();
        }
        try {
            $lowerTime = Str::lower((string) $time);
            $useTime = $time && ! Str::contains($lowerTime, ['update', 'day', 'meeting', 'cash', 'safety', 'support', 'medical', 'public', 'emergency', 'immediate']);
            $parsed = Carbon::parse($date.($useTime ? ' '.$time : ' 12:00'), 'Asia/Kathmandu');
        } catch (\Throwable) {
            $parsed = now();
        }

        return $parsed;
    }

    protected function crawlRss(array $source): array
    {
        $started = microtime(true);
        $name = $source['name'];
        try {
            $response = Http::timeout(25)
                ->withHeaders([
                    'User-Agent' => 'FloodNepalTracker/1.0 (+https://flood-nepal.rabigorkhali.com.np)',
                    'Accept' => 'application/rss+xml, application/xml, text/xml, */*',
                ])
                ->get($source['url']);
            if (! $response->successful()) {
                return $this->logResult($name, 'error', 0, 'HTTP '.$response->status(), $started);
            }
            $xml = @simplexml_load_string($response->body(), 'SimpleXMLElement', LIBXML_NOCDATA);
            if ($xml === false) {
                return $this->logResult($name, 'error', 0, 'Invalid XML/RSS', $started);
            }
            $items = [];
            if (isset($xml->channel->item)) {
                foreach ($xml->channel->item as $item) {
                    $items[] = $item;
                }
            } elseif (isset($xml->entry)) {
                foreach ($xml->entry as $entry) {
                    $items[] = $entry;
                }
            }
            $saved = 0;
            foreach (array_slice($items, 0, 40) as $item) {
                if ($this->upsertRssItem($item, $name)) {
                    $saved++;
                }
            }

            return $this->logResult($name, 'ok', $saved, "Parsed {$saved} flood-related items", $started);
        } catch (\Throwable $e) {
            Log::warning('Flood crawl RSS failed', ['source' => $name, 'error' => $e->getMessage()]);

            return $this->logResult($name, 'error', 0, $e->getMessage(), $started);
        }
    }

    protected function upsertRssItem(\SimpleXMLElement $item, string $sourceName): bool
    {
        $title = trim((string) ($item->title ?? ''));
        $link = trim((string) ($item->link ?? ''));
        if ($link === '' && isset($item->link['href'])) {
            $link = trim((string) $item->link['href']);
        }
        if ($link === '' && isset($item->link)) {
            foreach ($item->link as $l) {
                $attrs = $l->attributes();
                if (isset($attrs['href'])) {
                    $link = trim((string) $attrs['href']);
                    break;
                }
            }
        }
        if ($title === '' || $link === '') {
            return false;
        }
        $summary = trim(strip_tags((string) ($item->description ?? $item->summary ?? '')));
        $publishedRaw = (string) ($item->pubDate ?? $item->published ?? $item->updated ?? '');
        $published = $publishedRaw !== '' ? Carbon::parse($publishedRaw) : now();
        if (! $this->isFloodRelated(Str::lower($title.' '.$summary))) {
            return false;
        }
        $stats = $this->extractStats($title.' '.$summary);
        FloodNews::updateOrCreate(
            ['url' => Str::limit($link, 690, '')],
            [
                'title' => Str::limit($title, 250, ''),
                'summary' => $summary !== '' ? Str::limit($summary, 1000, '') : null,
                'source_name' => $sourceName,
                'source_type' => 'rss',
                'published_at' => $published,
                'is_flood_related' => true,
                'extracted_stats' => $stats ?: null,
            ]
        );

        return true;
    }

    public function isFloodRelated(string $haystack): bool
    {
        foreach (config('flood.keywords', []) as $keyword) {
            if (Str::contains($haystack, Str::lower($keyword))) {
                return true;
            }
        }

        return false;
    }

    public function extractStats(string $text): array
    {
        $normalized = Str::lower(html_entity_decode($text));
        $normalized = strtr($normalized, [
            '०' => '0', '१' => '1', '२' => '2', '३' => '3', '४' => '4',
            '५' => '5', '६' => '6', '७' => '7', '८' => '8', '९' => '9',
        ]);
        $normalized = preg_replace('/\s+/u', ' ', $normalized) ?? $normalized;
        $stats = [];
        $patterns = [
            'deaths' => [
                '/death\s+toll.*?(?:climbs?\s+to|hits|reaches?|at|of)\s*(\d{1,3}(?:,\d{3})*|\d{1,4})/i',
                '/death\s+toll\s+(?:climbs?\s+to|hits|reaches?|at|of)\s*(\d{1,3}(?:,\d{3})*|\d{1,4})/i',
                '/(\d{1,3}(?:,\d{3})*|\d{1,4})\s+(?:bodies?\s+recovered|bodies?\s+retrieved|bodies?\s+found|confirmed\s+dead)/i',
                '/(\d{1,3}(?:,\d{3})*|\d{1,4})\s+bodies?\s+have\s+been\s+(?:recovered|retrieved|found)/i',
                '/(?:at least|nearly|around|about|over)?\s*(\d{1,3}(?:,\d{3})*|\d{1,4})\s+(?:people\s+)?(?:have been\s+)?(?:killed|dead)/i',
                '/(\d{1,3}(?:,\d{3})*|\d{1,4})\s*(?:जनाको\s+)?शव\s*(?:फेला|भेट)/u',
                '/(\d{1,3}(?:,\d{3})*|\d{1,4})\s*(?:जना\s+)?(?:को\s+)?मृत/u',
                '/(\d{1,3}(?:,\d{3})*|\d{1,4})\s*मृतक/u',
                '/संख्या\s+(\d{1,3}(?:,\d{3})*|\d{1,4})\s+पुग्यो/u',
            ],
            'missing' => [
                '/(\d{1,3}(?:,\d{3})+|\d{1,4})\s+(?:people\s+)?(?:remain(?:ing)?\s+)?(?:missing|unaccounted(?:\s+for)?)/i',
                '/(\d{1,3}(?:,\d{3})+|\d{1,4})\s+(?:people\s+)?(?:still\s+)?missing/i',
                '/(\d{1,3}(?:,\d{3})+|\d{1,4})\s*(?:जना\s+)?(?:बेपत्ता|सम्पर्कविहीन)/u',
                '/(?:over|nearly|about|more than)\s+(\d{1,3}(?:,\d{3})*|\d{1,4})\s+(?:still\s+)?(?:missing|unaccounted)/i',
                '/(\d{1,3}(?:,\d{3})*|\d{1,4})\s+जना\s+सम्पर्कविहीन/u',
            ],
            'injured' => [
                '/(\d{1,3}(?:,\d{3})*|\d{1,4})\s+(?:people\s+)?(?:have been\s+)?injured/i',
                '/(\d{1,3}(?:,\d{3})*|\d{1,4})\s*(?:जना\s+)?घाइते/u',
                '/(\d{1,3}(?:,\d{3})*|\d{1,4})\s*घाइतेको\s*उपचार/u',
            ],
            'rescued' => [
                '/(\d{1,3}(?:,\d{3})+|\d{1,4})\s+(?:people\s+)?(?:have been\s+)?rescued/i',
                '/(?:rescued|rescue(?:d)?)\s+(\d{1,3}(?:,\d{3})+|\d{1,4})\s+(?:people|so far)/i',
                '/(\d{1,3}(?:,\d{3})+|\d{1,4})\s*(?:जना\s+)?(?:उद्धार|उद्धारित)/u',
            ],
        ];
        foreach ($patterns as $key => $list) {
            $best = null;
            foreach ($list as $pattern) {
                if (preg_match_all($pattern, $normalized, $matches, PREG_OFFSET_CAPTURE)) {
                    foreach ($matches[1] as $match) {
                        $n = (int) str_replace(',', '', $match[0]);
                        $offset = $match[1];
                        // Rescued/injured tallies can exceed 5,000; deaths/missing stay under ~15k.
                        $maxAllowed = in_array($key, ['rescued', 'injured'], true) ? 20000 : 15000;
                        if ($n < 1 || $n > $maxAllowed) {
                            continue;
                        }
                        $context = $this->statContextWindow($normalized, $offset);
                        if ($this->isStatContextRejected($key, $context, $n)) {
                            continue;
                        }
                        $best = $best === null ? $n : max($best, $n);
                    }
                }
            }
            if ($best !== null) {
                $stats[$key] = $best;
            }
        }

        return $stats;
    }

    protected function statContextWindow(string $normalized, int $offset, int $before = 50, int $after = 70): string
    {
        return substr($normalized, max(0, $offset - $before), $before + $after);
    }

    protected function isStatContextRejected(string $key, string $context, int $value): bool
    {
        $sharedReject = [
            'body bag', 'body bags', 'body-bag', 'body pack', 'body packs',
            'red cross', 'redcross', 'supplied', 'supply', 'supplies', 'donated',
            'jhola', 'pyak', 'pypak', 'pack g', 'shav pyak', 'body-bags',
            'relief fund', 'disaster fund', 'account', 'million raised',
            'शव प्याक', 'झोला', 'रेडक्रस', 'दिएको', 'प्रदान',
        ];
        foreach ($sharedReject as $term) {
            if ($term !== '' && Str::contains($context, Str::lower($term))) {
                return true;
            }
        }

        if ($key === 'missing' && Str::contains($context, ['worker', 'workers', 'hydropower', 'power project', 'jalvidyut', 'staff', 'employees', 'project'])) {
            return true;
        }

        if ($key === 'deaths' && $value > 900 && ! Str::contains($context, [
            'death toll', 'bodies recovered', 'bodies retrieved', 'bodies found',
            'confirmed dead', 'killed', 'dead in', 'dead,', 'dead.', 'dead ',
            'मृतक', 'शव फेला', 'शव भेट', 'body recovered',
        ])) {
            return true;
        }

        if ($key === 'missing' && $value > 2800 && ! Str::contains($context, ['ndrrma', 'disaster authority', 'disaster risk', 'still missing', 'remain missing', 'people missing'])) {
            return true;
        }

        if (preg_match('/\b(?:jan|feb|mar|apr|may|jun|jul|aug|sep|oct|nov|dec)[a-z]*\s*'.preg_quote((string) $value, '/').'\b/', $context)) {
            return true;
        }
        if (preg_match('/\b'.$value.'\s*भदौ\b/u', $context)) {
            return true;
        }

        return false;
    }

    protected function scoreStatSnapshot(FloodNews $item, array $stats): int
    {
        if ($stats === []) {
            return -999;
        }

        $score = count($stats) * 10;
        if (! empty($stats['deaths']) && ! empty($stats['missing'])) {
            $score += 30;
            if ((int) $stats['missing'] < (int) $stats['deaths'] * 0.4) {
                $score -= 25;
            }
        }
        if (! empty($stats['deaths']) && (int) $stats['deaths'] > 720 && (int) ($stats['missing'] ?? 0) < 1200) {
            $score -= 35;
        }
        if (! empty($stats['deaths']) && ! empty($stats['rescued'])) {
            $score += 10;
        }

        $hay = Str::lower(($item->title ?? '').' '.($item->summary ?? '').' '.$item->source_name);
        foreach (config('flood.trusted_stat_sources', []) as $trusted) {
            if (Str::contains($hay, Str::lower($trusted))) {
                $score += 22;
                break;
            }
        }
        if (Str::contains($hay, ['ndrrma', 'disaster risk reduction', 'national disaster', 'disaster authority'])) {
            $score += 25;
        }

        $baseline = config('flood.stats_baseline', []);
        if (! empty($stats['deaths']) && ! empty($baseline['deaths'])) {
            $diff = abs((int) $stats['deaths'] - (int) $baseline['deaths']);
            $score -= (int) min(20, $diff / 20);
        }

        if ($item->published_at?->gt(now()->subHours(48))) {
            $score += 10;
        }

        if (! empty($stats['deaths']) && (int) $stats['deaths'] >= 850
            && ! empty($stats['missing']) && (int) $stats['missing'] >= 3000) {
            $score += 18;
        }

        return $score;
    }

    public function recomputeStats(): ?FloodStat
    {
        $recent = FloodNews::query()
            ->where('is_flood_related', true)
            ->whereNotNull('extracted_stats')
            ->where('published_at', '>=', now()->subDays(5))
            ->orderByDesc('published_at')
            ->limit(120)
            ->get();

        $baseline = config('flood.stats_baseline', []);
        $best = null;
        $bestScore = -999;

        foreach ($recent as $item) {
            $stats = $item->extracted_stats ?? [];
            $score = $this->scoreStatSnapshot($item, $stats);
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = ['stats' => $stats, 'item' => $item];
            }
        }

        if ($best === null && $baseline === []) {
            return FloodStat::query()->latest('id')->first();
        }

        $snapshot = $best['stats'] ?? [];
        $item = $best['item'] ?? null;

        $deaths = max((int) ($snapshot['deaths'] ?? 0), (int) ($baseline['deaths'] ?? 0));
        $missing = max((int) ($snapshot['missing'] ?? 0), (int) ($baseline['missing'] ?? 0));
        $injured = max((int) ($snapshot['injured'] ?? 0), (int) ($baseline['injured'] ?? 0));
        $rescued = max((int) ($snapshot['rescued'] ?? 0), (int) ($baseline['rescued'] ?? 0));

        // Reject incoherent snapshots (e.g. 734 dead + 498 missing when NDRRMA reports ~675 / 2498).
        if ($deaths > (int) ($baseline['deaths'] ?? 0) + 60 && $missing < (int) ($baseline['missing'] ?? 0) * 0.6) {
            $deaths = (int) ($baseline['deaths'] ?? $deaths);
        }
        if ($missing < (int) ($baseline['missing'] ?? 0) && (int) ($snapshot['missing'] ?? 0) > 0) {
            $missing = (int) ($baseline['missing'] ?? $missing);
        }

        $baselineDroveDeaths = (int) ($snapshot['deaths'] ?? 0) < (int) ($baseline['deaths'] ?? 0);
        $baselineDroveMissing = (int) ($snapshot['missing'] ?? 0) < (int) ($baseline['missing'] ?? 0);

        $sourceName = $item?->source_name ?? ($baseline['source_name'] ?? null);
        $sourceUrl = $item?->url ?? ($baseline['source_url'] ?? null);
        $reportedAt = $item?->published_at ?? (isset($baseline['reported_at']) ? Carbon::parse($baseline['reported_at']) : now());
        $summary = Str::limit($item?->title ?? 'NDRRMA-aligned flood status snapshot', 200);

        if ($baselineDroveDeaths || $baselineDroveMissing) {
            $sourceName = $baseline['source_name'] ?? $sourceName;
            $sourceUrl = $baseline['source_url'] ?? $sourceUrl;
            if (isset($baseline['reported_at'])) {
                $reportedAt = Carbon::parse($baseline['reported_at']);
            }
            if ($baselineDroveDeaths && $baselineDroveMissing) {
                $summary = 'Government figures: '.$deaths.' confirmed dead, '.$missing.' still missing or unaccounted';
            }
        }

        if ($deaths === 0 && $missing === 0) {
            return FloodStat::query()->latest('id')->first();
        }

        $previous = FloodStat::query()->where('source_name', '!=', 'Rasuwa Flood Bulletin')->latest('id')->first();
        if ($previous
            && (int) $previous->deaths === $deaths
            && (int) $previous->missing === $missing
            && (int) $previous->injured === $injured
            && (int) $previous->rescued === $rescued) {
            $previous->update([
                'source_name' => $sourceName,
                'source_url' => $sourceUrl,
                'summary' => $summary,
                'reported_at' => $reportedAt,
            ]);
            $previous->touch();

            return $previous;
        }

        return FloodStat::create([
            'deaths' => $deaths,
            'missing' => $missing,
            'injured' => $injured,
            'rescued' => $rescued,
            'districts' => 'Rasuwa, Nuwakot, Dhading, Chitwan, Gorkha, Tanahun, Nawalparasi East',
            'summary' => $summary,
            'source_name' => $sourceName,
            'source_url' => $sourceUrl,
            'reported_at' => $reportedAt ?? now(),
        ]);
    }

    protected function logResult(string $source, string $status, int $items, string $message, float $started): array
    {
        $duration = (int) round((microtime(true) - $started) * 1000);
        FloodCrawlLog::create([
            'source_name' => $source,
            'status' => $status,
            'items_found' => $items,
            'message' => Str::limit($message, 1000),
            'duration_ms' => $duration,
        ]);
        FloodCrawlLog::query()->where('created_at', '<', now()->subDays(7))->delete();

        return compact('source', 'status', 'items', 'message', 'duration');
    }
}
