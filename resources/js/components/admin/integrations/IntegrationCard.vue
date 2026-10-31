<script setup lang="ts">
import { CircleAlert, CircleCheck, ExternalLink } from '@lucide/vue';
import { computed } from 'vue';
import IntegrationStatusBadge from '@/components/admin/integrations/IntegrationStatusBadge.vue';
import IntegrationSteps from '@/components/admin/integrations/IntegrationSteps.vue';
import { Alert, AlertDescription } from '@/components/ui/alert';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { trans } from '@/lib/translation';
import type { Integration } from '@/types';

const props = defineProps<{
    integration: Integration;
}>();

const pendingRequirements = computed(() =>
    props.integration.requirements.filter((requirement) => !requirement.is_met),
);
const isActive = computed(() => props.integration.status === 'active');
</script>

<template>
    <Card :data-test="`integration-${integration.value}`">
        <CardHeader>
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div class="flex flex-col gap-1.5">
                    <CardTitle class="flex items-center gap-2">
                        {{ integration.name }}
                        <IntegrationStatusBadge :status="integration.status" />
                    </CardTitle>
                    <CardDescription>
                        {{ integration.description }}
                    </CardDescription>
                </div>
                <Button variant="outline" size="sm" as-child>
                    <a
                        :href="integration.documentation_url"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        <ExternalLink />
                        {{ trans('Documentation') }}
                    </a>
                </Button>
            </div>
        </CardHeader>
        <CardContent class="flex flex-col gap-4">
            <ul class="flex flex-col gap-2 text-sm">
                <li
                    v-for="requirement in integration.requirements"
                    :key="requirement.label"
                    class="flex flex-wrap items-center gap-2"
                >
                    <CircleCheck
                        v-if="requirement.is_met"
                        class="size-4 text-emerald-600 dark:text-emerald-400"
                    />
                    <CircleAlert
                        v-else
                        class="size-4 text-amber-600 dark:text-amber-400"
                    />
                    <span>{{ requirement.label }}</span>
                    <code
                        v-if="requirement.environment_variable"
                        class="rounded bg-muted px-1.5 py-0.5 text-xs"
                    >
                        {{ requirement.environment_variable }}
                    </code>
                    <span class="sr-only">
                        {{
                            requirement.is_met
                                ? trans('Configured')
                                : trans('Pending')
                        }}
                    </span>
                </li>
            </ul>

            <Alert v-if="!isActive">
                <AlertDescription>
                    {{
                        trans(
                            'Pending: :items. Follow the activation steps below.',
                            {
                                items: pendingRequirements
                                    .map((requirement) => requirement.label)
                                    .join(', '),
                            },
                        )
                    }}
                </AlertDescription>
            </Alert>

            <div class="grid gap-3 lg:grid-cols-2">
                <IntegrationSteps
                    :title="trans('How to activate')"
                    :steps="integration.activation_steps"
                    :default-open="!isActive"
                />
                <IntegrationSteps
                    :title="trans('How to deactivate')"
                    :steps="integration.deactivation_steps"
                    :default-open="isActive"
                />
            </div>
        </CardContent>
    </Card>
</template>
