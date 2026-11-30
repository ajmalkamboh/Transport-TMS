# Goods Transport Management System (TMS) — Project Context & Agent Rules

Multi-Tenant SaaS **Goods Transport Management System (TMS)** built for freight, fleet, commercial booking (Bilty/LR), dispatch, workshop maintenance, spare-parts inventory, third-party vehicle owner settlements, and double-entry accounting (PKR / NTN / STRN / CNIC conventions).

---

## 1. Tech Stack & Runtime Environment

- **Backend:** PHP `^8.3`, Laravel `^13.8`, Livewire `^4.3`
- **PDF & Print:** `barryvdh/laravel-dompdf` `^3.1` + dedicated print Blade templates (`resources/views/print/*`)
- **Database:** MySQL 8.4 (`DB_DATABASE=tms_db`, `127.0.0.1:3306` on Laragon)
- **Testing:** PHPUnit `^12.5` (`158` feature/integration tests across `tests/Feature/`)
- **Frontend UI Theme:** **Falcon v3.25.0** (Bootstrap 5.3 + FontAwesome 6 + ECharts + List.js + Choices.js + Flatpickr)
  - Compiled assets live in `public/assets/` (`theme.min.css`, `theme-rtl.min.css`, `config.js`, `theme.min.js`) and `public/vendors/`.
  - Reference template copy resides in `falcon-v3.25.0/` at workspace root (read-only reference; do not delete).
  - Pagination is globally configured to Bootstrap 5 (`Paginator::useBootstrapFive()` in `AppServiceProvider` and `'pagination_theme' => 'bootstrap'` in `config/livewire.php`).

---

## 2. Architecture & Directory Map

### Service-First Domain Layer (`app/Services/`)
All business workflows, double-entry ledger postings, stock movements, and document sequence generation **must** go through domain services rather than raw Eloquent mutations inside Livewire components or controllers:

- **Tenancy, RBAC & SaaS:** `TenantContextService`, `TenantAuthorizationService`, `BranchAccessService`, `SubscriptionService`, `FeatureManagerService`, `AuditLogService`, `DocumentSequenceService`, `MasterDataService`, `FileStorageService`, `NotificationService`
- **Fleet, Fuel, Workshop & GPS:** `FleetManagementService`, `OwnerContractService`, `DriverOperationService`, `FuelManagementService`, `VehicleMaintenanceService`, `GpsTrackingService` (`Gps/GenericGpsProvider`, `TeltonikaGpsProvider`, `TraccarGpsProvider`)
- **Commercial (Order-to-Bilty):** `QuotationService`, `BookingService`, `ConsignmentService`, `FreightCalculationService`
- **Operations & Dispatch:** `TripPlanningService`, `TripDispatchService`, `TripExpenseService`, `DeliveryManagementService`
- **Finance, GL & Settlements:** `ChartOfAccountsService`, `GeneralLedgerService`, `AccountingIntegrationService`, `FinancialPeriodService`, `BillingAndReceivableService`, `BankManagementService`, `DriverAccountService`, `OwnerLedgerService`, `OwnerSettlementService`, `FinancialReportService`, `BusinessIntelligenceService`
- **Inventory & Procurement:** `InventoryService`, `ProcurementService`

### Livewire 4 Full-Page Managers (`app/Livewire/` + `resources/views/livewire/`)
Routes in `routes/web.php` render thin Blade wrappers (`resources/views/<module>/<section>/index.blade.php` extending `layouts.app`) that mount a Livewire manager:

- **Admin & Onboarding:** `Admin\UserManagement`, `Onboarding\SetupWizard`
- **SaaS (`super_admin`):** `Saas\TenantManager`, `Saas\PlanManager`, `Saas\BillingManager`
- **Fleet:** `Fleet\VehicleManager`, `Fleet\VehicleOwnerManager`, `Fleet\DriverManager`, `Fleet\FleetAlertsManager`, `Fleet\FuelManager`, `Fleet\WorkshopManager`
- **Commercial:** `Commercial\CustomerManager`, `Commercial\QuotationManager`, `Commercial\BookingManager`, `Commercial\ConsignmentManager`
- **Operations:** `Operations\TripManager`, `Operations\DeliveryManager`, `Operations\TripExpenseManager`
- **Finance:** `Finance\ChartOfAccountsManager`, `Finance\GeneralLedgerManager`, `Finance\CustomerBillingManager`, `Finance\BankManager`, `Finance\FinancialReportManager`, `Finance\DriverSettlementManager`, `Finance\OwnerSettlementManager`
- **Inventory:** `Inventory\InventoryItemManager`, `Inventory\WarehouseStockManager`, `Inventory\ProcurementManager`, `Inventory\StockLedgerManager`
- **Reports & Settings:** `Reports\ReportCenter`, `Settings\CompanyProfileManager`, `Settings\BranchManager`, `Settings\FinancialSettingsManager`, `Settings\MasterDataManager`

