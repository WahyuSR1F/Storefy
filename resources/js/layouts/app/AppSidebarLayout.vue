<script setup lang="ts">
import AppContent from '@/components/AppContent.vue';
import AppShell from '@/components/AppShell.vue';
import AppSidebar from '@/components/AppSidebar.vue';
import AppSidebarHeader from '@/components/AppSidebarHeader.vue';
import MobileBottomNav from '@/components/MobileBottomNav.vue';
import type { BreadcrumbItemType } from '@/types';

interface Props {
    breadcrumbs?: BreadcrumbItemType[];
    hideHeader?: boolean;
}

withDefaults(defineProps<Props>(), {
    breadcrumbs: () => [],
    hideHeader: false,
});

</script>

<template>
    <AppShell variant="sidebar">
        <div class="hidden md:block">
            <AppSidebar />
        </div>
        <AppContent variant="sidebar" class="pb-20 md:pb-0">
            <AppSidebarHeader v-if="!hideHeader" :breadcrumbs="breadcrumbs" class="hidden md:flex" />
            <slot />
        </AppContent>
        <MobileBottomNav />
    </AppShell>
</template>
