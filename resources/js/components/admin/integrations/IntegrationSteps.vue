<script setup lang="ts">
import { ChevronDown } from '@lucide/vue';
import {
    Collapsible,
    CollapsibleContent,
    CollapsibleTrigger,
} from '@/components/ui/collapsible';

defineProps<{
    title: string;
    steps: string[];
    defaultOpen: boolean;
}>();
</script>

<template>
    <Collapsible :default-open="defaultOpen" class="rounded-lg border">
        <CollapsibleTrigger
            class="flex w-full items-center justify-between gap-2 px-4 py-3 text-left text-sm font-medium"
        >
            {{ title }}
            <ChevronDown class="size-4 text-muted-foreground" />
        </CollapsibleTrigger>
        <CollapsibleContent>
            <ol
                class="flex list-decimal flex-col gap-2 border-t px-4 py-3 pl-8 text-sm text-muted-foreground"
            >
                <li v-for="step in steps" :key="step">{{ step }}</li>
            </ol>
        </CollapsibleContent>
    </Collapsible>
</template>
