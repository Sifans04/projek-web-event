
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>E-Ticket | EventHub</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #080d0b;
            color: #ffffff;
            min-height: 100vh;
            padding: 40px 20px;
        }

        .container {
            max-width: 750px;
            margin: auto;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 30px;
            font-weight: 800;
            color: #39e58c;
        }

        .header p {
            color: #a7b5ad;
            margin-top: 8px;
        }

        .ticket {
            background: #111b15;
            border: 1px solid #294b36;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 15px 45px rgba(0,0,0,.35);
        }

        .ticket-top {
            background: linear-gradient(135deg, #123b25, #071b10);
            padding: 30px;
            text-align: center;
        }

        .ticket-top .brand {
            color: #39e58c;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 3px;
        }

        .ticket-top h2 {
            font-size: 28px;
            margin-top: 15px;
        }

        .ticket-top p {
            color: #c5d5ca;
            margin-top: 8px;
        }

        .ticket-number {
            display: inline-block;
            margin-top: 22px;
            padding: 10px 25px;
            border: 1px dashed #39e58c;
            border-radius: 10px;
            color: #39e58c;
            font-size: 23px;
            font-weight: 800;
            letter-spacing: 3px;
        }

        .ticket-body {
            padding: 30px;
        }

        .details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px;
        }

        .detail small {
            display: block;
            color: #8da397;
            font-size: 12px;
            margin-bottom: 6px;
        }

        .detail strong {
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .divider {
            border-top: 1px dashed #45614e;
            margin: 28px 0;
        }

        .qr-section {
            text-align: center;
        }

        .qr-section h3 {
            color: #39e58c;
            margin-bottom: 12px;
        }

        .qr-box {
            display: inline-flex;
            background: white;
            padding: 14px;
            border-radius: 12px;
            max-width: 100%;
        }

        .qr-box svg {
            display: block;
            width: 220px;
            max-width: 100%;
            height: auto;
        }

        .qr-section p {
            color: #9cac9f;
            font-size: 12px;
            margin-top: 12px;
        }

        .status {
            display: inline-block;
            margin-top: 15px;
            background: #123d27;
            color: #39e58c;
            padding: 7px 16px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
        }

        .actions {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }

        .btn {
            flex: 1;
            text-align: center;
            text-decoration: none;
            padding: 14px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 13px;
            transition: .2s;
        }

        .btn-primary {
            background: #39e58c;
            color: #07150d;
        }

        .btn-secondary {
            border: 1px solid #39e58c;
            color: #39e58c;
        }

        .btn:hover {
            opacity: .85;
            transform: translateY(-2px);
        }

        .footer {
            text-align: center;
            color: #738278;
            font-size: 11px;
            margin-top: 25px;
        }

        @media (max-width: 550px) {
            .details {
                grid-template-columns: 1fr;
                gap: 18px;
            }

            .actions {
                flex-direction: column;
            }

            .ticket-top h2 {
                font-size: 23px;
            }

            .ticket-body {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>EVENTHUB</h1>
        <p>Tiket konser digital kamu sudah tersedia!</p>
    </div>

    <div class="ticket">

        <div class="ticket-top">
            <div class="brand">EVENTHUB E-TICKET</div>

            <h2>{{ $order->event_name }}</h2>

            <p>Official Concert Admission Ticket</p>

            <div class="ticket-number">
                #{{ $order->ticket_number }}
            </div>

            <div>
                <span class="status">PEMBAYARAN DISETUJUI</span>
            </div>
        </div>

        <div class="ticket-body">

            <div class="details">

                <div class="detail">
                    <small>Nama Pembeli</small>
                    <strong>{{ $order->user?->name ?? '-' }}</strong>
                </div>

                <div class="detail">
                    <small>Email Pembeli</small>
                    <strong>{{ $order->user?->email ?? '-' }}</strong>
                </div>

                <div class="detail">
                    <small>Kategori Tiket</small>
                    <strong>{{ $order->ticket_category }}</strong>
                </div>

                <div class="detail">
                    <small>Jumlah Tiket</small>
                    <strong>{{ $order->quantity }} Tiket</strong>
                </div>

                <div class="detail">
                    <small>Total Pembayaran</small>
                    <strong>Rp {{ number_format($order->total_price, 0, ',', '.') }}</strong>
                </div>

                <div class="detail">
                    <small>Tanggal Konser</small>
                    <strong>
                        {{ $order->event_date?->translatedFormat('d F Y') ?? '-' }}
                    </strong>
                </div>

                <div class="detail">
                    <small>Waktu Konser</small>
                    <strong>
                        {{ $order->event_start_time ?? '-' }}
                        -
                        {{ $order->event_end_time ?? 'Sampai selesai' }}
                    </strong>
                </div>

                <div class="detail">
                    <small>Lokasi Konser</small>
                    <strong>{{ $order->event_address ?? '-' }}</strong>
                </div>

            </div>

            <div class="divider"></div>

            <div class="qr-section">

                <h3>SCAN QR CODE</h3>

                <div class="qr-box">
                    {!! $qrCode !!}
                </div>

                <p>
                    Tunjukkan QR Code ini kepada petugas saat memasuki area konser.
                </p>

            </div>

        </div>

    </div>

    <div class="actions">

        <a href="{{ $pdfUrl }}" class="btn btn-primary">
            DOWNLOAD TIKET PDF
        </a>

        <a href="{{ route('dashboard') }}" class="btn btn-secondary">
            KEMBALI KE DASHBOARD
        </a>

    </div>

    <div class="footer">
        © {{ date('Y') }} EventHub. All Rights Reserved.
    </div>

</div>

</body>
</html>
