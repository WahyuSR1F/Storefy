<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { Camera, CameraOff, QrCode, Search } from 'lucide-vue-next';
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';

interface ScanItem {
    id: number;
    code: string | null;
    year: number | null;
    name: string;
    category: { id: number; name: string } | null;
    location: string | null;
    quantity: number;
    unit: string | null;
    condition: string | null;
}

const props = defineProps<{ items: ScanItem[] }>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Scanner QR', href: '/scan' },
];

const videoRef = ref<HTMLVideoElement | null>(null);
const canvasRef = ref<HTMLCanvasElement | null>(null);
const stream = ref<MediaStream | null>(null);
const scanning = ref(false);
const cameraError = ref('');
const manualCode = ref('');
const detectedCode = ref('');
const status = ref<'idle' | 'scanning' | 'found' | 'notfound'>('idle');
const recent = ref<ScanItem[]>([]);
let rafId = 0;
let detector: any = null;
let jsqrFallback: ((data: Uint8ClampedArray, w: number, h: number) => { data: string } | null) | null = null;
let lastLookup = '';

const selected = ref<ScanItem | null>(null);

const byCode = (code: string) => {
    const c = code.trim().toUpperCase();
    return props.items.find((i) => (i.code ?? '').toUpperCase() === c) || null;
};

const setFound = (item: ScanItem, code: string) => {
    selected.value = item;
    detectedCode.value = code.toUpperCase();
    status.value = 'found';
    recent.value = [item, ...recent.value.filter((r) => r.id !== item.id)].slice(0, 5);
};

const lookup = (raw: string) => {
    const trimmed = raw.trim();
    if (!trimmed) return;
    let code = trimmed;
    try {
        const u = new URL(trimmed, window.location.origin);
        code = u.searchParams.get('search') || trimmed;
    } catch {
        // plain code
    }
    const key = code.toUpperCase();
    if (key === lastLookup && status.value !== 'scanning') {
        // allow re-lookup from manual click
    }
    lastLookup = key;
    const item = byCode(code);
    if (item) setFound(item, code);
    else {
        detectedCode.value = key;
        selected.value = null;
        status.value = 'notfound';
    }
};

const stopScan = () => {
    scanning.value = false;
    if (rafId) cancelAnimationFrame(rafId);
    rafId = 0;
    if (stream.value) {
        stream.value.getTracks().forEach((t) => t.stop());
        stream.value = null;
    }
    if (videoRef.value) videoRef.value.srcObject = null;
};

const tick = async () => {
    if (!scanning.value || !videoRef.value || !canvasRef.value) return;
    const video = videoRef.value;
    if (video.readyState >= 2 && video.videoWidth > 0) {
        const canvas = canvasRef.value;
        const w = video.videoWidth;
        const h = video.videoHeight;
        if (canvas.width !== w) { canvas.width = w; canvas.height = h; }
        const ctx = canvas.getContext('2d');
        if (ctx) {
            ctx.drawImage(video, 0, 0, w, h);
            try {
                if (detector) {
                    const codes = await detector.detect(canvas);
                    if (codes && codes.length > 0 && codes[0].rawValue) {
                        lookup(codes[0].rawValue);
                    }
                } else if (jsqrFallback) {
                    const img = ctx.getImageData(0, 0, w, h);
                    const res = jsqrFallback(img.data, img.width, img.height);
                    if (res?.data) lookup(res.data);
                }
            } catch {
                // ignore frame errors
            }
        }
    }
    if (scanning.value) rafId = requestAnimationFrame(() => void tick());
};

