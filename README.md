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
   Alias /ccjnkr "C:/CCJNKR Website/public"
   <Directory "C:/CCJNKR Website/public">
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

An inquiry is saved before email is attempted. The admin detail screen shows notification status and can retry an unconfigured or failed send. **Sent** means the local mail transport accepted the notification. The inquiry, contact details, and attachment stay in MySQL. Only authenticated administrators can download attachments.

The form accepts PDF, PNG, JPG, and WebP up to 5 MB. In `php.ini`, enable `pdo_mysql`, `fileinfo`, and `mbstring`, set `upload_max_filesize` to at least `5M` and `post_max_size` to at least `8M`, then restart Apache. Set MySQL's packet limit high enough for the attachment and form data, such as `16M`. Serve a public installation over HTTPS.

## Site content and version control

- Set the public email, phone, Facebook URL, and service area in `config.local.php`. Blank values display as “To be announced.”
- In **Portfolio**, use **Completed Projects** for work you have delivered and **Sample Projects** for concepts you can build. Each entry can be edited, featured, published, or moved by changing its **Project Type**. An optional HTTPS link appears as **Visit Website** for completed work or **View Demo** for a sample.
- To add the storefront and scheduling samples to an existing database, run `C:\xampp\php\php.exe scripts\setup.php` from the project directory without an email argument. Setup adds the two samples once and retains existing portfolio entries and admin accounts.
- Use **Services** in administration to edit the two public service descriptions. Shared navigation and footer files are in `app/partials`, and individual pages are in `app/pages`.
- Keep `config.local.php` and credentials outside Git. A repository can be connected to GitHub once you have selected your own repository and access settings.
