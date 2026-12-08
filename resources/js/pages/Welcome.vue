<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { onBeforeUnmount, onMounted, ref } from 'vue';
import { useAppearance } from '@/composables/useAppearance';
import {
    Archive,
    BarChart3,
    Search,
    ShieldCheck,
    DatabaseBackup,
    Tags,
    Users,
    Package,
    QrCode,
    ArrowRight,
    Download,
    Github,
    Sun,
    Moon,
} from 'lucide-vue-next';

const { appearance, updateAppearance } = useAppearance();

const showInstallModal = ref(false);
const deferredPrompt = ref<any>(null);
const isStandalone = ref(false);

const handleBeforeInstallPrompt = (event: Event) => {
    event.preventDefault();
    deferredPrompt.value = event;
    if (!isStandalone.value) {
        showInstallModal.value = true;
    }
};

const handleAppInstalled = () => {
    showInstallModal.value = false;
    deferredPrompt.value = null;
};

onMounted(() => {
    isStandalone.value =
        window.matchMedia('(display-mode: standalone)').matches ||
        (window.navigator as any).standalone === true;
    window.addEventListener('beforeinstallprompt', handleBeforeInstallPrompt);
    window.addEventListener('appinstalled', handleAppInstalled);
});

onBeforeUnmount(() => {
    window.removeEventListener('beforeinstallprompt', handleBeforeInstallPrompt);
    window.removeEventListener('appinstalled', handleAppInstalled);
});

const installApp = async () => {
    if (!deferredPrompt.value) return;
    deferredPrompt.value.prompt();
    await deferredPrompt.value.userChoice;
    showInstallModal.value = false;
    deferredPrompt.value = null;
};

const dismissInstall = () => {
    showInstallModal.value = false;
};

const toggleTheme = () => {
    updateAppearance(appearance.value === 'dark' ? 'light' : 'dark');
};

const features = [
    {
        icon: Package,
        title: 'Kelola Barang',
        description: 'Tambah, ubah, dan hapus barang inventaris dengan foto, jumlah, kondisi, dan lokasi.',
    },
    {
        icon: Tags,
        title: 'Kategori Terstruktur',
        description: 'Barang dikelompokkan per kategori: Furniture, Electronics, Tools, Supplies, dan Other.',
    },
    {
        icon: Search,
        title: 'Pencarian Cepat',
        description: 'Cari barang berdasarkan nama atau filter kategori secara real-time.',
    },
    {
        icon: BarChart3,
        title: 'Dashboard Statistik',
        description: 'Lihat total barang, total kuantitas, dan distribusi per kategori dalam satu halaman.',
    },
    {
        icon: DatabaseBackup,
        title: 'Backup & Restore',
        description: 'Backup database otomatis harian dengan fitur restore dan verifikasi integritas.',
    },
    {
        icon: ShieldCheck,
        title: 'Riwayat Perubahan',
        description: 'Setiap perubahan barang tercatat lengkap beserta siapa yang mengubahnya.',
    },
];

const roles = [
    {
        icon: Users,
        title: 'Petugas',
        description: 'Kelola barang: tambah, ubah, hapus, dan cari.',
    },
    {
        icon: ShieldCheck,
        title: 'Ketua RT',
        description: 'Lihat dan cari barang secara read-only.',
    },
    {
        icon: DatabaseBackup,
        title: 'Admin',
        description: 'Akses penuh termasuk backup dan restore database.',
    },
];
</script>

