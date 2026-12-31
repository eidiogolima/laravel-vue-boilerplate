<?php

declare(strict_types=1);

namespace App\Modules\EmailTemplates\Http\Resources;

use App\Modules\EmailTemplates\Actions\DescribeEmailTemplateAction;
use App\Modules\EmailTemplates\Enums\EmailTemplate;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin EmailTemplate
 */
class EmailTemplateResource extends JsonResource
{
    /**
     * @return array{value: string, name: string, description: string, subject: string}
     */
    public function toArray(Request $request): array
    {
        return app(DescribeEmailTemplateAction::class)->handle($this->resource, $request->user());
    }
}