const startScan = async () => {
    cameraError.value = '';
    try {
        // @ts-expect-error BarcodeDetector may not exist
        if (typeof BarcodeDetector !== 'undefined') {
            // @ts-expect-error BarcodeDetector
            detector = new BarcodeDetector({ formats: ['qr_code'] });
        } else if (!jsqrFallback) {
            await new Promise<void>((resolve, reject) => {
                const s = document.createElement('script');
                s.src = 'https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.js';
                s.onload = () => resolve();
                s.onerror = () => reject(new Error('gagal memuat decoder QR'));
                document.head.appendChild(s);
            });
            // @ts-expect-error jsQR global
            jsqrFallback = (data: Uint8ClampedArray, w: number, h: number) => ((window as any).jsQR ? (window as any).jsQR(data, w, h) : null);
        }
        stream.value = await navigator.mediaDevices.getUserMedia({ video: { facingMode: { ideal: 'environment' } }, audio: false });
        if (videoRef.value) {
            videoRef.value.srcObject = stream.value;
            await videoRef.value.play();
        }
        scanning.value = true;
        status.value = 'scanning';
        void tick();
    } catch (e: any) {
        cameraError.value = e?.message?.includes('decoder')
            ? 'Decoder QR gagal dimuat. Gunakan Chrome/Edge terbaru, atau cari kode manual.'
            : 'Kamera tidak bisa diakses. Izinkan akses kamera atau gunakan pencarian kode manual.';
        stopScan();
    }
};

const toggleScan = () => {
    if (scanning.value) stopScan();
    else void startScan();
};

const statusLabel = computed(() => {
    if (status.value === 'found') return 'QR Terdeteksi';
    if (status.value === 'notfound') return 'Kode Tidak Ditemukan';
    if (status.value === 'scanning') return 'Memindai...';
    return 'Siap Memindai';
});

onMounted(() => { void startScan(); });
onBeforeUnmount(() => stopScan());
</script>

