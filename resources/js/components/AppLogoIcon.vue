<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

defineOptions({
    inheritAttrs: false,
});

type Props = {
    className?: HTMLAttributes['class'];
};

defineProps<Props>();
</script>

<template>
    <svg
        xmlns="http://www.w3.org/2000/svg"
        viewBox="0 0 24 24"
        fill="currentColor"
        :class="className"
        v-bind="$attrs"
    >
        <path d="M3 18.5V15.5L12 20L21 15.5V18.5L12 23Z" fill-opacity="0.45" />
        <path d="M3 12.5V9.5L12 14L21 9.5V12.5L12 17Z" fill-opacity="0.7" />
        <path d="M12 2L21 6.5L12 11L3 6.5Z" />
    </svg>
</template>
