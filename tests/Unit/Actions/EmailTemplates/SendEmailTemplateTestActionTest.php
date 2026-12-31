<?php

declare(strict_types=1);

use App\Modules\EmailTemplates\Actions\SendEmailTemplateTestAction;
use App\Modules\EmailTemplates\Enums\EmailTemplate;
use App\Modules\EmailTemplates\Notifications\EmailTemplateTestNotification;
use App\Modules\Users\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('sends the template immediately to the recipient', function (EmailTemplate $template) {
    Notification::fake();
    $user = User::factory()->create();

    app(SendEmailTemplateTestAction::class)->handle($template, $user);

    Notification::assertSentTo($user, EmailTemplateTestNotification::class);
})->with(EmailTemplate::cases());
