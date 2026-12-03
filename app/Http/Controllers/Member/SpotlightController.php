<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Support\AuditLogger;
use App\Support\SpotlightEligibility;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SpotlightController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user();
        $spotlight = $user->spotlight;
        $eligible = SpotlightEligibility::isEligible($user);
        $requirements = $eligible ? [] : SpotlightEligibility::requirements($user);

        return view('member.spotlight', compact('spotlight', 'eligible', 'requirements'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        abort_unless(SpotlightEligibility::isEligible($user), 403);

        if ($user->spotlight()->exists()) {
            return back()->with('error', 'You have already submitted your one member spotlight.');
        }

        $data = $this->validateSpotlight($request);
        $spotlight = $user->spotlight()->create($data + [
            'month' => now()->format('Y-m'),
            'is_published' => false,
        ]);

        AuditLogger::log('spotlight.submitted', $spotlight, ['user' => $user->name]);

        return redirect()->route('spotlight.show')->with('success', 'Your spotlight has been sent for review. It will appear on the homepage once an admin publishes it.');
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $spotlight = $user->spotlight()->first();

        abort_unless($spotlight && ! $spotlight->is_published, 403);

        $spotlight->update($this->validateSpotlight($request));
        AuditLogger::log('spotlight.updated', $spotlight, ['user' => $user->name]);

        return redirect()->route('spotlight.show')->with('success', 'Your spotlight has been updated and is still awaiting review.');
    }

    /**
     * @return array<string, string>
     */
    private function validateSpotlight(Request $request): array
    {
        return $request->validate([
            'quote' => ['required', 'string', 'max:1000'],
            'achievement' => ['required', 'string', 'max:1000'],
        ]);
    }
}
