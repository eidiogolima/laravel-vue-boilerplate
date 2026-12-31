<?php

declare(strict_types=1);

namespace App\Modules\Integrations\Http\Requests\Admin\Integrations;

use App\Modules\Integrations\Enums\Integration;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class IndexIntegrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('viewAny', Integration::class) ?? false;
    }

    /**
     * @return array<string, array<int, ValidationRule|string>>
     */
    public function rules(): array
    {
        return [
            'page' => ['nullable', 'integer', 'min:1'],
        ];
    }

    public function page(): int
    {
        return max(1, $this->integer('page', 1));
    }
}
