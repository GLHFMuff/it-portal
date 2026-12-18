# Windows 11 / Windows Server Deployment (`C:\ITPortal`)

This package deploys the IT Operations Portal on a fresh Windows machine **without** requiring Composer, Node.js, or `php artisan serve` at runtime.

## 1. Prepare the Offline Bundle (on your dev machine)

1. Ensure `vendor/` and `public/build/` are up to date:
   ```powershell
   composer install --no-dev --optimize-autoloader
   npm run build
   ```
2. Download and place these 3 portable Windows binaries into `deployment/`:
   - **PHP 8.4 NTS (x64 Zip)** -> extract into `deployment/php/` (keep `deployment/php/php.ini`).
   - **Caddy (Windows amd64)** -> place `caddy.exe` in `deployment/caddy/`.
   - **WinSW (v2.x / v3.x x64)** -> place `winsw.exe` in `deployment/winsw/`.

## 2. Install on the Target Server

1. Copy the entire project folder to the target server.
2. Right-click `deployment\install.bat` -> **Run as administrator**.
3. The script will:
   - Copy files to `C:\ITPortal`
   - Generate `.env` (`APP_ENV=production`, `APP_DEBUG=false`, fresh `APP_KEY`)
   - Initialize SQLite, run migrations & seeders (`admin` / `ChangeMe123!`)
   - Open Windows Firewall port `8080`
   - Register and start `ITPortal-PHP` and `ITPortal-Caddy` Windows Services (auto-start on boot + auto-restart on failure)

## 3. Backup & Restore

- **Backup:** Run `C:\ITPortal\app\deployment\backup.bat` (uses SQLite online backup API + copies private attachments + generates SHA-256).
- **Restore:** Run `restore.bat "C:\ITPortal\backups\YYYYMMDD_HHMMSS"`.
