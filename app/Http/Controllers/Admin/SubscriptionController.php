<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Actions\Billing\CancelTeamSubscriptionAction;
use App\Actions\Billing\CancelTeamSubscriptionNowAction;
use App\Actions\Billing\ResumeTeamSubscriptionAction;
use App\Actions\Billing\SwapTeamSubscriptionAction;
use App\Actions\Plans\ListPlansAction;
use App\Actions\Subscriptions\ListSubscriptionsAction;
use App\Enums\SubscriptionStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Subscriptions\CancelSubscriptionRequest;
use App\Http\Requests\Admin\Subscriptions\ChangeSubscriptionPlanRequest;
use App\Http\Requests\Admin\Subscriptions\IndexSubscriptionRequest;
use App\Http\Requests\Admin\Subscriptions\ResumeSubscriptionRequest;
use App\Http\Resources\AdminSubscriptionResource;
use App\Http\Resources\PlanResource;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;
use Laravel\Cashier\Subscription;

class SubscriptionController extends Controller
{
    public function index(IndexSubscriptionRequest $request, ListSubscriptionsAction $listSubscriptions, ListPlansAction $listPlans): Response
    {
        return Inertia::render('admin/subscriptions/Index', [
            'subscriptions' => AdminSubscriptionResource::collection($listSubscriptions->handle($request->search(), $request->status())),
            'plans' => PlanResource::collection($listPlans->handle(onlyActive: true, perPage: 100))->resolve($request),
            'filters' => [
                'search' => $request->search() ?? '',
                'status' => $request->status()->value ?? '',
            ],
            'statuses' => array_column(SubscriptionStatus::cases(), 'value'),
        ]);
    }

    public function cancel(
        CancelSubscriptionRequest $request,
        Subscription $subscription,
        CancelTeamSubscriptionAction $cancelAtPeriodEnd,
        CancelTeamSubscriptionNowAction $cancelNow,
    ): RedirectResponse {
        $request->immediately()
            ? $cancelNow->handle($subscription->owner)
            : $cancelAtPeriodEnd->handle($subscription->owner);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('messages.subscriptions.cancelled')]);

        return back();
    }

    public function resume(ResumeSubscriptionRequest $request, Subscription $subscription, ResumeTeamSubscriptionAction $resumeTeamSubscription): RedirectResponse
    {
        $resumeTeamSubscription->handle($subscription->owner);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('messages.subscriptions.resumed')]);

        return back();
    }

    public function update(ChangeSubscriptionPlanRequest $request, Subscription $subscription, SwapTeamSubscriptionAction $swapTeamSubscription): RedirectResponse
    {
        $swapTeamSubscription->handle($subscription->owner, $request->plan());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('messages.subscriptions.plan_changed')]);

        return back();
    }
}
