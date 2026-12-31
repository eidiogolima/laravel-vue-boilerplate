<?php

declare(strict_types=1);

namespace App\Modules\Integrations\Enums;

enum IntegrationStatus: string
{
    case Active = 'active';
    case Incomplete = 'incomplete';
    case Inactive = 'inactive';
}
