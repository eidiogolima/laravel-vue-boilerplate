import { trans } from '@/lib/translation';
import type { TeamRole } from '@/types';

export function teamRoleLabel(role: TeamRole): string {
    const labels: Record<TeamRole, string> = {
        owner: trans('Owner'),
        admin: trans('Administrator'),
        member: trans('Member'),
    };

    return labels[role];
}
