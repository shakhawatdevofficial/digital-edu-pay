<?php

namespace App\Console\Commands;

use App\Mail\SubscriptionStatusMail;
use App\Models\Subscription;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class CheckSubscriptionsExpiry extends Command
{
    protected $signature = 'subscriptions:check-expiry';

    protected $description = 'Mark expired subscriptions as expired and send 3-day warning & expired emails via queue';

    public function handle(): int
    {
        $today = now()->toDateString();
        $warningDate = now()->addDays(3)->toDateString();

        // 1. Mark expired subscriptions and queue expired email
        $expiredSubs = Subscription::with(['user', 'plan'])
            ->where('status', 'active')
            ->whereDate('ends_at', '<=', $today)
            ->get();

        foreach ($expiredSubs as $sub) {
            $sub->update(['status' => 'expired']);
            if (!empty($sub->user?->email)) {
                Mail::to($sub->user->email)->queue(new SubscriptionStatusMail($sub, 'expired'));
            }
        }

        // 2. Send 3-day warning email
        $warningSubs = Subscription::with(['user', 'plan'])
            ->where('status', 'active')
            ->whereDate('ends_at', $warningDate)
            ->get();

        foreach ($warningSubs as $sub) {
            if (!empty($sub->user?->email)) {
                Mail::to($sub->user->email)->queue(new SubscriptionStatusMail($sub, 'warning'));
            }
        }

        $this->info("Expired: {$expiredSubs->count()}, 3-Day Warnings: {$warningSubs->count()}");

        return self::SUCCESS;
    }
}
