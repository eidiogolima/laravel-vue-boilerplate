<?php

declare(strict_types=1);

namespace App\Http\Controllers\Teams;

use App\Actions\Teams\AcceptTeamInvitationAction;
use App\Actions\Teams\CancelTeamInvitationAction;
use App\Actions\Teams\InviteTeamMemberAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Teams\AcceptTeamInvitationRequest;
use App\Http\Requests\Teams\DestroyTeamInvitationRequest;
use App\Http\Requests\Teams\StoreTeamInvitationRequest;
use App\Models\Team;
use App\Models\TeamInvitation;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class TeamInvitationController extends Controller
{
    public function store(StoreTeamInvitationRequest $request, Team $team, InviteTeamMemberAction $inviteTeamMember): RedirectResponse
    {
        $inviteTeamMember->handle($team, $request->user(), $request->email(), $request->role());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('messages.team.invitation_sent', ['email' => $request->email()])]);

        return back();
    }

    public function destroy(DestroyTeamInvitationRequest $request, Team $team, TeamInvitation $invitation, CancelTeamInvitationAction $cancelTeamInvitation): RedirectResponse
    {
        $cancelTeamInvitation->handle($invitation);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('messages.team.invitation_cancelled')]);

        return back();
    }

    public function accept(AcceptTeamInvitationRequest $request, TeamInvitation $invitation, AcceptTeamInvitationAction $acceptTeamInvitation): RedirectResponse
    {
        $team = $acceptTeamInvitation->handle($invitation, $request->user());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('messages.team.invitation_accepted', ['team' => $team->name])]);

        return to_route('teams.show', $team);
    }
}
