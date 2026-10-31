export type Plan = {
    id: number;
    name: string;
    description: string | null;
    monthly_amount: number;
    member_limit: number | null;
    is_paid: boolean;
    is_active: boolean;
    is_default: boolean;
    created_at: string | null;
    can_be_deleted: boolean;
};

export type BillingSubscription = {
    on_trial: boolean;
    on_grace_period: boolean;
    trial_ends_at: string | null;
    ends_at: string | null;
    is_past_due: boolean;
};

export type Invoice = {
    id: string;
    number: string | null;
    date: string;
    total: string;
    status: string | null;
    is_paid: boolean;
    url: string | null;
};

export type SubscriptionStatus =
    | 'trialing'
    | 'active'
    | 'past_due'
    | 'cancelling'
    | 'canceled'
    | 'incomplete';

export type AdminSubscription = {
    id: number;
    status: SubscriptionStatus;
    team: { id: number; name: string; owner_email: string } | null;
    plan: { id: number; name: string } | null;
    trial_ends_at: string | null;
    ends_at: string | null;
    created_at: string | null;
    can_cancel: boolean;
    can_resume: boolean;
    can_change_plan: boolean;
};

export type SubscriptionFilters = {
    search: string;
    status: SubscriptionStatus | '';
};
