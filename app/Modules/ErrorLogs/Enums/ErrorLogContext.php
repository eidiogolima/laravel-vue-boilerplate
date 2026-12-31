<?php

declare(strict_types=1);

namespace App\Modules\ErrorLogs\Enums;

enum ErrorLogContext: string
{
    case Http = 'http';
    case Console = 'console';
}
