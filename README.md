# Incident Monitoring System

**A Centralized Incident Monitoring System for Barangays and MDRRMO**

## Project Information

**Project Title:** Incident Monitoring System  
**Course:** CC106  
**Program/Year/Block:** BSIS 3E

### Developers

- Mary Eligah Jezebel B. Tablate
- Marian May V. Mamansag
- Ritzelle V. Buizon
- Nicole D. Soriao


### Project Description

The Incident Monitoring System is a web-based application designed to support incident reporting, monitoring, and status tracking for the Municipal Disaster Risk Reduction and Management Office (MDRRMO) and Barangay personnel.

The system allows Barangay staff to submit and monitor incident reports while MDRRMO administrators can review reports, update incident statuses, and monitor incident records across Barangays.


## User Roles

### 1. MDRRMO Administrator
- View and manage incident reports from all barangays.
- Review incident details.
- Verify reported incidents.
- Update incident response statuses following the required workflow.
- Record remarks and maintain incident activity history.

### 2. Barangay Employee
- Access the employee dashboard.
- Submit incident reports for their assigned Barangay.
- View and monitor only incident reports belonging to their assigned Barangay.
- Edit or soft-delete eligible reports while their status is still "Reported".


## Main Features

- Role-based authentication and access control.
- Barangay and employee management.
- Incident reporting and monitoring.
- Incident severity classification.
- Barangay-based data access restrictions.
- Sequential incident status workflow.
- Incident update history and remarks.
- Soft deletion of incident records to preserve historical data.
- Database relationships and validation.


## Incident Status Workflow

The system follows this sequence:

1. Reported
2. Verified
3. Responding
4. Resolved
5. Closed

Each status transition is recorded with the responsible user, previous status, new status, remarks, and timestamp.


## Technologies Used

- **Backend:** Laravel 13
- **Programming Language:** PHP 8.3
- **Database:** MariaDB 10.11.16
- **Frontend:** HTML, CSS, Blade Templates
- **Dependency Management:** Composer
- **Development Environment:** Visual Studio Code


## Project Requirements

- PHP 8.3 or compatible version required by the project dependencies
- Composer
- MariaDB or MySQL
- Web browser


## Installation and Setup

### Prerequisites

- PHP 8.3 or compatible version required by the project dependencies
- Composer
- MariaDB or MySQL
- Node.js and npm (if frontend assets need to be compiled)

### Installation Steps

1. Clone or copy the project folder.

2. Open a terminal inside the project directory.

3. Install the PHP dependencies:

   ```bash
   composer install
   ```

4. Create the environment configuration file:

   ```powershell
   Copy-Item .env.example .env
   ```

5. Generate the application key:

   ```bash
   php artisan key:generate
   ```

6. Create a database named `incident_monitoring_db` in MariaDB or MySQL.

7. Configure the database connection in the `.env` file using your local database credentials.

8. Run the database migrations:

   ```bash
   php artisan migrate
   ```

9. Run the database seeder to create the initial demonstration Barangay and user accounts:

    ```bash
    php artisan db:seed
    ```

10. Start the Laravel development server:

    ```bash
    php artisan serve
    ```
**Important:** Make sure your MariaDB or MySQL server is running before starting the application. The database configured in `.env` must already exist, and the migrations and seeders must have been completed. 

11. Open the local application URL displayed in the terminal, usually:

    `http://127.0.0.1:8000`

**Note:** Database migrations create the required database tables. The database seeder (`php artisan db:seed`) creates the demonstration Barangay record and the initial MDRRMO Administrator and Barangay Employee accounts. Incident reports must be created separately through the application. For a fresh installation, run the migrations first, followed by the database seeder. Do not use real personal or confidential incident information in demonstration environments.


### Demonstration Accounts

The database seeder creates the following demonstration accounts:

- **MDRRMO Administrator:** `admin@example.com`
- **Barangay Employee:** `barangay@example.com`

The demonstration passwords are defined in `DemoUserSeeder.php`. For security reasons, passwords are not published in this README.

These accounts are intended for testing and demonstration purposes only. Change the default passwords and use secure credentials before deploying the application in a production environment.


## Project Documentation

Additional project documentation is available in the `documentation` folder:

- `project-overview.md` – System description, objectives, roles, and features.
- `erd.md` – Entity Relationship Diagram.
- `field-dictionary.md` – Database tables and field descriptions.
- `test-matrix.md` – Functional and system testing results.
- `screenshots/` – Screenshots documenting system functionality and database verification.



## Data Privacy and Management

### Data Privacy
The system implements role-based access control and Barangay-based data restrictions to help prevent unauthorized access to incident reports. Users can only access information permitted by their assigned roles and permissions.

### Data Management
The system uses a relational MariaDB database to organize and maintain incident records. It applies data validation, foreign key constraints, and soft deletion to preserve incident records and their associated status history.


## Project Principle

> The template provides the foundation. The business process defines the system. The students implement the solution.

---

**Incident Monitoring System**  
A centralized platform for incident reporting, monitoring, and response coordination.
