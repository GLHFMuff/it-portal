@echo off
setlocal
if "%~1"=="" (
    echo Usage: restore.bat "C:\ITPortal\backups\YYYYMMDD_HHMMSS"
    pause
    exit /b 1
)

set "TARGET=C:\ITPortal"
set "SRC=%~1"

if not exist "%SRC%\database.sqlite" (
    echo [ERROR] Backup database.sqlite not found in %SRC%
    exit /b 1
)

echo Stopping services...
"%TARGET%\winsw\ITPortal-Caddy.exe" stop >nul 2>&1
"%TARGET%\winsw\ITPortal-PHP.exe" stop >nul 2>&1

echo Restoring database and attachments...
copy /Y "%SRC%\database.sqlite" "%TARGET%\app\database\database.sqlite" >nul
if exist "%SRC%\private" (
    robocopy "%SRC%\private" "%TARGET%\app\storage\app\private" /E >nul
)

echo Starting services...
"%TARGET%\winsw\ITPortal-PHP.exe" start
"%TARGET%\winsw\ITPortal-Caddy.exe" start

echo Restore completed from %SRC%
pause
