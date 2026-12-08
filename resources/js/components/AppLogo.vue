<script setup lang="ts">
import { Archive } from 'lucide-vue-next';

interface Props {
    class?: string;
}

defineProps<Props>();
</script>

<template>
    <div
        class="flex h-10 w-10 items-center justify-center rounded-md bg-light-primary text-light-on-primary shadow-lg shadow-sky-600/30 dark:bg-dark-primary dark:text-dark-on-primary"
    >
        <Archive class="h-[22px] w-[22px]" />
    </div>
    <div class="ml-3 grid flex-1 text-left text-sm leading-tight">
        <span class="block truncate font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">Inventaris RT</span>
        <span class="block truncate font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
            Manajemen Inventaris
        </span>
    </div>
</template>
