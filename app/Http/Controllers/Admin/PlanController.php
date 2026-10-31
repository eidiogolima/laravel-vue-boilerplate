<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Actions\Plans\CountPlanSubscribersAction;
use App\Actions\Plans\CreatePlanAction;
use App\Actions\Plans\DeletePlanAction;
use App\Actions\Plans\ListPlansAction;
use App\Actions\Plans\SetDefaultPlanAction;
use App\Actions\Plans\UpdatePlanAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Plans\CreatePlanRequest;
use App\Http\Requests\Admin\Plans\DestroyPlanRequest;
use App\Http\Requests\Admin\Plans\EditPlanRequest;
use App\Http\Requests\Admin\Plans\IndexPlanRequest;
use App\Http\Requests\Admin\Plans\SetDefaultPlanRequest;
use App\Http\Requests\Admin\Plans\StorePlanRequest;
use App\Http\Requests\Admin\Plans\UpdatePlanRequest;
use App\Http\Resources\PlanResource;
use App\Models\Plan;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class PlanController extends Controller
{
    public function index(IndexPlanRequest $request, ListPlansAction $listPlans): Response
    {
        return Inertia::render('admin/plans/Index', [
            'plans' => PlanResource::collection($listPlans->handle()),
        ]);
    }

    public function create(CreatePlanRequest $request): Response
    {
        return Inertia::render('admin/plans/Create');
    }

    public function store(StorePlanRequest $request, CreatePlanAction $createPlan): RedirectResponse
    {
        $createPlan->handle(
            $request->planName(),
            $request->planDescription(),
            $request->monthlyAmountInCents(),
            $request->memberLimit(),
            $request->isActive(),
        );

        Inertia::flash('toast', ['type' => 'success', 'message' => __('messages.plans.created')]);

        return to_route('admin.plans.index');
    }

    public function edit(EditPlanRequest $request, Plan $plan, CountPlanSubscribersAction $countPlanSubscribers): Response
    {
        return Inertia::render('admin/plans/Edit', [
            'plan' => PlanResource::make($plan)->resolve($request),
            'subscribersCount' => $countPlanSubscribers->handle($plan),
        ]);
    }

    public function update(UpdatePlanRequest $request, Plan $plan, UpdatePlanAction $updatePlan): RedirectResponse
    {
        $updatePlan->handle(
            $plan,
            $request->planName(),
            $request->planDescription(),
            $request->monthlyAmountInCents(),
            $request->memberLimit(),
            $request->isActive(),
        );

        Inertia::flash('toast', ['type' => 'success', 'message' => __('messages.plans.updated')]);

        return to_route('admin.plans.index');
    }

    public function setDefault(SetDefaultPlanRequest $request, Plan $plan, SetDefaultPlanAction $setDefaultPlan): RedirectResponse
    {
        $setDefaultPlan->handle($plan);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('messages.plans.default_changed')]);

        return back();
    }

    public function destroy(DestroyPlanRequest $request, Plan $plan, DeletePlanAction $deletePlan): RedirectResponse
    {
        $deletePlan->handle($plan);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('messages.plans.deleted')]);

        return to_route('admin.plans.index');
    }
}
