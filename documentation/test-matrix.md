# Incident Monitoring System — Test Matrix

## 1. Authentication and Role Access
| Test Case                              | Expected Result                 | Status |
|----------------------------------------|---------------------------------|--------|
| Admin login                            | Redirects to MDRRMO Dashboard   | PASSED |
| Employee login                         | Redirects to Barangay Dashboard | PASSED |
| Employee accesses Admin incidents page | Denied Access (403)       | PASSED |

## 2. Incident Management
| Test Case                                     | Expected Result                         | Status |
|-----------------------------------------------|-----------------------------------------|--------|
| Employee creates incident                     | Incident is saved                       | PASSED |
| Employee views incident list                  | Only assigned Barangay incidents appear | PASSED |
| Employee views incident details               | Correct incident details appear         | PASSED |
| Employee edits a Reported incident            | Changes are saved                       | PASSED |
| Employee deletes a Reported incident          | Incident is soft-deleted                | PASSED |
| Employee accesses another Barangay's incident | Denied Access (403)               | PASSED |

## 3. Incident Workflow
| Test Case                              | Expected Result                           | Status |
|----------------------------------------|-------------------------------------------|--------|
| Reported → Verified                    | Status is saved                           | PASSED |
| Verified → Responding                  | Status is saved                           | PASSED |
| Responding → Resolved                  | Status is saved                           | PASSED |
| Resolved → Closed                      | Status is saved                           | PASSED |
| Status changes require remarks         | Validation enforced                       | PASSED |
| Status history is recorded             | Actor, status, remarks, & timestamp saved | PASSED |
| Status persists after logout and login | Previous status remains                   | PASSED |

## 4. Database and Relationships
| Test Case                    | Expected Result               | Status |
|------------------------------|-------------------------------|--------|
| Barangay relationship        | Correct Barangay is connected | PASSED |
| Reporter relationship        | Correct employee is connected | PASSED |
| Incident update relationship | Status history is connected   | PASSED |
| Update actor relationship    | Correct user is recorded      | PASSED |
| Migration status             | All migrations are applied    | PASSED |
| Foreign key constraints      | Relationships are enforced    | PASSED |

## 5. Code Validation
| Test Case                     | Expected Result           | Status |
|-------------------------------|---------------------------|--------|
| IncidentController PHP syntax | No syntax errors detected | PASSED |
| Employee incident routes      | Nine routes registered   | PASSED |


## 6. Migration Verification

Command executed:

`php artisan migrate:status`

Result: All 8 migrations show `Ran`.

No pending migrations were found during verification on December 7, 2026.