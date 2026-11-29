@echo off
:: STOP TELEGRAM BOT
echo =====================================
echo   Stopping Telegram Bot
echo =====================================
echo.

:: Stop all python processes running telegram_bot
taskkill /F /IM python.exe >NUL 2>&1
taskkill /F /IM pythonw.exe >NUL 2>&1

echo.
echo Bot stopped!
echo.
timeout /t 2
