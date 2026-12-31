<?php

declare(strict_types=1);

namespace App\Modules\EmailTemplates\Actions;

use App\Modules\EmailTemplates\Enums\EmailTemplate;
use App\Modules\EmailTemplates\Notifications\EmailTemplateTestNotification;
use App\Modules\Users\Models\User;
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
