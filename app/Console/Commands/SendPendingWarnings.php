<?php

namespace App\Console\Commands;

use App\Services\NotificationService;
use Illuminate\Console\Command;

class SendPendingWarnings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'warnings:send';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send all pending early warning notifications';

    /**
     * Execute the console command.
     */
    public function handle(NotificationService $notificationService): int
    {
        $this->info('Sending pending early warnings...');

        try {
            $count = $notificationService->sendPendingWarnings();
            $this->info("Successfully sent {$count} warnings");
            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error('Error sending warnings: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
