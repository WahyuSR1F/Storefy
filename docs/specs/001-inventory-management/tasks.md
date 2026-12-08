# Tasks: Sistem Manajemen Inventaris RT

- Spec: spec.md
- Plan: plan.md
- Status: review

| ID | Task | Requirements | Verification | Status |
|---|---|---|---|---|
| T-001 | Setup Cloudinary Laravel SDK and configure filesystem (photos only) | FR-012 | `composer show cloudinary/laravel-cloudinary`, `php artisan config:show filesystems disks` | todo |
| T-002 | Create Category model with relationships | FR-013 | `php artisan tinker --execute 'Category::count();'` | todo |
| T-003 | Create CategorySeeder to seed 5 default categories | FR-013 | Run seeder, verify categories in database | todo |
| T-004 | Create items table migration with deleted_at column and indexes | FR-022 | Run migration, verify table structure with deleted_at | todo |
| T-005 | Create item_histories table migration with indexes | FR-015 | Run migration, verify table structure | todo |
| T-006 | Create ItemSeeder to seed sample items | FR-013 | Run seeder, verify items in database | todo |
| T-007 | Create CreateItemRequest with validation rules (name, category_id, quantity, condition, location, description, photo) | FR-003, FR-010 | Test validation with invalid data | todo |
| T-008 | Create UpdateItemRequest with validation rules | FR-004, FR-010 | Test validation with invalid data | todo |
| T-009 | Create ItemPolicy with soft delete and admin role support | FR-006, FR-021, FR-022 | Test authorization with different roles | todo |
| T-010 | Create RoleMiddleware for role-based access (petugas, ketua_rt, admin) | FR-021 | Test middleware with different roles | todo |
| T-011 | Create ItemController with CRUD methods (create with photo, update, soft delete) | FR-003, FR-004, FR-005 | Test API endpoints with Postman or curl | todo |
| T-012 | Create DashboardController with stats logic (total, by category, last updated) | FR-014 | Test API endpoint returns correct stats | todo |
| T-013 | Create ExportController with JSON export logic | FR-018 | Test JSON export downloads correctly | todo |
| T-014 | Create BackupController with backup, list, download, restore methods | FR-016, FR-019, FR-020 | Test backup and restore endpoints | todo |
| T-015 | Create InventoryService with business logic | FR-003, FR-004, FR-015 | Test service methods | todo |
| T-016 | Create PhotoService for upload/download logic (Cloudinary) | FR-011, FR-012 | Test photo upload and thumbnail display | todo |
| T-017 | Create BackupService for backup logic (local storage) | FR-016, FR-017, FR-023, FR-024 | Test backup service methods | todo |
| T-018 | Add inventory routes to web.php (including backup routes for admin) | FR-003, FR-004, FR-005, FR-014, FR-018, FR-019, FR-020, FR-021 | Test routes with `php artisan route:list` | todo |
| T-019 | Create Login.vue page with Inertia | FR-001, FR-002, FR-021 | Test login page loads correctly | todo |
| T-020 | Create Dashboard.vue page with stats (total, by category, last updated) | FR-014 | Test dashboard shows correct stats | todo |
| T-021 | Create Inventory.vue page with item list, search, and pagination | FR-007, FR-008 | Test search and list display | todo |
| T-022 | Create AddItem.vue page with camera and form (with photo upload) | FR-003, FR-009, FR-010 | Test add item flow with and without photo | todo |
| T-023 | Create EditItem.vue page with form | FR-004 | Test edit item flow | todo |
| T-024 | Create ItemDetail.vue page with modal | FR-008 | Test detail modal displays correctly | todo |
| T-025 | Create Export.vue page with JSON export button | FR-018 | Test JSON export downloads correctly | todo |
| T-026 | Create Backup.vue page with backup list and create button (Admin) | FR-016, FR-021 | Test backup page loads correctly | todo |
| T-027 | Create Restore.vue page with restore confirmation dialog (Admin) | FR-019, FR-025 | Test restore functionality with confirmation | todo |
| T-028 | Create BackupDatabaseCommand for daily backups (with retry and verification) | FR-016, FR-023, FR-024 | Test command runs successfully | todo |
| T-029 | Create RestoreDatabaseCommand for database restore | FR-019, FR-020 | Test restore command runs successfully | todo |
| T-030 | Create VerifyBackupCommand for backup integrity check | FR-024 | Test backup verification | todo |
| T-031 | Configure Cron job for daily backups | FR-016 | Verify Cron runs daily at 2 AM | todo |
| T-032 | Create ItemManagementTest for CRUD operations (with soft delete) | FR-003, FR-004, FR-005 | Run test and verify all pass | todo |
| T-033 | Create AuthTest for login/logout with all roles (admin, petugas, ketua_rt) | FR-001, FR-002, FR-006, FR-021 | Run test and verify all pass | todo |
| T-034 | Create BackupTest for backup and restore (with verification) | FR-016, FR-017, FR-018, FR-019, FR-020, FR-023, FR-024 | Run test and verify all pass | todo |
| T-035 | Create ItemTest for Item model, relationships, and SoftDeletes | FR-003, FR-015, FR-022 | Run test and verify all pass | todo |
| T-036 | Create PhotoUploadTest for photo functionality | FR-009, FR-010, FR-011, FR-012 | Run test and verify all pass | todo |
| T-037 | Create DashboardTest for stats queries | FR-014 | Run test and verify all pass | todo |
| T-038 | Create SearchTest for search functionality | FR-007 | Run test and verify all pass | todo |
| T-039 | Create AuthorizationTest for role-based access control | FR-006, FR-021 | Run test and verify all pass | todo |
| T-040 | Create SoftDeleteTest for soft delete and restore | FR-022 | Run test and verify all pass | todo |
| T-041 | Run all tests and verify 100% pass rate | FR-003 through FR-025 | Run `php artisan test` and verify all pass | todo |
| T-042 | Run Laravel Pint to format all PHP files | NFR-008 | Run `vendor/bin/pint --dirty` and verify no errors | todo |
| T-043 | Test add item flow end-to-end (with and without photo) | FR-003, FR-009, FR-010 | Manual smoke test | todo |
| T-044 | Test edit item flow end-to-end | FR-004 | Manual smoke test | todo |
| T-045 | Test soft delete flow end-to-end (delete, verify in DB, restore) | FR-005, FR-022 | Manual smoke test | todo |
| T-046 | Test search and list flow end-to-end | FR-007, FR-008 | Manual smoke test | todo |
| T-047 | Test dashboard flow end-to-end | FR-014 | Manual smoke test | todo |
| T-048 | Test backup and restore flow end-to-end | FR-016, FR-017, FR-018, FR-019, FR-020, FR-023, FR-024, FR-025 | Manual smoke test | todo |
| T-049 | Test authorization with all roles (admin, petugas, ketua_rt) | FR-006, FR-021 | Manual test | todo |
| T-050 | Deploy to staging environment | FR-003 through FR-025 | Deploy and verify all features work | todo |
| T-051 | Train Petugas RT on how to use the app | FR-003, FR-004, FR-005, FR-009, FR-010 | Verify Petugas can add/edit/delete items | todo |
| T-052 | Train Ketua RT on how to use the app | FR-006, FR-007, FR-008, FR-014 | Verify Ketua RT can view and search items | todo |
| T-053 | Train Admin on backup and restore procedures | FR-016, FR-019, FR-020, FR-021 | Verify Admin can backup and restore | todo |
| T-054 | Deploy to production environment | FR-003 through FR-025 | Deploy and verify all features work | todo |
| T-055 | Monitor app performance and collect feedback | FR-001 through FR-025 | Collect feedback and iterate | todo |

