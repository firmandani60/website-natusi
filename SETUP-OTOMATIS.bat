@echo off
title Setup Otomatis - Website & Admin Panel CV Natusi (Laravel)
echo ============================================================
echo   SETUP OTOMATIS WEBSITE + ADMIN PANEL CV NATUSI (LARAVEL)
echo ============================================================
echo.

cd /d "%~dp0"

if not exist "vendor\autoload.php" (
    echo [1/4] Menginstal dependensi Laravel ^(folder vendor^)...
    call composer install --no-interaction
    if %errorlevel% neq 0 (
        echo [ERROR] composer install gagal. Jalankan dari Terminal Laragon.
        pause
        exit /b 1
    )
) else (
    echo [1/4] Folder vendor sudah tersedia, melewati composer install...
)

echo.
echo [2/4] Memastikan file .env dan database SQLite tersedia...
if not exist ".env" copy ".env.example" ".env"
if not exist "database\database.sqlite" type nul > "database\database.sqlite"

echo.
echo [3/4] Membersihkan cache & membuat symlink storage...
call php artisan optimize:clear
call php artisan storage:link

echo.
echo [4/4] Menjalankan server lokal...
echo ============================================================
echo   WEBSITE PUBLIK : http://127.0.0.1:8000
echo   LOGIN ADMIN    : http://127.0.0.1:8000/admin/login
echo   Email Admin    : arif@natusi.co.id
echo   Password Admin : password123
echo ============================================================
echo   Catatan: Jalankan "php artisan migrate:fresh --seed" jika
echo   ingin mereset ulang seluruh data ke bawaan awal.
echo ============================================================
call php artisan serve
pause
