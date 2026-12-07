<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akun UMKM Terverifikasi - SIAP UMKM KLU</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f6f8; font-family: 'Segoe UI', Arial, sans-serif; color: #1e293b; line-height: 1.6;">

    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #f4f6f8; padding: 30px 15px;">
        <tr>
            <td align="center">
                <!-- Main Card Container -->
                <table role="presentation" width="100%" max-width="600" cellspacing="0" cellpadding="0" border="0" style="max-width: 600px; background-color: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.06); border: 1px solid #e2e8f0;">
                    
                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #003527 0%, #064e3b 100%); padding: 32px 30px; text-align: center;">
                            <h1 style="color: #ffffff; font-size: 20px; font-weight: 700; margin: 0 0 6px 0; letter-spacing: 0.5px;">SIAP UMKM KAB. LOMBOK UTARA</h1>
                            <p style="color: #bbf7d0; font-size: 12px; margin: 0; text-transform: uppercase; letter-spacing: 1px;">Dinas Koperasi, UKM, Perindustrian dan Perdagangan</p>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td style="padding: 36px 30px 30px 30px;">
                            
                            <!-- Success Badge -->
                            <div style="text-align: center; margin-bottom: 24px;">
                                <span style="display: inline-block; background-color: #ecfdf5; color: #047857; font-weight: 700; font-size: 12px; padding: 6px 14px; border-radius: 9999px; border: 1px solid #a7f3d0;">
                                    ✓ AKUN RESMI TERVERIFIKASI
                                </span>
                            </div>

                            <h2 style="font-size: 20px; font-weight: 700; color: #0f172a; margin: 0 0 16px 0; text-align: center;">
                                Selamat, Akun Usaha Anda Telah Disetujui!
                            </h2>

                            <p style="font-size: 14px; color: #475569; margin: 0 0 20px 0;">
                                Yth. Bapak/Ibu <strong>{{ $umkm->nama_pemilik }}</strong>,<br>
                                Pengajuan pendaftaran usaha <strong>{{ $umkm->nama_usaha }}</strong> telah berhasil ditinjau dan dinyatakan <strong>Lolos Verifikasi</strong> oleh Tim Admin DISKOPERINDAG Kab. Lombok Utara.
                            </p>

                            <!-- Detail Box -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; margin-bottom: 24px; padding: 16px;">
                                <tr>
                                    <td style="padding: 6px 10px; font-size: 13px; color: #64748b; width: 40%;">Nama Usaha:</td>
                                    <td style="padding: 6px 10px; font-size: 13px; font-weight: 600; color: #0f172a;">{{ $umkm->nama_usaha }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 6px 10px; font-size: 13px; color: #64748b;">Pemilik:</td>
                                    <td style="padding: 6px 10px; font-size: 13px; font-weight: 600; color: #0f172a;">{{ $umkm->nama_pemilik }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 6px 10px; font-size: 13px; color: #64748b;">Kecamatan:</td>
                                    <td style="padding: 6px 10px; font-size: 13px; font-weight: 600; color: #0f172a;">Kec. {{ $umkm->kecamatan }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 6px 10px; font-size: 13px; color: #64748b;">Sektor Usaha:</td>
                                    <td style="padding: 6px 10px; font-size: 13px; font-weight: 600; color: #0f172a;">{{ $umkm->sektor_usaha }}</td>
                                </tr>
                            </table>

                            <h3 style="font-size: 14px; font-weight: 700; color: #0f172a; margin: 0 0 12px 0;">
                                Fitur yang Telah Aktif untuk Anda:
                            </h3>
                            <ul style="margin: 0 0 28px 0; padding-left: 20px; font-size: 13px; color: #334155; line-height: 1.8;">
                                <li><strong>Display Toko Publik:</strong> Profil usaha Anda kini tayang dan dapat diakses pembeli di katalog publik SIAP UMKM.</li>
                                <li><strong>Pengelolaan Produk:</strong> Anda sudah dapat menambahkan foto, deskripsi, harga, dan legalitas produk.</li>
                                <li><strong>Partisipasi Event &amp; Bazar:</strong> Anda dapat mendaftarkan usaha pada agenda bazar resmi daerah.</li>
                                <li><strong>Program Pelatihan:</strong> Akses penuh pendaftaran pelatihan pembinaan UMKM DISKOPERINDAG.</li>
                            </ul>

                            <!-- Action CTA -->
                            <div style="text-align: center; margin: 30px 0 10px 0;">
                                <a href="{{ route('umkm.login') }}" target="_blank" style="display: inline-block; background-color: #003527; color: #ffffff; text-decoration: none; font-size: 14px; font-weight: 700; padding: 12px 28px; border-radius: 10px; box-shadow: 0 2px 6px rgba(0,53,39,0.25);">
                                    Masuk ke Dashboard UMKM &rarr;
                                </a>
                            </div>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f8fafc; border-top: 1px solid #e2e8f0; padding: 20px 30px; text-align: center;">
                            <p style="font-size: 11px; color: #94a3b8; margin: 0 0 4px 0;">
                                Email ini dikirim otomatis oleh SIAP UMKM Kabupaten Lombok Utara.
                            </p>
                            <p style="font-size: 11px; color: #94a3b8; margin: 0;">
                                &copy; {{ date('Y') }} Dinas Koperasi, Usaha Kecil Menengah, Perindustrian dan Perdagangan Kab. Lombok Utara.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>

</body>
</html>
