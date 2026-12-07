<?php

namespace App\Mail;

use App\Models\GeneralSetting;
use App\Models\SmsSetting;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SmsConfigActivatedMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public SmsSetting $smsSetting,
        public ?GeneralSetting $generalSetting = null
    ) {
        $this->generalSetting = $generalSetting ?? GeneralSetting::first();
    }

    public function envelope(): Envelope
    {
        $siteTitle = $this->generalSetting?->site_title ?: 'Digital Edu Pay';

        return new Envelope(
            subject: "SMS Service Activated — {$siteTitle}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.sms-config-activated',
        );
    }
}
