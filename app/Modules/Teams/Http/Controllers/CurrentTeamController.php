<?php

declare(strict_types=1);

namespace App\Modules\Teams\Http\Controllers;

use App\Modules\Shared\Http\Controllers\Controller;
use App\Modules\Teams\Actions\SwitchCurrentTeamAction;
use App\Modules\Teams\Http\Requests\SwitchCurrentTeamRequest;
use App\Modules\Teams\Models\Team;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class CurrentTeamController extends Controller
{
    public function update(SwitchCurrentTeamRequest $request, Team $team, SwitchCurrentTeamAction $switchCurrentTeam): RedirectResponse
    {
        $switchCurrentTeam->handle($request->user(), $team);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('messages.team.switched', ['team' => $team->name])]);

        return back();
    }
}
