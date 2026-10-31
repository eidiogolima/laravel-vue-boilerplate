export type BillingPlanValue = 'free' | 'pro' | 'business';

export type BillingPlan = {
    value: BillingPlanValue;
    name: string;
    description: string;
    monthly_amount: number;
    member_limit: number | null;
    is_paid: boolean;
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
