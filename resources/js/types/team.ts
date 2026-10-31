export type TeamRole = 'owner' | 'admin' | 'member';

export type AssignableTeamRole = Exclude<TeamRole, 'owner'>;

export type Team = {
    id: number;
    name: string;
    role: TeamRole | null;
    users_count: number | null;
    is_current: boolean;
    created_at: string | null;
    can_update: boolean;
    can_delete: boolean;
    can_manage_members: boolean;
};

export type TeamSummary = {
    id: number;
    name: string;
};

export type TeamMember = {
    id: number;
    name: string;
    email: string;
    avatar: string | null;
    role: TeamRole;
    joined_at: string | null;
    can_update_role: boolean;
    can_be_removed: boolean;
};

export type TeamInvitation = {
    id: number;
    email: string;
    role: TeamRole;
    is_expired: boolean;
    expires_at: string;
    created_at: string;
};
