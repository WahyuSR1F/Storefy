GUIDE: INVENTARIS RT (USER & DEVELOPER)
=======================================

Tujuan
------
Panduan singkat penggunaan & pengembangan aplikasi Inventaris RT, agar mudah ditest/didemo
tanpa membaca manual panjang. Fokus: produk yang user-friendly, mobile-first, dan siap pakai.

Credit
------
Created by Wahyu Sahri Rhamadhan
https://www.wahyusahrirhamadhan.web.id/

1) Ringkasan Produk
-------------------
Inventaris RT adalah aplikasi pencatatan barang untuk RT yang menggantikan alur lama
(foto -> Google Drive -> spreadsheet). Semua data (barang, foto, kategori, unit, lokasi,
stok, stiker QR) tersimpan di satu tempat dan bisa diakses dari HP.

Keunggulan utama:
- Mobile-first + PWA (bisa di-install di HP).
- Stiker QR per barang + scan instan.
- Cetak stiker massal (grid + garis potong).
- UI sederhana, aksi utama 1-2 tap.
- Role-based (demo: hanya admin; otorisasi disederhanakan untuk demo).
- Backup & restore database.

2) Cara Demo Cepat (tanpa setup panjang)
----------------------------------------
Jika aplikasi sudah berjalan (http://localhost:8000):
1. Login dengan akun demo (lihat bagian Akun Demo).
2. Buka menu Barang -> tambah barang (isi nama, kategori, jumlah, lokasi, foto).
3. Klik "Cetak Stiker" untuk cetak QR massal.
4. Buka Scan -> arahkan kamera ke stiker QR untuk melihat detail.
5. Coba toggle tema (terang/gelap) di navbar global.
6. Logout -> pastikan muncul modal konfirmasi.

3) Akun Demo
------------
- admin@example.com / password123 (Admin)

4) Setup Singkat (Developer)
----------------------------
Prasyarat: PHP 8.2+, Composer, Node 20+, SQLite.

Langkah:
  cp .env.example .env
  php artisan key:generate
  touch database/database.sqlite
  composer install
  npm install
  php artisan migrate --seed
  composer run dev

Build produksi:
  npm run build
  php artisan optimize

5) Design System & UI Guidelines
--------------------------------
Design system utama: Tailwind CSS (mobile-first) + Headless UI + Radix Vue + Lucide icons.

Konvensi:
- Warna aksen: sky (sky-600 aksi utama).
- Radius: rounded-xl card, rounded-2xl ikon container.
- Spacing: skala Tailwind standar.
- Dark mode: class-based, satu toggle global.
- Responsif: mobile-first (sm:/md:/lg:).
- Ikon: Lucide, ukuran konsisten (h-4 w-4, h-5 w-5, h-6 w-6).

Contoh komponen tombol:
  <button class="rounded-xl bg-sky-600 px-4 py-2 text-sm font-medium text-white hover:bg-sky-700">
    Simpan
  </button>

Tips UX (product engineer):
- Aksi utama selalu terlihat (sticky/primary).
- Modal responsif: 1 kolom di mobile.
- Hindari ikon berlebihan di header mobile.
- Logout wajib konfirmasi.

6) Struktur Folder Utama
------------------------
app/Http/Controllers/      # Controller
resources/js/pages/        # Halaman Inertia (Vue)
resources/js/components/   # Komponen Vue
resources/js/utils/        # Helper (barcode/QR)
public/manifest.json       # PWA manifest
public/sw.js               # Service worker
database/seeders/          # Data awal
tests/Feature/             # Feature tests

7) Testing
----------
Jalankan:
  php artisan test --compact
  php artisan test --compact tests/Feature/DashboardTest.php

8) Catatan Pengembangan dengan Agentic AI
-----------------------------------------
Pendekatan yang dipakai: issue singkat -> agent mengubah kode -> build/test -> review manusia.
Tools yang relevan (contoh ekosistem): Codebuff, Claude Code, Cursor, Codex CLI, Gemini CLI, OpenCode;
LLM (Claude, ChatGPT, Gemini, DeepSeek, GLM, Nemotron) untuk prompting & integrasi;
skill/instruksi agent untuk konsistensi desain & kualitas; Graphify untuk mapping codebase.

Penerapan topik AI dalam proyek ini:
- LLM Prompting & Integration: prompt per task (backend/UI/test) dengan konteks kode + aturan proyek (Laravel Boost skills) agar perubahan kecil dan konsisten.
- AI Agent Orchestration: agent membaca struktur, mengedit terarah, menjalankan build/test, lalu review manusia (loop cepat).
- Spec-Driven Development: requirement singkat -> perubahan minimal -> verifikasi (build/test) -> iterasi.
- AI-Assisted UI/UX: design system Tailwind + komponen aksesibel (Headless UI/Radix) sebagai guardrail agar UI tetap konsisten dan mobile-first.
- Codebase Graph Mapping & Token Optimization (Graphify): pemetaan relasi file/simbol untuk navigasi cepat dan konteks yang efisien (mengurangi token yang tidak perlu).

Contoh di proyek ini:
- LLM Prompting & Integration: modal logout (`resources/js/components/LogoutConfirm.vue`), modal install PWA (`resources/js/pages/Welcome.vue`).
- AI Agent Orchestration: edit terarah + verifikasi `npm run build` dan `php artisan test --compact`.
- Spec-Driven Development: requirement singkat -> perubahan minimal -> verifikasi.
- AI-Assisted UI/UX: Tailwind sky-600, rounded-xl/2xl, bottom nav mobile (`resources/js/components/MobileBottomNav.vue`).
- Graphify: pemetaan codebase untuk navigasi cepat tanpa membaca seluruh repo.

8b) Agent Skills, Docs, dan Efisiensi Token
-------------------------------------------
- Agent Skills (`.agents/skills`, Laravel Boost rules) dimuat saat dibutuhkan agar output tetap konsisten dengan stack.
- Docs proyek (`README.md`, `readme_guide.txt`, `pengerjaan.txt`) menjadi sumber kebenaran; prompt cukup merujuk ke docs.
- Efisiensi token: konteks terarah + Graphify, hindari baca seluruh repo; dengan AI free trial cukup untuk fitur lengkap dengan biaya token lebih rendah.
- Pendekatan: spec singkat -> pilih skill/docs -> edit terarah -> build/test -> review -> commit.

9) Credit
---------
Created by Wahyu Sahri Rhamadhan
https://www.wahyusahrirhamadhan.web.id/
