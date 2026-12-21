@echo off
rem Backup database attanwir_db (Laragon). Hasil: folder database\backup
setlocal
set DB=attanwir_db
for /d %%i in (C:\laragon\bin\mysql\*) do set MYSQLBIN=%%i\bin
if not exist "%MYSQLBIN%\mysqldump.exe" (
  echo mysqldump tidak ditemukan. Periksa folder C:\laragon\bin\mysql
  pause
  exit /b 1
)
set OUT=%~dp0backup
if not exist "%OUT%" mkdir "%OUT%"
for /f %%t in ('powershell -NoProfile -Command "Get-Date -Format yyyyMMdd_HHmmss"') do set TS=%%t
"%MYSQLBIN%\mysqldump.exe" -u root --routines --single-transaction %DB% > "%OUT%\%DB%_%TS%.sql"
if errorlevel 1 (
  echo Backup GAGAL. Jika MySQL memakai password, tambahkan -pPASSWORD pada perintah mysqldump.
) else (
  echo Backup berhasil: %OUT%\%DB%_%TS%.sql
)
pause
