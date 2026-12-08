<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
import { Pencil, Plus, Ruler, Trash2, X } from 'lucide-vue-next';
import { ref } from 'vue';

interface UnitRow {
    id: number;
    name: string;
}

defineProps<{
    units: UnitRow[];
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Satuan', href: '/units' },
];

const page = usePage();
const flash = () => page.props.flash as { success?: string; error?: string };
const role = () => (page.props.auth as any)?.user?.role as string | undefined;
const canManage = () => role() === 'admin' || role() === 'petugas';

const createForm = useForm({ name: '' });
const editId = ref<number | null>(null);
const editForm = useForm({ name: '' });

const startEdit = (u: UnitRow) => {
    editId.value = u.id;
    editForm.name = u.name;
    editForm.clearErrors();
};

const cancelEdit = () => {
    editId.value = null;
    editForm.reset();
    editForm.clearErrors();
};

const submitCreate = () => {
    createForm.post(route('units.store'), {
        preserveScroll: true,
        onSuccess: () => createForm.reset(),
    });
};

const submitEdit = (id: number) => {
    editForm.put(route('units.update', id), {
        preserveScroll: true,
        onSuccess: () => cancelEdit(),
    });
};

const remove = (u: UnitRow) => {
    if (!confirm(`Hapus satuan "${u.name}"?`)) return;
    router.delete(route('units.destroy', u.id), { preserveScroll: true });
};
</script>

