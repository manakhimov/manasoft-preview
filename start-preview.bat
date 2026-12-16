@echo off
chcp 65001 > nul
cd /d "%~dp0"
echo Запуск локального предпросмотра Manasoft...
echo Вариант 1 (модернизация): http://localhost:3080/modernize/
echo Вариант 2 (сайт с нуля):   http://localhost:3080/
echo.
node server.js
pause
