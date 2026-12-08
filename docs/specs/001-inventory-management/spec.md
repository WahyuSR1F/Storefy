# Feature: Sistem Manajemen Inventaris RT

- ID: 001-inventory-management
- Status: review
- Owner: Petugas RT
- Created: 2025-01-08
- Updated: 2025-01-08

## 1. Problem

Proses pendataan inventaris saat ini manual dan terpisah, membutuhkan berpindah aplikasi berulang kali:
- Petugas harus membuka kamera, lalu Google Drive, lalu spreadsheet
- Potensi kesalahan mencocokkan foto dengan data
- Tidak ada sinkronisasi data antar perangkat
- Tidak ada backup otomatis
- Tidak ada audit trail perubahan

## 2. Current workflow and evidence

- Current steps:
  1. Petugas membuka kamera → foto barang
  2. Petugas membuka Google Drive → upload foto
  3. Petugas membuka spreadsheet → cari baris kosong
  4. Petugas mengisi informasi barang (nama, jumlah, kategori)
  5. Petugas menyimpan spreadsheet
  6. (Opsional) Petugas menyimpan foto ke Google Drive dengan nama file yang konsisten

- Pain points / failure points:
  - 7+ steps per barang
  - 4+ aplikasi yang harus dibuka
  - Potensi kesalahan pencocokan foto dengan data
  - Tidak ada sinkronisasi antar perangkat
  - Tidak ada backup otomatis
  - Tidak ada pelacakan perubahan data

- Root cause(s):
  - Digital tools siloed (kamera, penyimpanan, data entry terpisah)
  - Tidak ada solusi terpusat yang menyatukan semua proses
  - Tidak ada mekanisme backup otomatis
  - Tidak ada audit trail untuk melacak perubahan

- Evidence and sources:
  - Observasi proses manual saat ini
  - Pertemuan dengan Petugas RT
  - Pertemuan dengan Ketua RT

- Assumptions not yet validated:
  - Cloudinary akan menangani kebutuhan penyimpanan foto dengan baik
  - MySQL hosting akan tersedia dengan biaya yang masuk akal
  - Petugas dan Ketua RT dapat menggunakan aplikasi tanpa kesulitan teknis

## 3. Desired outcome

Petugas dapat menambahkan barang inventaris dengan cepat dan mudah menggunakan satu aplikasi, tanpa perlu berpindah antar aplikasi. Foto dan data barang terhubung dengan benar. Data tersimpan terpusat dan dapat diakses oleh ketua RT. Sistem memiliki backup otomatis dan audit trail untuk melacak perubahan.

## 4. Users and context

- Primary user:
  - Petugas RT: Pengelola data inventaris, melakukan pendataan barang, memperbarui informasi jika ada kesalahan.

- Secondary user:
  - Ketua RT: Memantau kondisi dan laporan aset, melihat data inventaris, mencari informasi barang.

- Device/environment:
  - Ponsel (Android/iOS) untuk Petugas dan Ketua RT
  - Koneksi internet stabil untuk upload foto dan sinkronisasi data
  - Akses ke browser web

- User skill/accessibility considerations:
  - Petugas dan Ketua RT mungkin tidak terbiasa dengan aplikasi digital
  - Aplikasi harus sederhana dan mudah digunakan
  - Tidak perlu penggunaan keyboard untuk input data
  - Tampilan harus nyaman digunakan di ponsel

## 5. Solution evaluation

- Requested approach:
  - Sistem manajemen inventaris terpusat dengan backend Laravel
  - Frontend Vue 3 + Inertia.js untuk interaksi cepat
  - Cloudinary untuk penyimpanan foto
  - MySQL untuk database
  - Laravel Breeze untuk autentikasi
  - Hak akses berbasis peran (Petugas dan Ketua RT)
  - Grouped items dengan quantity
  - Edit dan hapus untuk Petugas
  - Audit trail untuk melacak perubahan
  - Backup otomatis database dan foto

