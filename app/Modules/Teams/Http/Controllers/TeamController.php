<?php

declare(strict_types=1);

namespace App\Modules\Teams\Http\Controllers;

use App\Modules\Shared\Http\Controllers\Controller;
use App\Modules\Teams\Actions\CreateTeamAction;
use App\Modules\Teams\Actions\DeleteTeamAction;
use App\Modules\Teams\Actions\ListTeamInvitationsAction;
use App\Modules\Teams\Actions\ListTeamMembersAction;
use App\Modules\Teams\Actions\ListUserTeamsAction;
use App\Modules\Teams\Actions\UpdateTeamAction;
use App\Modules\Teams\Enums\TeamRole;
use App\Modules\Teams\Http\Requests\DestroyTeamRequest;
use App\Modules\Teams\Http\Requests\IndexTeamRequest;
use App\Modules\Teams\Http\Requests\ShowTeamRequest;
use App\Modules\Teams\Http\Requests\StoreTeamRequest;
use App\Modules\Teams\Http\Requests\UpdateTeamRequest;
use App\Modules\Teams\Http\Resources\TeamInvitationResource;
use App\Modules\Teams\Http\Resources\TeamMemberResource;
use App\Modules\Teams\Http\Resources\TeamResource;
use App\Modules\Teams\Models\Team;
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
