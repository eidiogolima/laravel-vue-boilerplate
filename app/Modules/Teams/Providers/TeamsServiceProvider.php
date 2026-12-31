<?php

declare(strict_types=1);

namespace App\Modules\Teams\Providers;

use App\Modules\Teams\Models\Team;
use App\Modules\Teams\Models\TeamInvitation;
use App\Modules\Teams\Policies\TeamInvitationPolicy;
use App\Modules\Teams\Policies\TeamPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class TeamsServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::policy(Team::class, TeamPolicy::class);
        Gate::policy(TeamInvitation::class, TeamInvitationPolicy::class);
    }
}
