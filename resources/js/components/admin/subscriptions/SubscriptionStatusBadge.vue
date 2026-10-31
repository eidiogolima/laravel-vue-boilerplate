<script setup lang="ts">
import { computed } from 'vue';
import { Badge } from '@/components/ui/badge';
import { trans } from '@/lib/translation';
import type { SubscriptionStatus } from '@/types';

const props = defineProps<{
    status: SubscriptionStatus;
}>();

const labels: Record<SubscriptionStatus, string> = {
    trialing: trans('Trialing'),
    active: trans('Active'),
    past_due: trans('Past due'),
    cancelling: trans('Cancelling'),
    canceled: trans('Canceled'),
    incomplete: trans('Incomplete'),
};

const variant = computed(() => {
    if (props.status === 'active') {
        return 'default';
    }

    if (props.status === 'past_due' || props.status === 'incomplete') {
        return 'destructive';
    }

    return 'secondary';
});
</script>

<template>
    <Badge :variant="variant">{{ labels[status] }}</Badge>
</template>