## Task Dependencies

```
T-001 (Cloudinary setup)
  ↓
T-002 (Category model) → T-003 (CategorySeeder) → T-037 (DashboardTest)
  ↓
T-004 (items migration with deleted_at) → T-005 (item_histories migration) → T-006 (ItemSeeder) → T-035 (ItemTest)
  ↓
T-007 (CreateItemRequest) → T-011 (ItemController) → T-032 (ItemManagementTest)
  ↓
T-008 (UpdateItemRequest) → T-011 (ItemController) → T-032 (ItemManagementTest)
  ↓
T-009 (ItemPolicy) → T-010 (RoleMiddleware) → T-033 (AuthTest), T-039 (AuthorizationTest)
  ↓
T-011 (ItemController) → T-021 (Inventory.vue) → T-038 (SearchTest), T-046 (Inventory smoke test)
  ↓
T-012 (DashboardController) → T-020 (Dashboard.vue) → T-037 (DashboardTest), T-047 (Dashboard smoke test)
  ↓
T-013 (ExportController) → T-025 (Export.vue) → T-034 (BackupTest)
  ↓
T-014 (BackupController) → T-026 (Backup.vue), T-027 (Restore.vue) → T-034 (BackupTest), T-048 (Backup smoke test)
  ↓
T-015 (InventoryService) → T-011 (ItemController)
  ↓
T-016 (PhotoService) → T-011 (ItemController) → T-022 (AddItem.vue) → T-036 (PhotoUploadTest), T-043 (Add item smoke test)
  ↓
T-017 (BackupService) → T-028 (BackupDatabaseCommand) → T-031 (Cron job) → T-034 (BackupTest), T-048 (Backup smoke test)
  ↓
T-019 (Login.vue) → T-033 (AuthTest)
  ↓
T-023 (EditItem.vue) → T-032 (ItemManagementTest) → T-044 (Edit item smoke test)
  ↓
T-024 (ItemDetail.vue) → T-038 (SearchTest), T-046 (Inventory smoke test)
  ↓
T-028 (BackupDatabaseCommand) → T-048 (Backup smoke test)
  ↓
T-029 (RestoreDatabaseCommand) → T-048 (Backup smoke test)
  ↓
T-030 (VerifyBackupCommand) → T-034 (BackupTest)
  ↓
T-032 through T-040 (All tests) → T-041 (Run all tests)
  ↓
T-043 through T-049 (Manual smoke tests) → T-050 (Staging deploy) → T-054 (Production deploy)
  ↓
T-051 (Petugas training) → T-052 (Ketua RT training) → T-053 (Admin training) → T-055 (Monitoring)
```

