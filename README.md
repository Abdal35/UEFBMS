# UEFBMS
University Event & Facility Booking Management System • independent practice edition

## Install with XAMPP

1. Use Apache 2.4 with PHP 8 and PDO MySQL enabled, and MariaDB 10.11. If your XAMPP bundles an older MariaDB, use a separate 10.11 server for an exact match. Start Apache and your selected database server. Avoid two database servers on the same port.
2. Extract the archive under C:\xampp\htdocs so that C:\xampp\htdocs\uefbms\index.php exists. For a Git checkout, clone the bundle as shown below into an empty location. Keep the .htaccess files and enable AllowOverride All for the project directory. They restrict access to SQL, tests, internal PHP, documentation and hidden files.
3. From PowerShell in C:\xampp\htdocs\uefbms run the following command. The schema creates and selects university_event_booking and seeds seven facilities and five accounts.

       & "C:\xampp\mysql\bin\mysql.exe" -u root -e "source database/schema.sql"

   For a nondefault port add -P 3307 or the actual port. Add -p if your database account has a password. You can also import database/schema.sql from phpMyAdmin. Start with an empty database. To restore the clean MariaDB dump instead, import database/export.sql alone. Both files contain the same starting data. Back up existing work before resetting a database.
4. Check config/db.php. Defaults are 127.0.0.1, port 3306, root and an empty password. Set DB_PORT, DB_USER and DB_PASSWORD in the Apache environment or change the local defaults. UE_DB overrides the database name for isolated tests. Restart Apache after changing environment settings. PHP uses Asia/Karachi and the database session uses +05:00.
5. Open http://localhost/uefbms/ and sign in by email. No package manager, framework or internet access is required. Enter your email and password manually. The server determines the role after authentication. The eye control toggles password visibility. Keep Apache access restrictions enabled so the README and database files stay private. Keep demo credentials on a private system and change them before using real data.

## Optional demo bookings

After installing either schema.sql or export.sql, import database/demo.sql once through phpMyAdmin or run from the project directory in PowerShell:

    & "C:\xampp\mysql\bin\mysql.exe" -u root -e "source database/demo.sql"

The script uses the standard university_event_booking database. On a fresh install it adds 16 bookings and 47 history entries. It skips existing DEMO references and unavailable slots. Repeating the import preserves edits and does not move existing dates. The live preview also retains its three earlier bookings.

- DEMO-001 is ready for coordinator review. DEMO-002 is under review. DEMO-003 awaits the Facility Manager.
- DEMO-006 and DEMO-007 use adjacent times in Computer Lab 2 four days after import.
- DEMO-011 and DEMO-012 show rejection reasons at different stages. DEMO-013 and DEMO-016 show cancellations.
- DEMO-014 and DEMO-015 are past approved events. They count in reports but stay out of upcoming events.

## Demo logins

Password for all five accounts is **Demo@1234**.

| Role | Email |
|---|---|
| Student | student@campus.test |
| Faculty | faculty@campus.test |
| Coordinator | coordinator@campus.test |
| Facility Manager | manager@campus.test |
| Admin | admin@campus.test |

Use separate browser profiles or sign out to change roles. The downloadable schema starts without events. The private preview contains practice bookings.

## Test the workflow

1. As Student or Faculty, use Availability to search a future date, 09:00–11:00, 120 people. Select Seminar Hall A, complete all three contact fields and submit. A reference appears on the detail page.
2. A second request at 10:00–12:00 must fail. A request at 11:00–12:00 is allowed. Attendance 151 exceeds this hall's capacity.
3. As Coordinator, open the submitted item in Review queue. Opening it marks it Under Review once. Reject with a note or approve to forward it.
4. As Facility Manager, review the forwarded item. Final approval rechecks facility activity, capacity and availability. Rejecting requires a note. See the history on the detail page.
5. Owners may edit or cancel pending requests, including forwarded ones. An edit resets both decisions. Cancelled and rejected rows release their time. Approved bookings are final under the latest team sheet.
6. Calendar lists pending and approved events. Reports shows counts and future approved starts. Student and Faculty views are restricted to their own records, including lists, reports and calendar. Staff can inspect all requests. Only the assigned role can act in each queue. Pending totals include Submitted, Under Review and Awaiting Facility Approval.
7. As Admin, add or edit facilities and users. Uncheck Active to deactivate a record. Leave an existing user's password empty to keep it. A user change invalidates their other sessions. Admins cannot disable or demote themselves.
8. Run the transactional overlap tests on a fresh practice database from the project directory.

       & "C:\xampp\php\php.exe" tests\overlap_test.php

   Four PASS lines are expected. Test rows are rolled back, although auto-increment counters may advance. Set the same DB environment for the CLI as for Apache. See docs/QA.md and the screenshots under docs/.

