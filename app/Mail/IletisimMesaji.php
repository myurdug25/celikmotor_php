<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class IletisimMesaji extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $adi,
        public string $email,
        public string $konu,
        public string $mesaj
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[İletişim Formu] ' . $this->konu,
            replyTo: [$this->email],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.iletisim',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
