@echo off
cd /d "%~dp0"
title TitikTemu - PHP Server
chcp 65001 >nul
setlocal enabledelayedexpansion

:: ============================================================
:: 1. Deteksi PHP
:: ============================================================
where php >nul 2>nul
if %errorlevel% neq 0 (
    if exist "C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe" (
        set "PATH=C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64;%PATH%"
    ) else if exist "C:\xampp\php\php.exe" (
        set "PATH=C:\xampp\php;%PATH%"
    )
)

where php >nul 2>nul
if %errorlevel% neq 0 (
    echo [ERROR] PHP tidak ditemukan.
    echo Pastikan PHP terinstal dan ada di PATH (Laragon/XAMPP).
    pause
    exit /b 1
)

:: ============================================================
:: 2. Deteksi mysqld.exe (Laragon / XAMPP)
:: ============================================================
set "MYSQLD_EXE="

where mysqld >nul 2>nul
if %errorlevel% eq 0 (
    for /f "tokens=* delims=" %%i in ('where mysqld') do set "MYSQLD_EXE=%%i"
)

if not defined MYSQLD_EXE if exist "C:\laragon\bin\mysql\bin\mysqld.exe" set "MYSQLD_EXE=C:\laragon\bin\mysql\bin\mysqld.exe"
if not defined MYSQLD_EXE if exist "C:\xampp\mysql\bin\mysqld.exe" set "MYSQLD_EXE=C:\xampp\mysql\bin\mysqld.exe"
if not defined MYSQLD_EXE for /d %%d in ("C:\laragon\bin\mysql\mariadb\*") do if exist "%%d\bin\mysqld.exe" if not defined MYSQLD_EXE set "MYSQLD_EXE=%%d\bin\mysqld.exe"
if not defined MYSQLD_EXE for /d %%d in ("C:\laragon\bin\mysql\mysql\*") do if exist "%%d\bin\mysqld.exe" if not defined MYSQLD_EXE set "MYSQLD_EXE=%%d\bin\mysqld.exe"

:: ============================================================
:: 3. Nyalakan MySQL jika belum aktif
:: ============================================================
echo ============================================
echo  Memeriksa MySQL di 127.0.0.1:3306
echo ============================================

php -r "new PDO('mysql:host=127.0.0.1;port=3306;charset=utf8mb4', 'root', '');" >nul 2>nul

if %errorlevel% neq 0 (
    echo MySQL belum aktif. Menyalakan MySQL...
    
    if defined MYSQLD_EXE (
        start "" "%MYSQLD_EXE%"
    ) else (
        net start mysql >nul 2>nul
    )
    
    echo Menunggu MySQL siap...
    set /a attempt=0
    :wait_mysql
    php -r "new PDO('mysql:host=127.0.0.1;port=3306;charset=utf8mb4', 'root', '');" >nul 2>nul
    if %errorlevel% neq 0 (
        set /a attempt+=1
        if %attempt% leq 30 (
            timeout /t 2 >nul
            goto wait_mysql
        )
        echo.
        echo [GAGAL] MySQL tidak dapat dihidupkan dalam 60 detik.
        echo Pastikan Laragon atau XAMPP MySQL sudah terinstal dan aktif.
        pause
        exit /b 1
    )
    echo [OK] MySQL siap.
) else (
    echo [OK] MySQL sudah aktif.
)

echo.

:: ============================================================
:: 4. Inisialisasi database (schema + seed data)
:: ============================================================
echo ============================================
echo  Menginisialisasi database titiktemu_db
echo ============================================
php scripts\seed_demo.php
if %errorlevel% neq 0 (
    echo.
    echo [GAGAL] Gagal menginisialisasi database.
    echo Periksa apakah MySQL berjalan dan konfigurasi di config/database.php benar.
    pause
    exit /b 1
)

echo.

:: ============================================================
:: 5. Jalankan PHP Development Server
:: ============================================================
echo ============================================
echo  Starting TitikTemu at http://localhost:8000
echo ============================================
php -S localhost:8000 -t public
pause
