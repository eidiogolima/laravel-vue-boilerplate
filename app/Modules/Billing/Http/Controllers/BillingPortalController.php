<?php

declare(strict_types=1);

namespace App\Modules\Billing\Http\Controllers;

use App\Modules\Billing\Actions\CreateBillingPortalSessionAction;
use App\Modules\Billing\Http\Requests\OpenBillingPortalRequest;
use App\Modules\Shared\Http\Controllers\Controller;
use App\Modules\Teams\Models\Team;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

class BillingPortalController extends Controller
{
    public function store(OpenBillingPortalRequest $request, Team $team, CreateBillingPortalSessionAction $createBillingPortalSession): Response
    {
        return Inertia::location($createBillingPortalSession->handle($team));
    }
}
