<?php

declare(strict_types=1);

namespace App\Modules\ErrorLogs\Actions;

use Illuminate\Support\Str;

class MakeProjectRelativePathAction
{
    public function handle(string $absolutePath): string
    {
        return Str::after($absolutePath, base_path().DIRECTORY_SEPARATOR);
    }
}
