@echo off
title Alumni Portal UBHINUS
cd /d "%~dp0"
where php >nul 2>nul
if errorlevel 1 (
  echo PHP belum terdeteksi. Pasang Laragon atau XAMPP ^(PHP 8.2 atau lebih baru^), lalu tambahkan php ke PATH.
  pause
  exit /b 1
)
echo Menyiapkan database ...
php artisan migrate --force
echo.
echo Server berjalan di http://127.0.0.1:8000  ^(tutup jendela ini untuk menghentikan^)
start "" cmd /c "timeout /t 3 >nul & start http://127.0.0.1:8000"
php artisan serve --host=127.0.0.1 --port=8000
pause
