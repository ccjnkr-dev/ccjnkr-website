# CCJNKR IT Solutions

A PHP corporate website with a private administration area, backed by MySQL or XAMPP's MariaDB. The public pages use custom CSS, JavaScript, and shared PHP headers and footers.

## Set up in XAMPP

1. Start **MySQL** in the XAMPP Control Panel.
2. Copy `config.example.php` to `config.local.php`. Set the database connection and any public contact information you are ready to publish. The default local connection is `127.0.0.1:3306`, database `ccjnkr`, and the default XAMPP root login. Use a dedicated database account for a hosted installation.
3. Run the following in an XAMPP Shell or Command Prompt from the project directory. Substitute your own administrator email. The script creates missing tables, installs the sample catalog once, and prompts for your password.

   ```bat
   C:\xampp\php\php.exe scripts\setup.php your-admin@example.com
   ```

   The password prompt is visible as you type. For an automated setup, pass the password through the `CCJNKR_ADMIN_PASSWORD` environment variable. Rerun with the same email to reset that account's password. For a database user without database-creation rights, create the empty database separately before running setup.

4. Serve only this project's `public` directory. For this workspace, add the following to the XAMPP Apache configuration and restart Apache.

   ```apache
   Alias /ccjnkr "C:/xampp/htdocs/ccjnkr/public"
   <Directory "C:/xampp/htdocs/ccjnkr/public">
       Options -Indexes
       AllowOverride None
       Require all granted
       DirectoryIndex index.php
   </Directory>
   ```

   Open [the site](http://localhost/ccjnkr/) or [administration](http://localhost/ccjnkr/admin.php). For a PHP development server with MySQL running in XAMPP, use:

   ```bat
   C:\xampp\php\php.exe -S 127.0.0.1:8081 -t public
   ```

## Inquiry notifications

Set `notification_to` to the company administrator’s email and `notification_from` to an address authorized by the mail provider. Configure a working mail transport for PHP and restart Apache. [Apache Friends XAMPP email configuration](https://www.apachefriends.org/faq_windows.html)

An inquiry is saved before email is attempted. The admin detail screen shows notification status and can retry an unconfigured or failed send. **Sent** means the configured mail transport accepted the notification. An optional Facebook profile link is visible in the admin inquiry details. Previously submitted company names, budgets, and attachments remain available to administrators.

Run `C:\xampp\php\php.exe scripts\setup.php` without an email argument to add the optional Facebook field to an existing database. In `php.ini`, enable `pdo_mysql` and `mbstring` and restart Apache if you changed the settings. Serve a public installation over HTTPS.

## Site content and version control

- Set the public email, phone, Facebook URL, and service area in `config.local.php`. Blank values display as “To be announced.”
- In **Portfolio**, use **Completed Projects** for work you have delivered and **Sample Projects** for concepts you can build. Each entry can be edited, featured, published, or moved by changing its **Project Type**. An optional HTTPS link appears as **Visit Website** for completed work or **View Demo** for a sample.
- To add the storefront and scheduling samples to an existing database, run `C:\xampp\php\php.exe scripts\setup.php` from the project directory without an email argument. Setup adds the two samples once and retains existing portfolio entries and admin accounts. It also updates any service descriptions and sample project text that still match the original catalog.
- Use **Services** in administration to edit the two public service descriptions. Shared navigation and footer files are in `app/partials`, and individual pages are in `app/pages`.
- Keep `config.local.php` and credentials outside Git. A repository can be connected to GitHub once you have selected your own repository and access settings.

## Deploy to Vercel

The root `Dockerfile` packages PHP 8.3 and Apache with `public/` as the document root. `vercel.json` selects Vercel's Container Runtime, currently in beta. This uses the original PHP pages, query-string routes and MySQL-backed administration. Enable Fluid compute with Active CPU pricing in the Vercel project. See the [Vercel Container Runtime guide](https://vercel.com/docs/functions/runtimes/container).

1. Create or choose a hosted MySQL or MariaDB database that accepts connections from the Vercel deployment. The InfinityFree database used by `config.local.php` may only allow connections from its own hosting network. Import an existing database export into the new database if you want to migrate its portfolio, inquiries and administrator accounts.
2. In the Vercel project settings, add the following environment variables. Use Secret variables for credentials. Set the corresponding variables in your local shell temporarily to prepare the hosted database with the setup script.

   | Variable | Value |
   |---|---|
   | `CCJNKR_DB_HOST` | Database hostname |
   | `CCJNKR_DB_PORT` | Database port, usually `3306` |
   | `CCJNKR_DB_NAME` | Database name |
   | `CCJNKR_DB_USER` | Database username |
   | `CCJNKR_DB_PASSWORD` | Database password |
   | `CCJNKR_DB_SSL_CA` | Optional CA file path, such as `/etc/ssl/certs/ca-certificates.crt` |
   | `CCJNKR_DB_SSL_CA_PEM` | Optional provider CA certificate in PEM format, when the provider uses a private CA |
   | `CCJNKR_NOTIFICATION_TO` | Administrator email for inquiry notifications |
   | `CCJNKR_NOTIFICATION_FROM` | Verified sender email |
   | `CCJNKR_RESEND_API_KEY` | Optional Resend API key for sending notification emails |

   The image defaults to database-backed sessions, secure cookies, the trusted Vercel client-IP header, and Resend for notifications. The HTTPS mail transport is optional. Inquiries still save to MySQL without a Resend key. See [Resend email setup](https://resend.com/docs/api-reference/emails/send-email).

3. Initialize or upgrade the database from a local PHP installation with access to the hosted database. Supply an admin email only when creating an account or intentionally resetting its password. For an existing database, omit the email. The setup script also creates the `web_sessions` table for persistent login and inquiry sessions across container instances.

   ```bash
   php scripts/setup.php your-admin@example.com
   ```

4. Import the repository into Vercel. Set the root to this project directory and the framework preset to **Container**. Leave the Dockerfile as the build entry point and the listener on port `80`. Deploy and open the site and `/admin.php` to verify the database-backed quote form and administration.

To check the container locally, build it from the repository root and pass database variables at runtime using an environment file stored outside version control. For a direct local HTTP test, disable the HTTPS-cookie requirement and Vercel proxy trust (production on Vercel keeps both enabled).

```bash
docker build -t ccjnkr-local .
docker run --rm -it --env-file .env.local ccjnkr-local php scripts/setup.php your-admin@example.com
docker run --rm -p 8080:80 --env-file .env.local -e CCJNKR_FORCE_HTTPS=0 -e CCJNKR_TRUST_VERCEL_PROXY=0 ccjnkr-local
```

A database running on the host computer may be reachable from Docker Desktop at `host.docker.internal`. `config.local.php`, environment files and original design inputs are excluded from deployment. The optimized files used by the site live in `public/assets/` and the original design inputs are in `design-sources/`.
