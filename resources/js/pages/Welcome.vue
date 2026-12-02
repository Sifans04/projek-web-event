
<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { dashboard, login, register } from '@/routes';

const events = [
    {
        name: 'NCT DREAM',
        subtitle: 'THE DREAM SHOW',
        date: '20 DESEMBER 2026',
        day: 'MINGGU',
        time: '19:00 WIB - SELESAI',
        location: 'Stadion Gelora Bung Karno',
        city: 'Jakarta Pusat',
        number: '01',
        description: 'Rasakan malam penuh energi bersama NCT DREAM.',
    },
    {
        name: 'NCT 127',
        subtitle: 'NEO CITY',
        date: '25 DESEMBER 2026',
        day: 'JUMAT',
        time: '19:00 WIB - SELESAI',
        location: 'Stadion Gelora Bung Karno',
        city: 'Jakarta Pusat',
        number: '02',
        description: 'Bersiap untuk pengalaman konser yang tak terlupakan.',
    },
    {
        name: 'WAYV',
        subtitle: 'ON THE WAY',
        date: '30 DESEMBER 2026',
        day: 'RABU',
        time: '19:00 WIB - SELESAI',
        location: 'Stadion Gelora Bung Karno',
        city: 'Jakarta Pusat',
        number: '03',
        description: 'Nikmati penampilan spesial WAYV bersama para penggemar.',
    },
];
</script>

