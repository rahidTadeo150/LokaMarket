<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AdminPasswordVerificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $kode
    ) {}

    public function build()
    {
        return $this
            ->subject('Kode Verifikasi Ganti Password - LokaMarket')
            ->view('email.admin-password-verification');
    }
}