## Technical notes

Each root page loads includes/app.php. The production bootstrap loads PDO, authentication, functions and layout. includes/mock.php holds isolated CLI fixtures and is never loaded by the web application. Eight POST handlers under actions/ validate session CSRF tokens. Passwords are hashed with PHP password_hash and verified with password_verify. Query values use prepared parameters. The generated HTML escapes user input.

MariaDB InnoDB transactions lock existing bookings for state changes and the target facility before checking reservations. At READ COMMITTED, a waiting writer reads the latest committed reservations after acquiring the lock. Pending and Approved occupy half-open intervals. Edits exclude the booking being edited. An event, booking and corresponding history entry commit together. A revision check protects decisions submitted from stale forms. The view vw_booking_details joins the related records. Approval history stores the actor, action, before and after labels, note and timestamp.

## Git and team plan

To use the supplied bundle in PowerShell from C:\xampp\htdocs with no existing uefbms folder:

    git clone "$HOME\Downloads\UEFBMS.bundle" uefbms
    cd uefbms
    git branch -a

The bundle includes main, develop, be/auth, fe/layout, be/booking, fe/request-pages, be/approval, fe/queues-calendar, be/integration and fix/qa. Use main for the runnable version. The ZIP is a source snapshot without Git metadata. The private GitHub repository is https://github.com/Abdal35/UEFBMS. Collaborator access must be verified by the team.

| Person named in the task sheet | Planned responsibility |
|---|---|
| Hamid | Kickoff, assignment of fixes, documentation and handover |
| Abdullah | Database, PHP actions, authentication and integration |
| Awais | Bootstrap pages, layout and screenshots |
| Abdal | QA, clean installation and export verification |

These are planned responsibilities. This practice build was generated and tested by OpenAI Codex. Team participation, individual understanding and access checks require the people involved.

## AI-use declaration

OpenAI Codex produced this implementation, revised schema, local branches, documentation and automated checks using the supplied task sheet and earlier CampusBook project. The sheet mentions Claude for planning and schema changes and Cursor for coding. Their use by the team has not been independently verified. Neither was used by Codex in this build. Bootstrap 5.3.3 is bundled under the MIT license in assets/Bootstrap-License.txt. This is a practice reference, subject to the original competition restrictions on pre-built submissions.

## Custom campus identity

The supplied university crest is stored at assets/logo.png. Replace that file to change the logo. The header and browser icon automatically use assets/logo.png on reload. A 256 × 256 image or larger with good contrast against royal blue works best. Remove logo.png to restore the supplied book crest. No PHP edits are required.

The interface uses white pages, a royal blue navigation bar, gold highlights, local DM Sans and Libre Baskerville fonts, and a campus illustration created with OpenAI image generation. Font licenses are in assets/fonts/. CSS respects the device's reduced-motion preference. The mobile navigation opens from the menu button. Use the eye icon inside the password field to show or hide the password.

## Workspace and reports

The fixed blue sidebar links to individual PHP pages and shows the signed-in role's actions. At 930px and below, use the menu button to open the side drawer. Close it with Escape, the close button or a navigation link.

Reports applies the same filters to every section and uses event dates. Students and Faculty see their own bookings. Staff see campus records. The ring counts each request once. Pending reviews are split into submitted, under review and awaiting facility approval. Tables group matching requests by facility and department. Booked hours sum approved event durations, and expected attendance sums the estimates for those events. Upcoming lists future approved starts in Pakistan time. Use Print report to print or save a PDF using your browser.
