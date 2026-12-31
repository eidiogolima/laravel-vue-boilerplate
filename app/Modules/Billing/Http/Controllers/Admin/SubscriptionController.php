<?php

declare(strict_types=1);

namespace App\Modules\Billing\Http\Controllers\Admin;

use App\Modules\Billing\Actions\CancelTeamSubscriptionAction;
use App\Modules\Billing\Actions\CancelTeamSubscriptionNowAction;
use App\Modules\Billing\Actions\Plans\ListPlansAction;
use App\Modules\Billing\Actions\ResumeTeamSubscriptionAction;
use App\Modules\Billing\Actions\Subscriptions\ListSubscriptionsAction;
use App\Modules\Billing\Actions\SwapTeamSubscriptionAction;
use App\Modules\Billing\Enums\SubscriptionStatus;
use App\Modules\Billing\Http\Requests\Admin\Subscriptions\CancelSubscriptionRequest;
use App\Modules\Billing\Http\Requests\Admin\Subscriptions\ChangeSubscriptionPlanRequest;
use App\Modules\Billing\Http\Requests\Admin\Subscriptions\IndexSubscriptionRequest;
use App\Modules\Billing\Http\Requests\Admin\Subscriptions\ResumeSubscriptionRequest;
use App\Modules\Billing\Http\Resources\AdminSubscriptionResource;
use App\Modules\Billing\Http\Resources\PlanResource;
use App\Modules\Shared\Http\Controllers\Controller;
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
