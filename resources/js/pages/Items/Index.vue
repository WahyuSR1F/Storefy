<script setup lang="ts">
import BarcodeSticker from '@/components/BarcodeSticker.vue';
import ItemCreateModal from '@/components/ItemCreateModal.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem, type Item, type PaginatedItems, type Category } from '@/types';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { format } from 'date-fns';
import { buildStickerSvg } from '@/utils/barcode';
import {
    ArrowLeft,
    ArrowRight,
    Eye,
    Pencil,
    Plus,
    QrCode,
    Search,
    Trash2,
    X,
} from 'lucide-vue-next';
import { ref, watch } from 'vue';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Inventaris',
        href: '/items',
    },
];

const props = defineProps<{
    items: PaginatedItems;
    categories: Category[];
    units?: { id: number; name: string }[];
    nextCode: string;
    filters: {
        search: string | null;
        category_id: number | null;
    };
    editItem?: Item | null;
    showItem?: Item | null;
}>();

const page = usePage();

const currentYear = new Date().getFullYear();
const savedItem = ref(page.props.flash?.saved_item as
    | { code: string | null; year: number | null; name: string; category?: string; location: string | null }
    | undefined);

const search = ref(props.filters.search ?? '');
const selected = ref<Set<number>>(new Set());

const toggleSelect = (id: number) => {
    if (selected.value.has(id)) selected.value.delete(id);
    else selected.value.add(id);
    selected.value = new Set(selected.value);
};

const toggleSelectAll = () => {
    if (selected.value.size === props.items.data.length) {
        selected.value = new Set();
    } else {
        selected.value = new Set(props.items.data.map((i) => i.id));
    }
};

const printStickers = () => {
    const chosen = props.items.data.filter((i) => selected.value.has(i.id));
    if (chosen.length === 0) return;
    const stickers = chosen.map((item) => {
        const svg = buildStickerSvg({
            code: item.code ?? '',
            year: item.year ?? new Date().getFullYear(),
            name: item.name,
            category: item.category?.name ?? '',
            location: item.location ?? '',
            url: `${window.location.origin}${route('items.index', {}, false)}?search=${encodeURIComponent(item.code ?? '')}`,
        }, false);
        return `data:image/svg+xml;base64,${btoa(unescape(encodeURIComponent(svg)))}`;
    });

    const win = window.open('', '_blank');
    if (!win) return;
    const cells = stickers
        .map(
            (src) =>
                `<div class="cell"><img src="${src}" alt="stiker" /></div>`,
        )
        .join('');
    win.document.write(`<!DOCTYPE html><html><head><title>Cetak Stiker QR</title><style>
        body{margin:0;padding:16px;font-family:Arial,sans-serif;}
        .grid{display:grid;grid-template-columns:repeat(2,1fr);gap:12px;}
        .cell{border:2px dashed #94a3b8;border-radius:8px;padding:8px;break-inside:avoid;}
        .cell img{width:100%;height:auto;display:block;}
        @media print{.grid{grid-template-columns:repeat(2,1fr);}body{padding:0;}}
    </style></head><body><div class="grid">${cells}</div><script>window.onload=()=>{window.print();};<\/script></body></html>`);
    win.document.close();
};
const categoryId = ref(props.filters.category_id ?? null);
const showCreateModal = ref(!!props.editItem);
const editItem = ref<Item | null>(props.editItem ?? null);
const showItem = ref<Item | null>(props.showItem ?? null);
const qrItem = ref<Item | null>(null);
const qrUrl = (item: Item) => `${window.location.origin}${route('items.index', {}, false)}?search=${encodeURIComponent(item.code ?? '')}`;

const openCreate = () => { editItem.value = null; showCreateModal.value = true; };
const openEdit = (item: Item) => { showItem.value = null; editItem.value = item; showCreateModal.value = true; };
const closeModal = () => { showCreateModal.value = false; editItem.value = null; if (props.editItem) router.visit(route('items.index')); };
const closeShow = () => { showItem.value = null; if (props.showItem) router.visit(route('items.index')); };

let searchTimeout: ReturnType<typeof setTimeout>;
watch(search, (value) => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        router.get(
            route('items.index'),
            { search: value, category_id: categoryId.value },
            { preserveState: true, preserveScroll: true, replace: true }
        );
    }, 300);
});

