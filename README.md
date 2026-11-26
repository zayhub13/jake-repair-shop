# Jake's Cellphone Repair Shop

PHP/MySQL repair shop and service tracking application.

## Requirements

- PHP 8.0 or newer
- MySQL 8 or MariaDB
- Apache with mod_rewrite optional
- PHP extensions: PDO MySQL and Fileinfo

## Installation

1. Copy the project contents to the web server document root.
2. Create a MySQL database and import `cellphone_repair.sql`.
3. Create a least-privileged database account for the application.
4. Configure environment variables from `.env.example`.
5. Set `REPAIR_SHOP_PUBLIC_URL` to the public HTTPS origin.
6. Set `REPAIR_SHOP_ENV=production`.
7. Run `setup.php` once from the CLI with `REPAIR_SHOP_INITIAL_ADMIN_PASSWORD`.
8. Sign in and change the initial administrator password.

Do not use MySQL `root` credentials or a blank database password in production.

## Production

- Serve the application only over HTTPS.
- Keep `.env` outside public web storage or ensure it is not served.
- Configure the database, application secret, and public URL in server environment variables.
- Configure PHP mail delivery before enabling password reset emails.
- Back up MySQL before applying schema or application updates.
- Uploaded customer images remain excluded from Git; they are stored in `uploads/`.