<?php

declare(strict_types=1);

namespace App\Modules\EmailTemplates\Enums;

enum EmailPreviewScheme: string
{
    case Light = 'light';
    case Dark = 'dark';
}
