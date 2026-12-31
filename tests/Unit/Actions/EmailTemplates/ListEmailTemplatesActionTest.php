<?php

declare(strict_types=1);

use App\Modules\EmailTemplates\Actions\ListEmailTemplatesAction;
use App\Modules\EmailTemplates\Enums\EmailTemplate;
use Tests\TestCase;

pest()->extend(TestCase::class);

it('paginates the available email templates', function () {
    $firstPage = app(ListEmailTemplatesAction::class)->handle(1, 2);
    $secondPage = app(ListEmailTemplatesAction::class)->handle(2, 2);

    expect($firstPage->total())->toBe(count(EmailTemplate::cases()))
        ->and($firstPage->items())->toHaveCount(2)
        ->and($secondPage->items())->toHaveCount(count(EmailTemplate::cases()) - 2);
});
