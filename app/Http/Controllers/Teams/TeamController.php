<?php

declare(strict_types=1);

namespace App\Http\Controllers\Teams;

use App\Actions\Teams\CreateTeamAction;
use App\Actions\Teams\DeleteTeamAction;
use App\Actions\Teams\ListTeamInvitationsAction;
use App\Actions\Teams\ListTeamMembersAction;
use App\Actions\Teams\ListUserTeamsAction;
use App\Actions\Teams\UpdateTeamAction;
use App\Enums\TeamRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Teams\DestroyTeamRequest;
use App\Http\Requests\Teams\IndexTeamRequest;
use App\Http\Requests\Teams\ShowTeamRequest;
use App\Http\Requests\Teams\StoreTeamRequest;
use App\Http\Requests\Teams\UpdateTeamRequest;
use App\Http\Resources\TeamInvitationResource;
use App\Http\Resources\TeamMemberResource;
use App\Http\Resources\TeamResource;
use App\Models\Team;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class TeamController extends Controller
{
    public function index(IndexTeamRequest $request, ListUserTeamsAction $listUserTeams): Response
    {
        return Inertia::render('teams/Index', [
            'teams' => TeamResource::collection($listUserTeams->handle($request->user())),
        ]);
    }

    public function store(StoreTeamRequest $request, CreateTeamAction $createTeam): RedirectResponse
    {
        $team = $createTeam->handle($request->user(), $request->string('name')->toString());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('messages.team.created')]);

        return to_route('teams.show', $team);
    }

    public function show(
        ShowTeamRequest $request,
        Team $team,
        ListTeamMembersAction $listTeamMembers,
        ListTeamInvitationsAction $listTeamInvitations,
    ): Response {
        $canManageMembers = $request->user()->can('manageMembers', $team);

        return Inertia::render('teams/Show', [
            'team' => TeamResource::make($team)->resolve($request),
            'members' => TeamMemberResource::collection($listTeamMembers->handle($team)),
            'invitations' => $canManageMembers
                ? TeamInvitationResource::collection($listTeamInvitations->handle($team))
                : null,
            'roles' => TeamRole::assignableValues(),
        ]);
    }

    public function update(UpdateTeamRequest $request, Team $team, UpdateTeamAction $updateTeam): RedirectResponse
    {
        $updateTeam->handle($team, $request->string('name')->toString());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('messages.team.updated')]);

        return back();
    }

    public function destroy(DestroyTeamRequest $request, Team $team, DeleteTeamAction $deleteTeam): RedirectResponse
    {
        $deleteTeam->handle($team);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('messages.team.deleted')]);

        return to_route('teams.index');
    }
}
