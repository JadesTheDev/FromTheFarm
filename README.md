# From the Farm

From the Farm is a community-focused React application designed to help users discover local farms, farmers' markets, seasonal produce, local food, and agricultural events.

## Authors
- Jade Powell
- Holly Hebert
- Patrick Gonzalez


## Live Application

[View From the Farm — interactive preview](https://jadesthedev.github.io/FromTheFarm/)

GitHub Pages hosts the preserved React interface with a labelled browser-storage shopping cart preview. The PHP/PDO MySQL application runs on a PHP server such as XAMPP; Pages cannot execute PHP.

## Finalization and submission — SDC310L 5.2 and 5.3

The PHP backend uses models, controllers and response views while preserving the existing interface. Database-backed catalog and cart CRUD, validation, session isolation, totals and simulated checkout are implemented. See [final testing results and verification limits](FINAL-TESTING.md), [MVC architecture](WEEK4-MVC.md) and [PHP/MySQL setup](WEEK3-SETUP.md). The unchanged [SQL export](FromTheFarm.sql) contains the five seeded products and cart tables.

Final testing completed December 7, 2026 in an isolated PHP/MariaDB environment. Verification on the student's own XAMPP installation remains pending. Separate Word documents provide the final Project Plan, Testing Document and Retrospective.

## Features

- Browse local food listings
- Search products and suppliers
- Discover nearby farms and markets
- Explore suppliers using an interactive map
- View seasonal growing guidance
- Read local farm and community updates
- View and edit a user profile
- Responsive desktop and mobile layouts
- Database-backed product catalog and session-owned shopping carts
- Add, update and remove cart items with quantity and stock validation
- Calculate subtotal, 5% tax and 10% shipping using integer cents
- Simulated checkout that clears the cart without collecting payment

## Technology

- React
- JavaScript
- JSX
- CSS
- React Icons
- Google Maps embeds
- PHP with PDO MySQL
- MySQL / MariaDB
- XAMPP for local PHP hosting
- GitHub and GitHub Pages
- Jest / React Testing Library and Python integration tests

## Project Structure

| Location | Purpose |
| --- | --- |
| `src/components/` | React pages, product listings and cart controls |
| `src/context/` and `src/services/` | Shared cart state and PHP API / browser-preview access |
| `src/assets/` and `src/data/` | Original images, branding and preview catalog |
| `public/` | React HTML template |
| `php/index.php` and `php/api.php` | Application and API entry points |
| `php/app/Models/` | PDO connection, product queries and cart persistence |
| `php/app/Controllers/` | Request processing, validation and session-owned cart selection |
| `php/app/Views/` | Application HTML and JSON response views |
| `php/app/Support/` | Integer-cent money calculations |
| `php/app.html` and `php/static/` | Packaged React application |
| `scripts/` | XAMPP packaging utility |
| `tests/` | PHP/database and HTTP integration scripts |
| `FromTheFarm.sql` | Database tables, relationships and five sample products |
| `package.json` and `package-lock.json` | Frontend dependencies and build commands |
| `WEEK3-SETUP.md`, `WEEK4-MVC.md` and `FINAL-TESTING.md` | Setup, architecture and validation records |

## SDC310L 1.4 - Working with GitHub

**Student:** Jade Powell (JadPow5144)  
**Course:** SDC310L - Web Programming I Lab  
**Assignment:** 1.4 - Working with GitHub

From the Farm is an existing project being continued for this course. This update documents the repository as the starting point for planned PHP and MySQL shopping cart development. At this Week 1 milestone, the application was a React interface; PHP database and cart development was still planned.

GitHub will be used to organize source files, track changes, and keep a history of development throughout the course. Earlier project contributors remain credited above.

### Assignment evidence

The assignment instructions call for the GitHub Hello World tutorial and screenshots showing repository creation, branch creation, a commit, a pull request, and a merged pull request. A Word document containing those screenshots and the requested repository link must be submitted separately. This README update and its release record do not by themselves demonstrate completion of those steps.

## SDC310L 2.3 - Create the Infrastructure

Retained the original React pages, styling, images, and navigation. Added Shopping Cart to the existing menu, a cart page framework, a PHP entry point and PDO connection file, and a SQL database export (`FromTheFarm.sql`). At this Week 2 milestone, the catalog still used JavaScript data; database integration and working cart operations were scheduled for Week 3. See WEEK2-SETUP.md for local setup.

## SDC310L 3.3 - Adding Database Support

The existing Listings and Shopping Cart now support database-backed product loading, add/update/remove actions, session-specific cart persistence, totals, and simulated checkout through PHP/PDO/MySQL. The original design, images, navigation and contributor credits are retained. The database schema is unchanged, and `FromTheFarm.sql` remains the current structural export.

[Week 3 setup](WEEK3-SETUP.md) · [Validation results](VALIDATION-WEEK3.md)

The GitHub Pages site provides a labelled interactive browser preview. Run `php/index.php` through XAMPP for the actual database version. GitHub Pages cannot run PHP/MySQL.

## SDC310L 4.3 Applying MVC

The existing PHP database backend is now organized into model, view and controller classes while preserving the React interface and API contract. See [the MVC architecture and setup](WEEK4-MVC.md) and [Week 4 validation](VALIDATION-WEEK4.md). No database structural changes were needed; the original SQL export remains valid. GitHub Pages remains a labelled browser preview; PHP/MySQL operations run on a PHP host such as XAMPP.

## SDC310L 5.2 - Finalizing the Application

Finalization retained the original interface and aligned cart buttons with the farm styling, added visible keyboard focus outlines, and improved spacing on narrow screens. The final regression run passed syntax checks for all 13 PHP files, four React tests across two suites, both PHP/database integration scripts, and the production build with XAMPP packaging. See [final testing methods, results and limits](FINAL-TESTING.md).

No database structural changes were made; the existing SQL export remains valid. Verification on the student's own XAMPP installation remains pending. The separate Word testing document and updated Project Plan accompany the assignment submission.

## Project Summary

**Student:** Jade Powell (JadPow5144)  
**Course:** SDC310L - Web Programming I Lab  
**Project:** From the Farm - PHP/MySQL Shopping Cart

From the Farm extends an existing local-food discovery application into a database-backed shopping cart for a class assignment. The project preserves the original React design, product imagery, supplier information and navigation while adding a PHP/PDO MySQL backend.

Development progressed from planning and creating the Products, Carts and CartItems tables to implementing cart operations, organizing the PHP code into models, views and controllers, and completing final testing and interface refinements. Primary and foreign keys connect carts to their selected products, and the supplied SQL export includes five sample products.

The PHP application retrieves products from the database and supports adding, reading, updating and deleting cart items within a session-owned cart. Prepared statements, CSRF checks, transactions, quantity validation and stock checks support these operations. Totals use database prices, with 5% tax and 10% shipping. Checkout is a course simulation: it clears the cart, collects no payment and does not decrement inventory.

The public GitHub Pages site provides an explicitly labelled browser-storage preview with the original nine-product catalog. The PHP/MySQL application requires a PHP server such as XAMPP. Automated checks passed in an isolated PHP/MariaDB environment; own-computer XAMPP verification, manual cross-browser/mobile testing and load testing are not claimed.

The final submission includes the updated Project Plan, Testing Document and Retrospective, with existing screenshots preserved in the plan. The main lessons were to preserve the existing application, keep GitHub as the source of truth, test changes incrementally, and distinguish implemented features from environment-specific verification still pending.
