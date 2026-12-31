<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import { Check, Users } from '@lucide/vue';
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
                <ul v-if="teams.data.length" class="flex flex-col gap-3">
                    <li
                        v-for="team in teams.data"
                        :key="team.id"
                        class="flex flex-col gap-4 rounded-xl border p-4 transition-colors hover:bg-muted/40 sm:flex-row sm:items-center sm:justify-between"
                        :class="
                            team.is_current &&
                            'border-primary/40 bg-primary/5 hover:bg-primary/5'
                        "
                    >
                        <div class="flex min-w-0 items-center gap-3">
                            <div
                                class="flex size-11 shrink-0 items-center justify-center rounded-lg bg-primary text-base font-semibold text-primary-foreground"
                            >
                                {{ team.name.charAt(0).toUpperCase() }}
                            </div>
                            <div class="flex min-w-0 flex-col gap-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="truncate font-medium">{{
                                        team.name
                                    }}</span>
                                    <Badge
                                        v-if="team.is_current"
                                        variant="outline"
                                        class="gap-1 border-primary/40 text-primary"
                                    >
                                        <Check class="size-3" />
                                        {{ trans('Current') }}
                                    </Badge>
                                </div>
                                <div
                                    class="flex flex-wrap items-center gap-x-3 gap-y-1 text-sm text-muted-foreground"
                                >
                                    <TeamRoleBadge
                                        v-if="team.role"
                                        :role="team.role"
                                    />
                                    <span
                                        v-if="team.users_count !== null"
                                        class="flex items-center gap-1"
                                    >
                                        <Users class="size-3.5" />
                                        {{ team.users_count }}
                                        {{ trans('Members') }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 sm:shrink-0">
                            <Form
                                v-if="!team.is_current"
                                v-bind="
                                    CurrentTeamController.update.form(team.id)
                                "
                                :options="{ preserveScroll: true }"
                                v-slot="{ processing }"
                                class="flex-1 sm:flex-none"
                            >
                                <Button
                                    type="submit"
                                    variant="outline"
                                    size="sm"
                                    class="w-full"
                                    :disabled="processing"
                                    data-test="switch-team-button"
                                >
                                    {{ trans('Switch') }}
                                </Button>
                            </Form>
                            <Button
                                size="sm"
                                as-child
                                class="flex-1 sm:flex-none"
                            >
                                <Link
                                    :href="TeamController.show.url(team.id)"
                                    data-test="manage-team-link"
                                >
                                    {{ trans('Manage') }}
                                </Link>
                            </Button>
                        </div>
                    </li>
                </ul>
                <div
                    v-else
                    class="flex flex-col items-center gap-2 rounded-xl border border-dashed px-4 py-12 text-center text-muted-foreground"
                >
                    <Users class="size-8" />
                    {{ trans('You do not belong to any team yet.') }}
                </div>
                <PaginationControls :paginator="teams" />
            </CardContent>
        </Card>

        <CreateTeamCard />
    </PageContainer>
</template>
