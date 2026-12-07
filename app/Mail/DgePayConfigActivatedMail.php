<?php

namespace App\Mail;

use App\Models\DgePaySetting;
use App\Models\GeneralSetting;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DgePayConfigActivatedMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public DgePaySetting $dgePaySetting,
        public ?GeneralSetting $generalSetting = null
    ) {
        $this->generalSetting = $generalSetting ?? GeneralSetting::first();
    }

    public function envelope(): Envelope
    {
        $siteTitle = $this->generalSetting?->site_title ?: 'Digital Edu Pay';

        return new Envelope(
            subject: "DGePay Payment Gateway Configured — {$siteTitle}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.dgepay-config-activated',
        );
    }
}
