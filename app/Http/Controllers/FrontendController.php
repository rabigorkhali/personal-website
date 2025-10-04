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
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string'
        ]);

        // Here you would typically send an email or save to database
        // For now, we'll just redirect back with success message
        
        return redirect()->back()->with('success', 'Thank you for your message. We will get back to you soon!');
    }
}
