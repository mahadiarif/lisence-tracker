# Business License & Compliance Document Tracking System

A full-stack Laravel application for tracking and managing business licenses, corporate certificates, and compliance documents.

## Key Features

1. **Authentication & Role-Based Access Control (RBAC):**
   * **Super Admin:** Full platform visibility, manages all Parent (Mother) Businesses, Child Businesses, Documents, and Users.
   * **Business Admin:** Manages their own Mother Business profile, creates/edits child businesses, uploads documents, and manages Staff accounts.
   * **Staff/User:** Accesses and views documents/branches belonging to their company, but is blocked from edit/delete permissions.
2. **Mother & Child Business Hierarchy:** 
   * Self-registration automatically creates a Mother Business and registers the user as its Business Admin.
   * Multiple child businesses/branches can be registered under a single parent company.
3. **Secure Document & License Storage:**
   * Support for PDF, JPG, PNG, DOC, and DOCX formats.
   * **Private Storage Protection:** Files are stored in a private directory (`storage/app/documents/`). Unauthorized users cannot access files. They are streamed securely via a custom controller endpoint.
4. **Expiry and Renewal Checking:**
   * Statuses (`Active`, `Expiring Soon`, `Expired`, `Renewed`) are calculated dynamically based on expiry dates.
   * Daily scheduler checking thresholds (30 days, 15 days, 7 days, and on-expiry) logs warning reminders.
5. **Interactive Audits & CSV Exporters:**
   * Auditing log panel filtering by dates, companies, types, and statuses.
   * Export audits instantly as a clean CSV table.

---

## Tech Stack

* **Backend:** PHP 8.2+ with Laravel 12.x
* **Frontend:** Laravel Blade with custom Premium Vanilla CSS (Slate/Indigo dark mode layout)
* **Database:** SQLite (no database server installation or credentials required!)

---

## Setup & Local Installation

Follow these steps to run the application locally:

### 1. Extract / Access Workspace Directory
Ensure you are in the project folder:
```bash
d:
cd "d:\Business License Tracking"
```

### 2. Install Dependencies
```bash
php C:\xampp\php\composer install
```

### 3. Initialize SQLite Database
The database has already been configured to SQLite. To reset and seed the database with demo values, run:
```bash
php artisan migrate:fresh --seed
```

### 4. Start the Application Server
Run the local development server:
```bash
php artisan serve
```
The application will be running at `http://127.0.0.1:8000`.

---

## Automated Verification Tests

To run the full feature testing suite (covering authentication, status calculations, and access control scopes):
```bash
php artisan test
```

---

## Manual Verification & Demo Credentials

Use the following pre-seeded credentials to explore different roles and security policies:

### 1. Super Admin Account
* **Email:** `admin@license.com`
* **Password:** `password123`
* *Permits viewing all parent businesses and creating custom configurations.*

### 2. Business Admin (Acme Holdings Group)
* **Email:** `acme_admin@license.com`
* **Password:** `password123`
* *Permits managing Acme's corporate profile, child branches, uploading files, and creating Acme Staff.*

### 3. Staff User (Acme Holdings Group)
* **Email:** `acme_staff@license.com`
* **Password:** `password123`
* *Permits viewing dashboard charts, reports, and details of child branches or documents. Blocked from editing or deleting files.*

---

## Expiry Checks & Reminders Scheduler

To manually simulate the daily scheduler check (which checks all documents, updates statuses in the database, and dispatches reminders to `storage/logs/laravel.log`), run:
```bash
php artisan documents:check-expiry
```
You can view the notification logs directly in:
`storage/logs/laravel.log`