- Alternatives considered:
  - Local storage (ditolak karena tidak mendukung multi-device)
  - MinIO self-hosted (ditolak karena kompleksitas setup dan maintenance)
  - SQLite (ditolak karena tidak mendukung multi-device)
  - Cloudinary vs MinIO (Cloudinary dipilih untuk kesederhanaan dan reliability)

- Recommended approach:
  - Cloudinary untuk foto (abstraksi Laravel Storage untuk fleksibilitas)
  - MySQL untuk database (standard, mendukung multi-device)
  - Laravel Breeze untuk autentikasi (sederhana, aman, built-in)
  - Grouped items dengan quantity (sesuai kebutuhan MVP)
  - Edit capability untuk Petugas (kesalahan input wajar)
  - Audit trail untuk melacak perubahan
  - Backup otomatis untuk database dan foto

- Why this is the simplest adequate solution:
  - Solusi terpusat mengurangi app switches dari 4+ menjadi 1
  - Cloudinary menyederhanakan setup dan maintenance
  - Grouped items dengan quantity cukup untuk MVP
  - Edit capability menangani kesalahan input
  - Audit trail memberikan kepercayaan bahwa perubahan dilacak
  - Backup otomatis memberikan perlindungan data

- Trade-offs and rejected alternatives:
  - MinIO vs Cloudinary: Cloudinary lebih sederhana (tidak perlu setup Docker), MinIO lebih murah (free jika self-hosted)
  - Individual items vs Grouped items: Grouped items lebih sederhana untuk MVP, Individual items lebih fleksibel untuk masa depan
  - Automatic backup vs Manual backup: Automatic backup lebih user-friendly, Manual backup lebih user-controlled
  - Edit capability vs Read-only: Edit capability menangani kesalahan input, Read-only lebih sederhana

## 6. Scope

### In scope

- Autentikasi dan otorisasi:
  - Laravel Breeze untuk login
  - Hak akses berbasis peran (Petugas: Create, Read, Update, Search; Ketua RT: Read, Search)
  - Role-based access control

- Manajemen inventaris:
  - Tambah barang baru (add-only untuk Petugas, Read-only untuk Ketua RT)
  - Melihat daftar barang
  - Pencarian barang berdasarkan nama dan kategori
  - Melihat detail barang (modal)
  - Mengedit informasi barang (Petugas saja)
  - Menghapus barang (Petugas saja, soft delete dengan deleted_at column)

- Pengelolaan foto:
  - Mengambil foto melalui kamera atau memilih dari galeri
  - Foto opsional (bisa dilewati)
  - Preview foto sebelum menyimpan
  - Menampilkan thumbnail di daftar barang
  - Foto disimpan di Cloudinary
  - Foto terhubung dengan barang melalui path

- Kategori:
  - Kategori default: Furniture, Electronics, Tools, Supplies, Other
  - Kategori tidak dapat ditambahkan atau diubah (hardcoded)

- Informasi barang:
  - Nama barang (required)
  - Kategori (required)
  - Jumlah (required, default: 1)
  - Kondisi (optional)
  - Lokasi (optional)
  - Keterangan (optional)
  - Foto (optional)

- Dashboard:
  - Total barang
  - Ringkasan berdasarkan kategori
  - Akses cepat ke daftar barang dan tambah barang

- Audit trail:
  - Mencatat semua perubahan data (nama, kategori, jumlah, kondisi, lokasi, keterangan)
  - Menampilkan siapa yang mengubah dan kapan

- Backup dan restore:
  - Backup otomatis database harian (Cron job)
  - Backup otomatis foto saat upload
  - Backup manual JSON export
  - Restore database dari backup
  - Restore foto dari backup

### Out of scope

- Custom categories (admin UI)
- Stock tracking (usage tracking, barang keluar-masuk)
- Grafik atau laporan kompleks
- Multi-language support
- Foto editing tools
- Image compression (Cloudinary otomatis)
- Advanced filtering
- Multi-device editing sekaligus (terbatas oleh role-based access)
- Notifikasi atau alert

