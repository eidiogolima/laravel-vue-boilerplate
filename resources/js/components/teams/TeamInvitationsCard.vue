<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import { X } from '@lucide/vue';
import TeamInvitationController from '@/actions/App/Modules/Teams/Http/Controllers/TeamInvitationController';
import PaginationControls from '@/components/admin/PaginationControls.vue';
import TeamRoleBadge from '@/components/teams/TeamRoleBadge.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { trans } from '@/lib/translation';
import type { PaginatedResource, Team, TeamInvitation } from '@/types';

defineProps<{
    team: Team;
    invitations: PaginatedResource<TeamInvitation>;
}>();
</script>

<template>
    <Card>
        <CardHeader>
            <CardTitle>{{ trans('Pending invitations') }}</CardTitle>
            <CardDescription>
                {{
                    trans(
                        'These people were invited and have not joined the team yet.',
                    )
                }}
            </CardDescription>
        </CardHeader>
        <CardContent class="flex flex-col gap-4">
            <div class="overflow-x-auto rounded-lg border">
                <table class="w-full text-sm">
                    <tbody class="divide-y">
                        <tr
                            v-for="invitation in invitations.data"
                            :key="invitation.id"
                        >
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-medium">{{
                                        invitation.email
                                    }}</span>
                                    <Badge
                                        v-if="invitation.is_expired"
                                        variant="destructive"
                                    >
                                        {{ trans('Expired') }}
                                    </Badge>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <TeamRoleBadge :role="invitation.role" />
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end">
                                    <Form
                                        v-bind="
                                            TeamInvitationController.destroy.form(
                                                {
                                                    team: team.id,
                                                    invitation: invitation.id,
                                                },
                                            )
                                        "
                                        :options="{ preserveScroll: true }"
                                        v-slot="{ processing }"
                                    >
                                        <Button
                                            type="submit"
                                            variant="ghost"
                                            size="icon-sm"
                                            class="text-muted-foreground hover:text-destructive"
                                            :disabled="processing"
                                            :aria-label="
                                                trans('Cancel invitation')
                                            "
                                            data-test="cancel-invitation-button"
                                        >
                                            <X />
                                        </Button>
                                    </Form>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!invitations.data.length">
                            <td
                                colspan="3"
                                class="px-4 py-10 text-center text-muted-foreground"
                            >
                                {{ trans('No pending invitations.') }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <PaginationControls :paginator="invitations" />
        </CardContent>
    </Card>
</template>
