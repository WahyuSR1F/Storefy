<script setup lang="ts">
import BarcodeSticker from '@/components/BarcodeSticker.vue';
import InputError from '@/components/InputError.vue';
import { type Category, type Item } from '@/types';
import { useForm } from '@inertiajs/vue3';
import { Camera, X } from 'lucide-vue-next';
import { computed, nextTick, onUnmounted, ref } from 'vue';

const props = defineProps<{
    categories: Category[];
    units?: { id: number; name: string }[];
    nextCode: string;
    item?: Item | null;
}>();

const emit = defineEmits<{
    close: [];
}>();

const currentYear = new Date().getFullYear();
const isEdit = computed(() => !!props.item);

const form = useForm({
    _method: props.item ? 'put' : undefined as string | undefined,
    name: props.item?.name ?? '',
    code: props.item?.code ?? props.nextCode,
    year: props.item?.year ?? currentYear,
    category_id: (props.item?.category_id ?? '') as number | string,
    quantity: props.item?.quantity ?? 1,
    unit: props.item?.unit ?? 'unit',
    condition: props.item?.condition ?? 'Baik',
    location: props.item?.location ?? '',
    description: props.item?.description ?? '',
    photo: null as File | null,
});

const photoPreview = ref<string | null>(props.item?.photo_path ? `/storage/${props.item.photo_path}` : null);
const photoStatus = ref(props.item?.photo_path ? 'Foto saat ini tersimpan. Unggah baru untuk mengganti.' : 'Ambil foto langsung atau unggah dari perangkat.');


const showCamera = ref(false);
const cameraError = ref('');
const videoRef = ref<HTMLVideoElement | null>(null);
const facingMode = ref<'environment' | 'user'>('environment');
let cameraStream: MediaStream | null = null;

const stopCamera = () => {
    cameraStream?.getTracks().forEach((track) => track.stop());
    cameraStream = null;
    showCamera.value = false;
};

const startCamera = async (mode: 'environment' | 'user' = facingMode.value) => {
    cameraError.value = '';

    if (!navigator.mediaDevices?.getUserMedia) {
        (document.getElementById('item-camera-input') as HTMLInputElement | null)?.click();
        return;
    }

    try {
        const stream = await navigator.mediaDevices.getUserMedia({
            video: { facingMode: mode },
            audio: false,
        });
        cameraStream?.getTracks().forEach((track) => track.stop());
        cameraStream = stream;
        facingMode.value = mode;
        showCamera.value = true;
        await nextTick();
        if (videoRef.value) {
            videoRef.value.srcObject = stream;
            await videoRef.value.play().catch(() => undefined);
        }
    } catch {
        cameraError.value = 'Kamera tidak dapat diakses. Izinkan akses kamera atau gunakan Upload Foto.';
    }
};

const openCamera = async () => {
    await startCamera('environment');
};

const toggleCamera = async () => {
    const nextMode = facingMode.value === 'environment' ? 'user' : 'environment';
    await startCamera(nextMode);
};

const capturePhoto = () => {
    const video = videoRef.value;
    if (!video || !video.videoWidth) return;

    const canvas = document.createElement('canvas');
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    canvas.getContext('2d')?.drawImage(video, 0, 0, canvas.width, canvas.height);

    canvas.toBlob((blob) => {
        if (!blob) return;
        const file = new File([blob], `foto-barang-${Date.now()}.jpg`, { type: 'image/jpeg' });
        form.photo = file;
        if (photoPreview.value) URL.revokeObjectURL(photoPreview.value);
        photoPreview.value = URL.createObjectURL(file);
        photoStatus.value = `Foto diambil dari kamera: ${file.name}`;
        stopCamera();
    }, 'image/jpeg', 0.85);
};

onUnmounted(stopCamera);

const stickerData = computed(() => ({
    code: form.code || props.nextCode,
    year: form.year || currentYear,
    name: form.name,
    category: props.categories.find((cat) => cat.id === Number(form.category_id))?.name ?? '',
    location: form.location,
    url: `${window.location.origin}${route('items.index', {}, false)}?search=${encodeURIComponent(form.code || props.nextCode)}`,
}));

const handlePhotoChange = (e: Event) => {
    const input = e.target as HTMLInputElement;
    const file = input.files?.[0];
    if (!file) return;
    form.photo = file;
    if (photoPreview.value) URL.revokeObjectURL(photoPreview.value);
    photoPreview.value = URL.createObjectURL(file);
    photoStatus.value = `Foto dipilih: ${file.name}`;
};

