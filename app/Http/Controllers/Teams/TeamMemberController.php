<?php

declare(strict_types=1);

namespace App\Http\Controllers\Teams;

use App\Actions\Teams\RemoveTeamMemberAction;
use App\Actions\Teams\UpdateTeamMemberRoleAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Teams\RemoveTeamMemberRequest;
use App\Http\Requests\Teams\UpdateTeamMemberRequest;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class TeamMemberController extends Controller
{
    public function update(UpdateTeamMemberRequest $request, Team $team, User $user, UpdateTeamMemberRoleAction $updateTeamMemberRole): RedirectResponse
    {
        $updateTeamMemberRole->handle($team, $user, $request->role());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('messages.team.member_role_updated')]);

        return back();
    }

    public function destroy(RemoveTeamMemberRequest $request, Team $team, User $user, RemoveTeamMemberAction $removeTeamMember): RedirectResponse
    {
        $removeTeamMember->handle($team, $user);

        if ($request->user()->is($user)) {
            Inertia::flash('toast', ['type' => 'success', 'message' => __('messages.team.left')]);

            return to_route('teams.index');
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => __('messages.team.member_removed')]);

        return back();
    }
}
