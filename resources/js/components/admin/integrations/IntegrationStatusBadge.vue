<script setup lang="ts">
import { CircleAlert, CircleCheck, CircleSlash } from '@lucide/vue';
import { Badge } from '@/components/ui/badge';
import { trans } from '@/lib/translation';
import type { IntegrationStatus } from '@/types';

defineProps<{
    status: IntegrationStatus;
}>();
</script>

<template>
    <Badge v-if="status === 'active'" class="gap-1">
        <CircleCheck />
        {{ trans('Active') }}
    </Badge>
    <Badge
        v-else-if="status === 'incomplete'"
        variant="destructive"
        class="gap-1"
    >
        <CircleAlert />
        {{ trans('Incomplete setup') }}
    </Badge>
    <Badge v-else variant="secondary" class="gap-1">
        <CircleSlash />
        {{ trans('Inactive') }}
    </Badge>
</template>
