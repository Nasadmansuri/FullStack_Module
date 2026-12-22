# Sikai Week 4 Workshop — QA Report

## Assessment summary

**Overall status: CONDITIONAL — static review and read-only checks are positive, but write, upload, and full pagination tests remain unverified.**

All 14 PHP files pass syntax validation. The local PHP/MySQL application connected successfully, its schema diagnostic passed, and browser checks confirmed the catalogue and search/filter behavior against the available database. No confirmed application-code defect was found, so no PHP, HTML, CSS, configuration, or media file was changed.

The database account rejected creation of an isolated QA schema with SQLSTATE `42000`. No QA schema remained afterward, and the live module count remained six. In accordance with the testing restrictions, no create, update, or delete operation was submitted to the college database.

## Files and assets inspected

### PHP

`add.php`, `common.php`, `config.php`, `connect.php`, `db-test.php`, `delete.php`, `edit.php`, `editor.php`, `folders.php`, `functions.php`, `images.php`, `index.php`, `notes.php`, and `notices.php`.

### Other project files

- `styles.css`, `.gitignore`, `favicon.svg`, and `uploads/index.html`
- `media/audio/welcome.mp3`
- `media/images/figure-diagram.jpg`, `media/images/hero.jpg`, and `media/images/unity-scene.jpg`
- `media/video/intro-poster.jpg` and `media/video/Sikai_Intro.mp4`

The local routes, stylesheet, favicon, and media paths referenced by the application were checked against files in the workspace. All checked paths exist. The uploads directory contains only its existing index file; no test upload was made.

## Findings and fixes

| Finding | Root cause | Impact and action |
|---|---|---|
| An isolated database could not be provisioned. | MySQL rejected the isolated-schema setup attempt with SQLSTATE `42000`. | Database writes and destructive tests are **NOT TESTED**. No college records were changed. Arrange an isolated database with schema-creation permission before running those tests. |
| The requested `4CS002 / Designing` fixture is not in the live catalogue. The live catalogue contains six modules. | The fixture was not inserted because the only available database is the existing college database and isolated DB setup was rejected. | Searches for the requested sample return no matches in this dataset; tests that require the fixture and more than ten matching modules are **NOT TESTED**. |
| Several stylesheet selectors appear unused, including `.module-no-break`, `.semester-notes-group`, `.module-title-phrase`, `.weekly-file-types`, `.cell-link`, `.pdf-chip`, `.media-frame--diagram`, and `.mono-value`. | Styles left behind by earlier markup changes. | Low-impact cleanup opportunity only; no visual or functional failure was established, so styles were left unchanged. |

No confirmed PHP/SQL/CRUD code defect was identified in the inspected code or executed read-only checks. No application source files were modified.

## Static code review

| Area | Result | Review notes |
|---|---|---|
| PHP syntax | **PASS** | `php -l` was run on all 14 PHP files; each reported no syntax errors. |
| Configuration and PDO | **PASS** | Configuration remains in `config.php` and was not changed. The source selects `127.0.0.1` with port `3307` for PHP's built-in server, and `localhost` for hosted PHP. The DSN specifies `utf8mb4`; PDO uses exception mode, associative fetches, and native prepares. Connection failures return a generic message and log only the SQLSTATE. |
| Schema and SQL | **PASS** | Application queries were compared with the six-table schema. The `module` columns and limits are compatible with form validation: `module_code` is `CHAR(6)`, `title` is `VARCHAR(100)`, `short_name` is `VARCHAR(10)`, `description` is `VARCHAR(255)`, and `difficulty` is `VARCHAR(20)`. A unique module-code index exists. Module text columns use a case-insensitive UTF-8 collation. |
| Foreign keys | **PASS** | Existing schema metadata shows semester references are restricted; module deletion cascades to weeks and assessments, and week deletion cascades to resources. Delete confirmation queries report linked-row counts. Uploaded-image removal is limited to generated filenames under `uploads/`; original media is not unlinked. |
| Input validation | **PASS** | Server-side validation trims submitted values; validates six-character codes, difficulty and semester membership, and title/description/short-name lengths. Duplicate module codes are handled through the database unique constraint with a readable message. |
| SQL injection and output | **PASS** | User-provided SQL values use PDO parameters. Rendered dynamic text and URLs are escaped with `htmlspecialchars()` through `h()`. |
| CSRF, sessions, and errors | **PASS** | Mutating forms include a session CSRF token; POST handlers validate it. Session cookies use strict mode, HttpOnly, SameSite=Lax, and HTTPS-aware Secure. Exception output is generic rather than exposing database details. |
| Image uploads | **PASS — static review only** | The form is `multipart/form-data` and the input is named `file`. Server logic checks upload errors, the 2 MiB limit, Fileinfo MIME, image metadata, and supported JPEG/PNG/WebP formats; uses random names and `move_uploaded_file()`; and cleans up on handled database failures. Runtime upload cases were not tested. |
| Search and pagination | **PASS — static review only** | Search trims input and checks title, code, and short name using parameterized `LIKE` conditions with wildcard escaping. Difficulty is an independent condition; count and row queries share the same filters. Page links preserve search/filter values and bind integer LIMIT/OFFSET values. |
| JavaScript restriction | **PASS** | No application `<script>`, inline event handler, JavaScript URL, XMLHttpRequest, or Fetch API usage was found. |
| UI/accessibility | **PASS — static review only** | Existing markup includes landmarks, a skip link, explicit form labels, required inputs, keyboard-visible focus styles, and accessible status/error roles. No design, typography, palette, layout, or media changes were made. |

