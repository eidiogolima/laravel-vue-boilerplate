<?php

declare(strict_types=1);

namespace App\Modules\Integrations\Actions;

use App\Modules\Integrations\Enums\IntegrationStatus;

class ResolveIntegrationStatusAction
{
    /**
     * @param  list<array{label_key: string, environment_variable: string|null, is_met: bool}>  $requirements
     */
    public function handle(array $requirements): IntegrationStatus
    {
        if (array_all($requirements, fn (array $requirement): bool => $requirement['is_met'])) {
            return IntegrationStatus::Active;
        }

        $hasAnyConfiguration = array_any(
            $requirements,
            fn (array $requirement): bool => $requirement['environment_variable'] !== null && $requirement['is_met'],
        );

        return $hasAnyConfiguration ? IntegrationStatus::Incomplete : IntegrationStatus::Inactive;
    }
}
