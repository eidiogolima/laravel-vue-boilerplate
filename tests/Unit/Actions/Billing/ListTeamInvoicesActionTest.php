<?php

declare(strict_types=1);

use App\Modules\Billing\Actions\ListTeamInvoicesAction;
use App\Modules\Billing\Services\StripeBillingService;
use App\Modules\Teams\Models\Team;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Laravel\Cashier\Invoice;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('paginates the invoices returned by the billing service', function () {
    $team = Team::factory()->create();
    $this->mock(StripeBillingService::class)
        ->shouldReceive('invoices')
        ->with($team)
        ->andReturn(new Collection(array_map(fn (): Invoice => Mockery::mock(Invoice::class), range(1, 25))));

    $secondPage = app(ListTeamInvoicesAction::class)->handle($team, 2, 10);

    expect($secondPage->total())->toBe(25)
        ->and($secondPage->items())->toHaveCount(10)
        ->and($secondPage->currentPage())->toBe(2);
});
