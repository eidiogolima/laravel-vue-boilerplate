<script setup lang="ts">
import { router, usePage } from '@inertiajs/vue3';
import TeamMemberController from '@/actions/App/Modules/Teams/Http/Controllers/TeamMemberController';
import PaginationControls from '@/components/admin/PaginationControls.vue';
import RemoveTeamMemberDialog from '@/components/teams/RemoveTeamMemberDialog.vue';
import TeamRoleBadge from '@/components/teams/TeamRoleBadge.vue';
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { getInitials } from '@/composables/useInitials';
import { teamRoleLabel } from '@/lib/teamRoles';
import { trans } from '@/lib/translation';
import type {
    AssignableTeamRole,
    PaginatedResource,
    Team,
    TeamMember,
} from '@/types';

const props = defineProps<{
    team: Team;
    members: PaginatedResource<TeamMember>;
    roles: AssignableTeamRole[];
}>();

const currentUserId = usePage().props.auth.user.id;

const updateRole = (member: TeamMember, role: string): void => {
    router.patch(
        TeamMemberController.update.url({
            team: props.team.id,
            user: member.id,
        }),
        { role },
        { preserveScroll: true },
    );
};
</script>

<template>
    <Card>
        <CardHeader>
            <CardTitle>{{ trans('Team members') }}</CardTitle>
            <CardDescription>
                {{ trans('All of the people that are part of this team.') }}
            </CardDescription>
        </CardHeader>
        <CardContent class="flex flex-col gap-4">
            <div class="overflow-x-auto rounded-lg border">
                <table class="w-full text-sm">
                    <thead class="bg-muted/50 text-left text-muted-foreground">
                        <tr>
                            <th class="px-4 py-3 font-medium">
                                {{ trans('User') }}
                            </th>
                            <th class="px-4 py-3 font-medium">
                                {{ trans('Role') }}
                            </th>
                            <th class="px-4 py-3 text-right font-medium">
                                <span class="sr-only">{{
                                    trans('Actions')
                                }}</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <tr v-for="member in members.data" :key="member.id">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <Avatar class="size-9 rounded-lg">
                                        <AvatarImage
                                            v-if="member.avatar"
                                            :src="member.avatar"
                                            :alt="member.name"
                                        />
                                        <AvatarFallback class="rounded-lg">
                                            {{ getInitials(member.name) }}
                                        </AvatarFallback>
                                    </Avatar>
                                    <div class="flex min-w-0 flex-col">
                                        <span class="truncate font-medium">
                                            {{ member.name }}
                                        </span>
                                        <span
                                            class="truncate text-xs text-muted-foreground"
                                        >
                                            {{ member.email }}
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <Select
                                    v-if="member.can_update_role"
                                    :model-value="member.role"
                                    @update:model-value="
                                        (role) =>
                                            updateRole(member, String(role))
                                    "
                                >
                                    <SelectTrigger
                                        class="w-40"
                                        :aria-label="trans('Role')"
                                    >
                                        <SelectValue />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem
                                            v-for="role in roles"
                                            :key="role"
                                            :value="role"
                                        >
                                            {{ teamRoleLabel(role) }}
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                                <TeamRoleBadge v-else :role="member.role" />
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end">
                                    <RemoveTeamMemberDialog
                                        v-if="member.can_be_removed"
                                        :team-id="team.id"
                                        :member="member"
                                        :is-self="member.id === currentUserId"
                                    />
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <PaginationControls :paginator="members" />
        </CardContent>
    </Card>
</template>
