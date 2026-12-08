<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem, type Item } from '@/types';
import { Head, Link, router } from '@inertiajs/vue3';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { format } from 'date-fns';

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Inventaris', href: '/items' },
    { title: 'Detail Barang', href: '#' },
];

const props = defineProps<{
    item: Item;
}>();

const formatDate = (date: string) => format(new Date(date), 'dd MMM yyyy HH:mm');

const deleteItem = () => {
    if (confirm(`Yakin ingin menghapus "${props.item.name}"?`)) {
        router.delete(route('items.destroy', props.item.id), {
            onSuccess: () => {
                router.visit(route('items.index'));
            },
        });
    }
};
</script>

<template>
    <Head :title="item.name" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 p-4">
            <div class="max-w-3xl">
                <!-- Header -->
                <div class="mb-6 flex items-start justify-between">
                    <div>
                        <h1 class="text-2xl font-bold">{{ item.name }}</h1>
                        <p class="text-muted-foreground">{{ item.category?.name }}</p>
                    </div>
                    <div class="flex gap-2">
                        <Button variant="outline" as-child>
                            <Link :href="route('items.edit', item.id)">Edit</Link>
                        </Button>
                        <Button variant="destructive" @click="deleteItem">Hapus</Button>
                    </div>
                </div>

                <!-- Main Info -->
                <div class="grid gap-4 md:grid-cols-2">
                    <Card>
                        <CardHeader>
                            <CardTitle>Informasi Barang</CardTitle>
                        </CardHeader>
                        <CardContent class="space-y-4">
                            <div>
                                <div class="text-sm font-medium text-muted-foreground">Nama</div>
                                <div class="text-lg">{{ item.name }}</div>
                            </div>
                            <div>
                                <div class="text-sm font-medium text-muted-foreground">Kategori</div>
                                <div class="text-lg">{{ item.category?.name }}</div>
                            </div>
                            <div>
                                <div class="text-sm font-medium text-muted-foreground">Jumlah</div>
                                <div class="text-2xl font-bold">{{ item.quantity }}</div>
                            </div>
                            <div>
                                <div class="text-sm font-medium text-muted-foreground">Kondisi</div>
                                <div class="text-lg">{{ item.condition ?? '-' }}</div>
                            </div>
                            <div>
                                <div class="text-sm font-medium text-muted-foreground">Lokasi</div>
                                <div class="text-lg">{{ item.location ?? '-' }}</div>
                            </div>
                            <div v-if="item.description">
                                <div class="text-sm font-medium text-muted-foreground">Deskripsi</div>
                                <div class="text-lg">{{ item.description }}</div>
                            </div>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader>
                            <CardTitle>Photo</CardTitle>
                        </CardHeader>
                        <CardContent>
                            <img
                                v-if="item.photo_path"
                                :src="`/storage/${item.photo_path}`"
                                :alt="item.name"
                                class="w-full rounded-lg object-cover"
                            />
                            <div v-else class="flex h-48 items-center justify-center rounded-lg bg-muted">
                                <span class="text-muted-foreground">Tidak ada foto</span>
                            </div>
                        </CardContent>
                    </Card>
                </div>

                <!-- Meta -->
                <Card class="mt-4">
                    <CardHeader>
                        <CardTitle>Metadata</CardTitle>
                    </CardHeader>
                    <CardContent class="grid gap-4 md:grid-cols-2">
                        <div>
                            <div class="text-sm font-medium text-muted-foreground">Ditambahkan oleh</div>
                            <div>{{ item.user?.name ?? '-' }}</div>
                        </div>
                        <div>
                            <div class="text-sm font-medium text-muted-foreground">Tanggal Ditambahkan</div>
                            <div>{{ formatDate(item.created_at) }}</div>
                        </div>
                        <div>
                            <div class="text-sm font-medium text-muted-foreground">Terakhir Diperbarui</div>
                            <div>{{ formatDate(item.updated_at) }}</div>
                        </div>
                    </CardContent>
                </Card>

                <!-- History -->
                <Card v-if="item.histories && item.histories.length > 0" class="mt-4">
                    <CardHeader>
                        <CardTitle>Riwayat Perubahan</CardTitle>
                        <CardDescription>Catatan perubahan barang</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div class="space-y-3">
                            <div
                                v-for="history in item.histories"
                                :key="history.id"
                                class="rounded-lg border p-3"
                            >
                                <div class="flex items-center justify-between">
                                    <span class="font-medium capitalize">{{ history.field }}</span>
                                    <span class="text-sm text-muted-foreground">{{ formatDate(history.created_at) }}</span>
                                </div>
                                <div class="mt-1 text-sm">
                                    <span class="text-muted-foreground">Oleh:</span> {{ history.user?.name ?? '-' }}
                                </div>
                                <div v-if="history.old_value || history.new_value" class="mt-1 text-sm">
                                    <span v-if="history.old_value">
                                        <span class="text-muted-foreground">Dari:</span>
                                        <span class="text-red-600">{{ history.old_value }}</span>
                                    </span>
                                    <span v-if="history.old_value && history.new_value"> → </span>
                                    <span v-if="history.new_value">
                                        <span class="text-muted-foreground">Ke:</span>
                                        <span class="text-green-600">{{ history.new_value }}</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </CardContent>
                </Card>
            </div>
        </div>
    </AppLayout>
</template>
