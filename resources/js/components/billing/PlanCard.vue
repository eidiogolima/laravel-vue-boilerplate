<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import { Check } from '@lucide/vue';
import CheckoutController from '@/actions/App/Modules/Billing/Http/Controllers/CheckoutController';
import SubscriptionController from '@/actions/App/Modules/Billing/Http/Controllers/SubscriptionController';
import InputError from '@/components/InputError.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardFooter,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { Spinner } from '@/components/ui/spinner';
import { formatCurrency } from '@/lib/formatters';
import { trans } from '@/lib/translation';
import type { Plan, Team } from '@/types';

const props = defineProps<{
    plan: Plan;
    team: Team;
    currentPlanId: number;
    isSubscribed: boolean;
    canManageBilling: boolean;
}>();

const isCurrent = props.plan.id === props.currentPlanId;
const action = props.isSubscribed
    ? SubscriptionController.update.form(props.team.id)
    : CheckoutController.store.form(props.team.id);
</script>

<template>
    <Card :class="{ 'border-primary': isCurrent }">
        <CardHeader>
            <CardTitle class="flex items-center justify-between gap-2">
                {{ plan.name }}
                <Badge v-if="isCurrent" variant="outline">
                    {{ trans('Current plan') }}
                </Badge>
            </CardTitle>
            <CardDescription v-if="plan.description">{{
                plan.description
            }}</CardDescription>
        </CardHeader>
        <CardContent class="flex flex-col gap-4">
            <p class="text-3xl font-semibold tabular-nums">
                {{ formatCurrency(plan.monthly_amount / 100) }}
                <span class="text-sm font-normal text-muted-foreground">
                    {{ trans('per month') }}
                </span>
            </p>
            <p class="flex items-center gap-2 text-sm text-muted-foreground">
                <Check class="size-4 text-emerald-600" />
                {{
                    plan.member_limit === null
                        ? trans('Unlimited members')
                        : trans('Up to :count members', {
                              count: plan.member_limit,
                          })
                }}
            </p>
        </CardContent>
        <CardFooter v-if="plan.is_paid && !isCurrent && canManageBilling">
            <Form
                v-bind="action"
                v-slot="{ errors, processing }"
                class="flex w-full flex-col gap-2"
            >
                <input type="hidden" name="plan_id" :value="plan.id" />
                <Button
                    type="submit"
                    :disabled="processing"
                    :data-test="`select-plan-${plan.id}`"
                >
                    <Spinner v-if="processing" />
                    {{
                        isSubscribed
                            ? trans('Switch to :plan', { plan: plan.name })
                            : trans('Subscribe')
                    }}
                </Button>
                <InputError :message="errors.plan_id" />
            </Form>
        </CardFooter>
    </Card>
</template>
