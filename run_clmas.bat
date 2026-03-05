@echo off
setlocal

cd /d "%~dp0"

where php >nul 2>&1
if errorlevel 1 (
  echo PHP is not installed or not on PATH.
  echo Install PHP 8 or higher and try again.
  pause
  exit /b 1
)

start "" "http://localhost:8000/"
php -S localhost:8000
