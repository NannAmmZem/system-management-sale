@echo off
:: Start Telegram Bot Listener
:: Double-click this file to start the bot

echo =====================================
echo   Telegram Bot Listener
echo =====================================
echo.

cd /d "c:\laragon\www\Sale Management System\sms-app"

echo Starting Telegram bot...
echo The bot will listen for commands like /total
echo Press Ctrl+C to stop
echo.
echo =====================================
echo Bot is now running!
echo =====================================
echo.
echo Available commands in Telegram:
echo   /start   - Welcome message
echo   /total   - Interactive menu with buttons
echo   /daily   - Get today's report
echo   /monthly - Get monthly report
echo   /yearly  - Get yearly report
echo   /help    - Show help
echo.
echo =====================================
echo.

php artisan telegram:webhook listen
