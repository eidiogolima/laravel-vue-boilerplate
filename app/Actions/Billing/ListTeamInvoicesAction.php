<?php

declare(strict_types=1);

namespace App\Actions\Billing;

use App\Models\Team;
use App\Services\Billing\StripeBillingService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\LengthAwarePaginator as Paginator;
use Laravel\Cashier\Invoice;

class ListTeamInvoicesAction
{
    public const string PAGE_NAME = 'invoices_page';

    public function __construct(private readonly StripeBillingService $billing) {}

    /**
     * @return LengthAwarePaginator<int, Invoice>
     */
    public function handle(Team $team, int $page = 1, int $perPage = 10): LengthAwarePaginator
    {
        $invoices = $this->billing->invoices($team);

        return new Paginator(
            $invoices->forPage($page, $perPage)->values(),
            $invoices->count(),
            $perPage,
            $page,
            ['path' => Paginator::resolveCurrentPath(), 'pageName' => self::PAGE_NAME],
        );
    }
}