watch(categoryId, (value) => {
    router.get(
        route('items.index'),
        { search: search.value, category_id: value },
        { preserveState: true, preserveScroll: true, replace: true }
    );
});

const formatDate = (date: string) => format(new Date(date), 'dd MMM yyyy');

const deleteItem = (item: Item) => {
    if (confirm(`Yakin ingin menghapus "${item.name}"?`)) {
        router.delete(route('items.destroy', item.id), {
            preserveScroll: true,
        });
    }
};
</script>

<template>
    <Head title="Inventaris" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="min-h-svh bg-light-background font-body text-light-on-background dark:bg-dark-background dark:text-dark-on-background">
            <header class="sticky top-0 z-10 flex flex-col gap-md border-b border-sky-100 bg-light-surface/90 px-lg py-lg backdrop-blur dark:border-dark-outline-variant dark:bg-dark-surface/90 sm:flex-row sm:items-center sm:justify-between sm:px-xl">
                <div class="flex items-start justify-between gap-md">
                    <div class="flex items-center gap-sm">
                        <div>
                            <h1 class="font-headline text-headline-sm text-light-on-surface dark:text-dark-on-surface sm:text-headline-md">Manajemen Barang</h1>
                        <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">
                            Kelola stok, lokasi penyimpanan, dan kondisi inventaris warga.
                        </p>
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-md">
                    <button
                        type="button"
                        @click="printStickers"
                        :disabled="selected.size === 0"
                        class="inline-flex h-10 w-full items-center justify-center gap-sm rounded border border-sky-200 bg-light-surface px-lg py-sm font-label text-label-lg text-sky-700 shadow-sm hover:bg-sky-50 disabled:opacity-50 dark:border-sky-800 dark:bg-dark-surface dark:text-sky-400 sm:h-9 sm:w-auto"
                    >
                        Cetak Stiker ({{ selected.size }})
                    </button>
                    <button
                        type="button"
                        @click="openCreate"
                        class="inline-flex h-10 w-full items-center justify-center gap-sm rounded bg-light-primary px-lg py-sm font-label text-label-lg text-light-on-primary shadow-md shadow-sky-600/30 hover:bg-sky-800 dark:bg-dark-primary dark:text-dark-on-primary dark:hover:bg-sky-600 sm:h-9 sm:w-auto"
                    >
                        <Plus class="h-[18px] w-[18px]" />
                        Tambah Barang
                    </button>
                </div>
            </header>

            <main class="flex flex-col gap-xl p-xl">
                <section
                    v-if="savedItem"
                    aria-label="Stiker QR barang tersimpan"
                    class="rounded-lg border border-sky-100 bg-light-surface p-xl shadow-lg shadow-sky-600/5 dark:border-sky-900/50 dark:bg-dark-surface"
                >
                    <div class="mb-lg flex items-center justify-between gap-md">
                        <div>
                            <h2 class="font-headline text-headline-sm text-light-on-surface dark:text-dark-on-surface">Barang Berhasil Disimpan</h2>
                            <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">
                                Unduh stiker QR untuk ditempel pada fisik barang.
                            </p>
                        </div>
                        <button
                            type="button"
                            aria-label="Tutup stiker"
                            class="inline-flex h-9 w-9 items-center justify-center rounded border border-sky-200 text-sky-700 hover:bg-sky-50 dark:border-sky-800 dark:text-sky-400"
                            @click="savedItem = undefined"
                        >
                            <X class="h-5 w-5" />
                        </button>
                    </div>
                    <div class="max-w-sm">
                        <BarcodeSticker
                            :code="savedItem.code ?? ''"
                            :year="savedItem.year ?? currentYear"
                            :name="savedItem.name"
                            :category="savedItem.category ?? ''"
                            :location="savedItem.location ?? ''"
                            :url="`${window.location.origin}${route('items.index', {}, false)}?search=${encodeURIComponent(savedItem.code ?? '')}`"
                        />
                    </div>
                </section>

                <section aria-label="Filter dan pencarian barang" class="flex flex-wrap items-center justify-between gap-lg rounded-lg border border-sky-100 bg-light-surface p-lg shadow-lg shadow-sky-600/5 dark:border-sky-900/50 dark:bg-dark-surface">
                    <div class="relative flex items-center w-full sm:w-80">
                        <span aria-hidden="true" class="pointer-events-none absolute left-md text-light-on-surface-variant dark:text-dark-on-surface-variant">
                            <Search class="h-[18px] w-[18px]" />
                        </span>
                        <input
                            v-model="search"
                            type="search"
                            placeholder="Cari nama atau kode barang..."
                            aria-label="Cari nama atau kode barang"
                            class="h-10 w-full rounded border border-sky-200 bg-light-surface pl-2xl pr-md font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500/30 dark:border-sky-800 dark:bg-dark-surface dark:text-dark-on-surface dark:placeholder:text-dark-on-surface-variant"
                        />
                    </div>

                    <div class="flex flex-wrap items-center gap-sm" role="group" aria-label="Filter kategori">
                        <button
                            type="button"
                            @click="categoryId = null"
                            class="inline-flex h-9 items-center rounded-full px-lg font-label text-label-sm transition-colors duration-state-change"
                            :class="categoryId === null
                                ? 'bg-light-primary text-light-on-primary dark:bg-dark-primary dark:text-dark-on-primary'
                                : 'border border-sky-200 bg-light-surface text-light-on-surface-variant hover:bg-sky-50 dark:border-sky-800 dark:bg-dark-surface dark:text-dark-on-surface-variant dark:hover:bg-dark-surface-container'"
                        >
                            Semua
                        </button>
                        <button
                            v-for="cat in categories"
                            :key="cat.id"
                            type="button"
                            @click="categoryId = cat.id"
                            class="inline-flex h-9 items-center rounded-full px-lg font-label text-label-sm transition-colors duration-state-change"
                            :class="categoryId === cat.id
                                ? 'bg-light-primary text-light-on-primary dark:bg-dark-primary dark:text-dark-on-primary'
                                : 'border border-sky-200 bg-light-surface text-light-on-surface-variant hover:bg-sky-50 dark:border-sky-800 dark:bg-dark-surface dark:text-dark-on-surface-variant dark:hover:bg-dark-surface-container'"
                        >
                            {{ cat.name }}
                        </button>
                    </div>
                </section>

                <section aria-label="Daftar barang inventaris" class="hidden overflow-x-auto rounded-lg border border-sky-100 bg-light-surface shadow-lg shadow-sky-600/5 dark:border-sky-900/50 dark:bg-dark-surface md:block">
                    <table class="w-full border-collapse text-left">
                        <thead class="border-b border-sky-100 bg-light-surface-container-low dark:border-dark-outline-variant dark:bg-dark-surface-container">
                            <tr>
                                <th scope="col" class="px-lg py-md w-10">
                                    <input type="checkbox" :checked="selected.size === items.data.length && items.data.length > 0" @change="toggleSelectAll" class="h-4 w-4 rounded border-sky-300 text-sky-600 focus:ring-sky-500" />
                                </th>
                                <th scope="col" class="px-lg py-md"><span class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Kode</span></th>
                                <th scope="col" class="px-lg py-md"><span class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Nama Barang</span></th>
                                <th scope="col" class="px-lg py-md"><span class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Kategori</span></th>
                                <th scope="col" class="px-lg py-md"><span class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Lokasi</span></th>
                                <th scope="col" class="px-lg py-md text-right"><span class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Stok</span></th>
                                <th scope="col" class="px-lg py-md"><span class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Diperbarui</span></th>
                                <th scope="col" class="px-lg py-md text-right"><span class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Aksi</span></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-sky-100 dark:divide-dark-outline-variant">
                            <tr
                                v-for="item in items.data"
                                :key="item.id"
                                class="transition-colors duration-state-change hover:bg-sky-50/50 dark:hover:bg-dark-surface-container"
                            >
                                <td class="px-lg py-md">
                                    <input type="checkbox" :checked="selected.has(item.id)" @change="toggleSelect(item.id)" class="h-4 w-4 rounded border-sky-300 text-sky-600 focus:ring-sky-500" />
                                </td>
                                <td class="px-lg py-md">
                                    <span class="font-body text-body-md text-light-on-surface-variant tabular-nums dark:text-dark-on-surface-variant">
                                        {{ item.code ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-lg py-md">
                                    <Link :href="route('items.show', item.id)" class="font-label text-label-lg text-light-on-surface hover:text-sky-700 dark:text-dark-on-surface dark:hover:text-sky-400">
                                        {{ item.name }}
                                    </Link>
                                </td>
                                <td class="px-lg py-md">
                                    <span class="inline-flex items-center rounded-full bg-sky-100 px-md py-xs font-label text-label-sm text-sky-700 dark:bg-dark-primary-container dark:text-dark-on-primary-container">
                                        {{ item.category?.name ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-lg py-md">
                                    <span class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">{{ item.location ?? '-' }}</span>
                                </td>
                                <td class="px-lg py-md text-right">
                                    <span class="font-body text-body-md text-light-on-surface tabular-nums dark:text-dark-on-surface">
                                        {{ item.quantity }} {{ item.unit ?? 'unit' }}
                                    </span>
                                </td>
                                <td class="px-lg py-md">
                                    <span class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">{{ formatDate(item.updated_at) }}</span>
                                </td>
                                <td class="px-lg py-md text-right">
                                    <div class="flex justify-end gap-sm">
                                        <button
                                            type="button"
                                            aria-label="Lihat detail barang"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded border border-sky-200 bg-light-surface text-sky-700 hover:bg-sky-50 dark:border-sky-800 dark:bg-dark-surface dark:text-sky-400"
                                            @click="showItem = item"
                                        >
                                            <Eye class="h-3.5 w-3.5" />
                                        </button>
                                        <button
                                            type="button"
                                            aria-label="Lihat QR barang"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded border border-sky-200 bg-light-surface text-sky-700 hover:bg-sky-50 dark:border-sky-800 dark:bg-dark-surface dark:text-sky-400"
                                            @click="qrItem = item"
                                        >
                                            <QrCode class="h-3.5 w-3.5" />
                                        </button>
                                        <button
                                            type="button"
                                            aria-label="Edit barang"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded border border-sky-200 bg-light-surface text-sky-700 hover:bg-sky-50 dark:border-sky-800 dark:bg-dark-surface dark:text-sky-400"
                                            @click="openEdit(item)"
                                        >
                                            <Pencil class="h-3.5 w-3.5" />
                                        </button>
                                        <button
                                            type="button"
                                            aria-label="Hapus barang"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded border border-red-200 bg-light-surface text-red-600 hover:bg-red-50 dark:border-red-900 dark:bg-dark-surface dark:text-red-400"
                                            @click="deleteItem(item)"
                                        >
                                            <Trash2 class="h-3.5 w-3.5" />
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="items.data.length === 0">
                                <td colspan="8" class="px-lg py-xl text-center font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">
                                    Tidak ada barang ditemukan
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </section>

                <section aria-label="Daftar barang (mobile)" class="flex flex-col gap-md md:hidden">
                    <article
                        v-for="item in items.data"
                        :key="`m-${item.id}`"
                        class="rounded-lg border border-sky-100 bg-light-surface p-lg shadow-lg shadow-sky-600/5 dark:border-sky-900/50 dark:bg-dark-surface"
                    >
                        <header class="mb-sm flex items-start justify-between gap-sm">
                            <div class="flex items-start gap-sm">
                                <input type="checkbox" :checked="selected.has(item.id)" @change="toggleSelect(item.id)" class="mt-1 h-4 w-4 rounded border-sky-300 text-sky-600 focus:ring-sky-500" />
                                <div>
                                    <span class="font-label text-label-sm tabular-nums text-light-on-surface-variant dark:text-dark-on-surface-variant">{{ item.code ?? '-' }}</span>
                                <h2 class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">{{ item.name }}</h2>
                            </div>
                        </div>
                            <span class="inline-flex shrink-0 items-center rounded-full px-md py-xs font-label text-label-sm" :class="item.quantity > 0 ? 'bg-success-bg text-sky-900' : 'bg-warning-bg text-light-on-surface'">
                                {{ item.quantity > 0 ? 'Tersedia' : 'Habis' }}
                            </span>
                        </header>
                        <div class="mb-md flex flex-wrap items-center gap-sm">
                            <span class="inline-flex items-center rounded-full bg-sky-100 px-md py-xs font-label text-label-sm text-sky-700 dark:bg-dark-primary-container dark:text-dark-on-primary-container">{{ item.category?.name ?? '-' }}</span>
                            <span class="font-body text-body-md tabular-nums text-light-on-surface-variant dark:text-dark-on-surface-variant">{{ item.quantity }} {{ item.unit ?? 'unit' }} · {{ item.location ?? '-' }}</span>
                        </div>
                        <footer class="flex items-center justify-end gap-xs border-t border-sky-100 pt-md dark:border-dark-outline-variant">
                            <button type="button" aria-label="Lihat detail barang" class="inline-flex h-8 w-8 items-center justify-center rounded border border-sky-200 bg-light-surface text-sky-700 dark:border-sky-800 dark:bg-dark-surface dark:text-sky-400" @click="showItem = item"><Eye class="h-4 w-4" /></button>
                            <button type="button" aria-label="Lihat QR barang" class="inline-flex h-8 w-8 items-center justify-center rounded border border-sky-200 bg-light-surface text-sky-700 dark:border-sky-800 dark:bg-dark-surface dark:text-sky-400" @click="qrItem = item"><QrCode class="h-4 w-4" /></button>
                            <button type="button" aria-label="Edit barang" class="inline-flex h-8 w-8 items-center justify-center rounded border border-sky-200 bg-light-surface text-sky-700 dark:border-sky-800 dark:bg-dark-surface dark:text-sky-400" @click="openEdit(item)"><Pencil class="h-4 w-4" /></button>
                            <button type="button" aria-label="Hapus barang" class="inline-flex h-8 w-8 items-center justify-center rounded border border-red-200 bg-light-surface text-red-600 dark:border-red-900 dark:bg-dark-surface dark:text-red-400" @click="deleteItem(item)"><Trash2 class="h-4 w-4" /></button>
                        </footer>
                    </article>
                    <p v-if="items.data.length === 0" class="rounded-lg border border-sky-100 bg-light-surface px-lg py-xl text-center font-body text-body-md text-light-on-surface-variant dark:border-sky-900/50 dark:bg-dark-surface dark:text-dark-on-surface-variant">
                        Tidak ada barang ditemukan
                    </p>
                </section>

                <div v-if="items.last_page > 1" class="flex items-center justify-between">
                    <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">
                        Halaman {{ items.current_page }} dari {{ items.last_page }}
                    </p>
                    <div class="flex gap-sm">
                        <button
                            type="button"
                            :disabled="items.current_page === 1"
                            class="inline-flex h-9 items-center gap-xs rounded border border-sky-200 bg-light-surface px-lg font-label text-label-sm text-sky-700 hover:bg-sky-50 disabled:opacity-50 dark:border-sky-800 dark:bg-dark-surface dark:text-sky-400"
                            @click="router.get(route('items.index'), { page: items.current_page - 1, search, category_id: categoryId }, { preserveState: true, preserveScroll: true })"
                        >
                            <ArrowLeft class="h-4 w-4" /> Sebelumnya
                        </button>
                        <button
                            type="button"
                            :disabled="items.current_page === items.last_page"
                            class="inline-flex h-9 items-center gap-xs rounded border border-sky-200 bg-light-surface px-lg font-label text-label-sm text-sky-700 hover:bg-sky-50 disabled:opacity-50 dark:border-sky-800 dark:bg-dark-surface dark:text-sky-400"
                            @click="router.get(route('items.index'), { page: items.current_page + 1, search, category_id: categoryId }, { preserveState: true, preserveScroll: true })"
                        >
                            Selanjutnya <ArrowRight class="h-4 w-4" />
                        </button>
                    </div>
                </div>
            </main>

            <ItemCreateModal
                v-if="showCreateModal"
                :categories="categories"
                :units="units"
                :next-code="nextCode"
                :item="editItem"
                @close="closeModal"
            />

            <div v-if="showItem" class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-dark-background/50 p-md sm:p-xl" @click.self="closeShow">
                <section role="dialog" aria-modal="true" aria-label="Detail Barang" class="my-auto w-full max-w-2xl rounded-lg border border-sky-100 bg-light-surface p-xl shadow-lg dark:border-sky-900/50 dark:bg-dark-surface">
                    <div class="mb-lg flex items-start justify-between gap-md border-b border-sky-100 pb-md dark:border-dark-outline-variant">
                        <div>
                            <p class="font-label text-label-sm uppercase tracking-[0.08em] text-sky-700 dark:text-sky-400">{{ showItem.code ?? '-' }}{{ showItem.year ? ' · ' + showItem.year : '' }}</p>
                            <h2 class="font-headline text-headline-sm text-light-on-surface dark:text-dark-on-surface">{{ showItem.name }}</h2>
                            <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">{{ showItem.category?.name ?? '-' }}</p>
                        </div>
                        <button type="button" aria-label="Tutup" class="inline-flex h-9 w-9 items-center justify-center rounded border border-sky-200 text-sky-700 hover:bg-sky-50 dark:border-sky-800 dark:text-sky-400" @click="closeShow"><X class="h-5 w-5" /></button>
                    </div>
                    <div class="grid gap-lg md:grid-cols-2">
                        <dl class="grid grid-cols-2 gap-md">
                            <div class="rounded-md bg-sky-50/70 p-md dark:bg-dark-surface-container"><dt class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Stok</dt><dd class="mt-xs font-label text-label-lg tabular-nums text-light-on-surface dark:text-dark-on-surface">{{ showItem.quantity }} {{ showItem.unit ?? 'unit' }}</dd></div>
                            <div class="rounded-md bg-sky-50/70 p-md dark:bg-dark-surface-container"><dt class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Kondisi</dt><dd class="mt-xs font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">{{ showItem.condition ?? '-' }}</dd></div>
                            <div class="col-span-2 rounded-md bg-sky-50/70 p-md dark:bg-dark-surface-container"><dt class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Lokasi</dt><dd class="mt-xs font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">{{ showItem.location ?? '-' }}</dd></div>
                            <div class="col-span-2 rounded-md bg-sky-50/70 p-md dark:bg-dark-surface-container"><dt class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Deskripsi</dt><dd class="mt-xs font-body text-body-md text-light-on-surface dark:text-dark-on-surface">{{ showItem.description ?? '-' }}</dd></div>
                        </dl>
                        <div class="rounded-md border border-sky-100 bg-sky-50/40 p-md dark:border-dark-outline-variant dark:bg-dark-surface-container">
                            <img v-if="showItem.photo_path" :src="`/storage/${showItem.photo_path}`" :alt="showItem.name" class="max-h-64 w-full rounded-md object-contain" />
                            <div v-else class="flex h-48 items-center justify-center font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Tidak ada foto</div>
                        </div>
                    </div>
                    <div class="mt-lg flex justify-end gap-sm">
                        <button type="button" class="inline-flex h-10 items-center justify-center rounded border border-sky-200 bg-light-surface px-lg font-label text-label-lg text-sky-700 hover:bg-sky-50 dark:border-sky-800 dark:text-sky-400" @click="closeShow">Tutup</button>
                        <button type="button" class="inline-flex h-10 items-center justify-center rounded bg-light-primary px-lg font-label text-label-lg text-light-on-primary hover:bg-sky-800 dark:bg-dark-primary dark:text-dark-on-primary" @click="openEdit(showItem!)">Edit Barang</button>
                    </div>
                </section>
            </div>

            <div v-if="qrItem" class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-dark-background/50 p-md sm:p-xl" @click.self="qrItem = null">
                <section role="dialog" aria-modal="true" aria-label="Stiker QR Barang" class="my-auto w-full max-w-sm rounded-lg border border-sky-100 bg-light-surface p-xl shadow-lg dark:border-sky-900/50 dark:bg-dark-surface">
                    <div class="mb-lg flex items-center justify-between gap-md">
                        <div>
                            <h2 class="font-headline text-headline-sm text-light-on-surface dark:text-dark-on-surface">Stiker QR Barang</h2>
                            <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">{{ qrItem.name }}</p>
                        </div>
                        <button type="button" aria-label="Tutup" class="inline-flex h-9 w-9 items-center justify-center rounded border border-sky-200 text-sky-700 hover:bg-sky-50 dark:border-sky-800 dark:text-sky-400" @click="qrItem = null">
                            <X class="h-5 w-5" />
                        </button>
                    </div>
                    <BarcodeSticker
                        :code="qrItem.code ?? ''"
                        :year="qrItem.year ?? currentYear"
                        :name="qrItem.name"
                        :category="qrItem.category?.name ?? ''"
                        :location="qrItem.location ?? ''"
                        :url="qrUrl(qrItem)"
                    />
                </section>
            </div>
        </div>
    </AppLayout>
</template>
