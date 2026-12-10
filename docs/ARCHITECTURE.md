# Architecture

The application is a small **MVC** (Model - View - Controller) framework written in core PHP.

## Life of one request

```
Browser ──> Apache ──(.htaccess rewrite)──> index.php
   index.php: autoload classes, load config, start session, load config/routes.php
   Router::dispatch():
        1. find the route that matches METHOD + path
        2. POST?  verify the CSRF token
        3. check the logged-in user's role against the route's allowed roles (RBAC)
        4. create the Controller and call the method (route parameters such as {id} become int arguments)
   Controller method:
        - reads and VALIDATES input, calls Models (SQL), then either
          a) redirects (Post/Redirect/Get) with a flash message, or
          b) renders a View
   View: plain PHP template, escapes every value with e(), wrapped in layouts/main.php
Browser <── HTML
```

## Layers

| Layer | Folder | Rule |
|---|---|---|
| Front controller | `index.php` | Only bootstraps. No business logic. |
| Routes | `config/routes.php` | One line per URL, with the roles that may open it. |
| Controllers | `app/Controllers` | Input validation and decisions. No SQL, no HTML. |
| Models | `app/Models` | SQL only. Return arrays. No HTML, no `$_POST`. |
| Views | `app/Views` | HTML only. Loops and `if` for display, no SQL. |
| Core | `app/Core` | Reusable infrastructure (Router, Database, Auth, Csrf, Upload ...). |

## Core classes

| Class | Purpose |
|---|---|
| `Router` | Matches routes, enforces CSRF and role access, calls controllers. |
| `Database` | One shared PDO connection with `all()`, `one()`, `scalar()`, `execute()`, `insert()`. |
| `Auth` | Login (`password_verify`), logout, current user, role homepage. |
| `Csrf` | Create and verify the anti-CSRF token. |
| `Flash` | One-time messages shown after a redirect; remembers typed values after an error. |
| `Validator` | Email, date, length, money and receipt number checks. |
| `Upload` | Safe file storage (size, MIME type, random names, private folder). |
| `View` | Renders a template inside a layout. |
| `Controller` | Base class with `view()`, `redirect()`, `post()`, `query()`, `back()`. |

## Data model

Six tables, as in the SRS: `users`, `document_types`, `requests`, `attachments`, `payments`, `request_logs`
(see `database/schema.sql`). Differences from the SRS diagram are only helper columns and two status values:

* `users.verification_status`, `users.verification_remarks` - store the staff decision on a registration.
* `users.is_active` - lets the administrator deactivate staff accounts.
* `requests.status` also uses `signed` (captain signed) and `cancelled` (resident cancelled).

## Why transactions?

`DocRequest::create()` and `DocRequest::transition()` run inside a database transaction so a request,
its attachments and its log entry are saved together or not at all. `transition()` also updates only
`WHERE status = <expected status>`, so two people cannot process the same request twice.
