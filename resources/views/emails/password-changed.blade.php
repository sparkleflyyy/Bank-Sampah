<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Berhasil Diubah</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f7fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #f4f7fa; padding: 40px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
                    
                    {{-- Header --}}
                    <tr>
                        <td style="background: linear-gradient(135deg, #16a34a 0%, #15803d 100%); padding: 32px 40px; text-align: center;">
                            <h1 style="color: #ffffff; margin: 0; font-size: 22px; font-weight: 700; letter-spacing: 0.5px;">
                                ♻️ Bank Sampah Digital
                            </h1>
                        </td>
                    </tr>

                    {{-- Body --}}
                    <tr>
                        <td style="padding: 40px;">
                            <h2 style="color: #1f2937; margin: 0 0 8px 0; font-size: 20px; font-weight: 700;">
                                Password Berhasil Diubah
                            </h2>
                            <p style="color: #6b7280; margin: 0 0 24px 0; font-size: 14px;">
                                Notifikasi keamanan akun Anda
                            </p>

                            <p style="color: #374151; font-size: 15px; line-height: 1.6; margin: 0 0 20px 0;">
                                Halo <strong>{{ $user->name }}</strong>,
                            </p>

                            <p style="color: #374151; font-size: 15px; line-height: 1.6; margin: 0 0 20px 0;">
                                Kami ingin memberitahukan bahwa password akun Anda pada <strong>Bank Sampah Digital</strong> telah berhasil diubah.
                            </p>

                            {{-- Info Box --}}
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin: 0 0 24px 0;">
                                <tr>
                                    <td style="background-color: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 20px;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="color: #6b7280; font-size: 13px; padding-bottom: 8px;">Nama Akun</td>
                                                <td style="color: #1f2937; font-size: 13px; font-weight: 600; text-align: right; padding-bottom: 8px;">{{ $user->name }}</td>
                                            </tr>
                                            <tr>
                                                <td style="color: #6b7280; font-size: 13px; padding-bottom: 8px;">Email</td>
                                                <td style="color: #1f2937; font-size: 13px; font-weight: 600; text-align: right; padding-bottom: 8px;">{{ $user->email }}</td>
                                            </tr>
                                            <tr>
                                                <td style="color: #6b7280; font-size: 13px;">Waktu Perubahan</td>
                                                <td style="color: #1f2937; font-size: 13px; font-weight: 600; text-align: right;">{{ $changedAt }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            {{-- Warning Box --}}
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin: 0 0 24px 0;">
                                <tr>
                                    <td style="background-color: #fef3c7; border: 1px solid #fde68a; border-radius: 8px; padding: 16px 20px;">
                                        <p style="color: #92400e; font-size: 14px; line-height: 1.6; margin: 0;">
                                            ⚠️ <strong>Jika Anda tidak merasa melakukan perubahan ini</strong>, segera hubungi admin Bank Sampah Digital untuk mengamankan akun Anda.
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            <p style="color: #6b7280; font-size: 13px; line-height: 1.6; margin: 0;">
                                Email ini dikirim secara otomatis oleh sistem. Mohon tidak membalas email ini.
                            </p>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td style="background-color: #f9fafb; padding: 24px 40px; border-top: 1px solid #e5e7eb; text-align: center;">
                            <p style="color: #9ca3af; font-size: 12px; margin: 0;">
                                &copy; {{ date('Y') }} Bank Sampah Digital. Semua hak dilindungi.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
