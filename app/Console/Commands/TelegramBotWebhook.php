<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Telegram\Bot\Laravel\Facades\Telegram;
use App\Services\TelegramNotificationService;
use Illuminate\Support\Facades\Log;

class TelegramBotWebhook extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'telegram:webhook {action=listen : Action to perform (listen, set, remove, info)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Manage Telegram bot webhook (listen for commands, set webhook, remove webhook, or show info)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $action = $this->argument('action');

        switch ($action) {
            case 'listen':
                return $this->listenForCommands();
            case 'set':
                return $this->setWebhook();
            case 'remove':
                return $this->removeWebhook();
            case 'info':
                return $this->getWebhookInfo();
            default:
                $this->error("Invalid action: {$action}");
                $this->info("Available actions: listen, set, remove, info");
                return Command::FAILURE;
        }
    }

    /**
     * Listen for bot commands using long polling
     */
    protected function listenForCommands()
    {
        $this->info('Starting Telegram Bot...');
        $this->info('Listening for commands. Press Ctrl+C to stop.');
        $this->info('');

        $telegramService = new TelegramNotificationService();
        $offset = 0;

        while (true) {
            try {
                // Get updates
                $updates = Telegram::getUpdates([
                    'offset' => $offset,
                    'timeout' => 30,
                ]);

                foreach ($updates as $update) {
                    $offset = $update->getUpdateId() + 1;
                    
                    // Handle callback queries (button clicks)
                    if ($update->has('callback_query')) {
                        $this->handleCallbackQuery($update->getCallbackQuery(), $telegramService);
                        continue;
                    }

                    // Handle messages
                    if ($update->has('message')) {
                        $message = $update->getMessage();
                        
                        if ($message->has('text')) {
                            $this->handleMessage($message, $telegramService);
                        }
                    }
                }

                // Small delay to prevent hammering the API
                usleep(100000); // 0.1 seconds

            } catch (\Exception $e) {
                $this->error('Error: ' . $e->getMessage());
                Log::error('Telegram bot error: ' . $e->getMessage());
                sleep(5); // Wait before retrying
            }
        }

        return Command::SUCCESS;
    }

    /**
     * Handle incoming messages
     */
    protected function handleMessage($message, $telegramService)
    {
        $chatId = $message->getChat()->getId();
        $text = $message->getText();
        $username = $message->getFrom()->getUsername() ?? $message->getFrom()->getFirstName();

        $this->info("Message from {$username} (Chat ID: {$chatId}): {$text}");

        // Command handling
        if (strpos($text, '/') === 0) {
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
                
                default:
                    Telegram::sendMessage([
                        'chat_id' => $chatId,
                        'text' => "Unknown command. Type /help for available commands.",
                    ]);
                    break;
            }
        }
    }

    /**
     * Handle callback queries (button clicks)
     */
    protected function handleCallbackQuery($callbackQuery, $telegramService)
    {
        $chatId = $callbackQuery->getMessage()->getChat()->getId();
        $messageId = $callbackQuery->getMessage()->getMessageId();
        $data = $callbackQuery->getData();
        $username = $callbackQuery->getFrom()->getUsername() ?? $callbackQuery->getFrom()->getFirstName();

        $this->info("Button click from {$username}: {$data}");

        // Answer callback query first (removes loading state)
        Telegram::answerCallbackQuery([
            'callback_query_id' => $callbackQuery->getId(),
            'text' => 'Generating report...',
        ]);

        // Handle different button actions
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
            
            case 'menu_main':
                $this->sendTotalMenu($chatId, $messageId);
                break;
        }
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
    protected function sendTotalMenu($chatId, $messageId = null)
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

        $params = [
            'chat_id' => $chatId,
            'text' => $message,
            'parse_mode' => 'Markdown',
            'reply_markup' => json_encode([
                'inline_keyboard' => $keyboard,
            ]),
        ];

        // Update existing message or send new one
        if ($messageId) {
            $params['message_id'] = $messageId;
            Telegram::editMessageText($params);
        } else {
            Telegram::sendMessage($params);
        }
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

    /**
     * Set webhook
     */
    protected function setWebhook()
    {
        $url = $this->ask('Enter your webhook URL (e.g., https://yourdomain.com/api/telegram/webhook)');
        
        try {
            $response = Telegram::setWebhook([
                'url' => $url,
            ]);

            if ($response) {
                $this->info("✓ Webhook set successfully!");
                $this->info("URL: {$url}");
            } else {
                $this->error("Failed to set webhook");
            }
        } catch (\Exception $e) {
            $this->error("Error: " . $e->getMessage());
            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }

    /**
     * Remove webhook
     */
    protected function removeWebhook()
    {
        try {
            $response = Telegram::removeWebhook();

            if ($response) {
                $this->info("✓ Webhook removed successfully!");
            } else {
                $this->error("Failed to remove webhook");
            }
        } catch (\Exception $e) {
            $this->error("Error: " . $e->getMessage());
            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }

    /**
     * Get webhook info
     */
    protected function getWebhookInfo()
    {
        try {
            $response = Telegram::getWebhookInfo();

            $this->info("Webhook Information:");
            $this->info("URL: " . ($response['url'] ?? 'Not set'));
            $this->info("Pending Updates: " . ($response['pending_update_count'] ?? 0));
            
            if (isset($response['last_error_message'])) {
                $this->error("Last Error: " . $response['last_error_message']);
            }
        } catch (\Exception $e) {
            $this->error("Error: " . $e->getMessage());
            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }
}
