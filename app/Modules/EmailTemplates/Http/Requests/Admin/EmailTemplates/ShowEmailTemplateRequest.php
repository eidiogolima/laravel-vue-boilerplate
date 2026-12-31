<?php

declare(strict_types=1);

namespace App\Modules\EmailTemplates\Http\Requests\Admin\EmailTemplates;

use App\Modules\EmailTemplates\Enums\EmailTemplate;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ShowEmailTemplateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('view', $this->template()) ?? false;
    }

    /**
     * @return array<string, array<int, ValidationRule|string>>
     */
    public function rules(): array
    {
        return [];
    }

    public function template(): EmailTemplate
    {
        /** @var EmailTemplate */
        return $this->route('template');
    }
}
