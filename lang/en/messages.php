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
    'integrations' => [
        'stripe' => [
            'name' => 'Stripe',
            'description' => 'Subscription billing, checkout and invoices for teams.',
            'requirements' => [
                'stripe_key' => 'Publishable API key',
                'stripe_secret' => 'Secret API key',
                'stripe_webhook_secret' => 'Webhook signing secret',
                'stripe_paid_plan' => 'At least one paid plan created in Stripe',
            ],
            'activation_steps' => [
                'Open the Stripe dashboard and copy the publishable and secret API keys.',
                'Add STRIPE_KEY and STRIPE_SECRET to the .env file.',
                'Create a webhook endpoint pointing to /stripe/webhook and copy its signing secret into STRIPE_WEBHOOK_SECRET.',
                'Create at least one paid plan in Admin > Plans so it is synchronized with Stripe.',
                'Run php artisan config:clear to apply the changes.',
            ],
            'deactivation_steps' => [
                'Cancel or migrate the active subscriptions in Admin > Subscriptions.',
                'Remove STRIPE_KEY, STRIPE_SECRET and STRIPE_WEBHOOK_SECRET from the .env file.',
                'Disable the webhook endpoint in the Stripe dashboard.',
                'Run php artisan config:clear to apply the changes.',
            ],
        ],
        'google' => [
            'name' => 'Google sign-in',
            'description' => 'Lets people sign in and register with their Google account.',
            'requirements' => [
                'google_client_id' => 'OAuth client ID',
                'google_client_secret' => 'OAuth client secret',
            ],
            'activation_steps' => [
                'In the Google Cloud console, create an OAuth client of type Web application.',
                'Add /auth/google/callback of your application URL as an authorized redirect URI.',
                'Set GOOGLE_CLIENT_ID and GOOGLE_CLIENT_SECRET in the .env file.',
                'Run php artisan config:clear to apply the changes.',
            ],
            'deactivation_steps' => [
                'Remove GOOGLE_CLIENT_ID and GOOGLE_CLIENT_SECRET from the .env file.',
                'Run php artisan config:clear to apply the changes.',
                'Optionally delete the OAuth client in the Google Cloud console.',
                'People who only sign in with Google must reset their password to keep access.',
            ],
        ],
        'mail' => [
            'name' => 'Email delivery',
            'description' => 'Sends verification, password reset, invitation and billing emails.',
            'requirements' => [
                'mail_mailer' => 'Mail provider other than log or array',
                'mail_sender' => 'Custom sender address',
                'mail_host' => 'SMTP host that is not local',
            ],
            'activation_steps' => [
                'Choose a provider (SMTP, Resend, Postmark or SES) and get its credentials.',
                'Set MAIL_MAILER and the provider credentials, such as MAIL_HOST, MAIL_PORT, MAIL_USERNAME and MAIL_PASSWORD, in the .env file.',
                'Set MAIL_FROM_ADDRESS to a sender verified with your provider.',
                'Run php artisan config:clear and send a test from Admin > Email templates.',
            ],
            'deactivation_steps' => [
                'Set MAIL_MAILER=log in the .env file to stop sending real emails.',
                'Run php artisan config:clear to apply the changes.',
                'Verification, password reset and invitation emails will no longer reach people.',
            ],
        ],
    ],
];
