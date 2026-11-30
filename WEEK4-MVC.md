# SDC310L 4.3 Applying MVC

Week 4 reorganizes the existing PHP backend in place. The React interface, photographs, navigation, compiled assets and public JSON response shape are retained. No database schema change was made; FromTheFarm.sql is still the required export for a fresh database.

## Model, view and controller responsibilities

| Layer | Files | Responsibility |
| --- | --- | --- |
| Entry points | php/api.php, php/index.php | Load the application and delegate to a controller. |
| Controllers | php/app/Controllers/ShopController.php | Validate HTTP method, JSON, CSRF token, action and quantities; obtain the session-owned cart ID; invoke models; select the JSON view. |
| Controllers | php/app/Controllers/PageController.php | Select the application view for the homepage. |
| Models | php/app/Models/Database.php | Create the shared PDO connection from existing FTF_DB_* settings. |
| Models | php/app/Models/Product.php | Retrieve catalog records and lock product stock during a mutation. |
| Models | php/app/Models/Cart.php | Retrieve cart quantities and perform transactional create/update/delete/checkout operations using prepared statements. |
| Views | php/app/Views/ApplicationView.php, php/app.html, src/components/ | Serve and display the existing React catalog, product detail, cart and other pages. |
| Views | php/app/Views/JsonView.php | Set JSON response status/headers and serialize the controller's data. |
| Shared calculation | php/app/Support/Money.php | Convert SQL decimal prices to integer cents and calculate 5% tax and 10% shipping. |
| Loader | php/app/bootstrap.php | Load namespaced classes without Composer or a new framework. |

Models have no HTTP, header or session calls. Views contain no SQL. The controller does not contain SQL. The cart model returns a newly created cart ID only after its transaction commits; a failed mutation cannot leave the controller with an ID that was rolled back.

## Request flow

1. The browser loads php/index.php; PageController selects ApplicationView, which serves the existing app.html.
2. The React views request php/api.php using the unchanged shop service.
3. ShopController validates the request and selects the current session's cart.
4. Product and Cart models use PDO to access MySQL and enforce transactional stock limits.
5. Money calculates totals and JsonView serializes the response; the existing React views display it.

GitHub Pages continues to use the explicitly labelled local-storage preview because Pages cannot run PHP. This preview does not demonstrate a live database connection. The MVC PHP application runs through XAMPP or another PHP/MySQL host.

## Local setup

Use the current repository files in the existing XAMPP project folder. Keep the whole php/app directory when updating; copying only api.php will omit its classes. Follow WEEK3-SETUP.md for Apache/MySQL startup, the localhost address and FTF_DB_* settings. The legacy php/db.php include delegates to the Database model for compatibility.

Do not reimport the SQL export over an existing populated database. No Week 4 migration is needed. The course checkout clears cart items and returns to Listings; it does not collect payment or reduce inventory.

## Verification

See VALIDATION-WEEK4.md. Tests use a disposable imported database, not the student's installation. Verification on the student's own XAMPP copy remains pending and should be carried into the Week 5 plan.
