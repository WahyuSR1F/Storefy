<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem, type Backup } from '@/types';
import { Head, router } from '@inertiajs/vue3';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { format } from 'date-fns';
import { ref } from 'vue';

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Backup', href: '/backup' },
];

const props = defineProps<{
    backups: Backup[];
}>();

const isCreating = ref(false);
const restoreTarget = ref<string | null>(null);

const createBackup = () => {
    isCreating.value = true;
    router.post(route('backup.store'), {}, {
        onFinish: () => {
            isCreating.value = false;
        },
    });
};

const downloadBackup = (filename: string) => {
    window.location.href = route('backup.download', filename);
};

const confirmRestore = (filename: string) => {
    restoreTarget.value = filename;
};

const restoreBackup = () => {
    if (!restoreTarget.value) return;

    router.post(route('backup.restore', restoreTarget.value), {
        confirmation: true,
    }, {
        onFinish: () => {
            restoreTarget.value = null;
        },
    });
};

const deleteBackup = (filename: string) => {
    if (confirm(`Yakin ingin menghapus backup "${filename}"?`)) {
        router.delete(route('backup.destroy', filename));
    }
};

const formatSize = (bytes: number) => {
    if (bytes < 1024) return bytes + ' B';
    if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
    return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
};
</script>

<template>
    <Head title="Backup" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 p-4">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <div>
                        <h1 class="text-2xl font-bold">Backup Database</h1>
                        <p class="text-muted-foreground">Kelola backup database aplikasi</p>
                    </div>
                </div>
                <Button @click="createBackup" :disabled="isCreating">
                    {{ isCreating ? 'Membuat Backup...' : '+ Buat Backup' }}
                </Button>
            </div>

            <!-- Success/Error Messages -->
            <div
                v-if="$page.props.flash?.success"
                class="rounded-md bg-green-50 p-4 text-green-800"
            >
                {{ $page.props.flash.success }}
            </div>
            <div
                v-if="$page.props.flash?.error"
                class="rounded-md bg-red-50 p-4 text-red-800"
            >
                {{ $page.props.flash.error }}
            </div>

            <!-- Restore Confirmation Dialog -->
            <div
                v-if="restoreTarget"
                class="fixed inset-0 z-50 flex items-center justify-center bg-black/50"
            >
                <Card class="w-full max-w-md">
                    <CardHeader>
                        <CardTitle>Konfirmasi Restore</CardTitle>
                        <CardDescription>
                            Anda akan restore database dari backup "{{ restoreTarget }}".
                            <br />
                            <strong class="text-red-600">Semua data saat ini akan tergantikan!</strong>
                        </CardDescription>
                    </CardHeader>
                    <CardContent class="flex justify-end gap-4">
                        <Button variant="outline" @click="restoreTarget = null">Batal</Button>
                        <Button variant="destructive" @click="restoreBackup">Ya, Restore</Button>
                    </CardContent>
                </Card>
            </div>

            <!-- Backups List -->
            <Card>
                <CardHeader>
                    <CardTitle>Daftar Backup</CardTitle>
                    <CardDescription>{{ backups.length }} backup tersedia</CardDescription>
                </CardHeader>
                <CardContent>
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b">
                                <th class="py-2 text-left font-medium">Filename</th>
                                <th class="py-2 text-left font-medium">Ukuran</th>
                                <th class="py-2 text-left font-medium">Tanggal</th>
                                <th class="py-2 text-right font-medium">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="backup in backups" :key="backup.filename" class="border-b hover:bg-muted/50">
                                <td class="py-3 font-mono">{{ backup.filename }}</td>
                                <td class="py-3">{{ formatSize(backup.size) }}</td>
                                <td class="py-3">{{ format(new Date(backup.created_at * 1000), 'dd MMM yyyy HH:mm') }}</td>
                                <td class="py-3 text-right">
                                    <div class="flex justify-end gap-2">
                                        <Button variant="outline" size="sm" @click="downloadBackup(backup.filename)">
                                            Download
                                        </Button>
                                        <Button variant="outline" size="sm" @click="confirmRestore(backup.filename)">
                                            Restore
                                        </Button>
                                        <Button variant="destructive" size="sm" @click="deleteBackup(backup.filename)">
                                            Hapus
                                        </Button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="backups.length === 0">
                                <td colspan="4" class="py-8 text-center text-muted-foreground">
                                    Belum ada backup. Klik "Buat Backup" untuk memulai.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
