@echo off
cd /d "%~dp0"
title TitikTemu - PHP Server

where php >nul 2>nul
if %errorlevel% neq 0 (
    if exist "C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe" (
        set "PATH=C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64;%PATH%"
    ) else if exist "C:\xampp\php\php.exe" (
        set "PATH=C:\xampp\php;%PATH%"
    )
)

echo Starting TitikTemu at http://localhost:8000 ...
php -S localhost:8000 -t public
pause
