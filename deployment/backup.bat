@echo off
setlocal
set "TARGET=C:\ITPortal"
for /f "tokens=2 delims==" %%I in ('wmic os get localdatetime /value') do set "dt=%%I"
set "STAMP=%dt:~0,8%_%dt:~8,6%"
set "DEST=%TARGET%\backups\%STAMP%"

mkdir "%DEST%" 2>nul

echo Backing up SQLite database (online-safe)...
"%TARGET%\php\php.exe" -c "%TARGET%\php\php.ini" -r "$src = new SQLite3('%TARGET%\app\database\database.sqlite'); $dst = new SQLite3('%DEST%\database.sqlite'); $src->backup($dst);"

echo Backing up private attachments...
robocopy "%TARGET%\app\storage\app\private" "%DEST%\private" /E >nul

echo Generating SHA-256 checksum...
certutil -hashfile "%DEST%\database.sqlite" SHA256 > "%DEST%\database.sqlite.sha256"

echo Backup completed: %DEST%
pause
