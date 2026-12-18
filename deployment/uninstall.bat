@echo off
net session >nul 2>&1
if %errorlevel% neq 0 (
    echo [ERROR] Please run uninstall.bat as Administrator.
    pause
    exit /b 1
)

set "TARGET=C:\ITPortal"

echo Stopping and removing Windows Services...
"%TARGET%\winsw\ITPortal-Caddy.exe" stop >nul 2>&1
"%TARGET%\winsw\ITPortal-PHP.exe" stop >nul 2>&1
"%TARGET%\winsw\ITPortal-Caddy.exe" uninstall >nul 2>&1
"%TARGET%\winsw\ITPortal-PHP.exe" uninstall >nul 2>&1

netsh advfirewall firewall delete rule name="ITPortal HTTP" >nul 2>&1

echo Services removed. Application files in %TARGET% were preserved.
pause
