<?php

declare(strict_types=1);

use App\Modules\Teams\Actions\AddTeamMemberAction;
use App\Modules\Teams\Actions\CreateTeamAction;
use App\Modules\Teams\Enums\TeamRole;
use App\Modules\Teams\Models\Team;
use App\Modules\Teams\Models\TeamInvitation;
use App\Modules\Users\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

function teamWithMember(TeamRole $role): array
{
    $team = Team::factory()->create();
    $member = User::factory()->create();
    app(AddTeamMemberAction::class)->handle($team, $member, $role);

    return [$team, $member];
}

test('guests are redirected to the login page', function (string $method, string $routeName) {
    $team = Team::factory()->create();

    $this->{$method}(route($routeName, ['team' => $team, 'user' => $team->owner_id]))
        ->assertRedirect(route('login'));
})->with([
    ['get', 'teams.index'],
    ['post', 'teams.store'],
    ['get', 'teams.show'],
    ['put', 'teams.update'],
    ['delete', 'teams.destroy'],
    ['put', 'teams.current.update'],
    ['patch', 'teams.members.update'],
    ['delete', 'teams.members.destroy'],
    ['post', 'teams.invitations.store'],
]);

test('users can list only their teams with pagination', function () {
    $user = User::factory()->create();
    Team::factory()->count(17)->create(['owner_id' => $user->id]);
    Team::factory()->create();

    $this->actingAs($user)
        ->get(route('teams.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('teams/Index')
            ->has('teams.data', 15)
            ->where('teams.meta.total', 17)
            ->has('teams.data.0', fn (Assert $team) => $team
                ->hasAll(['id', 'name', 'role', 'users_count', 'is_current', 'created_at', 'can_update', 'can_delete', 'can_manage_members'])
            ));
});

test('users can create a team and become its owner', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('teams.store'), ['name' => 'Acme']);

    $team = Team::query()->where('name', 'Acme')->firstOrFail();
    $response->assertRedirect(route('teams.show', $team));
    expect($team->roleOf($user))->toBe(TeamRole::Owner)
        ->and($user->fresh()->current_team_id)->toBe($team->id);
});

test('team creation requires a valid name', function (mixed $name) {
    $this->actingAs(User::factory()->create())
        ->post(route('teams.store'), ['name' => $name])
        ->assertSessionHasErrors('name');
})->with([[''], [null], [str_repeat('a', 256)]]);

test('members can view a team with its members and, if allowed, its invitations', function (TeamRole $role, bool $seesInvitations) {
    [$team, $member] = teamWithMember($role);
    TeamInvitation::factory()->count(2)->create(['team_id' => $team->id]);

    $this->actingAs($member)
        ->get(route('teams.show', $team))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('teams/Show')
            ->where('team.id', $team->id)
            ->where('team.role', $role->value)
            ->where('roles', ['admin', 'member'])
            ->has('members.data', 2)
            ->has('members.data.0', fn (Assert $item) => $item
                ->hasAll(['id', 'name', 'email', 'avatar', 'role', 'joined_at', 'can_update_role', 'can_be_removed']))
            ->when($seesInvitations,
                fn (Assert $page) => $page->has('invitations.data', 2),
                fn (Assert $page) => $page->where('invitations', null)));
})->with([
    [TeamRole::Admin, true],
    [TeamRole::Member, false],
]);

test('non members cannot view or change a team', function (string $method, string $routeName) {
    [$team] = teamWithMember(TeamRole::Member);
    $outsider = User::factory()->create();

    $this->actingAs($outsider)
        ->{$method}(route($routeName, ['team' => $team, 'user' => $team->owner_id]), ['name' => 'Hack', 'role' => 'admin', 'email' => 'a@b.com'])
        ->assertForbidden();

    expect($team->fresh()->name)->not->toBe('Hack');
})->with([
    ['get', 'teams.show'],
    ['put', 'teams.update'],
    ['delete', 'teams.destroy'],
    ['put', 'teams.current.update'],
    ['patch', 'teams.members.update'],
    ['delete', 'teams.members.destroy'],
    ['post', 'teams.invitations.store'],
]);

test('owners and admins can rename the team but members cannot', function (TeamRole $role, bool $allowed) {
    [$team, $member] = teamWithMember($role);

    $response = $this->actingAs($member)->put(route('teams.update', $team), ['name' => 'Renamed']);

    $allowed ? $response->assertRedirect() : $response->assertForbidden();
    expect($team->fresh()->name)->toBe($allowed ? 'Renamed' : $team->name);
})->with([
    [TeamRole::Admin, true],
    [TeamRole::Member, false],
]);

test('renaming a team validates the name', function () {
    $team = Team::factory()->create();

    $this->actingAs($team->owner)
        ->put(route('teams.update', $team), ['name' => ''])
        ->assertSessionHasErrors('name');
});

