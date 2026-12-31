<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import TeamController from '@/actions/App/Modules/Teams/Http/Controllers/TeamController';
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
import { Spinner } from '@/components/ui/spinner';
import { trans } from '@/lib/translation';
import type { Team } from '@/types';

defineProps<{
    team: Team;
}>();
</script>

<template>
    <Card>
        <CardHeader>
            <CardTitle>{{ trans('Team settings') }}</CardTitle>
            <CardDescription>
                {{ trans('Change the name of this team.') }}
            </CardDescription>
        </CardHeader>
        <CardContent>
            <Form
                v-bind="TeamController.update.form(team.id)"
                :options="{ preserveScroll: true }"
                v-slot="{ errors, processing }"
                class="flex flex-col gap-4 sm:flex-row sm:items-start"
            >
                <div class="grid flex-1 gap-2">
                    <Label for="settings-team-name" class="sr-only">
                        {{ trans('Team name') }}
                    </Label>
                    <Input
                        id="settings-team-name"
                        name="name"
                        required
                        :default-value="team.name"
                        :placeholder="trans('Team name')"
                    />
                    <InputError :message="errors.name" />
                </div>
                <Button
                    type="submit"
                    :disabled="processing"
                    data-test="save-team-button"
                >
                    <Spinner v-if="processing" />
                    {{ trans('Save') }}
                </Button>
            </Form>
        </CardContent>
    </Card>
</template>
