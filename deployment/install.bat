@echo off
setlocal enabledelayedexpansion

:: Must run as Administrator
net session >nul 2>&1
if %errorlevel% neq 0 (
    echo [ERROR] Please run install.bat as Administrator.
    pause
    exit /b 1
)

set "TARGET=C:\ITPortal"
set "PORT=8080"
set "SRC=%~dp0.."
set "LOG=%TARGET%\logs\install.log"

echo Creating %TARGET% directories...
mkdir "%TARGET%\app" 2>nul
mkdir "%TARGET%\php" 2>nul
mkdir "%TARGET%\caddy" 2>nul
mkdir "%TARGET%\winsw" 2>nul
mkdir "%TARGET%\logs" 2>nul
mkdir "%TARGET%\backups" 2>nul

echo [%date% %time%] Starting installation > "%LOG%"

echo Copying application files (including vendor and public/build)...
robocopy "%SRC%" "%TARGET%\app" /E /XD ".git" "node_modules" "deployment" "tests" >> "%LOG%"
robocopy "%~dp0php" "%TARGET%\php" /E >> "%LOG%"
robocopy "%~dp0caddy" "%TARGET%\caddy" /E >> "%LOG%"
robocopy "%~dp0winsw" "%TARGET%\winsw" /E >> "%LOG%"

if not exist "%TARGET%\php\php.exe" (
    echo [ERROR] Missing php.exe in %TARGET%\php\. See deployment\README.md.
    exit /b 1
)
if not exist "%TARGET%\caddy\caddy.exe" (
    echo [ERROR] Missing caddy.exe in %TARGET%\caddy\. See deployment\README.md.
    exit /b 1
)
if not exist "%TARGET%\winsw\winsw.exe" (
    echo [ERROR] Missing winsw.exe in %TARGET%\winsw\. See deployment\README.md.
    exit /b 1
)

cd /d "%TARGET%\app"

if not exist ".env" (
    copy ".env.example" ".env" >nul
    powershell -Command "(Get-Content .env) -replace 'APP_ENV=local','APP_ENV=production' -replace 'APP_DEBUG=true','APP_DEBUG=false' -replace 'APP_URL=http://localhost','APP_URL=http://localhost:%PORT%' | Set-Content .env"
    "%TARGET%\php\php.exe" -c "%TARGET%\php\php.ini" artisan key:generate --force >> "%LOG%" 2>&1
)

if not exist "database\database.sqlite" (
    type nul > "database\database.sqlite"
)

echo Running migrations and seeders...
"%TARGET%\php\php.exe" -c "%TARGET%\php\php.ini" artisan migrate --force >> "%LOG%" 2>&1
set "INITIAL_ADMIN_PASSWORD=ChangeMe123!"
"%TARGET%\php\php.exe" -c "%TARGET%\php\php.ini" artisan db:seed --force >> "%LOG%" 2>&1
"%TARGET%\php\php.exe" -c "%TARGET%\php\php.ini" artisan optimize >> "%LOG%" 2>&1

echo Configuring Windows Firewall for port %PORT%...
netsh advfirewall firewall delete rule name="ITPortal HTTP" >nul 2>&1
netsh advfirewall firewall add rule name="ITPortal HTTP" dir=in action=allow protocol=TCP localport=%PORT% >> "%LOG%" 2>&1

echo Installing Windows Services via WinSW...
copy /Y "%TARGET%\winsw\winsw.exe" "%TARGET%\winsw\ITPortal-PHP.exe" >nul
copy /Y "%TARGET%\winsw\winsw.exe" "%TARGET%\winsw\ITPortal-Caddy.exe" >nul

"%TARGET%\winsw\ITPortal-PHP.exe" uninstall >nul 2>&1
"%TARGET%\winsw\ITPortal-Caddy.exe" uninstall >nul 2>&1

"%TARGET%\winsw\ITPortal-PHP.exe" install >> "%LOG%" 2>&1
"%TARGET%\winsw\ITPortal-Caddy.exe" install >> "%LOG%" 2>&1

"%TARGET%\winsw\ITPortal-PHP.exe" start >> "%LOG%" 2>&1
"%TARGET%\winsw\ITPortal-Caddy.exe" start >> "%LOG%" 2>&1

echo.
echo Installation complete!
echo   URL:      http://localhost:%PORT%
echo   Username: admin
echo   Password: ChangeMe123! (Please change immediately after login)
echo   Logs:     %LOG%
pause
