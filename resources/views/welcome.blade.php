
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventHub | NCT Concert</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 90px;
        }

        body {
            background: #080d0b;
            color: white;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        header {
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 8%;
            background: #101914;
            border-bottom: 1px solid #263a2d;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo {
            font-size: 25px;
            font-weight: 800;
            color: #65e69b;
            text-decoration: none;
        }

        nav {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-size: 14px;
            transition: .3s;
            cursor: pointer;
        }

        nav a:hover {
            color: #65e69b;
        }

        nav form {
            display: inline;
        }

        nav button {
            background: transparent;
            border: none;
            color: white;
            font-size: 14px;
            cursor: pointer;
        }

        nav button:hover {
            color: #65e69b;
        }

        main {
            flex: 1;
            width: 100%;
        }

        .hero {
            width: 100%;
            min-height: 520px;
            padding: 90px 8%;
            display: flex;
            align-items: center;
            background:
                linear-gradient(90deg, #08110bf2, #08110b80),
                url('https://images.unsplash.com/photo-1501386761578-eac5c94b800a?w=1600');
            background-size: cover;
            background-position: center;
        }

        .hero-content {
            max-width: 650px;
        }

        .tag {
            color: #65e69b;
            letter-spacing: 4px;
            font-size: 13px;
            font-weight: 700;
        }

        h1 {
            font-size: 52px;
            line-height: 1.2;
            margin: 18px 0;
        }

        h1 span {
            color: #65e69b;
        }

        .hero p {
            color: #d0d9d2;
            line-height: 1.8;
            margin-bottom: 28px;
        }

        .btn {
            display: inline-block;
            background: #65e69b;
            color: #07110a;
            text-decoration: none;
            padding: 13px 25px;
            border-radius: 7px;
            font-weight: 700;
            transition: .3s;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            background: white;
            transform: translateY(-2px);
        }

        .events {
            width: 100%;
            padding: 65px 8%;
        }

        .section-title {
            margin-bottom: 30px;
        }

        .section-title h2 {
            font-size: 30px;
        }

        .section-title p {
            color: #9ba99f;
            margin-top: 7px;
        }

        .event-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
        }

        .event-card {
            background: #121c16;
            border: 1px solid #263a2d;
            border-radius: 13px;
            overflow: hidden;
            transition: .3s;
        }

        .event-card:hover {
            transform: translateY(-6px);
            border-color: #65e69b;
        }

        .event-card img {
            width: 100%;
            height: 190px;
            object-fit: cover;
        }

        .event-info {
            padding: 20px;
        }

        .event-info h3 {
            margin-bottom: 10px;
        }

        .event-info p {
            color: #aab7ae;
            font-size: 13px;
            margin: 7px 0;
        }

        .price {
            color: #65e69b !important;
            font-size: 18px !important;
            font-weight: 700;
            margin: 15px 0 !important;
        }

        .about {
            width: 100%;
            padding: 60px 8%;
            background: #101914;
            text-align: center;
        }

        .about h2 {
            color: #65e69b;
            font-size: 28px;
            margin-bottom: 15px;
        }

        .about p {
            color: #aab7ae;
            max-width: 650px;
            margin: auto;
            line-height: 1.8;
        }

        /* HOME ADMIN */

        .admin-hero {
            min-height: 430px;
            padding: 85px 8%;
            display: flex;
            align-items: center;
            background:
                linear-gradient(90deg, #08110bf5, #08110b85),
                url('https://images.unsplash.com/photo-1459749411175-04bf5292ceea?w=1600');
            background-size: cover;
            background-position: center;
        }

        .admin-hero-content {
            max-width: 700px;
        }

        .admin-hero h1 {
            font-size: 48px;
        }

        .admin-hero p {
            color: #d0d9d2;
            line-height: 1.8;
            margin-bottom: 25px;
        }

        .admin-section {
            padding: 60px 8%;
        }

        .admin-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 22px;
            margin-top: 30px;
        }

        .admin-card {
            padding: 25px;
            background: #121c16;
            border: 1px solid #263a2d;
            border-radius: 13px;
        }

        .admin-card .icon {
            font-size: 32px;
            margin-bottom: 15px;
        }

        .admin-card h3 {
            color: #65e69b;
            margin-bottom: 10px;
        }

        .admin-card p {
            color: #aab7ae;
            font-size: 13px;
            line-height: 1.8;
        }

        .admin-note {
            margin-top: 30px;
            padding: 22px;
            background: #101914;
            border-left: 4px solid #65e69b;
            border-radius: 8px;
            color: #c4d0c7;
            line-height: 1.8;
        }

        footer {
            width: 100%;
            text-align: center;
            padding: 25px;
            background: #080d0b;
            color: #9ba99f;
            font-size: 13px;
            margin-top: auto;
        }

        @media(max-width: 650px) {
            header {
                flex-direction: column;
                gap: 15px;
                padding: 18px 5%;
            }

            nav {
                flex-wrap: wrap;
                justify-content: center;
                gap: 15px;
            }

            nav a, nav button {
                font-size: 12px;
            }

            .hero, .admin-hero {
                min-height: 450px;
                padding: 65px 7%;
            }

            h1, .admin-hero h1 {
                font-size: 36px;
            }

            .events, .admin-section {
                padding: 45px 6%;
            }

            .section-title h2 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

<header>
    <a href="{{ route('home') }}" class="logo">EVENTHUB.</a>

    <nav>
        <a href="{{ route('home') }}">Home</a>

        @auth
            @if(auth()->user()->role === 'admin')

                <a href="#admin-info">Informasi</a>
                <a href="{{ route('admin.dashboard') }}">Dashboard Admin</a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Logout</button>
                </form>

            @else

                <a href="#events">Events</a>
                <a href="#about">About</a>
                <a href="{{ route('dashboard') }}">Dashboard</a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Logout</button>
                </form>

            @endif
        @else

            <a href="#events">Events</a>
            <a href="#about">About</a>
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Register</a>

        @endauth
    </nav>
</header>

<main>

    @auth
        @if(auth()->user()->role === 'admin')

            {{-- HOME ADMIN --}}

            <section class="admin-hero">
                <div class="admin-hero-content">
                    <div class="tag">EVENTHUB MANAGEMENT</div>

                    <h1>
                        WELCOME BACK,<br>
                        <span>ADMIN EVENTHUB</span>
                    </h1>

                    <p>
                        Selamat datang di halaman utama pengelolaan EventHub.
                        Kelola informasi konser, pantau aktivitas pemesanan,
                        dan pastikan seluruh kegiatan event berjalan dengan baik.
                    </p>

                    <a href="{{ route('admin.dashboard') }}" class="btn">
                        Buka Dashboard Admin →
                    </a>
                </div>
            </section>

            <section class="admin-section" id="admin-info">
                <div class="section-title">
                    <h2>Informasi Pengelolaan 💚</h2>
                    <p>Informasi event yang dikelola oleh EventHub.</p>
                </div>

                <div class="admin-grid">

                    <div class="admin-card">
                        <div class="icon">🎤</div>
                        <h3>Manajemen Event</h3>
                        <p>
                            Informasi tiga konser NCT yang diselenggarakan
                            melalui platform EventHub.
                        </p>
                    </div>

                    <div class="admin-card">
                        <div class="icon">💳</div>
                        <h3>Verifikasi Pembayaran</h3>
                        <p>
                            Admin bertugas memeriksa bukti pembayaran
                            dan memproses persetujuan transaksi.
                        </p>
                    </div>

                    <div class="admin-card">
                        <div class="icon">🎟️</div>
                        <h3>Data Tiket</h3>
                        <p>
                            Pengelolaan data pesanan, penerbitan tiket,
                            dan informasi pembeli.
                        </p>
                    </div>

                    <div class="admin-card">
                        <div class="icon">📊</div>
                        <h3>Laporan Event</h3>
                        <p>
                            Pemantauan penjualan tiket serta data
                            kehadiran dan aktivitas check-in.
                        </p>
                    </div>

                </div>

                <div class="admin-note">
                    <strong>Catatan Admin:</strong><br>
                    Halaman ini merupakan halaman utama khusus admin.
                    Untuk mengelola transaksi, memverifikasi pembayaran,
                    dan melihat laporan, silakan masuk ke Dashboard Admin.
                </div>
            </section>

        @else

            {{-- HOME PEMBELI --}}

            <section class="hero">
                <div class="hero-content">
                    <div class="tag">WELCOME TO EVENTHUB</div>

                    <h1>
                        YOUR NEXT<br>
                        <span>CONCERT</span> EXPERIENCE
                    </h1>

                    <p>
                        Rasakan keseruan konser favoritmu bersama EventHub.
                        Temukan event, pesan tiket, dan nikmati pengalaman
                        konser yang tidak terlupakan!
                    </p>

                    <a href="#events" class="btn">Explore Events →</a>
                </div>
            </section>

            <section class="events" id="events">
                <div class="section-title">
                    <h2>Upcoming Events 💚</h2>
                    <p>Temukan konser dan event favoritmu.</p>
                </div>

                <div class="event-grid">

                    <div class="event-card">
                        <img src="https://images.unsplash.com/photo-1501386761578-eac5c94b800a?w=800" alt="NCT DREAM Concert">
                        <div class="event-info">
                            <h3>NCT DREAM CONCERT</h3>
                            <p>📅 20 Desember 2026</p>
                            <p>📍 Stadion Gelora Bung Karno (GBK)</p>
                            <p class="price">Mulai Rp250.000</p>
                            <a href="{{ route('dashboard') }}" class="btn">Lihat Tiket</a>
                        </div>
                    </div>

                    <div class="event-card">
                        <img src="https://images.unsplash.com/photo-1459749411175-04bf5292ceea?w=800" alt="NCT 127 Concert">
                        <div class="event-info">
                            <h3>NCT 127 CONCERT</h3>
                            <p>📅 25 Desember 2026</p>
                            <p>📍 Stadion Gelora Bung Karno (GBK)</p>
                            <p class="price">Mulai Rp300.000</p>
                            <a href="{{ route('dashboard') }}" class="btn">Lihat Tiket</a>
                        </div>
                    </div>

                    <div class="event-card">
                        <img src="https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?w=800" alt="WAYV Concert">
                        <div class="event-info">
                            <h3>WAYV CONCERT</h3>
                            <p>📅 30 Desember 2026</p>
                            <p>📍 Stadion Gelora Bung Karno (GBK)</p>
                            <p class="price">Mulai Rp200.000</p>
                            <a href="{{ route('dashboard') }}" class="btn">Lihat Tiket</a>
                        </div>
                    </div>

                </div>
            </section>

            <section class="about" id="about">
                <h2>ABOUT EVENTHUB</h2>
                <p>
                    EventHub adalah platform pemesanan tiket konser yang
                    memudahkan penggemar menemukan event favorit, memilih tiket,
                    dan melakukan pembayaran dengan sistem verifikasi admin.
                    Dibuat khusus untuk pengalaman konser yang lebih mudah!
                </p>
            </section>

        @endif

    @else

        {{-- HOME PENGUNJUNG --}}

        <section class="hero">
            <div class="hero-content">
                <div class="tag">WELCOME TO EVENTHUB</div>

                <h1>
                    YOUR NEXT<br>
                    <span>CONCERT</span> EXPERIENCE
                </h1>

                <p>
                    Rasakan keseruan konser favoritmu bersama EventHub.
                    Temukan event, pesan tiket, dan nikmati pengalaman
                    konser yang tidak terlupakan!
                </p>

                <a href="#events" class="btn">Explore Events →</a>
            </div>
        </section>

        <section class="events" id="events">
            <div class="section-title">
                <h2>Upcoming Events 💚</h2>
                <p>Temukan konser dan event favoritmu.</p>
            </div>

            <div class="event-grid">

                <div class="event-card">
                    <img src="https://images.unsplash.com/photo-1501386761578-eac5c94b800a?w=800" alt="NCT DREAM Concert">
                    <div class="event-info">
                        <h3>NCT DREAM CONCERT</h3>
                        <p>📅 20 Desember 2026</p>
                        <p>📍 Stadion Gelora Bung Karno (GBK)</p>
                        <p class="price">Mulai Rp250.000</p>
                        <a href="{{ route('login') }}" class="btn">Beli Tiket</a>
                    </div>
                </div>

                <div class="event-card">
                    <img src="https://images.unsplash.com/photo-1459749411175-04bf5292ceea?w=800" alt="NCT 127 Concert">
                    <div class="event-info">
                        <h3>NCT 127 CONCERT</h3>
                        <p>📅 25 Desember 2026</p>
                        <p>📍 Stadion Gelora Bung Karno (GBK)</p>
                        <p class="price">Mulai Rp300.000</p>
                        <a href="{{ route('login') }}" class="btn">Beli Tiket</a>
                    </div>
                </div>

                <div class="event-card">
                    <img src="https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?w=800" alt="WAYV Concert">
                    <div class="event-info">
                        <h3>WAYV CONCERT</h3>
                        <p>📅 30 Desember 2026</p>
                        <p>📍 Stadion Gelora Bung Karno (GBK)</p>
                        <p class="price">Mulai Rp200.000</p>
                        <a href="{{ route('login') }}" class="btn">Beli Tiket</a>
                    </div>
                </div>

            </div>
        </section>

        <section class="about" id="about">
            <h2>ABOUT EVENTHUB</h2>
            <p>
                EventHub adalah platform pemesanan tiket konser yang
                memudahkan penggemar menemukan event favorit, memilih tiket,
                dan melakukan pembayaran dengan sistem verifikasi admin.
                Dibuat khusus untuk pengalaman konser yang lebih mudah!
            </p>
        </section>

    @endauth

</main>

<footer>
    © 2026 EventHub | Made with 💚 for NCTzens
</footer>

</body>
</html>