### Controllers & Specialized Portals (`app/Http/Controllers/`)
- `Auth\AuthController` — Login/logout (`/login`, `/logout`)
- `DashboardController` — Tenant executive dashboard (`/`, `/dashboard`)
- `Saas\SaasController` — Platform Super Admin governance (`/saas/*`)
- `PrintDocumentController` — 22 printable operational & accounting documents (`/print/*`)
- `ReportExportController` — CSV/Excel streaming & printable BI reports (`/reports/export`, `/reports/print`)
- `MobileDriverController` — Touch-optimized driver PWA (`/mobile/driver/*`, uses `layouts.mobile`)
- `CustomerPortalController` — Shipper/consignee tracking & invoice portal (`/portal/customer/*`)
- `VehicleOwnerPortalController` — Market-attached truck owner portal (`/portal/owner/*`)
- `BranchSwitchController` & `DocumentDownloadController` — Active branch session switching & tenant-verified private file streaming

---

## 3. Multi-Tenancy & Security Guardrails (CRITICAL)

1. **Tenant Global Scope (`App\Traits\BelongsToCompany`):**
   - Almost all tenant models use `BelongsToCompany`, which automatically filters queries by `TenantContextService::getCompanyId()` and sets `company_id` on `creating`.
   - When writing cross-branch or reporting queries with `Model::withoutGlobalScopes()`, **always** explicitly constrain `->where('company_id', $companyId)` AND `->whereNull('deleted_at')` (if soft-deleted, or call `Model::withoutGlobalScope('company')` instead of stripping `SoftDeletingScope`).

2. **Infinite Recursion Prevention in `TenantContextService::isSuperAdmin()`:**
   - `User` uses `BelongsToCompany`. **Never** call `auth()->check()` or `auth()->user()` unconditionally inside `TenantContextService` or any global scope!
   - Calling `auth()->check()` before the user is hydrated causes `SessionGuard` to run `User::find($id)`, re-triggering `BelongsToCompany` -> `isSuperAdmin()` -> `auth()->check()` until PHP memory is exhausted.
   - Always check `$this->isSuperAdmin` first and guard auth checks with `auth()->hasUser()`.

3. **Middleware Aliases (`bootstrap/app.php`):**
   - `tenant` -> `IdentifyTenant` (resolves `Company`, active `branch_id`, and `all_branches_access`)
   - `super_admin` -> `EnsureSuperAdmin` (`is_super_admin === true`, `company_id === null`)
   - `user.active` -> `EnsureUserIsActive`
   - `branch.access` -> `VerifyBranchAccess`
   - `feature:<slug>` -> `EnsureFeatureEnabled`

---

## 4. Database & Eloquent Schema Gotchas

Do **not** guess column names—verify against these project conventions before writing SQL / Eloquent queries:

- **Active Record Filtering Varies by Table:**
  - **Boolean `is_active` column:** `Branch`, `Warehouse`, `InventoryItem`, `InventoryCategory`, `Supplier`, `BankAccount`, `ChartOfAccount`, `SubscriptionPlan`, `MasterData`, `UnitOfMeasurement`.
  - **String `status` column (NO `is_active` column):**
    - `Company`, `User`: `'active'`, `'inactive'`, `'suspended'`
    - `Customer`, `VehicleOwner`, `FuelStation`, `FuelSupplier`, `FuelCard`: `'active'`, `'inactive'` (plus `'blacklisted'` / `'blocked'`)
    - `Vehicle`: `'available'`, `'on_trip'`, `'maintenance'`, `'inactive'`, `'retired'`
    - `Driver`: `'available'`, `'on_trip'`, `'on_leave'`, `'suspended'`, `'terminated'`
- **Column vs. Accessor Names (Use DB Columns in `where` / `select` / `sum`):**
  - `Consignment`: DB status column is `status` (**not** `delivery_status`).
  - `Trip`: DB status column is `trip_status` (`$trip->status` is an accessor; SQL queries must use `trip_status`).
  - `Customer`: DB code column is `customer_code` (**not** `code`).
  - `CustomerPayment`: DB date column is `receipt_date` (`payment_date` is an Eloquent accessor/mutator; SQL `whereDate`/`whereBetween` must use `receipt_date`).
  - `Vehicle`: DB odometer column is `current_odometer_km` (`current_odometer` is an accessor) and capacity is `payload_capacity_tons` (`capacity_tons` is an accessor).
  - `Driver`: DB CNIC column is `cnic_number` (`cnic` is an accessor).
- **MySQL 8.4 Migration Rule:**
  - Never drop a composite index whose leftmost column is `company_id` (or another FK column) before creating a replacement index with that FK column leftmost in a **separate** `Schema::table` block; otherwise MySQL raises `errno: 1553 Cannot drop index: needed in a foreign key constraint`.

