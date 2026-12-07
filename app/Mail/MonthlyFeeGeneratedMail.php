<?php

namespace App\Mail;

use App\Models\GeneralSetting;
use App\Models\StudentFee;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MonthlyFeeGeneratedMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $parent,
        public StudentFee $fee,
        public ?GeneralSetting $generalSetting = null
    ) {
        $this->generalSetting = $generalSetting ?? GeneralSetting::first();
    }

    public function envelope(): Envelope
    {
        $siteTitle = $this->generalSetting?->site_title ?: 'Digital Edu Pay';

        return new Envelope(
            subject: "Monthly Fee Generated ({$this->fee->month}/{$this->fee->year}) — {$siteTitle}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.monthly-fee-generated',
        );
    }
}
