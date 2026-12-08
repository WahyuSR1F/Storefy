# Design System — Storefy

**Status:** active  
**Last updated:** 2026-12-08  
**Theme:** Biru-putih ala rumah sakit (hospital blue-white)  
**Source:** Mockup "Dashboard & Manajemen Barang" (design token system)

Dokumen ini adalah sumber kebenaran desain (source of truth) agar tampilan konsisten di semua halaman. Setiap perubahan UI harus mengikuti spesifikasi ini.

---

## 1. Design Principles

1. **Biru-putih rumah sakit** — bersih, steril, profesional. Aksen utama `sky-*`, dasar putih.
2. **Token-driven** — semua warna, spasi, tipografi, radius, dan transisi memakai design token (bukan angka ad-hoc).
3. **Konsisten** — komponen yang sama memakai class yang sama di semua halaman.
4. **Readable** — kontras teks memenuhi WCAG AA.
5. **Dark mode wajib** — semua halaman mendukung light & dark via class `dark` di `<html>`.
6. **Bahasa Indonesia** — seluruh copy teks UI berbahasa Indonesia.

---

## 2. Design Tokens (terdaftar di `tailwind.config.js`)

### 2.1 Palette `sky-*` (brand)

| Token | Hex | Light | Dark | Penggunaan |
|-------|-----|-------|------|------------|
| `sky-50` | `#F0F9FF` | ✓ | — | Background halaman (`light-background`), tint kartu |
| `sky-100` | `#E0F2FE` | ✓ | — | Border halus, kontainer primer, badge |
| `sky-200` | `#BAE6FD` | ✓ | — | Border input & tombol outline (`light-outline`) |
| `sky-300` | `#7DD3FC` | ✓ | — | Blob dekoratif |
| `sky-400` | `#38BDF8` | ✓ | ✓ | Aksen dark mode, ikon (`dark-on-primary-container`) |
| `sky-500` | `#0EA5E9` | ✓ | ✓ | Gradient CTA, fokus |
| `sky-600` | `#0284C7` | ✓ | ✓ | **PRIMER** tombol, link, logo (`dark-primary`) |
| `sky-700` | `#0369A1` | ✓ | — | Hover primer, teks aksen (`light-primary`) |
| `sky-800` | `#075985` | ✓ | ✓ | Border dark, aksen gelap (`dark-outline`) |
| `sky-900` | `#0C4A6E` | ✓ | — | Overlay/blur dark |
| `sky-950` | `#082F49` | ✓ | ✓ | Background blob dark (`dark-primary-container`) |

### 2.2 Token Semantik Light

| Token | Hex | Penggunaan |
|-------|-----|------------|
| `light-primary` | `#0369A1` | Tombol utama, logo, chip aktif |
| `light-on-primary` | `#FFFFFF` | Teks di atas primary |
| `light-primary-container` | `#E0F2FE` | Badge status, nav aktif, tint kartu |
| `light-on-primary-container` | `#075985` | Teks di atas primary container |
| `light-background` | `#F0F9FF` | Background halaman |
| `light-on-background` | `#0F172A` | Teks di background |
| `light-surface` | `#FFFFFF` | Kartu, sidebar, topbar, input |
| `light-on-surface` | `#0F172A` | Teks di surface |
| `light-on-surface-variant` | `#475569` | Teks sekunder/deskripsi |
| `light-surface-container-low` | `#F8FAFC` | Header tabel |
| `light-surface-container` | `#F0F9FF` | Kontainer sekunder |
| `light-surface-container-high` | `#E0F2FE` | Kontainer tersorot |
| `light-outline` | `#BAE6FD` | Border input & tombol |
| `light-outline-variant` | `#E0F2FE` | Border halus |
| `light-error` | `#DC2626` | Teks error |
| `light-error-container` | `#FEF2F2` | Background error |

### 2.3 Token Semantik Dark

| Token | Hex | Penggunaan |
|-------|-----|------------|
| `dark-primary` | `#0284C7` | Tombol utama, logo |
| `dark-on-primary` | `#131313` | Teks di primary |
| `dark-primary-container` | `#082F49` | Nav aktif, kartu statistik |
| `dark-on-primary-container` | `#38BDF8` | Teks di primary container |
| `dark-background` | `#020617` | Background halaman |
| `dark-on-background` | `#F8FAFC` | Teks di background |
| `dark-surface` | `#0F172A` | Kartu, sidebar, topbar |
| `dark-on-surface` | `#F8FAFC` | Teks di surface |
| `dark-on-surface-variant` | `#CBD5E1` | Teks sekunder |
| `dark-surface-container` | `#1E293B` | Header tabel, hover row |
| `dark-surface-container-high` | `#334155` | Kontainer tersorot |
| `dark-outline` | `#075985` | Border input |
| `dark-outline-variant` | `#1E293B` | Border halus |
| `dark-error` | `#EF4444` | Teks error |
| `dark-error-container` | `#450A0A` | Background error |

