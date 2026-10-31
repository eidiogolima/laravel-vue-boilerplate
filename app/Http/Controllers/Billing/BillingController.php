<?php

declare(strict_types=1);

namespace App\Http\Controllers\Billing;

use App\Actions\Billing\ListTeamInvoicesAction;
use App\Actions\Billing\ResolveTeamPlanAction;
use App\Enums\BillingPlan;
use App\Http\Controllers\Controller;
use App\Http\Requests\Billing\ShowBillingRequest;
use App\Http\Resources\BillingPlanResource;
use App\Http\Resources\InvoiceResource;
use App\Http\Resources\TeamResource;
use App\Models\Team;
use Inertia\Inertia;
use Inertia\Response;

class BillingController extends Controller
{
    public function show(
        ShowBillingRequest $request,
        Team $team,
        ResolveTeamPlanAction $resolveTeamPlan,
        ListTeamInvoicesAction $listTeamInvoices,
    ): Response {
        $subscription = $team->subscription((string) config('billing.subscription_type'));

        return Inertia::render('billing/Show', [
            'team' => TeamResource::make($team)->resolve($request),
            'currentPlan' => $resolveTeamPlan->handle($team)->value,
            'plans' => BillingPlanResource::collection(BillingPlan::cases())->resolve($request),
            'subscription' => $subscription === null ? null : [
                'on_trial' => $subscription->onTrial(),
                'on_grace_period' => $subscription->onGracePeriod(),
                'trial_ends_at' => $subscription->trial_ends_at?->toIso8601String(),
                'ends_at' => $subscription->ends_at?->toIso8601String(),
                'is_past_due' => $subscription->pastDue(),
            ],
            'canManageBilling' => $request->user()->can('manageBilling', $team),
            'hasStripeCustomer' => $team->hasStripeId(),
            'invoices' => InvoiceResource::collection($listTeamInvoices->handle($team, $request->invoicesPage())),
        ]);
    }
}
