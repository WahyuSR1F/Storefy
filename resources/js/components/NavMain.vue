<script setup lang="ts">
import { SidebarGroup, SidebarGroupContent, SidebarMenu, SidebarMenuButton, SidebarMenuItem } from '@/components/ui/sidebar';
import { type SharedData } from '@/types';
import { Link, usePage } from '@inertiajs/vue3';
import type { Component } from 'vue';

interface NavItem {
    title: string;
    href: string;
    icon: Component;
}

defineProps<{
    items: NavItem[];
}>();

const page = usePage<SharedData>();
</script>

<template>
    <SidebarGroup class="px-0 py-0">
        <SidebarGroupContent>
            <nav aria-label="Navigasi utama" class="flex flex-col gap-xs">
                <SidebarMenu>
                    <SidebarMenuItem v-for="item in items" :key="item.title">
                        <SidebarMenuButton
                            as-child
                            :is-active="page.url === item.href || page.url.startsWith(item.href + '?') || page.url.startsWith(item.href + '/')"
                            class="rounded px-md py-sm font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-sky-50 hover:text-sky-700 data-[active=true]:bg-sky-100 data-[active=true]:text-sky-700 data-[active=true]:hover:bg-sky-100 dark:text-dark-on-surface-variant dark:hover:bg-dark-surface-container dark:hover:text-sky-400 dark:data-[active=true]:bg-dark-primary-container dark:data-[active=true]:text-dark-on-primary-container"
                        >
                            <Link :href="item.href">
                                <component :is="item.icon" class="h-5 w-5" />
                                <span>{{ item.title }}</span>
                            </Link>
                        </SidebarMenuButton>
                    </SidebarMenuItem>
                </SidebarMenu>
            </nav>
        </SidebarGroupContent>
    </SidebarGroup>
</template>
