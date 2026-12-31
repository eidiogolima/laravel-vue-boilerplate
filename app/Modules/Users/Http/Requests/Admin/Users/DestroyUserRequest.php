<?php

declare(strict_types=1);

namespace App\Modules\Users\Http\Requests\Admin\Users;

use App\Modules\Users\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class DestroyUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('delete', $this->managedUser()) ?? false;
    }

    /**
     * @return array<string, array<int, ValidationRule|string>>
     */
    public function rules(): array
    {
        return [];
    }

    public function managedUser(): User
    {
        /** @var User */
        return $this->route('user');
    }
}
