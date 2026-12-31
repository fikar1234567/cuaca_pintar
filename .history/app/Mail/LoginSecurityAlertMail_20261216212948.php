
<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LoginSecurityAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $waktuKejadian,
        public string $alamatIP
    ) {}

    /**
     * Pengaturan subjek email.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Peringatan Keamanan Login - Cuaca Pintar'
        );
    }

    /**
     * Tampilan email peringatan keamanan.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.login-security-alert'
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