### 2.4 Status

| Token | Hex | Penggunaan |
|-------|-----|------------|
| `success` | `#059669` | Status tersedia |
| `success-bg` | `#ECFDF5` | Background badge tersedia |
| `warning` | `#D97706` | Status stok menipis |
| `warning-bg` | `#FFFBEB` | Background badge menipis |
| `info` | `#0284C7` | Status informasi |

### 2.5 CSS Variables shadcn (`app.css`)

Komponen shadcn/ui (`bg-background`, `text-muted-foreground`, `bg-sidebar`, dst.) memakai HSL:

| Token | Light (HSL) | Dark (HSL) |
|-------|-------------|------------|
| `--background` | `204 100% 97%` | `229 84% 5%` |
| `--foreground` | `222 47% 11%` | `210 40% 98%` |
| `--primary` | `205 95% 32%` | `199 93% 60%` |
| `--primary-foreground` | `0 0% 100%` | `229 84% 8%` |
| `--muted-foreground` | `215 16% 36%` | `213 31% 75%` |
| `--border` | `204 94% 92%` | `217 33% 17%` |
| `--input` | `199 93% 76%` | `217 33% 20%` |
| `--ring` | `205 95% 42%` | `199 93% 60%` |
| `--sidebar-background` | `0 0% 100%` | `222 47% 11%` |
| `--sidebar-primary` | `205 95% 32%` | `199 93% 60%` |
| `--sidebar-accent` | `204 94% 94%` | `217 33% 17%` |
| `--radius` | `0.5rem` | `0.5rem` |

---

## 3. Spacing (token)

| Token | Nilai | Padanan |
|-------|-------|---------|
| `xs` | 4px | `gap-xs`, `px-xs` |
| `sm` | 8px | `gap-sm`, `px-sm` |
| `md` | 12px | `p-md`, `gap-md` |
| `lg` | 16px | `px-lg`, `py-lg` |
| `xl` | 24px | `p-xl`, `gap-xl` |
| `2xl` | 32px | `p-2xl`, `gap-2xl` |
| `section` | 48px | `py-section` |

---

## 4. Typography

Font: **Instrument Sans** (semua varian: display, headline, title, body, label).

| Token | Size / Line / Tracking / Weight | Penggunaan |
|-------|--------------------------------|------------|
| `display-lg` | 48px / 56px / -0.75px / 700 | Hero desktop |
| `display-lg-mobile` | 32px / 40px / -0.5px / 700 | Hero mobile |
| `headline-md` | 24px / 32px / -0.25px / 600 | Judul halaman, angka statistik |
| `headline-sm` | 20px / 28px / -0.15px / 600 | Sub-judul besar |
| `title-lg` | 18px / 26px / 0 / 600 | Nama brand, judul kartu |
| `body-md` | 14px / 20px / 0 / 400 | Teks body, deskripsi |
| `label-lg` | 14px / 20px / 0 / 500 | Label, teks tombol, nav |
| `label-sm` | 12px / 16px / 0.1px / 500 | Badge, caption, header tabel |

Contoh: `class="font-headline text-headline-md"`, `class="font-label text-label-lg"`.

---

## 5. Radius & Transition

### 5.1 Radius

| Token | Nilai |
|-------|-------|
| `sm` | 4px |
| `DEFAULT` (`rounded`) | 8px |
| `md` (`rounded-md`) | 12px |
| `lg` (`rounded-lg`) | 16px |
| `xl` (`rounded-xl`) | 24px |
| `full` | 9999px (pill) |

### 5.2 Transition

| Token | Nilai |
|-------|-------|
| `duration-state-change` | 150ms |
| `duration-surface-enter` | 250ms |
| `duration-surface-exit` | 150ms |
| `ease-state-change` | `ease-out` |
| `ease-surface-enter` | `cubic-bezier(0.2, 0, 0, 1)` |
| `ease-surface-exit` | `cubic-bezier(0.3, 0, 1, 1)` |

Contoh: `transition-colors duration-state-change ease-state-change`.

---

## 6. Components

