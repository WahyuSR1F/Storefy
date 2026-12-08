# Implementation Plan: Sistem Manajemen Inventaris RT

- Spec: spec.md
- Status: review

## Design summary

Sistem manajemen inventaris terpusat dengan backend Laravel dan frontend Vue 3 + Inertia.js. Petugas dapat menambah barang dengan foto dan informasi detail, Ketua RT dapat melihat dan mencari barang. Hak akses berbasis peran (Petugas: CRUD, Ketua RT: Read + Search). Foto disimpan di Cloudinary dengan abstraksi Laravel Storage untuk fleksibilitas masa depan. Database MySQL dengan backup otomatis harian. Audit trail mencatat semua perubahan data. Grouped items dengan quantity field.

## Architecture and data flow

### High-level architecture

```
┌─────────────────┐
│   Client Devices│
│  (Petugas/Ketua)│
└────────┬────────┘
         │ HTTPS
         ↓
┌─────────────────────────────────────┐
│      Laravel Backend                │
│  - API Routes                       │
│  - Controllers                      │
│  - Business Logic                   │
│  - Authentication (Breeze)          │
│  - Storage (Cloudinary abstraction) │
│  - Backup Cron Job                  │
└────────┬────────────────────────────┘
         │
         ├──────────────┬──────────────────┐
         ↓              ↓                  ↓
    ┌─────────┐   ┌──────────┐      ┌──────────┐
    │ MySQL   │   │ Cloudinary│      │ Cron Job │
    │ Database│   │ Photo    │      │ Backup   │
    │ (<$10)  │   │ Storage  │      │ Daily    │
    └─────────┘   └──────────┘      └──────────┘
```

### Data flow: Add Item

```
1. Petugas taps "Tambah Barang"
2. Camera opens → Take photo
3. Photo preview appears
4. Form appears with photo preview
5. Petugas fills form (name, category, quantity, etc.)
6. Petugas taps "Simpan"
7. Backend validates data
8. Backend creates item record in database
9. Backend uploads photo to Cloudinary (if provided)
10. Backend saves item with photo_path
11. Backend returns success response
12. Frontend shows success message and redirects
```

### Data flow: Search Item

```
1. Ketua RT taps "Daftar Barang"
2. Frontend requests items list
3. Backend queries database with search filters
4. Backend returns filtered items
5. Frontend displays list with thumbnails
```

### Data flow: Edit Item

```
1. Petugas taps item in list
2. Modal opens with item details
3. Petugas changes fields
4. Petugas taps "Simpan"
5. Backend validates data
6. Backend updates item record
7. Backend records change in audit trail
8. Backend returns success response
9. Frontend shows success message and closes modal
```

### Data flow: Backup

```
1. Cron job runs daily at 2 AM
2. Backend runs php artisan inventory:backup:database
3. Backend creates SQL backup file
4. Backend uploads backup to Cloudinary
5. Backend deletes backups older than 7 days
```

## Data model and migrations

### Users table (Laravel Breeze)

```sql
CREATE TABLE users (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('petugas', 'ketua_rt') NOT NULL DEFAULT 'ketua_rt',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);
```

### Categories table

```sql
CREATE TABLE categories (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);
```

### Items table

```sql
CREATE TABLE items (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NULL,
    category_id BIGINT UNSIGNED NOT NULL,
    name VARCHAR(255) NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    condition VARCHAR(255) NULL,
    location VARCHAR(255) NULL,
    description TEXT NULL,
    photo_path VARCHAR(255) NULL,
    deleted_at TIMESTAMP NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE,
    INDEX idx_name (name),
    INDEX idx_deleted_at (deleted_at)
);
```

### Item_histories table (audit trail)

```sql
CREATE TABLE item_histories (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    item_id BIGINT UNSIGNED NOT NULL,
    field VARCHAR(255) NOT NULL,
    old_value TEXT NULL,
    new_value TEXT NULL,
    user_id BIGINT UNSIGNED NOT NULL,
    created_at TIMESTAMP NULL,
    FOREIGN KEY (item_id) REFERENCES items(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_item_id (item_id),
    INDEX idx_created_at (created_at)
);
```

### Migrations

1. `create_users_table` (from Laravel Breeze)
2. `create_categories_table`
3. `create_items_table`
4. `create_item_histories_table`
5. `create_backup_files_table` (optional, untuk tracking backup)

### Seeders

