<?php

declare(strict_types=1);

namespace App\Providers;

use App\Enums\EmailTemplate;
use App\Enums\Integration;
use App\Models\Team;
use App\Policies\EmailTemplatePolicy;
use App\Policies\IntegrationPolicy;
use App\Policies\SubscriptionPolicy;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Laravel\Cashier\Cashier;
use Laravel\Cashier\Subscription;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();

        Cashier::useCustomerModel(Team::class);

        Gate::policy(EmailTemplate::class, EmailTemplatePolicy::class);
        Gate::policy(Integration::class, IntegrationPolicy::class);
        Gate::policy(Subscription::class, SubscriptionPolicy::class);
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