### 6.1 Sidebar

- Surface: `bg-light-surface dark:bg-dark-surface`, border `border-sky-100 dark:border-dark-outline-variant`
- Brand: kotak `h-10 w-10 rounded-md bg-light-primary` + ikon `Archive` putih, teks `Storefy` (`title-lg`) + `Inventaris RT 05` (`label-sm`)
- Nav aktif: `bg-sky-100 text-sky-700 dark:bg-dark-primary-container dark:text-dark-on-primary-container`
- Nav hover: `hover:bg-sky-50 hover:text-sky-700 dark:hover:bg-dark-surface-container dark:hover:text-sky-400`
- Footer profil: box `bg-sky-50 dark:bg-dark-surface-container rounded-md p-md`, avatar inisial `rounded-full bg-light-primary`, badge role `rounded-full bg-sky-100 text-sky-700`, tombol logout icon

### 6.2 Topbar

- `sticky top-0 z-10 border-b border-sky-100 bg-light-surface/90 backdrop-blur`
- Judul `headline-md`, deskripsi `body-md text-light-on-surface-variant`
- Toggle tema + tombol CTA primer di kanan

### 6.3 Kartu Statistik (`card-elevated`)

```
rounded-lg border border-sky-100 bg-sky-50 p-xl shadow-lg shadow-sky-600/5
dark:border-sky-900/50 dark:bg-dark-primary-container
```
- Header: judul `label-lg`, subtitle `label-sm`, ikon kotak `h-10 w-10 rounded-md`
- Angka: `headline-md tabular-nums text-sky-700 dark:text-sky-400`

### 6.4 Search & Filter Bar

```
rounded-lg border border-sky-100 bg-light-surface p-lg shadow-lg shadow-sky-600/5
dark:border-sky-900/50 dark:bg-dark-surface
```
- Input: `h-10 rounded border border-sky-200 pl-2xl focus:border-sky-500 focus:ring-2 focus:ring-sky-500/30`
- Chip aktif: `bg-light-primary text-light-on-primary rounded-full`
- Chip non-aktif: `border border-sky-200 bg-light-surface rounded-full hover:bg-sky-50`

### 6.5 Tabel (`table-standard`)

```
rounded-lg border border-sky-100 bg-light-surface shadow-lg shadow-sky-600/5
dark:border-sky-900/50 dark:bg-dark-surface overflow-x-auto
```
- Thead: `bg-light-surface-container-low dark:bg-dark-surface-container`, label `label-sm`
- Row: `divide-y divide-sky-100 dark:divide-dark-outline-variant`, hover `hover:bg-sky-50/50 dark:hover:bg-dark-surface-container`
- Badge kategori: `rounded-full px-md py-xs label-sm` + warna per kategori
- Badge status: `success-bg` (tersedia) / `warning-bg` (menipis)
- Tombol aksi: `h-8 rounded border border-sky-200 px-md label-sm text-sky-700`

### 6.6 Tombol Primer

```
inline-flex h-9 items-center gap-sm rounded bg-light-primary px-lg py-sm
font-label text-label-lg text-light-on-primary shadow-md shadow-sky-600/30
hover:bg-sky-800 focus-visible:ring-2 focus-visible:ring-sky-500
dark:bg-dark-primary dark:text-dark-on-primary dark:hover:bg-sky-600
```

### 6.7 Toggle Dark Mode

```vue
<script setup>
import { useAppearance } from '@/composables/useAppearance';
import { Sun, Moon } from 'lucide-vue-next';
const { appearance, updateAppearance } = useAppearance();
const toggleTheme = () => updateAppearance(appearance.value === 'dark' ? 'light' : 'dark');
</script>
```

Tombol: `h-9 w-9 rounded border border-sky-200 bg-light-surface text-sky-700 hover:bg-sky-50 focus-visible:ring-2 focus-visible:ring-sky-500`.

---

## 7. Copywriting (Bahasa Indonesia)

| Konteks | Teks |
|---------|------|
| Judul dashboard | Dashboard & Manajemen Barang |
| Deskripsi dashboard | Pantau stok, lokasi penyimpanan, dan kondisi inventaris warga. |
| CTA | Tambah Barang |
| Pencarian | Cari nama barang... |
| Filter | Semua, Elektronik, Kesehatan, Kebersihan, ... |
| Kartu | Total Barang, Total Kuantitas, Jumlah Kategori |
| Status | Tersedia, Stok Menipis |
| Aksi | Detail, Lihat semua barang |
| Role | Admin, Petugas, Ketua RT |
| Login | Masuk ke akun Anda |
| Register | Buat akun baru |

