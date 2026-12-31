<?php

declare(strict_types=1);

namespace App\Modules\ErrorLogs\Actions;

use App\Modules\ErrorLogs\Models\ErrorLog;

class UpdateErrorLogResolutionAction
{
    public function handle(ErrorLog $errorLog, bool $isResolved): void
    {
        ErrorLog::query()
            ->where('hash', $errorLog->hash)
            ->update(['resolved_at' => $isResolved ? now() : null]);
    }
}
