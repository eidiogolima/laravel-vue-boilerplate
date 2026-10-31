<?php

declare(strict_types=1);

namespace App\Enums;

enum EmailPreviewScheme: string
{
    case Light = 'light';
    case Dark = 'dark';
}
