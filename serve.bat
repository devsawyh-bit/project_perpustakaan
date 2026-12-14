@echo off
setlocal EnableExtensions

rem Jalankan server dengan PHP 8.3+. Jika PHP default masih 8.2,
rem skrip ini otomatis memakai PHP 8.3 milik Laragon (bila tersedia).
set "PHP_BIN="
set "PHP_VERSION_ID="

for %%P in (php.exe) do if not defined PHP_BIN set "PHP_BIN=%%~$PATH:P"

if defined PHP_BIN (
    for /f "delims=" %%V in ('"%PHP_BIN%" -r "echo PHP_VERSION_ID;" 2^>nul') do set "PHP_VERSION_ID=%%V"
    if "%PHP_VERSION_ID%" GEQ "80300" goto run
)

if exist "C:\laragon\bin\php\php.exe" (
    set "PHP_BIN=C:\laragon\bin\php\php.exe"
    goto run
)

echo PHP 8.3+ tidak ditemukan. Pasang PHP 8.3 atau sesuaikan PHP_BIN di serve.bat.
exit /b 1

:run
echo Menjalankan server dengan "%PHP_BIN%"...
"%PHP_BIN%" artisan serve %*
