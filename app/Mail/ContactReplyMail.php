<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactReplyMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $body;
    public string $contactName;
    public string $subjectLine;

    public function __construct(string $contactName, string $body, string $subjectLine = 'Balasan Kontak')
    {
        $this->contactName = $contactName;
        $this->body = $body;
        $this->subjectLine = $subjectLine;
    }

    // Define the email envelope
    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->subjectLine);
    }

    // Define the email content
    public function content(): Content
    {
        return new Content(
            view: 'emails.contact_reply',
            with: [
                'name' => $this->contactName,
                'body' => $this->body,
                'appName' => config('app.name'),
            ]
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
