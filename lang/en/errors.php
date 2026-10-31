<?php

declare(strict_types=1);

return [
    'google' => [
        'login_cancelled' => 'Google sign-in was cancelled.',
        'login_failed' => 'We could not sign you in with Google. Please try again.',
        'email_not_verified' => 'Your Google email is not verified. Verify it with Google and try again.',
    ],
    'user' => [
        'cannot_change_own_role' => 'You cannot remove your own administrator access.',
    ],
    'http' => [
        'page_expired' => 'Your session has expired. Please try again.',
    ],
    'notifications' => [
        'invalid_level' => 'Invalid alert level. Use one of: :levels.',
    ],
    'team' => [
        'member_already_exists' => 'This user already belongs to the team.',
        'invitation_expired' => 'This invitation has expired.',
        'invitation_email_mismatch' => 'This invitation was sent to a different email address.',
    ],
    'billing' => [
        'plan_not_available' => 'This plan cannot be selected right now.',
        'too_many_members' => 'This plan allows up to :limit members. Remove members before switching.',
        'member_limit_reached' => 'Your plan has reached its member limit. Upgrade the plan to invite more people.',
    ],
    'plans' => [
        'has_subscribers' => 'This plan has subscribers. Deactivate it instead of deleting it.',
    ],
];
