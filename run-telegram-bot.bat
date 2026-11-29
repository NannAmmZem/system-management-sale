@echo off
:: Run Telegram Bot with Fast Response
echo =====================================
echo   Starting Telegram Bot
echo =====================================
echo.

cd /d "c:\laragon\www\Sale Management System\sms-app"

echo Bot is starting...
echo Press Ctrl+C to stop
echo.

python telegram_bot.py

if %errorlevel% neq 0 (
    echo.
    echo ERROR: Bot failed to start!
    echo Make sure you ran install-bot.bat first
    pause
    exit /b 1
)
