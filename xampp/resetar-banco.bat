@echo off
setlocal
chcp 65001 >nul
title ERP Kaowz - resetar banco local
cd /d "%~dp0.."
call "%~dp0_config.bat" || goto :falha

echo ATENÇÃO: isto APAGA todas as tabelas do banco local do .env
echo e recria tudo do zero, só com o usuário desenvolvedor.
echo.
choice /C SN /M "Confirmar"
if errorlevel 2 exit /b 0

"%PHP%" xampp\ambiente.php criar-banco || goto :falha
"%PHP%" artisan migrate:fresh --seed --force || goto :falha
echo.
echo Banco recriado. Login: desenvolvedor / desenvolvedor
pause
exit /b 0

:falha
pause
exit /b 1
