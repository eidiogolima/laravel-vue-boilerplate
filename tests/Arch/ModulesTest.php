<?php

declare(strict_types=1);
use App\Modules\Shared\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;

$modules = ['Auth', 'Billing', 'EmailTemplates', 'ErrorLogs', 'Integrations', 'Locale', 'Notifications', 'Shared', 'Teams', 'Users'];

arch('the legacy layer-first directories no longer exist')
    ->expect(['App\Actions', 'App\Models', 'App\Enums', 'App\Policies', 'App\Concerns', 'App\Services', 'App\Listeners'])
    ->not->toBeUsed();

arch('the shared kernel does not depend on feature modules')
    ->expect('App\Modules\Shared')
    ->not->toUse(array_map(
        fn (string $module): string => "App\\Modules\\{$module}",
        array_values(array_diff($modules, ['Shared'])),
    ));

arch('domain code does not depend on the HTTP layer')
    ->expect(['App\Modules\*\Actions', 'App\Modules\*\Models', 'App\Modules\*\Enums'])
    ->not->toUse(['App\Modules\*\Http', 'Illuminate\Http\Request']);

arch('models extend Eloquent')
    ->expect('App\Modules\*\Models')
    ->toExtend(Model::class);

arch('controllers extend the shared base controller')
    ->expect('App\Modules\*\Http\Controllers')
    ->toExtend(Controller::class)
    ->ignoring(Controller::class);

arch('every module is wired by a service provider where it needs one')
    ->expect('App\Modules\*\Providers')
    ->toExtend(ServiceProvider::class);
