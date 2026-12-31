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
</script>

<template>
    <Card>
        <CardHeader>
            <CardTitle>{{ trans('Create team') }}</CardTitle>
            <CardDescription>
                {{
                    trans('Create a new team to collaborate with other people.')
                }}
            </CardDescription>
        </CardHeader>
        <CardContent>
            <Form
                v-bind="TeamController.store.form()"
                reset-on-success
                v-slot="{ errors, processing }"
                class="flex flex-col gap-4 sm:flex-row sm:items-start"
            >
                <div class="grid flex-1 gap-2">
                    <Label for="team-name" class="sr-only">
                        {{ trans('Team name') }}
                    </Label>
                    <Input
                        id="team-name"
                        name="name"
                        required
                        :placeholder="trans('Team name')"
                    />
                    <InputError :message="errors.name" />
                </div>
                <Button
                    type="submit"
                    :disabled="processing"
                    data-test="create-team-button"
                >
                    <Spinner v-if="processing" />
                    {{ trans('Create team') }}
                </Button>
            </Form>
        </CardContent>
    </Card>
</template>
