<?php

declare(strict_types=1);

namespace App\Modules\Billing\Concerns;

trait PlanValidationRules
{
    /**
     * @return array<string, array<int, string>>
     */
    protected function planRules(string $minimumAmount = '0'): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'monthly_amount' => ['required', 'numeric', "min:{$minimumAmount}", 'max:1000000', 'decimal:0,2'],
            'member_limit' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'is_active' => ['boolean'],
        ];
    }

    public function planName(): string
    {
        return $this->string('name')->trim()->toString();
    }

    public function planDescription(): ?string
    {
        return $this->string('description')->trim()->toString() ?: null;
    }

    public function monthlyAmountInCents(): int
    {
        return (int) round($this->float('monthly_amount') * 100);
    }

    public function memberLimit(): ?int
    {
        return $this->filled('member_limit') ? $this->integer('member_limit') : null;
    }

    public function isActive(): bool
    {
        return $this->boolean('is_active');
    }
}
