
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>Tiket EventHub</title>

    <style>
        @page {
            size: A5 portrait;
            margin: 15px;
        }

        body {
            font-family: "DejaVu Sans", sans-serif;
            color: #17251c;
            margin: 0;
            padding: 0;
            font-size: 10px;
        }

        .ticket-page {
            page-break-after: always;
        }

        .ticket-page:last-child {
            page-break-after: auto;
        }

        .ticket {
            border: 2px solid #176b3a;
        }

        .header {
            background-color: #103d25;
            color: #ffffff;
            text-align: center;
            padding: 18px 10px;
        }

        .brand {
            color: #55e99a;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .header h1 {
            color: #ffffff;
            font-size: 19px;
            margin: 12px 0 5px;
        }

        .header p {
            color: #d1e8d8;
            font-size: 9px;
        }

        .ticket-number {
            border: 1px dashed #55e99a;
            color: #55e99a;
            padding: 8px 15px;
            margin: 12px auto 0;
            font-size: 15px;
            font-weight: bold;
        }

        .status {
            color: #55e99a;
            font-size: 9px;
            font-weight: bold;
            margin-top: 10px;
        }

        .content {
            padding: 15px;
        }

        .details {
            width: 100%;
            border-collapse: collapse;
        }

        .details td {
            width: 50%;
            padding: 8px 6px;
            border-bottom: 1px solid #e1e9e3;
            vertical-align: top;
        }

        .label {
            color: #718276;
            font-size: 8px;
            margin-bottom: 4px;
        }

        .value {
            color: #17251c;
            font-size: 10px;
            font-weight: bold;
        }

        .qr-section {
            text-align: center;
            margin-top: 15px;
        }

        .qr-section h3 {
            color: #176b3a;
            font-size: 11px;
        }

        .qr-image {
            width: 120px;
            height: 120px;
        }

        .qr-section p {
            color: #718276;
            font-size: 8px;
        }

        .footer {
            background-color: #103d25;
            color: #ffffff;
            text-align: center;
            padding: 10px;
            font-size: 8px;
        }
    </style>
</head>

<body>

@php
    $tickets = $tickets ?? collect();
@endphp

@if ($tickets->isNotEmpty())

    @foreach ($tickets as $item)

        @php
            $ticket = $item['ticket'];
            $qrCode = $item['qrCode'] ?? '';
            $qrBase64 = base64_encode($qrCode);
        @endphp

        <div class="ticket-page">
            <div class="ticket">

                <div class="header">
                    <div class="brand">EVENTHUB E-TICKET</div>

                    <h1>{{ $order->event_name }}</h1>

                    <p>OFFICIAL CONCERT ADMISSION TICKET</p>

                    <div class="ticket-number">
                        {{ $ticket->ticket_code }}
                    </div>

                    <div class="status">
                        PEMBAYARAN DISETUJUI
                    </div>
                </div>

                <div class="content">

                    <table class="details">
                        <tr>
                            <td>
                                <div class="label">NAMA PEMBELI</div>
                                <div class="value">
                                    {{ $order->user?->name ?? '-' }}
                                </div>
                            </td>

                            <td>
                                <div class="label">EMAIL PEMBELI</div>
                                <div class="value">
                                    {{ $order->user?->email ?? '-' }}
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <div class="label">KATEGORI TIKET</div>
                                <div class="value">
                                    {{ $order->ticket_category }}
                                </div>
                            </td>

                            <td>
                                <div class="label">KODE TIKET</div>
                                <div class="value">
                                    {{ $ticket->ticket_code }}
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <div class="label">TOTAL PEMBAYARAN</div>
                                <div class="value">
                                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                </div>
                            </td>

                            <td>
                                <div class="label">TANGGAL KONSER</div>
                                <div class="value">
                                    {{ $order->event_date?->translatedFormat('d F Y') ?? '-' }}
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <div class="label">WAKTU KONSER</div>
                                <div class="value">
                                    {{ $order->event_start_time ?? '-' }}
                                    - {{ $order->event_end_time ?? 'Sampai selesai' }}
                                </div>
                            </td>

                            <td>
                                <div class="label">STATUS PEMBAYARAN</div>
                                <div class="value">DISETUJUI</div>
                            </td>
                        </tr>

                        <tr>
                            <td colspan="2">
                                <div class="label">LOKASI KONSER</div>
                                <div class="value">
                                    {{ $order->event_address ?? '-' }}
                                </div>
                            </td>
                        </tr>
                    </table>

                    <div class="qr-section">
                        <h3>SCAN QR CODE TIKET</h3>

                        @if (!empty($qrCode))
                            <img
                                class="qr-image"
                                src="data:{{ $item['qrMime'] ?? 'image/png' }};base64,{{ $qrBase64 }}"
                            >
                        @endif

                        <p>
                            Tunjukkan QR Code ini kepada petugas
                            untuk check-in dan check-out.
                        </p>
                    </div>

                </div>

                <div class="footer">
                    EventHub - Official Concert Ticket
                </div>

            </div>
        </div>

    @endforeach

@else

    <p>Tiket belum tersedia untuk pesanan ini.</p>

@endif

</body>
</html>
