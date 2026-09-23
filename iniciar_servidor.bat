@echo off
title TKD Manager - Servidor Local
echo ===================================================
echo           TKD Manager - Servidor Local
echo ===================================================
echo.
echo Iniciando servidor en http://127.0.0.1:8000 ...
start http://127.0.0.1:8000
echo.
echo Presione Ctrl+C en esta ventana para detener el servidor.
echo.
php -S 127.0.0.1:8000 -t public public/router.php
pause
