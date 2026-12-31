<?php

declare(strict_types=1);

namespace App\Modules\Billing\Actions\Plans;

use App\Modules\Billing\Models\Plan;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ListPlansAction
{
    /**
     * @return LengthAwarePaginator<int, Plan>
     */
    public function handle(bool $onlyActive = false, int $perPage = 15): LengthAwarePaginator
    {
        return Plan::query()
            ->when($onlyActive, fn ($query) => $query->where('is_active', true))
            ->orderBy('monthly_amount')
            ->orderBy('id')
            ->paginate($perPage)
            ->withQueryString();
    }
}
