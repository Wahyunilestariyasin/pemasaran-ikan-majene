<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RegistrationOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $otp,
        public string $nama
    ) {}

    public function build()
    {
        return $this->subject('Kode Verifikasi Pendaftaran - Pemasaran Ikan Majene')
            ->view('emails.registration-otp');
    }
}