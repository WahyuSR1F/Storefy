<script setup lang="ts">
import { useInitials } from '@/composables/useInitials';
import { type SharedData, type User } from '@/types';
import { Link, usePage } from '@inertiajs/vue3';
import { LogOut } from 'lucide-vue-next';

const page = usePage<SharedData>();
const user = page.props.auth.user as User;
const { getInitials } = useInitials();

const roleLabels: Record<string, string> = {
    admin: 'Admin',
    petugas: 'Petugas',
    ketua_rt: 'Ketua RT',
};

const roleLabel = roleLabels[user.role] ?? user.role;
</script>

<template>
    <div class="border-t border-sky-100 pt-lg dark:border-dark-outline-variant">
        <div class="flex items-center justify-between gap-sm rounded-md bg-sky-50 p-md dark:bg-dark-surface-container">
            <div class="flex items-center gap-sm min-w-0">
                <div
                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-light-primary font-label text-label-lg text-light-on-primary dark:bg-dark-primary dark:text-dark-on-primary"
                >
                    {{ getInitials(user.name) }}
                </div>
                <div class="min-w-0">
                    <p class="truncate font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">
                        {{ user.name }}
                    </p>
                    <span
                        role="status"
                        class="inline-flex items-center rounded-full bg-sky-100 px-sm py-xs font-label text-label-sm text-sky-700 dark:bg-dark-primary-container dark:text-dark-on-primary-container"
                    >
                        {{ roleLabel }}
                    </span>
                </div>
            </div>
            <Link
                :href="route('logout')"
                method="post"
                as="button"
                type="button"
                aria-label="Keluar dari akun"
                class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded border border-sky-200 bg-light-surface text-sky-700 hover:bg-sky-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 dark:border-sky-800 dark:bg-dark-surface dark:text-sky-400 dark:hover:bg-dark-surface-container-high"
            >
                <LogOut class="h-[18px] w-[18px]" />
            </Link>
        </div>
    </div>
</template>