<template>
    <Head title="Satuan" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex min-h-full flex-1 flex-col bg-light-background font-body dark:bg-dark-background">
            <header class="sticky top-0 z-10 flex flex-col gap-md border-b border-sky-100 bg-light-surface/90 px-lg py-lg backdrop-blur dark:border-dark-outline-variant dark:bg-dark-surface/90 sm:flex-row sm:items-center sm:justify-between sm:px-xl">
                <div>
                    <p class="font-label text-label-sm uppercase tracking-[0.08em] text-sky-700 dark:text-sky-400">Master Data</p>
                    <h1 class="font-headline text-headline-sm text-light-on-surface dark:text-dark-on-surface sm:text-headline-md">Satuan</h1>
                </div>
            </header>

            <main class="flex flex-col gap-xl p-xl">
                <div v-if="flash().success" class="rounded border border-sky-200 bg-sky-50 px-lg py-md font-body text-body-md text-sky-800 dark:border-sky-800 dark:bg-sky-950/40 dark:text-sky-300" role="status">
                    {{ flash().success }}
                </div>
                <div v-if="flash().error" class="rounded border border-red-200 bg-red-50 px-lg py-md font-body text-body-md text-red-700 dark:border-red-900 dark:bg-red-950/40 dark:text-red-300" role="alert">
                    {{ flash().error }}
                </div>

                <section v-if="canManage()" class="rounded-lg border border-sky-100 bg-light-surface p-xl shadow-lg shadow-sky-600/5 dark:border-sky-900/50 dark:bg-dark-surface">
                    <h2 class="mb-md font-headline text-headline-sm text-light-on-surface dark:text-dark-on-surface">Tambah Satuan</h2>
                    <form class="flex flex-col gap-sm sm:flex-row sm:items-end" @submit.prevent="submitCreate">
                        <label class="flex flex-1 flex-col gap-xs">
                            <span class="font-label text-label-md text-light-on-surface dark:text-dark-on-surface">Nama Satuan</span>
                            <input v-model="createForm.name" type="text" required maxlength="50" placeholder="Contoh: unit, pak, pcs"
                                class="h-11 rounded border border-light-outline-variant bg-light-surface-container-low px-md font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-sky-600 focus:outline-none focus:ring-2 focus:ring-sky-600/20 dark:border-dark-outline-variant dark:bg-dark-surface-container dark:text-dark-on-surface" />
                            <span v-if="createForm.errors.name" class="font-label text-label-sm text-red-600">{{ createForm.errors.name }}</span>
                        </label>
                        <button type="submit" :disabled="createForm.processing"
                            class="inline-flex h-11 items-center justify-center gap-sm rounded bg-light-primary px-lg font-label text-label-lg text-light-on-primary shadow-md shadow-sky-600/30 hover:bg-sky-800 disabled:opacity-60 dark:bg-dark-primary dark:text-dark-on-primary">
                            <Plus class="h-[18px] w-[18px]" />
                            Tambah
                        </button>
                    </form>
                </section>

                <section class="overflow-hidden rounded-lg border border-sky-100 bg-light-surface shadow-lg shadow-sky-600/5 dark:border-sky-900/50 dark:bg-dark-surface">
                    <div class="border-b border-sky-100 px-xl py-lg dark:border-dark-outline-variant">
                        <div class="flex items-center gap-md">
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded bg-sky-100 text-sky-700 dark:bg-sky-900/40 dark:text-sky-400"><Ruler class="h-5 w-5" /></span>
                            <div>
                                <h2 class="font-headline text-headline-sm text-light-on-surface dark:text-dark-on-surface">Daftar Satuan</h2>
                                <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Total {{ units.length }} satuan</p>
                            </div>
                        </div>
                    </div>
                    <div class="hidden overflow-x-auto md:block">
                        <table class="min-w-full border-collapse">
                            <thead>
                                <tr class="border-b border-sky-100 bg-sky-50/60 dark:border-dark-outline-variant dark:bg-dark-surface-container">
                                    <th class="px-xl py-md text-left font-label text-label-md uppercase tracking-wide text-light-on-surface-variant dark:text-dark-on-surface-variant">Nama</th>
                                    <th v-if="canManage()" class="px-xl py-md text-right font-label text-label-md uppercase tracking-wide text-light-on-surface-variant dark:text-dark-on-surface-variant">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="u in units" :key="u.id" class="border-b border-sky-100/70 last:border-b-0 hover:bg-sky-50/50 dark:border-dark-outline-variant/50 dark:hover:bg-dark-surface-container/60">
                                    <td class="px-xl py-md font-body text-body-md text-light-on-surface dark:text-dark-on-surface">
                                        <template v-if="editId === u.id">
                                            <input v-model="editForm.name" type="text" maxlength="50"
                                                class="h-10 w-full max-w-xs rounded border border-light-outline-variant bg-light-surface-container-low px-md font-body text-body-md focus:border-sky-600 focus:outline-none focus:ring-2 focus:ring-sky-600/20 dark:border-dark-outline-variant dark:bg-dark-surface-container dark:text-dark-on-surface" />
                                            <span v-if="editForm.errors.name" class="mt-xs block font-label text-label-sm text-red-600">{{ editForm.errors.name }}</span>
                                        </template>
                                        <template v-else>{{ u.name }}</template>
                                    </td>
                                    <td v-if="canManage()" class="px-xl py-md">
                                        <div class="flex justify-end gap-sm">
                                            <template v-if="editId === u.id">
                                                <button type="button" class="inline-flex h-9 items-center rounded bg-light-primary px-md font-label text-label-sm text-light-on-primary hover:bg-sky-800 dark:bg-dark-primary dark:text-dark-on-primary" :disabled="editForm.processing" @click="submitEdit(u.id)">Simpan</button>
                                                <button type="button" aria-label="Batal" class="inline-flex h-9 w-9 items-center justify-center rounded border border-sky-200 text-sky-700 hover:bg-sky-50 dark:border-sky-800 dark:text-sky-400" @click="cancelEdit"><X class="h-4 w-4" /></button>
                                            </template>
                                            <template v-else>
                                                <button type="button" aria-label="Edit satuan" class="inline-flex h-9 w-9 items-center justify-center rounded border border-sky-200 text-sky-700 hover:bg-sky-50 dark:border-sky-800 dark:text-sky-400" @click="startEdit(u)"><Pencil class="h-4 w-4" /></button>
                                                <button type="button" aria-label="Hapus satuan" class="inline-flex h-9 w-9 items-center justify-center rounded border border-red-200 text-red-600 hover:bg-red-50 dark:border-red-900 dark:text-red-400" @click="remove(u)"><Trash2 class="h-4 w-4" /></button>
                                            </template>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-if="units.length === 0">
                                    <td :colspan="canManage() ? 2 : 1" class="px-xl py-2xl text-center font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Belum ada satuan.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Mobile cards -->
                    <div class="flex flex-col gap-md p-lg md:hidden">
                        <article
                            v-for="u in units"
                            :key="`m-${u.id}`"
                            class="rounded-lg border border-sky-100 bg-light-surface p-md shadow-sm dark:border-dark-outline-variant dark:bg-dark-surface"
                        >
                            <div class="flex items-start justify-between gap-sm">
                                <div class="min-w-0 flex-1">
                                    <template v-if="editId === u.id">
                                        <input v-model="editForm.name" type="text" maxlength="50"
                                            class="h-10 w-full rounded border border-light-outline-variant bg-light-surface-container-low px-md font-body text-body-md focus:border-sky-600 focus:outline-none focus:ring-2 focus:ring-sky-600/20 dark:border-dark-outline-variant dark:bg-dark-surface-container dark:text-dark-on-surface" />
                                        <span v-if="editForm.errors.name" class="mt-xs block font-label text-label-sm text-red-600">{{ editForm.errors.name }}</span>
                                    </template>
                                    <template v-else>
                                        <h3 class="font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">{{ u.name }}</h3>
                                    </template>
                                </div>
                                <div v-if="canManage()" class="flex shrink-0 gap-xs">
                                    <template v-if="editId === u.id">
                                        <button type="button" class="inline-flex h-9 items-center rounded bg-light-primary px-md font-label text-label-sm text-light-on-primary hover:bg-sky-800 dark:bg-dark-primary dark:text-dark-on-primary" :disabled="editForm.processing" @click="submitEdit(u.id)">Simpan</button>
                                        <button type="button" aria-label="Batal" class="inline-flex h-9 w-9 items-center justify-center rounded border border-sky-200 text-sky-700 hover:bg-sky-50 dark:border-sky-800 dark:text-sky-400" @click="cancelEdit"><X class="h-4 w-4" /></button>
                                    </template>
                                    <template v-else>
                                        <button type="button" aria-label="Edit satuan" class="inline-flex h-9 w-9 items-center justify-center rounded border border-sky-200 text-sky-700 hover:bg-sky-50 dark:border-sky-800 dark:text-sky-400" @click="startEdit(u)"><Pencil class="h-4 w-4" /></button>
                                        <button type="button" aria-label="Hapus satuan" class="inline-flex h-9 w-9 items-center justify-center rounded border border-red-200 text-red-600 hover:bg-red-50 dark:border-red-900 dark:text-red-400" @click="remove(u)"><Trash2 class="h-4 w-4" /></button>
                                    </template>
                                </div>
                            </div>
                        </article>
                        <p v-if="units.length === 0" class="rounded-lg border border-sky-100 bg-light-surface px-lg py-xl text-center font-body text-body-md text-light-on-surface-variant dark:border-sky-900/50 dark:bg-dark-surface dark:text-dark-on-surface-variant">
                            Belum ada satuan.
                        </p>
                    </div>
                </section>
            </main>
        </div>
    </AppLayout>
</template>
