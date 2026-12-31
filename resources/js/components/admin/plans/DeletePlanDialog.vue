<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import { Trash2 } from '@lucide/vue';
import PlanController from '@/actions/App/Modules/Billing/Http/Controllers/Admin/PlanController';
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
import type { Plan } from '@/types';

defineProps<{
    plan: Plan;
}>();
</script>

<template>
    <Dialog>
        <DialogTrigger as-child>
            <Button
                variant="ghost"
                size="icon-sm"
                class="text-muted-foreground hover:text-destructive"
                :aria-label="trans('Delete plan')"
                data-test="delete-plan-button"
            >
                <Trash2 />
            </Button>
        </DialogTrigger>
        <DialogContent>
            <Form
                v-bind="PlanController.destroy.form(plan.id)"
                :options="{ preserveScroll: true }"
                class="flex flex-col gap-6"
                v-slot="{ errors, processing }"
            >
                <DialogHeader>
                    <DialogTitle>{{ trans('Delete plan') }}</DialogTitle>
                    <DialogDescription>
                        {{
                            trans(
                                'Are you sure you want to delete :name? This action cannot be undone.',
                                { name: plan.name },
                            )
                        }}
                    </DialogDescription>
                </DialogHeader>
                <p v-if="errors.plan" class="text-sm text-destructive">
                    {{ errors.plan }}
                </p>
                <DialogFooter class="gap-2">
                    <DialogClose as-child>
                        <Button variant="secondary">{{
                            trans('Cancel')
                        }}</Button>
                    </DialogClose>
                    <Button
                        type="submit"
                        variant="destructive"
                        :disabled="processing"
                        data-test="confirm-delete-plan-button"
                    >
                        <Spinner v-if="processing" />
                        {{ trans('Delete plan') }}
                    </Button>
                </DialogFooter>
            </Form>
        </DialogContent>
    </Dialog>
</template>
