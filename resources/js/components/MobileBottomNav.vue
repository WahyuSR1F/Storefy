<script setup lang="ts">
import { Sheet, SheetContent, SheetHeader, SheetTitle, SheetTrigger } from '@/components/ui/sheet';
import { usePage } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';
import { Database, LayoutGrid, LogOut, Moon, Package, QrCode, Ruler, Settings, Sun, Tag, User } from 'lucide-vue-next';
import { useAppearance } from '@/composables/useAppearance';
import LogoutConfirm from '@/components/LogoutConfirm.vue';
import { computed, ref } from 'vue';

const page = usePage();
const user = computed(() => (page.props as any)?.auth?.user);
const isAdmin = computed(() => user.value?.role === 'admin');

const { appearance, updateAppearance } = useAppearance();
const toggleTheme = () => updateAppearance(appearance.value === 'dark' ? 'light' : 'dark');

const profileOpen = ref(false);
const masterOpen = ref(false);
const logoutConfirmRef = ref<InstanceType<typeof LogoutConfirm> | null>(null);

const isActive = (href: string) =>
    page.url === href || page.url.startsWith(href + '/') || page.url.startsWith(href + '?');

const closeProfile = () => {
    profileOpen.value = false;
};

const closeMaster = () => {
    masterOpen.value = false;
};
</script>

