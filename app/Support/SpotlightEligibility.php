<?php

namespace App\Support;

use App\Models\EventRegistration;
use App\Models\SpeakerSubmission;
use App\Models\User;

class SpotlightEligibility
{
    public const MINIMUM_COMPLETION = 80;

    public static function isEligible(User $user): bool
    {
        return ($user->profile?->completionPercentage() ?? 0) >= self::MINIMUM_COMPLETION
            && self::hasParticipated($user);
    }

    public static function hasParticipated(User $user): bool
    {
        return $user->chapters()->exists()
            || $user->eventRegistrations()->whereIn('status', [
                EventRegistration::STATUS_REGISTERED,
                EventRegistration::STATUS_WAITLISTED,
            ])->exists()
            || $user->opportunityApplications()->exists()
            || SpeakerSubmission::where('user_id', $user->id)->exists()
            || $user->mentorshipRequest()->exists();
    }

    /**
     * @return array<int, array{label: string, done: bool, url: string}>
     */
    public static function requirements(User $user): array
    {
        return [
            [
                'label' => 'Complete at least '.self::MINIMUM_COMPLETION.'% of your profile',
                'done' => ($user->profile?->completionPercentage() ?? 0) >= self::MINIMUM_COMPLETION,
                'url' => route('profile.edit'),
            ],
            [
                'label' => 'Join a chapter',
                'done' => $user->chapters()->exists(),
                'url' => route('chapters'),
            ],
            [
                'label' => 'Register for an event',
                'done' => $user->eventRegistrations()->whereIn('status', [
                    EventRegistration::STATUS_REGISTERED,
                    EventRegistration::STATUS_WAITLISTED,
                ])->exists(),
                'url' => route('events'),
            ],
            [
                'label' => 'Apply to an opportunity or submit a talk',
                'done' => $user->opportunityApplications()->exists()
                    || SpeakerSubmission::where('user_id', $user->id)->exists(),
                'url' => route('opportunities'),
            ],
            [
                'label' => 'Request a mentor or become one',
                'done' => $user->mentorshipRequest()->exists(),
                'url' => route('mentorship.index'),
            ],
        ];
    }
}
