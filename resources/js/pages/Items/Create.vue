<script setup lang="ts">
import ItemCreateModal from '@/components/ItemCreateModal.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem, type Category } from '@/types';
import { Head, router } from '@inertiajs/vue3';

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Inventaris', href: '/items' },
    { title: 'Tambah Barang', href: '/items/create' },
];

defineProps<{
    categories: Category[];
    units?: { id: number; name: string }[];
    nextCode: string;
}>();

const close = () => {
    router.visit(route('items.index'));
};
</script>

<template>
    <Head title="Tambah Barang" />

    <AppLayout :breadcrumbs="breadcrumbs" :hide-header="true">
        <ItemCreateModal :categories="categories" :units="units" :next-code="nextCode" @close="close" />
    </AppLayout>
</template>
