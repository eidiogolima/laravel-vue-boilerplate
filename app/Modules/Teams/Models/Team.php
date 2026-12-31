<?php

declare(strict_types=1);

namespace App\Modules\Teams\Models;

use App\Modules\Teams\Enums\TeamRole;
use App\Modules\Users\Models\User;
use Database\Factories\TeamFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Laravel\Cashier\Billable;

/**
 * @property int $id
 * @property string $name
 * @property int $owner_id
 * @property TeamMembership|null $pivot
 * @property int|null $users_count
 * @property string|null $stripe_id
 * @property string|null $pm_type
 * @property string|null $pm_last_four
 * @property Carbon|null $trial_ends_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'owner_id'])]
#[UseFactory(TeamFactory::class)]
class Team extends Model
{
    /** @use HasFactory<TeamFactory> */
    use Billable, HasFactory;

    /**
     * @var array<int, TeamRole|null>
     */
    private array $resolvedRoles = [];

    /**
     * @return BelongsTo<User, $this>
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * @return BelongsToMany<User, $this, TeamMembership>
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)
            ->using(TeamMembership::class)
            ->withPivot('role')
            ->withTimestamps();
    }

    /**
     * @return HasMany<TeamInvitation, $this>
     */
    public function invitations(): HasMany
    {
        return $this->hasMany(TeamInvitation::class);
    }

    public function stripeName(): string
    {
        return $this->name;
    }

    public function stripeEmail(): ?string
    {
        return $this->owner->email;
    }

    public function roleOf(User $user): ?TeamRole
    {
        if ($this->relationLoaded('pivot') && $this->pivot?->user_id === $user->id) {
            return $this->pivot->role;
        }

        return $this->resolvedRoles[$user->id] ??= TeamMembership::query()
            ->where('team_id', $this->id)
            ->where('user_id', $user->id)
            ->first()
            ?->role;
    }
}
