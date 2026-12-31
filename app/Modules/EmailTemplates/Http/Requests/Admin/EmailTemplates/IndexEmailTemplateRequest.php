<?php

declare(strict_types=1);

namespace App\Modules\EmailTemplates\Http\Requests\Admin\EmailTemplates;

use App\Modules\EmailTemplates\Enums\EmailTemplate;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class IndexEmailTemplateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('viewAny', EmailTemplate::class) ?? false;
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
