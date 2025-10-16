<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>E-Ticket #{{ $ticket->id }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 40px;
        }
        .ticket {
            background: white;
            border-radius: 20px;
            padding: 40px;
            max-width: 600px;
            margin: 0 auto;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .header {
            text-align: center;
            border-bottom: 3px dashed #667eea;
            padding-bottom: 30px;
            margin-bottom: 30px;
        }
        .logo {
            font-size: 36px;
            font-weight: bold;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 10px;
        }
        .ticket-title {
            font-size: 24px;
            color: #333;
            margin-bottom: 5px;
        }
        .ticket-id {
            color: #999;
            font-size: 14px;
        }
        .content {
            margin-bottom: 30px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }
        .info-label {
            color: #666;
            font-size: 14px;
        }
        .info-value {
            color: #333;
            font-weight: bold;
            font-size: 16px;
        }
        .qr-section {
            text-align: center;
            padding: 30px;
            background: #f8f9fa;
            border-radius: 15px;
            margin-top: 30px;
        }
        .qr-code {
            margin: 20px 0;
        }
        .qr-text {
            color: #666;
            font-size: 12px;
            margin-top: 15px;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #eee;
            color: #999;
            font-size: 12px;
        }
        .price {
            font-size: 24px;
            color: #667eea;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="ticket">
        <div class="header">
            <div class="logo">🎬 Flixora</div>
            <div class="ticket-title">E-TICKET</div>
            <div class="ticket-id">Ticket ID: #{{ $ticket->id }}</div>
        </div>

        <div class="content">
            <div class="info-row">
                <span class="info-label">Film</span>
                <span class="info-value">{{ $ticket->film->title }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Genre</span>
                <span class="info-value">{{ $ticket->film->genre }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Tanggal</span>
                <span class="info-value">{{ \Carbon\Carbon::parse($ticket->showtime->date)->format('d F Y') }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Waktu</span>
                <span class="info-value">{{ \Carbon\Carbon::parse($ticket->showtime->time)->format('H:i') }} WIB</span>
            </div>
            <div class="info-row">
                <span class="info-label">Studio</span>
                <span class="info-value">{{ $ticket->showtime->studio }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Kursi</span>
                <span class="info-value">{{ $ticket->seat }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Nama</span>
                <span class="info-value">{{ $ticket->user->name }}</span>
            </div>
            <div class="info-row" style="border-bottom: none;">
                <span class="info-label">Total Harga</span>
                <span class="price">Rp {{ number_format($ticket->price, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="qr-section">
            <div style="font-weight: bold; color: #333; margin-bottom: 10px;">Scan QR Code</div>
            <div class="qr-code">
                {!! $qrCodeSvg !!}
            </div>
            <div class="qr-text">
                Tunjukkan QR code ini kepada petugas saat masuk bioskop
            </div>
        </div>

        <div class="footer">
            <p>Terima kasih telah memesan di CineVerse</p>
            <p style="margin-top: 5px;">Dicetak pada: {{ now()->format('d F Y H:i') }}</p>
        </div>
    </div>
</body>
</html>
