==========================================================================
 SUBMISSION QUICK START  (MySQL + XAMPP)  -  read this first
==========================================================================
 Files:   StudentID.zip  = this project (source code)
          StudentID.sql  = MySQL script (database structure + data)
          (same script also inside this ZIP: database/food_quality_db.sql)

 1. Install XAMPP, open the Control Panel and START both Apache and MySQL.
 2. Copy the folder  Food_Quality_Check_System  into  C:\xampp\htdocs\
 3. For a fresh install only: this SQL script drops and recreates its tables.
    Skip this import if the database already contains data you need to keep.
    Open  http://localhost/phpmyadmin  >  Import  >  Choose file  >
    database/food_quality_db.sql  >  Go.   (creates database food_quality_db
    with tables products and inspections and the sample data)
 4. Open  http://localhost/Food_Quality_Check_System/
 5. Database login used by the project (includes/config.php): host localhost,
    database food_quality_db, user root, empty password (XAMPP defaults).
    No MySQL available?  In includes/config.php change 'mysql' back to
    'sqlite' - the app then runs with a built-in file database, no setup.
 Login: none (the system has no user login).  REST API: /api/products and
 /api/inspections (see section 8).
==========================================================================

==========================================================================
 FOOD QUALITY CHECK SYSTEM  -  Complete Project (Web App + Open Data API)
 Rangsit University International College
==========================================================================

CONTENTS
  1. What is this project?
  2. Features
  3. Technology and requirements
  4. Folder structure
  5. HOW TO RUN  (pick ONE)
       A. XAMPP (Windows / Mac)                - easiest
       B. VS Code terminal, no Apache needed   - php -S
       C. Docker
  6. HOW TO DEPLOY / HOST ONLINE
       D. Shared hosting (cPanel)              - most common
       E. Ubuntu VPS (Apache)
  7. Configuration
  8. REST API (open data)
  9. Security notes
 10. Testing checklist
 11. Troubleshooting
 12. Submission note

--------------------------------------------------------------------------
1. WHAT IS THIS PROJECT?
--------------------------------------------------------------------------
The Food Quality Check System is a web-based information management system
that records basic quality inspection results for food products.

  Business Process 1 - Food Product Management
     Create, view, edit, search and delete food products
     (name, category, batch/reference number, description).

  Business Process 2 - Quality Inspection Recording
     Inspect a product and score Appearance, Color, Smell and Packaging
     from 1 to 5, with a date and an optional note.

  Business Process 3 - Quality Result and Summary
     The system calculates the average score and gives a result:
         average >= 3  ->  Pass          average < 3  ->  Fail
     Users filter inspection records by result and date and see the
     number of passed and failed inspections and the pass rate.

It also publishes the data as OPEN DATA through two read-only JSON REST API
endpoints (products and inspections).

--------------------------------------------------------------------------
2. FEATURES
--------------------------------------------------------------------------
 * Full CRUD for products and for inspections (create, read, update, delete)
 * Search products by name, category or batch number
 * Automatic average + Pass/Fail calculation (done on the server)
 * Inspection records with filters: product, result, date range
 * Summary page: totals, passed, failed, pass rate, recent inspections
 * Export the (filtered) inspection records to CSV (opens in Excel)
 * Delete confirmation dialog; deleting a product removes its inspections
 * Server-side validation with clear error messages (scores must be 1-5)
 * REST API (GET /api/products, GET /api/inspections) + documentation page
 * Security: prepared statements (no SQL injection), output escaping (no XSS),
   CSRF tokens on every form, private folders blocked, no stack traces shown
 * Works with SQLite (zero setup, default) or MySQL (hosting / XAMPP)
 * Demo data is created automatically on first run (can be switched off)

