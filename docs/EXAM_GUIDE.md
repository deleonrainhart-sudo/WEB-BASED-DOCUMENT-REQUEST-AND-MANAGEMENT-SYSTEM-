# Exam guide: what to screenshot and what to write

This guide matches the Application Development exam sheet
("Translating software requirements to an actual application"). Each student submits the Word document.

Before you start, install the project (README, section 2) and keep `debug` on so the login page shows the demo accounts.

## 1. Role-based access control: homepage of each role

Log in as each role and take a full-screen screenshot of the homepage.

| Role | Log in with | Homepage URL |
|---|---|---|
| ADMINISTRATOR (Barangay Captain) | captain@alapan1b.test / Admin@12345 | http://localhost/alapan1b/admin |
| BARANGAY STAFF | staff.secretary@alapan1b.test / Staff@12345 | http://localhost/alapan1b/staff |
| RESIDENT | maria.santos@example.com / Resident@12345 | http://localhost/alapan1b/resident |

Optional proof of RBAC: while logged in as the resident, open `http://localhost/alapan1b/admin`. You get the
"403 Access denied" page. Add that screenshot and one sentence explaining it.

## 2. Key modules by role (screenshots)

Log out and in between roles. Take one or two screenshots per module and write 2-3 sentences below each group.

### ADMINISTRATOR
| Module | What to show |
|---|---|
| Sign requests | `/admin/requests` (status Approved), then click **Sign** and show the success message |
| Staff account management | `/admin/staff` with the create form and the staff list; also the **Edit** page and a **Deactivate** |
| Document types and fees | `/admin/document-types`, add a type, edit a fee |
| Reports | `/admin/reports` with a date range applied |
| Request logs | `/admin/logs`, filtered by a request number |

### BARANGAY STAFF
| Module | What to show |
|---|---|
| Account verification | `/staff/residents` (pending tab): view the ID, then **Verify** one and **Reject** another with a reason |
| Request review | `/staff/requests`, open a pending request, **Approve** it |
| Payment recording | The payment form on an approved request, then the "Paid" result |
| Pickup schedule | The pickup date form and the saved date |
| Print and release | `/staff/requests/{id}/print` (the certificate) and the **Mark as released** result |

### RESIDENT
| Module | What to show |
|---|---|
| Registration and login | `/register` (filled in) and the login page |
| Profile | `/resident/profile` |
| Submit a request | `/resident/requests/new` (document chosen, requirements shown) and the success message |
| Request tracking and history | `/resident/requests` and one request page with its status history and pickup schedule |
| Cancel a request | A pending request and the "cancelled" result |

A full demo run that touches every module:

1. Register a new resident, log in as staff, **verify** the resident.
2. Log in as the resident, **submit** a Barangay Clearance with a file.
3. Log in as staff: **approve** it, **record payment**, set a **pickup date**.
4. Log in as the administrator: **sign** it.
5. Log in as staff: **print** it and **mark it as released**.
6. Log in as the resident: see the status history and pickup schedule.
7. Log in as the administrator: check **Request logs** and **Reports**.

## 3. How client side and server side code interact (suggested module: Submit a request)

Take screenshots of these code pieces (line numbers are for the delivered files) and write 2-4 sentences under each.

| Step | File and lines | What to explain |
|---|---|---|
| 1. Client: the HTML form | `app/Views/resident/request_new.php` lines 14-43 | The form posts to `/resident/requests` using `method="post"` and `enctype="multipart/form-data"` (needed for files). `csrf_field()` adds the anti-CSRF token. The `required`/`accept` attributes are only browser help. |
| 2. Client: JavaScript | `assets/js/app.js` lines 17-33 | When the resident picks a document, JavaScript reads the `data-fee` and `data-requirements` attributes and shows them. No data is sent to the server in this step. |
| 3. Route | `config/routes.php` line 35 | `POST /resident/requests` goes to `ResidentController::store` and only the `resident` role may use it (RBAC). |
| 4. Router | `app/Core/Router.php` lines 36-78 | The Router matches the URL, verifies the CSRF token, checks the role, and calls the controller. |
| 5. Server: Controller | `app/Controllers/ResidentController.php` lines 129-173 | Server-side validation of every field (verified account, document type, purpose, duplicate open request, number and type of files). Browser checks are never trusted. |
| 6. Server: Upload | `app/Core/Upload.php` lines 21-50 | Checks size and the real MIME type, creates a random file name, and moves the file to the private `storage/uploads` folder. |
| 7. Server: Model and database | `app/Models/DocRequest.php` lines 40-59 | In one transaction, inserts the request, its attachments and the first log entry using prepared statements. |
| 8. Response | `ResidentController.php` lines 170-172 | A flash message is queued and the browser is redirected to the new request page (Post/Redirect/Get), which renders `resident/request_show.php`. |

Add a short flow sentence: *Browser form (HTML + JS) -> POST with CSRF token -> Router -> Controller validates ->
Upload and Model save to storage and MySQL -> redirect -> View shows the result.*

## 4. GitHub repository

1. Create an empty repository on github.com (for example `alapan1b-document-requests`).
2. In the project folder run:

```
git init
git add .
git commit -m "Barangay Alapan 1-B document request system"
git branch -M main
git remote add origin https://github.com/<your-username>/alapan1b-document-requests.git
git push -u origin main
```

3. Paste the repository link into the exam document. Make the repository public (or add your instructor).
4. The README and `docs/` folder are the documentation of the codebase; the code itself has comments on every class and method.
