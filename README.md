# Inventaris RT (Storefy)
<img width="1920" height="1080" alt="Tambahkan subjudul" src="https://github.com/user-attachments/assets/a855095a-4115-48c7-a101-e139b5fc34ea" />


Aplikasi inventaris barang untuk Rumah Tangga (RT) yang **user-friendly**, mobile-first, dan bisa dipakai tanpa membaca panduan panjang. Dibangun dengan **Laravel 12 + Inertia.js + Vue 3 + Tailwind CSS**, dengan dukungan **PWA** agar bisa di-install di HP.

> Created by **Wahyu Sahri Rhamadhan** — https://www.wahyusahrirhamadhan.web.id/

---

## Latar Belakang & Masalah

Sebelumnya pencatatan barang dilakukan dengan cara: **foto barang → simpan di Google Drive → catat di spreadsheet**. Alur ini menyulitkan tim RT karena:
- data tersebar di banyak tempat (foto, drive, spreadsheet),
- sulit mencari barang tertentu (kode, kategori, lokasi),
- stok & kondisi barang tidak mudah dicek dari HP,
- tidak ada jejak perubahan yang konsisten.

**Inventaris RT** menyatukan semuanya: data barang, foto, kategori, unit, lokasi, stok, hingga stiker QR dalam satu aplikasi yang mudah dipakai di HP.

---

## Pendekatan Product Engineer

Fokus bukan hanya "bisa coding", tapi **memecahkan masalah pengguna**:

1. **Problem framing** — tim RT bukan IT; kebutuhan utama adalah *cepat input, cepat cari, cepat cek*.
2. **Mobile-first** — mayoritas akses dari HP, jadi UI dirancang untuk layar kecil (bottom nav, top bar, modal responsif).
3. **Friction reduction** — aksi utama (tambah barang, scan, cetak stiker) dibuat 1-2 tap; tidak ada panduan panjang.
4. **Safety** — logout butuh konfirmasi; soft delete; role-based access (admin, petugas, ketua RT).
5. **Verifikasi** — build/test dijalankan setelah perubahan; perubahan dibuat sekecil mungkin agar risiko rendah.

---

## Keunggulan Dibanding Inventaris Lain

- **Mobile-first + PWA**: bisa di-install seperti aplikasi native, tetap berjalan di browser.
- **QR Code per barang**: setiap barang punya stiker QR unik; scan instan untuk lihat detail/stok/lokasi.
- **Cetak stiker massal**: pilih banyak barang → cetak satu halaman (grid + garis potong putus-putus).
- **Tanpa panduan panjang**: UI sederhana, ikon konsisten, aksi utama jelas.
- **Role-based (demo)**: saat ini hanya role **admin**; otorisasi disederhanakan untuk demo (tanpa batasan per role).
- **Backup & restore**: fitur backup database terintegrasi.
- **Dark/Light mode**: satu toggle global, konsisten di seluruh aplikasi.

---

## Tech Stack

- **Backend**: Laravel 12 (PHP 8.2), Eloquent, SQLite (default) / MySQL / PostgreSQL
- **Frontend**: Inertia.js v2, Vue 3, TypeScript, Tailwind CSS 3
- **UI**: Headless UI, Radix Vue, Lucide icons
- **Testing**: Pest (Feature + Unit)
- **Tools**: Vite, Pint, ESLint, Prettier
- **PWA**: manifest + service worker

---

## Design System

Aplikasi ini menggunakan **Tailwind CSS** sebagai design system utama, dengan konvensi:

- **Warna aksen**: sky (blue) — `sky-600` untuk aksi utama.
- **Radius**: `rounded-xl` untuk card, `rounded-2xl` untuk ikon container.
- **Spacing**: skala Tailwind standar (4/6/8/12).
- **Typography**: font sans default Laravel (Inter/system).
- **Dark mode**: class-based (`dark:` variants), satu toggle global.
- **Responsif**: mobile-first; breakpoint `sm:`/`md:`/`lg:`.
- **Komponen**: Headless UI (modal, dialog, menu) + Radix Vue (primitif aksesibel).
- **Ikon**: Lucide Vue Next, ukuran konsisten (`h-4 w-4` / `h-5 w-5` / `h-6 w-6`).

Panduan singkat styling (contoh):

```html
<button class="rounded-xl bg-sky-600 px-4 py-2 text-sm font-medium text-white hover:bg-sky-700 dark:bg-sky-500">
  Simpan
</button>
```

---

## Setup (Local)

### Prasyarat
- PHP 8.2+
- Composer
- Node.js 20+
- SQLite (default) atau MySQL/PostgreSQL

