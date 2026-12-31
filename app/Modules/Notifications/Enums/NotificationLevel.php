<?php

declare(strict_types=1);

namespace App\Modules\Notifications\Enums;

enum NotificationLevel: string
{
    case Info = 'info';
    case Success = 'success';
    case Warning = 'warning';
    case Error = 'error';
}
