<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AuditRequestMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $websiteUrl,
        public string $email
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '✅ Audit Request Received — Builder Ops',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.audit-request',
            with: [
                'websiteUrl' => $this->websiteUrl,
                'userEmail'  => $this->email,
            ]
        );
    }
}