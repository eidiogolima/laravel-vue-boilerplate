<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import Breadcrumbs from '@/components/Breadcrumbs.vue';
import LocaleSwitcher from '@/components/LocaleSwitcher.vue';
import NotificationBell from '@/components/notifications/NotificationBell.vue';
import TeamSwitcher from '@/components/teams/TeamSwitcher.vue';
import { SidebarTrigger } from '@/components/ui/sidebar';
import { dashboard } from '@/routes';
import type { BreadcrumbItem } from '@/types';

withDefaults(
    defineProps<{
        breadcrumbs?: BreadcrumbItem[];
    }>(),
    {
        breadcrumbs: () => [],
    },
);

const appName = usePage().props.name;
</script>

<template>
    <header
        class="sticky top-0 z-30 flex h-[calc(3.5rem+env(safe-area-inset-top))] shrink-0 items-center gap-2 border-b border-sidebar-border/70 bg-background/85 px-4 pt-[env(safe-area-inset-top)] backdrop-blur-xl transition-[width,height] ease-linear md:h-16 md:px-6 md:pt-0 group-has-data-[collapsible=icon]/sidebar-wrapper:md:h-12"
    >
        <Link
            :href="dashboard()"
            class="flex shrink-0 items-center gap-2 font-semibold md:hidden"
        >
            <AppLogoIcon class="size-6 fill-current" />
            <span class="hidden min-[400px]:inline">{{ appName }}</span>
        </Link>
        <div class="hidden items-center gap-2 md:flex">
            <SidebarTrigger class="-ml-1" />
            <template v-if="breadcrumbs && breadcrumbs.length > 0">
                <Breadcrumbs :breadcrumbs="breadcrumbs" />
            </template>
        </div>
        <div class="ml-auto flex min-w-0 items-center gap-1 sm:gap-2">
            <TeamSwitcher />
            <LocaleSwitcher />
            <div class="hidden md:block">
                <NotificationBell />
            </div>
        </div>
    </header>
</template>
