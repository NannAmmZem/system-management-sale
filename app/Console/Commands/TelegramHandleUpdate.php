<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Telegram\Bot\Laravel\Facades\Telegram;
use App\Services\TelegramNotificationService;

class TelegramHandleUpdate extends Command
{
    protected $signature = 'telegram:handle-updates';
    protected $description = 'Process pending Telegram updates once';

    public function handle()
    {
        $this->info('Checking for pending updates...');
        
        $telegramService = new TelegramNotificationService();
        $updates = Telegram::getUpdates();

        if (count($updates) == 0) {
            $this->info('No pending messages.');
            return Command::SUCCESS;
        }

        foreach ($updates as $update) {
            // Handle callback queries (button clicks)
            if ($update->has('callback_query')) {
                $this->handleCallbackQuery($update->getCallbackQuery(), $telegramService);
                continue;
            }

            // Handle messages
            if ($update->has('message') && $update->getMessage()->has('text')) {
                $this->handleMessage($update->getMessage(), $telegramService);
            }
        }

        $this->info('✓ Processed ' . count($updates) . ' update(s)');
        return Command::SUCCESS;
    }

    protected function handleMessage($message, $telegramService)
    {
        $chatId = $message->getChat()->getId();
        $text = $message->getText();

        if (strpos($text, '/') !== 0) {
            return;
        }

        $command = strtolower(trim($text));
        $this->info("Processing command: {$command}");

        switch ($command) {
            case '/start':
                $this->sendWelcomeMessage($chatId);
                break;
            
            case '/total':
                $this->sendTotalMenu($chatId);
                break;
            
            case '/daily':
                $telegramService->sendDailySummary();
                $this->info('✓ Sent daily summary');
                break;
            
            case '/monthly':
                $telegramService->sendMonthlySummary();
                $this->info('✓ Sent monthly summary');
                break;
            
            case '/yearly':
                $telegramService->sendYearlySummary();
                $this->info('✓ Sent yearly summary');
                break;
            
            case '/help':
                $this->sendHelpMessage($chatId);
                break;
            
            case '/chatid':
                $this->sendChatId($chatId);
                break;
        }
    }

    protected function handleCallbackQuery($callbackQuery, $telegramService)
    {
        $data = $callbackQuery->getData();
        $this->info("Processing button click: {$data}");

        Telegram::answerCallbackQuery([
            'callback_query_id' => $callbackQuery->getId(),
            'text' => 'Generating report...',
        ]);

        switch ($data) {
            case 'report_daily':
                $telegramService->sendDailySummary();
                $this->info('✓ Sent daily summary');
                break;
            
            case 'report_monthly':
                $telegramService->sendMonthlySummary();
                $this->info('✓ Sent monthly summary');
                break;
            
            case 'report_yearly':
                $telegramService->sendYearlySummary();
                $this->info('✓ Sent yearly summary');
                break;
            
            case 'report_all':
                $telegramService->sendDailySummary();
                sleep(2);
                $telegramService->sendMonthlySummary();
                sleep(2);
                $telegramService->sendYearlySummary();
                $this->info('✓ Sent all reports');
                break;
        }
    }

    protected function sendWelcomeMessage($chatId)
    {
        $message = "👋 *Welcome to Nann's Coffee SMS Bot!*\n\n";
        $message .= "I can help you track your sales and get reports.\n\n";
        $message .= "*Available Commands:*\n";
        $message .= "/total - View sales reports menu\n";
        $message .= "/daily - Get today's sales report\n";
        $message .= "/monthly - Get this month's report\n";
        $message .= "/yearly - Get this year's report\n";
        $message .= "/help - Show help message\n\n";
        $message .= "Let's get started! 🚀";

        Telegram::sendMessage([
            'chat_id' => $chatId,
            'text' => $message,
            'parse_mode' => 'Markdown',
        ]);

        $this->info('✓ Sent welcome message');
    }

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

        $this->info('✓ Sent total menu with buttons');
    }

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
        $message .= "/help - Show this help message\n\n";
        $message .= "*Auto Reports:*\n";
        $message .= "🕐 Daily at 9:00 PM\n";
        $message .= "🕐 Monthly (last day at 11:00 PM)\n";
        $message .= "🕐 Yearly (Dec 31 at 11:59 PM)";

        Telegram::sendMessage([
            'chat_id' => $chatId,
            'text' => $message,
            'parse_mode' => 'Markdown',
        ]);

        $this->info('✓ Sent help message');
    }

    protected function sendChatId($chatId)
    {
        $message = "🆔 *Your Chat ID*\n\n";
        $message .= "Chat ID: `{$chatId}`";

        Telegram::sendMessage([
            'chat_id' => $chatId,
            'text' => $message,
            'parse_mode' => 'Markdown',
        ]);

        $this->info('✓ Sent chat ID');
    }
}
