# Final testing — December 7, 2026

## Verified results

- PHP 8.4: all 13 PHP files pass syntax checks.
- `CI=true npm test -- --watchAll=false --runInBand`: 4 tests, 2 suites pass. Existing React `act` deprecation warning remains.
- `GENERATE_SOURCEMAP=false npm run build:xampp`: compiled successfully and packaged the original React interface into `php/app.html` and `php/static`.
- `python3 tests/api_integration.py`: passes against PHP/PDO MySQL and a disposable MariaDB database imported from the unchanged `FromTheFarm.sql`.
- `python3 tests/mvc_http_integration.py`: passes against the same server.

Database tests cover the five seeded products; cart create/read/update/delete; persistence; session isolation; negative, fractional, text, excessive and over-stock quantities; missing products; CSRF rejection; integer-cent totals; removal by quantity zero; and simulated checkout. Two tomato units plus one honey produce $16.98 subtotal, $0.85 tax, $1.70 shipping and $19.53 total.

MVC tests verify the packaged HTML view, method/content-type/JSON errors, no-store responses, rollback recovery and resistance to caller-supplied cart IDs. The view check follows the packaged file rather than a fixed compiled asset hash.

Final styling aligns cart buttons with the existing palette, adds keyboard focus outlines and improves narrow-screen table spacing. No business rules or database structure changed.

## Reproduction

Use a disposable database, never production: import `FromTheFarm.sql`, configure `FTF_DB_HOST`, `FTF_DB_PORT`, `FTF_DB_NAME`, `FTF_DB_USER`, `FTF_DB_PASSWORD`, and serve `php` through PHP with PDO MySQL. Point `FTF_TEST_URL` at that server's `/api.php`, then run both Python scripts. The scripts mutate and clear test carts. See `WEEK4-MVC.md` for architecture and `WEEK3-SETUP.md` for setup.

## Verification limits

The isolated backend was tested; verification on the student's own XAMPP installation remains pending. GitHub Pages is an explicitly labelled browser-storage preview and cannot execute PHP/MySQL. The preview preserves nine original products; the SQL seed has five. Cross-browser, manual mobile, load and payment testing are not claimed. Checkout is a course simulation that clears the cart; it collects no payment and does not decrement inventory.

The final submission includes separate Word Project Plan, Testing Document and Retrospective. Historical screenshots are retained in the plan, not represented as new backend verification. The final assignment does not specify a new release tag; previous phase releases remain unchanged.
