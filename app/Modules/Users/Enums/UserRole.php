<?php

declare(strict_types=1);

namespace App\Modules\Users\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case User = 'user';
}
