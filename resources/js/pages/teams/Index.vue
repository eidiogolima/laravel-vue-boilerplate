<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import TeamController from '@/actions/App/Modules/Teams/Http/Controllers/TeamController';
import CurrentTeamController from '@/actions/App/Modules/Teams/Http/Controllers/CurrentTeamController';
import PageContainer from '@/components/PageContainer.vue';
import PaginationControls from '@/components/admin/PaginationControls.vue';
import Heading from '@/components/Heading.vue';
import CreateTeamCard from '@/components/teams/CreateTeamCard.vue';
import TeamRoleBadge from '@/components/teams/TeamRoleBadge.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import { trans } from '@/lib/translation';
import { index } from '@/routes/teams';
import type { PaginatedResource, Team } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Teams', href: index() }],
    },
});

defineProps<{
    teams: PaginatedResource<Team>;
}>();
</script>

<template>
    <Head :title="trans('Teams')" />

    <PageContainer>
        <Heading
            :title="trans('Teams')"
            :description="
                trans('Teams you belong to and the one you are working on.')
            "
        />

        <Card>
            <CardContent class="flex flex-col gap-4">
                <div class="overflow-x-auto rounded-lg border">
                    <table class="w-full text-sm">
                        <thead
                            class="bg-muted/50 text-left text-muted-foreground"
                        >
                            <tr>
                                <th class="px-4 py-3 font-medium">
                                    {{ trans('Team') }}
                                </th>
                                <th class="px-4 py-3 font-medium">
                                    {{ trans('Role') }}
                                </th>
                                <th
                                    class="hidden px-4 py-3 font-medium md:table-cell"
                                >
                                    {{ trans('Members') }}
                                </th>
                                <th class="px-4 py-3 text-right font-medium">
                                    <span class="sr-only">{{
                                        trans('Actions')
                                    }}</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            <tr v-for="team in teams.data" :key="team.id">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2">
                                        <span class="font-medium">{{
                                            team.name
                                        }}</span>
                                        <Badge
                                            v-if="team.is_current"
                                            variant="outline"
                                        >
                                            {{ trans('Current') }}
                                        </Badge>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <TeamRoleBadge
                                        v-if="team.role"
                                        :role="team.role"
                                    />
                                </td>
                                <td
                                    class="hidden px-4 py-3 text-muted-foreground md:table-cell"
                                >
                                    {{ team.users_count }}
                                </td>
                                <td class="px-4 py-3">
                                    <div
                                        class="flex items-center justify-end gap-2"
                                    >
                                        <Form
                                            v-if="!team.is_current"
                                            v-bind="
                                                CurrentTeamController.update.form(
                                                    team.id,
                                                )
                                            "
                                            :options="{ preserveScroll: true }"
                                            v-slot="{ processing }"
                                        >
                                            <Button
                                                type="submit"
                                                variant="outline"
                                                size="sm"
                                                :disabled="processing"
                                                data-test="switch-team-button"
                                            >
                                                {{ trans('Switch') }}
                                            </Button>
                                        </Form>
                                        <Button size="sm" as-child>
                                            <Link
                                                :href="
                                                    TeamController.show.url(
                                                        team.id,
                                                    )
                                                "
                                                data-test="manage-team-link"
                                            >
                                                {{ trans('Manage') }}
                                            </Link>
                                        </Button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="!teams.data.length">
                                <td
                                    colspan="4"
                                    class="px-4 py-10 text-center text-muted-foreground"
                                >
                                    {{
                                        trans(
                                            'You do not belong to any team yet.',
                                        )
                                    }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <PaginationControls :paginator="teams" />
            </CardContent>
        </Card>

        <CreateTeamCard />
    </PageContainer>
</template>
