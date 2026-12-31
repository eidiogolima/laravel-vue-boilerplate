<script setup lang="ts">
import { Form, Head, router } from '@inertiajs/vue3';
import { RotateCcw, Search } from '@lucide/vue';
import { useDebounceFn } from '@vueuse/core';
import { ref, watch } from 'vue';
import SubscriptionController from '@/actions/App/Modules/Billing/Http/Controllers/Admin/SubscriptionController';
import PaginationControls from '@/components/admin/PaginationControls.vue';
import CancelSubscriptionDialog from '@/components/admin/subscriptions/CancelSubscriptionDialog.vue';
import ChangeSubscriptionPlanDialog from '@/components/admin/subscriptions/ChangeSubscriptionPlanDialog.vue';
import SubscriptionStatusBadge from '@/components/admin/subscriptions/SubscriptionStatusBadge.vue';
import Heading from '@/components/Heading.vue';
import PageContainer from '@/components/PageContainer.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { formatLongDate } from '@/lib/formatters';
import { trans } from '@/lib/translation';
import { index } from '@/routes/admin/subscriptions';
import type {
    AdminSubscription,
    PaginatedResource,
    Plan,
    SubscriptionFilters,
    SubscriptionStatus,
} from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Subscriptions', href: index() }],
    },
});

const props = defineProps<{
    subscriptions: PaginatedResource<AdminSubscription>;
    plans: Plan[];
    filters: SubscriptionFilters;
    statuses: SubscriptionStatus[];
}>();

const allStatusesFilter = 'all';
const statusLabels: Record<SubscriptionStatus, string> = {
    trialing: trans('Trialing'),
    active: trans('Active'),
    past_due: trans('Past due'),
    cancelling: trans('Cancelling'),
    canceled: trans('Canceled'),
    incomplete: trans('Incomplete'),
};

const searchTerm = ref(props.filters.search);
const selectedStatus = ref<string>(props.filters.status || allStatusesFilter);

const applyFilters = (): void => {
    router.get(
        index.url(),
        {
            search: searchTerm.value.trim() || undefined,
            status:
                selectedStatus.value === allStatusesFilter
                    ? undefined
                    : selectedStatus.value,
        },
        { preserveState: true, preserveScroll: true, replace: true },
    );
};

const applyFiltersDebounced = useDebounceFn(applyFilters, 300);

watch(searchTerm, applyFiltersDebounced);
watch(selectedStatus, applyFilters);

const formatDate = (isoDateTime: string | null): string =>
    isoDateTime ? formatLongDate(isoDateTime.slice(0, 10)) : '—';

const periodLabel = (subscription: AdminSubscription): string => {
    if (subscription.status === 'trialing') {
        return trans('Trial ends :date', {
            date: formatDate(subscription.trial_ends_at),
        });
    }

    if (subscription.status === 'cancelling') {
        return trans('Ends :date', { date: formatDate(subscription.ends_at) });
    }

    if (subscription.status === 'canceled') {
        return trans('Ended :date', { date: formatDate(subscription.ends_at) });
    }

    return '—';
};
</script>

<template>
    <Head :title="trans('Subscriptions')" />

    <PageContainer>
        <Heading
            :title="trans('Subscriptions')"
            :description="
                trans('Follow and manage the subscriptions of every team.')
            "
        />

        <Card>
            <CardContent class="flex flex-col gap-4">
                <div class="flex flex-col gap-3 sm:flex-row">
                    <div class="relative flex-1">
                        <Search
                            class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground"
                        />
                        <Input
                            v-model="searchTerm"
                            type="search"
                            class="pl-9"
                            :placeholder="trans('Search by team name')"
                            :aria-label="trans('Search by team name')"
                        />
                    </div>
                    <Select v-model="selectedStatus">
                        <SelectTrigger
                            class="w-full sm:w-48"
                            :aria-label="trans('Status')"
                        >
                            <SelectValue />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem :value="allStatusesFilter">
                                {{ trans('All statuses') }}
                            </SelectItem>
                            <SelectItem
                                v-for="status in statuses"
                                :key="status"
                                :value="status"
                            >
                                {{ statusLabels[status] }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                </div>

                <div class="overflow-x-auto rounded-lg border">
                    <table class="w-full text-sm">
                        <thead
                            class="bg-muted/50 text-left text-muted-foreground"
                        >
                            <tr>
                                <th class="px-4 py-3 font-medium">
                                    {{ trans('Team') }}
                                </th>
                                <th class="px-4 py-3 font-medium">
                                    {{ trans('Plan') }}
                                </th>
                                <th class="px-4 py-3 font-medium">
                                    {{ trans('Status') }}
                                </th>
                                <th
                                    class="hidden px-4 py-3 font-medium lg:table-cell"
                                >
                                    {{ trans('Period') }}
                                </th>
                                <th class="px-4 py-3 text-right font-medium">
                                    <span class="sr-only">{{
                                        trans('Actions')
                                    }}</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            <tr
                                v-for="subscription in subscriptions.data"
                                :key="subscription.id"
                                class="transition-colors hover:bg-muted/40"
                            >
                                <td class="px-4 py-3">
                                    <div class="flex flex-col">
                                        <span class="font-medium">{{
                                            subscription.team?.name ?? '—'
                                        }}</span>
                                        <span
                                            class="text-xs text-muted-foreground"
                                            >{{
                                                subscription.team?.owner_email
                                            }}</span
                                        >
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    {{ subscription.plan?.name ?? '—' }}
                                </td>
                                <td class="px-4 py-3">
                                    <SubscriptionStatusBadge
                                        :status="subscription.status"
                                    />
                                </td>
                                <td
                                    class="hidden px-4 py-3 text-muted-foreground lg:table-cell"
                                >
                                    {{ periodLabel(subscription) }}
                                </td>
                                <td class="px-4 py-3">
                                    <div
                                        class="flex items-center justify-end gap-1"
                                    >
                                        <ChangeSubscriptionPlanDialog
                                            v-if="subscription.can_change_plan"
                                            :subscription="subscription"
                                            :plans="plans"
                                        />
                                        <Form
                                            v-if="subscription.can_resume"
                                            v-bind="
                                                SubscriptionController.resume.form(
                                                    subscription.id,
                                                )
                                            "
                                            :options="{ preserveScroll: true }"
                                            v-slot="{ processing }"
                                        >
                                            <Button
                                                type="submit"
                                                variant="ghost"
                                                size="icon-sm"
                                                :disabled="processing"
                                                :aria-label="
                                                    trans('Resume subscription')
                                                "
                                                data-test="resume-subscription-button"
                                            >
                                                <RotateCcw />
                                            </Button>
                                        </Form>
                                        <CancelSubscriptionDialog
                                            v-if="subscription.can_cancel"
                                            :subscription="subscription"
                                        />
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="!subscriptions.data.length">
                                <td
                                    colspan="5"
                                    class="px-4 py-10 text-center text-muted-foreground"
                                >
                                    {{ trans('No subscriptions found.') }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <PaginationControls :paginator="subscriptions" />
            </CardContent>
        </Card>
    </PageContainer>
</template>