## 7. User journeys

### Journey 1: Petugas menambah barang baru

1. Given Petugas sudah login, when Petugas taps "Tambah Barang", then form opens with camera
2. Given Petugas menambahkan foto, when Petugas taps "Lanjutkan", then form appears with photo preview
3. Given Petugas mengisi nama barang "TV 55 inch", kategori "Electronics", jumlah "1", when Petugas taps "Simpan", then success message appears and redirected to Dashboard
4. Given Petugas menambahkan barang tanpa foto, when Petugas taps "Simpan", then success message appears and redirected to Dashboard

### Journey 2: Ketua RT melihat data inventaris

1. Given Ketua RT sudah login, when Ketua RT sees Dashboard, then stats show total items and category summary
2. Given Ketua RT taps "Daftar Barang", then list appears with thumbnails
3. Given Ketua RT searches "TV", then list filters by name containing "TV"
4. Given Ketua RT taps item, then modal shows details
5. Given Ketua RT taps "Kembali", then modal closes

### Journey 3: Petugas mengedit barang

1. Given Petugas menambahkan barang dengan kesalahan, when Petugas finds item in list, then Petugas taps item to open modal
2. Given Petugas changes name from "TV 55 inch" to "TV 65 inch", when Petugas taps "Simpan", then success message appears and item updated
3. Given Audit trail records change, when Petugas checks item history, then shows who changed and when

### Journey 4: Backup dan restore

1. Given Admin runs Cron job, when Cron job runs daily, then database backup is created and stored
2. Given Admin needs to restore database, when Admin runs restore command with backup file, then database is restored from backup
3. Given Photos are uploaded, when Photos are stored in Cloudinary, then they are automatically backed up

## 8. Functional requirements

- FR-001: Petugas dapat login menggunakan email dan password
- FR-002: Ketua RT dapat login menggunakan email dan password
- FR-003: Petugas dapat menambah barang baru dengan nama, kategori, jumlah, dan informasi tambahan
- FR-004: Petugas dapat mengedit informasi barang yang sudah ditambahkan
- FR-005: Petugas dapat menghapus barang (soft delete)
- FR-006: Ketua RT hanya dapat melihat dan mencari barang
- FR-007: Aplikasi menyediakan pencarian barang berdasarkan nama dan kategori (case-insensitive LIKE)
- FR-008: Aplikasi menampilkan detail barang dalam modal
- FR-009: Petugas dapat mengambil foto barang melalui kamera atau memilih dari galeri
- FR-010: Foto bersifat opsional dan dapat dilewati
- FR-011: Foto ditampilkan sebagai thumbnail di daftar barang
- FR-012: Foto disimpan di Cloudinary dan terhubung dengan barang
- FR-013: Aplikasi menyediakan kategori default: Furniture, Electronics, Tools, Supplies, Other
- FR-014: Dashboard menampilkan total barang dan ringkasan berdasarkan kategori
- FR-015: Aplikasi mencatat semua perubahan data dalam audit trail
- FR-016: Aplikasi menyediakan backup otomatis database harian (Cron job)
- FR-017: Aplikasi menyediakan backup otomatis foto saat upload
- FR-018: Aplikasi menyediakan backup manual JSON export
- FR-019: Aplikasi menyediakan restore database dari backup (Admin only)
- FR-020: Aplikasi menyediakan restore foto dari backup
- FR-021: Admin dapat login dan memiliki hak akses penuh
- FR-022: Soft delete menyimpan data di database dengan deleted_at column
- FR-023: Backup database disimpan di storage lokal dan dapat di-download
- FR-024: Backup memiliki success notification dan verification
- FR-025: Restore membutuhkan confirmation dialog sebelum eksekusi

## 9. Non-functional requirements

