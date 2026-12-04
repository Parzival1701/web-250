# WEB 250 — asgn13: Bird photographs from an API

This project starts from the completed Assignment 12 tutorial, not a new architecture. Bird and Member CRUD, PDO, Composer, session login, personalized navigation, and role checks remain in place. Only the individual `public/bird.php` page calls the new API. No new database columns or paid service required.

## Setup

1. Place this folder inside `web250` under your MAMP/XAMPP document root. Start Apache and MySQL. Open the project folder in VS Code.
2. Run `composer install` here (not in `public`). Copy `.env.example` to `.env`, or copy your working asgn12 `.env`. Verify the host, port, database and account. Never commit `.env` or passwords.
3. Use your existing compatible birds/members schema. `sql/reference_schema.sql` is a reference; for a new empty test DB select it first in phpMyAdmin, import the schema, and optionally `sql/demo_birds.sql` once. Do not import sample rows into your course database without checking for duplicates.
4. Ensure Apache PHP has `curl`, `pdo_mysql`, and `json` available. `private/photo_cache/` must exist and be writable by PHP (not world-writable). The archive includes `.gitignore` so Git preserves the directory.
5. With your normal port 55000, browse to `http://localhost:55000/web250/asgn13/public/index.php` (replace asgn13 with the folder name, adjust port/path). Sign in with your existing test accounts; session name is now `WEB250_ASGN13`. For a new test DB, register a normal member and separate admin, then promote only the intended account using phpMyAdmin (see schema comments).
6. Follow the assignment tutorial. If a webhost cannot run Composer, install dependencies locally with the host-compatible PHP version and transfer `vendor/` privately. Configure the host's .env separately.

## Safe deployment

Use Apache (MAMP/XAMPP) with private files outside the public document root where possible. With the course's existing `/web250/asgn13/public/` layout, Apache must honor the supplied `.htaccess` restrictions: deny `.env`, `private/` (including cache), and `sql/`; do not use PHP's built-in server with the entire project as its document root. Check denied routes in a browser without exposing real credentials. Never upload sandbox folders, tests, or instructor materials. Keep real `.env`, `vendor/`, and cache contents out of Git. The production webhost needs outbound HTTPS, a working CA certificate bundle, and the PHP cURL extension. Never disable TLS verification.

## API design

One GET to iNaturalist for a scientific name on a detail page, small result limit, exact taxon match, only CC0 or CC BY photos from the documented open-data domain. Credit and original photo/license link appear beside the image. The app stores only photo metadata in a private file cache (24 hours for a hit, 15 minutes for no suitable result, 1 minute for network failure). A shared lock and one-second gate limit requests per installation. No bulk lookup, no API call from the bird list or navigation. The browser retrieves the selected image separately. If missing or unavailable, normal bird details and permissions remain intact. A photo may later be removed; alt text and the source link remain available, and the metadata expires.

## Student README questions (answer before submitting)

1. Why use scientific names and `http_build_query()` instead of concatenating raw input?
-`http_build_query()` creates a valid string with no spaces. It adds special characters to create a working url made of the array of parameters. The scientific names are used to keep the results specific. 
2. What does `json_decode($body, true)` do, and why is `results` a nested array?
-`json_decode($body, true)` takes the JSON string and makes it into usable data in php. I have no idea why results is a nested array. The code is too advanced for me. results is a nested array because each observation wil contain its own in formation. 
3. Why check the photo license rather than the observation license?
the photo license is more specific than checking the observation license. the photo is a part of the observation. 
4. Why use a separate API service and a cache? What is the difference between `api` and `cache` on screen?
cache is previously retrieved information and using it saves the server from repeated requests of the same data. api is the initial request for the data from the site. The api is used to get data when it is not on the database already. I guess? im not really sure. this assignment was not clear. 
5. What happens when the external service fails? How did you test that without breaking login or CRUD?
if it fails then there are messages that display in its place. it still requests the remaining information from the database. 

## Test notes

Record two bird scientific names tested, results/attribution, cache refresh result, fallback result, visitor/member/admin tests, and local + deployed URLs. If live requests are blocked on your host, document the error and show your instructor the offline fixture checks and local live attempt.
