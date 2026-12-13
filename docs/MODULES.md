# Modules by role and where the code is

## Resident (`/resident`)

| Module | Screens | Controller method | Model |
|---|---|---|---|
| Registration and login | `/register`, `/login` | `AuthController::register`, `login` | `User` |
| Profile | `/resident/profile` | `ResidentController::updateProfile` | `User` |
| Submit a request | `/resident/requests/new` | `ResidentController::store` | `DocRequest::create`, `Upload` |
| Request tracking and history | `/resident/requests`, `/resident/requests/{id}` | `ResidentController::requests`, `show` | `DocRequest::search`, `bundle` |
| Cancel a request | button on the request page | `ResidentController::cancel` | `DocRequest::transition` |

## Barangay staff (`/staff`)

| Module | Screens | Controller method | Model |
|---|---|---|---|
| Account verification | `/staff/residents` | `StaffController::residents`, `verifyResident`, `rejectResident`, `undoRejectResident` | `User::residents`, `setVerification` |
| Request review | `/staff/requests`, `/staff/requests/{id}` | `StaffController::requests`, `show`, `approve`, `reject`, `undoReject` | `DocRequest::search`, `transition` |
| Payment recording | request page | `StaffController::recordPayment` | `Payment::record` |
| Pickup schedule | request page | `StaffController::setPickup` | `DocRequest::setPickupDate` |
| Print and release | `/staff/requests/{id}/print` | `StaffController::printDocument`, `release` | `DocRequest::transition` |

## Administrator (`/admin`)

| Module | Screens | Controller method | Model |
|---|---|---|---|
| Sign requests | `/admin/requests` | `AdminController::requests`, `show`, `sign` | `DocRequest::transition` |
| Staff account management | `/admin/staff` | `AdminController::createStaff`, `updateStaff`, `toggleStaff` | `User` |
| Document types and fees | `/admin/document-types` | `AdminController::createType`, `updateType`, `toggleType` | `DocumentType` |
| Reports | `/admin/reports` | `AdminController::reports` | `Report` |
| Request logs | `/admin/logs` | `AdminController::logs` | `RequestLog::search` |

## SRS requirement checklist

| SRS requirement | Where |
|---|---|
| Resident provides name, address, birthdate and valid ID | `AuthController::register` |
| Only verified accounts can submit requests | `ResidentController::store` |
| Passwords at least 8 characters | `AuthController::register`, `ResidentController::updateProfile` |
| Prevent duplicate resident records (name + birthdate) | `User::duplicateResident` |
| Staff verify or reject registrations; resident sees the result | `StaffController::verifyResident`, `rejectResident`; resident home page |
| Only the administrator manages staff accounts | `config/routes.php` (role `admin`), `AdminController` |
| One document type per request, with requirements uploaded | `ResidentController::store` |
| Cancel only while pending | `ResidentController::cancel` (`transition(pending -> cancelled)`) |
| Staff approve or reject, reason required when rejecting | `StaffController::approve`, `reject` |
| Administrator approves and signs staff-approved requests | `AdminController::sign` |
| Every status change recorded with date and user | `RequestLog::add`, called from `DocRequest::create/transition` |
| Payment amount and receipt number; no release before payment unless free | `StaffController::recordPayment`, `release` |
| Printable document in the barangay's format, auto-filled | `app/Views/print/document.php` |
| Staff set the pickup date; resident sees it | `StaffController::setPickup`; resident request page |
| Only the administrator manages document types and fees | `AdminController::createType` ... |
| Reports per type, per month, total fees, date filter | `AdminController::reports`, `Report` |
| Administrator views the request log | `AdminController::logs` |
