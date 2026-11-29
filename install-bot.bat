@echo off
:: Install Python Telegram Bot Requirements
echo =====================================
echo   Installing Telegram Bot
echo =====================================
echo.

cd /d "c:\laragon\www\Sale Management System\sms-app"

echo Checking Python installation...
python --version
if %errorlevel% neq 0 (
    echo.
    echo ERROR: Python is not installed!
    echo Please install Python from: https://www.python.org/downloads/
    echo Make sure to check "Add Python to PATH" during installation
    pause
    exit /b 1
)

echo.
echo Installing requirements...
pip install -r requirements.txt

if %errorlevel% neq 0 (
    echo.
    echo ERROR: Failed to install requirements!
    pause
    exit /b 1
)

echo.
echo =====================================
echo   Installation Complete!
echo =====================================
echo.
echo To start the bot, double-click: run-telegram-bot.bat
echo.
pause
