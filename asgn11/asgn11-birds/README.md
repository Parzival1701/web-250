This application allows visitors to view WNC Birds records. Registered members can log in and create, update, and delete bird records.

- **Visitor:** Can view bird records but cannot create, update, or delete them.
- **Member:** Can register, log in, and create, view, update, and delete bird records.
- **Composer:** Used to install and manage project dependencies, including `vlucas/phpdotenv`, which loads database configuration from environment variables.
- **Environment Variables:** The `.env` file is not stored on GitHub because it contains database credentials that should remain private.
- **Password Security:** Passwords are stored using `password_hash()` and checked during login using `password_verify()`. Plain-text passwords are never stored.
- **Development Branch:** `dev-users-login`

## Running Locally

1. Place the project in MAMP's `htdocs` folder.
2. Set up `private/db_credentials.php` using the example file.
3. Start MAMP and visit:

   `http://localhost:8888/web-250/asgn11-birds/public/index.php`

## Links

- **GitHub:** https://github.com/Parzival1701/web-250
- **Live Site:** https://andrewjonesdev.com/web250/asgn11-birds/public/index.php
