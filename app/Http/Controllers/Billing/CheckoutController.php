<?php

declare(strict_types=1);

namespace App\Http\Controllers\Billing;

use App\Actions\Billing\CreateCheckoutSessionAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Billing\StartCheckoutRequest;
use App\Models\Team;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

class CheckoutController extends Controller
{
    public function store(StartCheckoutRequest $request, Team $team, CreateCheckoutSessionAction $createCheckoutSession): Response
    {
        return Inertia::location($createCheckoutSession->handle($team, $request->plan()));
    }
}
