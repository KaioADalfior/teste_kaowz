@echo off
setlocal
chcp 65001 >nul
title ERP Kaowz - Instalação (XAMPP)
cd /d "%~dp0.."
call "%~dp0_config.bat" || goto :falha

echo ================================================================
echo   ERP Kaowz - instalação do ambiente local (XAMPP)
echo ================================================================
echo.

echo [1/7] Conferindo PHP e extensões do XAMPP...
"%PHP%" xampp\ambiente.php verificar
if errorlevel 1 (
    echo.
    choice /C SN /M "Ativar automaticamente as extensões que faltam no php.ini do XAMPP (é feito backup antes)"
    if errorlevel 2 goto :falha
    "%PHP%" xampp\ambiente.php verificar --corrigir
    echo.
    echo Conferindo de novo...
    "%PHP%" xampp\ambiente.php verificar || goto :falha
)
echo.

echo [2/7] Composer...
if not exist "%COMPOSER_PHAR%" (
    echo Baixando composer.phar para a pasta xampp\ ...
    "%PHP%" -r "copy('https://getcomposer.org/download/latest-stable/composer.phar', getenv('COMPOSER_PHAR')) or exit(1);" || goto :falha
)
"%PHP%" "%COMPOSER_PHAR%" --version || goto :falha
echo.

echo [3/7] Instalando dependências PHP (pode levar alguns minutos na primeira vez)...
"%PHP%" "%COMPOSER_PHAR%" install --no-interaction
if errorlevel 1 (
    echo.
    echo O composer.lock estava desatualizado. Atualizando só o dompdf e as dependências dele...
    "%PHP%" "%COMPOSER_PHAR%" update barryvdh/laravel-dompdf --with-all-dependencies --no-interaction || goto :falha
)
echo.

echo [4/7] Arquivo .env...
if not exist ".env" (
    copy ".env.example" ".env" >nul
    echo .env criado a partir do .env.example
) else (
    echo .env já existe, mantido como está.
)
"%PHP%" xampp\ambiente.php precisa-chave && ("%PHP%" artisan key:generate --force --ansi || goto :falha)
echo.

echo [5/7] Banco de dados no MySQL do XAMPP...
"%PHP%" xampp\ambiente.php criar-banco || goto :falha
echo.

echo [6/7] Tabelas e usuário inicial...
"%PHP%" artisan migrate --force || goto :falha
"%PHP%" artisan db:seed --force || goto :falha
echo.

echo [7/7] Ajustes finais...
"%PHP%" artisan storage:link 2>nul
"%PHP%" artisan optimize:clear >nul
echo.

echo ================================================================
echo   Instalação concluída.
echo   Para abrir o sistema:  xampp\iniciar.bat
echo   Para rodar os testes:  xampp\testar.bat
echo   Login inicial:         desenvolvedor / desenvolvedor
echo ================================================================
pause
exit /b 0

:falha
echo.
echo [FALHOU] A instalação parou. Leia a mensagem acima, corrija e rode de novo.
pause
exit /b 1
