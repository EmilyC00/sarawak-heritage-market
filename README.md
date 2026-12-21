# Sarawak Heritage Market

Sarawak Heritage Market is a simulated online shop for Sarawak handicrafts. It was developed for the TMT3693 / TMN3223 Web Application Development final assessment. Prices are shown in Malaysian Ringgit (RM), and payments are simulated.

**Online demonstration:** [Open Sarawak Heritage Market](https://sarawak-heritage-market.rf.gd/sarawak-heritage-market/public/). The site has been deployed on InfinityFree. The online database is separate from the local WampServer database. Availability and the complete checkout workflow should be rechecked before assessment.

## Features

* Browse Pua Kumbu Textiles, Beadwork, Rattan Crafts and Wood Carvings.

* Search and filter products by category and price, sort results, and browse multiple pages.

* View product details, enlarge an image and add items to a cart.

* Register, sign in (with a 3-attempt / 60-second lockout and live countdown), edit a profile, upload a profile photo, change password, check out and view orders (with a 4-step progress bar) and printable receipts.

* Show unified stock status indicators (`Sold Out` for 0, `Only X left` for 1–3) on product cards and admin low-stock alerts.

* Use the admin dashboard to view sales charts, manage products and categories, update orders and review responsive tables for members (with order counts), transactions and audit records.

The cart is stored in the browser session and remains available when a guest signs in in the same browser. Checkout checks current prices and stock on the server.

## Technology

The application uses PHP with PDO (`pdo_mysql`), SQL, HTML, CSS and vanilla JavaScript. Chart.js 4.4.7 is loaded from a CDN for the dashboard charts. Internet access is needed to load Chart.js.

The local WampServer installation uses Apache/PHP 8.5.13 and MySQL 9.7.4. InfinityFree uses PHP 8.4.29 and MariaDB 11.8.10. The recorded automated assessment tests used PHP 8.3.37 and MySQL 9.7.4. The assessment stack specifies MySQL 8; compatibility with MySQL 8 has not yet been verified.

## Project structure

```
sarawak-heritage-market/
├── public/                  Website entry point, CSS, JavaScript and images
│   └── index.php            Main entry point
├── src/                     PHP actions, database connection and queries
├── views/                   Page layouts and reusable page sections
├── database/                Database setup and sample products
├── tests/                   Test records and test scripts
├── config.example.php       Example database settings
├── config.local.php         Your local settings, created by you
└── README.md
```

Important pages include `views/pages/home.php`, `shop.php`, `product.php`, `account.php`, `orders.php` and `admin.php`. The main stylesheet for the market design is `public/assets/css/market.css`, with additional styles in `public/assets/css/enhancements.css`.

## Start the project with WampServer

1. Install and start WampServer. Make sure Apache and MySQL are running. Select MySQL in phpMyAdmin if both MySQL and MariaDB are available.

2. Place the project folder here:

   ```
   C:\wamp64\www\sarawak-heritage-market
   ```

3. Open phpMyAdmin from the WampServer menu or visit `http://localhost/phpmyadmin/`.

4. Import `database/schema.sql`, followed by `database/seed.sql`. The schema script creates and selects the `sarawak_heritage_market` database. The seed script adds the four categories and sample products.

5. In the project folder, make a copy of `config.example.php` and name the copy `config.local.php`. Edit the copy to match your MySQL connection. The example uses:

   ```
   'dsn' => 'mysql:host=127.0.0.1;port=3306;dbname=sarawak_heritage_market;charset=utf8mb4',
   'user' => 'root',
   'password' => '',
   ```

   Use your actual MySQL port, username and password if they are different. Enable the PHP `pdo_mysql`, `mbstring` and `fileinfo` extensions in WampServer.

6. Open the website at <http://localhost/sarawak-heritage-market/public/>. Click the logo to return to the homepage.

`localhost` opens the website on your own computer. Each teammate needs their own running server, database and `config.local.php`.

### Updating an existing database

If your database was created before profile photos were added and its `accounts` table does not contain an `avatar_path` column, select the application database in phpMyAdmin and import `database/add-account-avatar.sql` **once**. A new database created from the current schema already has this column.

The optional `database/apply-product-details.php` script updates sample product descriptions and specifications. It backs up those fields and then overwrites them for the named products, so check with the team before running it on a database with edited descriptions.

## Test Accounts

The following accounts were created in the current local WampServer database. They are demo credentials for local assessment use only.

| Role | Email | Password | Use |
| ----- | ----- | ----- | ----- |
| Demo Member 1 | `member.demo@example.com` | `HeritageDemoMember_1` | Cart, checkout, profile and orders |
| Demo Member 2 | `member2.demo@example.test` | `HeritageDemoMember_2` | Cart, checkout, profile and orders |
| Admin | `admin.demo@example.com` | `HeritageAdmin_1` | Dashboard and store management |

A newly imported database does **not** automatically create these accounts. To create them on another computer:

1. Open the website and select **Sign in → Create an account**.

2. Register a member account. Register a separate account for the administrator using valid details and a password that meets the rules shown on the form.

3. In phpMyAdmin, select `sarawak_heritage_market`, open the **SQL** tab, and run the following after replacing the example email with the email of the account you registered:

   ```
   UPDATE accounts SET role = 'admin' WHERE email = 'your-admin@example.test';
   ```

4. Sign in with the administrator account. Select **Admin** in the navigation to open the dashboard.

### Online demo accounts

The project owner has created separate online Member and Administrator demo accounts. Their email addresses are `member.demo@example.com` and `admin.demo@example.com`. Share their passwords privately with the assessment team; do not add online passwords, hosting credentials, or database credentials to this repository. Confirm both accounts can sign in and that the administrator can open the dashboard. These online accounts are separate from the local accounts above.

For registration testing, use a new email. A second member account can help demonstrate two simultaneous shoppers. Addresses ending in `.test` are examples and cannot receive real emails.

## Try the main functions

1. Open **Shop**, search for a craft, and try the category, price and sort filters. Notice the `Sold Out` / `Only X left` stock badges on low or zero-stock items.

2. Add an item to the cart. Sign in as Member 1 when ready to check out. (Entering a wrong password 3 times locks login for 60 seconds with a live countdown.)

3. Choose a simulated successful or failed payment. Open **Orders** to view the order progress bar and receipt, and try the **Print receipt** button.

4. Open **Account** and expand **Change password** to update your password.

5. Sign out, then sign in as Admin. Open **Admin** and use its section links to view the dashboard, orders, categories, products, members (with order counts), transactions and audit log.

6. In **Products**, expand an item to edit its information or upload an image. Changes to price, stock and order status are recorded in the audit log.

Successful simulated payment reduces stock. A failed simulated payment creates a failed order without reducing stock. No real payment is taken.

## Receipt email

Receipt delivery is attempted after a successful order is committed. The local test transport supports a test SMTP service on `localhost`. The example settings are in `config.example.php`; local mail overrides can also be placed in `mail.local.php`. The existing `tests/test-smtp.js` is a temporary local SMTP test sink used by the test suite. It does not send real email and clears when stopped.

Real email delivery requires a suitable mail transport and separate verification. The sample `.test` accounts cannot receive real mail. Mail delivery failure is recorded separately and does not undo a completed order.

**Online status:** Receipt email delivery on InfinityFree has not yet been configured and verified. A receipt displayed on the website does not prove an email was delivered. The current SMTP implementation in `mail.php` accepts only localhost for its test transport; a suitable external mail integration and an actual delivery test are needed for the hosted site. Until then, do not report online email delivery as passed.

## Business rules

1. A product name must be unique within its category.

2. Only available products can be purchased.

3. The server checks the current price and available stock at checkout.

4. An order can only move through allowed status transitions.

5. Order items keep their price at the time of purchase.

6. Login is rate-limited to 3 consecutive failed attempts, triggering a 60-second lockout.

7. Changing a password verifies the current password, checks strength rules, prevents reusing the old password, and regenerates the session ID.

Two additional lecturer-assigned rules are **pending** until their wording is provided. Add checkout rules in `src/actions/checkout.php`, product rules in `src/actions/admin_product.php`, or status rules in `src/actions/admin_order.php`, as appropriate, and update the tests.

## Testing

* `tests/ASSESSMENT-RESULTS.md` contains 15 recorded checks run on 15 December 2026 against a separate test database and application copy.

* `tests/ASSESSMENT-RESULTS-20261208.md` records an earlier version.

* Read `tests/README.md` before rerunning the scripts. They use machine-specific paths and modify test data, so configure a separate disposable database and application copy.

The recorded results describe the version tested on those dates. Recheck affected functions after later changes and record actual results. In particular, repeat the complete checkout and email tests in the environment used for assessment.

### Optional demo data

`database/demo_seed.sql` creates synthetic members, orders, order items, payments and unsent notification records for dashboard demonstrations. Its synthetic member accounts cannot be used to sign in. It does not send emails, create audit logs, change product stock or overwrite existing accounts. Demo sales are included in dashboard totals and must be identified as simulated data, not as test evidence. Back up the database first and use a dedicated demonstration database; read the script before importing it. Its reserved demo-account check prevents a repeat import when those accounts already exist.

## How a product search works

1. The visitor enters a search or filter in `views/pages/shop.php`.

2. `public/assets/js/catalogue.js` sends a `fetch()` request to `public/index.php?page=api`.

3. `src/request.php` calls `catalogue()` in `src/queries/catalogue.php`.

4. PDO runs SQL with bound filter values and a JOIN between products and categories.

5. PHP returns JSON, and JavaScript updates the product cards and pagination without reloading the page.

## Images, credits and AI assistance

* The Sarawak Heritage Market logo was supplied by the project owner.

* The hero and sample product images were created with OpenAI image generation. They are illustrative images for the mock shop.

* Chart.js 4.4.7 is supplied by jsDelivr and uses the MIT licence.

* ChatGPT and OpenAI image generation assisted with application code, image creation, documentation and testing. Check the actual test records for what was run.

* Team members should add their own contribution details and signatures to the assessment report.

## Deployment and GitHub

The public demonstration is hosted on InfinityFree at the link above. Website browsing and filters have been reported working; recheck the deployed version, accounts, checkout, admin functions and responsive layouts before assessment. Real email delivery is still pending. The assessment requires the system to remain accessible until at least 31 January 2027.

The InfinityFree installation uses `htdocs/sarawak-heritage-market/public/` as the public entry path, with the rest of the application under `htdocs/sarawak-heritage-market/`. Because application files are within `htdocs`, restrict direct access to `src`, `views` and configuration files using server rules, and verify those rules after deployment. Prefer keeping application and configuration files outside the public web root when the hosting environment supports it. The online database hostname and credentials must be configured separately from WampServer; do not publish them.

Changes pushed to GitHub do not automatically update this InfinityFree installation. Upload changed files to their corresponding paths on the host and verify the website after deployment. Back up the database before importing SQL or making schema changes.

Commit project code, database setup scripts and required images. `config.local.php`, `mail.local.php` and uploaded avatar images are ignored by Git. Keep real database passwords and mail credentials out of the repository. The demo credentials above are only for the local assessment accounts.
