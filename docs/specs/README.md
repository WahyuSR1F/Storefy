# Specification Index

This directory contains specifications for features in the Storefy application.

## Features

### 001-inventory-management
**Status:** review

**Description:** Sistem Manajemen Inventaris RT

**Pages:**
- Login (admin, petugas, ketua_rt)
- Dashboard (stats overview)
- Inventory (item list with search and pagination)
- Add Item (camera + form with photo upload)
- Edit Item (form)
- Item Detail (modal)
- Export Data (JSON)
- Backup Management (Admin only)
- Restore Backup (Admin only with confirmation)

**Key Features:**
- Role-based access control (Admin: Full, Petugas: CRUD, Ketua RT: Read + Search)
- Cloudinary photo storage (max 2MB, compressed)
- Grouped items with quantity
- Soft delete (deleted_at column)
- Audit trail for all changes
- Automatic daily database backup (local storage)
- Backup verification and retry logic
- Manual JSON export
- Restore with confirmation dialog
- Search with case-insensitive LIKE and indexes
- Dashboard with stats queries

**Database Tables:**
- users (with admin, petugas, ketua_rt roles)
- categories
- items (with deleted_at column)
- item_histories (with indexes)

**Tech Stack:**
- Backend: Laravel 12 + PHP 8.2
- Frontend: Vue 3 + Inertia.js
- Database: MySQL
- Photo Storage: Cloudinary
- Backup Storage: Local (storage/app/public/backups/)

**Cost Estimate:** ~$5.55-10.55/month (MySQL hosting + Cloudinary)

**Task Count:** 55 tasks

## Status Convention

- **draft:** Specification written, awaiting approval
- **review:** Specification reviewed, awaiting final approval
- **approved:** Specification approved, ready for implementation
- **in_progress:** Implementation in progress
- **complete:** Implementation complete
- **verified:** Implementation complete and verified

## Related Documents

- `spec.md`: Detailed requirements and acceptance criteria (FR-001 through FR-025)
- `plan.md`: Technical design and implementation plan
- `tasks.md`: Task breakdown and verification steps (55 tasks)
- `design-system.md`: Design system — warna biru-putih RS, tipografi, komponen, dark mode (source of truth UI)
- `final-review.md`: Final review findings and recommendations

## Process

1. Feature request
2. Problem analysis and user journey
3. Solution evaluation
4. Specification writing (`spec.md`)
5. Implementation planning (`plan.md`)
6. Task breakdown (`tasks.md`)
7. Final review (`final-review.md`)
8. Apply fixes and get approval
9. Implementation
10. Testing and verification
11. Deployment
12. Training and monitoring

## Key Decisions

- **Soft Delete:** Use Laravel SoftDeletes trait with deleted_at column
- **Backup Storage:** Local storage (free) instead of Cloudinary
- **Photo Upload:** Single endpoint (POST /items with photo field)
- **Admin Role:** Separate role in users table (ENUM: admin, petugas, ketua_rt)
- **Search:** Case-insensitive LIKE with database indexes
- **Pagination:** 20 items per page

## Notes

- All specifications follow the Spec-Driven Development (SDD) workflow
- Requirements are identified uniquely (FR-001 through FR-025)
- Acceptance criteria use Given/When/Then format
- Business rules are clearly defined (BR-001 through BR-015)
- Data and privacy considerations are addressed
- Error and edge states are documented
- Outcome measures and validation methods are specified
- Final review completed and fixes applied
- Awaiting explicit approval to proceed to implementation (T-001)
