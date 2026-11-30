# Week 4 MVC validation

Validation date: November 30, 2026. PHP 8.4 and MariaDB 11.8 were run against a disposable database created from the repository's unchanged FromTheFarm.sql. No tests accessed the student's XAMPP database.

| Check | Result |
| --- | --- |
| Syntax of all 13 PHP files | Passed |
| Database catalog reads five seeded products | Passed |
| Cart create/read/update/delete and zero-quantity removal | Passed |
| Checkout clears the current cart | Passed |
| Quantities persist within a session and remain isolated between sessions | Passed |
| Reject negative, fractional, string, excessive and above-stock quantities | Passed |
| Reject unknown product and incorrect CSRF token | Passed |
| Subtotal $16.98, tax $0.85, shipping $1.70, total $19.53 | Passed |
| PageController/ApplicationView serves the original app.html and compiled JS reference | Passed |
| Method 405 with Allow header, content type 415, malformed JSON 400, unknown action 400 | Passed |
| JSON response headers and no-store cache behavior | Passed |
| Initial rejected mutation rolls back and the next valid mutation succeeds | Passed |
| Supplied cartId cannot clear another session's cart | Passed |

Run tests/api_integration.py and tests/mvc_http_integration.py against an isolated PHP server with FTF_DB_* pointing only to a disposable five-product SQL import. These tests create and clear test carts. FTF_TEST_URL can override the API address.

The original React code and compiled assets are unchanged by the refactor. The frontend regression suite passed all four tests in two suites, and the production build compiled successfully. The inherited React act deprecation warning remains informational. No new end-to-end browser rendering or verification on the student's own XAMPP installation is claimed.
