<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import TeamInvitationController from '@/actions/App/Modules/Teams/Http/Controllers/TeamInvitationController';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { Spinner } from '@/components/ui/spinner';
import { teamRoleLabel } from '@/lib/teamRoles';
import { trans } from '@/lib/translation';
import type { AssignableTeamRole, Team } from '@/types';

defineProps<{
    team: Team;
    roles: AssignableTeamRole[];
}>();
</script>

<template>
    <Card>
        <CardHeader>
            <CardTitle>{{ trans('Invite team member') }}</CardTitle>
            <CardDescription>
                {{
                    trans(
                        'Send an email invitation so the person can join this team.',
                    )
                }}
            </CardDescription>
        </CardHeader>
        <CardContent>
            <Form
                v-bind="TeamInvitationController.store.form(team.id)"
                :options="{ preserveScroll: true }"
                reset-on-success
                v-slot="{ errors, processing }"
                class="grid gap-4 sm:grid-cols-[1fr_12rem_auto] sm:items-start"
            >
                <div class="grid gap-2">
                    <Label for="invitation-email">
                        {{ trans('Email address') }}
                    </Label>
                    <Input
                        id="invitation-email"
                        type="email"
                        name="email"
                        required
                        :placeholder="trans('email@example.com')"
                    />
                    <InputError :message="errors.email" />
                </div>
                <div class="grid gap-2">
                    <Label for="invitation-role">{{ trans('Role') }}</Label>
                    <Select name="role" default-value="member">
                        <SelectTrigger id="invitation-role" class="w-full">
                            <SelectValue />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem
                                v-for="role in roles"
                                :key="role"
                                :value="role"
                            >
                                {{ teamRoleLabel(role) }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                    <InputError :message="errors.role" />
                </div>
                <Button
                    type="submit"
                    class="sm:mt-5.5"
                    :disabled="processing"
                    data-test="invite-team-member-button"
                >
                    <Spinner v-if="processing" />
                    {{ trans('Send invitation') }}
                </Button>
            </Form>
        </CardContent>
    </Card>
</template>
