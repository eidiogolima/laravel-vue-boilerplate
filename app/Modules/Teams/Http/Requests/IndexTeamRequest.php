<?php

declare(strict_types=1);

namespace App\Modules\Teams\Http\Requests;

use App\Modules\Teams\Models\Team;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class IndexTeamRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('viewAny', Team::class) ?? false;
    }

    /**
     * @return array<string, array<int, ValidationRule|string>>
     */
    public function rules(): array
    {
        return [];
    }
}
