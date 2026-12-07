<?php

namespace App\Services\Wrapped;

use App\Models\Article;
use App\Models\Certificate;
use App\Models\Chapter;
use App\Models\EventRegistration;
use App\Models\GrantApplication;
use App\Models\IntroRequest;
use App\Models\LoungePost;
use App\Models\LoungeReply;
use App\Models\MentorshipRequest;
use App\Models\OpportunityApplication;
use App\Models\ShowcaseProject;
use App\Models\SpeakerSubmission;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class WrappedReport
{
    /**
     * Years a member can recap, newest first.
     *
     * @return array<int, int>
     */
    public function years(User $user): array
    {
        $joinedYear = (int) ($user->created_at?->year ?? now()->year);
        $currentYear = (int) now()->year;

        if ($joinedYear > $currentYear) {
            $joinedYear = $currentYear;
        }

        return range($currentYear, $joinedYear);
    }

    /**
     * Build the year-in-review report for a member.
     *
     * @return array<string, mixed>
     */
    public function build(User $user, int $year): array
    {
        $start = Carbon::create($year, 1, 1)->startOfDay();
        $end = Carbon::create($year, 12, 31)->endOfDay();

        $eventRegistrations = EventRegistration::query()
            ->where('user_id', $user->id)
            ->whereIn('status', [EventRegistration::STATUS_REGISTERED, EventRegistration::STATUS_WAITLISTED])
            ->whereBetween('created_at', [$start, $end])
            ->with('event')
            ->get();

        $attendedEvents = EventRegistration::query()
            ->where('user_id', $user->id)
            ->whereNotNull('checked_in_at')
            ->whereBetween('checked_in_at', [$start, $end])
            ->with('event')
            ->get();

        $applications = OpportunityApplication::query()
            ->where('user_id', $user->id)
            ->where(function ($query) use ($start, $end): void {
                $query->whereBetween('applied_at', [$start, $end])
                    ->orWhere(function ($query) use ($start, $end): void {
                        $query->whereNull('applied_at')->whereBetween('created_at', [$start, $end]);
                    });
            })
            ->with('opportunity')
            ->get();

        $articles = Article::query()
            ->where('user_id', $user->id)
            ->where('status', Article::STATUS_APPROVED)
            ->whereBetween('published_at', [$start, $end])
            ->orderBy('published_at')
            ->get();

        $chapters = $user->chapters()
            ->withPivot('created_at')
            ->wherePivotBetween('created_at', [$start, $end])
            ->get();

        $certificates = Certificate::query()
            ->where('user_id', $user->id)
            ->whereBetween('issued_at', [$start, $end])
            ->orderBy('issued_at')
            ->get();

        $talks = SpeakerSubmission::query()
            ->where('user_id', $user->id)
            ->whereBetween('created_at', [$start, $end])
            ->with('speakerCall')
            ->get();

        $mentorship = MentorshipRequest::query()
            ->where('user_id', $user->id)
            ->where('status', MentorshipRequest::STATUS_MATCHED)
            ->whereBetween('matched_at', [$start, $end])
            ->get();

        $introductions = IntroRequest::query()
            ->where('requester_id', $user->id)
            ->where('status', IntroRequest::STATUS_COMPLETED)
            ->where(function ($query) use ($start, $end): void {
                $query->whereBetween('handled_at', [$start, $end])
                    ->orWhere(function ($query) use ($start, $end): void {
                        $query->whereNull('handled_at')->whereBetween('created_at', [$start, $end]);
                    });
            })
            ->get();

        $posts = LoungePost::query()
            ->where('user_id', $user->id)
            ->whereBetween('created_at', [$start, $end])
            ->get();

        $replies = LoungeReply::query()
            ->where('user_id', $user->id)
            ->whereBetween('created_at', [$start, $end])
            ->get();

        $grants = GrantApplication::query()
            ->where('user_id', $user->id)
            ->whereBetween('created_at', [$start, $end])
            ->with('grant')
            ->get();

        $projects = ShowcaseProject::query()
            ->where('user_id', $user->id)
            ->where('status', ShowcaseProject::STATUS_APPROVED)
            ->whereBetween('created_at', [$start, $end])
            ->get();

        $referrals = $user->referrals()
            ->whereBetween('created_at', [$start, $end])
            ->get();

        $stats = [
            'events' => $eventRegistrations->count(),
            'attended' => $attendedEvents->count(),
            'opportunities' => $applications->count(),
            'articles' => $articles->count(),
            'chapters' => $chapters->count(),
            'certificates' => $certificates->count(),
            'talks' => $talks->count(),
            'mentorship' => $mentorship->count(),
            'introductions' => $introductions->count(),
            'posts' => $posts->count(),
            'replies' => $replies->count(),
            'grants' => $grants->count(),
            'projects' => $projects->count(),
            'referrals' => $referrals->count(),
        ];

        $stats['total'] = array_sum($stats);
        $stats['connections'] = $stats['mentorship'] + $stats['introductions'] + $stats['referrals'];
        $stats['community'] = $stats['posts'] + $stats['replies'];

        $months = $this->monthBuckets([
            ...$eventRegistrations->pluck('created_at')->all(),
            ...$applications->map(fn (OpportunityApplication $application) => $application->applied_at ?: $application->created_at)->all(),
            ...$articles->pluck('published_at')->all(),
            ...$certificates->pluck('issued_at')->all(),
            ...$talks->pluck('created_at')->all(),
            ...$posts->pluck('created_at')->all(),
            ...$replies->pluck('created_at')->all(),
            ...$grants->pluck('created_at')->all(),
            ...$projects->pluck('created_at')->all(),
            ...$mentorship->pluck('matched_at')->all(),
            ...$introductions->map(fn (IntroRequest $request) => $request->handled_at ?: $request->created_at)->all(),
            ...$referrals->pluck('created_at')->all(),
            ...$chapters->map(fn ($chapter) => $chapter->pivot?->created_at)->all(),
        ]);

        $busiestMonth = collect($months)->sortDesc()->keys()->first();
        $busiestCount = $months[$busiestMonth] ?? 0;

        return [
            'year' => $year,
            'stats' => $stats,
            'months' => $months,
            'busiest_month' => $busiestCount > 0 ? [
                'number' => (int) $busiestMonth,
                'name' => Carbon::create($year, (int) $busiestMonth, 1)->format('F'),
                'count' => $busiestCount,
            ] : null,
            'persona' => $this->persona($stats),
            'highlights' => $this->highlights(
                $eventRegistrations,
                $articles,
                $chapters,
                $certificates,
                $talks,
                $posts,
                $projects,
            ),
            'profile_completion' => $user->profile?->completionPercentage() ?? 0,
            'member_since' => $user->membership_paid_at?->format('M Y')
                ?? $user->created_at?->format('M Y'),
            'top_skill' => $user->skills()->orderBy('name')->value('name'),
            'top_interest' => $user->interests()->orderBy('name')->value('name'),
        ];
    }

    /**
     * The public share URL for a recap, only when the member can publish profiles.
     */
    public function shareUrl(User $user, int $year): ?string
    {
        $profile = $user->profile;

        if (! $profile?->username || ! $profile->is_public || ! $user->hasActiveMembership()) {
            return null;
        }

        return route('wrapped.public', [
            'username' => $profile->username,
            'year' => $year,
        ]);
    }

    /**
     * Pick a member archetype from their activity for the year.
     *
     * @param  array<string, int>  $stats
     * @return array<string, string>
     */
    public function persona(array $stats): array
    {
        $scores = [
            'regular' => ($stats['events'] * 2) + ($stats['attended'] * 3),
            'storyteller' => $stats['articles'] * 4,
            'speaker' => $stats['talks'] * 4,
            'connector' => ($stats['mentorship'] * 3) + ($stats['introductions'] * 3) + ($stats['referrals'] * 2),
            'builder' => ($stats['projects'] * 4) + ($stats['grants'] * 2),
            'pillar' => ($stats['posts'] * 3) + ($stats['replies'] * 2) + ($stats['chapters'] * 2),
        ];

        arsort($scores);
        $key = array_key_first($scores);

        if (($scores[$key] ?? 0) === 0) {
            return [
                'key' => 'explorer',
                'title' => 'The Explorer',
                'tagline' => 'Your next chapter is just beginning.',
                'description' => 'You joined the community this year. Next year is yours to build, learn and connect.',
                'emoji' => '🧭',
            ];
        }

        return match ($key) {
            'storyteller' => [
                'key' => 'storyteller',
                'title' => 'The Storyteller',
                'tagline' => 'You turned experience into words the community could learn from.',
                'description' => 'Your articles gave people something to read, share and carry into their own work.',
                'emoji' => '✍️',
            ],
            'speaker' => [
                'key' => 'speaker',
                'title' => 'The Speaker',
                'tagline' => 'You stepped up and shared what you know.',
                'description' => 'Your talks and proposals put hard-won knowledge on the stage for everyone else.',
                'emoji' => '🎤',
            ],
            'connector' => [
                'key' => 'connector',
                'title' => 'The Connector',
                'tagline' => 'You brought people together and opened doors.',
                'description' => 'Mentorship, introductions and referrals are how communities become networks. You did that.',
                'emoji' => '🤝',
            ],
            'builder' => [
                'key' => 'builder',
                'title' => 'The Builder',
                'tagline' => 'You shipped, applied and turned ideas into projects.',
                'description' => 'You spent the year making things real and putting your work in front of the community.',
                'emoji' => '🛠️',
            ],
            'pillar' => [
                'key' => 'pillar',
                'title' => 'The Community Pillar',
                'tagline' => 'You kept the conversation alive.',
                'description' => 'Chapters and the lounge are better because you showed up, posted and replied.',
                'emoji' => '🌱',
            ],
            default => [
                'key' => 'regular',
                'title' => 'The Regular',
                'tagline' => 'You showed up, again and again.',
                'description' => 'The community runs on people who keep coming back. This year, that was you.',
                'emoji' => '🎟️',
            ],
        };
    }

    /**
     * Public-safe highlights for the recap.
     *
     * @param  Collection<int, EventRegistration>  $eventRegistrations
     * @param  Collection<int, Article>  $articles
     * @param  Collection<int, Chapter>  $chapters
     * @param  Collection<int, Certificate>  $certificates
     * @param  Collection<int, SpeakerSubmission>  $talks
     * @param  Collection<int, LoungePost>  $posts
     * @param  Collection<int, ShowcaseProject>  $projects
     * @return array<string, array<int, array{title: string, meta: ?string, url: ?string}>>
     */
    private function highlights(
        $eventRegistrations,
        $articles,
        $chapters,
        $certificates,
        $talks,
        $posts,
        $projects,
    ): array {
        return [
            'events' => $eventRegistrations
                ->filter(fn (EventRegistration $registration) => $registration->event !== null)
                ->map(fn (EventRegistration $registration) => [
                    'title' => $registration->event->title,
                    'meta' => $registration->event->start_date?->format('M j, Y'),
                    'url' => route('events.show', $registration->event->slug),
                ])->values()->all(),
            'articles' => $articles
                ->map(fn (Article $article) => [
                    'title' => $article->title,
                    'meta' => $article->published_at?->format('M j, Y'),
                    'url' => route('articles.show', $article),
                ])->values()->all(),
            'chapters' => $chapters
                ->map(fn ($chapter) => [
                    'title' => $chapter->name,
                    'meta' => $chapter->location,
                    'url' => route('chapters.show', $chapter->slug),
                ])->values()->all(),
            'certificates' => $certificates
                ->map(fn (Certificate $certificate) => [
                    'title' => $certificate->title,
                    'meta' => Certificate::TYPES[$certificate->type] ?? ucfirst($certificate->type),
                    'url' => route('certificates.show', $certificate->certificate_number),
                ])->values()->all(),
            'talks' => $talks
                ->map(fn (SpeakerSubmission $talk) => [
                    'title' => $talk->title,
                    'meta' => $talk->speakerCall?->title,
                    'url' => $talk->speakerCall
                        ? route('speaker-calls.show', $talk->speakerCall->slug)
                        : route('speaker-calls.index'),
                ])->values()->all(),
            'community' => $posts
                ->map(fn (LoungePost $post) => [
                    'title' => $post->title,
                    'meta' => $post->category ? ucfirst($post->category) : null,
                    'url' => route('lounge.show', $post),
                ])->values()->all(),
            'projects' => $projects
                ->map(fn (ShowcaseProject $project) => [
                    'title' => $project->title,
                    'meta' => is_array($project->stack) && $project->stack !== []
                        ? implode(', ', $project->stack)
                        : null,
                    'url' => route('projects.index'),
                ])->values()->all(),
        ];
    }

    /**
     * @param  array<int, mixed>  $dates
     * @return array<int, int>
     */
    private function monthBuckets(array $dates): array
    {
        $months = array_fill(1, 12, 0);

        foreach ($dates as $date) {
            if (! $date) {
                continue;
            }

            $months[(int) Carbon::parse($date)->format('n')]++;
        }

        return $months;
    }
}
