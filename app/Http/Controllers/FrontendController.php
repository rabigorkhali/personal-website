<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Team;
use App\Models\Testimonial;
use App\Models\Event;
use App\Models\Partner;
use App\Models\Slider;
use App\Models\NewsletterSubscription;
use App\Models\ContactUs;
use App\Mail\ContactFormMail;
use Illuminate\Support\Facades\Mail;
use App\Services\AiTextDetectorService;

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
            'email' => 'required|email|unique:newsletter_subscriptions,email'
        ]);

        NewsletterSubscription::create([
            'email' => $request->email,
            'status' => 'active'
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
            
            $verifyResponse = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret=' . $recaptchaSecret . '&response=' . $recaptchaResponse);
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
            \Log::error('Failed to send contact form email: ' . $e->getMessage());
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
        return view('frontend.ai-text-detector');
    }

    /**
     * API endpoint to analyze text for AI detection
     */
    public function analyzeAiText(Request $request)
    {
        $request->validate([
            'text' => 'required|string|min:80|max:50000'
        ]);

        $text = $request->input('text');
        
        // Count words to ensure minimum
        $wordCount = str_word_count($text);
        if ($wordCount < 80) {
            return response()->json([
                'error' => true,
                'message' => 'Text too short for accurate analysis. Please provide at least 80 words.'
            ], 400);
        }
        
        $detector = new AiTextDetectorService();
        $result = $detector->analyzeText($text);
        
        return response()->json($result);
    }

    /**
     * API endpoint to humanize AI-generated text
     */
    public function humanizeAiText(Request $request)
    {
        $request->validate([
            'text' => 'required|string|min:10|max:50000'
        ]);

        $text = $request->input('text');
        
        $detector = new AiTextDetectorService();
        $result = $detector->humanizeText($text);
        
        return response()->json($result);
    }
}
