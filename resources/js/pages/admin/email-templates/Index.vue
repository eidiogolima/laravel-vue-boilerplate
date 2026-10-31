<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Eye } from '@lucide/vue';
import PageContainer from '@/components/PageContainer.vue';
import PaginationControls from '@/components/admin/PaginationControls.vue';
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import { trans } from '@/lib/translation';
import { index, show } from '@/routes/admin/email-templates';
import type { EmailTemplate, PaginatedResource } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Email templates', href: index() }],
    },
});

defineProps<{
    templates: PaginatedResource<EmailTemplate>;
}>();
</script>

<template>
    <Head :title="trans('Email templates')" />

    <PageContainer>
        <Heading
            :title="trans('Email templates')"
            :description="
                trans('Preview and test the emails sent by the platform.')
            "
        />

        <Card>
            <CardContent class="flex flex-col gap-4">
                <div class="overflow-x-auto rounded-lg border">
                    <table class="w-full text-sm">
                        <thead
                            class="bg-muted/50 text-left text-muted-foreground"
                        >
                            <tr>
                                <th class="px-4 py-3 font-medium">
                                    {{ trans('Template') }}
                                </th>
                                <th
                                    class="hidden px-4 py-3 font-medium md:table-cell"
                                >
                                    {{ trans('Subject') }}
                                </th>
                                <th class="px-4 py-3 text-right font-medium">
                                    <span class="sr-only">{{
                                        trans('Actions')
                                    }}</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            <tr
                                v-for="template in templates.data"
                                :key="template.value"
                                class="transition-colors hover:bg-muted/40"
                            >
                                <td class="px-4 py-3">
                                    <div class="flex flex-col">
                                        <span class="font-medium">{{
                                            template.name
                                        }}</span>
                                        <span
                                            class="text-xs text-muted-foreground"
                                            >{{ template.description }}</span
                                        >
                                    </div>
                                </td>
                                <td
                                    class="hidden px-4 py-3 text-muted-foreground md:table-cell"
                                >
                                    {{ template.subject }}
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex justify-end">
                                        <Button size="sm" as-child>
                                            <Link
                                                :href="show(template.value)"
                                                data-test="preview-email-template-link"
                                            >
                                                <Eye />
                                                {{ trans('Preview') }}
                                            </Link>
                                        </Button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="!templates.data.length">
                                <td
                                    colspan="3"
                                    class="px-4 py-10 text-center text-muted-foreground"
                                >
                                    {{ trans('No email templates found.') }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <PaginationControls :paginator="templates" />
            </CardContent>
        </Card>
    </PageContainer>
</template>
