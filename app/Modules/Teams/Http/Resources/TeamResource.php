<?php

declare(strict_types=1);

namespace App\Modules\Teams\Http\Resources;

use App\Modules\Teams\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Team
 */
class TeamResource extends JsonResource
{
    /**
     * @return array<string, int|string|bool|null>
     */
    public function toArray(Request $request): array
    {
        $user = $request->user();

        return [
            'id' => $this->id,
            'name' => $this->name,
            'role' => $user ? $this->roleOf($user)?->value : null,
            'users_count' => $this->users_count,
            'is_current' => $user?->current_team_id === $this->id,
            'created_at' => $this->created_at?->toIso8601String(),
            'can_update' => $user?->can('update', $this->resource) ?? false,
            'can_delete' => $user?->can('delete', $this->resource) ?? false,
            'can_manage_members' => $user?->can('manageMembers', $this->resource) ?? false,
        ];
    }
}
