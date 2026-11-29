@echo off
echo Stopping Telegram Bot...
taskkill /F /IM python.exe /FI "WINDOWTITLE eq telegram_bot*"
taskkill /F /IM pythonw.exe /FI "WINDOWTITLE eq telegram_bot*"
echo Bot stopped!
timeout /t 2
