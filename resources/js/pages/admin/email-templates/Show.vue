<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import { Monitor, Moon, Send, Smartphone, Sun } from '@lucide/vue';
import { computed, ref } from 'vue';
import EmailTemplateController from '@/actions/App/Modules/EmailTemplates/Http/Controllers/Admin/EmailTemplateController';
import PageContainer from '@/components/PageContainer.vue';
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import { Spinner } from '@/components/ui/spinner';
import { trans } from '@/lib/translation';
import { index, preview } from '@/routes/admin/email-templates';
import type { EmailPreviewScheme, EmailTemplate } from '@/types';

type PreviewDevice = 'desktop' | 'mobile';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Email templates', href: index() }],
    },
});

const props = defineProps<{
    template: EmailTemplate;
    schemes: EmailPreviewScheme[];
    recipient: string;
}>();

const device = ref<PreviewDevice>('desktop');
const scheme = ref<EmailPreviewScheme>('light');

const previewUrl = computed(() =>
    preview.url(props.template.value, { query: { scheme: scheme.value } }),
);

const devices: { value: PreviewDevice; label: string }[] = [
    { value: 'desktop', label: 'Desktop' },
    { value: 'mobile', label: 'Mobile' },
];

const schemeLabels: Record<EmailPreviewScheme, string> = {
    light: 'Light',
    dark: 'Dark',
};
</script>

<template>
    <Head :title="template.name" />

    <PageContainer>
        <div
            class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between"
        >
            <Heading
                :title="template.name"
                :description="template.description"
            />
            <Form
                v-bind="EmailTemplateController.sendTest.form(template.value)"
                :options="{ preserveScroll: true }"
                v-slot="{ processing }"
            >
                <Button
                    type="submit"
                    :disabled="processing"
                    data-test="send-test-email-button"
                >
                    <Spinner v-if="processing" />
                    <Send v-else />
                    {{ trans('Send test email') }}
                </Button>
            </Form>
        </div>

        <Card>
            <CardContent class="flex flex-col gap-4">
                <div
                    class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between"
                >
                    <div class="flex flex-wrap gap-2">
                        <Button
                            v-for="option in devices"
                            :key="option.value"
                            type="button"
                            size="sm"
                            :variant="
                                device === option.value ? 'default' : 'outline'
                            "
                            :aria-pressed="device === option.value"
                            :data-test="`device-${option.value}`"
                            @click="device = option.value"
                        >
                            <Monitor v-if="option.value === 'desktop'" />
                            <Smartphone v-else />
                            {{ trans(option.label) }}
                        </Button>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <Button
                            v-for="option in schemes"
                            :key="option"
                            type="button"
                            size="sm"
                            :variant="scheme === option ? 'default' : 'outline'"
                            :aria-pressed="scheme === option"
                            :data-test="`scheme-${option}`"
                            @click="scheme = option"
                        >
                            <Sun v-if="option === 'light'" />
                            <Moon v-else />
                            {{ trans(schemeLabels[option]) }}
                        </Button>
                    </div>
                </div>

                <dl
                    class="grid gap-1 text-sm sm:grid-cols-[auto_1fr] sm:gap-x-4"
                >
                    <dt class="text-muted-foreground">
                        {{ trans('Subject') }}
                    </dt>
                    <dd class="font-medium">{{ template.subject }}</dd>
                    <dt class="text-muted-foreground">{{ trans('To') }}</dt>
                    <dd>{{ recipient }}</dd>
                </dl>

                <div
                    class="flex justify-center overflow-x-auto rounded-lg border bg-muted/40 p-4"
                >
                    <iframe
                        :key="`${device}-${scheme}`"
                        :src="previewUrl"
                        :title="trans('Email preview')"
                        sandbox=""
                        class="h-[70vh] max-w-full rounded-md border bg-white shadow-sm transition-[width]"
                        :class="device === 'mobile' ? 'w-[375px]' : 'w-full'"
                        data-test="email-preview-frame"
                    />
                </div>

                <p class="text-xs text-muted-foreground">
                    {{
                        trans('Test emails are sent to :email.', {
                            email: recipient,
                        })
                    }}
                </p>
            </CardContent>
        </Card>
    </PageContainer>
</template>
