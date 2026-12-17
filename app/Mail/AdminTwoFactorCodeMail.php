<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminTwoFactorCodeMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $code,
        public int $expiryMinutes = 10
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(
                config('auth.two_factor.from_address', 'wsys@wkp.co.jp'),
                config('auth.two_factor.from_name', 'WKPシステム')
            ),
            subject: '【WKPシステム】管理者ログイン認証コードのご案内',
        );
    }

    public function content(): Content
    {
        return new Content(
            text: 'emails.admin.two-factor-code-text',
        );
    }
}
