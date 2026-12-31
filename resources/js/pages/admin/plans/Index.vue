<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import { Pencil, Plus, Star } from '@lucide/vue';
import PlanController from '@/actions/App/Modules/Billing/Http/Controllers/Admin/PlanController';
import PaginationControls from '@/components/admin/PaginationControls.vue';
import DeletePlanDialog from '@/components/admin/plans/DeletePlanDialog.vue';
import Heading from '@/components/Heading.vue';
import PageContainer from '@/components/PageContainer.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import { formatCurrency } from '@/lib/formatters';
import { trans } from '@/lib/translation';
import { create, edit, index } from '@/routes/admin/plans';
import type { PaginatedResource, Plan } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Plans', href: index() }],
    },
});

defineProps<{
    plans: PaginatedResource<Plan>;
}>();
</script>

<template>
    <Head :title="trans('Plans')" />

    <PageContainer>
        <div
            class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between"
        >
            <Heading
                :title="trans('Plans')"
                :description="
                    trans('Create and manage the plans teams can subscribe to.')
                "
            />
            <Button as-child>
                <Link :href="create()" data-test="create-plan-link">
                    <Plus />
                    {{ trans('New plan') }}
                </Link>
            </Button>
        </div>

        <Card>
            <CardContent class="flex flex-col gap-4">
                <div class="overflow-x-auto rounded-lg border">
                    <table class="w-full text-sm">
                        <thead
                            class="bg-muted/50 text-left text-muted-foreground"
                        >
                            <tr>
                                <th class="px-4 py-3 font-medium">
                                    {{ trans('Plan') }}
                                </th>
                                <th class="px-4 py-3 font-medium">
                                    {{ trans('Monthly price') }}
                                </th>
                                <th
                                    class="hidden px-4 py-3 font-medium md:table-cell"
                                >
                                    {{ trans('Member limit') }}
                                </th>
                                <th class="px-4 py-3 font-medium">
                                    {{ trans('Status') }}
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
                                v-for="plan in plans.data"
                                :key="plan.id"
                                class="transition-colors hover:bg-muted/40"
                            >
                                <td class="px-4 py-3">
                                    <div class="flex flex-col">
                                        <span
                                            class="flex items-center gap-2 font-medium"
                                        >
                                            {{ plan.name }}
                                            <Badge
                                                v-if="plan.is_default"
                                                variant="outline"
                                            >
                                                {{ trans('Default') }}
                                            </Badge>
                                        </span>
                                        <span
                                            v-if="plan.description"
                                            class="text-xs text-muted-foreground"
                                            >{{ plan.description }}</span
                                        >
                                    </div>
                                </td>
                                <td class="px-4 py-3 tabular-nums">
                                    {{
                                        formatCurrency(
                                            plan.monthly_amount / 100,
                                        )
                                    }}
                                </td>
                                <td
                                    class="hidden px-4 py-3 text-muted-foreground md:table-cell"
                                >
                                    {{
                                        plan.member_limit ?? trans('Unlimited')
                                    }}
                                </td>
                                <td class="px-4 py-3">
                                    <Badge
                                        :variant="
                                            plan.is_active
                                                ? 'default'
                                                : 'secondary'
                                        "
                                    >
                                        {{
                                            plan.is_active
                                                ? trans('Active')
                                                : trans('Inactive')
                                        }}
                                    </Badge>
                                </td>
                                <td class="px-4 py-3">
                                    <div
                                        class="flex items-center justify-end gap-1"
                                    >
                                        <Form
                                            v-if="
                                                !plan.is_paid &&
                                                !plan.is_default
                                            "
                                            v-bind="
                                                PlanController.setDefault.form(
                                                    plan.id,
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
                                                    trans('Make default')
                                                "
                                                data-test="make-default-plan-button"
                                            >
                                                <Star />
                                            </Button>
                                        </Form>
                                        <Button
                                            variant="ghost"
                                            size="icon-sm"
                                            as-child
                                        >
                                            <Link
                                                :href="edit(plan.id)"
                                                :aria-label="trans('Edit plan')"
                                                data-test="edit-plan-link"
                                            >
                                                <Pencil />
                                            </Link>
                                        </Button>
                                        <DeletePlanDialog
                                            v-if="plan.can_be_deleted"
                                            :plan="plan"
                                        />
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="!plans.data.length">
                                <td
                                    colspan="5"
                                    class="px-4 py-10 text-center text-muted-foreground"
                                >
                                    {{ trans('No plans found.') }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <PaginationControls :paginator="plans" />
            </CardContent>
        </Card>
    </PageContainer>
</template>
