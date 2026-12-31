<?php

declare(strict_types=1);

namespace App\Modules\EmailTemplates\Providers;

use App\Modules\EmailTemplates\Enums\EmailTemplate;
use App\Modules\EmailTemplates\Policies\EmailTemplatePolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class EmailTemplatesServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::policy(EmailTemplate::class, EmailTemplatePolicy::class);
    }
}
