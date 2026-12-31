<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import { ArrowLeftRight } from '@lucide/vue';
import SubscriptionController from '@/actions/App/Modules/Billing/Http/Controllers/Admin/SubscriptionController';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { Spinner } from '@/components/ui/spinner';
import { trans } from '@/lib/translation';
import type { AdminSubscription, Plan } from '@/types';

defineProps<{
    subscription: AdminSubscription;
    plans: Plan[];
}>();
</script>

<template>
    <Dialog>
        <DialogTrigger as-child>
            <Button
                variant="ghost"
                size="icon-sm"
                :aria-label="trans('Change plan')"
                data-test="change-subscription-plan-button"
            >
                <ArrowLeftRight />
            </Button>
        </DialogTrigger>
        <DialogContent>
            <Form
                v-bind="SubscriptionController.update.form(subscription.id)"
                :options="{ preserveScroll: true }"
                class="flex flex-col gap-6"
                v-slot="{ errors, processing }"
            >
                <DialogHeader>
                    <DialogTitle>{{ trans('Change plan') }}</DialogTitle>
                    <DialogDescription>
                        {{
                            trans('Choose the new plan for :team.', {
                                team: subscription.team?.name ?? '',
                            })
                        }}
                    </DialogDescription>
                </DialogHeader>
                <div class="grid gap-2">
                    <Select
                        name="plan_id"
                        :default-value="
                            subscription.plan
                                ? String(subscription.plan.id)
                                : undefined
                        "
                    >
                        <SelectTrigger
                            class="w-full"
                            :aria-label="trans('Plan')"
                        >
                            <SelectValue
                                :placeholder="trans('Select an option')"
                            />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem
                                v-for="plan in plans.filter(
                                    (option) => option.is_paid,
                                )"
                                :key="plan.id"
                                :value="String(plan.id)"
                            >
                                {{ plan.name }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                    <InputError :message="errors.plan_id" />
                </div>
                <DialogFooter class="gap-2">
                    <DialogClose as-child>
                        <Button variant="secondary">{{
                            trans('Cancel')
                        }}</Button>
                    </DialogClose>
                    <Button
                        type="submit"
                        :disabled="processing"
                        data-test="confirm-change-subscription-plan-button"
                    >
                        <Spinner v-if="processing" />
                        {{ trans('Change plan') }}
                    </Button>
                </DialogFooter>
            </Form>
        </DialogContent>
    </Dialog>
</template>
