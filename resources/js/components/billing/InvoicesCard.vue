<script setup lang="ts">
import PaginationControls from '@/components/admin/PaginationControls.vue';
import { Badge } from '@/components/ui/badge';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { formatLongDate } from '@/lib/formatters';
import { trans } from '@/lib/translation';
import type { Invoice, PaginatedResource } from '@/types';

defineProps<{
    invoices: PaginatedResource<Invoice>;
}>();
</script>

<template>
    <Card>
        <CardHeader>
            <CardTitle>{{ trans('Invoices') }}</CardTitle>
            <CardDescription>
                {{ trans('Payment history of this team.') }}
            </CardDescription>
        </CardHeader>
        <CardContent class="flex flex-col gap-4">
            <div class="overflow-x-auto rounded-lg border">
                <table class="w-full text-sm">
                    <thead class="bg-muted/50 text-left text-muted-foreground">
                        <tr>
                            <th class="px-4 py-3 font-medium">
                                {{ trans('Date') }}
                            </th>
                            <th class="px-4 py-3 font-medium">
                                {{ trans('Invoice') }}
                            </th>
                            <th class="px-4 py-3 font-medium">
                                {{ trans('Total') }}
                            </th>
                            <th class="px-4 py-3 font-medium">
                                {{ trans('Status') }}
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <tr v-for="invoice in invoices.data" :key="invoice.id">
                            <td class="px-4 py-3">
                                {{ formatLongDate(invoice.date.slice(0, 10)) }}
                            </td>
                            <td class="px-4 py-3">
                                <a
                                    v-if="invoice.url"
                                    :href="invoice.url"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="underline underline-offset-4"
                                >
                                    {{ invoice.number ?? invoice.id }}
                                </a>
                                <span v-else>{{
                                    invoice.number ?? invoice.id
                                }}</span>
                            </td>
                            <td class="px-4 py-3 tabular-nums">
                                {{ invoice.total }}
                            </td>
                            <td class="px-4 py-3">
                                <Badge
                                    :variant="
                                        invoice.is_paid
                                            ? 'secondary'
                                            : 'destructive'
                                    "
                                >
                                    {{
                                        invoice.is_paid
                                            ? trans('Paid')
                                            : trans('Pending')
                                    }}
                                </Badge>
                            </td>
                        </tr>
                        <tr v-if="!invoices.data.length">
                            <td
                                colspan="4"
                                class="px-4 py-10 text-center text-muted-foreground"
                            >
                                {{ trans('No invoices yet.') }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <PaginationControls :paginator="invoices" />
        </CardContent>
    </Card>
</template>
