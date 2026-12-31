<?php

declare(strict_types=1);

namespace App\Modules\Auth\Actions\Fortify;

use App\Modules\Teams\Actions\CreatePersonalTeamAction;
use App\Modules\Users\Concerns\PasswordValidationRules;
use App\Modules\Users\Concerns\ProfileValidationRules;
use App\Modules\Users\Models\User;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules, ProfileValidationRules;

    public function __construct(private readonly CreatePersonalTeamAction $createPersonalTeam) {}

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            ...$this->profileRules(),
            'password' => $this->passwordRules(),
        ])->validate();

        $user = User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'password' => $input['password'],
        ]);

        $this->createPersonalTeam->handle($user);

        return $user;
    }
}
