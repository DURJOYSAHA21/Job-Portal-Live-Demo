# Job Portal: change log

Every change made to this improved copy, in order, with the reason and the exact
steps to repeat it by hand in the main repo. Code edits are kept to the minimum
needed and follow the style of the file they touch.

Status legend: ✅ done · 🔜 planned · 🐞 bug found, not fixed yet

---

## Setup (outside the repo, nothing to copy)

> **Final state (2026-10-30):** the `.git` folder was removed so you can start the
> new repo with fresh history (`git init`). The old history (including the 13
> step commits) is backed up outside the project in
> `G:\cv-projects\_testing\job-portal-history.bundle` (restore with
> `git clone job-portal-history.bundle`). Delete that file if you don't need it.
> A final clean-install run passed every test on the PHP dev server, a
> production-like server and Apache.

These were only done to test safely. They are **not** project changes.

- Cloned `DURJOYSAHA21/JOB-PORTAL` to `G:\cv-projects\job-portal`. `git push` is
  disabled on this clone (`git remote set-url --push origin DISABLED-no-push`),
  so nothing can reach GitHub by accident.
- Testing uses a **separate** MariaDB (XAMPP's own `mysqld.exe`, its own data
  folder `G:\cv-projects\_testing\testdb`, port **3307**), so your XAMPP
  databases on 3306 are never touched.
- The app runs with PHP's built-in server: `php -S 127.0.0.1:8099` from the
  repo root. Since step 2 the port comes from `config.php`.
- Test tools live in `G:\cv-projects\_testing\tools` (outside the repo):
  - `reset_job_db.sh` recreates the test DB from `database/` and clears test uploads.
  - `job_smoke.py` logs in as each demo role, follows every link from the
    dashboard like a user would, and reports PHP errors, HTTP 500s and pages
    that kick you back to login. It also checks that every link/include
    matches the real file name's upper/lower case.
  - Added later: `job_csrf.py` (step 5), `job_session.py` (6), `job_uploads.py` (7),
    `job_errors.py` (8), `job_resume.py` / `job_resume_xss.py` (3b), `job_sqli.py` (4),
    `job_screenshots.py` (9, uses Playwright in a separate venv), `job_roles.py` (10),
    `job_merged.py` (11), `job_signup.py` (12), `job_features.py` (brief check),
    `job_messages.py` (13), `job_alert_notify.py` (14), `job_posted_by.py` (15),
    `job_resume_visibility.py` (16), `job_policies.py` (17), `job_announcements.py` (18), and an isolated
    Apache on port 8098 (`G:\cv-projects\_testing\apache\httpd-test.conf`) for
    `.htaccess` behaviour.
  - `job_forms.py` (added in step 2) **submits** the key forms/AJAX calls across
    all four roles (post/edit job, status change, messages, complaints,
    apply with résumé, register, approve employer, policies...) and checks the
    database afterwards. Since step 3 it also checks that pages show the
    *right* data (who applied, which company, which recruiter). It sends the page's hidden fields too, so it keeps
    working once CSRF tokens are added.

---

## Step 1 ✅ Make the project runnable from a clean checkout

### Why

Nobody could set the project up from the repo:

1. **The root `job_portal_project.sql` (commit "The main sql file") is broken.**
   It was exported from a damaged database. Every table is just an error comment
   (`#1932 - Table ... doesn't exist in engine`) with no `CREATE TABLE`.
2. **There were three different schemas** (`durjoy/`, `prachi/`, `progga/`), and
   each one only works with part of the code:
   - `durjoy` code sets application status `'hired'` → not in durjoy's schema.
   - `durjoy` + `prachi` code use `'reviewed'` / `'interview'`, `prachi` uses
     `'withdrawn'` → not in prachi's or progga's schema.
   - Tested: `UPDATE applications SET status='hired'` on durjoy's schema and
     `status='interview'` on prachi's schema both fail with
     `ERROR 1265 Data truncated for column 'status'`.
   - `complaints.resolved_at` (used by the admin module) only existed in progga's.
3. **The README demo accounts did not exist** in any dump, so nobody could log in.
4. **Prachi's sample data had shifted IDs.** TechCorp's company profile
   pointed to a *seeker*, and jobs were owned by a seeker and the admin.
5. **`index.php` linked to `prachi/view/login_view.php`** but the folder is
   `prachi/View/`. Fine on Windows, **404 on Linux hosting** (most free PHP
   hosts).
