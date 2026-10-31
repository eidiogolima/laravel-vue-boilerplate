<?php

declare(strict_types=1);

return [
    'error_log' => [
        'resolved' => 'Error marked as resolved.',
        'reopened' => 'Error reopened.',
        'deleted' => 'Error log deleted.',
    ],
    'notifications' => [
        'all_marked_as_read' => 'All notifications were marked as read.',
        'deleted' => 'Notification deleted.',
        'system_alert_sent' => 'Alert sent to :count user(s).',
        'samples' => [
            'welcome' => [
                'title' => 'Welcome!',
                'message' => 'Your account was created successfully. Explore the dashboard to get started.',
            ],
            'maintenance' => [
                'title' => 'Scheduled maintenance',
                'message' => 'The system will be unavailable on Sunday, from 2 AM to 4 AM.',
            ],
        ],
    ],
    'team' => [
        'personal_name' => ":name's Team",
        'created' => 'Team created.',
        'updated' => 'Team updated.',
        'deleted' => 'Team deleted.',
        'switched' => 'Switched to :team.',
        'left' => 'You left the team.',
        'member_role_updated' => 'Member role updated.',
        'member_removed' => 'Member removed from the team.',
        'invitation_sent' => 'Invitation sent to :email.',
        'invitation_cancelled' => 'Invitation cancelled.',
        'invitation_accepted' => 'You joined :team.',
        'invitation_mail' => [
            'subject' => 'You have been invited to join :team',
            'line' => ':inviter invited you to join the :team team.',
            'action' => 'Accept invitation',
            'outro' => 'If you did not expect this invitation, you can ignore this email.',
        ],
    ],
    'email_templates' => [
        'test_sent' => 'Test email sent to :email.',
        'team_invitation' => [
            'name' => 'Team invitation',
            'description' => 'Sent when someone is invited to join a team.',
        ],
        'verify_email' => [
            'name' => 'Email verification',
            'description' => 'Sent to confirm the email address of a new account.',
        ],
        'payment_failed' => [
            'name' => 'Payment failed',
            'description' => 'Sent to the team owner when a subscription payment fails.',
        ],
        'reset_password' => [
            'name' => 'Password reset',
            'description' => 'Sent when a user asks to reset their password.',
        ],
    ],
    'billing' => [
        'plan_changed' => 'Plan changed.',
        'subscription_cancelled' => 'Subscription cancelled. You keep access until the end of the billing period.',
        'subscription_resumed' => 'Subscription resumed.',
        'payment_failed_mail' => [
            'subject' => 'Payment failed for :team',
            'line' => 'We could not process the latest payment for the :team subscription. Update your payment method to keep your plan active.',
            'action' => 'Update payment method',
            'outro' => 'If you already fixed this, you can ignore this email.',
        ],
    ],
    'plans' => [
        'created' => 'Plan created.',
        'updated' => 'Plan updated.',
        'deleted' => 'Plan deleted.',
        'default_changed' => 'Default plan changed.',
    ],
    'subscriptions' => [
        'cancelled' => 'Subscription cancelled.',
        'resumed' => 'Subscription resumed.',
        'plan_changed' => 'Subscription plan changed.',
    ],
];
