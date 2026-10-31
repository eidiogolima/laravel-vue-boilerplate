<?php

declare(strict_types=1);

namespace App\Http\Controllers\Billing;

use App\Actions\Billing\CancelTeamSubscriptionAction;
use App\Actions\Billing\ResumeTeamSubscriptionAction;
use App\Actions\Billing\SwapTeamSubscriptionAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Billing\CancelSubscriptionRequest;
use App\Http\Requests\Billing\ChangePlanRequest;
use App\Http\Requests\Billing\ResumeSubscriptionRequest;
use App\Models\Team;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class SubscriptionController extends Controller
{
    public function update(ChangePlanRequest $request, Team $team, SwapTeamSubscriptionAction $swapTeamSubscription): RedirectResponse
    {
        $swapTeamSubscription->handle($team, $request->plan());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('messages.billing.plan_changed')]);

        return back();
    }

    public function destroy(CancelSubscriptionRequest $request, Team $team, CancelTeamSubscriptionAction $cancelTeamSubscription): RedirectResponse
    {
        $cancelTeamSubscription->handle($team);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('messages.billing.subscription_cancelled')]);

        return back();
    }

    public function resume(ResumeSubscriptionRequest $request, Team $team, ResumeTeamSubscriptionAction $resumeTeamSubscription): RedirectResponse
    {
        $resumeTeamSubscription->handle($team);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('messages.billing.subscription_resumed')]);

        return back();
    }
}
