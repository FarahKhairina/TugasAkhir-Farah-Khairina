<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Reset Password</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            background: #4a90e2;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 5px 5px 0 0;
        }

        .content {
            background: #f9f9f9;
            padding: 30px;
            border-radius: 0 0 5px 5px;
        }

        .reset-code {
            background: #4a90e2;
            color: white;
            font-size: 24px;
            font-weight: bold;
            text-align: center;
            padding: 20px;
            margin: 20px 0;
            border-radius: 5px;
            letter-spacing: 5px;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            color: #666;
            font-size: 12px;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>Reset Password</h1>
    </div>

    <div class="content">
        <p>Halo <strong>{{ $userName }}</strong>,</p>

        <p>Kami menerima permintaan untuk mereset password akun Anda di Parfume BgOne.</p>

        <p>Berikut adalah kode verifikasi untuk reset password Anda:</p>

        <div class="reset-code">
            {{ $resetCode }}
        </div>

        <p><strong>Penting:</strong></p>
        <ul>
            <li>Kode ini hanya berlaku selama 60 menit</li>
            <li>Jangan bagikan kode ini kepada siapapun</li>
            <li>Jika Anda tidak meminta reset password, abaikan email ini</li>
        </ul>

        <p>Jika Anda memiliki pertanyaan, silakan hubungi tim support kami.</p>

        <p>Terima kasih,<br>
            <strong>Parfume BgOne</strong>
        </p>
    </div>

    <div class="footer">
        <p>Email ini dikirim secara otomatis, mohon tidak membalas email ini.</p>
    </div>
</body>

</html>
