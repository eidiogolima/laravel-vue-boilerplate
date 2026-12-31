<?php

declare(strict_types=1);

namespace App\Modules\Integrations\Actions;

use App\Modules\Billing\Models\Plan;
use App\Modules\Integrations\Enums\Integration;

class ResolveIntegrationRequirementsAction
{
    private const array LOCAL_MAILERS = ['log', 'array'];

    private const string DEFAULT_MAIL_SENDER = 'hello@example.com';

    private const array LOCAL_MAIL_HOSTS = ['127.0.0.1', 'localhost'];

    /**
     * @return list<array{label_key: string, environment_variable: string|null, is_met: bool}>
     */
    public function handle(Integration $integration): array
    {
        return match ($integration) {
            Integration::Stripe => [
                $this->requirement('stripe_key', 'STRIPE_KEY', filled(config('cashier.key'))),
                $this->requirement('stripe_secret', 'STRIPE_SECRET', filled(config('cashier.secret'))),
                $this->requirement('stripe_webhook_secret', 'STRIPE_WEBHOOK_SECRET', filled(config('cashier.webhook.secret'))),
                $this->requirement('stripe_paid_plan', null, Plan::query()->whereNotNull('stripe_price_id')->exists()),
            ],
            Integration::Google => [
                $this->requirement('google_client_id', 'GOOGLE_CLIENT_ID', filled(config('services.google.client_id'))),
                $this->requirement('google_client_secret', 'GOOGLE_CLIENT_SECRET', filled(config('services.google.client_secret'))),
            ],
            Integration::Mail => $this->mailRequirements(),
        };
    }

    /**
     * @return list<array{label_key: string, environment_variable: string|null, is_met: bool}>
     */
    private function mailRequirements(): array
    {
        $mailer = (string) config('mail.default');

        $requirements = [
            $this->requirement('mail_mailer', 'MAIL_MAILER', ! in_array($mailer, self::LOCAL_MAILERS, true)),
            $this->requirement('mail_sender', 'MAIL_FROM_ADDRESS', filled(config('mail.from.address')) && config('mail.from.address') !== self::DEFAULT_MAIL_SENDER),
        ];

        if ($mailer === 'smtp') {
            $requirements[] = $this->requirement('mail_host', 'MAIL_HOST', filled(config('mail.mailers.smtp.host')) && ! in_array(config('mail.mailers.smtp.host'), self::LOCAL_MAIL_HOSTS, true));
        }

        return $requirements;
    }

    /**
     * @return array{label_key: string, environment_variable: string|null, is_met: bool}
     */
    private function requirement(string $labelKey, ?string $environmentVariable, bool $isMet): array
    {
        return [
            'label_key' => $labelKey,
            'environment_variable' => $environmentVariable,
            'is_met' => $isMet,
        ];
    }
}
