<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { CreditCard } from '@lucide/vue';
import { Button } from '@/components/ui/button';
import PageContainer from '@/components/PageContainer.vue';
import Heading from '@/components/Heading.vue';
import DeleteTeamCard from '@/components/teams/DeleteTeamCard.vue';
import InviteTeamMemberCard from '@/components/teams/InviteTeamMemberCard.vue';
import TeamInvitationsCard from '@/components/teams/TeamInvitationsCard.vue';
import TeamMembersCard from '@/components/teams/TeamMembersCard.vue';
import TeamSettingsCard from '@/components/teams/TeamSettingsCard.vue';
import { trans } from '@/lib/translation';
import { index } from '@/routes/teams';
import { show as billingShow } from '@/routes/teams/billing';
import type {
    AssignableTeamRole,
    PaginatedResource,
    Team,
    TeamInvitation,
    TeamMember,
} from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Teams', href: index() }],
    },
});

defineProps<{
    team: Team;
    members: PaginatedResource<TeamMember>;
    invitations: PaginatedResource<TeamInvitation> | null;
    roles: AssignableTeamRole[];
}>();
</script>

<template>
    <Head :title="team.name" />

    <PageContainer>
        <div
            class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between"
        >
            <Heading
                :title="team.name"
                :description="
                    trans('Manage the members and settings of this team.')
                "
            />
            <Button v-if="team.can_manage_members" variant="outline" as-child>
                <Link
                    :href="billingShow(team.id)"
                    data-test="team-billing-link"
                >
                    <CreditCard />
                    {{ trans('Billing') }}
                </Link>
            </Button>
        </div>

        <TeamSettingsCard v-if="team.can_update" :team="team" />
        <TeamMembersCard :team="team" :members="members" :roles="roles" />
        <template v-if="team.can_manage_members">
            <InviteTeamMemberCard :team="team" :roles="roles" />
            <TeamInvitationsCard
                v-if="invitations"
                :team="team"
                :invitations="invitations"
            />
        </template>
        <DeleteTeamCard v-if="team.can_delete" :team="team" />
    </PageContainer>
</template>
