@echo off
:: CHECK IF BOT IS RUNNING
echo =====================================
echo   Telegram Bot Status
echo =====================================
echo.

tasklist /FI "IMAGENAME eq python.exe" 2>NUL | find /I /N "python.exe">NUL
if "%ERRORLEVEL%"=="0" (
    echo Status: RUNNING (python.exe)
    echo The bot is active and responding to commands!
) else (
    tasklist /FI "IMAGENAME eq pythonw.exe" 2>NUL | find /I /N "pythonw.exe">NUL
    if "%ERRORLEVEL%"=="0" (
        echo Status: RUNNING (pythonw.exe - background)
        echo The bot is active and responding to commands!
    ) else (
        echo Status: NOT RUNNING
        echo Double-click START-BOT-HERE.bat to start it
    )
)

echo.
echo Commands:
echo - Start bot: START-BOT-HERE.bat
echo - Stop bot: STOP-BOT.bat
echo - Check status: CHECK-BOT-STATUS.bat
echo.
pause
