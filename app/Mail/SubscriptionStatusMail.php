<?php

namespace App\Mail;

use App\Models\GeneralSetting;
use App\Models\Subscription;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SubscriptionStatusMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public Subscription $subscription,
        public string $type = 'expired', // 'warning' | 'expired'
        public ?GeneralSetting $generalSetting = null
    ) {
        $this->generalSetting = $generalSetting ?? GeneralSetting::first();
    }

    public function envelope(): Envelope
    {
        $siteTitle = $this->generalSetting?->site_title ?: 'Digital Edu Pay';
        $subject = $this->type === 'warning'
            ? "সতর্কবার্তা: আপনার সাবস্ক্রিপশন ৩ দিনের মধ্যে শেষ হয়ে যাচ্ছে — {$siteTitle}"
            : "আপনার সাবস্ক্রিপশন এক্সপায়ার্ড হয়ে গেছে — {$siteTitle}";

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.subscription-status');
    }
}