<template>
    <nav
        class="fixed bottom-0 left-0 right-0 z-40 border-t border-sky-100 bg-light-surface/95 backdrop-blur dark:border-dark-outline-variant dark:bg-dark-surface/95 md:hidden"
        aria-label="Navigasi mobile"
    >
        <div class="grid grid-cols-5 items-end gap-1 px-2 pt-1 pb-[calc(env(safe-area-inset-bottom)+0.25rem)]">
            <Link
                :href="route('dashboard')"
                class="flex flex-col items-center gap-0.5 rounded-md px-2 py-1.5 font-label text-[11px] transition-colors"
                :class="isActive('/dashboard') ? 'text-sky-700 dark:text-sky-400' : 'text-light-on-surface-variant dark:text-dark-on-surface-variant'"
            >
                <LayoutGrid class="h-5 w-5" />
                <span>Beranda</span>
            </Link>

            <Link
                :href="route('items.index')"
                class="flex flex-col items-center gap-0.5 rounded-md px-2 py-1.5 font-label text-[11px] transition-colors"
                :class="isActive('/items') ? 'text-sky-700 dark:text-sky-400' : 'text-light-on-surface-variant dark:text-dark-on-surface-variant'"
            >
                <Package class="h-5 w-5" />
                <span>Inventaris</span>
            </Link>

            <Link
                :href="route('scan.index')"
                class="relative -mt-5 flex flex-col items-center gap-1"
            >
                <span
                    class="inline-flex h-14 w-14 items-center justify-center rounded-full bg-light-primary text-light-on-primary shadow-lg shadow-sky-600/40 transition-transform active:scale-95 dark:bg-dark-primary dark:text-dark-on-primary"
                    :class="isActive('/scan') ? 'ring-2 ring-sky-300 dark:ring-sky-700' : ''"
                >
                    <QrCode class="h-6 w-6" />
                </span>
                <span class="font-label text-[11px] text-light-on-surface-variant dark:text-dark-on-surface-variant">Scan</span>
            </Link>

            <Sheet v-model:open="masterOpen">
                <SheetTrigger as-child>
                    <button
                        type="button"
                        class="flex flex-col items-center gap-0.5 rounded-md px-2 py-1.5 font-label text-[11px] transition-colors"
                        :class="masterOpen || isActive('/categories') || isActive('/units') ? 'text-sky-700 dark:text-sky-400' : 'text-light-on-surface-variant dark:text-dark-on-surface-variant'"
                    >
                        <Tag class="h-5 w-5" />
                        <span>Kategori</span>
                    </button>
                </SheetTrigger>
                <SheetContent side="bottom" class="rounded-t-2xl">
                    <SheetHeader>
                        <SheetTitle>Kategori</SheetTitle>
                    </SheetHeader>
                    <div class="mt-4 flex flex-col gap-1">
                        <Link
                            :href="route('categories.index')"
                            class="flex items-center gap-3 rounded-md px-3 py-2.5 font-label text-label-lg text-light-on-surface hover:bg-sky-50 dark:text-dark-on-surface dark:hover:bg-dark-surface-container"
                            @click="closeMaster"
                        >
                            <Tag class="h-5 w-5 text-sky-700 dark:text-sky-400" />
                            Kategori
                        </Link>
                        <Link
                            :href="route('units.index')"
                            class="flex items-center gap-3 rounded-md px-3 py-2.5 font-label text-label-lg text-light-on-surface hover:bg-sky-50 dark:text-dark-on-surface dark:hover:bg-dark-surface-container"
                            @click="closeMaster"
                        >
                            <Ruler class="h-5 w-5 text-sky-700 dark:text-sky-400" />
                            Satuan
                        </Link>
                    </div>
                </SheetContent>
            </Sheet>

            <Sheet v-model:open="profileOpen">
                <SheetTrigger as-child>
                    <button
                        type="button"
                        class="flex flex-col items-center gap-0.5 rounded-md px-2 py-1.5 font-label text-[11px] transition-colors"
                        :class="profileOpen || isActive('/settings') || isActive('/backup') ? 'text-sky-700 dark:text-sky-400' : 'text-light-on-surface-variant dark:text-dark-on-surface-variant'"
                    >
                        <User class="h-5 w-5" />
                        <span>Profil</span>
                    </button>
                </SheetTrigger>
                <SheetContent side="bottom" class="rounded-t-2xl">
                    <SheetHeader>
                        <SheetTitle>Menu Profil</SheetTitle>
                    </SheetHeader>
                    <div class="mt-4 flex flex-col gap-1">
                        <Link
                            :href="route('profile.edit')"
                            class="flex items-center gap-3 rounded-md px-3 py-2.5 font-label text-label-lg text-light-on-surface hover:bg-sky-50 dark:text-dark-on-surface dark:hover:bg-dark-surface-container"
                            @click="closeProfile"
                        >
                            <Settings class="h-5 w-5 text-sky-700 dark:text-sky-400" />
                            Pengaturan Profil
                        </Link>
                        <Link
                            v-if="isAdmin"
                            :href="route('backup.index')"
                            class="flex items-center gap-3 rounded-md px-3 py-2.5 font-label text-label-lg text-light-on-surface hover:bg-sky-50 dark:text-dark-on-surface dark:hover:bg-dark-surface-container"
                            @click="closeProfile"
                        >
                            <Database class="h-5 w-5 text-sky-700 dark:text-sky-400" />
                            Backup
                        </Link>
                        <button
                            type="button"
                            class="flex w-full items-center gap-3 rounded-md px-3 py-2.5 font-label text-label-lg text-light-on-surface hover:bg-sky-50 dark:text-dark-on-surface dark:hover:bg-dark-surface-container"
                            @click="toggleTheme"
                        >
                            <Sun v-if="appearance === 'dark'" class="h-5 w-5 text-sky-700 dark:text-sky-400" />
                            <Moon v-else class="h-5 w-5 text-sky-700 dark:text-sky-400" />
                            {{ appearance === 'dark' ? 'Mode Terang' : 'Mode Gelap' }}
                        </button>
                        <button
                            type="button"
                            class="flex w-full items-center gap-3 rounded-md px-3 py-2.5 font-label text-label-lg text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-950/30"
                            @click="() => { closeProfile(); logoutConfirmRef?.open?.(); }"
                        >
                            <LogOut class="h-5 w-5" />
                            Keluar
                        </button>
                    </div>
                </SheetContent>
            </Sheet>
        </div>
    </nav>
    <LogoutConfirm ref="logoutConfirmRef" />
</template>
