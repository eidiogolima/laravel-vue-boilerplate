<?php

declare(strict_types=1);

namespace App\Http\Controllers\Billing;

use App\Actions\Billing\CreateBillingPortalSessionAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Billing\OpenBillingPortalRequest;
use App\Models\Team;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

class BillingPortalController extends Controller
{
    public function store(OpenBillingPortalRequest $request, Team $team, CreateBillingPortalSessionAction $createBillingPortalSession): Response
    {
        return Inertia::location($createBillingPortalSession->handle($team));
    }
}
