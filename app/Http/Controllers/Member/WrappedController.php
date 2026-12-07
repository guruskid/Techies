<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Services\Wrapped\WrappedReport;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WrappedController extends Controller
{
    public function __construct(private readonly WrappedReport $report) {}

    /**
     * Show the signed-in member's year in review.
     */
    public function show(Request $request, ?int $year = null): View
    {
        $user = $request->user();
        $years = $this->report->years($user);
        $year = $year ?: (int) now()->year;

        abort_unless(in_array($year, $years, true), 404);

        return view('member.wrapped', [
            'user' => $user,
            'years' => $years,
            'year' => $year,
            'report' => $this->report->build($user, $year),
            'shareUrl' => $this->report->shareUrl($user, $year),
        ]);
    }
}
