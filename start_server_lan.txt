@echo off
title Laravel Presensi LAN (Port 8000)
cd /d C:\project\AbsensiScan\server

echo === IP LAN AKTIF ===
powershell -NoProfile -Command "Get-NetIPAddress -AddressFamily IPv4 | Where-Object {$_.IPAddress -notlike '127.*' -and $_.IPAddress -notlike '169.254.*'} | Format-Table InterfaceAlias, IPAddress -AutoSize"

echo Membuka Rekap Presensi dalam 4 detik...
start "" cmd /c "timeout /t 4 /nobreak >nul & start http://127.0.0.1:8000/rekap"

echo Menjalankan server Laravel di 0.0.0.0:8000 ...
php artisan serve --host=0.0.0.0 --port=8000
pause