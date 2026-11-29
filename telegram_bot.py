#!/usr/bin/env python3
"""
Telegram Bot with Fast Response
Responds instantly to commands without delays!
"""

import os
import sys
import subprocess
import json
from datetime import datetime
import telebot
from telebot import types
from dotenv import load_dotenv

# Load environment variables
load_dotenv()

# Get bot token and chat ID from .env
BOT_TOKEN = os.getenv('TELEGRAM_BOT_TOKEN')
ADMIN_CHAT_ID = os.getenv('TELEGRAM_ADMIN_CHAT_ID')

if not BOT_TOKEN:
    print("❌ ERROR: TELEGRAM_BOT_TOKEN not found in .env file!")
    sys.exit(1)

# Initialize bot
bot = telebot.TeleBot(BOT_TOKEN)

# Get project path
PROJECT_PATH = os.path.dirname(os.path.abspath(__file__))

def run_artisan_command(command):
    """Run Laravel artisan command"""
    try:
        cmd = f'php artisan {command}'
        result = subprocess.run(
            cmd,
            shell=True,
            cwd=PROJECT_PATH,
            capture_output=True,
            text=True,
            timeout=30
        )
        return result.returncode == 0
    except Exception as e:
        print(f"Error running command: {e}")
        return False

@bot.message_handler(commands=['start'])
def send_welcome(message):
    """Welcome message"""
    welcome_text = """👋 *Welcome to Nann's Coffee SMS Bot!*

I can help you track your sales and get reports.

*Available Commands:*
/total - View sales reports menu 🎯
/daily - Get today's sales report
/monthly - Get this month's report
/yearly - Get this year's report
/help - Show help message

Let's get started! 🚀"""
    
    bot.reply_to(message, welcome_text, parse_mode='Markdown')
    print(f"✓ Sent welcome to {message.from_user.first_name}")

@bot.message_handler(commands=['help'])
def send_help(message):
    """Help message"""
    help_text = """📚 *Help - Available Commands*

*Report Commands:*
/total - Interactive menu with buttons ⭐
/daily - Get today's sales report
/monthly - Get monthly sales report
/yearly - Get yearly sales report

*System Commands:*
/start - Welcome message
/help - Show this help message
/chatid - Get your Telegram chat ID

*Auto Reports:*
🕐 Daily at 9:00 PM
🕐 Monthly (last day at 11:00 PM)
🕐 Yearly (Dec 31 at 11:59 PM)

Need assistance? Contact your administrator."""
    
    bot.reply_to(message, help_text, parse_mode='Markdown')
    print(f"✓ Sent help to {message.from_user.first_name}")

@bot.message_handler(commands=['chatid'])
def send_chat_id(message):
    """Send chat ID"""
    chat_id = message.chat.id
    chat_id_text = f"""🆔 *Your Chat ID*

Chat ID: `{chat_id}`

You can use this ID to configure the bot in your .env file:
```
TELEGRAM_ADMIN_CHAT_ID={chat_id}
```"""
    
    bot.reply_to(message, chat_id_text, parse_mode='Markdown')
    print(f"✓ Sent chat ID to {message.from_user.first_name}")

@bot.message_handler(commands=['total'])
def send_total_menu(message):
    """Send interactive menu with buttons"""
    menu_text = """📊 *Sales Reports Menu*

Choose which report you'd like to view:

📅 *Daily Report* - Today's sales summary
📈 *Monthly Report* - This month's performance
📆 *Yearly Report* - Annual statistics
🔄 *All Reports* - Get everything at once

Click a button below to generate your report:"""
    
    # Create inline keyboard
    markup = types.InlineKeyboardMarkup(row_width=2)
    
    btn_daily = types.InlineKeyboardButton('📅 Daily Report', callback_data='report_daily')
    btn_monthly = types.InlineKeyboardButton('📈 Monthly Report', callback_data='report_monthly')
    btn_yearly = types.InlineKeyboardButton('📆 Yearly Report', callback_data='report_yearly')
    btn_all = types.InlineKeyboardButton('🔄 All Reports', callback_data='report_all')
    
    markup.add(btn_daily, btn_monthly)
    markup.add(btn_yearly, btn_all)
    
    bot.send_message(message.chat.id, menu_text, parse_mode='Markdown', reply_markup=markup)
    print(f"✓ Sent total menu to {message.from_user.first_name}")

