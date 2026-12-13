# Web-based Document Request and Management System for Barangay Alapan 1-B, Imus, Cavite

Final project for **Systems Analysis and Design** (the SRS) and **Application Development** (this code).
Built with **core PHP only** (no framework) using a small **MVC structure written from scratch**,
**PDO + MySQL**, plain HTML/CSS and a little JavaScript.

Residents request barangay documents online (clearance, certificate of residency, certificate of indigency,
barangay ID, business clearance). Barangay staff verify residents and process the requests, and the
administrator (barangay captain) signs approved requests and views reports.

## 1. Requirements

* XAMPP (Apache + MySQL/MariaDB) with **PHP 8.0 or newer**
* Apache `mod_rewrite` enabled (it is by default in XAMPP)
* PHP extensions `pdo_mysql` and `fileinfo` (both enabled by default in XAMPP)

## 2. Installation (XAMPP on Windows)

1. Copy this folder to `C:\xampp\htdocs\alapan1b` (the folder name is your choice; the app detects it).
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open **http://localhost/phpmyadmin**, click **Import**, and import these two files **in this order**:
   1. `database/schema.sql` (creates the database `alapan1b_docs` and the six tables)
   2. `database/seed.sql` (sample users, document types and requests)
4. If your MySQL user is not `root` with an empty password, edit `config/config.php` (`db` block).
5. Open **http://localhost/alapan1b/** in your browser.

If the page shows "The system could not start", MySQL is not running or the import in step 3 was skipped.
If every link gives a 404 error, `mod_rewrite` or `AllowOverride` is off in Apache (see Troubleshooting).

## 3. Demo accounts

| Role | Email | Password |
|---|---|---|
| Resident | maria.santos@example.com | Resident@12345 |
| Barangay staff | staff.secretary@alapan1b.test | Staff@12345 |
| Administrator (captain) | captain@alapan1b.test | Admin@12345 |

Other sample residents: `juan.delapena@example.com`, `angela.reyes@example.com`, `paolo.garcia@example.com`
(verified), `liza.mendoza@example.com` (waiting for verification), `ramon.torres@example.com` (rejected).
All use `Resident@12345`. A second staff account is `staff.clerk@alapan1b.test` (`Staff@12345`).

Set `'debug' => false` in `config/config.php` to hide the demo-account box on the login page and detailed errors.

### Adding your barangay logo

Save a square PNG as `assets/img/logo.png`. It replaces the green "B" tile in the top bar, the login page and the browser tab icon.
For printed certificates, save the barangay's **official seal** as `assets/img/seal.png` (it is only printed if that file exists).

## 4. How a request moves through the system

```
Resident submits ──> pending ──staff approves──> approved ──captain signs──> signed ──staff releases──> released
                        │
                        ├──staff rejects (reason required)──> rejected
                        └──resident cancels (only while pending)──> cancelled
```

Every arrow writes a row to `request_logs` (who, when, old status, new status).
A rejected request can be restored by staff with **Undo rejection** (`rejected -> pending`); this is logged too and shows as "Rejection undone".
A document cannot be released until it is signed and, unless the document is free, the payment is recorded.

## 5. Roles and modules

| Role | Homepage | Modules |
|---|---|---|
| Resident | `/resident` | Registration and login, profile, submit a request (with uploads), request tracking and history, cancel a request |
| Barangay staff | `/staff` | Account verification, request review (approve/reject), payment recording, pickup schedule, print and release documents |
| Administrator | `/admin` | Sign requests, staff account management, document types and fees, reports, request logs |

See `docs/MODULES.md` for the file that implements each module.

## 6. Project structure

```
index.php                 Front controller (every request enters here)
.htaccess                 Sends all URLs to index.php, blocks direct access to source folders
config/config.php         Settings (database, upload limits, barangay name)
config/routes.php         Route table: URL -> Controller method -> allowed roles
app/helpers.php           Small view helpers (e(), url(), money(), status badges ...)
app/Core/                 Framework: Router, Database (PDO), Auth, Csrf, Flash, Validator, Upload, View, Controller
app/Controllers/          Receive the request, validate, call models, choose a view
app/Models/               All SQL lives here (prepared statements only)
app/Views/                HTML templates (layouts, partials, one folder per role)
assets/                   CSS and JavaScript
database/                 schema.sql and seed.sql
storage/uploads/          Private uploads (blocked from the web, served only by FileController)
docs/                     Architecture, modules and exam guide
```

## 7. Security features

* **Passwords** stored with `password_hash()` (bcrypt) and checked with `password_verify()`.
* **SQL injection**: every query uses PDO prepared statements.
* **XSS**: all output goes through `e()` (`htmlspecialchars`).
* **CSRF**: every POST form carries a token that the Router verifies.
* **Role-based access control**: each route lists the roles allowed; other roles get a 403 page.
* **Sessions**: HttpOnly + SameSite cookies, `session_regenerate_id()` on login, accounts re-checked on every request
  (a deactivated staff account is locked out immediately).
* **Uploads**: size limit, real MIME type check, random file names, stored outside the public path
  and only served after an ownership/role check.

## 8. Troubleshooting

| Problem | Fix |
|---|---|
| "The system could not start" | Start MySQL in XAMPP and import `schema.sql` then `seed.sql`. Check `config/config.php`. |
| Every page except the home page gives 404 | Enable `mod_rewrite` (XAMPP: `httpd.conf`, uncomment `LoadModule rewrite_module`) and make sure the `htdocs` directory has `AllowOverride All`. Restart Apache. |
| Upload says the file is too large | Files are limited to 2 MB each (XAMPP's default PHP limit). |
| Demo accounts say "Incorrect email or password" | Run `C:\xampp\php\php.exe C:\xampp\htdocs\alapan1b\database\reset_demo_passwords.php`. It checks the database, counts the imported users and re-sets the demo passwords. |
| Pictures from the seed data do not open | Keep the `storage/uploads/seed` folder that came with the project. |

## 9. Group members

De Leon, Rainhart C. &middot; De Mesa, Virgilio Jr. T. &middot; Del Puso, Karl Aldrich C. &middot; Pascua, Hanze Darren
