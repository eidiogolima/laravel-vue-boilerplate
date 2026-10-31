<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import IntegrationCard from '@/components/admin/integrations/IntegrationCard.vue';
import PaginationControls from '@/components/admin/PaginationControls.vue';
import Heading from '@/components/Heading.vue';
import PageContainer from '@/components/PageContainer.vue';
import { trans } from '@/lib/translation';
import { index } from '@/routes/admin/integrations';
import type { Integration, PaginatedResource } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Integrations', href: index() }],
    },
});

defineProps<{
    integrations: PaginatedResource<Integration>;
}>();
</script>

<template>
    <Head :title="trans('Integrations')" />

    <PageContainer>
        <Heading
            :title="trans('Integrations')"
            :description="
                trans(
                    'See which external services are connected and what to do to turn each one on or off.',
                )
            "
        />

        <IntegrationCard
            v-for="integration in integrations.data"
            :key="integration.value"
            :integration="integration"
        />

        <PaginationControls :paginator="integrations" />
    </PageContainer>
</template>
