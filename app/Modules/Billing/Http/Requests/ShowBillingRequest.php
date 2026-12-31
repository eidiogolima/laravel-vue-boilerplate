<?php

declare(strict_types=1);

namespace App\Modules\Billing\Http\Requests;

use App\Modules\Teams\Models\Team;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ShowBillingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('viewBilling', $this->team()) ?? false;
    }

    /**
     * @return array<string, array<int, ValidationRule|string>>
     */
    public function rules(): array
    {
        return [
            'invoices_page' => ['nullable', 'integer', 'min:1'],
        ];
    }

    public function invoicesPage(): int
    {
        return max(1, $this->integer('invoices_page', 1));
    }

    public function team(): Team
    {
        /** @var Team */
        return $this->route('team');
    }
}
