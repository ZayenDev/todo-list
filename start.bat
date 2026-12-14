@echo off
cd /d "%~dp0"
if not exist "php\php.exe" (
  echo [ОШИБКА] PHP не найден: распакуйте PHP в папку php\
  pause
  exit /b 1
)
echo Запуск сервера: http://127.0.0.1:8080
echo Остановка: Ctrl+C
"php\php.exe" -S 127.0.0.1:8080 -t public
pause
