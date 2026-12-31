<?php

declare(strict_types=1);

namespace App\Modules\Teams\Models;

use App\Modules\Teams\Enums\TeamRole;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $team_id
 * @property int $user_id
 * @property TeamRole $role
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class TeamMembership extends Pivot
{
    public $incrementing = true;

    protected $table = 'team_user';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'role' => TeamRole::class,
        ];
    }
}
