<?php

declare(strict_types=1);

namespace App\Modules\Billing\Http\Controllers;

use App\Modules\Billing\Actions\CreateCheckoutSessionAction;
use App\Modules\Billing\Http\Requests\StartCheckoutRequest;
use App\Modules\Shared\Http\Controllers\Controller;
use App\Modules\Teams\Models\Team;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

class CheckoutController extends Controller
{
    public function store(StartCheckoutRequest $request, Team $team, CreateCheckoutSessionAction $createCheckoutSession): Response
    {
        return Inertia::location($createCheckoutSession->handle($team, $request->plan()));
    }
}
