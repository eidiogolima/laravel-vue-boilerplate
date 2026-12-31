<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3';
import { Check, ChevronsUpDown, Plus, UsersRound } from '@lucide/vue';
import { computed } from 'vue';
import CurrentTeamController from '@/actions/App/Modules/Teams/Http/Controllers/CurrentTeamController';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { trans } from '@/lib/translation';
import { index } from '@/routes/teams';

const page = usePage();

const currentTeam = computed(() => page.props.currentTeam);
const teams = computed(() => page.props.teams);

const switchTo = (teamId: number): void => {
    if (teamId === currentTeam.value?.id) {
        return;
    }

    router.put(
        CurrentTeamController.update.url(teamId),
        {},
        {
            preserveScroll: true,
        },
    );
};
</script>

<template>
    <DropdownMenu v-if="currentTeam">
        <DropdownMenuTrigger as-child>
            <button
                type="button"
                class="flex h-9 max-w-40 min-w-0 items-center gap-2 rounded-full border bg-background px-3 text-sm font-medium transition-colors hover:bg-accent data-[state=open]:bg-accent sm:max-w-56"
                :aria-label="trans('Switch team')"
                data-test="team-switcher"
            >
                <UsersRound class="size-4 shrink-0 text-muted-foreground" />
                <span class="truncate">{{ currentTeam.name }}</span>
                <ChevronsUpDown class="size-3.5 shrink-0 opacity-60" />
            </button>
        </DropdownMenuTrigger>
        <DropdownMenuContent
            align="end"
            class="w-64 max-w-[calc(100vw-1.5rem)] rounded-lg"
        >
            <DropdownMenuLabel
                class="font-mono text-[11px] tracking-wider text-muted-foreground uppercase"
            >
                {{ trans('Teams') }}
            </DropdownMenuLabel>
            <DropdownMenuItem
                v-for="team in teams"
                :key="team.id"
                class="cursor-pointer justify-between gap-2 py-2.5"
                :data-test="`team-option-${team.id}`"
                @select="switchTo(team.id)"
            >
                <span class="truncate">{{ team.name }}</span>
                <Check
                    v-if="team.id === currentTeam.id"
                    class="size-4 shrink-0 text-primary"
                />
            </DropdownMenuItem>
            <DropdownMenuSeparator />
            <DropdownMenuItem as-child class="cursor-pointer gap-2 py-2.5">
                <Link :href="index()" data-test="team-switcher-manage">
                    <Plus class="size-4" />
                    {{ trans('Manage teams') }}
                </Link>
            </DropdownMenuItem>
        </DropdownMenuContent>
    </DropdownMenu>
</template>
