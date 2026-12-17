<?php

namespace App\Http\Controllers;

use App\Mail\ContactFormMail;
use App\Models\Config;
use App\Models\ContactUs;
use App\Models\Event;
use App\Models\NewsletterSubscription;
use App\Models\Partner;
use App\Models\Post;
use App\Models\Slider;
use App\Models\Team;
use App\Models\Testimonial;
use App\Services\AiTextDetectorService;
use App\Services\FunViralToolsService;
use App\Services\WebsiteAnalyzerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;

class FrontendController extends Controller
{
    /**
     * Display the landing page.
     */
    public function index()
    {
        // Get featured content for the landing page
        $featuredPosts = Post::where('status', 'published')
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        $teamMembers = Team::orderBy('created_at', 'desc')
            ->limit(4)
            ->get();

        $testimonials = Testimonial::orderBy('created_at', 'desc')
            ->limit(3)
            ->get();

        $events = Event::orderBy('created_at', 'desc')
            ->limit(3)
            ->get();

        $partners = Partner::orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        $sliders = Slider::orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('frontend.home', compact(
            'featuredPosts',
            'teamMembers',
            'testimonials',
            'events',
            'partners',
            'sliders'
        ));
    }

    /**
     * Display the pricing page.
     */
    public function pricing()
    {
        return view('frontend.pricing');
    }

    /**
     * Display the help center page.
     */
    public function helpCenter()
    {
        return view('frontend.help-center');
    }

    /**
     * Display the help center article page.
     */
    public function helpCenterArticle($slug)
    {
        return view('frontend.help-center-article', compact('slug'));
    }