## Task Execution Order

1. T-001: Setup Cloudinary
2. T-002 through T-006: Create models, migrations, seeders
3. T-007 through T-010: Create requests, policies, middleware
4. T-011 through T-018: Create controllers, services, routes
5. T-019 through T-027: Create frontend pages
6. T-028 through T-031: Create backup/restore commands and configure Cron
7. T-032 through T-040: Create tests
8. T-041 through T-042: Run all tests and format code
9. T-043 through T-049: Manual smoke tests
10. T-050: Deploy to staging
11. T-051 through T-053: Train users
12. T-054: Deploy to production
13. T-055: Monitor and iterate

## Definition of Done for Each Task

- [ ] Code is written according to Laravel conventions
- [ ] Code is formatted with Laravel Pint
- [ ] Tests are written and passing
- [ ] Manual testing confirms functionality
- [ ] Documentation is updated if needed
- [ ] No breaking changes to existing code
- [ ] Code is reviewed (if applicable)

## Risk Mitigation Tasks

- T-009: Create ItemPolicy early to prevent authorization issues
- T-010: Create RoleMiddleware early to prevent authorization issues
- T-016: Create PhotoService early to prevent photo upload issues
- T-017: Create BackupService early to prevent backup issues
- T-028: Create BackupDatabaseCommand early to prevent Cron issues
- T-030: Create VerifyBackupCommand early to prevent backup verification issues
- T-032 through T-040: Write tests early to catch bugs early
- T-043 through T-049: Manual smoke tests to catch UX issues early
- T-050: Deploy to staging before production
- T-051 through T-053: Train users before production

## Summary

- **Total tasks:** 55
- **Critical tasks:** 15 (T-001 through T-015)
- **High priority tasks:** 25 (T-001 through T-025)
- **Tests:** 9 test files
- **Smoke tests:** 7 scenarios
- **User training:** 3 roles (Admin, Petugas, Ketua RT)
