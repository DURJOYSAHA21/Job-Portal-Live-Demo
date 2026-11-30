# HireHub: Multi-Role Job Portal

A job portal where **employers** post jobs and manage applicants, **recruiters**
place candidates for client companies, **job seekers** search and apply, and an
**admin** moderates the platform. Built in plain PHP + MySQL with an MVC folder
structure and AJAX, as a three-person team project.

Use it either **per role** (four portals, one per module) or as **one platform**:
a single sign-in that works out who you are, and a single sign-up with an
account-type choice. The landing page explains each role, gives a screenshot
tour of the dashboards and lists the demo logins; the sign-in page can fill in
a demo account with one click.

**Live demo: <https://hirehub.infinityfreeapp.com>** (log in with the
[demo accounts](#demo-accounts) below)

![HireHub landing page](docs/screenshots/01-landing.png)

---

## Features

| Role | What they can do |
|---|---|
| **Everyone** | Landing page with a card per role, how-it-works steps and a dashboard tour · one sign-in for every role (redirects to the right dashboard, one-click demo accounts) · one sign-up for job seekers, employers and recruiters with a live password checklist (employers and recruiters then add company / agency details and wait for admin approval) · admin announcements on every dashboard |
| **Employer** | Two-step sign-up with company profile and logo · post, edit, close, repost and draft jobs · view and filter applicants (AJAX) · move applicants through *submitted → reviewed → shortlisted → interview → hired / rejected* · two-way messages with applicants · company and per-job analytics · see recruiters working with the company · file complaints |
| **Recruiter** | Agency profile · manage client companies (registered or standalone) · post jobs for clients · search candidates by skill and experience (AJAX) · send outreach to candidates · candidate pipeline across all clients · placement history · analytics and per-client reports |
| **Job seeker** | Profile with résumé and photo · browse and filter jobs (AJAX) · apply with a PDF résumé · save jobs · job alerts with notifications when a matching job is posted · choose whether recruiters may see the résumé · messages with employers and recruiter outreach · track and withdraw applications · report a job |
| **Admin** | Approve, suspend and reactivate users · manage categories, jobs and announcements · resolve complaints · platform policies (job and application limits are enforced) · analytics and a monthly report with CSV export |

## Screenshots

| Employer dashboard | Applicants (filterable) |
|---|---|
| ![Employer dashboard](docs/screenshots/02-employer-dashboard.png) | ![Applications](docs/screenshots/03-employer-applications.png) |
| **Applicant detail** | **Company analytics** |
| ![Applicant detail](docs/screenshots/04-employer-applicant-detail.png) | ![Analytics](docs/screenshots/05-employer-analytics.png) |
| **Recruiter dashboard** | **Recruiter candidate pipeline** |
| ![Recruiter dashboard](docs/screenshots/06-recruiter-dashboard.png) | ![Pipeline](docs/screenshots/07-recruiter-pipeline.png) |
| **Recruiter clients** | **Seeker: browse jobs** |
| ![Clients](docs/screenshots/08-recruiter-clients.png) | ![Browse jobs](docs/screenshots/09-seeker-browse-jobs.png) |
| **Seeker: messages + recruiter outreach** | **Admin dashboard** |
| ![Messages](docs/screenshots/10-seeker-messages.png) | ![Admin](docs/screenshots/11-admin-dashboard.png) |
| **One sign-in for every role** | **One sign-up with account type** |
| ![Sign in](docs/screenshots/12-merged-sign-in.png) | ![Sign up](docs/screenshots/13-merged-sign-up.png) |

## Tech stack

- **Backend:** PHP 8 (no framework), MVC folders per module
- **Database:** MySQL / MariaDB, 17 tables with foreign keys
- **Frontend:** HTML, CSS, vanilla JavaScript (`XMLHttpRequest` for filtering, search and status updates)
- **Server:** Apache (XAMPP locally)

## Architecture

```mermaid
flowchart LR
    B[Browser] -->|HTML forms / AJAX| C[Controllers]
    C --> M[Models]
    M -->|prepared statements| DB[(MySQL)]
    C --> V[Views]
    V --> B
    subgraph shared ["Shared, loaded on every request"]
      CFG[config.php] --- ERR[errors.php] --- CSRF[csrf.php]
    end
    C -.-> shared
```

```
job-portal/
├── index.php            # landing page (styles and screenshots in assets/landing/)
├── assets/landing/      # landing page CSS and dashboard screenshots
├── auth/                # one sign-in and one sign-up for the whole platform (+ auth.js, photos in img/)
├── config.example.php   # copy to config.php (DB settings, debug switch)
├── csrf.php             # CSRF tokens + session cookie hardening
├── errors.php           # show errors locally, hide + log them in production
├── database/
│   ├── schema.sql       # 17 tables
│   └── seed.sql         # demo data
├── durjoy/              # Employer + Recruiter modules
│   ├── controller/  model/  view/  assets/  uploads/
├── prachi/              # Job seeker module
│   ├── Controller/  Model/  View/  uploads/
└── progga/              # Admin module
    ├── controller/  model/  view/
```

Each module follows the same flow: a **view** posts to a **controller**, the
controller validates input and calls a **model**, and the model talks to the
database through `db.php`. All modules share one database and one session.

## My contribution (Durjoy Saha)

- **Built the Employer and Recruiter modules**, the largest part of the project:
  91 PHP files (~7,000 lines), 38 pages, ~500 lines of JavaScript (AJAX
  filtering, candidate search, live status changes) and ~3,300 lines of CSS.
- **Integrated and secured the whole project** across all three modules. Every change is documented step by step in
  [CHANGES.md](CHANGES.md):
  1. Made it runnable from a clean checkout: one merged schema, consistent demo data
  2. One config file for DB settings; UTF-8 (Bangla) everywhere
  3. Fixed cross-module id bugs (wrong applicants and companies shown)
  4. Fixed broken résumé links and a stored XSS
  5. SQL injection audit and fix
  6. CSRF protection on every form, AJAX call and data-changing link
  7. Session hardening
  8. Upload hardening
  9. Error details hidden from visitors
  10. Role checks on every page (employers, recruiters and admins could open each other's pages)
  11. One sign-in for every role
  12. One sign-up for job seekers, employers and recruiters
  13–18. Completed every feature in the assignment brief: two-way employer messaging,
     alert notifications, "posted by" agency, résumé visibility, enforced admin
     policies, announcements on all dashboards
- **Readable UI:** fixed the employer/recruiter sidebar contrast (1.5:1 → 10.9:1).

## Security

| Area | How it's handled |
|---|---|
| SQL injection | Prepared statements (`bind_param`); remaining raw queries cast or escape every value; audited |
| Passwords | `password_hash()` / `password_verify()` (bcrypt); never stored in the session |
| XSS | Output escaped with `htmlspecialchars()`; file names URL-encoded in links |
| CSRF | Per-session token checked on all 40 POST handlers (HTTP 403 otherwise), sent by forms, AJAX (`X-CSRF-Token`) and data-changing links |
| Sessions | New session id at login (`session_regenerate_id`); cookie is `HttpOnly` + `SameSite=Lax` (+ `Secure` on HTTPS) |
| Access control | Every page checks the user's **role**, not just that someone is logged in (tested: each role is blocked from the other modules' pages); no page shows data to a logged-out visitor; records are scoped to their owner (spot-checked: employers, recruiters and seekers can't open each other's jobs, applicants or conversations by changing the id in the URL) |
| File uploads | Content checked (real PDF / real image), random 128-bit file names, no folder listing, no scripts run from upload folders |
| Errors | `debug` switch: details shown locally; on a server visitors see a short message and details go to the error log |
| Secrets | DB credentials in `config.php`, which is git-ignored |

The full list of what was found, how it was fixed and how it was tested
(including the "before" results) is in [CHANGES.md](CHANGES.md).

## Run it locally

1. Install [XAMPP](https://www.apachefriends.org/) and start **Apache** and **MySQL**.
2. Put this folder in `C:\xampp\htdocs\job-portal`.
3. Create the database and load the data, either in phpMyAdmin (create
   `job_portal_project` with collation `utf8mb4_unicode_ci`, then **Import**
   `database/schema.sql` and then `database/seed.sql`) or from a terminal:
   ```bash
   mysql -u root -e "CREATE DATABASE job_portal_project CHARACTER SET utf8mb4"
   mysql -u root job_portal_project < database/schema.sql
   mysql -u root job_portal_project < database/seed.sql
   ```
4. Copy `config.example.php` to `config.php`. Locally, set `"debug" => true`.
5. Open <http://localhost/job-portal/> and click **Sign in** (one login for every role)
   or **Get started** to create an account. Each role's own portal is linked from the
   "Who it's for" cards.

## Demo accounts

Local demo data from `database/seed.sql`. All people and companies are fictional.

| Role | Email | Password |
|---|---|---|
| Employer | durjoy@gmail.com | Durjoy12@ |
| Recruiter | durjoy.recruiter@gmail.com | Durjoy12@ |
| Job seeker | prachi@gmail.com | Prachi12@ |
| Admin | progga@gmail.com | Progga12@ |
| Any `@example.com` user | | Demo1234@ |

All of these work on both the role portals and the merged **Sign in** page, where the
demo-account buttons fill them in for you.

## Credits

The photos on the sign-in and sign-up pages are from Unsplash (free under the
[Unsplash License](https://unsplash.com/license)):
[charlesdeluvio](https://unsplash.com/photos/rRWiVQzLm7k) and
[WOCinTech Chat](https://unsplash.com/photos/wKtu9VLr5JM).

## Known limitations

- Anyone with the exact link to an uploaded résumé can open it. Links are
  random and folders can't be listed, but downloads aren't permission-checked
  yet (next step: serve files through a PHP page that checks access).
- The three modules use slightly different coding styles because they were
  written by different people.
- The automated tests used while hardening the project (page crawler, form
  tests, CSRF/session/upload/error checks) are not part of this repository yet.
- The live demo is a free host and everyone shares the same demo accounts, so
  visitors can change its data (for example as the admin). It is reset from
  `database/seed.sql` when that happens.

## Team

| Member | Module |
|---|---|
| **Durjoy Saha** | Employer + Recruiter (`durjoy/`), project integration and security |
| Protiti Sahajee Prachi | Job seeker (`prachi/`) |
| Progga Fariba Haq | Admin (`progga/`) |
