<?php

declare(strict_types=1);

namespace App\Modules\ErrorLogs\Actions;

use App\Modules\ErrorLogs\Models\ErrorLog;

class CountOpenErrorLogsAction
{
    public function handle(): int
    {
        return ErrorLog::query()->whereNull('resolved_at')->count();
    }
}
