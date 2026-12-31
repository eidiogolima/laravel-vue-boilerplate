<?php

declare(strict_types=1);

use App\Modules\EmailTemplates\Actions\RenderEmailTemplatePreviewAction;
use App\Modules\EmailTemplates\Enums\EmailPreviewScheme;
use App\Modules\EmailTemplates\Enums\EmailTemplate;
use App\Modules\Users\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('renders html and forces the requested color scheme', function (EmailPreviewScheme $scheme, string $expected, string $unexpected) {
    $user = User::factory()->create();

    $html = app(RenderEmailTemplatePreviewAction::class)->handle(EmailTemplate::TeamInvitation, $user, $scheme);

    expect($html)->toContain('<html')
        ->and($html)->toContain($expected)
        ->and($html)->not->toContain($unexpected)
        ->and($html)->not->toContain('@media (prefers-color-scheme: dark)');
})->with([
    'dark' => [EmailPreviewScheme::Dark, '@media all', '@media not all'],
    'light' => [EmailPreviewScheme::Light, '@media not all', '@media all {'],
]);
