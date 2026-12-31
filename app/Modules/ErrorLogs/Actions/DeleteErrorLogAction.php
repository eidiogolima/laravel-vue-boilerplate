<?php

declare(strict_types=1);

namespace App\Modules\ErrorLogs\Actions;

use App\Modules\ErrorLogs\Models\ErrorLog;

class DeleteErrorLogAction
{
    public function handle(ErrorLog $errorLog): void
    {
        $errorLog->delete();
    }
}
