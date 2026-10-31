<?php

declare(strict_types=1);

use App\Actions\EmailTemplates\BuildEmailTemplateMessageAction;
use App\Enums\EmailTemplate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('builds a mail message with sample data for every template', function (EmailTemplate $template) {
    $user = User::factory()->create();

    $message = app(BuildEmailTemplateMessageAction::class)->handle($template, $user);

    expect($message->subject)->not->toBeEmpty()
        ->and($message->actionUrl)->not->toBeEmpty();
})->with(EmailTemplate::cases());
