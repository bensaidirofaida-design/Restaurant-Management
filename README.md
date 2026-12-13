# Restaurant Management System

A PHP and MySQL web application for a restaurant. It includes a public-facing restaurant website, customer ordering and table-booking workflows, and an administration area.

## Features

### Customer-facing website
- Home, About, Services, Menu, and Contact pages.
- Customer registration, login, and logout.
- Food catalogue and shopping cart.
- Order checkout with a cash-on-delivery workflow.
- Table reservations.
- Customer reviews.

### Administration
- Administrator login and logout.
- Dashboard overview.
- Food catalogue management.
- Order management and status updates.
- Table-booking management.
- Contact-message management.
- Administrator account management.

### Technologies
- PHP
- MySQL / MariaDB
- PDO
- HTML, CSS, JavaScript
- Bootstrap

## Screenshots

These are screenshots captured from this project. Personal customer and administrator details in the relevant admin screenshots have been obscured. One exact duplicate screenshot was omitted from this gallery.

| Screen | Preview |
|---|---|
| Registration | ![Registration page](screenshots/01-registration-page.jpg) |
| Login | ![Login page](screenshots/02-login-page.jpg) |
| Contact | ![Contact page](screenshots/03-contact-page.jpg) |
| Services | ![Services page](screenshots/04-services-page.jpg) |
| Menu | ![Menu page](screenshots/05-menu-page.jpg) |
| Food details | ![Food details page](screenshots/06-food-details-page.jpg) |
| Table reservation | ![Table reservation page](screenshots/07-table-reservation-page.jpg) |
| Order checkout | ![Order checkout page](screenshots/08-order-checkout-page.jpg) |
| Admin login | ![Admin login](screenshots/09-admin-login-page.jpg) |
| Admin contact messages | ![Admin contact messages](screenshots/10-admin-contact-messages.jpg) |
| Admin dashboard | ![Admin dashboard](screenshots/11-admin-dashboard.jpg) |
| Admin orders (personal data obscured) | ![Admin orders](screenshots/12-admin-orders-customer-data-redacted.jpg) |
| Administrators (personal data obscured) | ![Administrators](screenshots/13-admin-administrators-redacted.jpg) |
| Menu listing | ![Menu listing](screenshots/15-menu-listing.jpg) |
| Food catalogue | ![Food catalogue](screenshots/16-food-catalog.jpg) |
| Orders empty state | ![Orders empty state](screenshots/17-admin-orders-empty-state.jpg) |
| Admin dashboard overview | ![Admin dashboard overview](screenshots/18-admin-dashboard-overview.jpg) |

## Requirements

- PHP 7.4 or newer (use a currently supported PHP version where possible).
- MySQL or MariaDB.
- PHP PDO MySQL extension (`pdo_mysql`).
- A local web server such as Apache (for example, XAMPP).

## Run locally with XAMPP

1. Install and start Apache and MySQL from XAMPP.
2. Copy this repository folder into the XAMPP `htdocs` directory. For the default configuration, name the folder `restoran`.
3. Open phpMyAdmin and import `SQL_FILE/restoran.sql`. The script creates and selects a database named `restoran`.
4. Check `config/config.php`. Its supplied values are local development defaults (`localhost`, database `restoran`, user `root`, empty password). Change them to match your own local database settings. Update `APPURL` if you use a different folder name or host.
5. Visit `http://localhost/restoran` in your browser.
6. Create the first administrator from the local machine by visiting `http://localhost/restoran/admin-panel/admins/setup-admin.php`. Use a strong password of at least 12 characters.
7. After the first administrator has been created, remove `admin-panel/admins/setup-admin.php` from the local deployment, as the setup page is intended only for initial local setup.

## Database migration

`SQL_FILE/migrate-restoran.sql` is provided for an existing database. Back up your database first, review the migration script, and then run it against the intended database. Do not run a migration against important data without a backup.

## Payment scope

The current checkout workflow records orders for cash on delivery. Online card payment processing is not implemented.

## Security and privacy notes

- The database settings in `config/config.php` are example local-development values, not production credentials. Never commit real credentials or secrets.
- Do not publish real customer or administrator information. The relevant screenshots in this repository have been redacted.
- Remove the one-time administrator setup page after creating the first administrator on a local deployment.
- Review and harden configuration, authorization, uploads, and deployment settings before hosting this application publicly.

## Project structure

```text
Restaurant-Management-System/
├── admin-panel/       # Administrator pages and management actions
├── auth/              # Customer authentication
├── config/            # Database and application configuration
├── css/               # Stylesheets
├── food/              # Cart and checkout workflows
├── img/               # Website images
├── includes/          # Shared website layout
├── js/                # JavaScript
├── lib/               # Front-end libraries
├── libs/              # Application classes
├── screenshots/       # Project screenshots
├── SQL_FILE/          # Database creation and migration scripts
├── users/             # Customer bookings, orders, and reviews
├── index.php          # Website entry point
└── README.md
```
