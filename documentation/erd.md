# Incident Monitoring System — Entity Relationship Diagram

## ERD

```mermaid
erDiagram
    BARANGAYS ||--o{ USERS : has
    BARANGAYS ||--o{ INCIDENTS : receives
    USERS ||--o{ INCIDENTS : reports
    INCIDENTS ||--o{ INCIDENT_UPDATES : has
    USERS ||--o{ INCIDENT_UPDATES : creates

    BARANGAYS {
        bigint id PK
        string name UK
        string address
        timestamp created_at
        timestamp updated_at
    }

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        enum role
        bigint barangay_id FK
        timestamp created_at
        timestamp updated_at
    }

    INCIDENTS {
        bigint id PK
        string report_number UK
        string title
        text description
        string incident_type
        string location
        enum severity
        enum status
        bigint barangay_id FK
        bigint reported_by FK
        timestamp reported_at
        timestamp resolved_at
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at
    }

    INCIDENT_UPDATES {
        bigint id PK
        bigint incident_id FK
        bigint updated_by FK
        string previous_status
        string new_status
        text remarks
        timestamp created_at
        timestamp updated_at
    }
```

## Relationship Explanation

1. **Barangays to Users:** One Barangay can have multiple employee accounts. Each employee belongs to one assigned Barangay. Admin accounts may have no Barangay assignment.
2. **Barangays to Incidents:** One Barangay can submit multiple incident reports.
3. **Users to Incidents:** One user can report multiple incidents.
4. **Incidents to Incident Updates:** One incident can have multiple status update records.
5. **Users to Incident Updates:** One user can create multiple incident updates.

## Key Notations

- PK — Primary Key
- FK — Foreign Key
- UK — Unique Key
- `||` — Exactly one
- `o{` — Zero or many
