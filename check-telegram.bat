@echo off
:: Check for new Telegram messages and respond
:: Double-click this after sending a command to your bot

cd /d "c:\laragon\www\Sale Management System\sms-app"

php artisan telegram:handle-updates

echo.
echo Done! Check your Telegram for the response.
pause
