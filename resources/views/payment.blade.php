
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Pembayaran | EventHub</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #080b0a;
            color: white;
            min-height: 100vh;
            padding: 30px 20px;
        }

        .container {
            width: 100%;
            max-width: 850px;
            margin: auto;
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 20px;
            background: #1b2420;
            border: 1px solid #344b3e;
            border-radius: 10px;
            color: white;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            margin-bottom: 25px;
        }

        .back-button:hover {
            background: #263c30;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 32px;
            font-weight: 800;
            color: #39e879;
        }

        .header p {
            color: #a6b4aa;
            margin-top: 8px;
        }

        .card {
            background: #111815;
            border: 1px solid #26372d;
            border-radius: 18px;
            padding: 28px;
            margin-bottom: 22px;
        }

        .card h2 {
            font-size: 19px;
            margin-bottom: 20px;
        }

        .detail {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 12px 0;
            border-bottom: 1px solid #26332b;
            font-size: 14px;
        }

        .detail span:first-child {
            color: #a6b4aa;
        }

        .detail span:last-child {
            text-align: right;
            font-weight: 600;
        }

        .total {
            color: #39e879;
            font-size: 19px;
            font-weight: 800;
        }

        .qr-section {
            text-align: center;
        }

        .qr-section p {
            color: #a6b4aa;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .qr-box {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            padding: 18px;
            background: white;
            border-radius: 14px;
            margin-bottom: 18px;
        }

        .qr-box svg {
            display: block;
            width: 220px;
            height: 220px;
            pointer-events: none;
        }

        .notice {
            background: #17271d;
            border: 1px solid #2e6841;
            padding: 15px;
            border-radius: 12px;
            color: #b8f5c9;
            font-size: 13px;
            line-height: 1.7;
            margin-top: 15px;
        }

        .status {
            display: inline-block;
            padding: 7px 15px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
        }

        .status.pending {
            background: #493b16;
            color: #ffda70;
        }

        .status.approved {
            background: #173e27;
            color: #39e879;
        }

        .status.rejected {
            background: #491d1d;
            color: #ff8585;
        }

        .upload-card p {
            color: #a6b4aa;
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 15px;
        }

        .file-input {
            width: 100%;
            padding: 15px;
            background: #080f0b;
            border: 1px dashed #39e879;
            border-radius: 12px;
            color: white;
            font-family: inherit;
            cursor: pointer;
        }

        .file-input::file-selector-button {
            background: #39e879;
            color: #07110a;
            border: none;
            border-radius: 7px;
            padding: 9px 13px;
            font-family: inherit;
            font-weight: 700;
            margin-right: 12px;
            cursor: pointer;
        }

        .preview-container {
            display: none;
            margin-top: 20px;
            text-align: center;
        }

        .preview-container img {
            max-width: 100%;
            max-height: 350px;
            border-radius: 12px;
            border: 1px solid #344b3e;
            object-fit: contain;
        }

        .preview-container p {
            margin-top: 10px;
            font-size: 12px;
            color: #39e879;
        }

        .proof-image {
            display: block;
            width: 100%;
            max-height: 350px;
            object-fit: contain;
            border-radius: 12px;
            margin-top: 15px;
            border: 1px solid #344b3e;
            background: #080b0a;
        }

        .upload-button {
            display: block;
            width: 100%;
            padding: 15px;
            background: #39e879;
            color: #07110a;
            border: none;
            border-radius: 12px;
            font-family: inherit;
            font-size: 15px;
            font-weight: 800;
            cursor: pointer;
            margin-top: 20px;
        }

        .upload-button:hover {
            background: #26ce65;
        }

        .upload-button:disabled {
            opacity: .5;
            cursor: not-allowed;
        }

        .alert {
            padding: 14px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 13px;
            line-height: 1.7;
        }

        .alert.success {
            background: #173e27;
            border: 1px solid #39e879;
            color: #b8f5c9;
        }

        .alert.error {
            background: #491d1d;
            border: 1px solid #b94a4a;
            color: #ffc2c2;
        }

        .bottom-button {
            display: block;
            width: 100%;
            padding: 15px;
            background: #39e879;
            color: #07110a;
            border: none;
            border-radius: 12px;
            font-family: inherit;
            font-size: 15px;
            font-weight: 800;
            cursor: pointer;
            margin-top: 20px;
        }

        .bottom-button:hover {
            background: #26ce65;
        }

        @media (max-width: 600px) {
            .header h1 {
                font-size: 25px;
            }

            .card {
                padding: 20px;
            }

            .qr-box svg {
                width: 190px;
                height: 190px;
            }

            .detail {
                font-size: 12px;
            }
        }
    </style>
</head>

<body>

