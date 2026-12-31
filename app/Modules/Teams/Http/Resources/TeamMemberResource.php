<?php

declare(strict_types=1);

namespace App\Modules\Teams\Http\Resources;

use App\Modules\Teams\Models\Team;
use App\Modules\Users\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin User
 */
class TeamMemberResource extends JsonResource
{
    /**
     * @return array<string, int|string|bool|null>
     */
    public function toArray(Request $request): array
    {
        $authenticatedUser = $request->user();
        $team = $request->route('team');

        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'avatar' => $this->avatar,
            'role' => $this->pivot?->role->value,
            'joined_at' => $this->pivot?->created_at?->toIso8601String(),
            'can_update_role' => $team instanceof Team && ($authenticatedUser?->can('updateMemberRole', [$team, $this->resource]) ?? false),
            'can_be_removed' => $team instanceof Team && ($authenticatedUser?->can('removeMember', [$team, $this->resource]) ?? false),
        ];
    }
}