--------------------------------------------------------------------------
3. TECHNOLOGY AND REQUIREMENTS
--------------------------------------------------------------------------
 * PHP 7.4 or newer (PHP 8.x recommended) with PDO.
     - SQLite mode needs the pdo_sqlite extension (enabled by default in
       XAMPP, Docker and almost all hosts).
     - MySQL mode needs pdo_mysql and MySQL 5.7+/8 or MariaDB 10.3+.
 * Apache (XAMPP, cPanel, VPS) or the PHP built-in server or Docker.
 * NO Composer, NO npm, NO build step. Upload and run.

--------------------------------------------------------------------------
4. FOLDER STRUCTURE
--------------------------------------------------------------------------
 index.php                 Summary page (BP3)
 products.php              Product list + search (BP1)
 product_form.php          Add / Edit product (BP1)
 product_view.php          Product details (BP1)
 product_delete.php        Delete product (BP1)
 inspection_form.php       New / Edit inspection (BP2)
 inspection_result.php     Saved inspection + result (BP2)
 inspections.php           Records, filters, CSV export (BP3)
 inspection_view.php       Inspection details (BP3)
 inspection_delete.php     Delete inspection
 api-docs.php              API documentation page
 api/products.php          REST endpoint 1  (GET /api/products)
 api/inspections.php       REST endpoint 2  (GET /api/inspections)
 health.php                Health check (GET /health.php)
 includes/                 config.php, db.php, web.php, api.php, header/footer
 assets/css/style.css      Styles
 storage/                  SQLite database file is created here
 database/food_quality_db.sql MySQL import (drops and recreates its tables)
 .htaccess, router.php     Apache rules / built-in-server router
 Dockerfile, docker-compose.yml   Docker deployment

--------------------------------------------------------------------------
5. HOW TO RUN ON YOUR COMPUTER
--------------------------------------------------------------------------

=== A. XAMPP (easiest) ===
 1. Install XAMPP from https://www.apachefriends.org (PHP 7.4+ / 8.x).
 2. Open the XAMPP Control Panel and click START next to Apache
    and MySQL. MySQL is the configured default.
 3. Unzip the project and copy the folder  Food_Quality_Check_System  into
        Windows: C:\xampp\htdocs\
        Mac:     /Applications/XAMPP/htdocs/
 4. Open  http://localhost/Food_Quality_Check_System/
 5. Done. The database and tables are created automatically in MySQL and
    5 demo products + 5 demo inspections are added on first run.

    XAMPP defaults usually use host localhost, user root, and an empty
    password. If your MySQL account differs, configure DB_HOST, DB_NAME,
    DB_USER and DB_PASS in includes/config.php or the environment.
    To use SQLite instead, change the DB_DRIVER default in includes/config.php
    from 'mysql' to 'sqlite'.

