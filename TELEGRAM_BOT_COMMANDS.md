# 🤖 Telegram Bot Interactive Commands

Your Telegram bot now supports interactive commands with buttons!

---

## 🚀 Quick Start

### 1. Start the Bot Listener
Double-click: **`start-telegram-bot.bat`**

Or run manually:
```bash
php artisan telegram:webhook listen
```

### 2. Open Telegram and Find Your Bot

### 3. Send `/total` Command
You'll get an interactive menu with buttons!

---

## 📱 Available Commands

### Main Commands

#### `/start`
Welcome message with bot introduction and available commands.

#### `/total` ⭐ (NEW!)
**Interactive menu with buttons:**
- 📅 Daily Report
- 📈 Monthly Report  
- 📆 Yearly Report
- 🔄 All Reports

Just click a button to get the report instantly!

#### `/daily`
Get today's sales summary directly (no menu).

#### `/monthly`
Get this month's sales report directly (no menu).

#### `/yearly`
Get this year's sales report directly (no menu).

#### `/help`
Show help message with all available commands.

#### `/chatid`
Get your Telegram chat ID for configuration.

---

## 🎯 How the `/total` Command Works

1. **Send `/total` to your bot**
   ```
   You: /total
   ```

2. **Bot responds with interactive menu:**
   ```
   📊 Sales Reports Menu

   Choose which report you'd like to view:

   📅 Daily Report - Today's sales summary
   📈 Monthly Report - This month's performance
   📆 Yearly Report - Annual statistics
   🔄 All Reports - Get everything at once

   Click a button below to generate your report:

   [📅 Daily Report] [📈 Monthly Report]
   [📆 Yearly Report] [🔄 All Reports]
   ```

3. **Click any button**
   - Bot shows "Generating report..." 
   - Sends you the requested report(s)
   - No typing needed!

---

## 🔄 Interactive Features

### Button Actions

**📅 Daily Report Button**
- Click to get today's sales
- Shows: sales, orders, payment methods, top products, stock alerts, attendance

**📈 Monthly Report Button**  
- Click to get this month's report
- Shows: monthly revenue, growth vs last month, daily average, top 10 products

**📆 Yearly Report Button**
- Click to get this year's report
- Shows: yearly revenue, month-by-month breakdown, best/worst months, top 10 products

**🔄 All Reports Button**
- Click to get all three reports at once
- Sends Daily → Monthly → Yearly (with 2-second delays)

---

## ⚙️ Setup Instructions

### Step 1: Configure Telegram Bot

Make sure your `.env` has:
```env
TELEGRAM_BOT_TOKEN=your_bot_token_here
TELEGRAM_ADMIN_CHAT_ID=your_chat_id_here
```

### Step 2: Start Bot Listener

**Option A: Quick Start (Recommended)**
```
Double-click: start-telegram-bot.bat
```

**Option B: Manual Start**
```bash
php artisan telegram:webhook listen
```

**Option C: Background Service (Advanced)**
```bash
# Windows - using NSSM or Task Scheduler
# Linux - using systemd or supervisor
```

### Step 3: Test the Bot

Open Telegram and send:
```
/start
```

Then try:
```
/total
```

Click the buttons that appear!

---

## 🛠️ Troubleshooting

### Bot Not Responding to Commands

**Check 1: Is the listener running?**
```bash
php artisan telegram:webhook listen
```

You should see: "Starting Telegram Bot... Listening for commands."

**Check 2: Is your configuration correct?**
```bash
php artisan telegram:test
```

**Check 3: Did you send the bot a message first?**
- Open Telegram
- Search for your bot
- Send `/start` before using other commands

### Buttons Not Working

**Check 1: Are you using the latest bot code?**
```bash
git pull origin main
composer install
```

**Check 2: Check bot logs**
```bash
tail -f storage/logs/laravel.log
```

### Commands Not Recognized

Make sure commands start with `/`:
- ✅ `/total`
- ❌ `total`

---

## 📊 Automated Reports (Scheduled)

The bot automatically sends reports even without commands:

- **Daily:** Every day at 9:00 PM
- **Monthly:** Last day of month at 11:00 PM  
- **Yearly:** December 31st at 11:59 PM

These run automatically when Laravel scheduler is active.

---

## 🎨 Customization

### Add More Buttons

Edit: `app/Console/Commands/TelegramBotWebhook.php`

In the `sendTotalMenu()` method, add more buttons:
```php
$keyboard = [
    [
        ['text' => '📅 Daily Report', 'callback_data' => 'report_daily'],
        ['text' => '📈 Monthly Report', 'callback_data' => 'report_monthly'],
    ],
    [
        ['text' => '📆 Yearly Report', 'callback_data' => 'report_yearly'],
        ['text' => '🔄 All Reports', 'callback_data' => 'report_all'],
    ],
    // Add your custom button here
    [
        ['text' => '📦 Stock Report', 'callback_data' => 'report_stock'],
    ],
];
```

Then handle the callback in `handleCallbackQuery()`.

### Add New Commands

Add to `handleMessage()` method:
```php
case '/mycommand':
    // Your command logic here
    break;
```

---

## 🚀 Running in Production

### Option 1: Background Process (Recommended)

**Using Windows Task Scheduler:**
1. Open Task Scheduler
2. Create Basic Task
3. Trigger: At startup
4. Action: Start program
5. Program: `php`
6. Arguments: `artisan telegram:webhook listen`
7. Start in: `c:\laragon\www\Sale Management System\sms-app`

### Option 2: Webhook (Advanced)

For production servers with HTTPS:

**Set webhook:**
```bash
php artisan telegram:webhook set
# Enter: https://yourdomain.com/api/telegram/webhook
```

**Remove webhook (to use polling):**
```bash
php artisan telegram:webhook remove
```

**Check webhook status:**
```bash
php artisan telegram:webhook info
```

---

## 📖 Command Reference

| Command | Description | Response Type |
|---------|-------------|---------------|
| `/start` | Welcome & introduction | Text message |
| `/total` | Interactive menu | Buttons + Reports |
| `/daily` | Today's summary | Report message |
| `/monthly` | Month's summary | Report message |
| `/yearly` | Year's summary | Report message |
| `/help` | Show help | Text message |
| `/chatid` | Get chat ID | Text message |

---

## 💡 Tips

1. **Keep the bot listener running** for instant responses
2. **Use `/total` for easy access** - it's the most user-friendly
3. **Direct commands** (`/daily`, `/monthly`, `/yearly`) are faster if you know what you want
4. **Bot remembers your chat** - no need to reconnect
5. **Multiple people can use the bot** if they have the bot's username

---

## 🔐 Security Notes

- Only configured chat IDs receive automated reports
- Anyone can send commands, but only admin chat ID gets scheduled reports
- Keep your `TELEGRAM_BOT_TOKEN` secret
- Don't commit `.env` file to Git

---

## 📞 Support

If you encounter issues:
1. Check `storage/logs/laravel.log`
2. Verify bot is running: `php artisan telegram:webhook listen`
3. Test connection: `php artisan telegram:test`
4. Check Telegram bot settings with @BotFather

---

**Created:** 2026-02-07  
**Version:** 2.0 (Interactive)  
**Features:** Commands + Interactive Buttons
