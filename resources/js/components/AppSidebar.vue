
<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    CalendarDays,
    ClipboardList,
    LayoutGrid,
} from '@lucide/vue';
import { computed } from 'vue';

import AppLogo from '@/components/AppLogo.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';

import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';

import { dashboard } from '@/routes';
import type { NavItem } from '@/types';

const page = usePage();

const isBuyer = computed(() => {
    return (page.props as any).auth?.user?.role !== 'admin';
});

const mainNavItems: NavItem[] = [
    {
        title: 'Dashboard',
        href: dashboard(),
        icon: LayoutGrid,
    },
    {
        title: 'Daftar Konser',
        href: '/dashboard#events',
        icon: CalendarDays,
    },
    {
        title: 'Riwayat Pesanan',
        href: '/dashboard#orders',
        icon: ClipboardList,
    },
];
</script>

<template>
    <Sidebar
        collapsible="icon"
        variant="inset"
        :class="{ 'buyer-sidebar-theme': isBuyer }"
    >
        <!-- LOGO -->
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="dashboard()">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <!-- MENU -->
        <SidebarContent>
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <!-- PROFIL -->
        <SidebarFooter>
            <NavUser />
        </SidebarFooter>
    </Sidebar>

    <slot />
</template>

<style>
/* WARNA SIDEBAR PEMBELI */
.buyer-sidebar-theme {
    --sidebar: #080b09;
    --sidebar-foreground: #f5f7f5;
    --sidebar-primary: #39e58c;
    --sidebar-primary-foreground: #080b09;
    --sidebar-accent: #17251b;
    --sidebar-accent-foreground: #39e58c;
    --sidebar-border: #263b30;
    --sidebar-ring: #39e58c;
}

/* BACKGROUND */
.buyer-sidebar-theme [data-sidebar="sidebar"] {
    background: #080b09 !important;
    color: #f5f7f5 !important;
    border-color: #263b30 !important;
}

/* HEADER DAN FOOTER */
.buyer-sidebar-theme [data-sidebar="header"],
.buyer-sidebar-theme [data-sidebar="footer"] {
    background: #080b09 !important;
    border-color: #263b30 !important;
}

/* TOMBOL MENU */
.buyer-sidebar-theme [data-sidebar="menu-button"] {
    min-height: 44px;
    margin-top: 4px;
    margin-bottom: 4px;
    padding: 0 12px;
    border: 1px solid transparent;
    border-radius: 11px !important;
    color: #cbd5ce !important;
    background: transparent !important;
    transition: all 0.2s ease;
}

/* IKON */
.buyer-sidebar-theme [data-sidebar="menu-button"] svg {
    color: inherit !important;
    transition: transform 0.2s ease;
}

/* HOVER */
.buyer-sidebar-theme [data-sidebar="menu-button"]:hover {
    color: #39e58c !important;
    background: #17251b !important;
    border-color: #28583e !important;
    transform: translateX(2px);
}

.buyer-sidebar-theme [data-sidebar="menu-button"]:hover svg {
    transform: scale(1.08);
}

/* MENU AKTIF */
.buyer-sidebar-theme [data-sidebar="menu-button"][data-active="true"] {
    color: #39e58c !important;
    background: #1b3828 !important;
    border-color: #28583e !important;
    font-weight: 700;
    box-shadow: inset 3px 0 0 #39e58c;
}

/* FOKUS */
.buyer-sidebar-theme [data-sidebar="menu-button"]:focus-visible {
    outline: 2px solid #39e58c !important;
    outline-offset: 2px;
}

/* TEKS */
.buyer-sidebar-theme [data-sidebar="menu-button"] span {
    color: inherit;
}

/* PROFIL PEMBELI */
.buyer-sidebar-theme [data-sidebar="footer"] [data-sidebar="menu-button"] {
    min-height: 52px;
    border-radius: 13px !important;
    padding: 7px 10px;
}

.buyer-sidebar-theme [data-sidebar="footer"] [data-sidebar="menu-button"]:hover {
    transform: none;
    background: #17251b !important;
}
</style>
