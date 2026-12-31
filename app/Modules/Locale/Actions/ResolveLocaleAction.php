<?php

declare(strict_types=1);

namespace App\Modules\Locale\Actions;

use App\Modules\Locale\Enums\SupportedLocale;

class ResolveLocaleAction
{
    public function handle(?string $preferredLocale): SupportedLocale
    {
        return SupportedLocale::tryFrom((string) $preferredLocale)
            ?? SupportedLocale::tryFrom(config('app.locale'))
            ?? SupportedLocale::English;
    }
}
