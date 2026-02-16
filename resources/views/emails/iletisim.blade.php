<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .card { background: #f8f9fa; border-radius: 12px; padding: 24px; margin-bottom: 16px; }
        .label { font-weight: 600; color: #666; font-size: 0.9rem; }
        .value { margin-top: 4px; }
        hr { border: none; border-top: 1px solid #e0e0e0; margin: 20px 0; }
        .footer { font-size: 0.85rem; color: #888; }
    </style>
</head>
<body>
    <div class="container">
        <p><strong>Web sitesi iletişim formundan yeni bir mesaj alındı.</strong></p>
        <div class="card">
            <p><span class="label">Ad Soyad:</span><br><span class="value">{{ $adi }}</span></p>
            <p><span class="label">E-posta:</span><br><span class="value"><a href="mailto:{{ $email }}">{{ $email }}</a></span></p>
            <p><span class="label">Konu:</span><br><span class="value">{{ $konu }}</span></p>
            <hr>
            <p><span class="label">Mesaj:</span></p>
            <p class="value" style="white-space: pre-wrap;">{{ $mesaj }}</p>
        </div>
        <p class="footer">Bu e-posta {{ config('app.name') }} iletişim formu üzerinden gönderilmiştir.</p>
    </div>
</body>
</html>
