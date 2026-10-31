<?php

declare(strict_types=1);

namespace App\Actions\EmailTemplates;

use App\Enums\EmailTemplate;
use App\Models\User;
use App\Notifications\EmailTemplateTestNotification;
use Illuminate\Support\Facades\Notification;

class SendEmailTemplateTestAction
{
    public function __construct(private readonly BuildEmailTemplateMessageAction $buildMessage) {}

    public function handle(EmailTemplate $template, User $recipient): void
    {
        Notification::sendNow(
            $recipient,
            new EmailTemplateTestNotification($this->buildMessage->handle($template, $recipient)),
        );
    }
}
