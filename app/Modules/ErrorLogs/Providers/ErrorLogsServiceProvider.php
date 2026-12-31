<?php

declare(strict_types=1);

namespace App\Modules\ErrorLogs\Providers;

use App\Modules\ErrorLogs\Models\ErrorLog;
use App\Modules\ErrorLogs\Policies\ErrorLogPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class ErrorLogsServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::policy(ErrorLog::class, ErrorLogPolicy::class);
    }
}
