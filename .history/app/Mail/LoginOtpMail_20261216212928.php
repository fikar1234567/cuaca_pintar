
<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LoginOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $kodeOTP,
        public int $masaBerlaku = 5
    ) {}

    /**
     * Pengaturan subjek email.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Kode Verifikasi OTP - Cuaca Pintar'
        );
    }

    /**
     * Tampilan email OTP.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.login-otp'
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
