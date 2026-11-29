<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Telegram\Bot\Laravel\Facades\Telegram;
use App\Services\TelegramNotificationService;
use Illuminate\Support\Facades\Log;

class TelegramWebhookController extends Controller
{
    /**
     * Handle incoming webhook from Telegram
     */
    public function handleWebhook(Request $request)
    {
        try {
            $update = Telegram::commandsHandler(true);
            
            // Handle callback queries (button clicks)
            if ($update->has('callback_query')) {
                return $this->handleCallbackQuery($update->getCallbackQuery());
            }

            // Handle messages
            if ($update->has('message') && $update->getMessage()->has('text')) {
                return $this->handleMessage($update->getMessage());
            }

            return response()->json(['ok' => true]);
        } catch (\Exception $e) {
            Log::error('Telegram webhook error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Handle incoming messages
     */
    protected function handleMessage($message)
    {
        $chatId = $message->getChat()->getId();
        $text = $message->getText();
        $telegramService = new TelegramNotificationService();

        if (strpos($text, '/') !== 0) {
            return response()->json(['ok' => true]);
        }

        $command = strtolower(trim(explode(' ', $text)[0]));

        switch ($command) {
            case '/start':
                $this->sendWelcomeMessage($chatId);
                break;
            
            case '/total':
                $this->sendTotalMenu($chatId);
                break;
            
            case '/daily':
                $telegramService->sendDailySummary();
                break;
            
            case '/monthly':
                $telegramService->sendMonthlySummary();
                break;
            
            case '/yearly':
                $telegramService->sendYearlySummary();
                break;
            
            case '/help':
                $this->sendHelpMessage($chatId);
                break;
            
            case '/chatid':
                $this->sendChatId($chatId);
                break;
        }

        return response()->json(['ok' => true]);
    }

    /**
     * Handle callback queries (button clicks)
     */
    protected function handleCallbackQuery($callbackQuery)
    {
        $chatId = $callbackQuery->getMessage()->getChat()->getId();
        $data = $callbackQuery->getData();
        $telegramService = new TelegramNotificationService();

        // Answer callback query
        Telegram::answerCallbackQuery([
            'callback_query_id' => $callbackQuery->getId(),
            'text' => 'Generating report...',
        ]);

        switch ($data) {
            case 'report_daily':
                $telegramService->sendDailySummary();
                break;
            
            case 'report_monthly':
                $telegramService->sendMonthlySummary();
                break;
            
            case 'report_yearly':
                $telegramService->sendYearlySummary();
                break;
            
            case 'report_all':
                $telegramService->sendDailySummary();
                sleep(2);
                $telegramService->sendMonthlySummary();
                sleep(2);
                $telegramService->sendYearlySummary();
                break;
        }

        return response()->json(['ok' => true]);
    }

    /**
     * Send welcome message
     */
    protected function sendWelcomeMessage($chatId)
    {
        $message = "👋 *Welcome to Nann's Coffee SMS Bot!*\n\n";
        $message .= "I can help you track your sales and get reports.\n\n";
        $message .= "*Available Commands:*\n";
        $message .= "/total - View sales reports menu\n";
        $message .= "/daily - Get today's sales report\n";
        $message .= "/monthly - Get this month's report\n";
        $message .= "/yearly - Get this year's report\n";
        $message .= "/help - Show help message\n";
        $message .= "/chatid - Get your chat ID\n\n";
        $message .= "Let's get started! 🚀";

        Telegram::sendMessage([
            'chat_id' => $chatId,
            'text' => $message,
            'parse_mode' => 'Markdown',
        ]);
    }

    /**
     * Send total menu with interactive buttons
     */
    protected function sendTotalMenu($chatId)
    {
        $message = "📊 *Sales Reports Menu*\n\n";
        $message .= "Choose which report you'd like to view:\n\n";
        $message .= "📅 *Daily Report* - Today's sales summary\n";
        $message .= "📈 *Monthly Report* - This month's performance\n";
        $message .= "📆 *Yearly Report* - Annual statistics\n";
        $message .= "🔄 *All Reports* - Get everything at once\n\n";
        $message .= "Click a button below to generate your report:";

        $keyboard = [
            [
                ['text' => '📅 Daily Report', 'callback_data' => 'report_daily'],
                ['text' => '📈 Monthly Report', 'callback_data' => 'report_monthly'],
            ],
            [
                ['text' => '📆 Yearly Report', 'callback_data' => 'report_yearly'],
                ['text' => '🔄 All Reports', 'callback_data' => 'report_all'],
            ],
        ];

        Telegram::sendMessage([
            'chat_id' => $chatId,
            'text' => $message,
            'parse_mode' => 'Markdown',
            'reply_markup' => json_encode([
                'inline_keyboard' => $keyboard,
            ]),
        ]);
    }

    /**
     * Send help message
     */
    protected function sendHelpMessage($chatId)
    {
        $message = "📚 *Help - Available Commands*\n\n";
        $message .= "*Report Commands:*\n";
        $message .= "/total - Interactive menu with buttons\n";
        $message .= "/daily - Get today's sales report\n";
        $message .= "/monthly - Get monthly sales report\n";
        $message .= "/yearly - Get yearly sales report\n\n";
        $message .= "*System Commands:*\n";
        $message .= "/start - Welcome message\n";
        $message .= "/help - Show this help message\n";
        $message .= "/chatid - Get your Telegram chat ID\n\n";
        $message .= "*Auto Reports:*\n";
        $message .= "🕐 Daily at 9:00 PM\n";
        $message .= "🕐 Monthly (last day at 11:00 PM)\n";
        $message .= "🕐 Yearly (Dec 31 at 11:59 PM)\n\n";
        $message .= "Need assistance? Contact your administrator.";

        Telegram::sendMessage([
            'chat_id' => $chatId,
            'text' => $message,
            'parse_mode' => 'Markdown',
        ]);
    }

    /**
     * Send chat ID
     */
    protected function sendChatId($chatId)
    {
        $message = "🆔 *Your Chat ID*\n\n";
        $message .= "Chat ID: `{$chatId}`\n\n";
        $message .= "You can use this ID to configure the bot in your .env file:\n";
        $message .= "```\nTELEGRAM_ADMIN_CHAT_ID={$chatId}\n```";

        Telegram::sendMessage([
            'chat_id' => $chatId,
            'text' => $message,
            'parse_mode' => 'Markdown',
        ]);
    }
}