- NFR-001 (Performance): Aplikasi harus dapat menambah barang dalam 30-45 detik
- NFR-002 (Security): Autentikasi menggunakan Laravel Breeze dengan password hashing
- NFR-003 (Accessibility): Tampilan harus nyaman digunakan di ponsel dengan touch target minimal 44x44px
- NFR-004 (Reliability): Backup otomatis harus berjalan setiap hari tanpa manual intervention
- NFR-005 (Usability): Aplikasi harus sederhana dan mudah digunakan oleh non-technical users
- NFR-006 (Scalability): Aplikasi harus dapat menampung hingga 500 barang tanpa performance degradation
- NFR-007 (Availability): Aplikasi harus dapat diakses dari berbagai perangkat dengan koneksi internet stabil
- NFR-008 (Maintainability): Kode harus mudah dirawat dengan Laravel conventions

## 10. Business rules

- BR-001: Nama barang adalah required
- BR-002: Kategori adalah required
- BR-003: Jumlah adalah required dan minimal 1
- BR-004: Foto bersifat optional
- BR-005: Petugas memiliki hak akses Create, Read, Update, Delete, Search
- BR-006: Ketua RT memiliki hak akses Read, Search
- BR-007: Kategori default adalah: Furniture, Electronics, Tools, Supplies, Other
- BR-008: Kategori tidak dapat ditambahkan atau diubah
- BR-009: Edit dan delete hanya dapat dilakukan oleh Petugas
- BR-010: Backup database harian
- BR-011: Backup foto otomatis saat upload
- BR-012: Audit trail mencatat semua perubahan data
- BR-013: Admin memiliki hak akses penuh termasuk backup dan restore
- BR-014: Soft delete menggunakan kolom deleted_at pada tabel items
- BR-015: Backup database disimpan di storage lokal, bukan Cloudinary

## 11. Data and privacy

- Data collected:
  - User data: name, email, password, role
  - Item data: name, category, quantity, condition, location, description, photo_path
  - Audit trail data: item_id, field, old_value, new_value, user_id, created_at

- Data sensitivity:
  - Data sensitif: tidak ada (data inventaris RT adalah data publik)
  - Foto: data sensitif (privasi barang di RT)

- Retention/deletion:
  - Data inventaris: selamanya (tidak ada policy penghapusan)
  - Backup database: 7 hari
  - Backup foto: selamanya (atau sesuai kebijakan Cloudinary)
  - Audit trail: selamanya (archived after 1 year, deleted after 3 years)

- Access restrictions:
  - Petugas: Create, Read, Update, Search, Delete
  - Ketua RT: Read, Search
  - Admin: Full access (untuk backup dan restore)
  - Role disimpan di tabel users (ENUM: petugas, ketua_rt, admin)

- Backup considerations:
  - Database backup otomatis harian (Cron job)
  - Foto backup otomatis saat upload ke Cloudinary
  - Backup database disimpan di storage lokal (storage/app/public/backups/)
  - Backup database dapat di-download via API
  - Backup dapat di-restore menggunakan command line
  - Backup success notification dan verification
  - Backup retry logic (3 kali percobaan)

## 12. Error and edge states

- Empty state:
  - Daftar barang kosong: menampilkan pesan "Belum ada barang"
  - Kategori kosong: menampilkan pesan "Belum ada barang"

- Invalid input:
  - Nama barang kosong: menampilkan error "Nama barang wajib diisi"
  - Kategori tidak dipilih: menampilkan error "Kategori wajib dipilih"
  - Jumlah kurang dari 1: menampilkan error "Jumlah minimal 1"

- Unauthorized access:
  - Ketua RT mencoba menambah barang: menampilkan error "Anda tidak memiliki hak akses"
  - Ketua RT mencoba mengedit barang: menampilkan error "Anda tidak memiliki hak akses"

- Network/server failure:
  - Koneksi internet putus saat upload foto: menampilkan error "Gagal upload foto. Silakan coba lagi."
  - Koneksi internet putus saat simpan data: menampilkan error "Gagal menyimpan data. Silakan coba lagi."
  - Database unavailable: menampilkan error "Gagal mengambil data. Silakan coba lagi."

