<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import { CircleX } from '@lucide/vue';
import SubscriptionController from '@/actions/App/Modules/Billing/Http/Controllers/Admin/SubscriptionController';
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
import { Spinner } from '@/components/ui/spinner';
import { trans } from '@/lib/translation';
import type { AdminSubscription } from '@/types';

defineProps<{
    subscription: AdminSubscription;
}>();
</script>

<template>
    <Dialog>
        <DialogTrigger as-child>
            <Button
                variant="ghost"
                size="icon-sm"
                class="text-muted-foreground hover:text-destructive"
                :aria-label="trans('Cancel subscription')"
                data-test="cancel-subscription-dialog-button"
            >
                <CircleX />
            </Button>
        </DialogTrigger>
        <DialogContent>
            <DialogHeader>
                <DialogTitle>{{ trans('Cancel subscription') }}</DialogTitle>
                <DialogDescription>
                    {{
                        trans(
                            'Cancel the subscription of :team at the end of the billing period, or right now.',
                            { team: subscription.team?.name ?? '' },
                        )
                    }}
                </DialogDescription>
            </DialogHeader>
            <DialogFooter class="gap-2 sm:flex-wrap">
                <DialogClose as-child>
                    <Button variant="secondary">{{ trans('Close') }}</Button>
                </DialogClose>
                <Form
                    v-bind="SubscriptionController.cancel.form(subscription.id)"
                    :options="{ preserveScroll: true }"
                    v-slot="{ processing }"
                >
                    <input type="hidden" name="immediately" value="0" />
                    <Button
                        type="submit"
                        variant="outline"
                        :disabled="processing"
                        data-test="cancel-at-period-end-button"
                    >
                        <Spinner v-if="processing" />
                        {{ trans('Cancel at period end') }}
                    </Button>
                </Form>
                <Form
                    v-bind="SubscriptionController.cancel.form(subscription.id)"
                    :options="{ preserveScroll: true }"
                    v-slot="{ processing }"
                >
                    <input type="hidden" name="immediately" value="1" />
                    <Button
                        type="submit"
                        variant="destructive"
                        :disabled="processing"
                        data-test="cancel-immediately-button"
                    >
                        <Spinner v-if="processing" />
                        {{ trans('Cancel immediately') }}
                    </Button>
                </Form>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
