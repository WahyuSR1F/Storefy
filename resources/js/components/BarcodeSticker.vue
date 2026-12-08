<script setup lang="ts">
import { generateQr, type StickerData } from '@/utils/barcode';
import { computed } from 'vue';

const props = withDefaults(defineProps<StickerData & { showDownload?: boolean }>(), {
    showDownload: true,
});

const url = computed(
    () => props.url || `${window.location.origin}${route('items.index', {}, false)}?search=${encodeURIComponent(props.code || 'INV-000')}`,
);
const matrix = computed(() => generateQr(url.value));
const size = computed(() => matrix.value.length);

const downloadSvg = () => {
    const scale = 3;
    const quiet = 4;
    const qrSize = (size.value + quiet * 2) * scale;
    const width = Math.max(320, qrSize + 40);
    const rects = matrix.value
        .map((row, r) =>
            row
                .map((dark, c) =>
                    dark
                        ? `<rect x="${20 + quiet * scale + c * scale}" y="${96 + quiet * scale + r * scale}" width="${scale}" height="${scale}" fill="#0F172A"/>`
                        : '',
                )
                .join(''),
        )
        .join('');

    const escape = (value: string) =>
        value.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&apos;');

    const svg = `<svg xmlns="http://www.w3.org/2000/svg" width="${width}" height="${qrSize + 140}" viewBox="0 0 ${width} ${qrSize + 140}">
<rect width="100%" height="100%" fill="#FFFFFF"/>
<rect x="8" y="8" width="${width - 16}" height="${qrSize + 124}" rx="8" fill="#FFFFFF" stroke="#BAE6FD" stroke-width="2"/>
<text x="20" y="32" font-family="Arial,sans-serif" font-size="12" font-weight="bold" fill="#0F172A">INVENTARIS RT 05</text>
<text x="20" y="52" font-family="Arial,sans-serif" font-size="16" font-weight="bold" fill="#0F172A">${escape(props.name || 'Nama Barang')}</text>
<text x="20" y="70" font-family="Arial,sans-serif" font-size="11" fill="#475569">${escape(props.category || 'Kategori')} · ${escape(props.location || 'Lokasi')}</text>
<rect x="${20 + quiet * scale}" y="${96 + quiet * scale}" width="${size.value * scale}" height="${size.value * scale}" fill="#FFFFFF"/>
${rects}
<text x="${width / 2}" y="${qrSize + 112}" text-anchor="middle" font-family="Arial,sans-serif" font-size="11" fill="#0F172A">${escape((props.code || 'INV-000').toUpperCase())} · THN ${escape(String(props.year))}</text>
</svg>`;

    const blob = new Blob([svg], { type: 'image/svg+xml;charset=utf-8' });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = `stiker-${(props.code || 'INV-000').toUpperCase()}.svg`;
    link.click();
    URL.revokeObjectURL(url);
};

defineExpose({ downloadSvg });
</script>

<template>
    <div class="flex flex-col gap-md">
        <div class="rounded-lg border-2 border-dashed border-sky-300 bg-light-surface p-md dark:border-sky-800">
            <div class="flex flex-col gap-md bg-light-surface p-lg dark:bg-dark-surface">
                <div class="flex items-center justify-between border-b border-sky-100 pb-sm dark:border-dark-outline-variant">
                    <div class="flex items-center gap-xs">
                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-sm bg-light-primary font-label text-label-sm text-light-on-primary dark:bg-dark-primary dark:text-dark-on-primary">
                            RT
                        </span>
                        <span class="font-title text-label-lg text-light-on-surface dark:text-dark-on-surface">INVENTARIS RT 05</span>
                    </div>
                    <span class="inline-flex items-center rounded-full bg-sky-100 px-sm py-xs font-label text-label-sm text-sky-700 tabular-nums dark:bg-dark-primary-container dark:text-dark-on-primary-container">
                        Tahun {{ year }}
                    </span>
                </div>

                <div>
                    <h3 class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">{{ name || 'Nama Barang' }}</h3>
                    <p class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                        {{ category || 'Kategori' }} · {{ location || 'Lokasi' }}
                    </p>
                </div>

                <div class="flex flex-col items-center justify-center rounded border border-sky-100 bg-light-surface px-sm py-md dark:border-dark-outline-variant">
                    <svg
                        :viewBox="`-4 -4 ${size + 8} ${size + 8}`"
                        class="h-auto w-full max-w-[220px]"
                        shape-rendering="crispEdges"
                        role="img"
                        :aria-label="`QR code ${code}`"
                    >
                        <template v-for="(row, r) in matrix" :key="r">
                            <rect
                                v-for="(dark, c) in row"
                                v-show="dark"
                                :key="`${r}-${c}`"
                                :x="c"
                                :y="r"
                                width="1"
                                height="1"
                                fill="currentColor"
                                class="text-light-on-surface dark:text-dark-on-surface"
                            />
                        </template>
                    </svg>
                    <span class="mt-xs break-all text-center font-label text-label-sm text-light-on-surface tabular-nums dark:text-dark-on-surface">
                        {{ (code || 'INV-000').toUpperCase() }} · THN {{ year }}
                    </span>
                </div>

                <p class="text-center font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                    Milik Warga RT 05 · Storefy
                </p>
            </div>
        </div>

        <button
            v-if="showDownload"
            type="button"
            class="inline-flex h-10 w-full items-center justify-center gap-sm rounded bg-light-primary px-lg font-label text-label-lg text-light-on-primary shadow-md shadow-sky-600/30 hover:bg-sky-800 dark:bg-dark-primary dark:text-dark-on-primary dark:hover:bg-sky-600"
            @click="downloadSvg"
        >
            <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                <polyline points="7 10 12 15 17 10" />
                <line x1="12" y1="15" x2="12" y2="3" />
            </svg>
            Unduh Stiker QR
        </button>
    </div>
</template>
