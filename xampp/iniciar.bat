@echo off
setlocal
chcp 65001 >nul
title ERP Kaowz - servidor local
cd /d "%~dp0.."
call "%~dp0_config.bat" || goto :falha

if not exist "vendor\autoload.php" (
    echo [ERRO] Dependências não instaladas. Rode primeiro: xampp\instalar.bat
    goto :falha
)
if not exist ".env" (
    echo [ERRO] Arquivo .env não encontrado. Rode primeiro: xampp\instalar.bat
    goto :falha
)

"%PHP%" xampp\ambiente.php testar-banco || goto :falha

rem Gera a chave da aplicação se o .env estiver sem ela.
"%PHP%" xampp\ambiente.php precisa-chave && ("%PHP%" artisan key:generate --force --ansi || goto :falha)

rem Aplica migrations novas que chegaram com o código (não apaga dados).
"%PHP%" artisan migrate --force || goto :falha

echo.
echo ERP Kaowz rodando em http://127.0.0.1:%APP_PORT%
echo Login: desenvolvedor / desenvolvedor
echo Para parar o servidor: Ctrl+C nesta janela.
echo.

start "" cmd /c "timeout /t 2 >nul & start http://127.0.0.1:%APP_PORT%"
"%PHP%" artisan serve --host=127.0.0.1 --port=%APP_PORT%
exit /b 0

:falha
pause
exit /b 1
