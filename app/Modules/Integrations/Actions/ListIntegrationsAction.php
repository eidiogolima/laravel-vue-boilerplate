<?php

declare(strict_types=1);

namespace App\Modules\Integrations\Actions;

use App\Modules\Integrations\Enums\Integration;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\LengthAwarePaginator as Paginator;
use Illuminate\Support\Collection;

class ListIntegrationsAction
{
    /**
     * @return LengthAwarePaginator<int, Integration>
     */
    public function handle(int $page = 1, int $perPage = 15): LengthAwarePaginator
    {
        /** @var Collection<int, Integration> $integrations */
        $integrations = collect(Integration::cases());

        return new Paginator(
            $integrations->forPage($page, $perPage)->values(),
            $integrations->count(),
            $perPage,
            $page,
            ['path' => Paginator::resolveCurrentPath()],
        );
    }
}
