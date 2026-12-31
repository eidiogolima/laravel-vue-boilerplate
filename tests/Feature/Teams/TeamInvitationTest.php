<?php

declare(strict_types=1);

use App\Modules\Teams\Actions\AddTeamMemberAction;
use App\Modules\Teams\Enums\TeamRole;
use App\Modules\Teams\Models\Team;
use App\Modules\Teams\Models\TeamInvitation;
use App\Modules\Teams\Notifications\TeamInvitationNotification;
use App\Modules\Users\Models\User;
use Illuminate\Support\Facades\Notification;

test('owners and admins can invite people but members cannot', function (TeamRole $role, bool $allowed) {
    Notification::fake();
    $team = Team::factory()->create();
    $actor = User::factory()->create();
    app(AddTeamMemberAction::class)->handle($team, $actor, $role);

    $response = $this->actingAs($actor)
        ->post(route('teams.invitations.store', $team), ['email' => 'Guest@Example.com', 'role' => 'member']);

    $allowed ? $response->assertRedirect() : $response->assertForbidden();
    expect(TeamInvitation::query()->where('email', 'guest@example.com')->exists())->toBe($allowed);
    $allowed
        ? Notification::assertSentOnDemand(TeamInvitationNotification::class)
        : Notification::assertNothingSent();
})->with([
    [TeamRole::Admin, true],
    [TeamRole::Member, false],
]);

test('the owner can invite with the admin role', function () {
    Notification::fake();
    $team = Team::factory()->create();

    $this->actingAs($team->owner)
        ->post(route('teams.invitations.store', $team), ['email' => 'guest@example.com', 'role' => 'admin'])
        ->assertRedirect();

    expect(TeamInvitation::query()->firstOrFail()->role)->toBe(TeamRole::Admin);
});

test('invitations are validated', function (array $payload, string $field) {
    $team = Team::factory()->create();

    $this->actingAs($team->owner)
        ->post(route('teams.invitations.store', $team), $payload)
        ->assertSessionHasErrors($field);
})->with([
    'missing email' => [['role' => 'member'], 'email'],
    'invalid email' => [['email' => 'nope', 'role' => 'member'], 'email'],
    'missing role' => [['email' => 'guest@example.com'], 'role'],
    'owner role' => [['email' => 'guest@example.com', 'role' => 'owner'], 'role'],
]);

test('people who already belong to the team cannot be invited', function () {
    $team = Team::factory()->create();

    $this->actingAs($team->owner)
        ->post(route('teams.invitations.store', $team), ['email' => $team->owner->email, 'role' => 'member'])
        ->assertSessionHasErrors('email');
});

test('the same email cannot be invited twice while an invitation is pending', function () {
    Notification::fake();
    $team = Team::factory()->create();
    TeamInvitation::factory()->create(['team_id' => $team->id, 'email' => 'guest@example.com']);

    $this->actingAs($team->owner)
        ->post(route('teams.invitations.store', $team), ['email' => 'guest@example.com', 'role' => 'member'])
        ->assertSessionHasErrors('email');
});

test('admins can cancel invitations but members cannot', function (TeamRole $role, bool $allowed) {
    $team = Team::factory()->create();
    $actor = User::factory()->create();
    app(AddTeamMemberAction::class)->handle($team, $actor, $role);
    $invitation = TeamInvitation::factory()->create(['team_id' => $team->id]);

    $response = $this->actingAs($actor)->delete(route('teams.invitations.destroy', [$team, $invitation]));

    $allowed ? $response->assertRedirect() : $response->assertForbidden();
    expect(TeamInvitation::query()->whereKey($invitation->id)->exists())->toBe(! $allowed);
})->with([
    [TeamRole::Admin, true],
    [TeamRole::Member, false],
]);

test('invitations of another team cannot be cancelled through this team', function () {
    $team = Team::factory()->create();
    $foreignInvitation = TeamInvitation::factory()->create();

    $this->actingAs($team->owner)
        ->delete(route('teams.invitations.destroy', [$team, $foreignInvitation]))
        ->assertNotFound();
});

test('the invited user can accept the invitation', function () {
    $user = User::factory()->create(['email' => 'guest@example.com']);
    $invitation = TeamInvitation::factory()->create(['email' => 'GUEST@example.com', 'role' => TeamRole::Admin]);

    $this->actingAs($user)
        ->get(route('team-invitations.accept', $invitation->token))
        ->assertRedirect(route('teams.show', $invitation->team));

    expect($invitation->team->roleOf($user))->toBe(TeamRole::Admin)
        ->and($user->fresh()->current_team_id)->toBe($invitation->team_id)
        ->and($invitation->fresh())->toBeNull();
});

test('guests are sent to the login page when opening an invitation', function () {
    $invitation = TeamInvitation::factory()->create();

    $this->get(route('team-invitations.accept', $invitation->token))
        ->assertRedirect(route('login'));
});

test('invitations cannot be accepted by another email or after expiring', function (array $state, string $email) {
    $user = User::factory()->create(['email' => $email]);
    $invitation = TeamInvitation::factory()->create(['email' => 'guest@example.com', ...$state]);

    $this->actingAs($user)
        ->get(route('team-invitations.accept', $invitation->token))
        ->assertForbidden();

    expect($invitation->fresh())->not->toBeNull()
        ->and($invitation->team->roleOf($user))->toBeNull();
})->with([
    'different email' => [[], 'other@example.com'],
    'expired' => [['expires_at' => now()->subDay()], 'guest@example.com'],
]);
