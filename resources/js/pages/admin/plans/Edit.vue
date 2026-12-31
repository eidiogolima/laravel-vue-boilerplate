<script setup lang="ts">
import { Head, setLayoutProps } from '@inertiajs/vue3';
import PlanController from '@/actions/App/Modules/Billing/Http/Controllers/Admin/PlanController';
import PlanForm from '@/components/admin/plans/PlanForm.vue';
import Heading from '@/components/Heading.vue';
import PageContainer from '@/components/PageContainer.vue';
import { trans } from '@/lib/translation';
import { edit, index } from '@/routes/admin/plans';
import type { Plan } from '@/types';

const props = defineProps<{
    plan: Plan;
    subscribersCount: number;
}>();

setLayoutProps({
    breadcrumbs: [
        { title: 'Plans', href: index() },
        { title: 'Edit plan', href: edit(props.plan.id) },
    ],
});
</script>

<template>
    <Head :title="trans('Edit plan')" />

    <PageContainer size="narrow">
        <Heading
            :title="trans('Edit plan')"
            :description="
                trans('Update the details of :name.', { name: plan.name })
            "
        />

        <PlanForm
            :action="PlanController.update.form(plan.id)"
            :plan="plan"
            :subscribers-count="subscribersCount"
            :submit-label="trans('Save changes')"
        />
    </PageContainer>
</template>
