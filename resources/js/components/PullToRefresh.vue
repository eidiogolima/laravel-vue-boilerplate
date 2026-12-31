<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { ArrowDown, Loader2Icon } from '@lucide/vue';
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';

const threshold = 72;
const maxPull = 120;
const resistance = 0.5;

const pull = ref(0);
const refreshing = ref(false);
const dragging = ref(false);

let startY = 0;
let tracking = false;

const progress = computed(() => Math.min(pull.value / threshold, 1));
const offset = computed(() =>
    refreshing.value ? threshold * 0.7 : pull.value,
);
const visible = computed(() => refreshing.value || pull.value > 0);

const insideScrolledContainer = (target: EventTarget | null): boolean => {
    let element = target instanceof HTMLElement ? target : null;

    while (element && element !== document.body) {
        const { overflowY } = getComputedStyle(element);

        if (
            (overflowY === 'auto' || overflowY === 'scroll') &&
            element.scrollTop > 0
        ) {
            return true;
        }

        if (
            getComputedStyle(element).position === 'fixed' &&
            element.getAttribute('role') === 'dialog'
        ) {
            return true;
        }

        element = element.parentElement;
    }

    return false;
};

const onTouchStart = (event: TouchEvent): void => {
    if (
        refreshing.value ||
        event.touches.length !== 1 ||
        window.scrollY > 0 ||
        insideScrolledContainer(event.target)
    ) {
        tracking = false;

        return;
    }

    tracking = true;
    startY = event.touches[0].clientY;
};

const onTouchMove = (event: TouchEvent): void => {
    if (!tracking) {
        return;
    }

    const delta = event.touches[0].clientY - startY;

    if (delta <= 0 || window.scrollY > 0) {
        pull.value = 0;
        dragging.value = false;

        return;
    }

    dragging.value = true;
    pull.value = Math.min(delta * resistance, maxPull);

    if (event.cancelable) {
        event.preventDefault();
    }
};

const onTouchEnd = (): void => {
    if (!tracking) {
        return;
    }

    tracking = false;
    dragging.value = false;

    if (pull.value < threshold) {
        pull.value = 0;

        return;
    }

    refreshing.value = true;
    pull.value = 0;

    router.reload({
        onFinish: () => {
            refreshing.value = false;
        },
    });
};

onMounted(() => {
    document.addEventListener('touchstart', onTouchStart, { passive: true });
    document.addEventListener('touchmove', onTouchMove, { passive: false });
    document.addEventListener('touchend', onTouchEnd, { passive: true });
    document.addEventListener('touchcancel', onTouchEnd, { passive: true });
});

onBeforeUnmount(() => {
    document.removeEventListener('touchstart', onTouchStart);
    document.removeEventListener('touchmove', onTouchMove);
    document.removeEventListener('touchend', onTouchEnd);
    document.removeEventListener('touchcancel', onTouchEnd);
});
</script>

<template>
    <div
        v-show="visible"
        class="pointer-events-none fixed inset-x-0 top-0 z-[100] flex justify-center"
        :style="{
            paddingTop: 'env(safe-area-inset-top)',
        }"
        aria-hidden="true"
    >
        <div
            class="mt-2 flex size-10 items-center justify-center rounded-full border bg-background text-foreground shadow-lg"
            :class="dragging ? '' : 'transition-transform duration-200'"
            :style="{
                transform: `translateY(${offset - 40}px)`,
                opacity: refreshing ? 1 : progress,
            }"
        >
            <Loader2Icon v-if="refreshing" class="size-5 animate-spin" />
            <ArrowDown
                v-else
                class="size-5 transition-transform duration-150"
                :style="{
                    transform: `rotate(${progress >= 1 ? 180 : 0}deg)`,
                }"
            />
        </div>
    </div>
</template>
