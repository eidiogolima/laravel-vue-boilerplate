<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Actions\Integrations\ListIntegrationsAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Integrations\IndexIntegrationRequest;
use App\Http\Resources\IntegrationResource;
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
