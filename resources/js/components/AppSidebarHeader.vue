<script setup lang="ts">
import { Breadcrumb, BreadcrumbItem, BreadcrumbLink, BreadcrumbList, BreadcrumbPage, BreadcrumbSeparator } from '@/components/ui/breadcrumb';
import { DropdownMenu, DropdownMenuContent, DropdownMenuItem, DropdownMenuLabel, DropdownMenuSeparator, DropdownMenuTrigger } from '@/components/ui/dropdown-menu';
import { SidebarTrigger } from '@/components/ui/sidebar';
import { useAppearance } from '@/composables/useAppearance';
import { usePage } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import LogoutConfirm from '@/components/LogoutConfirm.vue';
import { LogOut, Moon, Sun, User } from 'lucide-vue-next';
import type { BreadcrumbItemType, SharedData } from '@/types';

defineProps<{
    breadcrumbs?: BreadcrumbItemType[];
}>();

const { appearance, updateAppearance } = useAppearance();
const page = usePage<SharedData>();
const user = page.props.auth.user;
const logoutConfirmRef = ref<InstanceType<typeof LogoutConfirm> | null>(null);

const toggleTheme = () => {
    updateAppearance(appearance.value === 'dark' ? 'light' : 'dark');
};
</script>

<template>
    <header
        class="flex h-16 shrink-0 items-center justify-between gap-2 border-b border-sidebar-border/70 px-4 transition-[width,height] ease-linear group-has-[[data-collapsible=icon]]/sidebar-wrapper:h-12 md:px-6"
    >
        <div class="flex items-center gap-2">
            <SidebarTrigger class="-ml-1 hidden md:inline-flex" />
            <template v-if="breadcrumbs && breadcrumbs.length > 0">
                <Breadcrumb>
                    <BreadcrumbList>
                        <template v-for="(item, index) in breadcrumbs" :key="index">
                            <BreadcrumbItem>
                                <template v-if="index === breadcrumbs.length - 1">
                                    <BreadcrumbPage>{{ item.title }}</BreadcrumbPage>
                                </template>
                                <template v-else>
                                    <BreadcrumbLink :href="item.href">
                                        {{ item.title }}
                                    </BreadcrumbLink>
                                </template>
                            </BreadcrumbItem>
                            <BreadcrumbSeparator v-if="index !== breadcrumbs.length - 1" />
                        </template>
                    </BreadcrumbList>
                </Breadcrumb>
            </template>
        </div>

        <div class="flex items-center gap-2">
            <button
                type="button"
                @click="toggleTheme"
                :aria-label="appearance === 'dark' ? 'Ubah ke mode terang' : 'Ubah ke mode gelap'"
                class="inline-flex h-9 w-9 items-center justify-center rounded border border-sky-200 bg-light-surface text-sky-700 shadow-sm transition-colors duration-state-change ease-state-change hover:bg-sky-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 dark:border-sky-800 dark:bg-dark-surface dark:text-sky-400 dark:hover:bg-dark-surface-container"
            >
                <Sun v-if="appearance === 'dark'" class="h-[18px] w-[18px]" />
                <Moon v-else class="h-[18px] w-[18px]" />
            </button>

            <DropdownMenu>
                <DropdownMenuTrigger as-child>
                    <button
                        type="button"
                        class="inline-flex h-9 items-center gap-2 rounded border border-sky-200 bg-light-surface px-3 text-sky-700 shadow-sm hover:bg-sky-50 dark:border-sky-800 dark:bg-dark-surface dark:text-sky-400 dark:hover:bg-dark-surface-container"
                    >
                        <User class="h-[18px] w-[18px]" />
                        <span class="hidden text-label-sm font-label sm:inline">{{ user?.name }}</span>
                    </button>
                </DropdownMenuTrigger>
                <DropdownMenuContent align="end">
                    <DropdownMenuLabel>{{ user?.name }}</DropdownMenuLabel>
                    <DropdownMenuSeparator />
                    <DropdownMenuItem as-child>
                        <Link :href="route('profile.edit')" class="flex w-full items-center gap-2">
                            <User class="h-4 w-4" />
                            Profil
                        </Link>
                    </DropdownMenuItem>
                    <DropdownMenuItem as-child>
                        <button type="button" class="mt-1 flex w-full items-center gap-2 rounded px-2 py-1.5 text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-950/30" @click="() => { logoutConfirmRef?.open?.(); }">
                            <LogOut class="h-4 w-4" />
                            Keluar
                        </button>
                    </DropdownMenuItem>
                </DropdownMenuContent>
            </DropdownMenu>
        </div>
    </header>
    <LogoutConfirm ref="logoutConfirmRef" />
</template>
