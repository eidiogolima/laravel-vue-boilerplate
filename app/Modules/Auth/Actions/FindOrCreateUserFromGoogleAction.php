<?php

declare(strict_types=1);

namespace App\Modules\Auth\Actions;

use App\Modules\Teams\Actions\CreatePersonalTeamAction;
use App\Modules\Users\Models\User;
use Illuminate\Support\Str;
use Laravel\Socialite\AbstractUser;
use Laravel\Socialite\Contracts\User as GoogleUser;

class FindOrCreateUserFromGoogleAction
{
    public function __construct(private readonly CreatePersonalTeamAction $createPersonalTeam) {}

    public function handle(GoogleUser $googleUser): ?User
    {
        if (! $this->hasVerifiedEmail($googleUser)) {
            return null;
        }

        $user = User::query()->where('google_id', $googleUser->getId())->first()
            ?? User::query()->where('email', $googleUser->getEmail())->first()
            ?? new User([
                'name' => $googleUser->getName() ?? $googleUser->getEmail(),
                'email' => $googleUser->getEmail(),
                'password' => Str::password(32),
            ]);

        if ($user->exists && $user->email_verified_at === null) {
            $user->password = Str::password(32);
        }

        $isNewUser = ! $user->exists;

        $user->forceFill([
            'google_id' => $googleUser->getId(),
            'avatar' => $googleUser->getAvatar() ?? $user->avatar,
            'email_verified_at' => $user->email_verified_at ?? now(),
        ])->save();

        if ($isNewUser) {
            $this->createPersonalTeam->handle($user);
        }

        return $user;
    }

    private function hasVerifiedEmail(GoogleUser $googleUser): bool
    {
        return $googleUser instanceof AbstractUser
            && filled($googleUser->getEmail())
            && ($googleUser->getRaw()['email_verified'] ?? false) === true;
    }
}
