<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import PlanController from '@/actions/App/Modules/Billing/Http/Controllers/Admin/PlanController';
import PlanForm from '@/components/admin/plans/PlanForm.vue';
import Heading from '@/components/Heading.vue';
import PageContainer from '@/components/PageContainer.vue';
import { trans } from '@/lib/translation';
import { create, index } from '@/routes/admin/plans';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Plans', href: index() },
            { title: 'New plan', href: create() },
        ],
    },
});
</script>

<template>
    <Head :title="trans('New plan')" />

    <PageContainer size="narrow">
        <Heading
            :title="trans('New plan')"
            :description="trans('Create a plan that teams can subscribe to.')"
        />

        <PlanForm
            :action="PlanController.store.form()"
            :submit-label="trans('Create plan')"
        />
    </PageContainer>
</template>
