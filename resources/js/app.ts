
import '../css/app.css';

import { createInertiaApp } from '@inertiajs/vue3';
import { initializeTheme } from '@/composables/useAppearance';
import AppLayout from '@/layouts/AppLayout.vue';
import AuthLayout from '@/layouts/AuthLayout.vue';
import SettingsLayout from '@/layouts/settings/Layout.vue';
import { initializeFlashToast } from '@/lib/flashToast';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

void createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),

    layout: (name) => {
        switch (true) {
            // Halaman utama pembeli dan admin tanpa layout tambahan
            case name === 'Welcome':
            case name === 'AdminWelcome':
                return null;

            // Dashboard admin memiliki sidebar dan desain sendiri
            case name === 'AdminDashboard':
                return null;

            // Halaman login dan register
            case name.startsWith('auth/'):
                return AuthLayout;

            // Halaman pengaturan
            case name.startsWith('settings/'):
                return [AppLayout, SettingsLayout];

            // Halaman lainnya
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

initializeTheme();
initializeFlashToast();
