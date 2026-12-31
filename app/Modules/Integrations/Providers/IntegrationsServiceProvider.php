<?php

declare(strict_types=1);

namespace App\Modules\Integrations\Providers;

use App\Modules\Integrations\Enums\Integration;
use App\Modules\Integrations\Policies\IntegrationPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class IntegrationsServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::policy(Integration::class, IntegrationPolicy::class);
    }
}