1. `CategorySeeder` - Seed 5 default categories
2. `UserSeeder` - Seed 2 users (Petugas, Ketua RT)
3. `ItemSeeder` - Seed sample items for demo

## Routes / interfaces / contracts

### API Routes

| Route | Method | Controller | Purpose | Authorization |
|-------|--------|------------|---------|---------------|
| `/login` | GET | LoginController | Show login form | Public |
| `/login` | POST | LoginController | Handle login | Public |
| `/logout` | POST | LogoutController | Handle logout | Authenticated |
| `/dashboard` | GET | DashboardController | Show dashboard stats | Authenticated |
| `/items` | GET | ItemController | List all items | Authenticated |
| `/items` | POST | ItemController | Create new item (with optional photo) | Petugas |
| `/items/{id}` | GET | ItemController | Show single item | Authenticated |
| `/items/{id}` | PUT | ItemController | Update item | Petugas |
| `/items/{id}` | DELETE | ItemController | Delete item (soft delete) | Petugas |
| `/items/search` | GET | ItemController | Search items | Authenticated |
| `/export` | GET | ExportController | Export JSON | Authenticated |
| `/backups` | GET | BackupController | List backups | Admin |
| `/backups/create` | POST | BackupController | Manual backup | Admin |
| `/backups/{id}/download` | GET | BackupController | Download backup file | Admin |
| `/backups/restore` | POST | RestoreController | Restore from backup | Admin |

**Note:** Photo upload dilakukan sebagai bagian dari POST /items (field photo). Tidak ada endpoint terpisah untuk upload foto.

### Frontend Pages

| Page | Purpose | Component | Access |
|------|---------|-----------|--------|
| `Login.vue` | Login page | Inertia page | Public |
| `Dashboard.vue` | Dashboard stats | Inertia page | Authenticated |
| `Inventory.vue` | Item list with search | Inertia page | Authenticated |
| `AddItem.vue` | Add item form (with photo upload) | Inertia page | Petugas |
| `EditItem.vue` | Edit item form | Inertia page | Petugas |
| `ItemDetail.vue` | Item details modal | Inertia page | Authenticated |
| `Export.vue` | Export data | Inertia page | Authenticated |
| `Backup.vue` | Backup management | Inertia page | Admin |
| `Restore.vue` | Restore backup | Inertia page | Admin |

### Storage Configuration

```php
// config/filesystems.php
'cloudinary' => [
    'driver' => 'cloudinary',
    'api_key' => env('CLOUDINARY_API_KEY'),
    'api_secret' => env('CLOUDINARY_API_SECRET'),
    'cloud_name' => env('CLOUDINARY_CLOUD_NAME'),
],
```

```php
// config/inventory.php
return [
    'categories' => [
        'furniture' => 'Furniture',
        'electronics' => 'Electronics',
        'tools' => 'Tools',
        'supplies' => 'Supplies',
        'other' => 'Other',
    ],
    'photo' => [
        'max_size' => 5 * 1024 * 1024, // 5MB
        'allowed_types' => ['image/jpeg', 'image/png', 'image/webp'],
    ],
    'backup' => [
        'retention_days' => 7,
        'frequency' => 'daily',
    ],
];
```

## UI states and interactions

### Add Item Flow

**States:**
1. Empty state: "Tambah Barang" button visible
2. Camera state: Camera opens, take photo
3. Preview state: Photo preview appears, "Lanjutkan" button
4. Form state: Form appears with photo preview
5. Loading state: Saving data...
6. Success state: Success message, redirect to Dashboard
7. Error state: Error message, show form again

**Interactions:**
- Tap "Tambah Barang" → Camera opens
- Tap "Ambil Foto" → Take photo
- Tap "Ambil dari Galeri" → File picker opens
- Tap "Lanjutkan" → Form appears
- Tap "Simpan" → Submit form
- Tap "Batal" → Cancel and return to list

### Item List Flow

**States:**
1. Empty state: "Belum ada barang" message
2. Loading state: Fetching items...
3. List state: Show items with thumbnails
4. Search state: Show filtered results
5. Error state: Error message

**Interactions:**
- Tap "Daftar Barang" → Show list
- Tap search bar → Show search input
- Type in search → Filter list in real-time
- Tap item → Open modal with details
- Tap "Kembali" → Close modal

### Edit Item Flow

**States:**
1. Empty state: "Edit Barang" button visible
2. Loading state: Fetching item...
3. Form state: Show item details with edit fields
4. Loading state: Saving changes...
5. Success state: Success message, redirect to list
6. Error state: Error message, show form again

