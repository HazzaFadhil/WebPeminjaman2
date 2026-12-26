<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MalasngodingEmail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $nama = 'Fadhil Hazza',
        public string $website = 'www.malasngoding.com',
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Tes Kirim Email dari Laravel',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emailku',
        );
    }
}
