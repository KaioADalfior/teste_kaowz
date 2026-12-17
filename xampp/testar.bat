@echo off
setlocal
chcp 65001 >nul
title ERP Kaowz - testes
cd /d "%~dp0.."
call "%~dp0_config.bat" || goto :falha

if not exist "vendor\autoload.php" (
    echo [ERRO] Dependências não instaladas. Rode primeiro: xampp\instalar.bat
    goto :falha
)

rem Os testes usam SQLite em memória (phpunit.xml): não tocam no banco do XAMPP.
rem Para rodar só um teste:  xampp\testar.bat --filter=LoginTest
"%PHP%" artisan test %*
set "RESULTADO=%ERRORLEVEL%"
pause
exit /b %RESULTADO%

:falha
pause
exit /b 1
