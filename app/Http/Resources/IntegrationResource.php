<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Actions\Integrations\DescribeIntegrationAction;
use App\Enums\Integration;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Integration
 */
class IntegrationResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return app(DescribeIntegrationAction::class)->handle($this->resource);
    }
}
