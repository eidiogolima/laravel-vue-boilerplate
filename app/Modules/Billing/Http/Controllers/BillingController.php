<?php

declare(strict_types=1);

namespace App\Modules\Billing\Http\Controllers;

use App\Modules\Billing\Actions\ListTeamInvoicesAction;
use App\Modules\Billing\Actions\Plans\ListPlansAction;
use App\Modules\Billing\Actions\ResolveTeamPlanAction;
use App\Modules\Billing\Http\Requests\ShowBillingRequest;
use App\Modules\Billing\Http\Resources\InvoiceResource;
use App\Modules\Billing\Http\Resources\PlanResource;
use App\Modules\Shared\Http\Controllers\Controller;
use App\Modules\Teams\Http\Resources\TeamResource;
use App\Modules\Teams\Models\Team;
use Inertia\Inertia;
use Inertia\Response;

class BillingController extends Controller
{
    public function show(
        ShowBillingRequest $request,
        Team $team,
        ResolveTeamPlanAction $resolveTeamPlan,
        ListPlansAction $listPlans,
        ListTeamInvoicesAction $listTeamInvoices,
    ): Response {
        $subscription = $team->subscription((string) config('billing.subscription_type'));

        return Inertia::render('billing/Show', [
            'team' => TeamResource::make($team)->resolve($request),
            'currentPlan' => PlanResource::make($resolveTeamPlan->handle($team))->resolve($request),
            'plans' => PlanResource::collection($listPlans->handle(onlyActive: true, perPage: 12)),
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
