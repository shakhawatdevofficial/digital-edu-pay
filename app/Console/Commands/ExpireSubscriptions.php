<?php

namespace App\Console\Commands;

use App\Models\Subscription;
use Illuminate\Console\Command;

class ExpireSubscriptions extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'subscriptions:expire';

    /**
     * The console command description.
     */
    protected $description = 'Mark active subscriptions as expired when their billing period has ended';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $expiredCount = Subscription::where('status', 'active')
            ->whereNotNull('ends_at')
            ->where('ends_at', '<=', now())
            ->update(['status' => 'expired']);

        $this->info("Marked {$expiredCount} subscription(s) as expired.");

        return self::SUCCESS;
    }
}
