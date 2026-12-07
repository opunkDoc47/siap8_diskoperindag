<?php

namespace App\Mail;

use App\Models\Siap_Event;
use App\Models\Siap_Umkm;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class Siap_EventPesertaTerverifikasiMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Siap_Event $event,
        public Siap_Umkm $umkm
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Pendaftaran Disetujui: Calon Peserta Stand Bazar "' . $this->event->name . '" - SIAP UMKM KLU',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'siap_emails.event_peserta_terverifikasi',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
