<?php

namespace App\Http\Controllers;

use App\Models\UserProfile;
use App\Services\Wrapped\WrappedReport;
use Illuminate\View\View;

class PublicWrappedController extends Controller
{
    public function __construct(private readonly WrappedReport $report) {}

    /**
     * Show a member's publicly shared year in review.
     */
    public function show(string $username, ?int $year = null): View
    {
        $profile = UserProfile::where('username', $username)->firstOrFail();
        $user = $profile->user;

        abort_unless($user && $user->status === 'active', 404);

        // Visibility is a paid-member benefit.
        abort_unless($profile->is_public && $user->hasActiveMembership(), 404);

        $years = $this->report->years($user);
        $year = $year ?: (int) now()->year;

        abort_unless(in_array($year, $years, true), 404);

        return view('pages.public-wrapped', [
            'user' => $user,
            'profile' => $profile,
            'years' => $years,
            'year' => $year,
            'report' => $this->report->build($user, $year),
        ]);
    }
}
