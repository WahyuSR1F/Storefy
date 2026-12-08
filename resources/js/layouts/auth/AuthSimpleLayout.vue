<script setup lang="ts">
import { useAppearance } from '@/composables/useAppearance';
import { Link } from '@inertiajs/vue3';
import { Archive, Moon, Sun } from 'lucide-vue-next';

defineProps<{
    title?: string;
    description?: string;
}>();

const { appearance, updateAppearance } = useAppearance();

const toggleTheme = () => {
    updateAppearance(appearance.value === 'dark' ? 'light' : 'dark');
};
</script>

<template>
    <div class="relative flex min-h-svh flex-col items-center justify-center bg-gradient-to-b from-sky-50 via-white to-white p-6 dark:from-slate-950 dark:via-slate-950 dark:to-slate-950 md:p-10">
        <!-- Decorative blobs -->
        <div class="pointer-events-none absolute left-1/4 top-0 h-64 w-64 -translate-y-1/2 rounded-full bg-sky-300/30 blur-3xl dark:bg-sky-500/10"></div>
        <div class="pointer-events-none absolute bottom-0 right-1/4 h-64 w-64 translate-y-1/2 rounded-full bg-sky-200/40 blur-3xl dark:bg-sky-400/10"></div>

        <!-- Dark mode toggle -->
        <button
            type="button"
            @click="toggleTheme"
            :aria-label="appearance === 'dark' ? 'Switch to light mode' : 'Switch to dark mode'"
            class="absolute right-4 top-4 inline-flex h-9 w-9 items-center justify-center rounded-md border border-sky-200 bg-white text-sky-600 shadow-sm transition-all hover:bg-sky-50 hover:text-sky-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 focus-visible:ring-offset-2 dark:border-sky-800 dark:bg-slate-900 dark:text-sky-400 dark:hover:bg-sky-950/60 dark:hover:text-sky-300"
        >
            <Sun v-if="appearance === 'dark'" class="h-4 w-4" />
            <Moon v-else class="h-4 w-4" />
        </button>

        <div class="relative w-full max-w-sm">
            <div class="flex flex-col gap-8">
                <!-- Header -->
                <div class="flex flex-col items-center gap-4">
                    <Link :href="route('home')" class="flex flex-col items-center gap-2 font-medium">
                        <div class="mb-1 flex h-12 w-12 items-center justify-center rounded-xl bg-sky-600 text-white shadow-lg shadow-sky-600/30">
                            <Archive class="h-6 w-6" />
                        </div>
                        <span class="text-lg font-bold tracking-tight text-slate-900 dark:text-white">Storefy</span>
                        <span class="sr-only">{{ title }}</span>
                    </Link>
                    <div class="space-y-1.5 text-center">
                        <h1 class="text-xl font-semibold text-slate-900 dark:text-white">{{ title }}</h1>
                        <p class="text-center text-sm text-slate-500 dark:text-slate-400">{{ description }}</p>
                    </div>
                </div>

                <!-- Card -->
                <div class="rounded-2xl border border-sky-100 bg-white p-6 shadow-lg shadow-sky-600/5 dark:border-sky-900/50 dark:bg-slate-900">
                    <slot />
                </div>
            </div>
        </div>
    </div>
</template>
