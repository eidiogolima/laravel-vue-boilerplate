<?php

declare(strict_types=1);

namespace App\Http\Requests\Teams;

use App\Enums\TeamRole;
use App\Models\Team;
use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\In;

class UpdateTeamMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('updateMemberRole', [$this->team(), $this->member()]) ?? false;
    }

    /**
     * @return array<string, array<int, In|ValidationRule|string>>
     */
    public function rules(): array
    {
        return [
            'role' => ['required', Rule::in(TeamRole::assignableValues())],
        ];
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

    public function member(): User
    {
        /** @var User */
        return $this->route('user');
    }
}