test('only the owner can delete the team', function (TeamRole $role, bool $allowed) {
    [$team, $member] = teamWithMember($role);

    $response = $this->actingAs($member)->delete(route('teams.destroy', $team));

    $allowed ? $response->assertRedirect(route('teams.index')) : $response->assertForbidden();
    expect(Team::query()->whereKey($team->id)->exists())->toBe(! $allowed);
})->with([
    [TeamRole::Admin, false],
    [TeamRole::Member, false],
]);

test('the owner can delete the team', function () {
    $owner = User::factory()->create();
    $team = app(CreateTeamAction::class)->handle($owner, 'Acme');

    $this->actingAs($owner)
        ->delete(route('teams.destroy', $team))
        ->assertRedirect(route('teams.index'));

    expect(Team::query()->whereKey($team->id)->exists())->toBeFalse();
});

test('members can switch their current team', function () {
    [$team, $member] = teamWithMember(TeamRole::Member);

    $this->actingAs($member)
        ->put(route('teams.current.update', $team))
        ->assertRedirect();

    expect($member->fresh()->current_team_id)->toBe($team->id);
});

test('the current team is shared with the frontend', function () {
    $owner = User::factory()->create();
    $team = app(CreateTeamAction::class)->handle($owner, 'Acme');

    $this->actingAs($owner)
        ->get(route('dashboard'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('currentTeam.id', $team->id)
            ->where('currentTeam.name', 'Acme'));
});

test('only the owner can change member roles', function (TeamRole $actorRole, bool $allowed) {
    [$team, $actor] = teamWithMember($actorRole);
    $target = User::factory()->create();
    app(AddTeamMemberAction::class)->handle($team, $target, TeamRole::Member);

    $response = $this->actingAs($actor)->patch(route('teams.members.update', [$team, $target]), ['role' => 'admin']);

    $allowed ? $response->assertRedirect() : $response->assertForbidden();
    expect($team->fresh()->roleOf($target))->toBe($allowed ? TeamRole::Admin : TeamRole::Member);
})->with([
    [TeamRole::Admin, false],
    [TeamRole::Member, false],
]);

test('the owner can promote members but cannot assign the owner role or change the owner', function () {
    $team = Team::factory()->create();
    [, $target] = [null, User::factory()->create()];
    app(AddTeamMemberAction::class)->handle($team, $target, TeamRole::Member);

    $this->actingAs($team->owner)
        ->patch(route('teams.members.update', [$team, $target]), ['role' => 'admin'])
        ->assertRedirect();
    expect($team->fresh()->roleOf($target))->toBe(TeamRole::Admin);

    $this->actingAs($team->owner)
        ->patch(route('teams.members.update', [$team, $target]), ['role' => 'owner'])
        ->assertSessionHasErrors('role');

    $this->actingAs($team->owner)
        ->patch(route('teams.members.update', [$team, $team->owner]), ['role' => 'member'])
        ->assertForbidden();
});

test('removal permissions follow the member roles', function (TeamRole $actorRole, TeamRole $targetRole, bool $allowed) {
    [$team, $actor] = teamWithMember($actorRole);
    $target = User::factory()->create();
    app(AddTeamMemberAction::class)->handle($team, $target, $targetRole);

    $response = $this->actingAs($actor)->delete(route('teams.members.destroy', [$team, $target]));

    $allowed ? $response->assertRedirect() : $response->assertForbidden();
    expect($team->fresh()->roleOf($target))->toBe($allowed ? null : $targetRole);
})->with([
    'admin removes member' => [TeamRole::Admin, TeamRole::Member, true],
    'admin removes admin' => [TeamRole::Admin, TeamRole::Admin, false],
    'member removes member' => [TeamRole::Member, TeamRole::Member, false],
]);

test('the owner can remove admins but never leaves the team', function () {
    $team = Team::factory()->create();
    $admin = User::factory()->create();
    app(AddTeamMemberAction::class)->handle($team, $admin, TeamRole::Admin);

    $this->actingAs($team->owner)
        ->delete(route('teams.members.destroy', [$team, $admin]))
        ->assertRedirect();
    expect($team->fresh()->roleOf($admin))->toBeNull();

    $this->actingAs($team->owner)
        ->delete(route('teams.members.destroy', [$team, $team->owner]))
        ->assertForbidden();
});

test('members can leave a team', function () {
    [$team, $member] = teamWithMember(TeamRole::Member);

    $this->actingAs($member)
        ->delete(route('teams.members.destroy', [$team, $member]))
        ->assertRedirect(route('teams.index'));

    expect($team->fresh()->roleOf($member))->toBeNull();
});