**Interactions:**
- Tap item in list → Open modal
- Tap "Edit" → Show edit form
- Change fields → Update form
- Tap "Simpan" → Submit changes
- Tap "Batal" → Cancel and close modal

### Dashboard Flow

**States:**
1. Empty state: No items yet
2. Loading state: Fetching stats...
3. Stats state: Show total items and category summary
4. Error state: Error message

**Interactions:**
- Tap "Daftar Barang" → Show item list
- Tap "Tambah Barang" → Show add item form

## Authorization and validation

### Role-Based Access Control

```php
// Middleware: role('petugas'), role('ketua_rt'), role('admin')

// Policy: ItemPolicy
public function create(User $user): bool
{
    return in_array($user->role, ['petugas', 'admin']);
}

public function update(User $user, Item $item): bool
{
    return in_array($user->role, ['petugas', 'admin']);
}

public function delete(User $user, Item $item): bool
{
    return in_array($user->role, ['petugas', 'admin']);
}

public function forceDelete(User $user, Item $item): bool
{
    return $user->role === 'admin';
}

public function restore(User $user, Item $item): bool
{
    return $user->role === 'admin';
}

public function view(User $user, Item $item): bool
{
    return true; // Both roles can view
}

public function viewAny(User $user): bool
{
    return true; // Both roles can view list
}

// Policy: BackupPolicy
public function create(User $user): bool
{
    return $user->role === 'admin';
}

public function restore(User $user): bool
{
    return $user->role === 'admin';
}

public function view(User $user): bool
{
    return $user->role === 'admin';
}
```

### Soft Delete Implementation

```php
// Item model
use Illuminate\Database\Eloquent\SoftDeletes;

class Item extends Model
{
    use HasFactory, SoftDeletes;
}

// Query: Exclude soft deleted items by default
Item::whereNull('deleted_at')->get();

// Query: Include soft deleted items
Item::withTrashed()->get();

// Query: Only soft deleted items
Item::onlyTrashed()->get();
```

### Search Implementation

```php
// Search query with case-insensitive LIKE
public function search(Request $request)
{
    $query = Item::query()
        ->whereNull('deleted_at')
        ->with('category');

    if ($request->filled('search')) {
        $search = $request->input('search');
        $query->where(function ($q) use ($search) {
            $q->whereRaw('LOWER(name) LIKE ?', ['%'.strtolower($search).'%'])
              ->orWhereRaw('LOWER(description) LIKE ?', ['%'.strtolower($search).'%']);
        });
    }

    if ($request->filled('category_id')) {
        $query->where('category_id', $request->input('category_id'));
    }

    return $query->paginate(20);
}
```

### Dashboard Stats Queries

```php
public function getStats()
{
    return [
        'total_items' => Item::whereNull('deleted_at')->count(),
        'total_quantity' => Item::whereNull('deleted_at')->sum('quantity'),
        'by_category' => Item::whereNull('deleted_at')
            ->selectRaw('category_id, COUNT(*) as count, SUM(quantity) as total_quantity')
            ->with('category')
            ->groupBy('category_id')
            ->get(),
        'last_updated' => Item::whereNull('deleted_at')->max('updated_at'),
    ];
}
```

### Validation Rules

```php
// CreateItemRequest
'name' => ['required', 'string', 'max:255'],
'category_id' => ['required', 'exists:categories,id'],
'quantity' => ['required', 'integer', 'min:1'],
'condition' => ['nullable', 'string', 'max:255'],
'location' => ['nullable', 'string', 'max:255'],
'description' => ['nullable', 'string'],
'photo' => ['nullable', 'file', 'max:5120', 'mimes:jpeg,png,webp'],

// UpdateItemRequest
'name' => ['sometimes', 'required', 'string', 'max:255'],
'category_id' => ['sometimes', 'required', 'exists:categories,id'],
'quantity' => ['sometimes', 'required', 'integer', 'min:1'],
'condition' => ['nullable', 'string', 'max:255'],
'location' => ['nullable', 'string', 'max:255'],
'description' => ['nullable', 'string'],
'photo' => ['nullable', 'file', 'max:5120', 'mimes:jpeg,png,webp'],  // Only for creation
```

### Authorization Middleware

```php
// app/Http/Middleware/RoleMiddleware.php
class RoleMiddleware
{
    public function handle($request, Closure $next, string $role)
    {
        if (!auth()->check() || auth()->user()->role !== $role) {
            abort(403, 'Unauthorized');
        }
        return $next($request);
    }
}
```

