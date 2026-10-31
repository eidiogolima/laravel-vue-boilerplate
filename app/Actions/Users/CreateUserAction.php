<?php

declare(strict_types=1);

namespace App\Actions\Users;

use App\Actions\Teams\CreatePersonalTeamAction;
use App\Enums\UserRole;
use App\Models\User;

class CreateUserAction
{
    public function __construct(private readonly CreatePersonalTeamAction $createPersonalTeam) {}

    public function handle(string $name, string $email, string $password, UserRole $role): User
    {
        $user = User::query()->create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'role' => $role,
        ]);

        $this->createPersonalTeam->handle($user);

        return $user;
    }
}
