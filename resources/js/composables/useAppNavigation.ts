import { usePage } from '@inertiajs/vue3';
import {
    Bell,
    Blocks,
    Bug,
    CreditCard,
    Layers,
    LayoutGrid,
    Mail,
    Plug,
    Users,
    UsersRound,
} from '@lucide/vue';
import type { ComputedRef } from 'vue';
import { computed } from 'vue';
import { components, dashboard } from '@/routes';
import { index as integrationsIndex } from '@/routes/admin/integrations';
import { index as plansIndex } from '@/routes/admin/plans';
import { index as subscriptionsIndex } from '@/routes/admin/subscriptions';
import { index as emailTemplatesIndex } from '@/routes/admin/email-templates';
import { index as errorLogsIndex } from '@/routes/admin/error-logs';
import { index as usersIndex } from '@/routes/admin/users';
import { index as notificationsIndex } from '@/routes/notifications';
import { index as teamsIndex } from '@/routes/teams';
import type { NavItem } from '@/types';

export function useMainNavigation(): ComputedRef<NavItem[]> {
    const page = usePage();

    return computed(() => [
        { title: 'Dashboard', href: dashboard(), icon: LayoutGrid },
        { title: 'Teams', href: teamsIndex(), icon: UsersRound },
        { title: 'Components', href: components(), icon: Blocks },
        {
            title: 'Notifications',
            href: notificationsIndex(),
            icon: Bell,
            badge: page.props.unreadNotificationsCount,
        },
    ]);
}

export function useAdminNavigation(): ComputedRef<NavItem[]> {
    const page = usePage();

    return computed(() => [
        { title: 'Users', href: usersIndex(), icon: Users },
        { title: 'Plans', href: plansIndex(), icon: Layers },
        {
            title: 'Subscriptions',
            href: subscriptionsIndex(),
            icon: CreditCard,
        },
        { title: 'Email templates', href: emailTemplatesIndex(), icon: Mail },
        { title: 'Integrations', href: integrationsIndex(), icon: Plug },
        {
            title: 'Error logs',
            href: errorLogsIndex(),
            icon: Bug,
            badge: page.props.openErrorLogsCount,
        },
    ]);
}