## File changes

| Path | Change | Reason |
|------|--------|--------|
| `config/filesystems.php` | Add Cloudinary disk | Store photos |
| `config/inventory.php` | Add inventory config | Categories, photo settings, backup settings |
| `app/Models/Category.php` | Create Category model | Manage categories |
| `app/Models/Item.php` | Create Item model (with SoftDeletes) | Manage items with relationships |
| `app/Models/ItemHistory.php` | Create ItemHistory model | Audit trail |
| `database/migrations/xxxx_create_categories_table.php` | Create categories table | Store categories |
| `database/migrations/xxxx_create_items_table.php` | Create items table (with deleted_at) | Store items |
| `database/migrations/xxxx_create_item_histories_table.php` | Create item_histories table | Audit trail |
| `database/seeders/CategorySeeder.php` | Create CategorySeeder | Seed default categories |
| `database/seeders/UserSeeder.php` | Create UserSeeder | Seed test users (admin, petugas, ketua_rt) |
| `database/seeders/ItemSeeder.php` | Create ItemSeeder | Seed sample items |
| `app/Http/Requests/CreateItemRequest.php` | Create request | Validate item creation |
| `app/Http/Requests/UpdateItemRequest.php` | Create request | Validate item updates |
| `app/Policies/ItemPolicy.php` | Create policy | Authorization |
| `app/Policies/BackupPolicy.php` | Create policy | Authorization for backup |
| `app/Http/Middleware/RoleMiddleware.php` | Create middleware | Role-based access |
| `app/Http/Controllers/ItemController.php` | Create controller | Handle item requests |
| `app/Http/Controllers/DashboardController.php` | Create controller | Handle dashboard stats |
| `app/Http/Controllers/ExportController.php` | Create controller | Handle JSON export |
| `app/Http/Controllers/BackupController.php` | Create controller | Handle backup/restore |
| `app/Services/InventoryService.php` | Create service | Business logic |
| `app/Services/PhotoService.php` | Create service | Photo upload/download |
| `app/Services/BackupService.php` | Create service | Backup logic |
| `routes/web.php` | Add inventory routes | Define API endpoints |
| `resources/js/pages/Dashboard.vue` | Create dashboard page | Show stats |
| `resources/js/pages/Inventory.vue` | Create inventory page | Show item list |
| `resources/js/pages/AddItem.vue` | Create add item page | Add new items (with photo upload) |
| `resources/js/pages/EditItem.vue` | Create edit item page | Edit items |
| `resources/js/pages/ItemDetail.vue` | Create detail page | Show item details |
| `resources/js/pages/Export.vue` | Create export page | Export JSON |
| `resources/js/pages/Backup.vue` | Create backup page | Backup management |
| `resources/js/pages/Restore.vue` | Create restore page | Restore backup |
| `app/Console/Commands/BackupDatabaseCommand.php` | Create command | Daily backup |
| `app/Console/Commands/RestoreDatabaseCommand.php` | Create command | Restore database |
| `app/Console/Commands/VerifyBackupCommand.php` | Create command | Verify backup integrity |
| `tests/Feature/ItemManagementTest.php` | Create test | Test item CRUD |
| `tests/Feature/AuthTest.php` | Create test | Test authentication |
| `tests/Feature/BackupTest.php` | Create test | Test backup/restore |
| `tests/Feature/SoftDeleteTest.php` | Create test | Test soft delete |
| `tests/Unit/ItemTest.php` | Create test | Test Item model |

## Test strategy

| Requirement | Test | Expected result |
|-------------|------|-----------------|
| FR-001, FR-002, FR-021 | AuthTest | Admin, Petugas, Ketua RT dapat login |
| FR-003, FR-004, FR-005 | ItemManagementTest | Petugas dapat tambah/edit/hapus, Ketua RT hanya bisa lihat |
| FR-006, FR-007, FR-008 | ItemSearchTest | Pencarian dan detail barang berfungsi |
| FR-009, FR-010, FR-011, FR-012 | PhotoUploadTest | Foto dapat diupload, opsional, thumbnail ditampilkan |
| FR-013, FR-014 | DashboardTest | Kategori default dan dashboard berfungsi |
| FR-015 | AuditTrailTest | Perubahan tercatat dalam audit trail |
| FR-016, FR-017, FR-018, FR-023, FR-024 | BackupTest | Backup otomatis, manual, dan notification berfungsi |
| FR-019, FR-020, FR-025 | RestoreTest | Restore berfungsi dengan confirmation |
| FR-022 | SoftDeleteTest | Soft delete menyimpan data, restore dapat mengembalikan data |
| FR-006 | AuthorizationTest | Ketua RT tidak dapat akses edit/delete |
| FR-021 | AdminAuthorizationTest | Admin dapat akses backup/restore |

