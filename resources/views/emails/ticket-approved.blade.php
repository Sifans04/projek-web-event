
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket EventHub</title>
</head>

<body style="margin:0;padding:30px;background:#080b09;font-family:Arial,sans-serif;color:#ffffff;">

    @php
        $tickets = $tickets ?? collect();
        $ticketUrl = $ticketUrl ?? '#';
    @endphp

    <div style="max-width:600px;margin:auto;background:#121815;border-radius:16px;padding:30px;">

        <h1 style="color:#39e58c;text-align:center;">
            EVENTHUB
        </h1>

        <h2 style="text-align:center;">
            Pembayaran Berhasil!
        </h2>

        <p>
            Halo <strong>{{ $order->user?->name ?? 'Pembeli EventHub' }}</strong>,
        </p>

        <p>
            Kabar baik! Pembayaran tiket konser kamu sudah disetujui.
            Tiket digital kamu sudah tersedia.
        </p>

        <div style="background:#080b09;padding:20px;border-radius:12px;margin:25px 0;">

            <h3 style="color:#39e58c;margin-top:0;">
                Detail Pesanan
            </h3>

            <p>
                <strong>Nomor Pesanan:</strong>
                {{ $order->ticket_number ?? $order->id }}
            </p>

            <p>
                <strong>Nama Event:</strong>
                {{ $order->event_name }}
            </p>

            <p>
                <strong>Nama Pembeli:</strong>
                {{ $order->user?->name ?? '-' }}
            </p>

            <p>
                <strong>Jumlah Tiket:</strong>
                {{ $order->quantity }}
            </p>

            <p>
                <strong>Kategori:</strong>
                {{ $order->ticket_category }}
            </p>

            <hr style="border:0;border-top:1px solid #344139;margin:20px 0;">

            <h3 style="color:#39e58c;">
                Daftar Tiket Individual
            </h3>

            @if ($tickets->isNotEmpty())

                @foreach ($tickets as $ticket)

                    <div style="padding:12px;margin:10px 0;background:#18231c;border-radius:8px;">

                        <p style="margin:0;color:#39e58c;font-weight:bold;">
                            {{ $ticket->ticket_code }}
                        </p>

                        <p style="margin:6px 0 0;font-size:12px;color:#d1e8d8;">
                            QR Code tersedia pada lampiran PDF.
                        </p>

                    </div>

                @endforeach

            @else

                <p style="color:#d1e8d8;">
                    Tiket sedang diproses.
                </p>

            @endif

        </div>

        <p style="text-align:center;">

            <a href="{{ $ticketUrl }}"
               style="display:inline-block;background:#39e58c;color:#080b09;text-decoration:none;padding:15px 25px;border-radius:8px;font-weight:bold;">
                LIHAT TIKET SAYA
            </a>

        </p>

        <p>
            File PDF tiket juga sudah dilampirkan pada email ini.
            Setiap tiket memiliki QR Code yang berbeda. Simpan PDF
            dan tunjukkan QR tiket masing-masing kepada petugas.
        </p>

        <p style="color:#39e58c;text-align:center;margin-top:35px;">
            Terima kasih telah menggunakan EventHub!
        </p>

    </div>

</body>
</html>