## Executed tests

| Test | Expected result | Actual result | Status |
|---|---|---|---|
| PHP lint for every PHP file | No syntax errors | All 14 files reported no syntax errors. | **PASS** |
| Local database diagnostic (`db-test.php`) | Connect, validate workshop query columns, Fileinfo and upload-folder status | Connected; workshop columns found; Fileinfo enabled; uploads folder writable. | **PASS** |
| Read-only schema inspection | Confirm required tables, module columns, constraints and collation | Six required tables present; module lengths, unique code index, case-insensitive collation, and foreign-key rules inspected. | **PASS** |
| Read-only homepage request | Catalogue renders without a server error | HTTP 200; six module cards were rendered. | **PASS** |
| Add Module GET | Form opens with required fields, upload encoding, `file` input and CSRF token | HTTP 200; POST form, `multipart/form-data`, file input `file`, and CSRF field present. | **PASS** |
| Edit existing module GET | Existing module values populate the form | HTTP 200; a real module's code and other values were populated. No update was submitted. | **PASS** |
| Delete existing module GET | Confirmation page appears; GET does not delete | HTTP 200; confirmation page and CSRF field rendered. No confirmation POST was submitted. | **PASS** |
| Search partial/case-insensitive title | Equivalent lower-/uppercase partial searches return equivalent matches | `prog` and `PROG` each returned the same two modules. | **PASS** |
| Search module code and short name | Partial matching returns the corresponding module | `4cs001` and `ipps` each returned one matching module. | **PASS** |
| Search combined with difficulty | Only matches satisfying both conditions appear | `prog` + Beginner returned one Beginner module; `prog` + Intermediate returned the one matching Intermediate module. | **PASS** |
| Difficulty filter by itself | Only selected difficulty appears | Beginner returned three modules. | **PASS** |
| Empty result behavior and retained criteria | No-match message appears; submitted values remain visible | `xyz` + Beginner returned zero cards, a readable no-match message, and retained both criteria. | **PASS** |
| Search submitted with Enter | GET form submits the typed value | Enter navigated with the entered query and selected difficulty in the URL. | **PASS** |
| Reset | Catalogue criteria return to defaults | Loading the reset destination restored empty search and difficulty fields. | **PASS** |
| Requested `Designing` fixture searches | `desi`, `DESI`, `4CS002`, and `okay` should find the temporary test module | These queries were executed against the live database and returned no matches; the fixture was not added. | **NOT TESTED** |
| Invalid/large page parameter handling | Invalid values do not error or produce duplicate records | `page=2`, `page=999999`, and `page=abc` returned the six-module catalogue without an error. Because there is no second page, boundary behavior across pages was not verified. | **PASS** |
| More-than-ten pagination and page-2 filter retention | Ten per page, correct offsets, no gaps/duplicates, criteria preserved | Live data contains six modules and no pagination controls. | **NOT TESTED** |
| Responsive viewport measurements | No horizontal overflow at 1920, 1440, 1366, 1024, 768, 425, 375, and 320 px | Browser measurements showed no document-level horizontal overflow; sampled header, hero title, search form, and module rows stayed within the viewport. This was an automated measurement, not a full manual visual/accessibility audit. | **PASS** |
| Runtime warning/error log check | No PHP warnings, notices, fatal errors, or 4xx/5xx responses during exercised routes | No PHP warning/notice/fatal or 4xx/5xx entries were found in the local server log for the exercised requests. | **PASS** |
| Isolated test schema setup | Create schema-only QA DB and use it for writes | MySQL rejected setup with SQLSTATE `42000`; a follow-up check confirmed no QA schema remained. Live module count remained six. | **NOT TESTED** |
| Create, update, delete POSTs; CSRF rejection; image upload cases | Mutations and upload behavior verified without touching college data | Not run because an isolated schema could not be provisioned. No write request was sent to the college database. | **NOT TESTED** |

