@echo off
rem ------------------------------------------------------------------
rem  Configuracao compartilhada pelos scripts desta pasta.
rem  Se o XAMPP nao estiver em C:\xampp, defina antes de rodar:
rem      set XAMPP_DIR=D:\xampp
rem ------------------------------------------------------------------
if not defined XAMPP_DIR set "XAMPP_DIR=C:\xampp"
set "PHP=%XAMPP_DIR%\php\php.exe"
set "COMPOSER_PHAR=%~dp0composer.phar"
set "APP_PORT=8000"

if not exist "%PHP%" (
    echo [ERRO] PHP do XAMPP nao encontrado em "%PHP%".
    echo        Instale o XAMPP ou rode:  set XAMPP_DIR=caminho\do\xampp
    exit /b 1
)
exit /b 0
