<?php

declare(strict_types=1);

namespace App\Modules\Teams\Http\Requests;

use App\Modules\Billing\Actions\CanTeamAddMemberAction;
use App\Modules\Teams\Enums\TeamRole;
use App\Modules\Teams\Models\Team;
use App\Modules\Users\Models\User;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\In;
use Illuminate\Validation\Rules\Unique;

class StoreTeamInvitationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manageMembers', $this->team()) ?? false;
    }

    /**
     * @return array<string, array<int, Closure|In|Unique|ValidationRule|string>>
     */
    public function rules(): array
    {
        return [
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                $this->ensureEmailIsNotAMember(),
                $this->ensureTeamHasRoomForAnotherMember(),
                Rule::unique('team_invitations', 'email')->where('team_id', $this->team()->id),
            ],
            'role' => ['required', Rule::in(TeamRole::assignableValues())],
        ];
    }

    public function email(): string
    {
        return Str::lower($this->string('email')->trim()->toString());
    }

    public function role(): TeamRole
    {
        return $this->enum('role', TeamRole::class) ?? TeamRole::Member;
    }

    public function team(): Team
    {
        /** @var Team */
        return $this->route('team');
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['email' => $this->email()]);
    }

    /**
     * @return Closure(string, mixed, Closure(string): void): void
     */
    private function ensureTeamHasRoomForAnotherMember(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            if (! app(CanTeamAddMemberAction::class)->handle($this->team())) {
                $fail(__('errors.billing.member_limit_reached'));
            }
        };
    }

    /**
     * @return Closure(string, mixed, Closure(string): void): void
     */
    private function ensureEmailIsNotAMember(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            $isMember = User::query()
                ->where('email', $value)
                ->whereHas('teams', fn ($query) => $query->whereKey($this->team()->id))
                ->exists();

            if ($isMember) {
                $fail(__('errors.team.member_already_exists'));
            }
        };
    }
}
