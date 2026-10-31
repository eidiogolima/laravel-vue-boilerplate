<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { computed } from 'vue';
import Heading from '@/components/Heading.vue';
import InvoicesCard from '@/components/billing/InvoicesCard.vue';
import PlanCard from '@/components/billing/PlanCard.vue';
import SubscriptionCard from '@/components/billing/SubscriptionCard.vue';
import PageContainer from '@/components/PageContainer.vue';
import { trans } from '@/lib/translation';
import { index } from '@/routes/teams';
import type {
    BillingSubscription,
    Invoice,
    PaginatedResource,
    Plan,
    Team,
} from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Teams', href: index() }],
    },
});

const props = defineProps<{
    team: Team;
    currentPlan: Plan;
    plans: PaginatedResource<Plan>;
    subscription: BillingSubscription | null;
    canManageBilling: boolean;
    hasStripeCustomer: boolean;
    invoices: PaginatedResource<Invoice>;
}>();

const isSubscribed = computed(() => !props.currentPlan.is_default);
</script>

<template>
    <Head :title="trans('Billing')" />

    <PageContainer>
        <Heading
            :title="trans('Billing')"
            :description="
                trans('Manage the plan and payments of :team.', {
                    team: team.name,
                })
            "
        />

        <SubscriptionCard
            :team="team"
            :plan="currentPlan"
            :subscription="subscription"
            :has-stripe-customer="hasStripeCustomer && canManageBilling"
        />

        <div class="grid gap-4 md:grid-cols-3">
            <PlanCard
                v-for="plan in plans.data"
                :key="plan.id"
                :plan="plan"
                :team="team"
                :current-plan-id="currentPlan.id"
                :is-subscribed="isSubscribed"
                :can-manage-billing="canManageBilling"
            />
        </div>

        <InvoicesCard :invoices="invoices" />
    </PageContainer>
</template>
