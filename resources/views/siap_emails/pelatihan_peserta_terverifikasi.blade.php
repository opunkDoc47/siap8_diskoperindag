<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Pelatihan Disetujui - SIAP UMKM KLU</title>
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
                                    ✓ PENDAFTARAN PELATIHAN DISETUJUI (CALON PESERTA)
                                </span>
                            </div>

                            <h2 style="font-size: 20px; font-weight: 700; color: #0f172a; margin: 0 0 16px 0; text-align: center;">
                                Selamat! Pengajuan Pelatihan Anda Telah Disetujui
                            </h2>

                            <p style="font-size: 14px; color: #475569; margin: 0 0 20px 0;">
                                Yth. Bapak/Ibu <strong>{{ $umkm->nama_pemilik }}</strong> (<em>{{ $umkm->nama_usaha }}</em>),<br>
                                Pengajuan keikutsertaan usaha Anda dalam program pelatihan <strong>{{ $pelatihan->judul }}</strong> telah diverifikasi dan disetujui oleh Tim Admin DISKOPERINDAG Kab. Lombok Utara. Anda resmi terdaftar sebagai <strong>Calon Peserta Terpilih</strong>.
                            </p>

                            <!-- Detail Pelatihan Box -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; margin-bottom: 24px; padding: 16px;">
                                <tr>
                                    <td style="padding: 6px 10px; font-size: 13px; color: #64748b; width: 40%;">Program Pelatihan:</td>
                                    <td style="padding: 6px 10px; font-size: 13px; font-weight: 700; color: #003527;">{{ $pelatihan->judul }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 6px 10px; font-size: 13px; color: #64748b;">Waktu Pelaksanaan:</td>
                                    <td style="padding: 6px 10px; font-size: 13px; font-weight: 600; color: #0f172a;">
                                        {{ \Carbon\Carbon::parse($pelatihan->tanggal_pelaksanaan)->translatedFormat('l, d F Y - H:i') }} WITA
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 6px 10px; font-size: 13px; color: #64748b;">Lokasi / Tempat:</td>
                                    <td style="padding: 6px 10px; font-size: 13px; font-weight: 600; color: #0f172a;">{{ $pelatihan->lokasi }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 6px 10px; font-size: 13px; color: #64748b;">Status:</td>
                                    <td style="padding: 6px 10px; font-size: 13px; font-weight: 700; color: #047857;">Calon Peserta Terverifikasi</td>
                                </tr>
                            </table>

                            <!-- Petunjuk Daftar Ulang Box -->
                            <div style="background-color: #fffbeb; border: 1px solid #fde68a; border-radius: 12px; padding: 18px; margin-bottom: 26px;">
                                <h4 style="font-size: 14px; font-weight: 700; color: #92400e; margin: 0 0 8px 0;">
                                    📌 Langkah Selanjutnya: Daftar Ulang &amp; Registrasi Fisik
                                </h4>
                                <p style="font-size: 12px; color: #78350f; margin: 0 0 10px 0; line-height: 1.6;">
                                    Silakan cetak lembar formulir registrasi ulang dan bawa saat menghadiri registrasi pelatihan di Kantor DISKOPERINDAG Lombok Utara atau lokasi kegiatan dengan membawa:
                                </p>
                                <ol style="font-size: 12px; color: #78350f; margin: 0; padding-left: 18px; line-height: 1.7;">
                                    <li>Lembar cetak <strong>Formulir Registrasi Ulang Pelatihan</strong>.</li>
                                    <li>Fotokopi KTP Pemilik Usaha / Peserta yang didelegasikan (1 lembar).</li>
                                    <li>Alat tulis dan perlengkapan pelatihan pendukung.</li>
                                </ol>
                            </div>

                            <!-- Action CTA -->
                            <div style="text-align: center; margin: 25px 0 10px 0;">
                                <a href="{{ route('umkm.pelatihan.formulir', $pelatihan->id) }}" target="_blank" style="display: inline-block; background-color: #003527; color: #ffffff; text-decoration: none; font-size: 14px; font-weight: 700; padding: 12px 28px; border-radius: 10px; box-shadow: 0 2px 6px rgba(0,53,39,0.25);">
                                    Cetak Formulir Daftar Ulang &rarr;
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
