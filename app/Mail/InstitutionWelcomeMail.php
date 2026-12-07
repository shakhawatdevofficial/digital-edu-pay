<?php

namespace App\Mail;

use App\Models\GeneralSetting;
use App\Models\Institution;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InstitutionWelcomeMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public Institution $institution,
        public User $adminUser,
        public string $plainPassword,
        public ?GeneralSetting $generalSetting = null
    ) {
        $this->generalSetting = $generalSetting ?? GeneralSetting::first();
    }

    public function envelope(): Envelope
    {
        $siteTitle = $this->generalSetting?->site_title ?: 'Digital Edu Pay';

        return new Envelope(
            subject: "Welcome to {$siteTitle} — {$this->institution->name} Account Created",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.institution-welcome',
        );
    }
}