<main class="container">

    <button type="button" class="back-button" onclick="goToDashboard()">
        ← Kembali ke Dashboard
    </button>

    <header class="header">
        <h1>EVENTHUB</h1>
        <p>Selesaikan pembayaran tiket konser kamu!</p>
    </header>

    @if (session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert error">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert error">
            <strong>Terjadi kesalahan:</strong>
            <ul style="padding-left: 20px; margin-top: 5px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- DETAIL PESANAN -->
    <section class="card">
        <h2>Detail Pesanan</h2>

        <div class="detail">
            <span>Nomor Pesanan</span>
            <span>#{{ $order->id }}</span>
        </div>

        <div class="detail">
            <span>Nama Konser</span>
            <span>{{ $order->event_name }}</span>
        </div>

        <div class="detail">
            <span>Kategori Tiket</span>
            <span>{{ $order->ticket_category }}</span>
        </div>

        <div class="detail">
            <span>Jumlah Tiket</span>
            <span>{{ $order->quantity }}</span>
        </div>

        <div class="detail">
            <span>Total Pembayaran</span>
            <span class="total">
                Rp {{ number_format($order->total_price, 0, ',', '.') }}
            </span>
        </div>

        <div class="detail">
            <span>Status Pembayaran</span>
            <span>
                <span class="status {{ $order->payment_status }}">
                    {{ strtoupper($order->payment_status) }}
                </span>
            </span>
        </div>

        @if ($order->ticket_number)
            <div class="detail">
                <span>Nomor Tiket</span>
                <span style="color: #39e879;">
                    {{ $order->ticket_number }}
                </span>
            </div>
        @endif
    </section>

    <!-- PEMBAYARAN QRIS -->
    <section class="card qr-section">
        <h2>Pembayaran QRIS</h2>

        <p>
            Scan kode QR ilustrasi di bawah untuk melihat tampilan pembayaran.
        </p>

        <div class="qr-box">
            <svg viewBox="0 0 210 210" xmlns="http://www.w3.org/2000/svg">
                <rect width="210" height="210" fill="white"/>

                @for ($row = 0; $row < 21; $row++)
                    @for ($col = 0; $col < 21; $col++)
                        @php
                            $isFinder =
                                ($row < 7 && $col < 7) ||
                                ($row < 7 && $col > 13) ||
                                ($row > 13 && $col < 7);

                            $isBlack = $isFinder
                                ? (
                                    ($row % 6 === 0) ||
                                    ($col % 6 === 0) ||
                                    ($row % 6 === 1 && $col % 6 === 1) ||
                                    ($row % 6 === 5 && $col % 6 === 5)
                                )
                                : (($row * 7 + $col * 11 + $row * $col) % 3 !== 0);
                        @endphp

                        @if ($isBlack)
                            <rect
                                x="{{ $col * 10 }}"
                                y="{{ $row * 10 }}"
                                width="10"
                                height="10"
                                fill="black"
                            />
                        @endif
                    @endfor
                @endfor
            </svg>
        </div>

        <div class="notice">
            <strong>Perhatian!</strong><br>
            QR di halaman ini hanya ilustrasi untuk simulasi pembayaran
            proyek EventHub, bukan kode QRIS asli.
            Silakan gunakan bukti transfer gambar untuk proses verifikasi admin.
        </div>
    </section>

    <!-- UPLOAD BUKTI PEMBAYARAN -->
    <section class="card upload-card">

        <h2>Unggah Bukti Pembayaran</h2>

        @if ($order->payment_status === 'approved')

            <div class="notice">
                <strong>Pembayaran berhasil disetujui!</strong><br>
                Tiket kamu sudah dikonfirmasi. Nomor tiket:
                <strong>{{ $order->ticket_number }}</strong>
            </div>

        @else

            <p>
                Silakan unggah foto atau screenshot bukti transfer kamu.
                Format yang diterima JPG, JPEG, PNG, atau WEBP.
                Ukuran maksimal 2 MB.
            </p>

            @if ($order->payment_proof)
                <div class="notice">
                    <strong>Bukti pembayaran sudah dikirim.</strong><br>
                    @if ($order->payment_status === 'pending')
                        Silakan tunggu Admin memeriksa pembayaran kamu.
                    @elseif ($order->payment_status === 'rejected')
                        Bukti pembayaran sebelumnya ditolak.
                        Silakan unggah bukti pembayaran yang benar.
                    @endif
                </div>

                <p style="margin-top: 15px; margin-bottom: 8px;">
                    Bukti pembayaran sebelumnya:
                </p>

                <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank">
                    <img
                        src="{{ asset('storage/' . $order->payment_proof) }}"
                        class="proof-image"
                        alt="Bukti pembayaran"
                    >
                </a>
            @endif

            <form
                action="{{ route('payment.upload', $order->id) }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf

                <label for="payment_proof" style="display:block; margin-bottom:10px; font-size:14px; font-weight:600;">
                    Pilih Foto Bukti Transfer
                </label>

                <input
                    type="file"
                    name="payment_proof"
                    id="payment_proof"
                    class="file-input"
                    accept="image/jpeg,image/png,image/webp"
                    required
                >

                <div class="preview-container" id="previewContainer">
                    <img id="previewImage" src="" alt="Preview bukti pembayaran">
                    <p>Preview bukti pembayaran</p>
                </div>

                <button type="submit" class="upload-button">
                    KIRIM BUKTI PEMBAYARAN
                </button>
            </form>

        @endif

    </section>

    <button type="button" class="bottom-button" onclick="goToDashboard()">
        ← Kembali ke Dashboard
    </button>

</main>

<script>
    function goToDashboard() {
        window.location.assign("{{ route('dashboard') }}");
    }

    const fileInput = document.getElementById('payment_proof');
    const previewContainer = document.getElementById('previewContainer');
    const previewImage = document.getElementById('previewImage');

    if (fileInput) {
        fileInput.addEventListener('change', function () {
            const file = this.files[0];

            if (!file) {
                previewContainer.style.display = 'none';
                previewImage.src = '';
                return;
            }

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!allowedTypes.includes(file.type)) {
                alert('Format file harus JPG, PNG, atau WEBP.');
                this.value = '';
                previewContainer.style.display = 'none';
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran foto maksimal 2 MB.');
                this.value = '';
                previewContainer.style.display = 'none';
                return;
            }

            const reader = new FileReader();

            reader.onload = function (event) {
                previewImage.src = event.target.result;
                previewContainer.style.display = 'block';
            };

            reader.readAsDataURL(file);
        });
    }
</script>

</body>
</html>
