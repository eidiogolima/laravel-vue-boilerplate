<?php

declare(strict_types=1);

namespace App\Modules\Billing\Http\Controllers;

use App\Modules\Billing\Actions\CancelTeamSubscriptionAction;
use App\Modules\Billing\Actions\ResumeTeamSubscriptionAction;
use App\Modules\Billing\Actions\SwapTeamSubscriptionAction;
use App\Modules\Billing\Http\Requests\CancelSubscriptionRequest;
use App\Modules\Billing\Http\Requests\ChangePlanRequest;
use App\Modules\Billing\Http\Requests\ResumeSubscriptionRequest;
use App\Modules\Shared\Http\Controllers\Controller;
use App\Modules\Teams\Models\Team;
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