=== B. VS Code terminal (no Apache needed) ===
 1. Install PHP 8.x  (Windows: XAMPP's php folder, e.g. C:\xampp\php, added
    to PATH;  Mac: brew install php;  Ubuntu: sudo apt install php php-sqlite3).
 2. Unzip the project, then in VS Code:  File > Open Folder > the project.
 3. Open the terminal (Ctrl + `) and check:   php -v
 4. Start the server:
        php -S 127.0.0.1:8000 router.php
 5. Open  http://127.0.0.1:8000
    Stop with Ctrl + C.
    (Using router.php gives the pretty URLs /api/products and
     /api/inspections and blocks the private folders.)

=== C. Docker ===
 Needs Docker Desktop. In the project folder:

   Option 1 - with MySQL (production-like):
        docker compose up -d --build
        open  http://localhost:8080
        (change the passwords in docker-compose.yml first for real use)
        stop:  docker compose down

   Option 2 - single container with SQLite:
        docker build -t fqcs .
        docker run -d -p 8080:80 -e DB_DRIVER=sqlite -v fqcs_data:/var/www/html/storage fqcs
        open  http://localhost:8080

--------------------------------------------------------------------------
6. HOW TO DEPLOY / HOST ONLINE
--------------------------------------------------------------------------

=== D. Shared hosting (cPanel / Plesk / any PHP host) ===
 Simplest (SQLite, no database setup):
 1. In cPanel choose  Select PHP Version  and pick PHP 7.4 or newer; make sure
    pdo_sqlite is ticked (it normally is).
 2. Open  File Manager > public_html  (or the folder of your domain /
    subdomain), click Upload and upload the ZIP, then Extract it.
    Move the files so index.php sits directly in public_html
    (or keep the subfolder - then the site is at yourdomain.com/foldername/).
 3. Make sure the  storage  folder is writable (permission 755, or 775 /
    chmod 777 only if the host requires it).
 4. Visit your domain. The database is created on the first visit.
 5. For a real system that should START EMPTY: before the first visit open
    includes/config.php and set SEED_SAMPLE_DATA default to 'false'.

 With MySQL (recommended for production hosts):
 1. cPanel > MySQL Databases: create a database, create a user, and ADD the
    user to the database with ALL PRIVILEGES. Write down the three names
    (cPanel prefixes them, e.g. myacct_fqcs, myacct_fqcsuser).
 2. Edit includes/config.php:
        DB_DRIVER  -> 'mysql'
        DB_HOST    -> 'localhost'
        DB_NAME    -> 'myacct_fqcs'
        DB_USER    -> 'myacct_fqcsuser'
        DB_PASS    -> 'your password'
 3. Visit your domain - tables are created automatically.
    (Alternative: phpMyAdmin > select the database > Import >
     database/food_quality_db.sql)
 4. Turn on HTTPS (cPanel > SSL/TLS Status > Run AutoSSL / Let's Encrypt).

 Pretty API URLs (/api/products) need mod_rewrite + .htaccess, which almost
 every Apache host supports. If not, use /api/products.php - it always works.

=== E. Ubuntu VPS with Apache ===
        sudo apt update
        sudo apt install apache2 php libapache2-mod-php php-sqlite3 php-mysql
        sudo a2enmod rewrite headers
        sudo mkdir -p /var/www/fqcs && sudo cp -r Food_Quality_Check_System/* /var/www/fqcs/
        sudo chown -R www-data:www-data /var/www/fqcs/storage
 Create /etc/apache2/sites-available/fqcs.conf :
        <VirtualHost *:80>
            ServerName your-domain.com
            DocumentRoot /var/www/fqcs
            <Directory /var/www/fqcs>
                AllowOverride All
                Require all granted
            </Directory>
        </VirtualHost>
        sudo a2ensite fqcs && sudo systemctl reload apache2
        sudo apt install certbot python3-certbot-apache && sudo certbot --apache
 (Nginx users: route /api/products and /api/inspections to the .php files and
  deny access to /includes, /storage and /database.)

--------------------------------------------------------------------------
7. CONFIGURATION  (includes/config.php or environment variables)
--------------------------------------------------------------------------
  APP_DEBUG         false (default) hides errors; true shows them (development)
  DB_DRIVER         mysql (default) or sqlite
  SQLITE_PATH       path of the SQLite file (default storage/food_quality.sqlite)
  DB_HOST / DB_PORT / DB_NAME / DB_USER / DB_PASS    MySQL settings
  SEED_SAMPLE_DATA  true (default) adds demo data on first run
  pass_threshold    3 (Pass when average >= 3)

--------------------------------------------------------------------------
8. REST API (OPEN DATA)  -  read-only, no login, JSON
--------------------------------------------------------------------------
 ENDPOINT 1:  GET /api/products          (same as /api/products.php)
    Optional:  q=<text>   category=<name>
    Examples:  /api/products
               /api/products?category=Dairy
               /api/products?q=BCH-2026-014
    Returns:   success, count, data[ id, name, category, batch_no,
               description, total_inspections, latest_result,
               latest_average, latest_inspection_date ]

 ENDPOINT 2:  GET /api/inspections       (same as /api/inspections.php)
    Optional:  result=Pass|Fail   from=YYYY-MM-DD   to=YYYY-MM-DD
               product_id=<number>
    Examples:  /api/inspections
               /api/inspections?result=Fail
               /api/inspections?result=Fail&from=2026-11-10&to=2026-11-14
    Returns:   success, filters, summary{total, passed, failed, pass_rate},
               count, data[ id, inspection_date, product{...},
               scores{appearance,color,smell,packaging}, average,
               result, note ]

 Errors: invalid parameters -> HTTP 422 JSON; other methods -> HTTP 405.
 CORS is open, so any website or app can read the data.
 Test with: the browser, Postman, VS Code "REST Client", or
        curl http://127.0.0.1:8000/api/products        (Mac/Linux)
        curl.exe http://127.0.0.1:8000/api/products    (Windows PowerShell)
 Health check:  /health.php  ->  {"status":"ok","driver":"sqlite"}
 The page "Open Data API" in the menu documents the API with live links.

--------------------------------------------------------------------------
9. SECURITY NOTES
--------------------------------------------------------------------------
 * SQL injection: every query uses PDO prepared statements.
 * XSS: all output is escaped with htmlspecialchars.
 * CSRF: all create / update / delete forms carry a session token.
 * includes/, storage/ and database/ are blocked by .htaccess; the SQLite
   file cannot be downloaded. Even better, on a VPS keep storage outside the
   web root and set SQLITE_PATH to it.
 * Errors are logged, not displayed, unless APP_DEBUG is true.
 * This system has no user login (as in the assignment). If you publish it
   on the internet and do not want strangers to edit data, protect the
   site with HTTP Basic Auth (cPanel > Directory Privacy) or add a login.
   The REST API is read-only on purpose.
 * Always use HTTPS on a public site and set a strong DB password.

--------------------------------------------------------------------------
10. TESTING CHECKLIST  (about 5 minutes)
--------------------------------------------------------------------------
 [ ] Summary page shows Total 5, Passed 3, Failed 2, Pass Rate 60% (demo data)
 [ ] Products: search "milk"; Add a product; View; Edit; Delete (confirm)
 [ ] Adding a product with a duplicate batch number shows an error
 [ ] New Inspection: pick a product, scores 3,3,3,3 -> average 3.00 = Pass
 [ ] Scores 2,2,3,2 -> average 2.25 = Fail
 [ ] Leaving a score empty shows a validation error
 [ ] Inspections: filter Result = Fail; date range; counts update; Export CSV
 [ ] Inspection details: Edit and Delete work
 [ ] Deleting a product also removes its inspections
 [ ] /api/products and /api/inspections return JSON; ?result=Maybe gives 422

--------------------------------------------------------------------------
11. TROUBLESHOOTING
--------------------------------------------------------------------------
 * Blank page / error 500: set APP_DEBUG to true in includes/config.php and
   reload to see the message (set it back to false afterwards).
 * "Cannot connect to the database" (SQLite): the storage folder is missing or
   not writable, or pdo_sqlite is disabled (XAMPP: php.ini -> remove the ';'
   before extension=pdo_sqlite and extension=sqlite3, restart Apache).
 * "Cannot connect to the database" (MySQL): MySQL not started, or wrong
   DB_HOST / DB_NAME / DB_USER / DB_PASS.
 * /api/products shows 404: mod_rewrite/.htaccess is off -> use
   /api/products.php, or use php -S ... router.php.
 * "Page expired" (419): the session cookie was blocked/expired - reload the
   form page and submit again.
 * Port 80 busy in XAMPP: stop Skype/IIS or change Apache's port to 8080.
 * To reset all data: delete storage/food_quality.sqlite (SQLite) or drop the
   MySQL database, then reload the site.

--------------------------------------------------------------------------
12. SUBMISSION NOTE
--------------------------------------------------------------------------
 Rename the ZIP to your Student ID if the assignment requires it, for
 example  5200050.zip .
==========================================================================
