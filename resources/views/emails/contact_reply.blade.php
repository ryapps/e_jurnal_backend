<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $appName }} - Balasan Kontak</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f7f7f7; padding:16px; }
        .container { background:#ffffff; padding:24px; border-radius:8px; }
        h1 { font-size:18px; margin-bottom:12px; }
        p { line-height:1.5; }
        .html-text { margin:16px 0; }
        .html-text p { margin:8px 0; }
        .html-text ul, .html-text ol { padding-left:24px; }
        .html-text a { color:#0066cc; }
        .footer { margin-top:24px; font-size:12px; color:#666; }
    </style>
</head>
<body>
<div class="container">
    <h1>Halo {{ $name }},</h1>
    <div class="html-text">
        @php
            $content = $body;
            $limit = null; 

            if ($limit && mb_strlen(strip_tags($content)) > $limit) {
                $content = mb_substr($content, 0, $limit) . '...';
            }
        @endphp
        {!! $content !!}
    </div>
    <p>Terima kasih telah menghubungi kami.</p>
    <div class="footer">Email ini dikirim otomatis oleh sistem {{ $appName }}.</div>
</div>
</body>
</html>