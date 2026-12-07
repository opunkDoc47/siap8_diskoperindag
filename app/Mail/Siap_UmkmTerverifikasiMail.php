<?php

namespace App\Mail;

use App\Models\Siap_Umkm;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class Siap_UmkmTerverifikasiMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Siap_Umkm $umkm
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Selamat! Akun Usaha "' . $this->umkm->nama_usaha . '" Telah Terverifikasi - SIAP UMKM KLU',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'siap_emails.umkm_terverifikasi',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
