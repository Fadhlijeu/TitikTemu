@echo off
cd /d "%~dp0"
title TitikTemu - PHP Server
chcp 65001 >nul
setlocal EnableExtensions EnableDelayedExpansion

set "LOG_FILE=%~dp0start.log"
>> "%LOG_FILE%" 2>&1 echo ============================================
>> "%LOG_FILE%" 2>&1 echo [%date% %time%] Memulai start.bat
>> "%LOG_FILE%" 2>&1 echo ============================================

echo [1/5] Memeriksa PHP...
>> "%LOG_FILE%" 2>&1 echo [1/5] Memeriksa PHP...

REM ============================================================
REM 1. Deteksi PHP
REM ============================================================
set "PHP_EXE="
for /f "delims=" %%i in ('where php 2^>nul') do (
    if not defined PHP_EXE set "PHP_EXE=%%i"
)
if defined PHP_EXE goto php_found

echo [INFO] PHP belum ada di PATH sesi ini. Mencari di lokasi terinstal...
>> "%LOG_FILE%" 2>&1 echo [INFO] PHP belum ada di PATH sesi ini. Mencari di lokasi terinstal...

if exist "%LOCALAPPDATA%\Programs\PHP\current\php.exe" call :set_php "%LOCALAPPDATA%\Programs\PHP\current"
if not defined PHP_EXE if exist "C:\php\php.exe" call :set_php "C:\php"
if not defined PHP_EXE if exist "D:\php\php.exe" call :set_php "D:\php"
if not defined PHP_EXE (
    for /d %%d in ("C:\laragon\bin\php\*" "D:\laragon\bin\php\*") do (
        if exist "%%~d\php.exe" if not defined PHP_EXE call :set_php "%%~d"
    )
)
if not defined PHP_EXE if exist "C:\xampp\php\php.exe" call :set_php "C:\xampp\php"
if not defined PHP_EXE if exist "D:\xampp\php\php.exe" call :set_php "D:\xampp\php"

if not defined PHP_EXE goto php_missing

:php_found
set "PHP_VER="
for /f "tokens=1,2" %%a in ('call "%PHP_EXE%" -v 2^>nul') do (
    if "%%a"=="PHP" if not defined PHP_VER set "PHP_VER=%%b"
)
if not defined PHP_VER set "PHP_VER=unknown"
echo [OK] PHP !PHP_VER! tersedia ^(!PHP_EXE!^)
>> "%LOG_FILE%" 2>&1 echo [OK] PHP !PHP_VER! tersedia (!PHP_EXE!)

"%PHP_EXE%" -r "exit(extension_loaded('pdo_mysql') ? 0 : 1);" >nul 2>nul
if errorlevel 1 goto pdo_mysql_missing

echo [2/5] Memeriksa MySQL...
>> "%LOG_FILE%" 2>&1 echo [2/5] Memeriksa MySQL...

REM ============================================================
REM 2. Deteksi mysqld.exe (Laragon / XAMPP)
REM ============================================================
set "MYSQLD_EXE="
for /f "delims=" %%i in ('where mysqld 2^>nul') do (
    if not defined MYSQLD_EXE set "MYSQLD_EXE=%%i"
)
if not defined MYSQLD_EXE if exist "C:\laragon\bin\mysql\bin\mysqld.exe" set "MYSQLD_EXE=C:\laragon\bin\mysql\bin\mysqld.exe"
if not defined MYSQLD_EXE if exist "C:\xampp\mysql\bin\mysqld.exe" set "MYSQLD_EXE=C:\xampp\mysql\bin\mysqld.exe"
if not defined MYSQLD_EXE (
    for /d %%d in ("C:\laragon\bin\mysql\mariadb\*" "C:\laragon\bin\mysql\mysql\*" "D:\laragon\bin\mysql\mysql\*") do (
        if exist "%%~d\bin\mysqld.exe" if not defined MYSQLD_EXE set "MYSQLD_EXE=%%~d\bin\mysqld.exe"
    )
)

REM ============================================================
REM 3. Nyalakan MySQL jika belum aktif
REM ============================================================
echo ============================================
echo  [3/5] Memeriksa MySQL di 127.0.0.1:3306
echo ============================================

