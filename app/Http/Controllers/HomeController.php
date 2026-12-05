<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Chapter;
use App\Models\Event;
use App\Models\Hub;
use App\Models\MemberSpotlight;
use App\Models\Opportunity;
use App\Models\SpeakerCall;
use App\Models\User;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $stats = [
            'members' => User::where('status', 'active')->count(),
            'hubs' => Hub::where('status', 'approved')->where('is_verified', true)->count(),
            'chapters' => Chapter::where('status', 'active')->count(),
            'events' => Event::where('status', 'published')->count(),
        ];
        $members = User::where('status', 'active')
            ->whereHas('profile', fn ($q) => $q->where('is_public', true))
            ->with('profile')
            ->latest()
            ->take(16)
            ->get();
        $hubs = Hub::where('status', 'approved')->where('is_verified', true)->latest()->take(6)->get();
        $events = Event::with('category')->where('status', 'published')->where('start_date', '>=', now()->toDateString())->orderBy('start_date')->take(6)->get();
        $opportunities = Opportunity::with('category')
            ->where('status', 'published')
            ->when(! auth()->user()?->hasActiveMembership(), fn ($query) => $query->where('is_member_only', false))
            ->latest()
            ->take(6)
            ->get();
        $chapters = Chapter::where('status', 'active')->latest()->take(8)->get();
        $articles = Article::approved()
            ->with('author')
            ->latest('published_at')
            ->take(3)
            ->get();
        $spotlights = MemberSpotlight::with('user.profile')
            ->where('is_published', true)
            ->latest('month')
            ->take(12)
            ->get();

        $speakerCalls = SpeakerCall::with('event')
            ->where('status', SpeakerCall::STATUS_OPEN)
            ->where(function ($query): void {
                $query->whereNull('opens_at')->orWhereDate('opens_at', '<=', today());
            })
            ->where(function ($query): void {
                $query->whereNull('closes_at')->orWhereDate('closes_at', '>=', today());
            })
            ->latest()
            ->take(2)
            ->get();

        return view('home', compact(
            'stats', 'members', 'hubs', 'events', 'opportunities', 'chapters', 'articles', 'speakerCalls', 'spotlights'
        ));
    }
}
