# Incident Monitoring System — Database Field Dictionary

## 1. barangays
| Field      | Data Type        | Description                |
|------------|------------------|----------------------------|
| id         | Big Integer      | Unique Barangay identifier |
| name       | String           | Name of the Barangay       |
| address    | String, Nullable | Barangay address           |
| created_at | Timestamp        | Record creation date       |
| updated_at | Timestamp        | Last update date           |


## 2. users
| Field             | Data Type             | Description                             |
|-------------------|-----------------------|-----------------------------------------|
| id                | Big Integer           | Unique user identifier                  |
| name              | String                | User's full name                        |
| email             | String                | Unique login email                      |
| password          | String                | Hashed account password                 |
| role              | Enum                  | User role: admin or employee            |
| barangay_id       | Big Integer, Nullable | Assigned Barangay for employee accounts |
| email_verified_at | Timestamp, Nullable   | Email verification date                 |
| remember_token    | String, Nullable      | Authentication remember token           |
| created_at        | Timestamp             | Record creation date                    |
| updated_at        | Timestamp             | Last update date                        |


## 3. incidents
| Field         | Data Type           | Description                                         |
|---------------|---------------------|-----------------------------------------------------|
| id            | Big Integer         | Unique incident identifier                          |
| report_number | String              | Unique incident report number                       |
| title         | String              | Incident title                                      |
| description   | Text                | Detailed incident description                       |
| incident_type | String              | Type of incident                                    |
| location      | String              | Incident location                                   |
| severity      | Enum                | low, medium, high, or critical                      |
| status        | Enum                | reported, verified, responding, resolved, or closed |
| barangay_id   | Big Integer         | Barangay associated with the incident               |
| reported_by   | Big Integer         | User who submitted the report                       |
| reported_at   | Timestamp           | Date and time reported                              |
| resolved_at   | Timestamp, Nullable | Date and time resolved                              |
| created_at    | Timestamp           | Record creation date                                |
| updated_at    | Timestamp           | Last update date                                    |
| deleted_at    | Timestamp, Nullable | Soft deletion date                                  |


## 4. incident_updates
| Field           | Data Type        | Description               |
|-----------------|------------------|---------------------------|
| id              | Big Integer      | Unique update identifier  |
| incident_id     | Big Integer      | Related incident          |
| updated_by      | Big Integer      | User who made the update  |
| previous_status | String, Nullable | Previous incident status  |
| new_status      | String           | New incident status       |
| remarks         | Text, Nullable   | Explanation of the update |
| created_at      | Timestamp        | Update creation date      |
| updated_at      | Timestamp        | Last update date          |


## Relationships
- One Barangay can have many users.
- One Barangay can have many incidents.
- One user can report many incidents.
- One incident can have many status updates.
- One user can create many incident updates.