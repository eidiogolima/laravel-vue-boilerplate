<?php

declare(strict_types=1);

namespace App\Actions\EmailTemplates;

use App\Enums\EmailTemplate;
use App\Models\User;

class DescribeEmailTemplateAction
{
    public function __construct(private readonly BuildEmailTemplateMessageAction $buildMessage) {}

    /**
     * @return array{value: string, name: string, description: string, subject: string}
     */
    public function handle(EmailTemplate $template, User $recipient): array
    {
        return [
            'value' => $template->value,
            'name' => __($template->translationKey().'.name'),
            'description' => __($template->translationKey().'.description'),
            'subject' => $this->buildMessage->handle($template, $recipient)->subject,
        ];
    }
}
