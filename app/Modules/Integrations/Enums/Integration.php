<?php

declare(strict_types=1);

namespace App\Modules\Integrations\Enums;

enum Integration: string
{
    case Stripe = 'stripe';
    case Google = 'google';
    case Mail = 'mail';

    public function translationKey(): string
    {
        return 'messages.integrations.'.$this->value;
    }

    public function documentationUrl(): string
    {
        return match ($this) {
            self::Stripe => 'https://docs.stripe.com/keys',
            self::Google => 'https://console.cloud.google.com/apis/credentials',
            self::Mail => 'https://laravel.com/docs/mail#configuration',
        };
    }
}