---

## 8. Per-Page Design

| Halaman | Struktur |
|---------|----------|
| Landing (`Welcome.vue`) | Header sticky, hero gradient `sky-50`, 6 kartu fitur, 3 peran, CTA, footer, toggle tema |
| Auth (`AuthSimpleLayout.vue`) | Background `sky-50`, logo `sky-600`, card putih border sky, toggle tema |
| Dashboard (`Dashboard.vue`) | Topbar + 3 kartu stat + search/filter + tabel, `hide-header` (header breadcrumb disembunyikan) |
| Inventaris (`Items/Index.vue`) | Header + filter + tabel + pagination (memakai token yang sama) |
| Tambah Barang (`Items/Create.vue`) | Modal overlay: backdrop `bg-dark-background/50`, panel `max-w-5xl rounded-lg`, form 7 kolom + preview stiker 5 kolom |
| Backup (`Backup/Index.vue`) | Daftar backup + aksi (memakai token yang sama) |

### 8.1 Modal Tambah Barang & Stiker Barcode

- Backdrop: `bg-dark-background/50 p-xl`, panel `w-full max-w-5xl rounded-lg border border-sky-100 bg-light-surface p-xl`
- Header: `headline-sm` + badge "Mode Tambah", toggle tema, tombol tutup
- Form kiri (`lg:col-span-7`): foto (kamera `capture="environment"` + upload), kode, tahun, nama, kategori, lokasi, stok, satuan, kondisi, deskripsi
- Preview kanan (`lg:col-span-5`): `bg-sky-50/50 dark:bg-dark-surface-container`, komponen `BarcodeSticker.vue`
- Barcode: **Code128B** (`utils/barcode.ts`) — pola 107 + checksum mod 103, SVGrect, bisa dipindai kamera HP
- Unduh stiker: SVG via Blob (`stiker-{code}.svg`), siap cetak
- Field DB: `code` (unique), `year`, `unit` — kode otomatis `INV-%03d` dari `ItemController::create`

---

## 9. Dark Mode Rules

1. Class `dark` di `<html>` via `useAppearance` (localStorage key `appearance`).
2. Selalu pasangkan `dark:` variant di komponen.
3. Surface: light `bg-light-surface`/`bg-white` → dark `bg-dark-surface`.
4. Background: light `bg-light-background` → dark `bg-dark-background`.
5. Teks: light `text-light-on-surface` → dark `text-dark-on-surface`; sekunder `...-variant`.
6. Border: light `border-sky-100/200` → dark `border-dark-outline-variant`/`border-sky-800`.
7. Primary tetap kontras (`light-primary` → `dark-primary`).

---

## 10. Accessibility

- Kontras minimal WCAG AA.
- Tombol ikon punya `aria-label`.
- Focus ring terlihat: `focus-visible:ring-2 focus-visible:ring-sky-500`.
- Input punya `<Label for>` / `aria-label`.
- Tabel pakai `scope="col"` pada `<th>`.

---

## 11. File Reference

| File | Peran |
|------|-------|
| `tailwind.config.js` | Design tokens (colors, fontSize, spacing, radius, transition) |
| `resources/css/app.css` | CSS variable HSL `:root` / `.dark` |
| `resources/js/composables/useAppearance.ts` | API tema |
| `resources/js/components/AppLogo.vue` | Brand sidebar |
| `resources/js/components/NavMain.vue` | Navigasi sidebar |
| `resources/js/components/NavUser.vue` | Footer profil sidebar |
| `resources/js/pages/Welcome.vue` | Landing page |
| `resources/js/layouts/auth/AuthSimpleLayout.vue` | Layout auth |
| `resources/js/pages/Dashboard.vue` | Dashboard |
| `resources/js/layouts/AppLayout.vue` | Layout + opsi `hideHeader` |

---

## 12. Checklist Konsistensi

- [ ] Memakai design token (`light-*`, `dark-*`, `text-label-*`, `p-xl`, `rounded-lg`, `duration-state-change`), bukan angka ad-hoc
- [ ] Variant light **dan** dark ada
- [ ] Tombol primer memakai `bg-light-primary` + `shadow-sky-600/30`
- [ ] Badge status memakai `success-bg` / `warning-bg`
- [ ] Teks Bahasa Indonesia
- [ ] Toggle dark mode berfungsi
- [ ] `npm run build` sukses
- [ ] Dicek di light & dark mode
