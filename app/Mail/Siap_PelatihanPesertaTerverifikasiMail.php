<?php

namespace App\Mail;

use App\Models\Siap_Pelatihan;
use App\Models\Siap_Umkm;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class Siap_PelatihanPesertaTerverifikasiMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Siap_Pelatihan $pelatihan,
        public Siap_Umkm $umkm
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Pendaftaran Disetujui: Calon Peserta Pelatihan "' . $this->pelatihan->judul . '" - SIAP UMKM KLU',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'siap_emails.pelatihan_peserta_terverifikasi',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
