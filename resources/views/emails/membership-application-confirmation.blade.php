<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Konfirmasi Pendaftaran Pramuka USU</title>
</head>
<body style="margin:0;background:#f5f0e8;color:#292524;font-family:Arial,Helvetica,sans-serif;line-height:1.6;padding:24px;">
    <main style="max-width:640px;margin:0 auto;background:#fff;border:1px solid #eadfd5;border-radius:16px;overflow:hidden;">
        <header style="background:#3e271a;color:#fff;padding:24px 28px;">
            <p style="margin:0;color:#e8c867;font-size:12px;font-weight:bold;letter-spacing:2px;text-transform:uppercase;">Pramuka Universitas Sumatera Utara</p>
            <h1 style="margin:8px 0 0;font-size:24px;">Form pendaftaran telah diterima</h1>
        </header>
        <section style="padding:26px 28px;">
            <p style="margin-top:0;">Halo {{ $application->name }},</p>
            <p>Terima kasih. Form pendaftaran Anda sudah kami terima dan akan ditinjau oleh admin. Berikut ringkasan data yang Anda kirim:</p>
            <table role="presentation" style="width:100%;border-collapse:collapse;margin:20px 0;">
                <tbody>
                    <tr><th align="left" style="width:38%;padding:10px;border-bottom:1px solid #eee7e0;color:#6b5546;">Nama lengkap</th><td style="padding:10px;border-bottom:1px solid #eee7e0;">{{ $application->name }}</td></tr>
                    <tr><th align="left" style="padding:10px;border-bottom:1px solid #eee7e0;color:#6b5546;">Email</th><td style="padding:10px;border-bottom:1px solid #eee7e0;">{{ $application->email }}</td></tr>
                    <tr><th align="left" style="padding:10px;border-bottom:1px solid #eee7e0;color:#6b5546;">Tempat, tanggal lahir</th><td style="padding:10px;border-bottom:1px solid #eee7e0;">{{ $application->birth_place }}, {{ $application->birth_date?->format('d/m/Y') }}</td></tr>
                    <tr><th align="left" style="padding:10px;border-bottom:1px solid #eee7e0;color:#6b5546;">Nomor HP/WhatsApp</th><td style="padding:10px;border-bottom:1px solid #eee7e0;">{{ $application->phone }}</td></tr>
                    <tr><th align="left" style="padding:10px;border-bottom:1px solid #eee7e0;color:#6b5546;">Status pendidikan</th><td style="padding:10px;border-bottom:1px solid #eee7e0;">{{ $application->applicantTypeLabel() }}</td></tr>
                    @if (filled($application->other_college))
                        <tr><th align="left" style="padding:10px;border-bottom:1px solid #eee7e0;color:#6b5546;">Perguruan tinggi</th><td style="padding:10px;border-bottom:1px solid #eee7e0;">{{ $application->other_college }}</td></tr>
                    @endif
                </tbody>
            </table>
            <h2 style="margin:24px 0 4px;font-size:17px;color:#3e271a;">Kontak admin pendaftaran</h2>
            <p style="margin:0;">{{ $adminName }}</p>
            @if (filled($adminEmail))
                <p style="margin:4px 0;"><a href="mailto:{{ $adminEmail }}" style="color:#5d4037;">{{ $adminEmail }}</a></p>
            @endif
            @if (filled($adminPhone))
                @php
                    $adminPhoneDigits = preg_replace('/\D+/', '', $adminPhone);
                    if (str_starts_with($adminPhoneDigits, '0')) {
                        $adminPhoneDigits = '62'.substr($adminPhoneDigits, 1);
                    }
                @endphp
                <p style="margin:4px 0;"><a href="https://wa.me/{{ $adminPhoneDigits }}" style="color:#5d4037;">WhatsApp: {{ $adminPhone }}</a></p>
            @endif
            <p style="margin:24px 0 0;color:#6b7280;font-size:13px;">Email ini dikirim otomatis. Mohon jangan membalas email ini.</p>
        </section>
    </main>
</body>
</html>
