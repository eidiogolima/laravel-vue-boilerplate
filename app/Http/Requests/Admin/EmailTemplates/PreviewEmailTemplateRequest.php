<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\EmailTemplates;

use App\Enums\EmailPreviewScheme;
use App\Enums\EmailTemplate;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class PreviewEmailTemplateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('view', $this->template()) ?? false;
    }

    /**
     * @return array<string, array<int, ValidationRule|Enum|string>>
     */
    public function rules(): array
    {
        return [
            'scheme' => ['nullable', Rule::enum(EmailPreviewScheme::class)],
        ];
    }

    public function scheme(): EmailPreviewScheme
    {
        return $this->enum('scheme', EmailPreviewScheme::class) ?? EmailPreviewScheme::Light;
    }

    public function template(): EmailTemplate
    {
        /** @var EmailTemplate */
        return $this->route('template');
    }
}
