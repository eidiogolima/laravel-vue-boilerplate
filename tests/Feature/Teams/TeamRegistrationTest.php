<?php

declare(strict_types=1);

use App\Enums\TeamRole;
use App\Enums\UserRole;
use App\Models\User;

test('registering creates a personal team owned by the new user', function () {
    $this->post(route('register.store'), [
        'name' => 'Maria Silva',
        'email' => 'maria@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $user = User::query()->where('email', 'maria@example.com')->firstOrFail();

    expect($user->currentTeam?->name)->toBe(__('messages.team.personal_name', ['name' => 'Maria Silva']))
        ->and($user->currentTeam?->roleOf($user))->toBe(TeamRole::Owner);
});

test('users created by an admin get a personal team', function () {
    $this->actingAs(User::factory()->admin()->create())->post(route('admin.users.store'), [
        'name' => 'Joao',
        'email' => 'joao@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'role' => UserRole::User->value,
    ]);

    expect(User::query()->where('email', 'joao@example.com')->firstOrFail()->currentTeam)->not->toBeNull();
});
