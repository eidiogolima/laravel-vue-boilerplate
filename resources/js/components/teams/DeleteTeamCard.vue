<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import TeamController from '@/actions/App/Modules/Teams/Http/Controllers/TeamController';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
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
import type { Team } from '@/types';

defineProps<{
    team: Team;
}>();
</script>

<template>
    <Card>
        <CardHeader>
            <CardTitle>{{ trans('Delete team') }}</CardTitle>
            <CardDescription>
                {{
                    trans(
                        'Once a team is deleted, all of its resources and data will be permanently deleted.',
                    )
                }}
            </CardDescription>
        </CardHeader>
        <CardContent>
            <Dialog>
                <DialogTrigger as-child>
                    <Button
                        variant="destructive"
                        data-test="delete-team-button"
                    >
                        {{ trans('Delete team') }}
                    </Button>
                </DialogTrigger>
                <DialogContent>
                    <Form
                        v-bind="TeamController.destroy.form(team.id)"
                        class="flex flex-col gap-6"
                        v-slot="{ processing }"
                    >
                        <DialogHeader>
                            <DialogTitle>{{
                                trans('Delete team')
                            }}</DialogTitle>
                            <DialogDescription>
                                {{
                                    trans(
                                        'Are you sure you want to delete :name? This action cannot be undone.',
                                        { name: team.name },
                                    )
                                }}
                            </DialogDescription>
                        </DialogHeader>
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
                                data-test="confirm-delete-team-button"
                            >
                                <Spinner v-if="processing" />
                                {{ trans('Delete team') }}
                            </Button>
                        </DialogFooter>
                    </Form>
                </DialogContent>
            </Dialog>
        </CardContent>
    </Card>
</template>
