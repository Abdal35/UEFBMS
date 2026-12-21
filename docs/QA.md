# UEFBMS verification

Environment used for functional testing was Linux, Apache 2.4.72 with PHP 8.4.28, PDO MySQL, MariaDB 10.11.18 and Chromium. The Apache test URL used the /uefbms/ subdirectory. The private preview serves the same pages at /. Windows XAMPP was not run.

## Checks performed

- Imported the schema and restored the export into separate empty databases. Verified the five accounts, seven facilities, booking view and six foreign keys.
- Exercised all five logins, invalid and blank credentials, session logout, inactive users, invalid CSRF tokens, unauthorized actions, private file protections and owner boundaries.
- Rejected empty and whitespace fields, invalid phone/email, impossible and past dates, invalid and reversed times, zero attendance, unavailable facilities and excessive attendance. Confirmed failed submissions preserved form data.
- Checked availability by date, time and capacity. Tested two sessions racing for a single slot. Only one succeeded.
- Opened the same coordinator item twice and checked a single review transition. Confirmed editing after coordinator approval resets both stages and excludes the existing reservation. Confirmed the manager cannot bypass the coordinator.
- Tested blank and valid notes for both rejection stages, cancellation, reuse of released time, history, approval after capacity restoration and a separately staged time conflict before final approval.
- Checked pending and approved calendar entries, navigation between months, status/title/department/facility/date filters, upcoming event reports, role-specific visibility and final record restrictions.
- Added a facility, edited capacity and toggled availability. Added a user, changed role and password, disabled and reactivated the account, verified old session invalidation.
- Browser checks included show/hide password, availability-to-form prefill, invalid time feedback, submission, editing, both approvals and 375-pixel responsive layouts. Screenshots show example data. They do not imply that events are seeded in SQL.

## Recorded output
PASS five roles, login validation, protected URLs, CSRF, sensitive file denial
PASS server validation, retained values, ownership, capacity, overlap, adjacent bookings, filtered availability
PASS review marking, history, edit resets, both rejection paths, capacity and conflict rechecks, approvals, cancellation, slot release, reports and calendar
PASS user and facility management, password and role updates, session invalidation, logout, concurrent requests
PASS Chromium login, live availability to form, time validation, request/edit, two approvals, pending faculty event, navigation, calendar and mobile widths
PASS 9-11 vs 10-12
PASS 9-11 vs 11-12
PASS 13-15 vs 12-14
PASS 9-10 vs 10-11

## Login and branding update

All five roles passed manual sign-in. Verified blank fields on failed login, password masking and visibility, no seeded credentials in login HTML or JavaScript, and HTTP 403 for README, SQL and internal files. The supplied crest loaded on desktop and mobile.

## Final release checks

- Restored database/export.sql to an isolated database and repeated HTTP validation, role, approval, concurrency, user and facility management checks. All passed. Four transactional overlap cases passed.
- Imported database/demo.sql twice on a separate fresh schema. Both runs produced 16 bookings and 47 history entries. The live practice database retained its three prior bookings and had 19 total with zero overlapping active reservations.
- Verified compact styling, desktop and mobile navigation, printed reports and the five role-specific booking totals. Checked horizontal overflow at 320, 375, 768, 932, 1024, 1110 and 1280 pixels.
- Windows XAMPP execution, collaborator access and individual team explanations were not verified.
