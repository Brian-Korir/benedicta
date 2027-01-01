@echo off
REM Benedicta SMS - local dev server for XAMPP PHP 8.2
set "PATH=C:\xampp\php;C:\xampp\mysql\bin;%PATH%"
cd /d "%~dp0"
echo Starting Benedicta at http://127.0.0.1:8000 ...
php artisan serve --host=127.0.0.1 --port=8000
