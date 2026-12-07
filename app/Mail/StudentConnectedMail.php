<?php

namespace App\Mail;

use App\Models\GeneralSetting;
use App\Models\Student;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class StudentConnectedMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $parent,
        public Student $student,
        public ?string $plainPassword = null,
        public ?GeneralSetting $generalSetting = null
    ) {
        $this->generalSetting = $generalSetting ?? GeneralSetting::first();
    }

    public function envelope(): Envelope
    {
        $siteTitle = $this->generalSetting?->site_title ?: 'Digital Edu Pay';

        return new Envelope(
            subject: "Student Connected: {$this->student->name} — {$siteTitle}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.student-connected',
        );
    }
}