## Risks and rollback

### Risks

| Risk | Likelihood | Impact | Mitigation |
|------|------------|--------|------------|
| Cloudinary cost growth | Medium | Low | Upload preset max 2MB, monitor usage, set alerts |
| Database hosting downtime | Low | Medium | Choose reliable hosting, daily backup |
| Photo upload failure | Medium | Medium | Retry logic (3x), rollback item creation |
| Edit/delete errors | High | Low | Audit trail, soft delete (restore possible) |
| User adoption | Medium | High | Simple UI, training, documentation |
| Backup failure | Low | High | Daily backup, success notification, retry logic |
| Restore data loss | Low | High | Confirmation dialog, backup timestamp display |
| Authorization bypass | Medium | High | Explicit checks, comprehensive tests |
| Search performance | Medium | Medium | Database indexes, pagination (20 items/page) |
| Audit trail growth | Medium | Low | Archive after 1 year, delete after 3 years |
| Network outage during photo upload | Medium | High | Atomic transaction, rollback on failure |

### Rollback

| Scenario | Rollback Plan |
|----------|---------------|
| Database migration error | Rollback migration, restore from backup |
| Cloudinary integration failure | Switch to local storage (temporary) |
| Backup failure | Restore from previous backup or JSON export |
| Auth not working | Reset passwords, verify Laravel Breeze setup |
| UI not working | Rebuild frontend assets, check Vite config |
| Restore failure | Use manual backup, contact support |
| Search performance issues | Add indexes, optimize queries |
| Photo upload failure | Retry logic, show clear error message |

## Implementation sequence

1. Setup Cloudinary integration (photos only)
2. Create database migrations (categories, items with deleted_at, item_histories)
3. Create models and relationships (with SoftDeletes)
4. Create seeders (categories, users with admin role, items)
5. Create request classes (validation)
6. Create policies (ItemPolicy, BackupPolicy)
7. Create controllers (API endpoints)
8. Create service classes (business logic)
9. Create frontend pages (Inertia)
10. Create backup command, service, and verification
11. Create restore command with confirmation
12. Write tests (CRUD, auth, backup, soft delete, authorization)
13. Run all tests and format code (Laravel Pint)
14. Manual smoke tests
15. Deploy to staging
16. Train users
17. Deploy to production
18. Monitor and iterate

## Database retention policy

| Table | Retention |
|-------|-----------|
| items | Forever (soft deleted items stay in database) |
| categories | Forever |
| users | Forever |
| item_histories | Archive after 1 year, delete after 3 years |
| backup_files | 7 days |

## Photo storage strategy

1. Upload photo to Cloudinary
2. Get public URL from Cloudinary
3. Save public URL in items.photo_path
4. Thumbnail automatically generated by Cloudinary
5. No local storage for photos (only URL)
6. Max file size: 2MB (compressed by Cloudinary upload preset)
7. Allowed formats: JPEG, PNG, WebP

## Backup storage strategy

1. Database backup: SQL file stored in `storage/app/public/backups/`
2. Backup location: `backup_YYYYMMDD_HHMMSS.sql`
3. Retention: 7 days
4. Automatic: Cron job daily at 2 AM
5. Manual: User can trigger via API (Admin only)
6. Download: `/backups/{id}/download` endpoint
7. Verification: Check file size and create checksum
8. Retry logic: Retry 3 times on failure
9. Success notification: Send email or log message
10. Test restore: Weekly test restore on test database
11. Storage: Local storage (free, no external service)

## Photo upload flow

1. Petugas taps "Tambah Barang"
2. Camera opens (or gallery picker)
3. Petugas selects/takes photo
4. Photo preview appears (optional to skip)
5. Form appears with all fields
6. Petugas fills: name, category, quantity, condition, location, description
7. Petugas taps "Simpan"
8. Backend validates form data
9. Backend uploads photo to Cloudinary (if provided)
10. Backend creates item record with photo_path
11. Backend records creation in audit trail
12. Backend returns success response
13. Frontend shows success message and redirects to Dashboard

**Note:** Photo upload happens atomically with item creation. If photo upload fails, item creation is rolled back.
