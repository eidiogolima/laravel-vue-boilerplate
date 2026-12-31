<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import { UserMinus } from '@lucide/vue';
import TeamMemberController from '@/actions/App/Modules/Teams/Http/Controllers/TeamMemberController';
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
import type { TeamMember } from '@/types';

defineProps<{
    teamId: number;
    member: TeamMember;
    isSelf: boolean;
}>();
</script>

<template>
    <Dialog>
        <DialogTrigger as-child>
            <Button
                variant="ghost"
                size="icon-sm"
                class="text-muted-foreground hover:text-destructive"
                :aria-label="
                    isSelf ? trans('Leave team') : trans('Remove member')
                "
                data-test="remove-team-member-button"
            >
                <UserMinus />
            </Button>
        </DialogTrigger>
        <DialogContent>
            <Form
                v-bind="
                    TeamMemberController.destroy.form({
                        team: teamId,
                        user: member.id,
                    })
                "
                :options="{ preserveScroll: true }"
                class="flex flex-col gap-6"
                v-slot="{ processing }"
            >
                <DialogHeader>
                    <DialogTitle>
                        {{
                            isSelf
                                ? trans('Leave team')
                                : trans('Remove member')
                        }}
                    </DialogTitle>
                    <DialogDescription>
                        {{
                            isSelf
                                ? trans(
                                      'Are you sure you want to leave this team?',
                                  )
                                : trans(
                                      'Are you sure you want to remove :name from this team?',
                                      { name: member.name },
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
                        data-test="confirm-remove-team-member-button"
                    >
                        <Spinner v-if="processing" />
                        {{
                            isSelf
                                ? trans('Leave team')
                                : trans('Remove member')
                        }}
                    </Button>
                </DialogFooter>
            </Form>
        </DialogContent>
    </Dialog>
</template>