6. **Personal files were committed** in `prachi/uploads/resumes/`: four copies of
   a "Data Com Section-M Final Marks" sheet (other students' marks) and a
   lecture PDF, plus two test logos. The old dumps also held real email
   addresses (yours and Prachi's).

### What changed

| File | Change |
|---|---|
| `database/schema.sql` | **New.** One schema for all modules: Prachi's 17 tables + `applications.status` now `('submitted','reviewed','shortlisted','interview','rejected','hired','withdrawn')` + `complaints.resolved_at` + `seeker_profiles.preferred_location` widened to 255. Wrapped in `SET FOREIGN_KEY_CHECKS` so it imports in any order. |
| `database/seed.sql` | **New.** Consistent demo data: 1 admin, 7 employers (1 awaiting approval), 3 recruiters, 9 seekers, 16 jobs (active/closed/draft, employer- and recruiter-posted), 20 applications covering every status, plus messages, outreach, clients, saved jobs, alerts, notifications, complaints, announcement. Dates use `NOW()` so dashboards always look current. All people and emails are fictional except the 4 README demo logins. |
| `index.php` line 135 | `prachi/view/login_view.php` → `prachi/View/login_view.php` (only this one word). |
| `.gitignore` | Added rules so uploaded files are never committed but the upload folders are kept. |
| `durjoy/uploads/logos/.gitkeep`, `prachi/uploads/resumes/.gitkeep`, `prachi/uploads/profile_pics/.gitkeep` | **New, empty.** Keep the folders the code saves uploads into. |
| `job_portal_project.sql`, `durjoy/job_portal_project.sql`, `prachi/job_portal.sql`, `progga/database.sql` | **Deleted** (broken or replaced by `database/`). |
| `prachi/uploads/resumes/*.pdf` (5 files), `durjoy/uploads/logos/*.jpg` (2 files) | **Deleted** (personal / test uploads). |

### How to apply it in the main repo

1. Copy the `database/` folder from this copy into the main repo root.
2. In `index.php`, find `href="prachi/view/login_view.php"` and change `view` to `View`.
3. Append to `.gitignore`:
   ```gitignore
   # Files users upload while running the app (keep the folders)
   */uploads/**/*
   !*/uploads/**/
   !*/uploads/**/.gitkeep
   ```
4. Create the three empty `.gitkeep` files listed above.
5. Remove the old files:
   ```bash
   git rm job_portal_project.sql durjoy/job_portal_project.sql prachi/job_portal.sql progga/database.sql
   git rm durjoy/uploads/logos/*.jpg prachi/uploads/resumes/*.pdf
   ```
6. Load the database locally (⚠️ this **replaces** your local `job_portal_project` DB;
   export it first in phpMyAdmin if you want to keep anything):
   - phpMyAdmin → drop `job_portal_project` → create it again with collation
     `utf8mb4_unicode_ci` → **Import** `database/schema.sql` → **Import**
     `database/seed.sql`.
   - or from a terminal:
     ```bash
     mysql -u root -e "DROP DATABASE IF EXISTS job_portal_project; CREATE DATABASE job_portal_project CHARACTER SET utf8mb4"
     mysql -u root job_portal_project < database/schema.sql
     mysql -u root job_portal_project < database/seed.sql
     ```
7. Log in with the demo accounts:

   | Role | Email | Password |
   |---|---|---|
   | Admin | progga@gmail.com | Progga12@ |
   | Employer | durjoy@gmail.com | Durjoy12@ |
   | Recruiter | durjoy.recruiter@gmail.com | Durjoy12@ |
   | Seeker | prachi@gmail.com | Prachi12@ |
   | Any `@example.com` user | | Demo1234@ |

### Tested

- Schema + seed load into an empty DB with strict SQL mode. No orphan rows; every
  profile/job/application points to a user with the right role.
- All 5 demo logins verify against their bcrypt hashes.
- Smoke test, all four roles log in: **112/112 pages load with no PHP errors**
  (employer 27, recruiter 23, seeker 31, admin 31). Case check: 0 mismatches.
- Tried to break it:
  - Old schemas reject the other modules' status values; new schema accepts all 7. ✅
  - Bangla + emoji (`ঢাকা 🚀`) stored and read back byte-for-byte. ✅
  - Loading `seed.sql` twice fails with `Duplicate entry`. **Expected:** it is
    for an empty database (step 6 drops and recreates it).
  - A file dropped into `uploads/` is ignored by git; `.gitkeep` is not. ✅

### Learn: what this step teaches

- **A repo is only as good as its setup path.** Reviewers clone, import the SQL,
  log in. If any of those fail, they stop. Test the path from a *clean* checkout,
  not from your own machine where the DB already exists.
- **One source of truth for the schema.** Three exports drifted apart because
  each person changed their local DB. Keep `schema.sql` in git and change it
  there first, so everyone imports the same thing.
- **Seed data is part of the product.** Realistic data with every status means
  dashboards, filters and charts actually show something in a demo.
- **Windows hides case bugs.** `View` and `view` are the same folder on Windows,
  different folders on Linux servers.
- **Don't commit uploads.** Anything a user uploads (CVs, marks sheets) can hold
  other people's personal data. Ignore the contents, keep the folder with `.gitkeep`.

---

## Step 1b ✅ Fix: timestamp columns lost their default (found in step 2 testing)

### Why

Step 1 used Prachi's schema as the base. Her `created_at`-style columns are
`datetime NOT NULL` **with no default**, while yours and Progga's had
`DEFAULT current_timestamp()`. Your code relies on that default, so
**employer registration crashed**:

```
Fatal error: Uncaught mysqli_sql_exception: Field 'created_at' doesn't have a default value
in durjoy/model/personal-info-model.php:11
```

The step 1 smoke test only *opened* pages, so it missed this. That's why the
form test (`job_forms.py`) was added.

### What changed

`database/schema.sql`: 10 columns now end in `DEFAULT current_timestamp()`:
`applications.applied_at`, `complaints.created_at`, `job_alerts.created_at`,
`jobs.created_at`, `messages.sent_at`, `notifications.created_at`,
`recruiter_clients.added_at`, `recruiter_outreach.sent_at`,
`saved_jobs.saved_at`, `users.created_at`.

Example (same pattern on every line):
```sql
-- before
  `created_at` datetime NOT NULL,
-- after
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
```

### How to apply it in the main repo

Copy `database/schema.sql` again (it already includes this fix), then reload
the DB as in step 1, point 6.

### Tested

- Compared every column against all three old schemas: **0 columns** now lack a
  default that any old schema had (was 9).
- Employer registration through the real two-page form works and lands on
  "waiting for approval" as designed.

### Learn

- **"No errors on the page" ≠ "it works".** Opening pages tests reads only.
  Writes (forms, AJAX) need their own test that checks the DB afterwards.
- When merging schemas, compare **defaults and NULL rules**, not just column
  names and types. Inserts that skip a column depend on its default.

---

## Step 2 ✅ Database settings in one file + utf8mb4 on every connection

### Why

1. Each module had its own hard-coded host/user/password in `db.php`. To
   deploy, you'd have to edit 3 files and risk committing the hosting password.
2. **Bangla text got garbled on servers that default to `latin1`.** Only
   `progga/db.php` called `set_charset("utf8mb4")`. Tested with the old
   `durjoy/db.php`: the name `দুর্জয় সাহা` was stored double-encoded (134 hex
   chars instead of 68). Your XAMPP happens to default to utf8mb4, which hid it.
3. The root `db.php` was not used by any file (each module includes its own).

### What changed

| File | Change |
|---|---|
| `config.example.php` | **New.** Template with host, port, username, password, db_name. Committed. |
| `config.php` | **New, not committed** (in `.gitignore`). Your real settings. Copy of the example. |
| `.gitignore` | Added `/config.php`. |
| `durjoy/db.php` | Read the 4 values from `config.php`, pass the port, add `set_charset("utf8mb4")`. |
| `prachi/db.php` | Same, in Prachi's procedural style. |
| `progga/db.php` | Same, in Progga's class style. The 4 hard-coded `private` properties are gone because `connect()` reads the config. |
| `db.php` (root) | **Deleted** (unused). |

### How to apply it in the main repo

1. Create `config.example.php` in the repo root:
   ```php
   <?php
   // Database settings for every module (durjoy, prachi, progga).
   // Copy this file to config.php and fill in your own values.
   // config.php is listed in .gitignore, so real passwords never reach GitHub.
   return [
       "host"     => "localhost",
       "port"     => 3306,
       "username" => "root",
       "password" => "",
       "db_name"  => "job_portal_project",
   ];
   ```
2. Copy it to `config.php` (same folder) and append to `.gitignore`:
   ```gitignore
   # Real database settings (copy config.example.php to config.php)
   /config.php
   ```
3. `durjoy/db.php`: inside `connect()`, replace the 4 hard-coded lines and the
   `new mysqli` line with:
   ```php
        $config = require __DIR__ . "/../config.php";
        $servername = $config["host"];
        $username = $config["username"];
        $password = $config["password"];
        $db_name = $config["db_name"];
        $conn =new mysqli($servername, $username, $password, $db_name, $config["port"]);
        $conn->set_charset("utf8mb4");
        return $conn;
   ```
4. `prachi/db.php`: replace the 4 hard-coded lines with
   ```php
   $config = require __DIR__ . "/../config.php";
   $host = $config["host"];
   $username = $config["username"];
   $password = $config["password"];
   $db_name = $config["db_name"];
   ```
   add `, $config["port"]` as the last argument of `new mysqli(...)`, and add
   `$conn->set_charset("utf8mb4");` after the `connect_error` check.
5. `progga/db.php`: delete the 4 `private $...` lines; at the top of `connect()`
   add `$config = require __DIR__ . "/../config.php";` and change the
   `new mysqli(...)` arguments to
   `$config["host"], $config["username"], $config["password"], $config["db_name"], $config["port"]`.
6. `git rm db.php` (the root one).

### Tested

- Server started **without** any port override: all pages still load, so the
  port really comes from `config.php`.
- Each module's connection now reports `utf8mb4` (was `latin1` for durjoy and
  prachi on the test server).
- Bangla before/after: old `durjoy/db.php` → garbled; new → byte-for-byte correct.
- End-to-end: registered an employer with a Bangla name and company through the
  real form; both stored correctly; the admin's user list shows the Bangla name.
- Smoke test 112/112 pages. Form test: 21/24 (the 3 failures are the
  recruiter ID conflict below, not this step).

### Learn

- **Config vs code.** Settings that change per machine (DB host, password) live
  in one config file that is *not* committed. A `config.example.php` shows
  others what to fill in.
- **`require` vs `require_once` for config.** `connect()` runs many times per
  request. `require_once` would return `true` on the second call instead of the
  array, so `require` is used on purpose.
- **Always set the connection charset.** The DB storing utf8mb4 isn't enough;
  the *connection* must say utf8mb4 too, or PHP sends bytes the server
  misreads.

---

## Step 3 ✅ Make every module agree on which id a column holds

### Why

The three modules were built against three different databases, so the same
column meant different things in different modules. With one shared database:

1. **Employer applicant lists showed the wrong people.** Job 1 (applied to by
   Tanvir, Prachi, Farhana) listed **Nusrat Jahan**, who never applied, and hid
   all three real applicants. Same on the recruiter's applications, pipeline
   and placements pages. Cause: `durjoy/` joins `a.seeker_id = sp.id` (seeker
   *profile* id) in 10 queries, but applications are only ever created by
   Prachi's apply form, which stores the seeker's **user** id.
2. **Recruiter pages showed the wrong company.** TechCorp's "Laravel Developer"
   job showed as **BuildRight Engineering**. The client list said **0 jobs
   posted** for every client. Cause: `jobs.employer_id` is a **user** id (your
   own original schema says `jobs.employer_id → employer_profiles.user_id`),
   but 8 queries compared it with `employer_profiles.id`.
3. **Recruiter ids.** Your recruiter code stores the recruiter's **profile**
   id (`getRecruiterProfileId()`) in `jobs.recruiter_id`,
   `recruiter_clients.recruiter_id` and `recruiter_outreach.recruiter_id`, and
   an employer **profile** id in `recruiter_clients.employer_id`, matching your
   original schema. Prachi's and Progga's code read those columns as **user** ids:
   - a seeker's inbox showed outreach as coming from the wrong user;
   - replying to the **admin** (user 1) marked outreach from recruiter
     **profile** 1 as "responded";
   - the admin job list named the wrong recruiter and its recruiter filter
     returned nothing;
   - the monthly report counted **0 jobs** for every recruiter.
   The recruiter demo account also showed no jobs and no clients.

Decisions (made by you):
- **Recruiter ids**: keep your recruiter code; change the teammates' reads.
- **Seeker ids** and **employer ids**: fix the joins in your code (fewer edits,
  and it matches how the data is actually written).

The rule from now on (also written at the top of the jobs section in `seed.sql`):

| Column | Holds |
|---|---|
| `jobs.employer_id`, `applications.seeker_id`, `recruiter_outreach.seeker_id`, `messages.*`, `complaints.*` | **users.id** |
| `jobs.recruiter_id`, `applications.recruiter_id`, `recruiter_clients.recruiter_id`, `recruiter_outreach.recruiter_id` | **recruiter_profiles.id** |
| `recruiter_clients.employer_id` | **employer_profiles.id** |

### What changed

**Schema** (`database/schema.sql`): foreign keys now match the rule. Delete
rules are copied from your original schema.

| Constraint | Before | After |
|---|---|---|
| `jobs_ibfk_2` (`jobs.recruiter_id`) | `users(id)` SET NULL | `recruiter_profiles(id)` SET NULL |
| `recruiter_clients_ibfk_1` (`recruiter_id`) | `users(id)` CASCADE | `recruiter_profiles(id)` CASCADE |
| `recruiter_clients_ibfk_2` (`employer_id`) | *(none)* | `employer_profiles(id)` CASCADE, plus `KEY employer_id` |
| `recruiter_outreach_ibfk_1` (`recruiter_id`) | `users(id)` CASCADE | `recruiter_profiles(id)` CASCADE |
| `applications_ibfk_3` (`recruiter_id`) | *(none)* | `recruiter_profiles(id)` SET NULL, plus `KEY recruiter_id` |

**Seed** (`database/seed.sql`): employer and recruiter profiles get explicit
ids (they are deliberately *different* numbers from the user ids, so any code
that mixes them up shows wrong data and the tests catch it); every recruiter
column now holds profile ids; one new outreach message to Prachi so her inbox
shows recruiter outreach.

**Your code, `durjoy/`**: 18 one-word edits, no other changes.

| File : line | Before | After |
|---|---|---|
| `model/application-model.php` : 10, 45, 76, 114 | `JOIN seeker_profiles sp ON a.seeker_id = sp.id` | `... = sp.user_id` |
| `model/message-model.php` : 41 | same | same |
| `model/complaint-model.php` : 43 | same | same |
| `model/recruiter/recruiter-application-model.php` : 11, 30 | same | same |
| `model/recruiter/recruiter-pipeline-model.php` : 13 | same | same |
| `model/recruiter/recruiter-placement-model.php` : 13 | same | same |
| `model/recruiter/recruiter-application-model.php` : 14, 33 | `LEFT JOIN employer_profiles ep ON j.employer_id = ep.id` | `... = ep.user_id` |
| `model/recruiter/recruiter-pipeline-model.php` : 16 | same | same |
| `model/recruiter/recruiter-placement-model.php` : 16 | same | same |
| `model/recruiter/recruiter-analytics-model.php` : 77 | same | same |
| `model/job-model.php` : 155 | `(SELECT company_name FROM employer_profiles WHERE id = j.employer_id LIMIT 1)` | `... WHERE user_id = j.employer_id ...` |
| `model/recruiter/recruiter-job-filter-model.php` : 10 | same | same |
| `model/recruiter/recruiter-client-model.php` : 10 | `... AND employer_id = rc.employer_id) as jobs_posted` | `... AND employer_id = ep.user_id) as jobs_posted` |

**Prachi's code**:

| File | Change |
|---|---|
| `prachi/Model/message_model.php` `getRecruiterOutreach()` | Join `recruiter_profiles rp ON ro.recruiter_id = rp.id` then `users u ON rp.user_id = u.id` (was `users u ON ro.recruiter_id = u.id` + a second `LEFT JOIN recruiter_profiles`); also select `u.id AS recruiter_user_id`. |
| `prachi/View/messages_view.php` lines 69, 127 | `$ro['recruiter_id']` → `$ro['recruiter_user_id']` (the chat match and the Reply link need the user id). |
| `prachi/Controller/messages_controller.php` lines 23, 39 | `WHERE recruiter_id = $recipientId` → `WHERE recruiter_id = (SELECT id FROM recruiter_profiles WHERE user_id = $recipientId)` (same for `$otherUserId`). ⚠️ These two queries are still open to SQL injection. That's fixed in step 4. |
| `prachi/Model/job_model.php` `getJobById()` | Add `rp.user_id AS recruiter_user_id` and `LEFT JOIN recruiter_profiles rp ON j.recruiter_id = rp.id`. |
| `prachi/Controller/complaint_controller.php` line 25 | `$job['recruiter_id']` → `$job['recruiter_user_id']` (the complaint subject must be a user). |

**Progga's code**, `progga/model/admin-model.php`:

| Function | Change |
|---|---|
| `getJobs()` join | `LEFT JOIN users ru ON j.recruiter_id = ru.id` → `LEFT JOIN recruiter_profiles rp ON j.recruiter_id = rp.id` + `LEFT JOIN users ru ON rp.user_id = ru.id` |
| `getJobs()` recruiter filter | `AND j.recruiter_id = ?` → `AND ru.id = ?` (the dropdown sends user ids) |
| `analytics()` `active_recruiters` | `LEFT JOIN jobs j ON u.id = j.recruiter_id` → `LEFT JOIN recruiter_profiles rp ON u.id = rp.user_id` + `LEFT JOIN jobs j ON rp.id = j.recruiter_id` |
| `monthlyReport()` `most_active_recruiter` | same as above, keeping `AND DATE(j.created_at) BETWEEN ? AND ?` on the jobs join |

### How to apply it in the main repo

1. Copy `database/schema.sql` and `database/seed.sql` again and reload the DB
   (step 1, point 6).
2. In `durjoy/`, do the 18 replacements in the table above. They are exact
   text replacements, so find/replace inside each listed file is enough:
   - `JOIN seeker_profiles sp ON a.seeker_id = sp.id` → `JOIN seeker_profiles sp ON a.seeker_id = sp.user_id` (10×)
   - `LEFT JOIN employer_profiles ep ON j.employer_id = ep.id` → `LEFT JOIN employer_profiles ep ON j.employer_id = ep.user_id` (5×)
   - `employer_profiles WHERE id = j.employer_id` → `employer_profiles WHERE user_id = j.employer_id` (2×)
   - `employer_id = rc.employer_id) as jobs_posted` → `employer_id = ep.user_id) as jobs_posted` (1×)
3. Make the Prachi and Progga edits in the two tables above.

### Tested

- Form/page test **38/38** (added: real applicants on job 1, recruiter
  dashboard/clients, correct client company, client job count, recruiter
  applications, outreach in Prachi's inbox + Reply link, outreach status only
  changes for the right recruiter, complaint about a recruiter-only job names
  user 3, admin recruiter filter, monthly report count > 0).
- Smoke test: **142/142** pages (up from 112, because real data now shows up
  and adds links).
- **Break tests** (put the old code back, keep the new DB):
  - old `prachi/` + `progga/` → **7 checks fail**, including "replying to user 1
    (admin) leaves the outreach alone";
  - old `durjoy/` → **4 checks fail**: wrong applicants, BuildRight instead of
    TechCorp, 0 jobs posted, recruiter applications missing people.
  So the tests really catch these bugs.

### Not changed (on purpose)

- `durjoy/model/job-model.php:154`, `recruiter-job-filter-model.php:9` and the
  5 `LEFT JOIN recruiter_clients rc ON ... AND j.employer_id = rc.employer_id`
  joins still compare a user id with a profile id. They only look up
  `company_name_override`, which is only set for *standalone* (unregistered)
  clients, whose `employer_id` is NULL anyway. So they never change what's
  shown. Left alone to keep edits minimal.
- Jobs posted for a **standalone** client show "N/A" as the company, because
  the `jobs` table has no column saying which client a job is for. That's a
  design limitation, not a one-line fix.

### Learn

- **Pick one meaning per foreign key and write it down.** `recruiter_id`
  meaning "user" in one module and "profile" in another is invisible until
  modules share data.
- **Coincidences hide id bugs.** In each person's own test data, profile ids
  happened to equal user ids (seeker 1 = user 1...), so wrong joins still
  showed the right person. The new seed uses *different* numbers on purpose.
- **A join that silently drops rows is worse than a crash.** `JOIN seeker_profiles
  sp ON a.seeker_id = sp.id` didn't error. It just showed the wrong applicant.
  Only a test that checks *who* is on the page catches it.

---

## Step 3b ✅ Employers and recruiters can open résumés

### Why

1. **Every résumé link was a 404.** Prachi's code saves files in
   `prachi/uploads/resumes/` and stores the path *relative to her controller
   folder*: `../uploads/resumes/1793295346_4_My CV final.pdf`. Your pages put
   that whole value after `../../uploads/resumes/`, giving
   `durjoy/uploads/uploads/resumes/...`, a folder that doesn't exist. Tested
   on all 4 links: employer applications list, applicant detail, the AJAX
   filter, and the recruiter's candidate profile.
2. **Stored XSS on the applicant detail page.** That line printed the path with
   no escaping (`<?php echo $resumeFile; ?>`). The file name comes from the
   seeker's upload, and Linux allows `"` `<` `>` in file names. A seeker who
   uploads `x"><img src=x onerror=alert(1)>.pdf` gets their HTML run in the
   employer's browser. Tested: the raw `<img ... onerror>` tag appeared on the
   page. (The list page and AJAX filter already escaped it.)

### What changed (your code, 4 lines)

Each link now uses only the **file name** (`basename()`), URL-encodes it
(`rawurlencode()`, so spaces become `%20` and `"<>` can't break out of the
attribute), and points to the folder where the file really is.

| File : line | Before | After |
|---|---|---|
| `durjoy/view/jobs/applicant-detail-view.php` : 147 | `href="../../uploads/resumes/<?php echo $resumeFile; ?>"` | `href="../../../prachi/uploads/resumes/<?php echo rawurlencode(basename($resumeFile)); ?>"` |
| `durjoy/view/jobs/view-applications-view.php` : 130 | `href="../../uploads/resumes/<?php echo htmlspecialchars($resumeFile); ?>"` | `href="../../../prachi/uploads/resumes/<?php echo htmlspecialchars(rawurlencode(basename($resumeFile))); ?>"` |
| `durjoy/controller/application-filter-controller.php` : 43 | `'<td><a href="../../uploads/resumes/' . htmlspecialchars($resumeFile) . '"` | `'<td><a href="../../../prachi/uploads/resumes/' . htmlspecialchars(rawurlencode(basename($resumeFile))) . '"` |
| `durjoy/view/recruiter/candidate/candidate-profile-view.php` : 124 | `href="../../../uploads/resumes/<?php echo htmlspecialchars($profile['resume_path']); ?>"` | `href="../../../../prachi/uploads/resumes/<?php echo htmlspecialchars(rawurlencode(basename($profile['resume_path']))); ?>"` |

The AJAX filter's HTML is inserted into `durjoy/view/jobs/view-applications-view.php`,
so its link is relative to *that page*, not to the controller folder.

### How to apply it in the main repo

Make the 4 replacements in the table above.

### Tested

- New test `job_resume.py`: Prachi applies with a real PDF named `My CV final.pdf`
  and uploads a profile résumé, then the employer and recruiter click each link.
  **Old code: 4/4 → HTTP 404. New code: 4/4 → HTTP 200 with the right file.**
- New test `job_resume_xss.py`: puts the file name
  `x"><img src=x onerror=alert(1)>.pdf` into an application (written directly
  to the DB, because Windows won't create such a file but Linux will).
  **Old code: raw tag on the applicant detail page. New code: encoded on all 3 pages.**
- Form test 38/38, smoke test 142/142.

### Mistakes in my own testing, caught and fixed

- My first XSS run checked an *earlier, harmless* application by accident.
- My second run opened `applicant-detail-view.php?id=10`, but the page reads
  `app_id`. It silently redirected to the list page, which made the old code
  look safe. The page checks in all three test scripts now **fail if the page
  redirects**, and the wrong parameters in `job_forms.py` (`edit-job-view` uses
  `job_id`; `message-applicant-view` and `applicant-detail-view` use `app_id`)
  were corrected.

### Learn

- **Store file names, not paths.** A path like `../uploads/resumes/x.pdf` only
  makes sense from the folder that saved it. Other modules should rebuild the
  URL from the file name.
- **Anything a user typed, including a file name, is untrusted output.** Escape it
  for where it goes: `rawurlencode()` inside a URL, `htmlspecialchars()` inside HTML.
- **Check that your test looked at the page you think it did.** A redirect can
  make a test pass against the wrong page.

---

## Step 4 ✅ SQL injection audit

### Why / what was checked

Every query that is **not** a prepared statement was listed and each variable
inside it traced back to its source:

| Module | Raw queries | Result |
|---|---|---|
| `durjoy/` | 3 | All 3 contain no variables. Everything else uses prepared statements. No SQL is built by concatenating or interpolating values. |
| `progga/` | 0 | All prepared statements; filters are appended as `AND x = ?` with bound params. |
| `prachi/` | 37 | 36 are safe: ids are cast with `(int)`, text goes through `mysqli_real_escape_string()`, page numbers are `(int)` and the page size is fixed. **1 is injectable.** |

**The injectable one:** `prachi/Controller/messages_controller.php` line 15
read `$recipientId = $_POST['recipient_id'] ?? 0;` with no cast, and put it
straight into the `UPDATE recruiter_outreach ...` query.

Proof (local test DB, logged in as the seeker Prachi): sending
`recipient_id = 3) OR (1=1) OR (1` marked **3 other seekers'** outreach as
"responded". The same hole could be used to read data from other tables.

### What changed

| File : line | Before | After |
|---|---|---|
| `prachi/Controller/messages_controller.php` : 15 | `$recipientId = $_POST['recipient_id'] ?? 0;` | `$recipientId = (int)($_POST['recipient_id'] ?? 0);` |

Same style Prachi already uses a few lines below (`$otherUserId = (int)$_GET['user'];`).

### How to apply it in the main repo

Make the one-line change above.

### Tested

- `job_sqli.py`: **before** the fix, other seekers' rows went from 1 to 4
  "responded"; **after**, unchanged (1 → 1), and a `SLEEP()` payload no
  longer delays the response.
- Pagination edge cases on browse jobs (`?page=0`, `-5`, `abc`, `99999`): no errors.
- Form test 38/38.

### Learn

- **Prefer prepared statements.** Casting and escaping work, but you have to
  remember them for *every* variable. One missed `(int)` is enough.
  With `prepare()` + `bind_param()` the value can never become SQL.
- **"It came from my own form" doesn't make it safe.** `recipient_id` is a
  hidden field, but anyone can send any value with a tool like curl.

---

## Step 5 ✅ CSRF protection on every form, AJAX call and data-changing link

### Why

Without it, any website the user visits while logged in can make their
browser submit your forms. Tested on the old code, while logged in, with
requests that carry no token (what an attacker's page would send). **All of
these succeeded**: delete a job, reject an application, send recruiter outreach,
send a message as the seeker, approve an employer as admin, remove a job as
admin. **0 of 40** POST handlers rejected them.

### How it works

1. `csrf.php` creates a random 64-character token once per session
   (`random_bytes(32)`), stored in `$_SESSION["csrf_token"]`.
2. Every form sends it as a hidden field; every AJAX call sends it in an
   `X-CSRF-Token` header; the 8 GET links that change data add it to the URL.
3. For **every POST request**, `csrf.php` compares the sent token with the
   session's using `hash_equals()` and stops with **HTTP 403** if it's missing
   or wrong, *before* the controller runs. Every module's `db.php` loads
   `csrf.php`, and every controller loads `db.php`, so one check covers all 40
   POST handlers.
4. The 4 GET actions call `csrf_check()` themselves.

### What changed

| What | Where | Lines |
|---|---|---|
| **New** `csrf.php` (repo root) | helpers `csrf_token()`, `csrf_field()`, `csrf_meta()`, `csrf_query()`, `csrf_check()`; auto-check for POST | 52 |
| Load it from each `db.php` | `durjoy/db.php`, `prachi/db.php`, `progga/db.php`: line 2 `require_once __DIR__ . "/../csrf.php";` | 3 |
| Token in every POST form | the line `<?php echo csrf_field(); ?>` right after each `<form ... method="post">` tag: **39 forms in 32 files** (list below) | 39 |
| Load `csrf.php` in pages opened directly (not through a controller) | the 12 login/register/waiting pages (list below) | 12 |
| Token for AJAX pages | `<?php echo csrf_meta(); ?>` right after `<head>` in the 11 pages that load AJAX scripts | 11 |
| Send it from JavaScript | after each `xhttp.open("POST", ...)` / `xhr.open("POST", ...)`: `xhttp.setRequestHeader("X-CSRF-Token", document.querySelector('meta[name="csrf-token"]').content);` (11 calls in 10 files) | 11 |
| GET actions check the token | Prachi's 4 controllers | 7 |
| GET links carry the token | 8 links in 4 Prachi views get `&<?php echo csrf_query(); ?>` before the closing `"` | 8 changed |

**Forms (39 in 32 files):**
- `durjoy/view/`: `company-profile-view.php`, `login-view.php`,
  `jobs/edit-job-view.php`, `jobs/manage-jobs-view.php` (2 forms),
  `jobs/message-applicant-view.php`, `jobs/post-job-view.php`,
  `jobs/submit-complaint-view.php`, `register/company-info-view.php`,
  `register/personal-info-view.php`, `recruiter/recruiter-login-view.php`,
  `recruiter/recruiter-profile-view.php`, `recruiter/client/add-client-view.php`,
  `recruiter/job/manage-jobs-view.php`, `recruiter/job/post-job-view.php`,
  `recruiter/outreach/send-outreach-view.php`,
  `recruiter/register/personal-info-view.php`,
  `recruiter/register/recruiter-agency-info-view.php`
- `prachi/View/`: `alerts_view.php`, `apply_job_view.php`, `complaint_view.php`,
  `login_view.php`, `messages_view.php`, `register_view.php`, `seeker_profile_view.php`
- `progga/view/`: `admin-announcements-view.php` (2), `admin-categories-view.php` (3),
  `admin-complaints-view.php`, `admin-jobs-view.php`, `admin-policies-view.php`,
  `admin-users-view.php` (4), `login-view.php`, `signup-view.php`

**Pages opened directly**, so they get `require_once __DIR__ . "/<../ per folder level>csrf.php";`:
- as line 2 (right after `<?php`): `durjoy/view/login-view.php`,
  `durjoy/view/recruiter/recruiter-login-view.php`,
  `durjoy/view/register/personal-info-view.php`, `durjoy/view/register/company-info-view.php`,
  `durjoy/view/recruiter/register/personal-info-view.php`,
  `durjoy/view/recruiter/register/recruiter-agency-info-view.php`
- **after** their own `session_start();` line (it's unguarded, so it must run
  first or PHP prints "session already active"): `durjoy/view/register/waiting-view.php`,
  `durjoy/view/recruiter/register/waiting-view.php`, `prachi/View/login_view.php`,
  `prachi/View/register_view.php`, `progga/view/login-view.php`, `progga/view/signup-view.php`

Path depth: `durjoy/view/x.php` → `"/../../csrf.php"`, `durjoy/view/register/x.php` →
`"/../../../csrf.php"`, `durjoy/view/recruiter/register/x.php` → `"/../../../../csrf.php"`,
`prachi/View/x.php` and `progga/view/x.php` → `"/../../csrf.php"`.

**AJAX pages (meta tag):** `durjoy/view/jobs/applicant-detail-view.php`,
`jobs/manage-jobs-view.php`, `jobs/view-applications-view.php`,
`recruiter/application/view-applications-view.php`,
`recruiter/candidate/candidate-search-view.php`, `recruiter/job/all-jobs-view.php`,
`recruiter/register/personal-info-view.php`, `recruiter/register/waiting-view.php`,
`register/personal-info-view.php`, `register/waiting-view.php`, `progga/view/admin-jobs-view.php`.

**AJAX scripts (header line):** `durjoy/controller/api/applicant-detail.js`,
`applications.js`, `checkEmail.js`, `manage-jobs.js`, `waiting.js`,
`recruiter/candidate-search.js`, `recruiter/job-filter.js`,
`recruiter/recruiter-applications.js` (2 calls), `recruiter/waiting.js`, `progga/controller/ajax.js`.
(`prachi/Controller/js/browse_jobs.js` is a read-only GET, so it's unchanged.)

**GET actions (Prachi):**

| Controller | Added |
|---|---|
| `alerts_controller.php` | `csrf_check();` as the first line inside `if (... $_GET['action'] === 'delete') {` |
| `notification_controller.php` | `if ($action !== '') { csrf_check(); }` before `if ($action === 'mark_read')` |
| `saved_jobs_controller.php` | `csrf_check();` as the first line inside `if (isset($_GET['action'])) {` |
| `withdraw_application_controller.php` | `csrf_check();` before `$jobId = $_GET['job_id'] ?? 0;` |

Links: `job_details_view.php` (save, unsave, withdraw), `saved_jobs_view.php`
(unsave), `my_applications_view.php` (withdraw), `alerts_view.php` (mark all read,
mark read, delete alert).

### How to apply it in the main repo

1. Copy `csrf.php` to the repo root.
2. Add line 2 to the three `db.php` files.
3. Paste `<?php echo csrf_field(); ?>` after every `<form method="post">` in the
   files listed above (search your editor for `method="post"`).
4. Add the `require_once` line to the 12 directly opened pages (mind the
   "after `session_start()`" ones).
5. Add the meta tag to the 11 AJAX pages and the header line to the 11 AJAX calls.
6. Make the 4 controller and 8 link edits.

### Tested

New test `job_csrf.py`:

| Check | Old code | New code |
|---|---|---|
| POST handlers that reject a token-less POST | **0/40** | **40/40** (HTTP 403) |
| Forged: delete job, reject application, send outreach, send message, approve employer, remove job | all **succeeded** | all **blocked**, DB unchanged |
| Valid token from the attacker's own session / made-up token | (no check) | 403 |
| GET withdraw / save job / delete alert / mark all read without token | succeeded | 403, DB unchanged |
| Same GET actions with the token | n/a | work |
| Read-only GET pages (browse jobs) without token | work | still work |

Total: old code **4/18**, new code **18/18**. Also: form test 38/38 (all forms
and AJAX calls work *with* the token, the way a browser sends it), résumé, XSS
and SQL injection tests pass, smoke test reaches exactly the same 134 pages as
before this step (compared page by page).

### Mistakes while doing this, caught by the tests

- The login pages crashed (`Call to undefined function csrf_field()`) because
  they don't load `db.php` → added the 12 `require_once` lines.
- On 6 of them my line ran *before* their unguarded `session_start()`, causing
  a "session already active" notice → moved it after.

### Notes

- Tokens in GET links can show up in server logs or the `Referer` header. Turning
  those 4 actions into small POST forms would be cleaner, but would mean more edits.
- The token stays the same for the whole session. That's the common approach
  and fine here.

### Learn

- **CSRF = someone else's page making the user's browser submit your forms.**
  The browser attaches the login cookie automatically, so the server must check
  something an attacker's page *can't* know: a secret token printed only into
  your own pages.
- **Check in one place.** Hooking the check into a file every controller
  already loads (`db.php`) means a new controller is protected automatically.
- **Compare secrets with `hash_equals()`**, not `==`, so the comparison takes
  the same time whether the first character or the last one is wrong.

---

## Step 6 ✅ Session hardening

### Why (all tested on the old code)

1. **Session fixation.** The session id was the same before and after login.
   Someone who plants a known session id in a victim's browser (for example,
   on a shared computer) is logged in as the victim as soon as they log in.
   Tested for all 4 roles: the pre-login id still worked after login.
2. **Session cookie readable by JavaScript.** The cookie was sent as
   `PHPSESSID=...; path=/`, with no `HttpOnly` and no `SameSite`. Any XSS bug
   could steal it and take over the account.
3. **The typed password was saved in the session after a failed login**
   (`durjoy/controller/login-controller.php`, 4 places) and on recruiter
   registration errors. Neither page ever shows it again, so it was stored for nothing.
4. **The password hash was stored in the session.** Your two login controllers save
   the whole `SELECT *` row (`$_SESSION['user'] = $user`), including `password_hash`.

### What changed

| File | Change |
|---|---|
| `durjoy/controller/login-controller.php` | 4× `["email" => $email, "password" => $password]` → `["email" => $email]` (same as the recruiter login already does); before `$_SESSION['user'] = $user;` add `session_regenerate_id(true);` and `unset($user["password_hash"]);` |
| `durjoy/controller/recruiter/recruiter-login-controller.php` | under `// Set session` add `session_regenerate_id(true);` and `unset($user["password_hash"]);` |
| `durjoy/controller/personal-info-controller.php` | first line inside `if($insert_id) {`: `session_regenerate_id(true);` (registration logs the user in) |
| `durjoy/controller/recruiter/recruiter-personal-info-controller.php` | same; and `$oldInput` no longer includes `"password"` / `"confirm-password"` |
| `prachi/Controller/login_controller.php` | `session_regenerate_id(true);` before `$_SESSION["user_id"] = $user["id"];` |
| `progga/controller/login-controller.php` | same |
| `csrf.php` | new block right after `session_start()`: a `header_register_callback()` that adds `; HttpOnly; SameSite=Lax` (and `; Secure` on HTTPS) to the session cookie just before the response is sent |

`session_regenerate_id(true)` gives the user a brand-new session id and deletes
the old one, keeping the session data (so the CSRF token survives).

**Why a header callback for the cookie flags?** PHP only accepts cookie settings
*before* `session_start()`, and every one of the ~100 pages calls
`session_start()` itself, with no shared file that runs earlier. The callback
runs right before headers are sent, takes the `Set-Cookie` header PHP is about
to send and adds the flags. It doesn't touch any other cookie, and it doesn't
add a header when the cookie hasn't changed.

My first version re-sent the cookie with `setcookie()` only when the session
was still active. That worked on normal pages but **not on login**: when a page
ends with `header("Location: ...")` + `exit()`, PHP closes the session *before*
sending headers, so the new id went out without HttpOnly. Caught with `curl -i`
on the login response and fixed by rewriting the header instead (tested in
isolation: first visit, repeat visit, regenerate + redirect + exit, and next
to another cookie).

On a real host you can also set these in `php.ini` (`session.cookie_httponly = 1`,
`session.cookie_samesite = Lax`, `session.use_strict_mode = 1`) if the host
allows it. Then the callback simply finds the flags already there and does nothing.

### How to apply it in the main repo

Make the edits in the table, and copy the new block from `csrf.php` (it sits
between `session_start();` and `function csrf_token()`).

### Tested

New test `job_session.py`:

| Check | Old code | New code |
|---|---|---|
| Session cookie has HttpOnly and SameSite=Lax (normal page) | ❌ | ✅ |
| **Login response** cookie has them (all 4 roles) | ❌ | ✅ |
| Session id changes on login (all 4 roles) | ❌ same id | ✅ |
| Old id no longer logged in after login (all 4 roles) | ❌ HTTP 200 | ✅ redirect to login |
| New id logged in | ✅ | ✅ |
| Session file has no typed password after a failed login | ❌ | ✅ |
| Session file has no password hash after login | ❌ | ✅ |

Old code **5/21**, new code **21/21**. Every other test passes too (forms 38/38,
CSRF 18/18, résumé, XSS, SQL injection, smoke 134/134).

### Learn

- **Give a new session id when someone logs in.** Always call
  `session_regenerate_id(true)` when privileges change: login, registration that
  logs in, switching roles.
- **Keep secrets out of the session.** It's stored on the server's disk; if
  anything leaks it, the less it holds the better. Never store passwords or
  hashes there; store the user's id and role.
- **HttpOnly** stops JavaScript (and so XSS) from reading the login cookie;
  **SameSite=Lax** stops most cross-site requests from carrying it.
- **Test the exact response that matters.** The flags were right on every
  page except the one place they matter most, the login redirect.

---

## Step 7 ✅ Upload hardening

### Why (all tested on the old code, on real Apache)

1. **Apache listed every uploaded file.** XAMPP's Apache has folder listings on
   by default, so opening `/prachi/uploads/resumes/` in a browser showed an
   "Index of" page linking to **every résumé** (other people's CVs = personal
   data). Same for profile pictures and logos.
2. **Guessable file names.** Résumés were saved as
   `<unix time>_<user id>_<original name>.pdf` or `<unix time>_<original name>.pdf`.
   There are only 86,400 seconds in a day and most people call the file "CV.pdf".
3. **Only the file name was checked.** Any file renamed to `.pdf` was accepted
   as a résumé (tested with plain text and with HTML + `<script>`); any file
   renamed to `.png` was accepted as a company logo (tested with PHP code).
4. **Original names kept.** A profile picture uploaded as `me.php.png` was stored
   as `1793300360_me.php.png`, and some Apache setups run any file with `.php`
   anywhere in its name. A real PDF named `My "CV" <final>.pdf` **failed to
   upload** on Windows, which doesn't allow `"` `<` `>` in file names.
5. **A `.php` file inside the uploads folder ran.** If anything ever let one
   through, it would execute on the server. Tested by placing a test file there:
   it printed `EXECUTED-42`.

### What changed

| File | Change |
|---|---|
| `prachi/Controller/apply_job_controller.php` | after the `.pdf` extension check: `} elseif (file_get_contents($resume['tmp_name'], false, null, 0, 5) !== '%PDF-') { $errors['resume'] = "This file is not a valid PDF"; }`; saved name → `$uploadDir . bin2hex(random_bytes(16)) . ".pdf"` |
| `prachi/Controller/seeker_profile_controller.php` | same PDF check for the profile résumé; résumé name → `$resumeUploadDir . bin2hex(random_bytes(16)) . ".pdf"`; picture name → `$profilePicUploadDir . bin2hex(random_bytes(16)) . "." . $imageFileType` (extension already checked against jpg/jpeg/png/gif) |
| `durjoy/controller/company-info-controller.php` | new `} elseif(getimagesize($_FILES['logo']['tmp_name']) === false) { $errors["logo"] = "This file is not a valid image"; }` before the `else` that saves the file. (Logo names stay as they were: logos are shown publicly anyway.) |
| `prachi/uploads/.htaccess`, `durjoy/uploads/.htaccess` | **New.** `Options -Indexes` (no listings), `Require all denied` for script extensions, `X-Content-Type-Options: nosniff` (inside `<IfModule mod_headers.c>`, so hosts without that module don't break) |
| `.gitignore` | `!*/uploads/.htaccess` under the uploads rules, so the two files are committed |

Every real PDF starts with the bytes `%PDF-`; every real image is readable by
`getimagesize()` (Prachi already used it for profile pictures).
`bin2hex(random_bytes(16))` gives 32 random hex characters (128 bits), which
can't be guessed.

### How to apply it in the main repo

1. Make the 3 controller edits above.
2. Copy `prachi/uploads/.htaccess` and `durjoy/uploads/.htaccess`.
3. Add `!*/uploads/.htaccess` to `.gitignore` under the uploads rules.

Existing uploads keep their old names. That's fine: new uploads get random names.

### Tested

New test `job_uploads.py`, run on the PHP dev server **and** on a real Apache
(XAMPP's `httpd.exe` with its own config on port 8098, listings on like XAMPP):

| Check | Old code (Apache) | New code (Apache) |
|---|---|---|
| Text / HTML renamed to `.pdf` rejected (application) | ❌ accepted | ✅ |
| Real PDF accepted, stored as `<32 hex>.pdf`, employer can open it | ❌ (upload failed: Windows name) | ✅ |
| Profile: fake PDF rejected; real PDF and picture get random names | ❌ | ✅ |
| Logo: PHP code renamed to `.png` rejected; real image accepted | ❌ | ✅ |
| No folder listing (résumés, profile pictures, logos) | ❌ "Index of" | ✅ 403 |
| A `.php` file inside uploads does not run | ❌ ran | ✅ 403 |
| Uploads sent with `nosniff` | ❌ | ✅ |

Old code **4/18**, new code **18/18**. Whole suite also run **under Apache**
(forms 38/38, CSRF 18/18, sessions 21/21, smoke 134/134) and on the dev server
(all pass, plus résumé, XSS, SQL injection).

### Still not perfect (on purpose)

- **Anyone with a résumé's exact link can open it.** The link is now
  impossible to guess and folders can't be listed, but there's no "is this
  employer allowed to see this?" check. The full fix is to keep uploads outside
  the web folder and serve them through a PHP page that checks permissions.
  That's a bigger change across modules, so I left it as a next step.
- The `.htaccess` rules work on Apache (XAMPP and most cheap PHP hosts). On Nginx
  you'd need the same rules in the server config.

### A mistake in my own tools

My `reset_job_db.sh` deleted every file in the uploads folders except `.gitkeep`,
so it **deleted the new `.htaccess` files** before the first Apache run, and all
the Apache checks failed. Found by checking that Apache *does* read `.htaccess`
(a deliberately broken one gave HTTP 500). The script now keeps `.htaccess` too.

### Learn

- **Never trust the file name.** Check the content (magic bytes, `getimagesize()`),
  then pick the stored name and extension yourself.
- **Uploads are data, not code.** Turn off listings and script execution in
  upload folders. Better still, keep them outside the web root.
- **Test on the server you'll deploy on.** PHP's built-in server never lists
  folders and ignores `.htaccess`, so two of these bugs were invisible there.

---

## Step 8 ✅ Hide error details from visitors

### Why (tested on the old code)

With PHP 8, any database problem throws an exception. When errors are
displayed, the visitor sees the whole thing: file path on the server, the
failing line, the database name and user. Tested by pointing the app at a
database that doesn't exist:

| Server | Old code |
|---|---|
| XAMPP's Apache (errors displayed, like most local setups and many cheap hosts) | every login showed `Fatal error: Uncaught mysqli_sql_exception: Unknown database ... in G:\...\db.php:11` |
| Dev server | same |
| **Production-like** (`display_errors=0` in php.ini) | the **admin login still leaked** it, because `progga/db.php` forced `ini_set('display_errors', 1)` on every request |

Also, `prachi/db.php` and `progga/db.php` printed the raw MySQL error
(`die("Connection failed: " . $conn->connect_error)`), and on XAMPP's Apache any
visitor who opened a view directly (e.g. `progga/view/admin-users-view.php`)
got PHP warnings with file paths.

### What changed

| File | Change |
|---|---|
| `errors.php` | **New.** Reads `"debug"` from `config.php`. `true`: show errors (your computer). `false`: hide them, show "Something went wrong. Please try again later." (HTTP 500), and write the full details to the PHP error log. Wrapped in a function so it adds no variables to the pages. |
| `csrf.php` | first line after the header comment: `require_once __DIR__ . "/errors.php";` (every page already loads `csrf.php`) |
| `config.example.php` | new key `"debug" => false,` with a comment. In your own `config.php` set it to `true`. |
| `progga/db.php` | removed `error_reporting(E_ALL);` and `ini_set('display_errors', 1);` |
| `prachi/db.php`, `progga/db.php` | `die("... " . $conn->connect_error)` → `error_log(...)` + `die("Database connection failed. Please try again later.")` |
| `.htaccess` (repo root) | **New.** `php_flag display_errors off` inside `<IfModule php_module>`. This covers pages that never load `errors.php` (views opened directly). `errors.php` can still turn errors back on, because `php_flag` can be overridden at runtime. |

### How to apply it in the main repo

1. Copy `errors.php` and `.htaccess` to the repo root.
2. Add the `require_once __DIR__ . "/errors.php";` line to `csrf.php`.
3. Add `"debug" => false,` to `config.example.php`; in your own `config.php`
   use `true`. **On hosting, keep it `false`.**
4. Make the two `db.php` edits.

### Tested

New test `job_errors.py` on three servers: dev server, a production-like dev
server (`display_errors=0`), and real Apache. It temporarily breaks the DB name
in `config.php` and always restores it.

| Check | Old code | New code |
|---|---|---|
| debug off, DB broken: employer / seeker / admin login show no internal details (3 servers × 3 pages) | ❌ 7 of 9 leaked | ✅ "Something went wrong", HTTP 500 |
| ... and the details are in that server's error log | n/a | ✅ |
| debug off: warning on a view opened directly is hidden (Apache, production-like) | ❌ on Apache | ✅ |
| debug on: the developer sees the real error | (no debug setting) | ✅ |

Old code **8/17**, new code **17/17**. Full suite still passes on the dev server
and on Apache (forms 38/38, CSRF 18/18, sessions 21/21, uploads, résumé, XSS,
SQL injection, smoke 134/134).

The plain dev server (`php -S`) still shows warnings on directly-opened views
with debug off, because it ignores `.htaccess`. It's only for development.

### Corrections to my earlier notes

- **The "open redirect" I listed in step 5 was wrong.**
  `prachi/Controller/notification_controller.php` (and `saved_jobs_controller.php`)
  redirect to `$_SERVER['HTTP_REFERER']`, the page the user came from, not to
  `$_GET['redirect']` (that link parameter is ignored). Someone could only send
  a user back to the page they came from. Not exploitable, so not changed.
- `durjoy/controller/message-send-controller.php` *does* redirect to
  `$_POST['redirect_url']`, but since step 5 a forged POST needs the CSRF token,
  so an attacker can't trigger it. Left as is.

### Learn

- **Error messages are for developers, not visitors.** Show them on your own
  computer and log them on a server. One `debug` switch in config makes that a
  one-word change when you deploy.
- **Never force `display_errors` on in code.** It overrides the host's safe
  setting for every page.
- **Logs keep the details.** Hiding errors doesn't mean losing them; `error_log()`
  writes them where only you can read them.

---

## Step 9 ✅ README with screenshots

### What changed

| File | Change |
|---|---|
| `README.md` | **Rewritten.** The old one only listed login passwords. Now: what the project is, features by role, 11 screenshots, tech stack, architecture diagram + folder layout, **your contribution**, security table, how to run it, demo accounts, known limitations, team (names only, no GitHub links, as you asked). |
| `docs/screenshots/01-...11-*.png` | **New.** Taken automatically from the running app (fresh demo data) with headless Chrome, logged in through the real login forms. 1440×900, 1.1 MB total. |

### How to apply it in the main repo

Copy `README.md` and the `docs/` folder.

### Checked before writing claims into the README

- **"Pages require the right role":** every page requested *without* logging in.
  None showed demo data; they redirect to a login page.
- **"Records are scoped to their owner":** 7 spot checks changing ids in the URL:
  employer → another company's applicant, message form, job edit, job analytics;
  recruiter → another recruiter's job and applicant; seeker → someone else's
  conversation. All blocked. (Spot checks, not a full audit, and the README says so.)
- All 11 screenshots looked at one by one (no error pages, real data, right
  companies and applicants).
- Every local link and image in the README exists.

### Things noticed in the screenshots (not changed)

- Sidebar menu text in the employer and recruiter modules is orange on an orange
  background, which is hard to read (a CSS colour choice in `durjoy/assets/css`).
- The employer applicant page shows salaries with `$`; the seeker pages use `৳`.
- The analytics "Application Status Breakdown" doesn't list "Hired".
- Demo applications have no résumé files (uploads aren't committed), so the
  lists say "No resume".
- `P06 - Job Portal.docx` (the assignment brief) is still in the repo root;
  remove it if you don't want it public.

---

## Step 9b ✅ Readable sidebar (employer + recruiter)

### Why

The sidebar in your modules was orange text (`#e9b20b`) on an orange background
(`#ff6200`), a contrast of **1.5:1**. It was hard to read for anyone, and far below
the 4.5:1 that accessibility guidelines ask for.

### What changed (`durjoy/assets/css/dashboard.css`, 4 colours, used by all 31 pages)

| Rule | Before | After |
|---|---|---|
| `.sidebar` background | `#ff6200` | `#1a1f36` (dark navy, same as the landing page) |
| `.sidebar .logo` colour | `#7c5dfa` | `#a78bfa` (lighter purple, readable on navy) |
| `.sidebar nav a` colour | `#e9b20b` | `#cbd5e0` (light grey) |
| `.sidebar nav a:hover, .active` background | `#fd4a14` | `#6f4ef2` (the header purple, a bit darker so white text reads) |

Contrast now: menu text **10.9:1**, selected item **5.2:1**, logo **6.0:1**.

### How to apply it in the main repo

Change those 4 values in `durjoy/assets/css/dashboard.css`.

### Tested

Diffed against the original file (exactly 4 lines changed) and checked in a real
browser (headless Chrome screenshot of the employer applications page).

---

## Step 10 ✅ Every page checks the user's role

### Why (tested on the old code)

All modules share one PHP session, but many pages only checked *that* someone
was logged in, not *as what*:

| Logged in as | Could open | Why |
|---|---|---|
| **Employer** | all 4 recruiter pages tested (dashboard, candidate search, clients, jobs) | recruiter pages only checked `isset($_SESSION['user'])` + `is_verified` |
| **Recruiter** | all 4 employer pages tested (dashboard, applications, jobs, analytics) | same on employer pages |
| **Admin** | seeker pages ("My Applications", messages) | Prachi's pages only checked `isset($_SESSION["user_id"])`, and the admin login sets `user_id` too |

This also had to be fixed before a single login for all roles (step 11).

### What changed

**Your module (37 lines, 1 per page):** each existing guard gets one more condition:
```php
// before
if(!isset($_SESSION['user']) || $_SESSION['is_verified'] != 1) {
// after (employer pages)
if(!isset($_SESSION['user']) || $_SESSION['is_verified'] != 1 || $_SESSION['user']['role'] !== 'employer') {
```
`$_SESSION['user']['role']` is used (not `user_role`) because the employer
**sign-up** flow sets `$_SESSION['user']` with a `role` but no `user_role`. The
quote style (`'` or `"`) follows each line.

- `!== 'employer'` (17 lines):
  - `durjoy/controller/waiting-controller.php:5`
  - `durjoy/view/company-analytics-view.php:6`
  - `durjoy/view/company-profile-view.php:6`
  - `durjoy/view/dashboard-view.php:6`
  - `durjoy/view/jobs/applicant-detail-view.php:6`
  - `durjoy/view/jobs/edit-job-view.php:6`
  - `durjoy/view/jobs/job-analytics-view.php:6`
  - `durjoy/view/jobs/manage-jobs-view.php:6`
  - `durjoy/view/jobs/message-applicant-view.php:6`
  - `durjoy/view/jobs/my-complaints-view.php:6`
  - `durjoy/view/jobs/post-job-view.php:6`
  - `durjoy/view/jobs/recruiter-relationships-view.php:6`
  - `durjoy/view/jobs/shortlisted-view.php:6`
  - `durjoy/view/jobs/submit-complaint-view.php:6`
  - `durjoy/view/jobs/view-applications-view.php:6`
  - `durjoy/view/register/company-info-view.php:11`
  - `durjoy/view/register/waiting-view.php:5`
- `!== 'recruiter'` (20 lines):
  - `durjoy/controller/recruiter/recruiter-agency-info-controller.php:5`
  - `durjoy/controller/recruiter/recruiter-waiting-controller.php:5`
  - `durjoy/view/recruiter/analytics/recruiter-analytics-view.php:3`
  - `durjoy/view/recruiter/application/view-applications-view.php:3`
  - `durjoy/view/recruiter/candidate/candidate-pipeline-view.php:3`
  - `durjoy/view/recruiter/candidate/candidate-profile-view.php:3`
  - `durjoy/view/recruiter/candidate/candidate-search-view.php:3`
  - `durjoy/view/recruiter/client/add-client-view.php:5`
  - `durjoy/view/recruiter/client/manage-clients-view.php:3`
  - `durjoy/view/recruiter/job/all-jobs-view.php:3`
  - `durjoy/view/recruiter/job/manage-jobs-view.php:3`
  - `durjoy/view/recruiter/job/post-job-view.php:3`
  - `durjoy/view/recruiter/outreach/outreach-list-view.php:3`
  - `durjoy/view/recruiter/outreach/send-outreach-view.php:3`
  - `durjoy/view/recruiter/placement/placement-history-view.php:3`
  - `durjoy/view/recruiter/recruiter-dashboard-view.php:3`
  - `durjoy/view/recruiter/recruiter-profile-view.php:3`
  - `durjoy/view/recruiter/register/recruiter-agency-info-view.php:10`
  - `durjoy/view/recruiter/register/waiting-view.php:4`
  - `durjoy/view/recruiter/report/client-report-view.php:3`

**Prachi's module (12 lines):**
- `prachi/Controller/login_controller.php`: after `$_SESSION["user_email"] = $user["email"];`
  add `$_SESSION["role"] = "seeker";`
- every `if (!isset($_SESSION["user_id"])) {` becomes
  `if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") !== "seeker") {` (11 lines):
  - `prachi/Controller/alerts_controller.php:7`
  - `prachi/Controller/apply_job_controller.php:8`
  - `prachi/Controller/complaint_controller.php:7`
  - `prachi/Controller/messages_controller.php:7`
  - `prachi/Controller/my_applications_controller.php:7`
  - `prachi/Controller/notification_controller.php:6`
  - `prachi/Controller/resume_controller.php:8`
  - `prachi/Controller/saved_jobs_controller.php:7`
  - `prachi/Controller/seeker_dashboard_controller.php:9`
  - `prachi/Controller/seeker_profile_controller.php:8`
  - `prachi/Controller/withdraw_application_controller.php:7`

Progga's admin pages already used `checkRole("admin")`, so they were not changed.
`prachi/Controller/browse_jobs_controller.php` has no check on purpose: browsing
jobs is public.

### How to apply it in the main repo

Add the condition to each listed line (they are the line numbers in this copy).
Watch out for `durjoy/view/jobs/recruiter-relationships-view.php`: it's an
**employer** page even though its name starts with "recruiter".

### Tested

New test `job_roles.py`: every role logs in and opens pages from every module,
and the employer and recruiter sign-up flows are walked through.

| | Old code | New code |
|---|---|---|
| Employer → recruiter pages | ❌ 4/4 open | ✅ blocked |
| Recruiter → employer pages | ❌ 4/4 open | ✅ blocked |
| Admin → seeker pages | ❌ 2/4 open | ✅ blocked |
| Own pages, other cross-role pairs, sign-up flows, public job browsing | ✅ | ✅ |

Old code **18/21**, new code **21/21**. Full suite still passes (forms 38/38,
CSRF 18/18, sessions 21/21, uploads, résumé, XSS, SQL injection, smoke 134/134).

### A mistake I made

My script picked the role from the file path, and treated
`durjoy/view/jobs/recruiter-relationships-view.php` as a recruiter page because
of its name. The smoke test caught it immediately (the employer was sent to
the login page) and it now checks for `'employer'`.

### Learn

- **Authentication ≠ authorization.** "Is someone logged in?" and "is this
  person allowed on this page?" are different checks. Every page needs both.
- **Shared sessions need role checks everywhere.** When modules share a session,
  any key one module sets (`user_id`) can unlock another module's pages.

---

## Step 11 ✅ One sign-in for every role (merged login)

### Why

The project worked like four separate apps: four login pages, each only
accepting its own role. As one platform, a user should sign in once and land
on the right dashboard. The four role portals stay exactly as they were (your
request); the merged sign-in is an extra way in.

### How it works

`auth/login-controller.php` checks the password once, looks at the user's role,
**empties the session** (so nothing from a previous account stays behind),
gives a new session id, and then sets **exactly the same session keys** that
role's own module sets:

| Role | Session keys (copied from) | Goes to |
|---|---|---|
| Employer | `user`, `user_role`, `is_verified`, `success` (durjoy `login-controller.php`) | `durjoy/view/dashboard-view.php`, or `register/waiting-view.php` if not approved yet |
| Recruiter | same (durjoy `recruiter-login-controller.php`) | `durjoy/view/recruiter/recruiter-dashboard-view.php`, or its waiting page |
| Seeker | `user_id`, `user_name`, `user_email`, `role` (prachi `login_controller.php`) | `prachi/Controller/seeker_dashboard_controller.php` |
| Admin | `user_id`, `name`, `user_name`, `user_email`, `role` (progga `login-controller.php`) | `progga/controller/admin-dashboard-controller.php` |

It also sets `$_SESSION["merged_login"] = true`, so **logout** returns to the
merged sign-in page; logging out of a role portal still returns to that portal.

### What changed

| File | Change |
|---|---|
| `auth/login-view.php` | **New.** Sign-in form (CSRF token, error message, email kept after a mistake, link to sign-up). |
| `auth/login-controller.php` | **New.** As above. Same message for "wrong password" and "no such email", so it doesn't reveal which emails exist. Suspended accounts are refused. |
| `auth/auth.css` | **New.** Shared look for the sign-in / sign-up pages (same colours as the landing page). |
| `index.php` | The 4 role buttons are unchanged; added a line "or use the whole platform with one account" and a wide **Sign in to HireHub** button below them (+ 2 small CSS rules). |
| `durjoy/controller/logout-controller.php`, `durjoy/controller/recruiter/recruiter-logout-controller.php`, `prachi/Controller/logout_controller.php`, `progga/controller/logout-controller.php` | Read `merged_login` **before** the session is destroyed, then redirect to `auth/login-view.php` if it was set, otherwise to the same page as before. (In Progga's file the line goes *before* `session_unset()`, which wipes the flag.) |

### Tested (`job_merged.py`, 41 checks, dev server and Apache)

- All 4 roles land on their own dashboard, get a new session id, and can't open the other modules.
- Signing in as admin and then as seeker in the same browser: the admin session is gone.
- Wrong password and unknown email show the same message; empty form; a
  `<script>` typed as email is shown back escaped; suspended account refused;
  unapproved employer goes to the waiting page; form without CSRF token → 403.
- Logout from each module returns to the merged sign-in and really logs out.
- **The 4 original portals still log in and out exactly as before.**
- The login response cookie is `HttpOnly; SameSite=Lax` (checked with curl).

### A mistake I caught

In Progga's logout, `session_unset()` runs before `session_destroy()`, so my
first version read the flag after it was already wiped. Admins would always
have gone to the old login page. Fixed before testing.

---

## Step 11b ✅ Fix: merged sign-in refused copied passwords

### Why

You reported that the demo logins didn't work on the merged sign-in. The server
log showed one attempt from your browser that came back to the login page. The
cause: credentials copied from a table usually carry a **trailing space**
(`Durjoy12@ `). Your employer/recruiter logins call `trim()` on the password, so
they accept it; the merged login compared the password exactly, so it refused.
Reproduced in real Chrome: exact password → dashboard; with a trailing space →
"Invalid email or password".

### What changed

| File | Change |
|---|---|
| `auth/login-controller.php` | The password is checked as typed first; if that fails and it has spaces around it, it's checked again trimmed. |
| `auth/signup-controller.php` | New rule: a password can't start or end with a space, so every account works the same on the merged sign-in and on the portals. |

### Tested

Real Chrome, through the landing page button: exact password, trailing space,
spaces around the email, capitals in the email → all reach the employer
dashboard; seeker, admin and recruiter accounts → their dashboards. Added to
`job_merged.py` (now 44 checks, including "a truly wrong password still fails")
and `job_signup.py` (24). Sessions, CSRF and role tests still pass.

### Learn

- **Test like a user, not only like a script.** My scripts typed perfect
  passwords; a person copied them from a table. Read the server log first: it
  showed exactly one failed attempt and pointed straight at the input.

---

## Step 12 ✅ One sign-up for job seekers, employers and recruiters

### How it works

`auth/signup-view.php` has an **"I am a"** choice (Job seeker / Employer /
Recruiter) and one set of fields: name, email, phone, password, confirm.
`auth/signup-controller.php` validates, then creates the account **the same way
that role's own registration does**, and continues into that module's next step:

| Account type | Created like | Then |
|---|---|---|
| Job seeker | Prachi's `createSeekerUser()`: active and verified straight away | sign-in page with "Account created. Please sign in." and the email filled in |
| Employer | your `registerUser()`: waits for admin approval | your **company info** step → waiting page (same session as your sign-up sets) |
| Recruiter | your `registerRecruiter()`: waits for admin approval | your **agency info** step → waiting page |

Rules: account type must be one of the three (**admin can't be chosen**); valid
email that isn't registered yet; phone of 7–20 digits; password of 8+ characters
with upper, lower, number and symbol (Prachi's rule; it accepts any symbol); the
two passwords must match. On an error the form comes back with a message under
each field, the typed values kept (not the password), and the account type still selected.

### What changed

| File | Change |
|---|---|
| `auth/signup-view.php` | **New.** The form. `?role=employer` (or `recruiter`) pre-selects the type. |
| `auth/signup-controller.php` | **New.** As above, prepared statements only. |
| `auth/login-view.php` | "New to HireHub? Create an account" link. |

No existing file in the modules had to change: employers and recruiters reuse
your existing company / agency steps.

### Tested (`job_signup.py`, 23 checks, dev server and Apache)

- Seeker: success message → sign-in, stored active + verified, **Bangla name
  stored correctly**, can sign in through both the merged login and the seeker portal.
- Employer: company info step → waiting page → stored unapproved with a company
  profile → after admin approval the merged login opens the dashboard.
- Recruiter: agency info step → waiting page → stored unapproved with an agency profile.
- Trying to break it: sign up **as admin**, duplicate email, weak password,
  mismatched confirmation, bad email, bad phone, `<script>` as name (shown escaped),
  no CSRF token (403). **None of these created an account.**

### How to apply steps 11–12 in the main repo

1. Copy the `auth/` folder.
2. Make the `index.php` addition (the CSS rules `.login-btn.merged-btn` and
   `.divider`, and the new `<p class="divider">` + `<div class="button-grid">` block
   after the four role buttons).
3. Make the 4 logout edits.

### Learn

- **Reuse, don't rewrite.** The merged pages set the same session keys and
  insert the same rows the modules already expect, so none of the 100+ module
  pages had to learn about the new login.
- **Start a clean session when the user changes.** `$_SESSION = []` plus
  `session_regenerate_id(true)` means nothing from the previous account leaks
  into the next one.
- **Don't let users pick their own privileges.** The sign-up only accepts the
  three public account types; "admin" in the form is refused.

---

## Step 13 ✅ Employer messaging: seekers' replies now reach the employer

### Why

You asked whether employer messaging works. Sending did: on an applicant's page,
**Send Message** opens a chat thread for that application and the seeker receives
it. But **the seeker's reply never appeared on the employer's side**:
Prachi's inbox saves replies with `application_id = NULL` (her inbox is per
person), while your thread only loaded messages with that application's id.
Tested: reply stored as `app_id=NULL`, employer thread didn't show it.

### What changed (your code, one function)

`durjoy/model/message-model.php`, `getMessagesByApplication()`: the query now
starts from the application and also includes direct messages between this
employer and this applicant that have no application id:

```sql
FROM applications a
JOIN jobs j ON a.job_id = j.id
JOIN messages m ON m.application_id = a.id
    OR (m.application_id IS NULL
        AND ((m.sender_id = a.seeker_id AND m.recipient_id = j.employer_id)
          OR (m.sender_id = j.employer_id AND m.recipient_id = a.seeker_id)))
JOIN users s ON m.sender_id = s.id
JOIN users r ON m.recipient_id = r.id
WHERE a.id = ? AND j.employer_id = ?
ORDER BY m.sent_at ASC
```

Same parameters, same ownership check (`j.employer_id = ?`), nothing else changed.

### Tested (`job_messages.py`, 8 checks)

Employer → seeker, seeker reply → shows in the employer's thread in order, old
messages still there; another employer can't see the thread; a message to a
different employer and another applicant's thread stay separate.

### Note

There's still no **Messages** page in the employer sidebar: the employer reads
replies by opening the applicant and clicking **Send Message**. The brief only
asks for sending, so I left it; an inbox page would be a nice extra.

---

## Step 14 ✅ Feature: seekers are notified when a new job matches their alert

### Why

The brief asks: *"Receive in-platform notifications when a new job matches an
alert preference."* Prachi wrote `matchJobToAlerts()` in
`prachi/Model/alert_model.php`, but **nothing ever called it**: jobs are
created in your module (`durjoy/`), so no notification was ever sent.

### How it works

When a job **goes live** (posted with "Publish", or a draft is later published),
your code checks every job alert with the **same rules as Prachi's function**:

- the alert's keyword appears in the job title or description (any case)
- and, if the alert sets them: same category, location contains the alert's location, same job type

Each matching seeker gets one notification, `New job matching your alert: <title>`,
with the same link format Prachi's pages use (`../Controller/job_details_controller.php?id=<job id>`),
so it shows on the seeker's **Job Alerts** page and opens the job. A seeker is
notified **once per job**, even if several of their alerts match or the job is
published again later. Drafts notify nobody.

### What changed (your code, written like the other functions in `job-model.php`)

**1. `durjoy/model/job-model.php`: new function, placed after `createJob()`:**

```php
// Notify seekers whose job alert matches a newly published job.
// Same matching rules as prachi/Model/alert_model.php matchJobToAlerts():
// keyword in title or description, and category / location / job type if the alert sets them.
// Each seeker is notified once per job, however many of their alerts match.
function notifyMatchingAlerts($job_id) {
    $conn = connect();
    $stmt = $conn->prepare("SELECT id, title, description, category_id, location, job_type, status FROM jobs WHERE id = ?");
    $stmt->bind_param("i", $job_id);
    $stmt->execute();
    $job = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if(!$job || $job['status'] != 'active') { $conn->close(); return 0; }

    $link = "../Controller/job_details_controller.php?id=" . $job['id'];
    $message = "New job matching your alert: " . $job['title'];

    $stmt = $conn->prepare("SELECT seeker_id, keyword, category_id, location, job_type FROM job_alerts");
    $stmt->execute();
    $result = $stmt->get_result();
    $seekers = [];
    while($alert = $result->fetch_assoc()) {
        if(!empty($alert['keyword']) && stripos($job['title'], $alert['keyword']) === false && stripos($job['description'], $alert['keyword']) === false) continue;
        if(!empty($alert['category_id']) && $alert['category_id'] != $job['category_id']) continue;
        if(!empty($alert['location']) && stripos($job['location'], $alert['location']) === false) continue;
        if(!empty($alert['job_type']) && $alert['job_type'] != $job['job_type']) continue;
        $seekers[$alert['seeker_id']] = true;
    }
    $stmt->close();

    $sent = 0;
    $check = $conn->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND link = ?");
    $insert = $conn->prepare("INSERT INTO notifications (user_id, message, link, created_at) VALUES (?, ?, ?, NOW())");
    foreach(array_keys($seekers) as $seeker_id) {
        $check->bind_param("is", $seeker_id, $link);
        $check->execute();
        $check->bind_result($already);
        $check->fetch();
        $check->free_result();
        if($already > 0) continue;
        $insert->bind_param("iss", $seeker_id, $message, $link);
        $insert->execute();
        $sent++;
    }
    $check->close();
    $insert->close();
    $conn->close();
    return $sent;
}
```

**2. Call it when a job goes live (one line in each controller):**

| File | Where | Added line |
|---|---|---|
| `durjoy/controller/job-create-controller.php` | first line inside `if($job_id) {` | `if($status === 'active') notifyMatchingAlerts($job_id);` |
| `durjoy/controller/recruiter/recruiter-job-create-controller.php` | first line inside `if($job_id) {` | same |
| `durjoy/controller/job-edit-controller.php` | first line inside `if($updated) {` | same (`$job_id` is already defined there) |

All three controllers already `require_once` `job-model.php`, so nothing else is needed.

### Tested (`job_alert_notify.py`, 11 checks)

Employer publishes a matching job → seeker notified once (even with two
matching alerts); a seeker whose alert doesn't match → not notified; the
notification shows on the seeker's Job Alerts page and its link opens the job;
a draft → nobody notified; publishing the draft later → notified; editing it
again → no second notification; job in another category → not notified;
recruiter publishes a matching job → the right seeker notified, the other not.

---

## Step 15 ✅ Feature: job page shows who posted it (employer or recruiter agency)

### Why

The brief asks the job detail page to show *"posted by (employer or recruiter
agency)"*. It only showed the employer, and a recruiter's confidential job
(no employer) showed **"Unknown"**, also in the job list.

### What changed (Prachi's code, in her style)

| File | Change |
|---|---|
| `prachi/Model/job_model.php`, `getJobById()` | after `rp.user_id AS recruiter_user_id` add `,` and `rp.agency_name AS recruiter_agency` (the `LEFT JOIN recruiter_profiles rp` is already there from step 3) |
| `prachi/Model/job_model.php`, `getAllActiveJobs()` and `searchJobs()` | `ep.company_name` → `COALESCE(ep.company_name, rp.agency_name) AS company_name`, and add `LEFT JOIN recruiter_profiles rp ON j.recruiter_id = rp.id` right after the `LEFT JOIN employer_profiles ep ...` line |
| `prachi/View/job_details_view.php` (2 places: the header and "About Company") | `$job['company_name'] ?? $job['employer_name']` → `$job['company_name'] ?? $job['employer_name'] ?? 'Confidential company'` |
| `prachi/View/job_details_view.php`, the "Posted" line | now: |

```php
                <div class="posted-info">Posted: <?php echo timeAgo($job['created_at']); ?>
                    by <?php echo !empty($job['recruiter_agency'])
                        ? htmlspecialchars($job['recruiter_agency']) . ' (recruiter agency)'
                        : htmlspecialchars($job['company_name'] ?? $job['employer_name']); ?></div>
```

### Tested (`job_posted_by.py`, 7 checks)

Employer's own job → "by Nexus Soft Ltd"; recruiter job for a client → company
TechCorp, "by HireBridge Talent (recruiter agency)"; recruiter-only job →
"Confidential company", posted by HireBridge, no "Unknown"; job list shows the
agency instead of "Unknown"; keyword search by company still works.

---

## Step 16 ✅ Feature: recruiters see a résumé only if the seeker allows it (+ apostrophe fix)

### Why

The brief says recruiters can view a seeker's resume *"if the seeker has made it
visible"*. There was no way for a seeker to choose, and recruiters always saw it.
The admin can already set a **resume visibility default** policy (`private` in
the demo data), but nothing used it.

While editing Prachi's profile save I also found a real bug: `sanitizeProfileInput()`
ran `mysqli_real_escape_string()` **and then** saved with a prepared statement,
so every apostrophe was stored with a backslash. Tested: `O'Brien & Co` was
saved as `O\'Brien & Co`, `Bachelor's Degree` as `Bachelor\'s Degree`, and the
profile page showed the backslashes.

### How it works

- New column `seeker_profiles.resume_visibility`: `public`, `private`, or empty
  (**NULL = follow the admin's default**).
- On **My Profile**, under the resume upload, the seeker picks: *Platform default* /
  *Recruiters can see it* / *Only employers I apply to*.
- The recruiter's **candidate profile** shows *Download Resume* only when the
  result (seeker's choice, else the admin default, else `private`) is `public`;
  otherwise it shows the existing "Resume not publicly available."
- Employers are not affected: they always see the resume sent with an application.

### What changed

| File | Change |
|---|---|
| `database/schema.sql` | in `seeker_profiles`, after `resume_path`: `` `resume_visibility` enum('public','private') DEFAULT NULL, `` |
| `database/seed.sql` | before the jobs section: `UPDATE seeker_profiles SET resume_visibility = 'public' WHERE user_id IN (12, 13);` (two demo seekers who chose public) |
| `prachi/Model/seeker_profile_model.php`, `createSeekerProfile()` | add `resume_visibility` to the column list, one more `?`, bind types `"isssisddss"` → `"isssisddsss"`, add `$data['resume_visibility']` after `$resumePath` |
| `prachi/Model/seeker_profile_model.php`, `updateSeekerProfile()` | `resume_path=?` → `resume_path=?, resume_visibility=?`, types `"sssisddssi"` → `"sssisddsssi"`, add `$data['resume_visibility']` before `$userId` |
| `prachi/Model/seeker_profile_model.php`, `sanitizeProfileInput()` | **removed** `global $conn;` and every `mysqli_real_escape_string($conn, ...)` (kept the `trim(...)`), added `'resume_visibility' => in_array($data['resume_visibility'] ?? '', ['public', 'private']) ? $data['resume_visibility'] : null` |
| `prachi/View/seeker_profile_view.php` | `$resumeVisibility = getValue($oldInput, $profile, 'resume_visibility');` next to the other `getValue` lines, and the `<select name="resume_visibility">` block (below) under the resume upload |
| `durjoy/model/recruiter/recruiter-candidate-search-model.php`, `getSeekerPublicProfile()` | after `sp.resume_path` add the `COALESCE(...)` below |
| `durjoy/view/recruiter/candidate/candidate-profile-view.php` | `if(!empty($profile['resume_path']))` → `if(!empty($profile['resume_path']) && $profile['resume_visibility'] === 'public')` |

The form block (Prachi's markup style):

```php
                        <label for="resume_visibility">Who can see my resume when browsing candidates?</label>
                        <select name="resume_visibility" id="resume_visibility">
                            <option value="" <?php echo $resumeVisibility === '' ? 'selected' : ''; ?>>Platform default</option>
                            <option value="public" <?php echo $resumeVisibility === 'public' ? 'selected' : ''; ?>>Recruiters can see it</option>
                            <option value="private" <?php echo $resumeVisibility === 'private' ? 'selected' : ''; ?>>Only employers I apply to</option>
                        </select>
                        <span class="input-hint">Employers always see the resume you send with an application.</span>
```

Your model's select list:

```sql
            sp.preferred_location, sp.resume_path,
            COALESCE(sp.resume_visibility,
                     (SELECT policy_value FROM platform_policies WHERE policy_key = 'resume_visibility_default'),
                     'private') as resume_visibility
```

**Existing database:** reloading `schema.sql` + `seed.sql` adds the column. To
keep your current data instead, run once:
`ALTER TABLE seeker_profiles ADD resume_visibility ENUM('public','private') DEFAULT NULL AFTER resume_path;`

### Tested (`job_resume_visibility.py`, 12 checks)

Default (admin policy private) → hidden; seeker picks public → download link
shows and opens the PDF; picks private → hidden; the form remembers the choice;
admin switches the default to public → "Platform default" seekers become visible;
an invalid value is saved as "Platform default"; seeded public seeker is public.
Apostrophes: `Dev at O'Brien & Co | Bachelor's Degree | Cox's Bazar` saved
exactly, and the page shows no backslashes.

---

## Step 17 ✅ Feature: the admin's platform policies are enforced

### Why

The brief has the admin *"set platform-wide policies: maximum job postings per
employer, maximum active applications per seeker"*. Progga's policies page saved
them, but **nothing checked them**: an employer could publish any number of jobs
and a seeker could apply to any number.

### How it works

- **Max active jobs per employer** (`max_jobs_per_employer`): counts the employer's
  own **active** jobs (not drafts, not closed, not jobs a recruiter posted for them).
  Checked everywhere a job goes live in your module: posting with Publish, editing
  a draft to Publish, Repost, and the open/close AJAX toggle. Drafts and closing a
  job are always allowed. The job being edited/reopened isn't counted twice.
- **Max active applications per seeker** (`max_active_applications_per_seeker`):
  counts applications that are still in progress (submitted, reviewed,
  shortlisted, interview), not withdrawn/rejected/hired. Checked in Prachi's
  apply form, right after her duplicate-application check, with the same kind of message.
- A limit of 0 (or no row) means "no limit".

### What changed

**Your module.** `durjoy/model/job-model.php`, two new functions after `notifyMatchingAlerts()`:

```php
// Admin policy (platform_policies): the most active jobs an employer may have at once.
function getMaxJobsPerEmployer() {
    $conn = connect();
    $stmt = $conn->prepare("SELECT policy_value FROM platform_policies WHERE policy_key = 'max_jobs_per_employer'");
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    $conn->close();
    return $row ? (int)$row['policy_value'] : 0;
}

// Can this employer have one more active job? $job_id is left out of the count
// (so editing or reopening a job doesn't count it twice). 0 means no limit.
function canPublishJob($employer_id, $job_id = 0) {
    $max = getMaxJobsPerEmployer();
    if($max <= 0) return true;
    $conn = connect();
    $sql = "SELECT COUNT(*) FROM jobs WHERE employer_id = ? AND recruiter_id IS NULL AND status = 'active' AND id <> ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $employer_id, $job_id);
    $stmt->execute();
    $stmt->bind_result($active);
    $stmt->fetch();
    $stmt->close();
    $conn->close();
    return $active < $max;
}
```

| File | Where | Added |
|---|---|---|
| `durjoy/controller/job-create-controller.php` | after the `$errors['salary_range']` line | `if($status === 'active' && !canPublishJob($employer_id)) $errors['job_limit'] = 'You already have the maximum of ' . getMaxJobsPerEmployer() . ' active jobs allowed by the admin. Close a job first, or save this one as a draft.';` |
| `durjoy/controller/job-edit-controller.php` | same place | same line but `canPublishJob($employer_id, $job_id)` |
| `durjoy/controller/job-repost-controller.php` | `if(repostJob(...)) {` becomes | `if(!canPublishJob($employer_id, $job_id)) { $_SESSION['errors'] = ['job_limit' => '...same message...']; } elseif(repostJob($job_id, $employer_id)) {` |
| `durjoy/controller/job-toggle-controller.php` | before `$result = toggleJobStatus(...)` | see below |

```php
// Turning a closed job back on counts toward the admin's active-job limit.
$job = getJobById($job_id, $employer_id);
if($job && $job['status'] !== 'active' && !canPublishJob($employer_id, $job_id)) {
    echo json_encode(['success' => false, 'message' => 'Limit reached: ' . getMaxJobsPerEmployer() . ' active jobs. Close another job first.']); exit();
}
```
(Your `manage-jobs.js` already shows `response.message` in red when `success` is false.)

**Prachi's module.** `prachi/Model/job_model.php`, two new functions before `getJobById()` (her style: `global $conn`, `mysqli_prepare`):

```php
/**
 * Admin policy: the most active applications a seeker may have at once (0 = no limit)
 */
function getMaxActiveApplications() {
    global $conn;
    $stmt = mysqli_prepare($conn, "SELECT policy_value FROM platform_policies WHERE policy_key = 'max_active_applications_per_seeker'");
    mysqli_stmt_execute($stmt);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    return $row ? (int)$row['policy_value'] : 0;
}

/**
 * Count a seeker's applications that are still in progress
 */
function countActiveApplications($seekerId) {
    global $conn;
    $stmt = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM applications
                                   WHERE seeker_id = ? AND status IN ('submitted', 'reviewed', 'shortlisted', 'interview')");
    mysqli_stmt_bind_param($stmt, "i", $seekerId);
    mysqli_stmt_execute($stmt);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    return (int)$row['total'];
}
```

`prachi/Controller/apply_job_controller.php`, in the POST part right after the
"already applied" check:

```php
        // Admin policy: limit on applications still in progress
        $maxActive = getMaxActiveApplications();
        if ($maxActive > 0 && countActiveApplications($userId) >= $maxActive) {
            $_SESSION["error"]["apply"] = "You already have " . $maxActive . " active applications (the platform limit). Withdraw one before applying again.";
            header("Location: ../Controller/job_details_controller.php?id=" . $jobId);
            exit();
        }
```

### Tested (`job_policies.py`, 13 checks; the admin sets the limits through the real policies form)

Limit 3 with 3 active jobs: publishing a 4th → refused with the message, draft →
allowed, publishing a draft → refused, editing an active job → allowed, repost →
refused, AJAX reopen → refused with JSON message, closing → allowed, then repost
works again; limit 10 → publishing works. Seeker with 4 applications in progress:
limit 4 → applying refused with the message; limit 5 → works; withdrawn/rejected
don't count.

---

## Step 18 ✅ Feature: admin announcements are shown to all users

### Why

The brief has the admin *"post platform-wide announcements to all users"*.
Progga's admin page saved them in the `announcements` table, but **no other page
read that table**, so nobody except the admin ever saw them.

### How it works

The **3 newest** announcements appear on the employer, recruiter and seeker
dashboards, under the welcome banner. Deleting one in the admin panel removes it
everywhere. Title and text are escaped (HTML is shown as text, not run).

### What changed

**Your module:**

| File | Change |
|---|---|
| `durjoy/model/announcement-model.php` | **New** (same pattern as your other models): |
| `durjoy/view/dashboard-view.php` | `require_once "../model/announcement-model.php";` after the job-model require; `$announcements = getLatestAnnouncements();` after `$companyInfo = getCompanyInfo($userId);`; the box below right after the closing `</div>` of `welcome-banner` |
| `durjoy/view/recruiter/recruiter-dashboard-view.php` | same three additions (require path `../../model/announcement-model.php`; the assignment after `$recruiterProfileId = getRecruiterProfileId($userId);`) |
| `durjoy/assets/css/dashboard.css` | new rules at the end: `.announcements`, `.announcements h2`, `.announcement + .announcement`, `.announcement strong`, `.announcement-date`, `.announcement p` (white card like `.stat-card`, purple left border) |

```php
<?php
require_once __DIR__ . '/../db.php';

// Latest announcements posted by the admin (progga module), shown on the dashboards.
function getLatestAnnouncements($limit = 3) {
    $conn = connect();
    $sql = "SELECT title, body, created_at FROM announcements ORDER BY created_at DESC, id DESC LIMIT ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    $announcements = [];
    while($row = $result->fetch_assoc()) { $announcements[] = $row; }
    $stmt->close();
    $conn->close();
    return $announcements;
}
```

The dashboard box (same in both dashboards):

```php
            <?php if(!empty($announcements)): ?>
            <div class="announcements">
                <h2>Announcements</h2>
                <?php foreach($announcements as $announcement): ?>
                    <div class="announcement">
                        <strong><?php echo htmlspecialchars($announcement['title']); ?></strong>
                        <span class="announcement-date"><?php echo date('M d, Y', strtotime($announcement['created_at'])); ?></span>
                        <p><?php echo nl2br(htmlspecialchars($announcement['body'])); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
```

**Prachi's module (her controller → `$viewData` → view pattern):**

| File | Change |
|---|---|
| `prachi/Model/alert_model.php` | new `getLatestAnnouncements($limit = 3)` before `getNotifications()` (`global $conn`, `mysqli_prepare`, same query as above) |
| `prachi/Controller/seeker_dashboard_controller.php` | `require_once("../Model/alert_model.php");` and `'announcements' => getLatestAnnouncements()` added to `$viewData` |
| `prachi/View/seeker_dashboard_view.php` | `$announcements = $viewData['announcements'] ?? [];` with the other `$viewData` lines, and after the `welcome-section` div a loop showing each one as `<div class="alert alert-info">` with 📢, the title (`<h3>`), the text and the date |
| `prachi/View/css/seeker_dashboard.css` | new `.alert-info { background: #e8f0fe; border: 1px solid #6f8ef2; }` next to `.alert-success` |

(Both modules have a function called `getLatestAnnouncements()`. That's fine:
a page never loads both modules' models.)

### Tested (`job_announcements.py`, 13 checks; the admin posts through the real form)

Seeded announcement on all 3 dashboards; a new one with a Bangla title shows on
all 3; `<script>` / `<img onerror>` in an announcement shown as text on all 3;
after 5 announcements only the newest 3 show; deleting one in the admin panel
removes it for users. Checked visually on the employer and seeker dashboards.

---

## Step 19 ✅ Live demo on free hosting (InfinityFree)

### Why

Recruiters and scholarship reviewers rarely clone and set up a PHP project. A
link they can click shows the work in 10 seconds. InfinityFree was chosen
because it is free with no card, runs PHP 8 + MySQL, and never sleeps (free
Docker hosts like Render take ~50 s to wake up on the first visit). It also runs
**Linux**, so it is the first real test of upper/lower-case file names.

### What changed

| File | Change |
|---|---|
| `README.md` | Live demo link under the intro; one "Known limitations" line saying the shared demo data can be changed by visitors and gets reset |
| (no code) | Nothing in the app needed changing for Linux hosting |

What goes on the server (built outside the repo, in `G:\cv-projects\_testing\deploy\`):
everything in the repo **except** `config.php` (a server copy is made instead),
`database/`, `docs/`, `CHANGES.md`, `New Text Document.txt`, the assignment `.docx`,
`.gitignore` and `.gitkeep`. SQL files and notes don't belong in a public web folder.

### How to apply it (deploying again, or for a new host)

1. dash.infinityfree.com → **Create Account** → choose a subdomain (`hirehub.infinityfreeapp.com`).
2. Control panel → **MySQL Databases** → create `jobportal`. Note host
   (`sql300.infinityfree.com`), database (`if0_43394632_jobportal`), user
   (`if0_43394632`); the password is the **vPanel password**.
3. **phpMyAdmin** → Import `database/schema.sql`, then `database/seed.sql`
   (this order). To reset the demo later: drop all tables, import both again.
4. **Online File Manager** → `htdocs/` → delete InfinityFree's default files →
   upload the site zip → **Extract** into `htdocs/` itself → delete the zip.
5. Edit `htdocs/config.php` on the server:
   ```php
   "host" => "sql300.infinityfree.com", "port" => 3306,
   "username" => "if0_43394632", "password" => "<vPanel password>",
   "db_name" => "if0_43394632_jobportal", "debug" => false,
   ```
   `debug` must be `false` on a public site (step 8).
6. Open the site. The first visit shows `?i=1` in the address bar: that is
   InfinityFree's browser check setting a cookie, not part of the app.

### Tested (on the live site)

InfinityFree only answers real browsers (plain `curl` gets "Empty reply"), so the
tests first open the site in Edge to get its `__test` cookie, then reuse it.

- **Smoke test, all 4 roles: 134/134 pages load**, no PHP errors, no HTTP 500,
  no bounce to login (employer 38, recruiter 33, seeker 32, admin 31).
  **Case check: 0 mismatches**, so Linux finds every file.
- **Break tests, 40/40 pass** (read-only, so the demo data is not touched):
  - every role is blocked (302) from the other 3 modules, a logged-out visitor
    from all 8 dashboard pages tried
  - **42/42 POST handlers answer 403** without a CSRF token
  - `config.php`, `db.php` files and pages given bad ids (`abc'`, `999999`)
    show no paths, SQL, DB host or DB user
  - upload folders give 403/404, never a file list; `.htaccess` can't be downloaded
  - session cookie is `HttpOnly; SameSite=Lax; Secure` (the `Secure` part only
    shows up on HTTPS, which the local tests couldn't check)

### Learn

- **Deploying is a test.** Windows ignores letter case and XAMPP shows every
  error. The first Linux server with `debug` off is where those differences show up.
- **Keep secrets out of the upload.** The server gets its own `config.php`; the
  real password is typed in on the server, never committed or sent around.
- **Only upload what the site needs.** SQL dumps and notes in `htdocs/` can be
  downloaded by anyone who guesses the name.
- **Free hosts add their own layer** (here a JavaScript cookie check). Know it
  exists, so a broken test isn't mistaken for a broken app.

---

## Check against the assignment brief (`P06 - Job Portal.docx`)

Every feature and technical rule in the brief was checked in the running app
(test `job_features.py`, 41 checks, plus all earlier tests).

**Features: all 57 work** (52 at the time of the check; the 5 missing ones were
added in steps 14–18, and employer messaging was fixed in step 13):

| Feature in the brief | Role | Added in |
|---|---|---|
| Notifications when a new job matches a seeker's alert | Seeker | step 14 |
| Job detail shows "posted by (employer or recruiter agency)" | Seeker | step 15 |
| Recruiter sees a résumé only if the seeker made it visible | Recruiter | step 16 |
| Platform policies (max jobs per employer, max active applications per seeker) enforced | Admin | step 17 |
| Announcements shown to all users | Admin | step 18 |
| (Employer messaging: seekers' replies didn't reach the employer) | Employer | step 13 |

**Technical rules:**

| Rule | Status |
|---|---|
| Shared schema with all required tables/columns | ✅ all 13 tables and every column (status enums have extras: `removed`, `hired`) |
| PHP + MySQL, works when cloned on XAMPP | ✅ (tested on XAMPP's Apache) |
| Sessions + role-based access on every page | ✅ since step 10 |
| ≥1 AJAX feature returning JSON per student | ✅ durjoy 9 endpoints, prachi 1, progga 1 |
| All queries are mysqli prepared statements | ⚠️ durjoy: 3 fixed queries with no user input (fine). progga: all prepared. **prachi: 37 non-prepared queries.** They're safe since step 4 (cast/escaped), but they still break this rule. |
| MVC, no business logic in views | ⚠️ `durjoy/view/dashboard-view.php` and `durjoy/view/recruiter/recruiter-dashboard-view.php` run SQL directly; most durjoy views also call models themselves (acting as their own controller). |
| Git feature branches + pull requests | ✅ in the old history (11 merged PRs from feature branches), **but a fresh `git init` loses that evidence**. The history is kept in `G:\cv-projects\_testing\job-portal-history.bundle`. |
| Server-side validation with messages | ✅ on the forms tested (sign-up, login, jobs, complaints, apply, uploads) |

## Found while testing (fixed in later steps)

- ✅ ~~**Open redirect.**~~ Not a real issue; see the corrections in step 8.
- (original note) **Open redirect.** `prachi/Controller/notification_controller.php` ends with
  `header("Location: " . $redirect)` where `$redirect` comes from `$_GET['redirect']`,
  so a link to your site can forward people to any other website. → error-handling step.
- 🐞 **Recruiter sign-up's email check never runs.**
  `durjoy/view/recruiter/register/personal-info-view.php` loads
  `../../controller/api/checkEmail.js`, which from that folder points to
  `durjoy/view/controller/api/...`, a file that doesn't exist (should be `../../../`).
- ✅ (step 7: names now unguessable, folders not listable; permission-checked downloads still a possible next step) **Résumés are public to anyone with the link.** Files in
  `prachi/uploads/resumes/` are served directly, and names are predictable
  (`<timestamp>_<user id>_<original name>.pdf`). → upload hardening step.

- ✅ ~~Bangla text can be garbled on hosting.~~ Fixed in step 2.
- ✅ ~~Recruiter/seeker/employer ids mean different things in different modules.~~
  Fixed in step 3. The original analysis is kept below for reference.
- (resolved) **Recruiter IDs mean different things in different modules.**
  Your recruiter code stores the recruiter's **profile id**
  (`recruiter_profiles.id`, via `getRecruiterProfileId()`) in
  `jobs.recruiter_id`, `recruiter_clients.recruiter_id` and
  `recruiter_outreach.recruiter_id`, and an **employer profile id** in
  `recruiter_clients.employer_id`. That matches your original schema's foreign keys.
  Prachi's and Progga's schemas (and code) treat the same columns as **user ids**:
  - `prachi/Model/message_model.php:97` `JOIN users u ON ro.recruiter_id = u.id`
  - `prachi/Controller/messages_controller.php:23,39`, `prachi/View/messages_view.php:69,127`
  - `prachi/Controller/complaint_controller.php:25`
  - `progga/model/admin-model.php:271,291,435,551`, `progga/view/admin-jobs-view.php:50`

  Result: the recruiter demo account shows no jobs or clients, outreach from
  a recruiter shows up as being from the wrong user, and the admin job list names the
  wrong recruiter. The form test confirms it (recruiter "post job", "add client",
  "send outreach" store profile id `1`, which is the admin's user id).
- ✅ (fixed in step 3b) **Employers/recruiters can't open résumés.** Prachi's code saves them in
  `prachi/uploads/resumes/`, but `durjoy/view/jobs/applicant-detail-view.php:147`,
  `durjoy/view/jobs/view-applications-view.php:130` and
  `durjoy/controller/application-filter-controller.php:43` link to
  `../../uploads/resumes/`, a folder that doesn't exist. → to verify and fix.
- ✅ (fixed in step 6) **Failed login keeps the typed password in the session.**
  `durjoy/controller/login-controller.php:25,35` puts `"password" => $password`
  into `$_SESSION['old_input']`. → session hardening step.

## Roadmap

1. ✅ Runnable from a clean checkout (schema, seed, link case, upload cleanup) + 1b timestamp defaults
2. ✅ Database config in one place (`config.php` ignored + `config.example.php`), `utf8mb4` on every connection
3. ✅ Every module agrees on which id a column holds (recruiter, seeker, employer)
3b. ✅ Résumé links between modules (and a stored XSS on applicant detail)
4. ✅ SQL injection audit (1 injectable query found and fixed)
5. ✅ CSRF tokens on every form, AJAX call and data-changing GET link
6. ✅ Session hardening (new id at login, no password/hash in session, HttpOnly + SameSite cookie)
7. ✅ Upload hardening (content checks, random names, no listings, no scripts in uploads)
8. ✅ Hide error details from visitors (`debug` switch, logs, no forced `display_errors`)
9. ✅ README with screenshots, architecture, your contribution, security section
9b. ✅ Readable employer / recruiter sidebar
10. ✅ Role checks on every page
11. ✅ One sign-in for every role (the 4 role portals kept)
12. ✅ One sign-up for job seekers, employers and recruiters
13. ✅ Employer messaging: seekers' replies reach the employer
14. ✅ Alert notifications for new matching jobs
15. ✅ Job page shows the employer or recruiter agency
16. ✅ Résumé visibility for recruiters (+ apostrophe fix)
17. ✅ Admin policies enforced
18. ✅ Announcements on all dashboards
19. ✅ Live demo: <https://hirehub.infinityfreeapp.com> (134/134 pages, 40/40 break tests on the live site)
