<?php

declare(strict_types=1);

namespace App\Modules\EmailTemplates\Actions;

use App\Modules\EmailTemplates\Enums\EmailPreviewScheme;
use App\Modules\EmailTemplates\Enums\EmailTemplate;
use App\Modules\Users\Models\User;

class RenderEmailTemplatePreviewAction
{
    private const string DARK_MEDIA_QUERY = '@media (prefers-color-scheme: dark)';

    public function __construct(private readonly BuildEmailTemplateMessageAction $buildMessage) {}

    public function handle(EmailTemplate $template, User $recipient, EmailPreviewScheme $scheme): string
    {
        $html = (string) $this->buildMessage->handle($template, $recipient)->render();

        return str_replace(
            self::DARK_MEDIA_QUERY,
            $scheme === EmailPreviewScheme::Dark ? '@media all' : '@media not all',
            $html,
        );
    }
}
