<script setup lang="ts">
import type { FormComponentProps } from '@inertiajs/core';
import { Form, Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import InputError from '@/components/InputError.vue';
import { Alert, AlertDescription } from '@/components/ui/alert';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardFooter,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { trans } from '@/lib/translation';
import { index } from '@/routes/admin/plans';
import type { Plan } from '@/types';

const props = defineProps<{
    action: Pick<FormComponentProps, 'action' | 'method'>;
    submitLabel: string;
    plan?: Plan | null;
    subscribersCount?: number;
}>();

const isActive = ref(props.plan?.is_active ?? true);
const isAmountLocked =
    props.plan !== undefined && props.plan !== null && !props.plan.is_paid;
const isStatusLocked = props.plan?.is_default ?? false;
</script>

<template>
    <Form
        v-bind="action"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-6"
    >
        <Card>
            <CardHeader>
                <CardTitle>{{ trans('Plan details') }}</CardTitle>
                <CardDescription>
                    {{
                        trans(
                            'Name, description, monthly price and member limit.',
                        )
                    }}
                </CardDescription>
            </CardHeader>
            <CardContent class="grid gap-6 sm:grid-cols-2">
                <div class="grid gap-2 sm:col-span-2">
                    <Label for="name">{{ trans('Name') }}</Label>
                    <Input
                        id="name"
                        name="name"
                        required
                        :default-value="plan?.name"
                        :placeholder="trans('Plan name')"
                    />
                    <InputError :message="errors.name" />
                </div>

                <div class="grid gap-2 sm:col-span-2">
                    <Label for="description">{{ trans('Description') }}</Label>
                    <textarea
                        id="description"
                        name="description"
                        rows="3"
                        :value="plan?.description ?? ''"
                        class="min-h-20 w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
                    />
                    <InputError :message="errors.description" />
                </div>

                <div class="grid gap-2">
                    <Label for="monthly_amount">{{
                        trans('Monthly price')
                    }}</Label>
                    <Input
                        id="monthly_amount"
                        name="monthly_amount"
                        type="number"
                        step="0.01"
                        min="0"
                        required
                        :readonly="isAmountLocked"
                        :default-value="
                            plan ? (plan.monthly_amount / 100).toFixed(2) : '0'
                        "
                    />
                    <p class="text-xs text-muted-foreground">
                        {{
                            isAmountLocked
                                ? trans('Free plans cannot have a price.')
                                : trans(
                                      'Plans with a price above zero are created in Stripe.',
                                  )
                        }}
                    </p>
                    <InputError :message="errors.monthly_amount" />
                </div>

                <div class="grid gap-2">
                    <Label for="member_limit">{{
                        trans('Member limit')
                    }}</Label>
                    <Input
                        id="member_limit"
                        name="member_limit"
                        type="number"
                        min="1"
                        :default-value="plan?.member_limit ?? ''"
                        :placeholder="trans('Unlimited')"
                    />
                    <InputError :message="errors.member_limit" />
                </div>

                <div class="grid gap-2 sm:col-span-2">
                    <div class="flex items-start gap-3">
                        <Checkbox
                            id="is_active"
                            v-model="isActive"
                            class="mt-0.5"
                            :disabled="isStatusLocked"
                        />
                        <div class="grid gap-1">
                            <Label for="is_active" class="leading-snug">
                                {{ trans('Available for new subscriptions') }}
                            </Label>
                            <p class="text-sm text-muted-foreground">
                                {{
                                    isStatusLocked
                                        ? trans(
                                              'The default plan is always available.',
                                          )
                                        : trans(
                                              'Inactive plans are hidden from teams.',
                                          )
                                }}
                            </p>
                        </div>
                    </div>
                    <input
                        type="hidden"
                        name="is_active"
                        :value="isActive ? 1 : 0"
                    />
                    <InputError :message="errors.is_active" />
                </div>

                <Alert
                    v-if="plan?.is_paid && (subscribersCount ?? 0) > 0"
                    class="sm:col-span-2"
                >
                    <AlertDescription>
                        {{
                            trans(
                                'Changing the price only affects new subscriptions. The :count current subscribers keep their price.',
                                { count: subscribersCount ?? 0 },
                            )
                        }}
                    </AlertDescription>
                </Alert>
            </CardContent>
            <CardFooter class="justify-end gap-2 border-t pt-6">
                <Button variant="outline" as-child>
                    <Link :href="index()">{{ trans('Cancel') }}</Link>
                </Button>
                <Button
                    type="submit"
                    :disabled="processing"
                    data-test="save-plan-button"
                >
                    <Spinner v-if="processing" />
                    {{ submitLabel }}
                </Button>
            </CardFooter>
        </Card>
    </Form>
</template>
