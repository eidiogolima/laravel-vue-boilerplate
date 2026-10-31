<?php

declare(strict_types=1);

namespace App\Http\Controllers\Teams;

use App\Actions\Teams\SwitchCurrentTeamAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Teams\SwitchCurrentTeamRequest;
use App\Models\Team;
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
