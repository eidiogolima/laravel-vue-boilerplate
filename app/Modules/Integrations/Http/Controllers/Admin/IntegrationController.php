<?php

declare(strict_types=1);

namespace App\Modules\Integrations\Http\Controllers\Admin;

use App\Modules\Integrations\Actions\ListIntegrationsAction;
use App\Modules\Integrations\Http\Requests\Admin\Integrations\IndexIntegrationRequest;
use App\Modules\Integrations\Http\Resources\IntegrationResource;
use App\Modules\Shared\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class IntegrationController extends Controller
{
    public function index(IndexIntegrationRequest $request, ListIntegrationsAction $listIntegrations): Response
    {
        return Inertia::render('admin/integrations/Index', [
            'integrations' => IntegrationResource::collection($listIntegrations->handle($request->page())),
        ]);
    }
}
