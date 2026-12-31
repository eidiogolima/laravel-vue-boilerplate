<?php

declare(strict_types=1);

namespace App\Modules\Users\Actions;

use App\Modules\Teams\Actions\CreatePersonalTeamAction;
use App\Modules\Users\Enums\UserRole;
use App\Modules\Users\Models\User;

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
