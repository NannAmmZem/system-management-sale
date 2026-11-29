@echo off
:: START TELEGRAM BOT - DOUBLE CLICK THIS!
echo =====================================
echo   Starting Telegram Bot (Background)
echo =====================================
echo.

cd /d "c:\laragon\www\Sale Management System\sms-app"

:: Check if already running
tasklist /FI "IMAGENAME eq python.exe" /FI "WINDOWTITLE eq *telegram_bot*" 2>NUL | find /I /N "python.exe">NUL
if "%ERRORLEVEL%"=="0" (
    echo Bot is already running!
    echo.
    choice /C YN /M "Do you want to restart it"
    if errorlevel 2 goto end
    
    echo Stopping old instance...
    taskkill /F /IM python.exe >NUL 2>&1
    timeout /t 2 >NUL
)

:: Start bot in background
echo Starting bot in background...
start /B pythonw telegram_bot.py

:: Wait a moment
timeout /t 3 >NUL

:: Check if started
tasklist /FI "IMAGENAME eq pythonw.exe" 2>NUL | find /I /N "pythonw.exe">NUL
if "%ERRORLEVEL%"=="0" (
    echo.
    echo =====================================
    echo   Bot Started Successfully!
    echo =====================================
    echo.
    echo The bot is now running in the background!
    echo No window needed - bot will respond automatically!
    echo.
    echo Try it: Send /total to your Telegram bot
    echo.
    echo To stop the bot: Double-click STOP-BOT.bat
    echo.
) else (
    echo.
    echo ERROR: Bot failed to start!
    echo Trying with regular python...
    start "" /MIN python telegram_bot.py
    echo.
    echo Bot started in minimized window.
    echo.
)

:end
pause
