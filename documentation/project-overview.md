# Incident Monitoring System

## Project Overview

### 1. Project Description

The Incident Monitoring System is a web-based application that helps Barangays report, track, and manage incidents through the Municipal Disaster Risk Reduction and Management Office (MDRRMO).

It serves as a shared platform where authorized Barangay employees can submit incident reports. The MDRRMO administrators can then check the submitted reports, monitor the progress of responses, and update the status of each incident.



### 2. Project Objectives

The main objectives of the system are:

- To create one platform where incident reports can be submitted and managed.
- To allow Barangay employees to report incidents and check their progress.
- To help MDRRMO administrators review, verify, and manage incident reports.
- To keep incident records organized and maintain their status history.
- To keep information secure by using user accounts and assigned access permissions.



### 3. System Users

**MDRRMO Administrator**
The MDRRMO Administrator is responsible for managing and monitoring incident reports from different Barangays.

- View incident reports submitted by all Barangays.
- Check the details of each reported incident.
- Change the status of an incident.
- Add remarks when updating an incident.
- Track the progress and history of reported incidents.


**Barangay Employee**
Barangay Employees are responsible for submitting and monitoring incident reports within their assigned Barangay.

- Log in using an assigned account.
- Submit incident reports for their assigned Barangay.
- View only incident reports belonging to their Barangay.
- Edit or soft-delete eligible reports while their status is still "Reported".
- Check the current status and history of their reports.



### 4. Incident Workflow

The system follows this sequence:

1. Reported — A Barangay employee submits an incident report.
2. Verified — MDRRMO Administrator checks and confirms the report.
3. Responding — Response activities are underway.
4. Resolved — The reported incident has already been addressed.
5. Closed — MDRRMO Administrator marks the case as officially completed.

Each status update records the responsible user, previous status, new status, remarks, and timestamp.



### 5. Main System Features

- User authentication and logout.
- Role-based access control.
- Barangay-based incident access restrictions.
- Incident creation, viewing, editing, and soft deletion, subject to user permissions and incident status.
- Incident status management.
- Incident update history.
- Input validation.
- Database relationships and foreign key constraints.
- Soft deletion of incident reports, preserving records and their associated status history.



### 6. Technology Stack

- Backend: Laravel 13
- Programming Language: PHP 8.3
- Database: MariaDB 10.11.16
- Frontend: HTML, CSS, and Blade Templates
- Development Environment: Visual Studio Code
- Local Development Server: Laravel Artisan Server



### 7. Database Tables

The system uses four main custom tables:

- barangays
- users
- incidents
- incident_updates

These tables are connected through database relationships and foreign keys to keep the information organized and properly linked.



### 8. Expected Outcome

The expected result of the project is a system that makes incident reporting and monitoring more organized and easier to manage. It will help Barangays and the MDRRMO communicate through one platform, track the progress of reported incidents, and keep records of all updates and activities.