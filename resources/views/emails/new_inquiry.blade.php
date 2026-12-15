<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Permintaan Penawaran Baru</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #090d16; color: #f8fafc; padding: 20px;">
    <div style="max-width: 600px; margin: 0 auto; background-color: #111827; border: 1px solid #1f2937; border-radius: 12px; padding: 30px;">
        
        <div style="text-align: center; border-bottom: 1px solid #1f2937; padding-bottom: 20px; margin-bottom: 20px;">
            <h2 style="color: #fbbf24; margin: 0;">WHISNEER Systems</h2>
            <p style="font-size: 12px; color: #9ca3af; text-transform: uppercase; letter-spacing: 1px; margin-top: 5px;">Notifikasi Sistem Kendali Industri</p>
        </div>

        <p style="font-size: 14px; color: #d1d5db;">Halo Tim Admin,</p>
        <p style="font-size: 14px; color: #d1d5db;">Anda menerima permintaan penawaran proyek baru melalui situs web WHISNEER. Berikut adalah detail klien:</p>

        <div style="background-color: #030712; border: 1px solid #1f2937; border-radius: 8px; padding: 20px; margin: 20px 0;">
            <p style="margin: 8px 0; font-size: 14px;"><strong>Nama Pengirim:</strong> <span style="color: #ffffff;">{{ $contactMessage->name }}</span></p>
            <p style="margin: 8px 0; font-size: 14px;"><strong>Perusahaan / Instansi:</strong> <span style="color: #fbbf24; font-weight: bold;">{{ $contactMessage->company }}</span></p>
            <p style="margin: 8px 0; font-size: 14px;"><strong>Email Bisnis:</strong> <a href="mailto:{{ $contactMessage->email }}" style="color: #60a5fa;">{{ $contactMessage->email }}</a></p>
            <p style="margin: 8px 0; font-size: 14px;"><strong>Waktu Masuk:</strong> <span style="color: #9ca3af;">{{ $contactMessage->created_at->format('d M Y, H:i') }} WIB</span></p>
            
            <div style="margin-top: 15px; border-top: 1px solid #1f2937; pt-15;">
                <p style="font-size: 13px; color: #9ca3af; margin-bottom: 5px;"><strong>Detail Kebutuhan / Spesifikasi Proyek:</strong></p>
                <p style="font-size: 14px; color: #f3f4f6; background-color: #111827; padding: 12px; border-radius: 6px; margin: 0; line-height: 1.5;">
                    {{ $contactMessage->message }}
                </p>
            </div>
        </div>

        <div style="text-align: center; margin-top: 30px;">
            <a href="{{ route('admin.messages') }}" style="background-color: #fbbf24; color: #030712; padding: 12px 25px; border-radius: 8px; font-weight: bold; text-decoration: none; font-size: 14px; display: inline-block;">
                Buka Dashboard Admin
            </a>
        </div>

        <p style="font-size: 11px; color: #6b7280; text-align: center; margin-top: 30px; border-top: 1px solid #1f2937; padding-top: 15px;">
            Email otomatis ini digenerasikan oleh sistem WHISNEER Industrial Control Systems.
        </p>

    </div>
</body>
</html>