<template>
    <Head title="Sistem Manajemen Inventaris RT">
        <link rel="preconnect" href="https://rsms.me/" />
        <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
    </Head>

    <div class="min-h-screen bg-white text-slate-800 dark:bg-slate-950 dark:text-slate-100">
        <!-- Header -->
        <header class="sticky top-0 z-40 border-b border-sky-200/60 bg-white/90 backdrop-blur-lg dark:border-sky-900/50 dark:bg-slate-950/90">
            <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 sm:px-6">
                <div class="flex items-center gap-2.5">
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-sky-600 text-white shadow-md shadow-sky-600/30">
                        <Archive class="h-5 w-5" />
                    </div>
                    <div>
                        <span class="text-lg font-bold tracking-tight text-slate-900 dark:text-white">Inventaris RT</span>
                    </div>
                </div>

                <nav class="flex items-center gap-2">
                    <div class="mr-2 hidden items-center gap-4 md:flex">
                        <a href="#fitur" class="text-sm font-medium text-slate-600 hover:text-sky-700 dark:text-slate-300 dark:hover:text-sky-400">Fitur</a>
                        <a href="#qr" class="text-sm font-medium text-slate-600 hover:text-sky-700 dark:text-slate-300 dark:hover:text-sky-400">QR Code</a>
                        <a href="#peran" class="text-sm font-medium text-slate-600 hover:text-sky-700 dark:text-slate-300 dark:hover:text-sky-400">Peran</a>
                    </div>
                    <!-- Dark mode toggle -->
                    <button
                        type="button"
                        @click="toggleTheme"
                        :aria-label="appearance === 'dark' ? 'Switch to light mode' : 'Switch to dark mode'"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-md border border-sky-200 bg-white text-sky-600 shadow-sm transition-all hover:bg-sky-50 hover:text-sky-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 focus-visible:ring-offset-2 dark:border-sky-800 dark:bg-slate-900 dark:text-sky-400 dark:hover:bg-sky-950/60 dark:hover:text-sky-300"
                    >
                        <Sun v-if="appearance === 'dark'" class="h-4 w-4" />
                        <Moon v-else class="h-4 w-4" />
                    </button>

                    <template v-if="$page.props.auth.user">
                        <Link
                            :href="route('dashboard')"
                            class="inline-flex h-9 items-center rounded-md bg-sky-600 px-4 text-sm font-semibold text-white shadow-md shadow-sky-600/30 transition-all hover:bg-sky-700 hover:shadow-lg hover:shadow-sky-600/40 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 focus-visible:ring-offset-2"
                        >
                            Dashboard
                        </Link>
                    </template>
                    <template v-else>
                        <Link
                            :href="route('login')"
                            class="inline-flex h-9 items-center rounded-md px-4 text-sm font-medium text-slate-700 transition-colors hover:bg-sky-50 hover:text-sky-700 dark:text-slate-300 dark:hover:bg-sky-950/50 dark:hover:text-sky-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500"
                        >
                            Masuk
                        </Link>
                        <Link
                            :href="route('register')"
                            class="inline-flex h-9 items-center rounded-md bg-sky-600 px-4 text-sm font-semibold text-white shadow-md shadow-sky-600/30 transition-all hover:bg-sky-700 hover:shadow-lg hover:shadow-sky-600/40 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 focus-visible:ring-offset-2"
                        >
                            Daftar
                        </Link>
                    </template>
                </nav>
            </div>
        </header>

        <!-- Hero -->
        <section class="relative overflow-hidden">
            <!-- Background: white with soft blue tint -->
            <div class="absolute inset-0 bg-gradient-to-b from-sky-50 via-white to-white dark:from-sky-950/40 dark:via-slate-950 dark:to-slate-950"></div>
            <div class="absolute -top-32 left-1/2 h-72 w-72 -translate-x-1/2 rounded-full bg-sky-300/30 blur-3xl dark:bg-sky-500/10"></div>
            <div class="absolute top-16 right-0 h-56 w-56 rounded-full bg-sky-200/40 blur-3xl dark:bg-sky-400/10"></div>
            <div class="absolute bottom-0 left-0 h-56 w-56 rounded-full bg-blue-200/30 blur-3xl dark:bg-blue-500/10"></div>

            <div class="relative mx-auto max-w-6xl px-4 pb-16 pt-16 sm:px-6 sm:pt-24 lg:pt-32">
                <div class="mx-auto max-w-3xl text-center">
                    <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-sky-200 bg-sky-50 px-4 py-1.5 text-xs font-semibold text-sky-700 dark:border-sky-800 dark:bg-sky-950/60 dark:text-sky-300">
                        <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-sky-500"></span>
                        Sistem Inventaris Rukun Tetangga
                    </div>

                    <h1 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-4xl lg:text-5xl">
                        Kelola Inventaris RT
                        <span class="block text-sky-600 dark:text-sky-400">
                            lebih mudah & terstruktur
                        </span>
                    </h1>

                    <p class="mx-auto mt-5 max-w-xl text-base text-slate-500 dark:text-slate-400 sm:text-lg">
                        Sistem manajemen inventaris untuk mencatat barang milik RT — dari furnitur,
                        elektronik, hingga perlengkapan — lengkap dengan foto, riwayat perubahan, dan backup otomatis.
                    </p>

                    <div class="mt-8 flex flex-col items-center justify-center gap-3 sm:flex-row">
                        <Link
                            :href="route('register')"
                            class="inline-flex h-12 items-center justify-center gap-2 rounded-lg bg-sky-600 px-7 text-sm font-semibold text-white shadow-lg shadow-sky-600/30 transition-all hover:bg-sky-700 hover:shadow-xl hover:shadow-sky-600/40 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 focus-visible:ring-offset-2"
                        >
                            Mulai Sekarang
                            <ArrowRight class="h-4 w-4" />
                        </Link>
                        <Link
                            :href="route('login')"
                            class="inline-flex h-12 items-center justify-center rounded-lg border border-sky-200 bg-white px-7 text-sm font-semibold text-sky-700 shadow-sm transition-all hover:border-sky-300 hover:bg-sky-50 dark:border-sky-800 dark:bg-slate-900 dark:text-sky-300 dark:hover:bg-sky-950/50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 focus-visible:ring-offset-2"
                        >
                            Sudah punya akun? Masuk
                        </Link>
                    </div>
                </div>

                <!-- Preview Card -->
                <div class="mx-auto mt-14 max-w-4xl overflow-hidden rounded-2xl border border-sky-200/70 bg-white shadow-2xl shadow-sky-600/10 dark:border-sky-900/50 dark:bg-slate-900">
                    <div class="flex items-center gap-1.5 border-b border-sky-100 bg-sky-50 px-4 py-3 dark:border-sky-900/50 dark:bg-sky-950/50">
                        <span class="h-3 w-3 rounded-full bg-red-400"></span>
                        <span class="h-3 w-3 rounded-full bg-amber-400"></span>
                        <span class="h-3 w-3 rounded-full bg-emerald-400"></span>
                        <span class="ml-3 text-xs font-medium text-sky-600 dark:text-sky-400">storefy.app/dashboard</span>
                    </div>
                    <div class="grid gap-4 p-6 sm:grid-cols-3">
                        <div class="rounded-xl border border-sky-100 bg-sky-50 p-4 dark:border-sky-900/50 dark:bg-sky-950/40">
                            <div class="text-sm font-medium text-sky-600 dark:text-sky-400">Total Barang</div>
                            <div class="mt-1 text-2xl font-bold text-sky-700 dark:text-sky-300">128</div>
                        </div>
                        <div class="rounded-xl border border-sky-100 bg-sky-50 p-4 dark:border-sky-900/50 dark:bg-sky-950/40">
                            <div class="text-sm font-medium text-sky-600 dark:text-sky-400">Total Kuantitas</div>
                            <div class="mt-1 text-2xl font-bold text-sky-700 dark:text-sky-300">1.456</div>
                        </div>
                        <div class="rounded-xl border border-sky-100 bg-sky-50 p-4 dark:border-sky-900/50 dark:bg-sky-950/40">
                            <div class="text-sm font-medium text-sky-600 dark:text-sky-400">Kategori</div>
                            <div class="mt-1 text-2xl font-bold text-sky-700 dark:text-sky-300">5</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features -->
        <section id="fitur" class="border-t border-sky-100 bg-sky-50/50 py-16 dark:border-sky-900/30 dark:bg-slate-900/50 sm:py-20">
            <div class="mx-auto max-w-6xl px-4 sm:px-6">
                <div class="mx-auto max-w-2xl text-center">
                    <h2 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-3xl">Fitur Unggulan</h2>
                    <p class="mt-3 text-slate-500 dark:text-slate-400">
                        Semua yang dibutuhkan untuk mengelola inventaris RT dalam satu aplikasi.
                    </p>
                </div>

                <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    <div
                        v-for="feature in features"
                        :key="feature.title"
                        class="group rounded-xl border border-sky-100 bg-white p-6 transition-all hover:-translate-y-1 hover:border-sky-200 hover:shadow-lg hover:shadow-sky-600/10 dark:border-sky-900/40 dark:bg-slate-900 dark:hover:border-sky-800"
                    >
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-sky-100 text-sky-600 transition-transform group-hover:scale-110 dark:bg-sky-950/60 dark:text-sky-400">
                            <component :is="feature.icon" class="h-6 w-6" />
                        </div>
                        <h3 class="mt-4 text-base font-semibold text-slate-900 dark:text-white">{{ feature.title }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-500 dark:text-slate-400">
                            {{ feature.description }}
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- QR Code Based Inventory -->
        <section id="qr" class="border-t border-sky-100 bg-white py-16 dark:border-sky-900/30 dark:bg-slate-950 sm:py-20">
            <div class="mx-auto max-w-6xl px-4 sm:px-6">
                <div class="mx-auto max-w-2xl text-center">
                    <h2 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-3xl">Inventaris Berbasis QR Code</h2>
                    <p class="mt-3 text-slate-500 dark:text-slate-400">
                        Setiap barang memiliki stiker QR unik. Pindai dengan kamera HP untuk melihat detail, stok, dan lokasi secara instan.
                    </p>
                </div>

                <div class="mt-12 grid gap-6 sm:grid-cols-3">
                    <div class="rounded-xl border border-sky-100 bg-sky-50 p-6 text-center dark:border-sky-900/40 dark:bg-sky-950/40">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-sky-600 text-white shadow-md shadow-sky-600/30">
                            <QrCode class="h-6 w-6" />
                        </div>
                        <h3 class="mt-4 text-base font-semibold text-slate-900 dark:text-white">Stiker QR Otomatis</h3>
                        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Setiap barang baru otomatis mendapat kode QR yang bisa diunduh dan ditempel.</p>
                    </div>
                    <div class="rounded-xl border border-sky-100 bg-sky-50 p-6 text-center dark:border-sky-900/40 dark:bg-sky-950/40">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-sky-600 text-white shadow-md shadow-sky-600/30">
                            <Search class="h-6 w-6" />
                        </div>
                        <h3 class="mt-4 text-base font-semibold text-slate-900 dark:text-white">Scan Instan</h3>
                        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Arahkan kamera HP ke stiker untuk melihat nama, kategori, stok, dan lokasi.</p>
                    </div>
                    <div class="rounded-xl border border-sky-100 bg-sky-50 p-6 text-center dark:border-sky-900/40 dark:bg-sky-950/40">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-sky-600 text-white shadow-md shadow-sky-600/30">
                            <DatabaseBackup class="h-6 w-6" />
                        </div>
                        <h3 class="mt-4 text-base font-semibold text-slate-900 dark:text-white">Cetak Massal</h3>
                        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Pilih beberapa barang dan cetak stiker QR sekaligus dalam satu halaman.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Roles -->
        <section id="peran" class="py-16 sm:py-20">
            <div class="mx-auto max-w-6xl px-4 sm:px-6">
                <div class="mx-auto max-w-2xl text-center">
                    <h2 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-3xl">Akses Sesuai Peran</h2>
                    <p class="mt-3 text-slate-500 dark:text-slate-400">
                        Tiga peran dengan hak akses yang jelas dan aman.
                    </p>
                </div>

                <div class="mt-12 grid gap-6 sm:grid-cols-3">
                    <div
                        v-for="role in roles"
                        :key="role.title"
                        class="rounded-xl border border-sky-100 bg-white p-6 text-center shadow-sm transition-all hover:-translate-y-1 hover:border-sky-200 hover:shadow-lg hover:shadow-sky-600/10 dark:border-sky-900/40 dark:bg-slate-900 dark:hover:border-sky-800"
                    >
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-sky-600 text-white shadow-md shadow-sky-600/30">
                            <component :is="role.icon" class="h-6 w-6" />
                        </div>
                        <h3 class="mt-4 text-base font-semibold text-slate-900 dark:text-white">{{ role.title }}</h3>
                        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">{{ role.description }}</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA -->
        <section class="pb-16 sm:pb-20">
            <div class="mx-auto max-w-6xl px-4 sm:px-6">
                <div class="relative mx-auto max-w-2xl overflow-hidden rounded-2xl bg-gradient-to-br from-sky-500 to-sky-700 p-8 text-center text-white shadow-2xl shadow-sky-600/30 sm:p-12">
                    <!-- Decorative -->
                    <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-white/10"></div>
                    <div class="absolute -bottom-10 -left-10 h-40 w-40 rounded-full bg-white/10"></div>

                    <div class="relative">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-white/20 backdrop-blur">
                            <Archive class="h-7 w-7" />
                        </div>
                        <h2 class="mt-6 text-2xl font-bold tracking-tight sm:text-3xl">
                            Siap mencoba?
                        </h2>
                        <p class="mt-3 text-sky-100">
                            Buat akun sekarang dan mulai kelola inventaris RT Anda.
                        </p>
                        <div class="mt-8 flex flex-col items-center justify-center gap-3 sm:flex-row">
                            <Link
                                :href="route('register')"
                                class="inline-flex h-12 items-center justify-center gap-2 rounded-lg bg-white px-7 text-sm font-semibold text-sky-700 shadow-lg transition-all hover:bg-sky-50 hover:shadow-xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-sky-600"
                            >
                                Daftar Gratis
                                <ArrowRight class="h-4 w-4" />
                            </Link>
                            <Link
                                :href="route('login')"
                                class="inline-flex h-12 items-center justify-center rounded-lg border border-white/30 bg-white/10 px-7 text-sm font-semibold text-white backdrop-blur transition-all hover:bg-white/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-sky-600"
                            >
                                Masuk
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="border-t border-sky-100 bg-sky-50/50 py-8 dark:border-sky-900/30 dark:bg-slate-900/50">
            <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-4 px-4 sm:flex-row sm:px-6">
                <div class="flex items-center gap-2.5 text-sm text-slate-500 dark:text-slate-400">
                    <div class="flex h-7 w-7 items-center justify-center rounded-md bg-sky-600 text-white">
                        <Archive class="h-3.5 w-3.5" />
                    </div>
                    <span>Inventaris RT — Sistem Manajemen Inventaris RT</span>
                </div>
                <div class="flex flex-col items-center gap-2 text-sm text-slate-500 dark:text-slate-400 sm:items-end">
                    <a href="https://github.com/WahyuSR1F/Storefy.git" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 hover:text-sky-700 dark:hover:text-sky-400">
                        <Github class="h-4 w-4" /> Repository
                    </a>
                    <a href="/docs/readme-guide" class="inline-flex items-center gap-1.5 hover:text-sky-700 dark:hover:text-sky-400">
                        <Download class="h-4 w-4" /> Unduh Dokumentasi
                    </a>
                    <div>
                        Created by
                        <a href="https://www.wahyusahrirhamadhan.web.id/" target="_blank" rel="noopener noreferrer" class="font-medium text-sky-600 hover:underline dark:text-sky-400">
                            Wahyu Sahri Rhamadhan
                        </a>
                    </div>
                    <div>&copy; {{ new Date().getFullYear() }} Rukun Tetangga</div>
                </div>
            </div>
        </footer>
    </div>
    <!-- PWA install modal -->
    <div
        v-if="showInstallModal"
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4 backdrop-blur-sm"
    >
        <div class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-2xl dark:bg-slate-900">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-sky-600 text-white shadow-md shadow-sky-600/30">
                    <Archive class="h-5 w-5" />
                </div>
                <div>
                    <h3 class="text-base font-semibold text-slate-900 dark:text-white">Install Aplikasi</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Inventaris RT</p>
                </div>
            </div>
            <p class="mt-4 text-sm text-slate-600 dark:text-slate-300">
                Pasang aplikasi di perangkat Anda untuk akses lebih cepat, ikon di home screen, dan pengalaman seperti aplikasi native.
            </p>
            <div class="mt-6 flex gap-3">
                <button
                    type="button"
                    @click="dismissInstall"
                    class="inline-flex h-10 flex-1 items-center justify-center rounded-lg border border-sky-200 bg-white text-sm font-medium text-sky-700 transition-colors hover:bg-sky-50 dark:border-sky-800 dark:bg-slate-900 dark:text-sky-300 dark:hover:bg-sky-950/50"
                >
                    Nanti
                </button>
                <button
                    type="button"
                    @click="installApp"
                    class="inline-flex h-10 flex-1 items-center justify-center rounded-lg bg-sky-600 text-sm font-semibold text-white shadow-md shadow-sky-600/30 transition-all hover:bg-sky-700"
                >
                    Install
                </button>
            </div>
        </div>
    </div>
</template>
