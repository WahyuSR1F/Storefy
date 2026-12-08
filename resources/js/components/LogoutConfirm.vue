<script setup lang="ts">
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { router } from '@inertiajs/vue3';
import { ref } from 'vue';

const open = ref(false);

const openModal = () => {
    open.value = true;
};

const confirm = () => {
    open.value = false;
    router.post(route('logout'));
};

defineExpose({ open: openModal });
</script>

<template>
    <div class="inline-flex">
        <slot :open="openModal" />
    </div>

    <Dialog v-model:open="open">
        <DialogContent class="sm:max-w-md">
            <DialogHeader>
                <DialogTitle>Konfirmasi Keluar</DialogTitle>
                <DialogDescription>Yakin ingin keluar dari akun?</DialogDescription>
            </DialogHeader>
            <DialogFooter class="gap-2 sm:gap-0">
                <button
                    type="button"
                    class="inline-flex h-9 items-center justify-center rounded border border-sky-200 bg-light-surface px-md font-label text-label-lg text-sky-700 hover:bg-sky-50 dark:border-sky-800 dark:bg-dark-surface dark:text-sky-400 dark:hover:bg-dark-surface-container"
                    @click="open = false"
                >
                    Batal
                </button>
                <button
                    type="button"
                    class="inline-flex h-9 items-center justify-center rounded bg-light-primary px-md font-label text-label-lg text-light-on-primary hover:bg-sky-800 dark:bg-dark-primary dark:text-dark-on-primary"
                    @click="confirm"
                >
                    Keluar
                </button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
