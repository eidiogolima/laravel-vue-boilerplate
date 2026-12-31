import { createInertiaApp, router } from '@inertiajs/vue3';
import { createApp } from 'vue';
import PullToRefresh from '@/components/PullToRefresh.vue';
import {
    initializeTheme,
    syncThemeWithPage,
} from '@/composables/useAppearance';
import AdminLayout from '@/layouts/AdminLayout.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import AuthLayout from '@/layouts/AuthLayout.vue';
import SettingsLayout from '@/layouts/settings/Layout.vue';
import { initializeFlashToast } from '@/lib/flashToast';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

void createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    layout: (name) => {
        switch (true) {
            case name === 'Welcome':
            case name === 'ErrorPage':
                return null;
            case name.startsWith('auth/'):
                return AuthLayout;
            case name.startsWith('admin/'):
                return AdminLayout;
            case name.startsWith('settings/'):
                return [AppLayout, SettingsLayout];
            default:
                return AppLayout;
        }
    },
    withApp: (app) => {
        app.directive('focus', {
            mounted: (el: HTMLElement, shouldFocus) => {
                if (shouldFocus.value !== false) {
                    el.focus();
                }
            },
        });
    },
    progress: {
        color: '#4B5563',
    },
});

// This will set light / dark mode on page load...
initializeTheme();

router.on('navigate', (event) =>
    syncThemeWithPage(event.detail.page.component),
);

// This will listen for flash toast data from the server...
initializeFlashToast();

if (import.meta.env.PROD && 'serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        void navigator.serviceWorker.register('/sw.js');
    });
}

if (window.matchMedia('(pointer: coarse)').matches) {
    const pullToRefreshRoot = document.createElement('div');
    document.body.appendChild(pullToRefreshRoot);
    createApp(PullToRefresh).mount(pullToRefreshRoot);
}
