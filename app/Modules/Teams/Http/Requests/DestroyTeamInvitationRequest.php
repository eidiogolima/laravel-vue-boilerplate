<?php

declare(strict_types=1);

namespace App\Modules\Teams\Http\Requests;

use App\Modules\Teams\Models\TeamInvitation;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class DestroyTeamInvitationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('cancel', $this->invitation()) ?? false;
    }

    /**
     * @return array<string, array<int, ValidationRule|string>>
     */
    public function rules(): array
    {
        return [];
    }

    public function invitation(): TeamInvitation
    {
        /** @var TeamInvitation */
        return $this->route('invitation');
    }
}
