<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $subjectLine }}</title>
</head>
<body style="margin:0;background:#f7f3eb;padding:24px;font-family:Arial,sans-serif;color:#30251e;">
    <main style="max-width:680px;margin:0 auto;background:#fff;border:1px solid #e8ddd0;border-radius:16px;overflow:hidden;">
        <header style="padding:20px 26px;background:#3e271a;color:#fff;font-size:18px;font-weight:700;">
            Pramuka Universitas Sumatera Utara
        </header>
        <section style="padding:28px 26px;line-height:1.65;overflow-wrap:anywhere;">
            <h1 style="margin:0 0 20px;font-size:22px;line-height:1.3;">{{ $subjectLine }}</h1>
            <div>{!! $bodyHtml !!}</div>
        </section>
        <footer style="padding:16px 26px;border-top:1px solid #eee5dc;color:#76685d;font-size:12px;">
            Email resmi dari Pramuka USU. Kotak email ini tidak menerima balasan.
        </footer>
    </main>
</body>
</html>