    /**
     * Handle newsletter subscription.
     */
    public function subscribeNewsletter(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:newsletter_subscriptions,email',
        ]);

        NewsletterSubscription::create([
            'email' => $request->email,
            'status' => 'active',
        ]);

        return redirect()->back()->with('success', 'Successfully subscribed to newsletter!');
    }

    /**
     * Display a single post.
     */
    public function showPost($slug)
    {
        $post = Post::where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        $relatedPosts = Post::where('status', 'published')
            ->where('id', '!=', $post->id)
            ->where('post_category_id', $post->post_category_id)
            ->limit(3)
            ->get();

        return view('frontend.post', compact('post', 'relatedPosts'));
    }

    /**
     * Display all posts.
     */
    public function posts()
    {
        $posts = Post::where('status', 'published')
            ->orderBy('created_at', 'desc')
            ->paginate(9);

        return view('frontend.posts', compact('posts'));
    }

    /**
     * Display a single event.
     */
    public function showEvent($slug)
    {
        $event = Event::where('slug', $slug)->firstOrFail();

        return view('frontend.event', compact('event'));
    }

    /**
     * Display all events.
     */
    public function events()
    {
        $events = Event::orderBy('created_at', 'desc')
            ->paginate(9);

        return view('frontend.events', compact('events'));
    }

    /**
     * Display team members.
     */
    public function team()
    {
        $teamMembers = Team::orderBy('created_at', 'desc')
            ->paginate(12);

        return view('frontend.team', compact('teamMembers'));
    }

    /**
     * Display contact page.
     */
    public function contact()
    {
        return view('frontend.contact');
    }

    /**
     * Handle contact form submission.
     */
    public function submitContact(Request $request)
    {
        // Basic validation rules
        $validationRules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ];

        // Add reCAPTCHA validation only if configured
        $recaptchaSecret = config('services.recaptcha.secret_key');
        if (!empty($recaptchaSecret)) {
            $validationRules['g-recaptcha-response'] = 'required';
        }

        $request->validate($validationRules);

        // Verify reCAPTCHA only if configured
        if (!empty($recaptchaSecret)) {
            $recaptchaResponse = $request->input('g-recaptcha-response');

            if (empty($recaptchaResponse)) {
                return redirect()->back()->with('error', 'Please complete the reCAPTCHA verification.');
            }

            $verifyResponse = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret='.$recaptchaSecret.'&response='.$recaptchaResponse);
            $responseData = json_decode($verifyResponse);

            if (!$responseData->success) {
                return redirect()->back()->with('error', 'reCAPTCHA verification failed. Please try again.');
            }
        }

        // Save to database
        $contactData = [
            'name' => $request->name,
            'email' => $request->email,
            'subject' => $request->subject,
            'message' => $request->message,
        ];

        ContactUs::create($contactData);

        // Send email notification
        try {
            Mail::to('rabigorkhaly@gmail.com')->send(new ContactFormMail($contactData));
        } catch (\Exception $e) {
            // Log the error but don't fail the form submission
            \Log::error('Failed to send contact form email: '.$e->getMessage());
        }

        return redirect()->back()->with('success', 'Thank you for your message. We will get back to you soon!');
    }

    /**
     * Display the games page.
     */
    public function games()
    {
        return view('frontend.games');
    }

    /**
     * Display the AI Text Detector page.
     */
    public function aiTextDetector()
    {
        try {
            // Increment page view counter in config table
            $this->incrementPageView('ai_text_detector_views');
        } catch (\Exception $e) {
            // Log error but don't break the page
            \Log::error('Failed to increment page view: '.$e->getMessage());
        }

        try {
            // Log page view activity
            if (function_exists('activity')) {
                activity()
                    ->causedBy(auth()->user() ?? null)
                    ->withProperties([
                        'page' => 'free-ai-text-detector',
                        'url' => request()->fullUrl(),
                        'ip' => request()->ip(),
                        'user_agent' => request()->userAgent(),
                        'referer' => request()->header('referer'),
                    ])
                    ->log('Viewed AI Text Detector page');
            }
        } catch (\Exception $e) {
            // Log error but don't break the page
            \Log::error('Failed to log activity: '.$e->getMessage());
        }

        // Get page view statistics
        $pageViews = $this->getPageViewStats();

        return view('frontend.ai-text-detector', compact('pageViews'));
    }

    /**
     * Get page view statistics.
     */
    private function getPageViewStats()
    {
        try {
            $config = Config::first();

            if (!$config) {
                return [
                    'total_views' => 0,
                    'today_views' => 0,
                    'month_views' => 0,
                    'unique_today' => 0,
                ];
            }

            $stats = $config->page_views_stats['ai_text_detector'] ?? [];
            $today = date('Y-m-d');
            $currentMonth = date('Y-m');

            return [
                'total_views' => $config->ai_text_detector_views ?? 0,
                'today_views' => $stats['daily'][$today] ?? 0,
                'month_views' => $stats['monthly'][$currentMonth] ?? 0,
                'unique_today' => isset($stats['unique_devices'][$today]) ? count($stats['unique_devices'][$today]) : 0,
                'last_view' => $stats['last_view'] ?? null,
            ];
        } catch (\Exception $e) {
            \Log::error('Failed to get page view stats: '.$e->getMessage());

            return [
                'total_views' => 0,
                'today_views' => 0,
                'month_views' => 0,
                'unique_today' => 0,
            ];
        }
    }

    /**
     * Increment page view counter (only once per device per 10 minutes).
     */
    private function incrementPageView($field)
    {
        try {
            // Generate unique device identifier using IP + User Agent
            $deviceId = $this->getDeviceIdentifier();

            // Create cache key for this device and page
            $cacheKey = "page_view_{$field}_{$deviceId}";

            // Check if this device has visited in the last 10 minutes
            if (Cache::has($cacheKey)) {
                // Device visited recently, don't count this view
                return;
            }

            // Mark this device as visited (cache for 10 minutes)
            Cache::put($cacheKey, now()->toDateTimeString(), now()->addMinutes(10));

            // Get or create config record
            $config = Config::firstOrCreate(
                ['id' => 1],
                [
                    'company_name' => 'Default Company',
                    'address_line_1' => 'Default Address',
                    'ai_text_detector_views' => 0,
                    'page_views_stats' => [],
                ]
            );

            // Increment the specific field
            $config->increment($field);

            // Update page_views_stats JSON with detailed tracking
            $stats = $config->page_views_stats ?? [];
            $today = date('Y-m-d');

            // Initialize stats if not exists
            if (!isset($stats['ai_text_detector'])) {
                $stats['ai_text_detector'] = [
                    'total' => 0,
                    'daily' => [],
                    'monthly' => [],
                    'unique_devices' => [],
                    'last_view' => null,
                ];
            }

            // Increment total
            $stats['ai_text_detector']['total'] = ($stats['ai_text_detector']['total'] ?? 0) + 1;

            // Track daily views
            if (!isset($stats['ai_text_detector']['daily'][$today])) {
                $stats['ai_text_detector']['daily'][$today] = 0;
            }
            ++$stats['ai_text_detector']['daily'][$today];

            // Track monthly views
            $currentMonth = date('Y-m');
            if (!isset($stats['ai_text_detector']['monthly'][$currentMonth])) {
                $stats['ai_text_detector']['monthly'][$currentMonth] = 0;
            }
            ++$stats['ai_text_detector']['monthly'][$currentMonth];

            // Track unique devices (store hash for privacy)
            if (!isset($stats['ai_text_detector']['unique_devices'][$today])) {
                $stats['ai_text_detector']['unique_devices'][$today] = [];
            }
            if (!in_array($deviceId, $stats['ai_text_detector']['unique_devices'][$today])) {
                $stats['ai_text_detector']['unique_devices'][$today][] = $deviceId;
            }

            // Update last view timestamp
            $stats['ai_text_detector']['last_view'] = now()->toDateTimeString();

            // Clean up old daily data (keep last 90 days)
            if (isset($stats['ai_text_detector']['daily'])) {
                $stats['ai_text_detector']['daily'] = array_slice(
                    $stats['ai_text_detector']['daily'],
                    -90,
                    null,
                    true
                );
            }

            // Clean up old monthly data (keep last 24 months)
            if (isset($stats['ai_text_detector']['monthly'])) {
                $stats['ai_text_detector']['monthly'] = array_slice(
                    $stats['ai_text_detector']['monthly'],
                    -24,
                    null,
                    true
                );
            }

            // Clean up old unique device data (keep last 30 days)
            if (isset($stats['ai_text_detector']['unique_devices'])) {
                $stats['ai_text_detector']['unique_devices'] = array_slice(
                    $stats['ai_text_detector']['unique_devices'],
                    -30,
                    null,
                    true
                );
            }

            // Save updated stats
            $config->page_views_stats = $stats;
            $config->save();
        } catch (\Exception $e) {
            // Log error but don't break the page
            \Log::error('Failed to increment page view: '.$e->getMessage());
        }
    }

    /**
     * Generate unique device identifier
     * Uses IP address + User Agent + Browser fingerprint for better uniqueness.
     */
    private function getDeviceIdentifier()
    {
        $ip = request()->ip();
        $userAgent = request()->userAgent() ?? 'unknown';

        // Add additional fingerprinting data
        $acceptLanguage = request()->header('Accept-Language') ?? '';
        $acceptEncoding = request()->header('Accept-Encoding') ?? '';

        // Create a hash of all identifying information
        $identifier = sprintf(
            '%s|%s|%s|%s',
            $ip,
            $userAgent,
            $acceptLanguage,
            $acceptEncoding
        );

        // Return SHA256 hash for privacy and consistent length
        return hash('sha256', $identifier);
    }

    /**
     * API endpoint to analyze text for AI detection.
     */
    public function analyzeAiText(Request $request)
    {
        $request->validate([
            'text' => 'required|string|min:80|max:50000',
        ]);

        $text = $request->input('text');

        // Count words to ensure minimum
        $wordCount = str_word_count($text);
        if ($wordCount < 80) {
            return response()->json([
                'error' => true,
                'message' => 'Text too short for accurate analysis. Please provide at least 80 words.',
            ], 400);
        }

        // Log API usage
        activity()
            ->causedBy(auth()->user() ?? null)
            ->withProperties([
                'action' => 'analyze_ai_text',
                'word_count' => $wordCount,
                'text_length' => strlen($text),
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ])
            ->log('AI Text Analysis performed');

        $detector = new AiTextDetectorService();
        $result = $detector->analyzeText($text);

        return response()->json($result);
    }

    /**
     * API endpoint to humanize AI-generated text.
     */
    public function humanizeAiText(Request $request)
    {
        $request->validate([
            'text' => 'required|string|min:10|max:50000',
        ]);

        $text = $request->input('text');

        // Log API usage
        activity()
            ->causedBy(auth()->user() ?? null)
            ->withProperties([
                'action' => 'humanize_ai_text',
                'text_length' => strlen($text),
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ])
            ->log('AI Text Humanization performed');

        $detector = new AiTextDetectorService();
        $result = $detector->humanizeText($text);

        return response()->json($result);
    }

    /**
     * Display the Free Website Analyzer page.
     */
    public function websiteAnalyzer()
    {
        try {
            $this->incrementPageView('website_analyzer_views');
        } catch (\Exception $e) {
            \Log::error('Failed to increment website analyzer page view: '.$e->getMessage());
        }

        try {
            if (function_exists('activity')) {
                activity()
                    ->causedBy(auth()->user() ?? null)
                    ->withProperties([
                        'page' => 'free-website-analyzer',
                        'url' => request()->fullUrl(),
                        'ip' => request()->ip(),
                        'user_agent' => request()->userAgent(),
                        'referer' => request()->header('referer'),
                    ])
                    ->log('Viewed Free Website Analyzer page');
            }
        } catch (\Exception $e) {
            \Log::error('Failed to log website analyzer activity: '.$e->getMessage());
        }

        return view('frontend.website-analyzer');
    }

    /**
     * API endpoint to analyze a website for SEO & technical health.
     */
    public function analyzeWebsite(Request $request)
    {
        $request->validate([
            'url' => 'required|string|max:500',
        ]);

        $url = $request->input('url');

        $cacheKey = 'website_analyze_'.md5($this->getDeviceIdentifier());
        $recent = Cache::get($cacheKey, 0);
        if ($recent >= 8) {
            return response()->json([
                'error' => true,
                'message' => 'Rate limit reached. Please wait a few minutes before analyzing more domains.',
            ], 429);
        }
        Cache::put($cacheKey, $recent + 1, now()->addMinutes(10));

        try {
            if (function_exists('activity')) {
                activity()
                    ->causedBy(auth()->user() ?? null)
                    ->withProperties([
                        'action' => 'analyze_website',
                        'url' => $url,
                        'ip' => $request->ip(),
                        'user_agent' => $request->userAgent(),
                    ])
                    ->log('Website SEO analysis performed');
            }
        } catch (\Exception $e) {
            // ignore logging failures
        }

        $analyzer = new WebsiteAnalyzerService();
        $result = $analyzer->analyze($url);

        return response()->json($result, !empty($result['error']) ? 422 : 200);
    }

    /**
     * Display the Internet Calculator Hub page.
     */
    public function calculatorHub()
    {
        try {
            if (function_exists('activity')) {
                activity()
                    ->causedBy(auth()->user() ?? null)
                    ->withProperties([
                        'page' => 'internet-calculator-hub',
                        'url' => request()->fullUrl(),
                        'ip' => request()->ip(),
                        'user_agent' => request()->userAgent(),
                    ])
                    ->log('Viewed Internet Calculator Hub');
            }
        } catch (\Exception $e) {
            \Log::error('Failed to log calculator hub activity: '.$e->getMessage());
        }

        return view('frontend.calculator-hub');
    }

    /**
     * Display Fun Viral Tools hub.
     */
    public function funViralTools()
    {
        try {
            if (function_exists('activity')) {
                activity()
                    ->causedBy(auth()->user() ?? null)
                    ->withProperties([
                        'page' => 'fun-viral-tools',
                        'url' => request()->fullUrl(),
                        'ip' => request()->ip(),
                    ])
                    ->log('Viewed Fun Viral Tools');
            }
        } catch (\Exception $e) {
            \Log::error('Failed to log fun viral tools: '.$e->getMessage());
        }

        return view('frontend.fun-viral-tools');
    }

    /**
     * Rate-limited API dispatcher for fun viral URL/name tools.
     */
    public function funViralApi(Request $request, string $tool)
    {
        $allowed = [
            'website-age',
            'startup-roast',
            'slow',
            'pricing',
            'time-machine',
            'business-name',
        ];
        if (!in_array($tool, $allowed, true)) {
            return response()->json(['error' => true, 'message' => 'Unknown tool.'], 404);
        }

        $cacheKey = 'fun_viral_'.md5($this->getDeviceIdentifier());
        $recent = Cache::get($cacheKey, 0);
        if ($recent >= 20) {
            return response()->json([
                'error' => true,
                'message' => 'Rate limit reached. Please wait a few minutes.',
            ], 429);
        }
        Cache::put($cacheKey, $recent + 1, now()->addMinutes(10));

        $service = new FunViralToolsService();

        if ($tool === 'business-name') {
            $request->validate(['name' => 'required|string|max:80']);
            $result = $service->evaluateBusinessName($request->input('name'));
        } else {
            $request->validate(['url' => 'required|string|max:500']);
            $url = $request->input('url');
            $result = match ($tool) {
                'website-age' => $service->websiteAge($url),
                'startup-roast' => $service->startupRoast($url),
                'slow' => $service->slowDiagnosis($url),
                'pricing' => $service->pricingAnalyzer($url),
                'time-machine' => $service->timeMachine($url),
                default => ['error' => true, 'message' => 'Unknown tool.'],
            };
        }

        return response()->json($result, !empty($result['error']) ? 422 : 200);
    }

    /**
     * Investor proposal — Nepal job portal (Word/PDF downloadable).
     */
    public function proposal()
    {
        return view('frontend.proposal');
    }
}
