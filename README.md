# Incident Monitoring System

**A Centralized Incident Monitoring System for Barangays and MDRRMO**

## Project Description

The Incident Monitoring System is a web-based application designed to help the Municipal Disaster Risk Reduction and Management Office (MDRRMO) and Barangay personnel report, monitor, and track incidents.

It provides a centralized and organized platform for recording and reviewing incidents reported by Barangays. Barangay staff can submit reports and check their progress, while MDRRMO administrators can review submissions, update incident statuses, and oversee records from all Barangays.

## Developers

- Mary Eligah Jezebel B. Tablate - UI/Frontend Developer
- Marian May V. Mamansag - Project Lead & Full-Stack Developer
- Ritzelle V. Buizon - Database Designer & Backend Developer
- Nicole Mae D. Soriao - Quality Assurance Tester & Documentation

**Course:** CC106 | **Program/Year/Block:** BSIS 3E

## Features

- Secure user authentication and role-based access to protected pages.
- Incident reports can be created, viewed, updated, and deleted according to the user’s role and the incident’s status.
- Separate access for MDRRMO administrators and Barangay employees.
- Access to incident reports is limited by Barangay.
- Incidents are categorized by severity: Low, Medium, High, or Critical.
- Incident statuses follow a defined workflow: Reported, Verified, Responding, Resolved, and Closed.
- Each incident’s update history records its previous and current status, remarks, responsible user, and timestamp.
- Dedicated dashboards are available for administrators - and Barangay employees.
- Incidents can be monitored and their statuses tracked.
- Soft deletion helps retain historical incident records.


## Requirements

- PHP 8.3 or newer, subject to `composer.json` requirements.
- Composer 2.
- MariaDB 10.11.16 or MySQL.
- Node.js and npm compatible with `package.json` for frontend asset compilation.
- Git.
- Laravel Herd (optional) or another compatible PHP environment.
- A web browser.


## Local Installation

### 1. Clone the repository

```bash
git clone https://github.com/MEJTABLATE/CC106-BSIS3E-IncidentMonitoring.git
cd CC106-BSIS3E-IncidentMonitoring
```

### 2. Install PHP dependencies

```bash
composer install
```
**Note:** Before installing type **cd auth-system** to appear it inside auth-system

### 3. Create the environment configuration

**Windows PowerShell:**

```powershell
Copy-Item .env.example .env
```

**Windows Command Prompt:**

```cmd
copy .env.example .env
```

**macOS/Linux:**

```bash
cp .env.example .env
```

### 4. Generate the application key

```bash
php artisan key:generate
```

### 5. Configure the database

Start your local MariaDB or MySQL database service.

Create an empty database named:

```text
incident_monitoring_db
```

Edit the `.env` file and configure the following values:

```env
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=incident_monitoring_db
DB_USERNAME=root
DB_PASSWORD=
```

Use the database username, password, and port configured in your local environment. The blank password above is only an example for a local development setup.

### 6. Initialize the database

Run the database migrations:

```bash
php artisan migrate
```

Then run the database seeders:

```bash
php artisan db:seed
```

The migrations create the required database tables, including the Barangays, users, incidents, and incident updates tables.

The database seeder creates the initial demonstration Barangay and demonstration user accounts for the MDRRMO Administrator and Barangay Employee roles.

Run the migrations before running the seeders.

### 7. Install frontend dependencies and build assets
The project uses npm and Vite for frontend asset compilation.

```bash
npm install
npm run build
```

For frontend development, run:

```bash
npm run dev
```

Keep the development command running in a separate terminal while developing.

### 8. Run the application

```bash
php artisan serve
```

Open the following URL in your browser:

http://127.0.0.1:8000

Keep the Laravel development server running while using the application.

Alternatively, Laravel Herd may be used with its assigned local project URL.


## Test Accounts

The included database seeder creates demonstration accounts for the following roles:

- **MDRRMO Administrator:** `admin@example.com`
- **Barangay Employee:** `barangay@example.com`

The demonstration passwords are configured in `database/seeders/DemoUserSeeder.php`. They are not published in this README.

For local testing, check the seeder for the configured credentials. These accounts are intended for demonstration and evaluation purposes. Change default credentials before any production deployment.


## Screenshots

The following screenshots are included in the `documentation/screenshots/` folder:

- `01-admin-dashboard.png` — Administrator dashboard.
- `02-employee-dashboard.png` — Barangay employee dashboard.
- `03-employee-incident-list.png` — Employee incident reports.
- `04-employee-create-incident.png` — Incident report creation.
- `05-admin-all-incidents.png` — Administrator incident listing.
- `06(1)-admin-incident-details.png` — Incident details.
- `06(2)-admin-incident-status-history.png` — Incident status history.
- `07-employee-access-denied.png` — Unauthorized access restriction.
- `08-database-migration-status.png` — Database migration verification.
- `09(1)-database-status-history.png` and `09(2)-database-status-history.png` — Database status history evidence.
- `Verifying database persistence evidence(1).png` and `Verifying database persistence evidence(2).png` — Database persistence evidence.


## Troubleshooting

| Problem                           | Solution                                                                           |
|-----------------------------------|------------------------------------------------------------------------------------|
| Missing `vendor/autoload.php`     | Run `composer install`.                                                            |
| No application encryption key     | Create `.env` and run `php artisan key:generate`.                                  |
| Database connection refused       | Start MariaDB/MySQL and verify the host and port.                                  |
| Access denied for database user   | Check the local database credentials in `.env`.                                    |
| Unknown database                  | Create `incident_monitoring_db` in your database service.                          |
| Table not found                   | Run `php artisan migrate` and then `php artisan db:seed`.                          |
| Vite manifest not found           | Run `npm install` and `npm run build`.                                             |
| Configuration changes not applied | Run `php artisan config:clear`.                                                    |
| Internal server error             | Inspect `storage/logs/laravel.log` locally. Do not publish sensitive log contents. |


## Verification

After installation, verify the following application functions:

1. Log in using the demonstration MDRRMO Administrator account.
2. Log in using the demonstration Barangay Employee account.
3. Confirm that each role is redirected to its appropriate dashboard.
4. Create a sample incident report as a Barangay Employee.
5. View the incident report and verify its details.
6. Confirm that employees can only access incidents belonging to their assigned Barangay.
7. Test the permitted editing and deletion of incident reports.
8. Update an incident status as an MDRRMO Administrator.
9. Confirm that incident status changes and remarks are recorded in the incident update history.
10. Verify that the incident workflow and database records are maintained correctly.

Additional testing evidence is available in `documentation/test-matrix.md`.


## Known Limitations

- The application is intended for local academic demonstration and evaluation.
- Demonstration accounts and sample records are intended for testing only.
- Production deployment requires appropriate security configuration, secure credentials, and deployment-specific environment settings.


## Acknowledgments

- Laravel framework and its official documentation.
- Composer and the PHP packages used by the application.
- Node.js, npm, and Vite for frontend asset management.
- The LeaveFlow Student Project Template, which provided the initial application foundation and was adapted for the Incident Monitoring System.