---

## 5. Falcon v3.25.0 UI & Blade Rules (Mandatory)

Every view in `resources/views/` uses **Falcon v3.25.0** (Bootstrap 5.3). Follow these rules strictly whenever creating or editing Blade files:

1. **Zero Tailwind / Zero Legacy Classes:**
   - **Never** use Tailwind CSS classes (`flex`, `grid`, `px-4`, `text-gray-*`, `bg-slate-*`, `rounded-lg`, etc.) or load `cdn.tailwindcss.com`.
   - **Never** use Bootstrap Icons (`bi bi-*`); use **FontAwesome 6** (`<span class="fas fa-..."></span>` or `<i class="fas fa-..."></i>`).
2. **Falcon v3.25.0 Font-Size Scale (`fs-1` to `fs-11`):**
   - `fs-1`..`fs-4` = display/headings, `fs-5`..`fs-8` = card titles/KPIs, `fs-9` = `16px` base, `fs-10` = `13.33px` (standard dense ERP table/card text), `fs-11` = `11.11px` (micro labels, uppercase table headers, badges).
   - **Never** use deprecated Falcon v2/v3.14 classes `fs--1`, `fs--2`, or `fs-0` (they do not exist in Falcon v3.25.0 CSS).
3. **Falcon v3.25.0 Badges, Surfaces & Buttons:**
   - **Badges:** `badge badge-subtle-{primary|success|warning|danger|info|secondary}` (optionally `rounded-pill`). **Never** use `.bg-soft-*` (removed in Falcon v3.25.0).
   - **Subtle Containers / Avatars:** `bg-{color}-subtle text-{color}`, `bg-body-tertiary`, `bg-200`.
   - **Buttons:** `btn-falcon-default`, `btn-falcon-primary`, `btn-falcon-success`, `btn-falcon-warning`, `btn-falcon-danger`, or Bootstrap `.btn-{color}`.
   - **Z-Index:** Use Bootstrap 5.3 `z-1` (**not** `z-index-1`).
   - **Dark Mode Compatibility:** Prefer `bg-body-tertiary`, `text-900`, `text-700`, `text-600`, `border-200` over hardcoded `bg-white` or `bg-light` so Light/Dark/Auto modes in Falcon work seamlessly.
4. **Layouts & Modals:**
   - `layouts.app` already wraps `@yield('content')` inside `<div class="content">`. **Never** add `<div class="content">` inside a child view (causes a double 250px sidebar margin).
   - Other layouts: `layouts.auth` (login/auth), `layouts.mobile` (driver PWA), `layouts.print` (printable documents).
   - Livewire-driven modals use Bootstrap 5 markup:
     ```html
     @if($showModal)
         <div class="modal fade show d-block" tabindex="-1" role="dialog" aria-modal="true">
             <div class="modal-dialog modal-lg modal-dialog-centered">
                 <div class="modal-content">...</div>
             </div>
         </div>
         <div class="modal-backdrop fade show"></div>
     @endif
     ```

---

## 6. Seeded Demo Accounts & Common Commands

### Demo Credentials (Password for all seeded accounts: `Password123!`)
| Role | Email | Tenant / Scope | Landing URL |
| :--- | :--- | :--- | :--- |
| **Platform Super Admin** | `admin@tms.local` | Global (`company_id = null`) | `/saas/dashboard` |
| **Tenant Admin (Enterprise)** | `owner@falconexpress.com` | Falcon Express Cargo Ltd (`FEC`) | `/dashboard` |
| **Booking Clerk** | `booking.lhr@falconexpress.com` | Falcon Express — Lahore Hub | `/dashboard` |
| **Regional Dispatcher** | `dispatcher@falconexpress.com` | Falcon Express — LHR & KHI Hubs | `/dashboard` |
| **Tenant Admin (Trial/Pro)** | `owner@indusfreight.com` | Indus Freight Logistics (`IFL`) | `/dashboard` |
| **Customer Portal Demo** | `portal@luckycement.com` | Lucky Cement Ltd (`FEC`) | `/portal/customer/dashboard` |
| **Vehicle Owner Portal Demo** | `portal@awanfleet.com` | Awan Goods Fleet (`FEC`) | `/portal/owner/dashboard` |
| **Driver Mobile App Demo** | `driver@falconexpress.com` | Ustad Ghulam Rasool (`FEC`) | `/mobile/driver/dashboard` |

### Essential CLI Commands
```powershell
# Run full automated test suite (158 tests)
php artisan test

# Run a specific feature test file
php artisan test tests/Feature/BusinessIntelligenceTest.php

# Clear compiled Blade views & config cache after UI/config edits
php artisan view:clear; php artisan config:clear

# Fresh database migration with demo tenants, lookups, FY periods & sequences
php artisan migrate:fresh --seed
```
