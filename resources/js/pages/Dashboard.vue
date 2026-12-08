<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem, type DashboardStats } from '@/types';
import { Head, Link } from '@inertiajs/vue3';
import { format } from 'date-fns';
import { Archive, ArrowRight, CheckCircle2, Plus, Search, TriangleAlert } from 'lucide-vue-next';
import { computed, ref } from 'vue';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
];

const props = defineProps<{
    stats: DashboardStats;
}>();

const search = ref('');
const activeCategory = ref<string>('Semua');

const categories = computed(() => {
    const names = props.stats.by_category
        .map((entry) => entry.category?.name)
        .filter((name): name is string => Boolean(name));
    return ['Semua', ...names];
});

const filteredItems = computed(() => {
    const query = search.value.toLowerCase().trim();
    return props.stats.recent_items.filter((item) => {
        const matchCategory = activeCategory.value === 'Semua' || item.category?.name === activeCategory.value;
        const matchQuery = !query || item.name.toLowerCase().includes(query);
        return matchCategory && matchQuery;
    });
});

const formatDate = (date: string | null) => {
    if (!date) return 'Belum ada';
    return format(new Date(date), 'dd MMM yyyy');
};

const categoryBadge = (name?: string) => {
    const colors: Record<string, string> = {
        Elektronik: 'bg-sky-100 text-sky-700 dark:bg-dark-primary-container dark:text-dark-on-primary-container',
        Kesehatan: 'bg-success-bg text-sky-900 dark:bg-dark-surface-container dark:text-sky-400',
        Kebersihan: 'bg-warning-bg text-light-on-surface dark:bg-dark-surface-container dark:text-sky-400',
    };
    return colors[name ?? ''] ?? 'bg-sky-100 text-sky-700 dark:bg-dark-primary-container dark:text-dark-on-primary-container';
};
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="min-h-svh bg-light-background text-light-on-background dark:bg-dark-background dark:text-dark-on-background font-body">
            <!-- Topbar -->
            <header class="sticky top-0 z-10 flex flex-col gap-md border-b border-sky-100 bg-light-surface/90 px-lg py-lg backdrop-blur dark:border-dark-outline-variant dark:bg-dark-surface/90 sm:flex-row sm:items-center sm:justify-between sm:px-xl">
                <div class="flex items-start justify-between gap-md">
                    <div>
                        <h1 class="font-headline text-headline-sm text-light-on-surface dark:text-dark-on-surface sm:text-headline-md">Dashboard &amp; Manajemen Barang</h1>
                        <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">
                            Pantau stok, lokasi penyimpanan, dan kondisi inventaris warga.
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-md">
                    <Link
                        :href="route('items.create')"
                        class="inline-flex h-10 w-full items-center justify-center gap-sm rounded bg-light-primary px-lg py-sm font-label text-label-lg text-light-on-primary shadow-md shadow-sky-600/30 hover:bg-sky-800 dark:bg-dark-primary dark:text-dark-on-primary dark:hover:bg-sky-600 sm:h-9 sm:w-auto"
                    >
                        <Plus class="h-[18px] w-[18px]" />
                        Tambah Barang
                    </Link>
                </div>
            </header>

            <!-- Main Body -->
            <main class="flex-1 p-md flex flex-col gap-lg sm:p-xl sm:gap-xl">
                <!-- 3 Stat Cards -->
                <section aria-label="Ringkasan inventaris" class="grid grid-cols-1 gap-lg sm:grid-cols-3 items-stretch">
                    <article
                        class="h-full rounded-lg border border-sky-100 bg-white p-xl shadow-lg shadow-sky-600/5 dark:border-sky-900/50 dark:bg-dark-primary-container"
                    >
                        <header class="mb-md flex items-center justify-between gap-sm">
                            <div>
                                <h2 class="font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">Total Barang</h2>
                                <p class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                                    {{ stats.total_items }} jenis terdaftar
                                </p>
                            </div>
                            <span
                                class="inline-flex h-10 w-10 items-center justify-center rounded-md bg-sky-100 text-sky-700 dark:bg-dark-surface dark:text-sky-400"
                            >
                                <Archive class="h-5 w-5" />
                            </span>
                        </header>
                        <p class="font-headline text-headline-md text-sky-700 tabular-nums dark:text-sky-400">
                            {{ stats.total_items.toLocaleString('id-ID') }}
                        </p>
                    </article>

                    <article
                        class="h-full rounded-lg border border-sky-100 bg-white p-xl shadow-lg shadow-sky-600/5 dark:border-sky-900/50 dark:bg-dark-primary-container"
                    >
                        <header class="mb-md flex items-center justify-between gap-sm">
                            <div>
                                <h2 class="font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">Total Kuantitas</h2>
                                <p class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                                    Seluruh unit di inventaris
                                </p>
                            </div>
                            <span
                                class="inline-flex h-10 w-10 items-center justify-center rounded-md bg-success-bg text-sky-900 dark:bg-dark-surface-container dark:text-sky-400"
                            >
                                <CheckCircle2 class="h-5 w-5" />
                            </span>
                        </header>
                        <p class="font-headline text-headline-md text-light-on-surface tabular-nums dark:text-dark-on-surface">
                            {{ stats.total_quantity.toLocaleString('id-ID') }}
                        </p>
                    </article>

                    <article
                        class="h-full rounded-lg border border-sky-100 bg-white p-xl shadow-lg shadow-sky-600/5 dark:border-sky-900/50 dark:bg-dark-primary-container"
                    >
                        <header class="mb-md flex items-center justify-between gap-sm">
                            <div>
                                <h2 class="font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">Jumlah Kategori</h2>
                                <p class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                                    Terakhir diperbarui {{ formatDate(stats.last_updated) }}
                                </p>
                            </div>
                            <span
                                class="inline-flex h-10 w-10 items-center justify-center rounded-md bg-warning-bg text-light-on-surface dark:bg-dark-surface-container dark:text-sky-400"
                            >
                                <TriangleAlert class="h-5 w-5" />
                            </span>
                        </header>
                        <p class="font-headline text-headline-md text-light-on-surface tabular-nums dark:text-dark-on-surface">
                            {{ stats.by_category.length }}
                        </p>
                    </article>
                </section>

                <!-- Search & Filter Bar -->
                <section
                    aria-label="Filter dan pencarian barang"
                    class="flex flex-wrap items-center justify-between gap-lg rounded-lg border border-sky-100 bg-light-surface p-lg shadow-lg shadow-sky-600/5 dark:border-sky-900/50 dark:bg-dark-surface"
                >
                    <div class="relative flex items-center w-full sm:w-80">
                        <span
                            aria-hidden="true"
                            class="pointer-events-none absolute left-md text-light-on-surface-variant dark:text-dark-on-surface-variant"
                        >
                            <Search class="h-[18px] w-[18px]" />
                        </span>
                        <input
                            v-model="search"
                            type="search"
                            placeholder="Cari nama barang..."
                            aria-label="Cari nama barang"
                            class="h-10 w-full rounded border border-sky-200 bg-light-surface pl-2xl pr-md font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500/30 dark:border-sky-800 dark:bg-dark-surface dark:text-dark-on-surface dark:placeholder:text-dark-on-surface-variant"
                        />
                    </div>

                    <div class="flex flex-wrap items-center gap-sm" role="group" aria-label="Filter kategori">
                        <button
                            v-for="category in categories"
                            :key="category"
                            type="button"
                            @click="activeCategory = category"
                            class="inline-flex h-9 items-center rounded-full px-lg font-label text-label-sm transition-colors duration-state-change ease-state-change"
                            :class="
                                activeCategory === category
                                    ? 'bg-light-primary text-light-on-primary dark:bg-dark-primary dark:text-dark-on-primary'
                                    : 'border border-sky-200 bg-light-surface text-light-on-surface-variant hover:bg-sky-50 dark:border-sky-800 dark:bg-dark-surface dark:text-dark-on-surface-variant dark:hover:bg-dark-surface-container'
                            "
                        >
                            {{ category }}
                        </button>
                    </div>
                </section>

                <!-- Data Table (desktop) -->
                <section
                    aria-label="Daftar barang inventaris"
                    class="hidden overflow-x-auto rounded-lg border border-sky-100 bg-light-surface shadow-lg shadow-sky-600/5 dark:border-sky-900/50 dark:bg-dark-surface md:block"
                >
                    <table class="w-full border-collapse text-left">
                        <thead class="border-b border-sky-100 bg-light-surface-container-low dark:border-dark-outline-variant dark:bg-dark-surface-container">
                            <tr>
                                <th scope="col" class="px-lg py-md">
                                    <span class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Nama Barang</span>
                                </th>
                                <th scope="col" class="px-lg py-md">
                                    <span class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Kategori</span>
                                </th>
                                <th scope="col" class="px-lg py-md">
                                    <span class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Lokasi</span>
                                </th>
                                <th scope="col" class="px-lg py-md text-right">
                                    <span class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Stok</span>
                                </th>
                                <th scope="col" class="px-lg py-md">
                                    <span class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Kondisi</span>
                                </th>
                                <th scope="col" class="px-lg py-md text-right">
                                    <span class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Aksi</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-sky-100 dark:divide-dark-outline-variant">
                            <tr
                                v-for="item in filteredItems"
                                :key="item.id"
                                class="transition-colors duration-state-change ease-state-change hover:bg-sky-50/50 dark:hover:bg-dark-surface-container"
                            >
                                <td class="px-lg py-md">
                                    <span class="font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">{{ item.name }}</span>
                                </td>
                                <td class="px-lg py-md">
                                    <span
                                        class="inline-flex items-center rounded-full px-md py-xs font-label text-label-sm"
                                        :class="categoryBadge(item.category?.name)"
                                    >
                                        {{ item.category?.name ?? 'Tanpa kategori' }}
                                    </span>
                                </td>
                                <td class="px-lg py-md">
                                    <span class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">
                                        {{ item.location ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-lg py-md text-right">
                                    <span class="font-body text-body-md text-light-on-surface dark:text-dark-on-surface tabular-nums">
                                        {{ item.quantity }} unit
                                    </span>
                                </td>
                                <td class="px-lg py-md">
                                    <span
                                        class="inline-flex items-center rounded-full px-md py-xs font-label text-label-sm"
                                        :class="
                                            item.quantity < 5
                                                ? 'bg-warning-bg text-light-on-surface'
                                                : 'bg-success-bg text-sky-900'
                                        "
                                    >
                                        {{ item.quantity < 5 ? 'Stok Menipis' : (item.condition ?? 'Tersedia') }}
                                    </span>
                                </td>
                                <td class="px-lg py-md text-right">
                                    <Link
                                        :href="route('items.show', item.id)"
                                        class="inline-flex h-8 items-center justify-center gap-xs rounded border border-sky-200 bg-light-surface px-md font-label text-label-sm text-sky-700 hover:bg-sky-50 dark:border-sky-800 dark:bg-dark-surface dark:text-sky-400 dark:hover:bg-dark-surface-container-high"
                                    >
                                        Detail
                                        <ArrowRight class="h-3.5 w-3.5" />
                                    </Link>
                                </td>
                            </tr>
                            <tr v-if="filteredItems.length === 0">
                                <td colspan="6" class="px-lg py-xl text-center font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">
                                    Tidak ada barang ditemukan
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </section>

                <!-- Data Cards (mobile) -->
                <section aria-label="Daftar barang (mobile)" class="flex flex-col gap-md md:hidden">
                    <article
                        v-for="item in filteredItems"
                        :key="`m-${item.id}`"
                        class="rounded-lg border border-sky-100 bg-light-surface p-lg shadow-lg shadow-sky-600/5 dark:border-sky-900/50 dark:bg-dark-surface"
                    >
                        <header class="mb-sm flex items-start justify-between gap-sm">
                            <div>
                                <h2 class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">{{ item.name }}</h2>
                                <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">
                                    {{ item.location ?? '-' }}
                                </p>
                            </div>
                            <span
                                class="inline-flex shrink-0 items-center rounded-full px-md py-xs font-label text-label-sm"
                                :class="item.quantity < 5 ? 'bg-warning-bg text-light-on-surface' : 'bg-success-bg text-sky-900'"
                            >
                                {{ item.quantity < 5 ? 'Stok Menipis' : (item.condition ?? 'Tersedia') }}
                            </span>
                        </header>
                        <div class="flex flex-wrap items-center gap-sm">
                            <span
                                class="inline-flex items-center rounded-full px-md py-xs font-label text-label-sm"
                                :class="categoryBadge(item.category?.name)"
                            >
                                {{ item.category?.name ?? 'Tanpa kategori' }}
                            </span>
                            <span class="font-body text-body-md tabular-nums text-light-on-surface-variant dark:text-dark-on-surface-variant">
                                {{ item.quantity }} unit
                            </span>
                        </div>
                        <footer class="mt-md flex justify-end border-t border-sky-100 pt-md dark:border-dark-outline-variant">
                            <Link
                                :href="route('items.show', item.id)"
                                class="inline-flex h-8 items-center justify-center gap-xs rounded border border-sky-200 bg-light-surface px-md font-label text-label-sm text-sky-700 hover:bg-sky-50 dark:border-sky-800 dark:bg-dark-surface dark:text-sky-400 dark:hover:bg-dark-surface-container-high"
                            >
                                Detail
                                <ArrowRight class="h-3.5 w-3.5" />
                            </Link>
                        </footer>
                    </article>
                    <p v-if="filteredItems.length === 0" class="rounded-lg border border-sky-100 bg-light-surface px-lg py-xl text-center font-body text-body-md text-light-on-surface-variant dark:border-sky-900/50 dark:bg-dark-surface dark:text-dark-on-surface-variant">
                        Tidak ada barang ditemukan
                    </p>
                </section>

                <div class="flex items-center justify-between">
                    <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">
                        Menampilkan {{ filteredItems.length }} dari {{ stats.total_items }} barang
                    </p>
                    <Link
                        :href="route('items.index')"
                        class="inline-flex items-center gap-sm font-label text-label-lg text-sky-700 hover:text-sky-800 dark:text-sky-400"
                    >
                        Lihat semua barang
                        <ArrowRight class="h-4 w-4" />
                    </Link>
                </div>
            </main>
        </div>
    </AppLayout>
</template>