<template>
    <Head title="EventHub - Your Concert Experience">
        <meta
            name="description"
            content="EventHub - Platform pemesanan tiket konser favoritmu."
        />
    </Head>

    <div class="min-h-screen overflow-hidden bg-[#070b09] text-white">
        <!-- NAVBAR -->
        <header
            class="sticky top-0 z-50 border-b border-white/10 bg-[#070b09]/90 backdrop-blur-xl"
        >
            <div
                class="mx-auto flex max-w-7xl items-center justify-between px-6 py-5 lg:px-10"
            >
                <a href="#home" class="flex items-center gap-3">
                    <div
                        class="flex h-10 w-10 items-center justify-center rounded-xl bg-lime-400 text-xl font-black text-black"
                    >
                        E
                    </div>

                    <div>
                        <h1 class="text-xl font-black tracking-wider">
                            EVENT<span class="text-lime-400">HUB.</span>
                        </h1>

                        <p
                            class="text-[9px] font-semibold tracking-[0.3em] text-gray-500"
                        >
                            YOUR CONCERT EXPERIENCE
                        </p>
                    </div>
                </a>

                <nav class="hidden items-center gap-9 text-sm font-medium md:flex">
                    <a href="#home" class="text-lime-400">
                        Home
                    </a>

                    <a
                        href="#events"
                        class="text-gray-300 transition hover:text-lime-400"
                    >
                        Events
                    </a>

                    <a
                        href="#about"
                        class="text-gray-300 transition hover:text-lime-400"
                    >
                        About
                    </a>
                </nav>

                <div class="flex items-center gap-3">
                    <template v-if="$page.props.auth.user">
                        <Link
                            :href="dashboard()"
                            class="rounded-full bg-lime-400 px-5 py-2.5 text-sm font-bold text-black transition hover:bg-lime-300"
                        >
                            Dashboard
                        </Link>
                    </template>

                    <template v-else>
                        <Link
                            :href="login()"
                            class="hidden rounded-full border border-white/20 px-5 py-2.5 text-sm font-semibold transition hover:border-lime-400 hover:text-lime-400 sm:inline-block"
                        >
                            Login
                        </Link>

                        <Link
                            :href="register()"
                            class="rounded-full bg-lime-400 px-5 py-2.5 text-sm font-bold text-black transition hover:bg-lime-300"
                        >
                            Daftar
                        </Link>
                    </template>
                </div>
            </div>
        </header>

        <!-- HERO -->
        <main>
            <section
                id="home"
                class="relative flex min-h-[650px] items-center overflow-hidden"
            >
                <div
                    class="absolute -right-40 top-10 h-[500px] w-[500px] rounded-full bg-lime-400/10 blur-[130px]"
                ></div>

                <div
                    class="absolute -left-40 bottom-0 h-[350px] w-[350px] rounded-full bg-emerald-500/10 blur-[120px]"
                ></div>

                <div
                    class="relative mx-auto grid w-full max-w-7xl items-center gap-14 px-6 py-24 lg:grid-cols-2 lg:px-10"
                >
                    <div>
                        <div
                            class="mb-7 inline-flex items-center gap-2 rounded-full border border-lime-400/30 bg-lime-400/10 px-4 py-2"
                        >
                            <span
                                class="h-2 w-2 animate-pulse rounded-full bg-lime-400"
                            ></span>

                            <span
                                class="text-xs font-bold tracking-widest text-lime-300"
                            >
                                TICKETING PLATFORM 2026
                            </span>
                        </div>

                        <h2
                            class="text-5xl leading-[1.1] font-black tracking-tight sm:text-6xl lg:text-7xl"
                        >
                            YOUR
                            <span class="text-lime-400">MUSIC.</span>
                            <br />
                            YOUR
                            <span class="text-lime-400">MOMENT.</span>
                        </h2>

                        <p
                            class="mt-7 max-w-lg text-base leading-8 text-gray-400"
                        >
                            Temukan konser favoritmu dan rasakan pengalaman
                            menonton yang luar biasa. Pesan tiket konser
                            impianmu dengan mudah hanya di EventHub.
                        </p>

                        <div class="mt-9 flex flex-wrap gap-4">
                            <a
                                href="#events"
                                class="rounded-full bg-lime-400 px-8 py-4 text-sm font-black text-black shadow-lg shadow-lime-400/20 transition hover:-translate-y-1 hover:bg-lime-300"
                            >
                                JELAJAHI EVENT
                                <span class="ml-2">→</span>
                            </a>

                            <a
                                href="#about"
                                class="rounded-full border border-white/20 px-8 py-4 text-sm font-bold transition hover:border-lime-400 hover:text-lime-400"
                            >
                                Tentang Kami
                            </a>
                        </div>

                        <div
                            class="mt-14 flex flex-wrap gap-10 border-t border-white/10 pt-8"
                        >
                            <div>
                                <p class="text-3xl font-black text-lime-400">
                                    03
                                </p>

                                <p
                                    class="mt-1 text-xs tracking-widest text-gray-500"
                                >
                                    UPCOMING EVENTS
                                </p>
                            </div>

                            <div>
                                <p class="text-3xl font-black text-lime-400">
                                    2026
                                </p>

                                <p
                                    class="mt-1 text-xs tracking-widest text-gray-500"
                                >
                                    CONCERT SEASON
                                </p>
                            </div>

                            <div>
                                <p class="text-3xl font-black text-lime-400">
                                    100%
                                </p>

                                <p
                                    class="mt-1 text-xs tracking-widest text-gray-500"
                                >
                                    MUSIC EXPERIENCE
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- HERO ARTWORK -->
                    <div class="relative mx-auto w-full max-w-lg">
                        <div
                            class="absolute inset-0 scale-90 rounded-[3rem] bg-lime-400/20 blur-3xl"
                        ></div>

                        <div
                            class="relative overflow-hidden rounded-[2rem] border border-lime-400/20 bg-gradient-to-br from-[#17251b] via-[#101912] to-[#080c09] p-8 shadow-2xl shadow-black/50 sm:p-12"
                        >
                            <div
                                class="absolute -right-12 -top-12 h-52 w-52 rounded-full border border-lime-400/20"
                            ></div>

                            <div
                                class="absolute -right-5 -top-5 h-36 w-36 rounded-full border border-lime-400/20"
                            ></div>

                            <div
                                class="relative flex items-center justify-between"
                            >
                                <span
                                    class="rounded-full border border-lime-400/30 bg-lime-400/10 px-4 py-2 text-[10px] font-bold tracking-[0.2em] text-lime-300"
                                >
                                    LIVE THE MOMENT
                                </span>

                                <span class="text-xs text-gray-500">
                                    EVENTHUB 2026
                                </span>
                            </div>

                            <div class="relative py-20 text-center">
                                <p
                                    class="text-sm font-bold tracking-[0.5em] text-lime-400"
                                >
                                    THE STAGE IS YOURS
                                </p>

                                <h3
                                    class="mt-5 text-7xl font-black tracking-tighter text-white sm:text-8xl"
                                >
                                    NCT
                                </h3>

                                <div
                                    class="mx-auto mt-4 h-1 w-24 rounded-full bg-lime-400"
                                ></div>

                                <p
                                    class="mt-5 text-sm font-semibold tracking-[0.35em] text-gray-300"
                                >
                                    MUSIC • ENERGY • MEMORIES
                                </p>
                            </div>

                            <div
                                class="relative flex items-center justify-between border-t border-white/10 pt-6"
                            >
                                <div>
                                    <p
                                        class="text-xs tracking-widest text-gray-500"
                                    >
                                        NEXT DESTINATION
                                    </p>

                                    <p class="mt-1 font-bold">
                                        GELORA BUNG KARNO
                                    </p>
                                </div>

                                <div
                                    class="flex h-12 w-12 items-center justify-center rounded-full bg-lime-400 text-xl font-black text-black"
                                >
                                    →
                                </div>
                            </div>
                        </div>

                        <div
                            class="absolute -bottom-6 -left-5 rounded-2xl border border-white/10 bg-[#151e17] px-5 py-4 shadow-xl"
                        >
                            <p
                                class="text-[10px] font-bold tracking-widest text-gray-500"
                            >
                                YOUR NEXT MEMORY
                            </p>

                            <p class="mt-1 font-black text-lime-400">
                                STARTS HERE.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- EVENTS -->
            <section id="events" class="relative bg-[#0b110d] py-24">
                <div class="mx-auto max-w-7xl px-6 lg:px-10">
                    <div
                        class="mb-14 flex flex-col justify-between gap-5 md:flex-row md:items-end"
                    >
                        <div>
                            <p
                                class="text-xs font-bold tracking-[0.35em] text-lime-400"
                            >
                                UPCOMING CONCERTS
                            </p>

                            <h2
                                class="mt-4 text-4xl font-black tracking-tight sm:text-5xl"
                            >
                                FIND YOUR
                                <span class="text-lime-400">EVENT.</span>
                            </h2>

                            <p class="mt-4 text-sm text-gray-400">
                                Pilih konser favoritmu dan bersiap untuk
                                pengalaman luar biasa.
                            </p>
                        </div>

                        <span
                            class="w-fit rounded-full border border-white/10 px-5 py-2 text-xs font-bold text-gray-400"
                        >
                            3 EVENTS AVAILABLE
                        </span>
                    </div>

                    <div class="grid gap-7 lg:grid-cols-3">
                        <article
                            v-for="event in events"
                            :key="event.number"
                            class="group overflow-hidden rounded-3xl border border-white/10 bg-[#111a13] transition duration-300 hover:-translate-y-2 hover:border-lime-400/50 hover:shadow-2xl hover:shadow-lime-400/5"
                        >
                            <!-- EVENT POSTER -->
                            <div
                                class="relative flex h-64 flex-col justify-between overflow-hidden bg-gradient-to-br from-[#263e2b] via-[#15251a] to-[#0b110d] p-7"
                            >
                                <div
                                    class="absolute -right-12 -top-12 h-56 w-56 rounded-full border border-lime-400/20 transition duration-500 group-hover:scale-110"
                                ></div>

                                <div
                                    class="absolute -right-2 -top-2 h-36 w-36 rounded-full border border-lime-400/20"
                                ></div>

                                <div class="relative flex justify-between">
                                    <span
                                        class="rounded-full bg-lime-400 px-3 py-1.5 text-[10px] font-black tracking-widest text-black"
                                    >
                                        CONCERT 2026
                                    </span>

                                    <span
                                        class="text-sm font-bold text-white/50"
                                    >
                                        #{{ event.number }}
                                    </span>
                                </div>

                                <div class="relative">
                                    <p
                                        class="text-xs font-bold tracking-[0.4em] text-lime-400"
                                    >
                                        {{ event.subtitle }}
                                    </p>

                                    <h3
                                        class="mt-2 text-5xl font-black tracking-tighter text-white"
                                    >
                                        {{ event.name }}
                                    </h3>

                                    <p class="mt-2 text-xs text-gray-400">
                                        {{ event.description }}
                                    </p>
                                </div>
                            </div>

                            <!-- EVENT INFORMATION -->
                            <div class="p-7">
                                <div
                                    class="flex items-center gap-4 border-b border-white/10 pb-5"
                                >
                                    <div
                                        class="flex h-12 w-12 items-center justify-center rounded-xl bg-lime-400/10 text-xl"
                                    >
                                        📅
                                    </div>

                                    <div>
                                        <p
                                            class="text-[10px] font-bold tracking-widest text-gray-500"
                                        >
                                            TANGGAL KONSER
                                        </p>

                                        <p class="mt-1 text-sm font-bold">
                                            {{ event.day }},
                                            {{ event.date }}
                                        </p>
                                    </div>
                                </div>

                                <div
                                    class="flex items-center gap-4 border-b border-white/10 py-5"
                                >
                                    <div
                                        class="flex h-12 w-12 items-center justify-center rounded-xl bg-lime-400/10 text-xl"
                                    >
                                        📍
                                    </div>

                                    <div>
                                        <p
                                            class="text-[10px] font-bold tracking-widest text-gray-500"
                                        >
                                            LOKASI
                                        </p>

                                        <p class="mt-1 text-sm font-bold">
                                            {{ event.location }}
                                        </p>

                                        <p class="mt-1 text-xs text-gray-500">
                                            {{ event.city }}
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-4 py-5">
                                    <div
                                        class="flex h-12 w-12 items-center justify-center rounded-xl bg-lime-400/10 text-xl"
                                    >
                                        🕖
                                    </div>

                                    <div>
                                        <p
                                            class="text-[10px] font-bold tracking-widest text-gray-500"
                                        >
                                            WAKTU
                                        </p>

                                        <p class="mt-1 text-sm font-bold">
                                            {{ event.time }}
                                        </p>
                                    </div>
                                </div>

                                <!-- PENGUNJUNG BELUM LOGIN -->
                                <Link
                                    v-if="!$page.props.auth.user"
                                    :href="login()"
                                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-lime-400 py-4 text-sm font-black text-black transition hover:bg-lime-300"
                                >
                                    LOGIN UNTUK PESAN
                                    <span>→</span>
                                </Link>

                                <!-- PEMBELI SUDAH LOGIN -->
                                <Link
                                    v-else-if="$page.props.auth.user.role === 'buyer'"
                                    href="/orders/create"
                                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-lime-400 py-4 text-sm font-black text-black transition hover:bg-lime-300"
                                >
                                    PESAN TIKET SEKARANG
                                    <span>→</span>
                                </Link>

                                <!-- ADMIN SUDAH LOGIN -->
                                <Link
                                    v-else
                                    :href="dashboard()"
                                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-lime-400 py-4 text-sm font-black text-black transition hover:bg-lime-300"
                                >
                                    BUKA DASHBOARD ADMIN
                                    <span>→</span>
                                </Link>
                            </div>
                        </article>
                    </div>
                </div>
            </section>

            <!-- ABOUT -->
            <section id="about" class="py-24">
                <div class="mx-auto max-w-7xl px-6 lg:px-10">
                    <div
                        class="overflow-hidden rounded-[2rem] border border-lime-400/20 bg-gradient-to-r from-[#17251a] to-[#0c120e] p-8 sm:p-14"
                    >
                        <div class="grid items-center gap-10 md:grid-cols-2">
                            <div>
                                <p
                                    class="text-xs font-bold tracking-[0.35em] text-lime-400"
                                >
                                    ABOUT EVENTHUB
                                </p>

                                <h2
                                    class="mt-5 text-4xl leading-tight font-black sm:text-5xl"
                                >
                                    EVERY CONCERT
                                    <span class="text-lime-400">
                                        HAS A STORY.
                                    </span>
                                </h2>
                            </div>

                            <div>
                                <p class="text-sm leading-8 text-gray-400">
                                    EventHub adalah platform pemesanan tiket
                                    konser yang membantu kamu menemukan event,
                                    melakukan pemesanan, mengunggah bukti
                                    pembayaran, dan mengakses tiket digitalmu
                                    dalam satu tempat.
                                </p>

                                <p class="mt-4 text-sm leading-8 text-gray-400">
                                    Kami ingin setiap momen konser menjadi
                                    pengalaman yang mudah, nyaman, dan
                                    berkesan.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <!-- FOOTER -->
        <footer class="border-t border-white/10 bg-[#050806]">
            <div
                class="mx-auto flex max-w-7xl flex-col justify-between gap-5 px-6 py-9 sm:flex-row sm:items-center lg:px-10"
            >
                <div>
                    <h2 class="text-xl font-black tracking-wider">
                        EVENT<span class="text-lime-400">HUB.</span>
                    </h2>

                    <p class="mt-2 text-xs text-gray-500">
                        Your Concert Experience Starts Here.
                    </p>
                </div>

                <p class="text-xs text-gray-600">
                    © 2026 EventHub. All rights reserved.
                </p>

                <a
                    href="#home"
                    class="text-xs font-bold text-lime-400 transition hover:text-lime-300"
                >
                    BACK TO TOP ↑
                </a>
            </div>
        </footer>
    </div>
</template>
