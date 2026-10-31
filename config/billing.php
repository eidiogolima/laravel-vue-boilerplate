<?php

declare(strict_types=1);

return [
    'subscription_type' => 'default',

    'trial_days' => (int) env('BILLING_TRIAL_DAYS', 14),

    'plans' => [
        'free' => [
            'price_id' => null,
            'monthly_amount' => 0,
            'member_limit' => 3,
        ],
        'pro' => [
            'price_id' => env('STRIPE_PRICE_PRO'),
            'monthly_amount' => 2900,
            'member_limit' => 10,
        ],
        'business' => [
            'price_id' => env('STRIPE_PRICE_BUSINESS'),
            'monthly_amount' => 9900,
            'member_limit' => null,
        ],
    ],
];
