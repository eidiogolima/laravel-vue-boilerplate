<?php

declare(strict_types=1);

namespace App\Http\Requests\Teams;

use App\Models\Team;
use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RemoveTeamMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('removeMember', [$this->team(), $this->member()]) ?? false;
    }

    /**
     * @return array<string, array<int, ValidationRule|string>>
     */
    public function rules(): array
    {
        return [];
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
