<?php

declare(strict_types=1);

namespace App\Modules\Teams\Http\Controllers;

use App\Modules\Shared\Http\Controllers\Controller;
use App\Modules\Teams\Actions\AcceptTeamInvitationAction;
use App\Modules\Teams\Actions\CancelTeamInvitationAction;
use App\Modules\Teams\Actions\InviteTeamMemberAction;
use App\Modules\Teams\Http\Requests\AcceptTeamInvitationRequest;
use App\Modules\Teams\Http\Requests\DestroyTeamInvitationRequest;
use App\Modules\Teams\Http\Requests\StoreTeamInvitationRequest;
use App\Modules\Teams\Models\Team;
use App\Modules\Teams\Models\TeamInvitation;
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
