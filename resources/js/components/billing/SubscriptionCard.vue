<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import BillingPortalController from '@/actions/App/Modules/Billing/Http/Controllers/BillingPortalController';
import SubscriptionController from '@/actions/App/Modules/Billing/Http/Controllers/SubscriptionController';
import { Alert, AlertDescription } from '@/components/ui/alert';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { Spinner } from '@/components/ui/spinner';
import { formatLongDate } from '@/lib/formatters';
import { trans } from '@/lib/translation';
import type { BillingSubscription, Plan, Team } from '@/types';

defineProps<{
    team: Team;
    plan: Plan;
    subscription: BillingSubscription | null;
    hasStripeCustomer: boolean;
}>();

const formatDate = (isoDateTime: string | null): string =>
    isoDateTime ? formatLongDate(isoDateTime.slice(0, 10)) : '—';
</script>

<template>
    <Card>
        <CardHeader>
            <CardTitle>
                {{ trans('Current plan: :plan', { plan: plan.name }) }}
            </CardTitle>
            <CardDescription v-if="subscription?.on_grace_period">
                {{
                    trans(
                        'Your subscription was cancelled and stays active until :date.',
                        { date: formatDate(subscription.ends_at) },
                    )
                }}
            </CardDescription>
            <CardDescription v-else-if="subscription?.on_trial">
                {{
                    trans('Your trial ends on :date.', {
                        date: formatDate(subscription.trial_ends_at),
                    })
                }}
            </CardDescription>
            <CardDescription v-else-if="subscription">
                {{ trans('Your subscription is active.') }}
            </CardDescription>
            <CardDescription v-else>
                {{ trans('You are using the free plan.') }}
            </CardDescription>
        </CardHeader>
        <CardContent class="flex flex-col gap-4">
            <Alert v-if="subscription?.is_past_due" variant="destructive">
                <AlertDescription>
                    {{
                        trans(
                            'The latest payment failed. Update your payment method to keep your plan.',
                        )
                    }}
                </AlertDescription>
            </Alert>
            <div class="flex flex-wrap gap-2">
                <Form
                    v-if="hasStripeCustomer"
                    v-bind="BillingPortalController.store.form(team.id)"
                    v-slot="{ processing }"
                >
                    <Button
                        type="submit"
                        variant="outline"
                        :disabled="processing"
                        data-test="open-billing-portal-button"
                    >
                        <Spinner v-if="processing" />
                        {{ trans('Manage payment and invoices') }}
                    </Button>
                </Form>
                <Form
                    v-if="subscription?.on_grace_period"
                    v-bind="SubscriptionController.resume.form(team.id)"
                    :options="{ preserveScroll: true }"
                    v-slot="{ processing }"
                >
                    <Button
                        type="submit"
                        :disabled="processing"
                        data-test="resume-subscription-button"
                    >
                        <Spinner v-if="processing" />
                        {{ trans('Resume subscription') }}
                    </Button>
                </Form>
                <Form
                    v-else-if="subscription"
                    v-bind="SubscriptionController.destroy.form(team.id)"
                    :options="{ preserveScroll: true }"
                    v-slot="{ processing }"
                >
                    <Button
                        type="submit"
                        variant="destructive"
                        :disabled="processing"
                        data-test="cancel-subscription-button"
                    >
                        <Spinner v-if="processing" />
                        {{ trans('Cancel subscription') }}
                    </Button>
                </Form>
            </div>
        </CardContent>
    </Card>
</template>
