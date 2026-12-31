<?php

declare(strict_types=1);

namespace App\Modules\Locale\Http\Controllers;

use App\Modules\Locale\Actions\RememberLocaleAction;
use App\Modules\Locale\Http\Requests\UpdateLocaleRequest;
use App\Modules\Shared\Http\Controllers\Controller;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

class LocaleController extends Controller
{
    public function update(UpdateLocaleRequest $request, RememberLocaleAction $rememberLocale): Response
    {
        $rememberLocale->handle($request->locale());

        return Inertia::location(url()->previous(route('home')));
    }
}