<template>
    <Head title="Scanner QR" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex min-h-full flex-1 flex-col bg-light-background font-body dark:bg-dark-background">
            <header class="flex items-center justify-between gap-xl border-b border-sky-100 bg-light-surface/80 px-xl py-md backdrop-blur dark:border-dark-outline-variant dark:bg-dark-surface/90">
                <div>
                    <p class="font-label text-label-sm uppercase tracking-[0.08em] text-sky-700 dark:text-sky-400">Inventaris RT</p>
                        <h1 class="font-headline text-headline-md tracking-tight text-light-on-surface dark:text-dark-on-surface">Scanner QR Kamera</h1>
                    <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Arahkan QR code stiker barang ke kamera untuk memeriksa detail dan stok.</p>
                </div>
                <Link :href="route('dashboard')" class="inline-flex h-9 items-center justify-center gap-xs rounded border border-sky-200 bg-light-surface px-md font-label text-label-lg text-sky-700 hover:bg-sky-50 dark:border-sky-800 dark:bg-dark-surface dark:text-sky-400">
                    Kembali ke Dashboard
                </Link>
            </header>

            <main class="grid flex-1 grid-cols-12 items-start gap-xl p-xl">
                <section class="col-span-12 flex flex-col gap-lg rounded-lg border border-sky-100 bg-light-surface p-xl shadow-lg shadow-sky-600/5 dark:border-sky-900/50 dark:bg-dark-surface xl:col-span-7">
                    <div class="flex items-center justify-between gap-md">
                        <div class="flex items-center gap-sm">
                            <QrCode class="h-[22px] w-[22px] text-sky-700 dark:text-sky-400" />
                            <h2 class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">Jendela Kamera</h2>
                        </div>
                        <span class="inline-flex items-center gap-xs rounded-full px-md py-xs font-label text-label-sm"
                            :class="status === 'found' ? 'bg-success-bg text-sky-900' : status === 'notfound' ? 'bg-warning-bg text-light-on-surface' : 'bg-sky-100 text-sky-800 dark:bg-dark-primary-container dark:text-dark-on-primary-container'">
                            {{ statusLabel }}
                        </span>
                    </div>

                    <div class="relative flex min-h-[320px] flex-col items-center justify-center overflow-hidden rounded-lg border border-sky-900 bg-sky-950 p-sm text-dark-on-surface">
                        <video ref="videoRef" class="h-full max-h-[420px] w-full rounded-md object-contain" autoplay muted playsinline></video>
                        <canvas ref="canvasRef" class="hidden"></canvas>
                        <div v-if="!scanning" class="absolute inset-0 flex flex-col items-center justify-center gap-sm bg-sky-950/80 p-lg text-center">
                            <CameraOff class="h-12 w-12 text-sky-300" />
                            <p class="font-label text-label-lg text-sky-100">Kamera tidak aktif</p>
                            <p class="font-body text-body-md text-sky-200">Klik "Mulai Kamera" atau gunakan pencarian kode manual.</p>
                        </div>
                        <div class="pointer-events-none absolute inset-0 flex items-center justify-center">
                            <div class="h-52 w-52 rounded-lg border-2 border-dashed border-sky-400/80"></div>
                        </div>
                    </div>

                    <p v-if="cameraError" class="rounded border border-red-200 bg-red-50 px-md py-sm font-body text-body-md text-red-700 dark:border-red-900 dark:bg-red-950/40 dark:text-red-300" role="alert">{{ cameraError }}</p>
                    <p class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Pastikan stiker QR berada di dalam kotak bidik dengan pencahayaan cukup. Bisa juga ketik kode manual.</p>

                    <div class="flex flex-wrap items-center justify-between gap-md">
                        <button type="button" class="inline-flex h-10 items-center justify-center gap-xs rounded border border-sky-200 bg-light-surface px-md font-label text-label-lg text-sky-700 hover:bg-sky-50 dark:border-sky-800 dark:bg-dark-surface dark:text-sky-400" @click="toggleScan">
                            <component :is="scanning ? CameraOff : Camera" class="h-[18px] w-[18px]" />
                            <span>{{ scanning ? 'Hentikan Kamera' : 'Mulai Kamera' }}</span>
                        </button>
                        <form class="flex items-center gap-xs" @submit.prevent="lookup(manualCode)">
                            <input v-model="manualCode" type="text" placeholder="Ketik kode (mis. INV-001)" aria-label="Ketik kode barang manual"
                                class="h-10 w-56 rounded border border-sky-200 bg-light-surface px-md font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500/30 dark:border-sky-800 dark:bg-dark-surface dark:text-dark-on-surface" />
                            <button type="submit" class="inline-flex h-10 items-center justify-center gap-xs rounded border border-sky-200 bg-sky-50 px-md font-label text-label-lg text-sky-700 hover:bg-sky-100 dark:border-sky-800 dark:bg-dark-primary-container dark:text-dark-on-primary-container">
                                <Search class="h-4 w-4" /> Cari
                            </button>
                        </form>
                    </div>
                </section>

                <aside class="col-span-12 flex flex-col gap-lg xl:col-span-5">
                    <section class="flex flex-col gap-lg rounded-lg border border-sky-100 bg-light-surface p-xl shadow-lg shadow-sky-600/5 dark:border-sky-900/50 dark:bg-dark-surface">
                        <div class="flex items-start justify-between gap-sm border-b border-sky-100 pb-md dark:border-dark-outline-variant">
                            <div>
                                <span class="font-label text-label-sm tabular-nums text-sky-700 dark:text-sky-400">{{ (selected?.code ?? detectedCode ?? '—') + (selected?.year ? ' · Tahun ' + selected.year : '') }}</span>
                                <h2 class="font-headline text-headline-sm text-light-on-surface dark:text-dark-on-surface">{{ selected?.name ?? 'Belum ada barang terdeteksi' }}</h2>
                            </div>
                            <span v-if="selected" class="inline-flex shrink-0 items-center rounded-full px-md py-xs font-label text-label-sm"
                                :class="selected.quantity > 0 ? 'bg-success-bg text-sky-900' : 'bg-warning-bg text-light-on-surface'">
                                {{ selected.quantity > 0 ? 'Tersedia' : 'Habis' }}
                            </span>
                        </div>

                        <dl class="grid grid-cols-2 gap-md">
                            <div class="rounded-md bg-sky-50/70 p-md dark:bg-dark-surface-container">
                                <dt class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Kategori</dt>
                                <dd class="mt-xs font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">{{ selected?.category?.name ?? '—' }}</dd>
                            </div>
                            <div class="rounded-md bg-sky-50/70 p-md dark:bg-dark-surface-container">
                                <dt class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Stok Tersedia</dt>
                                <dd class="mt-xs font-label text-label-lg tabular-nums text-light-on-surface dark:text-dark-on-surface">{{ selected ? selected.quantity + ' ' + (selected.unit ?? 'unit') : '—' }}</dd>
                            </div>
                            <div class="col-span-2 rounded-md bg-sky-50/70 p-md dark:bg-dark-surface-container">
                                <dt class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Lokasi Penyimpanan</dt>
                                <dd class="mt-xs font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">{{ selected?.location ?? '—' }}</dd>
                            </div>
                            <div class="col-span-2 rounded-md bg-sky-50/70 p-md dark:bg-dark-surface-container">
                                <dt class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Kondisi</dt>
                                <dd class="mt-xs font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">{{ selected?.condition ?? '—' }}</dd>
                            </div>
                        </dl>

                        <div class="grid grid-cols-2 gap-sm">
                            <Link v-if="selected" :href="route('items.show', selected.id)" class="inline-flex h-10 items-center justify-center gap-xs rounded border border-sky-200 bg-light-surface px-md font-label text-label-lg text-sky-700 hover:bg-sky-50 dark:border-sky-800 dark:bg-dark-surface dark:text-sky-400">
                                Lihat Detail
                            </Link>
                            <span v-else class="inline-flex h-10 items-center justify-center rounded border border-sky-100 px-md font-label text-label-lg text-light-on-surface-variant/50 dark:border-dark-outline-variant">Lihat Detail</span>
                            <Link v-if="selected" :href="route('items.index', { search: selected.code ?? '' })" class="inline-flex h-10 items-center justify-center gap-xs rounded bg-light-primary px-md font-label text-label-lg text-light-on-primary shadow-md shadow-sky-600/30 hover:bg-sky-800">
                                Buka di Inventaris
                            </Link>
                            <span v-else class="inline-flex h-10 items-center justify-center rounded bg-sky-200 px-md font-label text-label-lg text-sky-700/60 dark:bg-dark-surface-container">Buka di Inventaris</span>
                        </div>
                        <p v-if="status === 'notfound'" class="text-center font-label text-label-sm text-red-600" role="status">Kode "{{ detectedCode }}" tidak ditemukan di inventaris.</p>
                    </section>

                    <section class="flex flex-col gap-md rounded-lg border border-sky-100 bg-light-surface p-lg shadow-lg shadow-sky-600/5 dark:border-sky-900/50 dark:bg-dark-surface">
                        <h3 class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">Riwayat Scan Terakhir</h3>
                        <div v-if="recent.length" class="flex flex-col gap-sm">
                            <button v-for="r in recent" :key="r.id" type="button" class="flex items-center justify-between rounded-md border border-sky-100 bg-sky-50/50 px-md py-sm text-left hover:bg-sky-100/70 dark:border-sky-900/50 dark:bg-dark-surface-container" @click="setFound(r, r.code ?? '')">
                                <div>
                                    <span class="block font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">{{ r.name }}</span>
                                    <span class="block font-label text-label-sm tabular-nums text-light-on-surface-variant dark:text-dark-on-surface-variant">{{ r.code }} · {{ r.location ?? '-' }}</span>
                                </div>
                                <span class="text-sky-700 dark:text-sky-400">›</span>
                            </button>
                        </div>
                        <p v-else class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Belum ada hasil scan.</p>
                    </section>
                </aside>
            </main>
        </div>
    </AppLayout>
</template>
