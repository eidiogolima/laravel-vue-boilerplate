<?php

declare(strict_types=1);

namespace App\Enums;

enum BillingPlan: string
{
    case Free = 'free';
    case Pro = 'pro';
    case Business = 'business';

    public function isPaid(): bool
    {
        return $this !== self::Free;
    }

    public function priceId(): ?string
    {
        return config("billing.plans.{$this->value}.price_id");
    }

    public function monthlyAmount(): int
    {
        return (int) config("billing.plans.{$this->value}.monthly_amount");
    }

    public function memberLimit(): ?int
    {
        return config("billing.plans.{$this->value}.member_limit");
    }

    public function translationKey(): string
    {
        return "messages.billing.plans.{$this->value}";
    }

    /**
     * @return array<int, self>
     */
    public static function paid(): array
    {
        return array_values(array_filter(self::cases(), fn (self $plan): bool => $plan->isPaid()));
    }

    /**
     * @return array<int, string>
     */
    public static function paidValues(): array
    {
        return array_map(fn (self $plan): string => $plan->value, self::paid());
    }

    public static function fromPriceId(?string $priceId): self
    {
        foreach (self::paid() as $plan) {
            if ($plan->priceId() !== null && $plan->priceId() === $priceId) {
                return $plan;
            }
        }

        return self::Free;
    }
}
