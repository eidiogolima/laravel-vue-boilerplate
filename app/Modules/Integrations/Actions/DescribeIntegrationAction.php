<?php

declare(strict_types=1);

namespace App\Modules\Integrations\Actions;

use App\Modules\Integrations\Enums\Integration;

class DescribeIntegrationAction
{
    public function __construct(
        private readonly ResolveIntegrationRequirementsAction $resolveRequirements,
        private readonly ResolveIntegrationStatusAction $resolveStatus,
    ) {}

    /**
     * @return array{
     *     value: string,
     *     name: string,
     *     description: string,
     *     status: string,
     *     requirements: list<array{label: string, environment_variable: string|null, is_met: bool}>,
     *     activation_steps: list<string>,
     *     deactivation_steps: list<string>,
     *     documentation_url: string
     * }
     */
    public function handle(Integration $integration): array
    {
        $key = $integration->translationKey();
        $requirements = $this->resolveRequirements->handle($integration);

        return [
            'value' => $integration->value,
            'name' => __("{$key}.name"),
            'description' => __("{$key}.description"),
            'status' => $this->resolveStatus->handle($requirements)->value,
            'requirements' => array_map(fn (array $requirement): array => [
                'label' => __("{$key}.requirements.{$requirement['label_key']}"),
                'environment_variable' => $requirement['environment_variable'],
                'is_met' => $requirement['is_met'],
            ], $requirements),
            'activation_steps' => array_values((array) __("{$key}.activation_steps")),
            'deactivation_steps' => array_values((array) __("{$key}.deactivation_steps")),
            'documentation_url' => $integration->documentationUrl(),
        ];
    }
}
