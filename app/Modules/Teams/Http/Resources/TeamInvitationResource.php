<?php

declare(strict_types=1);

namespace App\Modules\Teams\Http\Resources;

use App\Modules\Teams\Models\TeamInvitation;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin TeamInvitation
 */
class TeamInvitationResource extends JsonResource
{
    /**
     * @return array<string, int|string|bool>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'email' => $this->email,
            'role' => $this->role->value,
            'is_expired' => $this->isExpired(),
            'expires_at' => $this->expires_at->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String() ?? '',
        ];
    }
}