@bot.message_handler(commands=['daily'])
def send_daily_report(message):
    """Send daily report"""
    bot.send_message(message.chat.id, "⏳ Generating daily report...")
    print(f"📊 Generating daily report for {message.from_user.first_name}...")
    
    if run_artisan_command('telegram:daily-summary'):
        print("✓ Daily report sent!")
    else:
        bot.send_message(message.chat.id, "❌ Failed to generate report. Please try again.")

@bot.message_handler(commands=['monthly'])
def send_monthly_report(message):
    """Send monthly report"""
    bot.send_message(message.chat.id, "⏳ Generating monthly report...")
    print(f"📊 Generating monthly report for {message.from_user.first_name}...")
    
    if run_artisan_command('telegram:monthly-summary'):
        print("✓ Monthly report sent!")
    else:
        bot.send_message(message.chat.id, "❌ Failed to generate report. Please try again.")

@bot.message_handler(commands=['yearly'])
def send_yearly_report(message):
    """Send yearly report"""
    bot.send_message(message.chat.id, "⏳ Generating yearly report...")
    print(f"📊 Generating yearly report for {message.from_user.first_name}...")
    
    if run_artisan_command('telegram:yearly-summary'):
        print("✓ Yearly report sent!")
    else:
        bot.send_message(message.chat.id, "❌ Failed to generate report. Please try again.")

@bot.callback_query_handler(func=lambda call: True)
def handle_callback(call):
    """Handle button clicks"""
    bot.answer_callback_query(call.id, "Generating report...")
    
    chat_id = call.message.chat.id
    username = call.from_user.first_name
    
    print(f"🔘 Button clicked by {username}: {call.data}")
    
    if call.data == 'report_daily':
        print("📊 Generating daily report...")
        bot.send_message(chat_id, "⏳ Generating daily report...")
        if run_artisan_command('telegram:daily-summary'):
            print("✓ Daily report sent!")
        else:
            bot.send_message(chat_id, "❌ Failed to generate report.")
    
    elif call.data == 'report_monthly':
        print("📊 Generating monthly report...")
        bot.send_message(chat_id, "⏳ Generating monthly report...")
        if run_artisan_command('telegram:monthly-summary'):
            print("✓ Monthly report sent!")
        else:
            bot.send_message(chat_id, "❌ Failed to generate report.")
    
    elif call.data == 'report_yearly':
        print("📊 Generating yearly report...")
        bot.send_message(chat_id, "⏳ Generating yearly report...")
        if run_artisan_command('telegram:yearly-summary'):
            print("✓ Yearly report sent!")
        else:
            bot.send_message(chat_id, "❌ Failed to generate report.")
    
    elif call.data == 'report_all':
        print("📊 Generating all reports...")
        bot.send_message(chat_id, "⏳ Generating all reports... This will take a moment.")
        
        run_artisan_command('telegram:daily-summary')
        run_artisan_command('telegram:monthly-summary')
        run_artisan_command('telegram:yearly-summary')
        
        bot.send_message(chat_id, "✅ All reports sent!")
        print("✓ All reports sent!")

def main():
    """Main function to start the bot"""
    print("=" * 50)
    print("🤖 Telegram Bot Started!")
    print("=" * 50)
    print(f"Bot Token: {BOT_TOKEN[:10]}...")
    print(f"Admin Chat ID: {ADMIN_CHAT_ID}")
    print(f"Project Path: {PROJECT_PATH}")
    print("\n✅ Bot is running and listening for commands...")
    print("📱 Try sending /total to your bot!")
    print("\n⚠️  Press Ctrl+C to stop\n")
    print("=" * 50)
    print()
    
    try:
        # Start polling
        bot.infinity_polling(timeout=60, long_polling_timeout=60)
    except KeyboardInterrupt:
        print("\n\n🛑 Bot stopped by user")
        sys.exit(0)
    except Exception as e:
        print(f"\n❌ Error: {e}")
        print("Restarting in 5 seconds...")
        import time
        time.sleep(5)
        main()

if __name__ == '__main__':
    main()
