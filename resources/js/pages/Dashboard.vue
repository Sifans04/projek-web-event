
<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const events = [
    {
        name: 'NCT DREAM',
        subtitle: 'THE DREAM SHOW',
        date: '20 Desember 2026',
        location: 'Stadion Gelora Bung Karno',
        price: 'Rp250.000',
        color: 'from-green-900 to-black',
        prices: {
            'CAT 1': 350000,
            'CAT 2': 250000,
            'VIP': 750000,
        },
    },
    {
        name: 'NCT 127',
        subtitle: 'NEO CITY',
        date: '25 Desember 2026',
        location: 'Stadion Gelora Bung Karno',
        price: 'Rp300.000',
        color: 'from-gray-800 to-black',
        prices: {
            'CAT 1': 400000,
            'CAT 2': 300000,
            'VIP': 800000,
        },
    },
    {
        name: 'WAYV',
        subtitle: 'ON THE WAY',
        date: '30 Desember 2026',
        location: 'Stadion Gelora Bung Karno',
        price: 'Rp200.000',
        color: 'from-emerald-950 to-black',
        prices: {
            'CAT 1': 300000,
            'CAT 2': 200000,
            'VIP': 700000,
        },
    },
];

type Event = typeof events[number];

interface Order {
    id: number;
    event_name: string;
    ticket_category: string;
    quantity: number;
    total_price: number | string;
    payment_status: 'pending' | 'approved' | 'rejected';
    ticket_number: string | null;
    event_date: string | null;
    created_at: string;
}

const props = defineProps<{
    orders: Order[];
}>();

const selectedEvent = ref<Event | null>(null);

const form = useForm({
    event_name: '',
    ticket_category: 'CAT 1',
    quantity: 1,
});

const currentPrice = computed(() => {
    if (!selectedEvent.value) return 0;

    return selectedEvent.value.prices[
        form.ticket_category as keyof Event['prices']
    ] || 0;
});

const totalPrice = computed(() => {
    return currentPrice.value * form.quantity;
});

const formatRupiah = (amount: number | string) => {
    const value = Number(amount);

    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(Number.isFinite(value) ? value : 0);
};

