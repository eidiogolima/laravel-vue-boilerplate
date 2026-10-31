<?php

declare(strict_types=1);

namespace App\Http\Requests\Teams;

use App\Models\Team;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SwitchCurrentTeamRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('view', $this->team()) ?? false;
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
}
