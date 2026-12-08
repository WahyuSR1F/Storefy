<script setup lang="ts">
import AppContent from '@/components/AppContent.vue';
import AppShell from '@/components/AppShell.vue';
import AppSidebar from '@/components/AppSidebar.vue';
import AppSidebarHeader from '@/components/AppSidebarHeader.vue';
import MobileBottomNav from '@/components/MobileBottomNav.vue';
import { useAppearance } from '@/composables/useAppearance';
import { Sun, Moon } from 'lucide-vue-next';
import type { BreadcrumbItemType } from '@/types';

interface Props {
    breadcrumbs?: BreadcrumbItemType[];
    hideHeader?: boolean;
}

withDefaults(defineProps<Props>(), {
    breadcrumbs: () => [],
    hideHeader: false,
});

const { appearance, updateAppearance } = useAppearance();
const toggleTheme = () => updateAppearance(appearance.value === 'dark' ? 'light' : 'dark');
</script>

<template>
    <AppShell variant="sidebar">
        <div class="hidden md:block">
            <AppSidebar />
        </div>
        <AppContent variant="sidebar" class="pb-20 md:pb-0">
            <AppSidebarHeader v-if="!hideHeader" :breadcrumbs="breadcrumbs" class="hidden md:flex" />
            <header v-if="!hideHeader" class="flex items-center justify-between gap-2 border-b border-sky-100 bg-light-surface/90 px-4 py-3 dark:border-dark-outline-variant dark:bg-dark-surface/90 md:hidden">
                <h1 class="font-headline text-title-lg text-light-on-surface dark:text-dark-on-surface">Inventaris RT</h1>
                <button
                    type="button"
                    @click="toggleTheme"
                    :aria-label="appearance === 'dark' ? 'Ubah ke mode terang' : 'Ubah ke mode gelap'"
                    class="inline-flex h-9 w-9 items-center justify-center rounded border border-sky-200 bg-light-surface text-sky-700 shadow-sm hover:bg-sky-50 dark:border-sky-800 dark:bg-dark-surface dark:text-sky-400 dark:hover:bg-dark-surface-container"
                >
                    <Sun v-if="appearance === 'dark'" class="h-[18px] w-[18px]" />
                    <Moon v-else class="h-[18px] w-[18px]" />
                </button>
            </header>
            <slot />
        </AppContent>
        <MobileBottomNav />
    </AppShell>
</template>