"%PHP_EXE%" -r "new PDO('mysql:host=127.0.0.1;port=3306;charset=utf8mb4', 'root', '');" >nul 2>nul
if not errorlevel 1 goto mysql_already_active

echo MySQL belum aktif. Menyalakan MySQL...
>> "%LOG_FILE%" 2>&1 echo MySQL belum aktif. Menyalakan MySQL...

if defined MYSQLD_EXE (
    start "" "!MYSQLD_EXE!"
) else (
    net start mysql >nul 2>nul
)

echo Menunggu MySQL siap...
>> "%LOG_FILE%" 2>&1 echo Menunggu MySQL siap...
set /a attempt=0

:wait_mysql
"%PHP_EXE%" -r "new PDO('mysql:host=127.0.0.1;port=3306;charset=utf8mb4', 'root', '');" >nul 2>nul
if not errorlevel 1 goto mysql_ready
set /a attempt+=1
if !attempt! gtr 30 goto mysql_failed
timeout /t 2 >nul
goto wait_mysql

:mysql_failed
echo.
echo [GAGAL] MySQL tidak dapat dihidupkan dalam 60 detik.
echo Pastikan Laragon atau XAMPP MySQL sudah terinstal dan aktif.
echo.
>> "%LOG_FILE%" 2>&1 echo [GAGAL] MySQL tidak dapat dihidupkan dalam 60 detik.
pause
exit /b 1

:mysql_ready
echo [OK] MySQL siap.
>> "%LOG_FILE%" 2>&1 echo [OK] MySQL siap.
goto after_mysql

:mysql_already_active
echo [OK] MySQL sudah aktif.
>> "%LOG_FILE%" 2>&1 echo [OK] MySQL sudah aktif.

:after_mysql
echo.

REM ============================================================
REM 4. Inisialisasi database (schema + seed data)
REM ============================================================
echo ============================================
echo  [4/5] Menginisialisasi database titiktemu_db
echo ============================================
"%PHP_EXE%" scripts\seed_demo.php
if errorlevel 1 (
    echo.
    echo [GAGAL] Gagal menginisialisasi database.
    echo Periksa apakah MySQL berjalan dan konfigurasi di config/database.php benar.
    echo.
    >> "%LOG_FILE%" 2>&1 echo [GAGAL] Gagal menginisialisasi database.
    pause
    exit /b 1
)

echo.

REM ============================================================
REM 5. Jalankan PHP Development Server
REM ============================================================
echo ============================================
echo  [5/5] Starting TitikTemu at http://localhost:8000
echo  Tekan Ctrl+C untuk menghentikan server.
echo ============================================
>> "%LOG_FILE%" 2>&1 echo Starting PHP server at http://localhost:8000
"%PHP_EXE%" -S localhost:8000 -t public
if errorlevel 1 (
    echo.
    echo [ERROR] PHP server berhenti dengan kode error !errorlevel!.
    >> "%LOG_FILE%" 2>&1 echo [ERROR] PHP server berhenti dengan kode error !errorlevel!.
)
pause
exit /b 0

:php_missing
echo.
echo [ERROR] PHP tidak ditemukan.
echo Pastikan PHP terinstal dan ada di PATH.
echo Lokasi yang telah dicek:
echo   - PATH sistem dan pengguna
echo   - %LOCALAPPDATA%\Programs\PHP\current\php.exe
echo   - C:\php\php.exe dan D:\php\php.exe
echo   - C:\laragon\bin\php\*\php.exe dan D:\laragon\bin\php\*\php.exe
echo   - C:\xampp\php\php.exe dan D:\xampp\php\php.exe
echo.
>> "%LOG_FILE%" 2>&1 echo [ERROR] PHP tidak ditemukan.
pause
exit /b 1

:pdo_mysql_missing
echo.
echo [ERROR] Ekstensi PHP pdo_mysql belum aktif di php.ini.
echo Periksa file konfigurasi dengan menjalankan: "%PHP_EXE%" --ini
echo Pastikan extension=pdo_mysql sudah diaktifkan di php.ini.
echo.
>> "%LOG_FILE%" 2>&1 echo [ERROR] Ekstensi PHP pdo_mysql belum aktif.
pause
exit /b 1

:set_php
set "PHP_EXE=%~1\php.exe"
set "PATH=%~1;%PATH%"
goto :eof