const removePhoto = () => {
    form.photo = null;
    photoPreview.value = null;
    photoStatus.value = 'Ambil foto langsung atau unggah dari perangkat.';
    const cameraInput = document.getElementById('item-camera-input') as HTMLInputElement | null;
    const uploadInput = document.getElementById('item-upload-input') as HTMLInputElement | null;
    if (cameraInput) cameraInput.value = '';
    if (uploadInput) uploadInput.value = '';
};

const submit = () => {
    const url = props.item ? route('items.update', props.item.id) : route('items.store');
    form.post(url, {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => emit('close'),
    });
};
</script>

<template>
    <div class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-dark-background/50 p-md sm:p-xl" @click.self="emit('close')">
        <section
            role="dialog"
            aria-modal="true"
            aria-labelledby="modal-title"
            class="relative my-auto max-h-[90vh] w-full max-w-5xl overflow-y-auto rounded-lg border border-sky-100 bg-light-surface p-xl shadow-lg shadow-sky-600/5 dark:border-sky-900/50 dark:bg-dark-surface"
        >
            <header class="mb-lg flex items-center justify-between gap-md border-b border-sky-100 pb-md dark:border-dark-outline-variant">
                <div class="flex items-center gap-md">
                    <div>
                        <h1 id="modal-title" class="font-headline text-headline-sm text-light-on-surface dark:text-dark-on-surface">
                            {{ isEdit ? 'Edit Barang' : 'Tambah Barang Baru' }}
                        </h1>
                        <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">
                            Lengkapi data barang, foto via kamera atau upload, lalu unduh stiker barcode.
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-sm">
                    <button
                        type="button"
                        aria-label="Tutup modal"
                        class="inline-flex h-9 w-9 items-center justify-center rounded border border-sky-200 bg-light-surface text-light-on-surface-variant hover:bg-sky-50 hover:text-sky-700 dark:border-sky-800 dark:bg-dark-surface dark:text-dark-on-surface-variant"
                        @click="emit('close')"
                    >
                        <X class="h-5 w-5" />
                    </button>
                </div>
            </header>

            <div class="grid grid-cols-1 gap-xl items-start lg:grid-cols-12">
                <!-- Left: Form CRUD Barang -->
                <form @submit.prevent="submit" class="col-span-1 flex flex-col gap-lg lg:col-span-7">
                    <!-- Foto Barang: Kamera & Upload -->
                    <div class="grid gap-sm">
                        <span class="font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">Foto Barang</span>
                        <div class="flex flex-col items-stretch gap-md rounded-md border border-dashed border-sky-200 bg-sky-50/50 p-md dark:border-sky-800 dark:bg-dark-surface-container sm:flex-row sm:items-center sm:gap-lg">
                            <div class="flex aspect-square w-full shrink-0 items-center justify-center overflow-hidden rounded-md border border-sky-200 bg-light-surface text-sky-700 dark:border-sky-800 dark:bg-dark-surface dark:text-sky-400 sm:aspect-auto sm:h-20 sm:w-20">
                                <img v-if="photoPreview" :src="photoPreview" alt="Preview foto barang" class="h-full w-full object-cover" />
                                <svg v-else class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                    <path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3Z" />
                                    <circle cx="12" cy="13" r="3.5" />
                                </svg>
                            </div>
                            <div class="flex flex-col gap-sm">
                                <p class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">{{ photoStatus }}</p>
                                <div class="flex flex-wrap items-center gap-sm">
                                    <button
                                        type="button"
                                        @click="openCamera"
                                        class="inline-flex h-9 cursor-pointer items-center justify-center gap-xs rounded bg-light-primary px-md font-label text-label-sm text-light-on-primary shadow-md shadow-sky-600/30 hover:bg-sky-800"
                                    >
                                        <Camera class="h-4 w-4" />
                                        Gunakan Kamera
                                    </button>
                                    <label
                                        for="item-upload-input"
                                        class="inline-flex h-9 cursor-pointer items-center justify-center gap-xs rounded border border-sky-200 bg-light-surface px-md font-label text-label-sm text-sky-700 hover:bg-sky-50 dark:border-sky-800 dark:bg-dark-surface dark:text-sky-400"
                                    >
                                        Upload Foto
                                    </label>
                                    <button
                                        v-if="form.photo"
                                        type="button"
                                        @click="removePhoto"
                                        class="font-label text-label-sm text-red-600 hover:underline dark:text-red-400"
                                    >
                                        Hapus
                                    </button>
                                    <input
                                        id="item-camera-input"
                                        type="file"
                                        accept="image/*"
                                        capture="environment"
                                        class="sr-only"
                                        @change="handlePhotoChange"
                                    />
                                    <input
                                        id="item-upload-input"
                                        type="file"
                                        accept="image/jpeg,image/png,image/webp"
                                        class="sr-only"
                                        @change="handlePhotoChange"
                                    />
                                </div>
                                <InputError :message="form.errors.photo" />
                                <p v-if="cameraError" class="font-label text-label-sm text-red-600 dark:text-red-400">{{ cameraError }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Grid Inputs -->
                    <div class="grid grid-cols-1 gap-md sm:grid-cols-2">
                        <label class="grid gap-xs">
                            <span class="font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">Kode Barang</span>
                            <input
                                v-model="form.code"
                                type="text"
                                required
                                class="h-10 w-full rounded border border-sky-200 bg-light-surface px-md font-body text-body-md text-light-on-surface tabular-nums focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500/30 dark:border-sky-800 dark:bg-dark-surface dark:text-dark-on-surface"
                            />
                            <InputError :message="form.errors.code" />
                        </label>

                        <label class="grid gap-xs">
                            <span class="font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">Tahun Pendataan</span>
                            <input
                                v-model.number="form.year"
                                type="number"
                                :min="2020"
                                :max="2035"
                                required
                                class="h-10 w-full rounded border border-sky-200 bg-light-surface px-md font-body text-body-md text-light-on-surface tabular-nums focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500/30 dark:border-sky-800 dark:bg-dark-surface dark:text-dark-on-surface"
                            />
                            <InputError :message="form.errors.year" />
                        </label>

                        <label class="grid gap-xs sm:col-span-2">
                            <span class="font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">Nama Barang</span>
                            <input
                                v-model="form.name"
                                type="text"
                                required
                                placeholder="Masukkan nama barang"
                                class="h-10 w-full rounded border border-sky-200 bg-light-surface px-md font-body text-body-md text-light-on-surface focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500/30 dark:border-sky-800 dark:bg-dark-surface dark:text-dark-on-surface"
                            />
                            <InputError :message="form.errors.name" />
                        </label>

                        <label class="grid gap-xs">
                            <span class="font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">Kategori</span>
                            <select
                                v-model="form.category_id"
                                required
                                class="h-10 w-full rounded border border-sky-200 bg-light-surface px-md font-body text-body-md text-light-on-surface focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500/30 dark:border-sky-800 dark:bg-dark-surface dark:text-dark-on-surface"
                            >
                                <option value="" disabled>Pilih kategori</option>
                                <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                            </select>
                            <InputError :message="form.errors.category_id" />
                        </label>

                        <label class="grid gap-xs">
                            <span class="font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">Lokasi Penyimpanan</span>
                            <input
                                v-model="form.location"
                                type="text"
                                required
                                placeholder="Gudang, Ruang Rapat, dll."
                                class="h-10 w-full rounded border border-sky-200 bg-light-surface px-md font-body text-body-md text-light-on-surface focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500/30 dark:border-sky-800 dark:bg-dark-surface dark:text-dark-on-surface"
                            />
                            <InputError :message="form.errors.location" />
                        </label>

                        <label class="grid gap-xs">
                            <span class="font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">Jumlah Stok</span>
                            <input
                                v-model.number="form.quantity"
                                type="number"
                                min="1"
                                required
                                class="h-10 w-full rounded border border-sky-200 bg-light-surface px-md font-body text-body-md text-light-on-surface tabular-nums focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500/30 dark:border-sky-800 dark:bg-dark-surface dark:text-dark-on-surface"
                            />
                            <InputError :message="form.errors.quantity" />
                        </label>

                        <label class="grid gap-xs">
                            <span class="font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">Satuan</span>
                            <select
                                v-model="form.unit"
                                class="h-10 w-full rounded border border-sky-200 bg-light-surface px-md font-body text-body-md text-light-on-surface focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500/30 dark:border-sky-800 dark:bg-dark-surface dark:text-dark-on-surface"
                            >
                                <option value="">Pilih satuan</option>
                                <option v-for="u in (units ?? [])" :key="u.id" :value="u.name">{{ u.name }}</option>
                                <option v-if="!units?.length" value="unit">unit</option>
                            </select>
                            <InputError :message="form.errors.unit" />
                        </label>

                        <label class="grid gap-xs sm:col-span-2">
                            <span class="font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">Kondisi</span>
                            <input
                                v-model="form.condition"
                                type="text"
                                placeholder="Baik, Rusak Ringan, Rusak Berat"
                                class="h-10 w-full rounded border border-sky-200 bg-light-surface px-md font-body text-body-md text-light-on-surface focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500/30 dark:border-sky-800 dark:bg-dark-surface dark:text-dark-on-surface"
                            />
                            <InputError :message="form.errors.condition" />
                        </label>

                        <label class="grid gap-xs sm:col-span-2">
                            <span class="font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">Deskripsi</span>
                            <textarea
                                v-model="form.description"
                                rows="2"
                                placeholder="Deskripsi barang (opsional)"
                                class="w-full rounded border border-sky-200 bg-light-surface px-md py-sm font-body text-body-md text-light-on-surface focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500/30 dark:border-sky-800 dark:bg-dark-surface dark:text-dark-on-surface"
                            ></textarea>
                            <InputError :message="form.errors.description" />
                        </label>
                    </div>

                    <div class="flex items-center justify-end gap-sm border-t border-sky-100 pt-md dark:border-dark-outline-variant">
                        <button
                            type="button"
                            class="inline-flex h-9 items-center justify-center rounded border border-sky-200 bg-light-surface px-lg font-label text-label-lg text-sky-700 hover:bg-sky-50 dark:border-sky-800 dark:bg-dark-surface dark:text-sky-400"
                            @click="emit('close')"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="inline-flex h-9 items-center justify-center gap-xs rounded bg-light-primary px-lg font-label text-label-lg text-light-on-primary shadow-md shadow-sky-600/30 hover:bg-sky-800 disabled:opacity-60"
                        >
                            {{ form.processing ? 'Menyimpan...' : 'Simpan Barang' }}
                        </button>
                    </div>
                </form>

                <!-- Right: Preview Stiker QR Code -->
                <div class="col-span-1 flex flex-col gap-lg rounded-lg border border-sky-100 bg-sky-50/50 p-lg dark:border-sky-900/50 dark:bg-dark-surface-container lg:col-span-5">
                    <div>
                        <h2 class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">Preview Stiker QR Code</h2>
                        <p class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                            QR Code berisi link — bisa dipindai kamera HP
                        </p>
                    </div>

                    <BarcodeSticker v-bind="stickerData" :show-download="false" />

                    <p class="text-center font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                        Stiker QR dapat diunduh setelah barang disimpan.
                    </p>
                </div>
            </div>

            <!-- Live Camera Overlay -->
            <div v-if="showCamera" class="absolute inset-0 z-10 flex flex-col items-center justify-center gap-md rounded-lg bg-dark-background/95 p-xl">
                <div class="flex w-full max-w-2xl items-center justify-between">
                    <h2 class="font-headline text-headline-sm text-white">Kamera Aktif</h2>
                    <button
                        type="button"
                        aria-label="Tutup kamera"
                        class="inline-flex h-9 w-9 items-center justify-center rounded border border-sky-800 bg-dark-surface text-sky-400 hover:bg-dark-surface-container"
                        @click="stopCamera"
                    >
                        <X class="h-5 w-5" />
                    </button>
                </div>
                <video ref="videoRef" autoplay playsinline muted class="w-full max-w-md max-h-[50vh] rounded-lg border border-sky-800 bg-black object-cover"></video>
                <p v-if="cameraError" class="text-center font-label text-label-sm text-red-400">{{ cameraError }}</p>
                <div class="flex flex-wrap items-center justify-center gap-sm">
                    <button
                        type="button"
                        @click="toggleCamera"
                        class="inline-flex h-10 items-center justify-center gap-sm rounded border border-sky-700 bg-dark-surface px-lg font-label text-label-lg text-sky-300 hover:bg-dark-surface-container"
                    >
                        Ganti Kamera ({{ facingMode === 'environment' ? 'Belakang' : 'Depan' }})
                    </button>
                    <button
                        type="button"
                        @click="capturePhoto"
                        class="inline-flex h-10 items-center justify-center gap-sm rounded bg-sky-600 px-lg font-label text-label-lg text-white shadow-md shadow-sky-600/30 hover:bg-sky-700"
                    >
                        <Camera class="h-[18px] w-[18px]" />
                        Ambil Foto
                    </button>
                </div>
            </div>
        </section>
    </div>
</template>
