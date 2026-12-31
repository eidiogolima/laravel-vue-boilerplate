<?php

declare(strict_types=1);

use App\Modules\Auth\Providers\AuthServiceProvider;
use App\Modules\Billing\Providers\BillingServiceProvider;
use App\Modules\EmailTemplates\Providers\EmailTemplatesServiceProvider;
use App\Modules\ErrorLogs\Providers\ErrorLogsServiceProvider;
use App\Modules\Integrations\Providers\IntegrationsServiceProvider;
use App\Modules\Notifications\Providers\NotificationsServiceProvider;
use App\Modules\Teams\Providers\TeamsServiceProvider;
use App\Modules\Users\Providers\UsersServiceProvider;
use App\Providers\AppServiceProvider;

return [
    AppServiceProvider::class,

    UsersServiceProvider::class,
    TeamsServiceProvider::class,
    BillingServiceProvider::class,
    NotificationsServiceProvider::class,
    EmailTemplatesServiceProvider::class,
    ErrorLogsServiceProvider::class,
    IntegrationsServiceProvider::class,
    AuthServiceProvider::class,
];
