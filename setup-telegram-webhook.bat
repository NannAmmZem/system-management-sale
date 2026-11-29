@echo off
:: Setup Telegram Webhook
:: This enables bot to respond to commands automatically

echo =====================================
echo   Setup Telegram Webhook
echo =====================================
echo.

cd /d "c:\laragon\www\Sale Management System\sms-app"

echo This will set up your bot to respond to commands.
echo.
echo Option 1: Using ngrok (for local development)
echo Option 2: Using your domain (for production)
echo.

set /p choice="Choose option (1 or 2): "

if "%choice%"=="1" (
    echo.
    echo Step 1: Install and start ngrok
    echo   Download: https://ngrok.com/download
    echo   Run: ngrok http 8000
    echo.
    echo Step 2: Copy the HTTPS URL from ngrok
    echo   Example: https://abc123.ngrok.io
    echo.
    set /p ngrok_url="Enter your ngrok HTTPS URL: "
    set webhook_url=%ngrok_url%/api/telegram/webhook
) else (
    echo.
    set /p domain_url="Enter your domain (e.g., https://yourdomain.com): "
    set webhook_url=%domain_url%/api/telegram/webhook
)

echo.
echo Setting webhook to: %webhook_url%
echo.

php artisan tinker --execute="echo Telegram::setWebhook(['url' => '%webhook_url%']) ? 'Webhook set successfully!' : 'Failed to set webhook';"

echo.
echo =====================================
echo   Webhook Setup Complete!
echo =====================================
echo.
echo Your bot will now respond to commands automatically!
echo Try sending /total to your bot now!
echo.
pause