- Duplicate/conflicting data:
  - Nama barang duplikat: menampilkan error "Nama barang sudah ada"
  - Jumlah negatif: menampilkan error "Jumlah tidak boleh negatif"

- Photo upload failure:
  - Foto gagal diupload: menampilkan error "Gagal upload foto. Silakan coba lagi."
  - Foto terlalu besar: menampilkan error "Foto terlalu besar. Maksimal 5MB."

## 13. Acceptance criteria

- AC-001: Given Petugas sudah login, when Petugas taps "Tambah Barang", then form opens with camera
- AC-002: Given Petugas menambahkan foto, when Petugas taps "Lanjutkan", then form appears with photo preview
- AC-003: Given Petugas mengisi nama barang, kategori, dan jumlah, when Petugas taps "Simpan", then success message appears and barang ditambahkan
- AC-004: Given Petugas menambahkan barang tanpa foto, when Petugas taps "Simpan", then success message appears and barang ditambahkan
- AC-005: Given Ketua RT sudah login, when Ketua RT melihat Dashboard, then stats menampilkan total barang dan ringkasan kategori
- AC-006: Given Ketua RT taps "Daftar Barang", when Ketua RT melihat daftar, then daftar menampilkan thumbnails barang
- AC-007: Given Ketua RT mencari "TV", when Ketua RT melihat daftar, then daftar hanya menampilkan barang dengan nama mengandung "TV"
- AC-008: Given Ketua RT taps item, when Ketua RT melihat modal, then modal menampilkan detail barang
- AC-009: Given Petugas mengedit barang, when Petugas taps "Simpan", then barang berhasil diupdate
- AC-010: Given Petugas menghapus barang, when Petugas menghapus, then barang berhasil dihapus
- AC-011: Given Petugas menambahkan foto, when Petugas menyimpan barang, then foto disimpan di Cloudinary
- AC-012: Given Petugas menambahkan barang dengan foto, when Petugas melihat daftar, then daftar menampilkan thumbnail foto
- AC-013: Given Petugas mengedit barang, when Petugas melihat audit trail, then audit trail menampilkan perubahan yang dilakukan
- AC-014: Given Cron job berjalan, when Cron job berjalan harian, then database backup berhasil dibuat
- AC-015: Given Petugas mengupload foto, when Petugas mengupload foto, then foto disimpan dan terbackup otomatis
- AC-016: Given Petugas mengklik "Export Data", when Petugas mengklik "Export Data", then JSON file berhasil didownload
- AC-017: Given Admin menjalankan restore command, when Admin menjalankan restore command, then database berhasil di-restore dari backup
- AC-018: Given Ketua RT mencoba menambah barang, when Ketua RT mencoba menambah barang, then error "Anda tidak memiliki hak akses" muncul
- AC-019: Given Ketua RT mencoba mengedit barang, when Ketua RT mencoba mengedit barang, then error "Anda tidak memiliki hak akses" muncul
- AC-020: Given Petugas menambah barang, when Petugas melihat detail barang, then detail barang menampilkan foto, nama, kategori, jumlah, kondisi, lokasi, dan keterangan

## 14. Outcome measures and validation

- Baseline (if known):
  - Tidak ada baseline karena ini adalah sistem baru

- Success indicators:
  - Waktu menambah barang: 30-45 detik
  - Waktu mencari barang: < 2 detik
  - Persentase pengguna yang berhasil menambah barang: > 90%
  - Persentase pengguna yang tidak melaporkan kesulitan teknis: > 85%

- How each indicator will be checked:
  - Waktu menambah barang: Observasi manual atau time tracking
  - Waktu mencari barang: Observasi manual atau time tracking
  - Persentase pengguna yang berhasil menambah barang: Survey setelah implementasi
  - Persentase pengguna yang tidak melaporkan kesulitan teknis: Survey setelah implementasi

