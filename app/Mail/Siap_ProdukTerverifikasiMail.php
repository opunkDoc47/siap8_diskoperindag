<?php

namespace App\Mail;

use App\Models\Siap_Produk;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class Siap_ProdukTerverifikasiMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Siap_Produk $produk
    ) {}

    public function envelope(): Envelope
    {
        $namaUsaha = $this->produk->umkm?->nama_usaha ?? 'UMKM';
        return new Envelope(
            subject: 'Produk Disetujui: "' . $this->produk->nama_produk . '" Telah Tayang di Katalog SIAP UMKM KLU',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'siap_emails.produk_terverifikasi',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
