<?php

declare(strict_types=1);

namespace App\Modules\EmailTemplates\Enums;

enum EmailTemplate: string
{
    case TeamInvitation = 'team-invitation';
    case VerifyEmail = 'verify-email';
    case ResetPassword = 'reset-password';
    case PaymentFailed = 'payment-failed';

    public function translationKey(): string
    {
        return 'messages.email_templates.'.str_replace('-', '_', $this->value);
    }
}