### Langkah

```bash
# 1. Clone & install dependensi
git clone <repo-url> inventaris-rt
cd inventaris-rt
composer install
npm install

# 2. Konfigurasi environment
cp .env.example .env
php artisan key:generate

# 3. Database (SQLite default)
touch database/database.sqlite
php artisan migrate --seed

# 4. Jalankan dev server
composer run dev   # atau: php artisan serve + npm run dev
```

Aplikasi berjalan di `http://localhost:8000`.

### Build produksi

```bash
npm run build
php artisan optimize
```

---

## Akun Demo (setelah seed)

| Role  | Email             | Password     |
|-------|-------------------|--------------|
| Admin | admin@example.com | password123  |

---

## Testing

```bash
# Semua test
php artisan test --compact

# Test spesifik
php artisan test --compact tests/Feature/DashboardTest.php
```

---

## Struktur Folder Utama

```
app/Http/Controllers/     # Controller
resources/js/pages/       # Halaman Inertia (Vue)
resources/js/components/  # Komponen Vue
resources/js/utils/       # Helper (barcode/QR)
public/manifest.json      # PWA manifest
public/sw.js              # Service worker
database/seeders/         # Data awal
tests/Feature/            # Feature tests
```

---

## AI-Native Development Workflow

Proyek ini dikembangkan dengan pendekatan AI-assisted yang terstruktur:

- **LLM Prompting & Integration**: prompting terfokus per task (UI, backend, test), memanfaatkan konteks codebase dan aturan proyek (Laravel Boost skills) agar perubahan kecil dan konsisten.
- **AI Agent Orchestration**: agent membaca struktur, mengedit file terarah, menjalankan build/test, lalu review manusia (loop cepat).
- **Spec-Driven Development**: requirement singkat -> perubahan minimal -> verifikasi (build/test) -> iterasi.
- **AI-Assisted UI/UX**: design system Tailwind + komponen aksesibel (Headless UI/Radix) dijadikan guardrail agar UI tetap konsisten dan mobile-first.
- **Codebase Graph Mapping & Token Optimization (Graphify)**: pemetaan relasi file/simbol untuk navigasi cepat dan penggunaan konteks yang efisien (mengurangi token yang tidak perlu).

Contoh penerapan di proyek ini:
- LLM Prompting & Integration: perubahan terfokus seperti modal logout di `resources/js/components/LogoutConfirm.vue` dan modal install PWA di `resources/js/pages/Welcome.vue`.
- AI Agent Orchestration: agent membaca struktur, mengedit file terarah, lalu menjalankan `npm run build` dan `php artisan test --compact`.
- Spec-Driven Development: requirement singkat ("logout wajib modal") -> perubahan kecil -> verifikasi build/test.
- AI-Assisted UI/UX: design system Tailwind (sky-600, rounded-xl/2xl) pada `resources/js/pages/Dashboard.vue` dan bottom nav mobile di `resources/js/components/MobileBottomNav.vue`.
- Graphify: pemetaan codebase untuk menemukan komponen/relasi dengan cepat tanpa membaca seluruh repo.

## Agent Skills, Docs, dan Efisiensi Token

- **Agent Skills** (`.agents/skills`, Laravel Boost rules) berisi instruksi domain (Laravel, Inertia Vue, Tailwind, testing) yang dimuat saat dibutuhkan, sehingga hasil tetap konsisten dengan stack tanpa menulis ulang aturan.
- **Dokumentasi proyek** (`README.md`, `readme_guide.txt`, `pengerjaan.txt`) menjadi sumber kebenaran untuk onboarding/demo; prompt cukup merujuk ke docs, bukan menjelaskan ulang seluruh konteks.
- **Efisiensi token**: gunakan konteks terarah (file spesifik + skill relevan) dan pemetaan codebase (Graphify) untuk navigasi, hindari membaca seluruh repo. Dengan memanfaatkan **AI free trial** (Claude/ChatGPT/Gemini/DeepSeek, dll.), pendekatan ini cukup untuk mengembangkan aplikasi yang lengkap dari aspek fitur dengan biaya token lebih rendah.
- **Pendekatan**: spec singkat -> pilih skill/docs relevan -> edit terarah -> build/test -> review -> commit. Ini menjaga fitur tetap lengkap dan konsisten.

## Credit

Dibuat oleh **Wahyu Sahri Rhamadhan**  
https://www.wahyusahrirhamadhan.web.id/

Dikembangkan dengan pendekatan Agentic AI & Developer Tools (Codebuff) untuk iterasi cepat, konsisten, dan terverifikasi.
