<?php

namespace App\Http\Controllers;

use App\Models\FloodCountryStat;
use App\Models\FloodCrawlLog;
use App\Models\FloodDamageEstimate;
use App\Models\FloodHelpline;
use App\Models\FloodMapArea;
use App\Models\FloodNews;
use App\Models\FloodPerson;
use App\Models\FloodPmUpdate;
use App\Models\FloodReliefFundStat;
use App\Models\FloodStat;
use App\Services\FloodCrawlService;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class FloodNepalController extends Controller
{
    public function index(): View
    {
        app(FloodCrawlService::class)->ensureHelplines();

        $stats = FloodStat::query()
            ->where(function ($q) {
                $q->whereNull('source_name')->orWhere('source_name', '!=', 'Rasuwa Flood Bulletin');
            })
            ->latest('id')->first()
            ?? FloodStat::query()->latest('id')->first();

        $news = FloodNews::query()->where('is_flood_related', true)->orderByDesc('published_at')->limit(30)->get();
        $helplines = FloodHelpline::query()->where('is_active', true)->orderBy('sort_order')->get();
        $lastCrawl = FloodCrawlLog::query()->where('source_name', '!=', 'Rasuwa Flood Bulletin')->latest('id')->first();
        $crawlHealth = FloodCrawlLog::query()
            ->where('created_at', '>=', now()->subHour())
            ->where('source_name', '!=', 'Rasuwa Flood Bulletin')
            ->get()
            ->groupBy('source_name')
            ->map(fn ($rows) => $rows->sortByDesc('id')->first());

        $people = FloodPerson::query()->orderBy('status')->orderBy('name')->get()->groupBy('status');
        $countryStats = FloodCountryStat::query()
            ->where('is_active', true)
            ->where(function ($q) {
                $q->where('missing', '>', 0)->orWhere('deaths', '>', 0);
            })
            ->orderByDesc('missing')
            ->orderByDesc('deaths')
            ->orderBy('name')
            ->get();
        $damageEstimates = FloodDamageEstimate::query()
            ->where('is_active', true)
            ->where('amount_npr', '>', 0)
            ->orderByDesc('amount_npr')
            ->get();
        $damageTotal = $damageEstimates->firstWhere('slug', 'total_infrastructure') ?? $damageEstimates->first();
        $reliefFundStats = FloodReliefFundStat::query()
            ->where('is_active', true)
            ->where('amount_npr', '>', 0)
            ->orderBy('sort_order')
            ->orderByDesc('amount_npr')
            ->get();
        $reliefFundBalance = $reliefFundStats->firstWhere('slug', 'fund_balance') ?? $reliefFundStats->first();
        $reliefFundDonors = collect(config('flood.relief_fund_donors', []))->sortByDesc('amount_npr')->values();

        return view('flood.index', [
            'stats' => $stats,
            'news' => $news,
            'helplines' => $helplines,
            'lastCrawl' => $lastCrawl,
            'crawlHealth' => $crawlHealth,
            'sourcesUsed' => $news->pluck('source_name')->unique()->values(),
            'people' => $people,
            'countryStats' => $countryStats,
            'damageEstimates' => $damageEstimates,
            'damageTotal' => $damageTotal,
            'usdNprRate' => config('flood.usd_npr_rate', 133.50),
            'reliefFundStats' => $reliefFundStats,
            'reliefFundBalance' => $reliefFundBalance,
            'reliefFundDonors' => $reliefFundDonors,
            'officialLinks' => config('flood.official_links', []),
            'donateFunds' => config('flood.donate_funds', []),
            'mapAreas' => $this->mapAreasForView(),
            'pmUpdates' => $this->pmUpdatesForView(),
            'eventName' => config('flood.event_name'),
            'timezone' => config('flood.timezone', 'Asia/Kathmandu'),
        ]);
    }

    public function api(): JsonResponse
    {
        $stats = FloodStat::query()->latest('id')->first();
        $people = FloodPerson::query()->orderBy('status')->orderBy('name')->get();
        $countryStats = FloodCountryStat::query()
            ->where('is_active', true)
            ->where(function ($q) {
                $q->where('missing', '>', 0)->orWhere('deaths', '>', 0);
            })
            ->orderByDesc('missing')
            ->orderByDesc('deaths')
            ->orderBy('name')
            ->get();
        $damageEstimates = FloodDamageEstimate::query()
            ->where('is_active', true)
            ->where('amount_npr', '>', 0)
            ->orderByDesc('amount_npr')
            ->get();
        $reliefFundStats = FloodReliefFundStat::query()
            ->where('is_active', true)
            ->where('amount_npr', '>', 0)
            ->orderBy('sort_order')
            ->orderByDesc('amount_npr')
            ->get();

        return response()->json([
            'event' => config('flood.event_name'),
            'updated_at' => optional($stats?->updated_at)->toIso8601String(),
            'stats' => $stats ? [
                'deaths' => $stats->deaths,
                'missing' => $stats->missing,
                'injured' => $stats->injured,
                'rescued' => $stats->rescued,
                'source_name' => $stats->source_name,
                'source_url' => $stats->source_url,
            ] : null,
            'people' => $people,
            'country_stats' => $countryStats->map(fn (FloodCountryStat $c) => [
                'country' => $c->name,
                'code' => $c->country_code,
                'missing' => $c->missing,
                'deaths' => $c->deaths,
                'source_name' => $c->source_name,
                'source_url' => $c->source_url,
                'reported_at' => optional($c->reported_at)?->toIso8601String(),
            ]),
            'damage_estimates' => $damageEstimates->map(fn (FloodDamageEstimate $d) => [
                'category' => $d->label,
                'slug' => $d->slug,
                'amount_npr' => $d->amount_npr,
                'amount_usd' => $d->amount_usd,
                'amount_npr_formatted' => FloodDamageEstimate::formatNpr($d->amount_npr),
                'amount_usd_formatted' => $d->amount_usd ? FloodDamageEstimate::formatUsd($d->amount_usd) : null,
                'details' => $d->details,
                'source_name' => $d->source_name,
                'source_url' => $d->source_url,
                'reported_at' => optional($d->reported_at)?->toIso8601String(),
            ]),
            'usd_npr_rate' => config('flood.usd_npr_rate', 133.50),
            'relief_fund' => $reliefFundStats->map(fn (FloodReliefFundStat $r) => [
                'label' => $r->label,
                'slug' => $r->slug,
                'amount_npr' => $r->amount_npr,
                'amount_usd' => $r->amount_usd,
                'amount_npr_formatted' => FloodDamageEstimate::formatNpr($r->amount_npr),
                'amount_usd_formatted' => $r->amount_usd ? FloodDamageEstimate::formatUsd($r->amount_usd) : null,
                'period_note' => $r->period_note,
                'details' => $r->details,
                'source_name' => $r->source_name,
                'source_url' => $r->source_url,
                'reported_at' => optional($r->reported_at)?->toIso8601String(),
            ]),
            'map_areas' => $this->mapAreasForView(),
            'pm_updates' => $this->pmUpdatesForView(),
            'disclaimer' => 'Named individuals are only those publicly published by media citing police/hospitals. Most recovered bodies remain unidentified.',
        ]);
    }

    protected function mapAreasForView(): array
    {
        $rows = FloodMapArea::query()
            ->where('is_active', true)
            ->orderByRaw("FIELD(severity, 'critical', 'high', 'medium')")
            ->orderByDesc('mention_count')
            ->orderBy('name')
            ->get();

        if ($rows->isEmpty()) {
            return config('flood.map_areas', []);
        }

        return $rows->map(fn (FloodMapArea $a) => [
            'name' => $a->name,
            'district' => $a->district,
            'lat' => (float) $a->lat,
            'lng' => (float) $a->lng,
            'severity' => $a->severity,
            'note' => $a->note,
            'mention_count' => $a->mention_count,
            'last_mentioned_at' => optional($a->last_mentioned_at)?->toIso8601String(),
        ])->all();
    }

    protected function pmUpdatesForView(): array
    {
        $meta = config('flood.pm_updates', []);
        $rows = FloodPmUpdate::query()
            ->orderByDesc('happened_at')
            ->orderByDesc('id')
            ->limit(40)
            ->get();

        $items = $rows->map(function (FloodPmUpdate $row) {
            return [
                'date' => optional($row->happened_at)?->timezone(config('flood.timezone', 'Asia/Kathmandu'))->format('d M Y') ?? '—',
                'time' => optional($row->happened_at)?->timezone(config('flood.timezone', 'Asia/Kathmandu'))->format('g:i A') ?? '',
                'title' => $row->title,
                'body' => $row->body,
                'source' => $row->source_name,
                'source_url' => $row->source_url,
                'auto' => ! $row->is_manual,
            ];
        })->all();

        if ($items === [] && ! empty($meta['items'])) {
            $items = $meta['items'];
        }

        return [
            'title' => $meta['title'] ?? 'Prime Minister’s flood response',
            'subtitle' => ($meta['subtitle'] ?? '').' Auto-refreshed every 5 minutes from flood news mentioning the PM.',
            'pm_name' => $meta['pm_name'] ?? 'Prime Minister of Nepal',
            'office_url' => $meta['office_url'] ?? 'https://www.opmcm.gov.np',
            'items' => $items,
        ];
    }
}