// PERBAIKAN FORMAT TANGGAL
const formatDate = (date: string | null | undefined) => {
    if (!date) return '-';

    // Ambil YYYY-MM-DD dari format tanggal maupun timestamp.
    const dateOnly = date.match(/^\d{4}-\d{2}-\d{2}/)?.[0];

    const parsedDate = dateOnly
        ? new Date(`${dateOnly}T00:00:00`)
        : new Date(date);

    if (Number.isNaN(parsedDate.getTime())) {
        return '-';
    }

    return new Intl.DateTimeFormat('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    }).format(parsedDate);
};

const statusLabel = (status: string) => {
    switch (status) {
        case 'approved':
            return 'DISETUJUI';
        case 'rejected':
            return 'DITOLAK';
        default:
            return 'MENUNGGU';
    }
};

const chooseEvent = (event: Event) => {
    selectedEvent.value = event;
    form.event_name = event.name;
    form.ticket_category = 'CAT 1';
    form.quantity = 1;
    form.clearErrors();

    setTimeout(() => {
        document.getElementById('booking-form')?.scrollIntoView({
            behavior: 'smooth',
            block: 'start',
        });
    }, 100);
};

const submitOrder = () => {
    form.post('/orders', {
        onSuccess: () => {
            selectedEvent.value = null;
            form.reset();
        },
    });
};
</script>

<template>
    <Head title="Dashboard Pembeli - EventHub" />

    <div class="min-h-screen bg-[#080b09] text-white">

        <!-- HEADER -->
        <header class="border-b border-[#263b30] bg-[#0c130f]">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-5 md:px-8">
                <div>
                    <h1 class="text-2xl font-black tracking-wider">
                        EVENT<span class="text-[#39e58c]">HUB</span>
                    </h1>
                    <p class="mt-1 text-xs text-gray-400">
                        Concert Ticket Platform
                    </p>
                </div>

                <div class="flex items-center gap-3 rounded-full border border-[#39e58c]/40 bg-[#39e58c]/10 px-4 py-2">
                    <span class="h-2 w-2 rounded-full bg-[#39e58c]"></span>
                    <span class="text-xs font-bold tracking-wide text-[#39e58c]">
                        BUYER ACCOUNT
                    </span>
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-7xl px-5 py-8 md:px-8 md:py-10">

            <!-- WELCOME BANNER -->
            <section class="relative mb-12 overflow-hidden rounded-3xl border border-[#28583e] bg-gradient-to-br from-[#17452e] via-[#10251a] to-[#080b09] p-7 md:p-12">
                <div class="pointer-events-none absolute -right-20 -top-24 h-72 w-72 rounded-full bg-[#39e58c]/10 blur-3xl"></div>

                <div class="relative z-10 max-w-2xl">
                    <p class="mb-4 text-xs font-bold tracking-[0.3em] text-[#39e58c]">
                        WELCOME TO EVENTHUB
                    </p>

                    <h2 class="text-3xl font-black leading-tight md:text-5xl">
                        Your Favorite Concert,
                        <span class="text-[#39e58c]">Your Moment.</span>
                    </h2>

                    <p class="mt-5 max-w-xl text-sm leading-7 text-gray-300 md:text-base">
                        Temukan konser favoritmu dan pesan tiket dengan mudah.
                        Pengalaman konser impianmu dimulai dari sini.
                    </p>

                    <a
                        href="#events"
                        class="mt-7 inline-flex items-center gap-2 rounded-xl bg-[#39e58c] px-6 py-3 text-sm font-bold text-black transition hover:bg-[#2bc879]"
                    >
                        LIHAT KONSER ↓
                    </a>
                </div>
            </section>

            <!-- DAFTAR KONSER -->
            <section id="events" class="mb-14 scroll-mt-8">
                <div class="mb-7">
                    <p class="text-xs font-bold tracking-[0.25em] text-[#39e58c]">
                        PILIH KONSER FAVORITMU
                    </p>

                    <h2 class="mt-2 text-2xl font-black md:text-3xl">
                        Upcoming Events
                    </h2>

                    <p class="mt-2 text-sm text-gray-400">
                        Tersedia tiga konser spesial untuk kamu.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    <article
                        v-for="event in events"
                        :key="event.name"
                        class="group overflow-hidden rounded-2xl border border-[#263b30] bg-[#121815] transition duration-300 hover:-translate-y-1 hover:border-[#39e58c]/60"
                    >
                        <div
                            class="relative flex h-48 flex-col items-center justify-center overflow-hidden bg-gradient-to-br"
                            :class="event.color"
                        >
                            <div class="absolute inset-0 opacity-20">
                                <div class="absolute -left-10 -top-10 h-40 w-40 rounded-full border border-white/40"></div>
                                <div class="absolute -bottom-20 -right-10 h-56 w-56 rounded-full border border-white/30"></div>
                            </div>

                            <p class="relative text-[10px] font-bold tracking-[0.35em] text-[#39e58c]">
                                EVENTHUB PRESENTS
                            </p>

                            <h3 class="relative mt-3 text-4xl font-black tracking-wide">
                                {{ event.name }}
                            </h3>

                            <p class="relative mt-2 text-xs tracking-[0.25em] text-gray-300">
                                {{ event.subtitle }}
                            </p>
                        </div>

                        <div class="p-5">
                            <div class="space-y-3 text-sm">
                                <div class="flex items-center gap-3 text-gray-300">
                                    <span class="text-[#39e58c]">📅</span>
                                    <span>{{ event.date }}</span>
                                </div>

                                <div class="flex items-start gap-3 text-gray-300">
                                    <span class="text-[#39e58c]">📍</span>
                                    <span>{{ event.location }}</span>
                                </div>
                            </div>

                            <div class="my-5 border-t border-[#263b30]"></div>

                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-xs text-gray-400">
                                        Harga mulai dari
                                    </p>

                                    <p class="mt-1 text-xl font-black text-[#39e58c]">
                                        {{ event.price }}
                                    </p>
                                </div>

                                <span class="rounded-lg border border-[#39e58c]/20 bg-[#39e58c]/10 px-3 py-2 text-xs font-semibold text-[#39e58c]">
                                    2026
                                </span>
                            </div>

                            <button
                                type="button"
                                @click="chooseEvent(event)"
                                class="mt-5 w-full rounded-xl bg-[#39e58c] py-3.5 text-sm font-black tracking-wide text-black transition hover:bg-[#2bc879]"
                            >
                                PESAN TIKET
                            </button>
                        </div>
                    </article>
                </div>
            </section>

            <!-- FORM PEMESANAN -->
            <section
                v-if="selectedEvent"
                id="booking-form"
                class="mb-14 scroll-mt-8 overflow-hidden rounded-2xl border border-[#39e58c]/50 bg-[#121815]"
            >
                <div class="border-b border-[#263b30] bg-[#17251b] p-6 md:px-8">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-xs font-bold tracking-[0.2em] text-[#39e58c]">
                                TICKET BOOKING
                            </p>

                            <h2 class="mt-2 text-xl font-black md:text-2xl">
                                Pesan Tiket {{ selectedEvent.name }}
                            </h2>
                        </div>

                        <button
                            type="button"
                            @click="selectedEvent = null"
                            class="rounded-lg border border-[#385342] px-3 py-2 text-sm text-gray-300 transition hover:bg-[#263b30]"
                        >
                            ✕
                        </button>
                    </div>
                </div>

                <form @submit.prevent="submitOrder" class="space-y-7 p-6 md:p-8">

                    <!-- KATEGORI TIKET -->
                    <div>
                        <label class="mb-4 block text-sm font-bold">
                            1. Pilih Kategori Tiket
                        </label>

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                            <label
                                v-for="(price, category) in selectedEvent.prices"
                                :key="category"
                                class="cursor-pointer rounded-xl border p-5 transition"
                                :class="form.ticket_category === category
                                    ? 'border-[#39e58c] bg-[#1b3828]'
                                    : 'border-[#263b30] bg-[#080b09] hover:border-[#39e58c]/50'"
                            >
                                <input
                                    v-model="form.ticket_category"
                                    type="radio"
                                    :value="category"
                                    class="sr-only"
                                />

                                <div class="flex items-center justify-between">
                                    <span class="font-bold text-[#39e58c]">
                                        {{ category }}
                                    </span>

                                    <span
                                        class="flex h-5 w-5 items-center justify-center rounded-full border"
                                        :class="form.ticket_category === category
                                            ? 'border-[#39e58c] bg-[#39e58c]'
                                            : 'border-gray-500'"
                                    >
                                        <span
                                            v-if="form.ticket_category === category"
                                            class="h-2 w-2 rounded-full bg-black"
                                        ></span>
                                    </span>
                                </div>

                                <p class="mt-3 text-lg font-black">
                                    {{ formatRupiah(price) }}
                                </p>
                            </label>
                        </div>

                        <p v-if="form.errors.ticket_category" class="mt-2 text-sm text-red-400">
                            {{ form.errors.ticket_category }}
                        </p>
                    </div>

                    <!-- JUMLAH TIKET -->
                    <div>
                        <label for="quantity" class="mb-3 block text-sm font-bold">
                            2. Jumlah Tiket
                        </label>

                        <input
                            id="quantity"
                            v-model.number="form.quantity"
                            type="number"
                            min="1"
                            max="10"
                            required
                            class="w-full rounded-xl border border-[#263b30] bg-[#080b09] p-4 text-white outline-none transition focus:border-[#39e58c] md:w-64"
                        />

                        <p class="mt-2 text-xs text-gray-400">
                            Minimal 1 tiket dan maksimal 10 tiket.
                        </p>

                        <p v-if="form.errors.quantity" class="mt-2 text-sm text-red-400">
                            {{ form.errors.quantity }}
                        </p>
                    </div>

                    <!-- TOTAL PEMBAYARAN -->
                    <div class="rounded-xl border border-[#28583e] bg-[#080b09] p-6">
                        <p class="text-xs font-bold tracking-widest text-gray-400">
                            RINGKASAN PEMESANAN
                        </p>

                        <div class="mt-4 flex flex-wrap items-center justify-between gap-4">
                            <div>
                                <p class="text-sm text-gray-400">
                                    {{ selectedEvent.name }}
                                </p>

                                <p class="mt-1 font-semibold">
                                    {{ form.ticket_category }} · {{ form.quantity }} tiket
                                </p>
                            </div>

                            <div class="text-right">
                                <p class="text-xs text-gray-400">
                                    Total pembayaran
                                </p>

                                <p class="mt-1 text-2xl font-black text-[#39e58c]">
                                    {{ formatRupiah(totalPrice) }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <p v-if="form.errors.event_name" class="text-sm text-red-400">
                        {{ form.errors.event_name }}
                    </p>

                    <button
                        type="submit"
                        :disabled="form.processing || form.quantity < 1 || form.quantity > 10"
                        class="w-full rounded-xl bg-[#39e58c] py-4 text-sm font-black tracking-wide text-black transition hover:bg-[#2bc879] disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        {{ form.processing ? 'MEMPROSES PESANAN...' : 'KONFIRMASI PESANAN' }}
                    </button>
                </form>
            </section>

            <!-- RIWAYAT PESANAN -->
            <section id="orders" class="mb-12 scroll-mt-8">
                <div class="mb-7">
                    <p class="text-xs font-bold tracking-[0.25em] text-[#39e58c]">
                        TRANSAKSI KAMU
                    </p>

                    <h2 class="mt-2 text-2xl font-black md:text-3xl">
                        Riwayat Pesanan
                    </h2>

                    <p class="mt-2 text-sm text-gray-400">
                        Informasi pesanan dan status pembayaran tiketmu.
                    </p>
                </div>

                <!-- BELUM ADA PESANAN -->
                <div
                    v-if="props.orders.length === 0"
                    class="rounded-2xl border border-dashed border-[#385342] bg-[#121815] px-5 py-14 text-center"
                >
                    <div class="text-4xl">🎫</div>

                    <h3 class="mt-4 text-lg font-bold">
                        Belum Ada Pesanan
                    </h3>

                    <p class="mt-2 text-sm text-gray-400">
                        Kamu belum memiliki pesanan tiket.
                    </p>

                    <a
                        href="#events"
                        class="mt-5 inline-block rounded-xl bg-[#39e58c] px-6 py-3 text-sm font-bold text-black transition hover:bg-[#2bc879]"
                    >
                        PILIH KONSER
                    </a>
                </div>

                <!-- DAFTAR PESANAN -->
                <div v-else class="space-y-5">
                    <article
                        v-for="order in props.orders"
                        :key="order.id"
                        class="overflow-hidden rounded-2xl border border-[#263b30] bg-[#121815]"
                    >
                        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[#263b30] p-5 md:px-7">
                            <div>
                                <p class="text-xs text-gray-400">
                                    KODE PESANAN #{{ order.id }}
                                </p>

                                <h3 class="mt-2 text-xl font-black">
                                    {{ order.event_name }}
                                </h3>
                            </div>

                            <span
                                class="rounded-full px-4 py-2 text-xs font-bold"
                                :class="{
                                    'bg-yellow-500/10 text-yellow-400': order.payment_status === 'pending',
                                    'bg-[#39e58c]/10 text-[#39e58c]': order.payment_status === 'approved',
                                    'bg-red-500/10 text-red-400': order.payment_status === 'rejected',
                                }"
                            >
                                {{ statusLabel(order.payment_status) }}
                            </span>
                        </div>

                        <div class="grid grid-cols-2 gap-6 p-5 md:grid-cols-4 md:px-7">
                            <div>
                                <p class="text-xs text-gray-400">
                                    Kategori
                                </p>
                                <p class="mt-2 text-sm font-bold">
                                    {{ order.ticket_category }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-gray-400">
                                    Jumlah Tiket
                                </p>
                                <p class="mt-2 text-sm font-bold">
                                    {{ order.quantity }} Tiket
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-gray-400">
                                    Total Harga
                                </p>
                                <p class="mt-2 text-sm font-bold text-[#39e58c]">
                                    {{ formatRupiah(order.total_price) }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-gray-400">
                                    Tanggal Konser
                                </p>
                                <p class="mt-2 text-sm font-bold">
                                    {{ formatDate(order.event_date) }}
                                </p>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-4 border-t border-[#263b30] bg-[#0c130f] p-5 md:px-7">
                            <div>
                                <template v-if="order.payment_status === 'approved'">
                                    <p class="text-xs text-gray-400">
                                        Nomor Tiket
                                    </p>

                                    <p class="mt-1 font-black tracking-widest text-[#39e58c]">
                                        #{{ order.ticket_number }}
                                    </p>
                                </template>

                                <template v-else-if="order.payment_status === 'pending'">
                                    <p class="text-sm text-yellow-400">
                                        Menunggu verifikasi pembayaran admin.
                                    </p>
                                </template>

                                <template v-else>
                                    <p class="text-sm text-red-400">
                                        Pembayaran ditolak. Silakan periksa bukti pembayaran.
                                    </p>
                                </template>
                            </div>

                            <div class="flex flex-wrap gap-3">
                                <a
                                    v-if="order.payment_status === 'pending'"
                                    :href="`/payment/${order.id}`"
                                    class="rounded-xl border border-yellow-500/50 px-5 py-3 text-xs font-bold text-yellow-400 transition hover:bg-yellow-500/10"
                                >
                                    LIHAT PEMBAYARAN
                                </a>

                                <a
                                    v-if="order.payment_status === 'approved' && order.ticket_number"
                                    :href="`/my-ticket/${order.id}`"
                                    class="rounded-xl bg-[#39e58c] px-5 py-3 text-xs font-black text-black transition hover:bg-[#2bc879]"
                                >
                                    LIHAT TIKET 🎫
                                </a>
                            </div>
                        </div>
                    </article>
                </div>
            </section>

        </main>

        <!-- FOOTER -->
        <footer class="border-t border-[#263b30] bg-[#0c130f] px-5 py-7 text-center">
            <p class="text-sm font-black tracking-wider">
                EVENT<span class="text-[#39e58c]">HUB</span>
            </p>

            <p class="mt-2 text-xs text-gray-400">
                © 2026 EventHub. Your Music, Your Moment.
            </p>
        </footer>

    </div>
</template>