- Real-user validation needed:
  - Petugas RT: perlu memvalidasi workflow dan usability
  - Ketua RT: perlu memvalidasi kemudahan melihat data
  - Survey setelah implementasi MVP

- What cannot yet be claimed:
  - Aplikasi efektif mengurangi waktu pendataan (belum ada baseline)
  - Aplikasi meningkatkan akurasi data (belum ada data sebelumnya)
  - Aplikasi mudah digunakan oleh semua pengguna (belum ada feedback user)

## 15. Assumptions and open questions

- Assumption:
  - Petugas dan Ketua RT memiliki email yang dapat digunakan untuk login
  - Koneksi internet stabil saat penggunaan aplikasi
  - Cloudinary akan menangani kebutuhan penyimpanan foto dengan baik
  - Cloudinary upload preset akan otomatis mengompresi foto ke maksimal 2MB untuk mengontrol biaya
  - MySQL hosting akan tersedia dengan biaya yang masuk akal
  - Petugas dan Ketua RT dapat menggunakan aplikasi tanpa kesulitan teknis

- Open question:
  - Berapa biaya Cloudinary untuk skala 500 barang? (perlu dihitung setelah implementasi)
  - Berapa biaya MySQL hosting per bulan? (perlu dihitung setelah implementasi)
  - Apakah backup otomatis database harian cukup? (perlu evaluasi setelah implementasi)
  - Apakah 7 hari retensi backup cukup? (perlu evaluasi setelah implementasi)
  - Apakah audit trail perlu mencatat semua field atau hanya field penting? (perlu evaluasi setelah implementasi)

## 16. Dependencies and risks

- Dependencies:
  - Laravel 12 (existing)
  - Vue 3 + Inertia.js (existing)
  - Cloudinary Laravel SDK (need to install)
  - MySQL hosting (need to provision)
  - Cron job support (need to configure)

- Risks:
  - Cloudinary cost growth: Mitigate dengan monitoring dan limit storage (upload preset max 2MB)
  - Database hosting uptime: Mitigate dengan memilih hosting provider yang reliable
  - Photo quality vs storage: Mitigate dengan Cloudinary auto-compression dan max 2MB limit
  - User adoption: Mitigate dengan simple UI dan training
  - Backup failure: Mitigate dengan daily backup, success notification, verification, dan retry logic
  - Edit/delete errors: Mitigate dengan audit trail dan soft delete

## 17. Release and demo requirements

- Seed/demo data:
  - 5 kategori default: Furniture, Electronics, Tools, Supplies, Other
  - 10 sample items per kategori untuk demo
  - 3 user accounts: 1 Admin, 1 Petugas, 1 Ketua RT

- Demo account:
  - Admin: email: admin@example.com, password: password123
  - Petugas: email: petugas@example.com, password: password123
  - Ketua RT: email: ketua@example.com, password: password123

- Setup requirements:
  - Install Laravel dependencies
  - Install Cloudinary Laravel SDK (untuk foto)
  - Setup Cloudinary account dan credentials
  - Setup MySQL database
  - Setup Cron job untuk backup harian
  - Configure Laravel Storage untuk Cloudinary (foto)
  - Setup local storage untuk backup database
  - Setup environment variables (.env)
  - Jalankan php artisan migrate dan db:seed

- Smoke-test path:
  1. Login sebagai Admin
  2. Lihat backup terakhir di dashboard
  3. Login sebagai Petugas
  4. Tambah barang baru dengan foto
  5. Tambah barang baru tanpa foto
  6. Edit barang yang sudah ada
  7. Hapus barang (verify soft delete, item tetap ada di database)
  8. Login sebagai Ketua RT
  9. Lihat Dashboard
  10. Lihat daftar barang
  11. Cari barang
  12. Lihat detail barang
  13. Export data
  14. Backup database (Admin)
  15. Restore database dari backup (Admin)