## Files modified

- `QA_REPORT.md` — added this review and test record.
- No PHP, HTML, CSS, configuration, or media files changed.

## Workshop compliance checklist

| Requirement | Status | Evidence / limitation |
|---|---|---|
| PHP and MySQL integration | **PASS** | Local app connected to MySQL and rendered data. |
| PDO connection | **PASS** | Connection diagnostic passed; source configuration reviewed. |
| Complete CRUD functionality | **NOT TESTED** | Form pages and mutation logic reviewed; no safe isolated DB was available for write tests. |
| Secure image uploading | **NOT TESTED** | Static implementation reviewed; valid, oversized, empty, unsupported, renamed, and replacement-image cases were not submitted. |
| Search | **PASS** | Partial title, code, short-name, case-insensitive, and no-result paths exercised against live read-only data. |
| Difficulty filtering using a real database column | **PASS** | Filter-only and combined search/filter requests exercised. |
| Pagination | **NOT TESTED** | The live catalogue has six rows; there is no second page or >10-record fixture. |
| Combined search/filter on page 2 | **NOT TESTED** | Requires a test dataset with more than ten matching records. |
| HTML/CSS implementation | **PASS** | Source and responsive breakpoints reviewed; browser measurements run at requested widths. |
| Reusable PHP functions | **PASS** | Shared escaping, validation, lookup, rendering, duration, and summary helpers are used by the pages. |
| Dynamic database-driven content | **PASS** | Live modules and related sections rendered from database queries; static review confirms dynamic summaries and note/resource queries. |
| No JavaScript dependency | **PASS** | No application JavaScript or AJAX/Fetch usage found. |

## Remaining issues and manual test instructions

1. Provision a **separate local test database** with the same six-table schema, indexes, foreign keys, and semester/resource-type lookup rows. Do not use the college database for these steps.
2. Add the temporary `4CS002 / Designing / OKAY / Beginner / Semester 5` fixture only in that isolated database. Verify `desi`, `DESI`, `4CS002`, `okay`, `desi + Beginner`, `desi + Intermediate`, and Reset.
3. In the isolated database, submit one valid module and confirm exactly one row is added; refresh; test duplicate/blank/whitespace/invalid-semester/difficulty/length cases; then edit and delete only test rows.
4. Test valid JPG, PNG, WebP, >2 MiB, empty, unsupported, and incorrectly renamed image uploads. Confirm rejected and failed uploads leave no files, image-free edits preserve the old image, and successful replacement/deletion affects only files under `uploads/`.
5. Seed at least 21 matching test modules and verify ten per page, page 2 with combined criteria, Previous/Next, invalid page values, and no skipped/duplicated rows. Remove only this isolated test database after testing.
6. Manually keyboard-test navigation, form focus/order, mobile menu, confirmation cancel, and error messages at the requested viewport widths. The browser check measured overflow but was not a screen-reader or full visual regression test.

## Final submission readiness

The project is **ready for code review and read-only demonstration**, with no confirmed application defect found and no credentials or existing records changed. It is **not fully QA-certified for submission** until the isolated-database CRUD, upload, CSRF POST, and >10-record pagination tests above are executed and recorded.
