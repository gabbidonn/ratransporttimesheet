# R&A Transport Digital Timesheet System (Laravel 11 + Filament v3)

## 1. Quick Start (Local Docker Development)
1. Extract this archive into a folder named `ra-transport-timesheets` and open a terminal inside it.
2. Start the Docker containers:
   ```bash
   docker compose up -d --build
   ```
3. Run the automated bootstrap script inside the `app` container (installs Laravel, Filament v3, DomPDF, copies the R&A Transport code, migrates MySQL, and seeds sample shifts):
   ```bash
   docker compose exec app sh /var/www/setup-local.sh
   ```
4. Open `http://localhost:8080/admin` in your browser:
   - **Manager Login:** `manager@ratransport.co.uk` / `Password123!`
   - **Driver Login:** `david@ratransport.co.uk` / `Password123!`

---

## 2. Packaging & Deploying to Standard LAMP / cPanel Hosting (via SFTP)
1. Inside your Docker container, build production assets and generate `release.zip`:
   ```bash
   docker compose exec app sh /var/www/package-for-cpanel.sh
   ```
2. On your cPanel server via SFTP:
   - Create `/home/<cpanel_user>/timesheet_core/` (one level **above** `public_html`) and extract `release.zip` there.
   - Move all contents of `timesheet_core/public/` into `/home/<cpanel_user>/public_html/` (or your subdomain's document root).
   - Overwrite `public_html/index.php` with `deploy_helpers/public_index.php`.
3. Create your MySQL database and user in cPanel, then copy `.env.production.example` to `/home/<cpanel_user>/timesheet_core/.env` with your production DB credentials and `APP_KEY` (copied from your local `.env`).
4. Upload `deploy_helpers/install.php` to `public_html/install.php`, visit `https://yourdomain.co.uk/install.php?key=RA_INIT_2026` once in your browser, **delete `install.php` immediately**, and log in at `https://yourdomain.co.uk/admin`.
