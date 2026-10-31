<?php

declare(strict_types=1);

return [
    'subscription_type' => 'default',

    'trial_days' => (int) env('BILLING_TRIAL_DAYS', 14),
];
