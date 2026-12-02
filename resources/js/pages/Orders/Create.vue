
<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';

interface EventItem {
    name: string;
    date: string;
    prices: Record<string, number>;
}

const props = defineProps<{
    events: EventItem[];
}>();

const form = useForm({
    event_name: 'NCT DREAM',
    ticket_category: 'CAT 1',
    quantity: 1,
});

const selectedEvent = computed(() => {
    return props.events.find(
        (event) => event.name === form.event_name
    );
});

const categories = computed(() => {
    return selectedEvent.value?.prices ?? {};
});

const ticketPrice = computed(() => {
    return categories.value[form.ticket_category] ?? 0;
});

const totalPrice = computed(() => {
    return ticketPrice.value * form.quantity;
});

const formatRupiah = (value: number) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(value);
};

const submitOrder = () => {
    form.post('/orders');
};
</script>

<template>
    <Head title="Pesan Tiket - EventHub" />

    <div class="min-h-screen bg-[#080b09] text-white">
        <!-- NAVBAR -->
        <nav class="border-b border-white/10 bg-black/60">
            <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-5">
                <Link href="/" class="text-2xl font-black tracking-wider">
                    EVENT<span class="text-green-400">HUB</span>
                </Link>

                <Link
                    href="/dashboard"
                    class="rounded-full border border-white/20 px-5 py-2 text-sm hover:bg-white/10"
                >
                    Dashboard
                </Link>
            </div>
        </nav>

        <main class="mx-auto max-w-5xl px-6 py-12">
            <!-- JUDUL -->
            <div class="mb-10">
                <p class="mb-3 text-sm font-bold uppercase tracking-[0.3em] text-green-400">
                    EventHub Ticketing
                </p>

                <h1 class="text-3xl font-black md:text-5xl">
                    Pesan Tiket Konser
                </h1>

                <p class="mt-3 text-gray-400">
                    Pilih konser dan kategori tiket favoritmu.
                </p>
            </div>

            <div class="grid gap-8 lg:grid-cols-5">
                <!-- FORM PEMESANAN -->
                <section class="space-y-7 rounded-3xl border border-white/10 bg-[#111713] p-6 lg:col-span-3 md:p-8">
                    <!-- PILIH EVENT -->
                    <div>
                        <label class="mb-3 block font-bold">
                            Pilih Event
                        </label>

                        <select
                            v-model="form.event_name"
                            class="w-full rounded-xl border border-white/10 bg-[#080b09] px-4 py-4 text-white outline-none focus:border-green-400"
                        >
                            <option
                                v-for="event in events"
                                :key="event.name"
                                :value="event.name"
                            >
                                {{ event.name }} — {{ event.date }}
                            </option>
                        </select>

                        <p
                            v-if="form.errors.event_name"
                            class="mt-2 text-sm text-red-400"
                        >
                            {{ form.errors.event_name }}
                        </p>
                    </div>

                    <!-- TANGGAL DAN LOKASI -->
                    <div class="rounded-2xl border border-green-400/20 bg-green-400/5 p-5">
                        <p class="text-sm text-gray-400">
                            Tanggal konser
                        </p>

                        <p class="mt-1 text-lg font-bold text-green-400">
                            {{ selectedEvent?.date }}
                        </p>

                        <p class="mt-4 text-sm text-gray-400">
                            Lokasi
                        </p>

                        <p class="mt-1 font-semibold">
                            Stadion Gelora Bung Karno (GBK)
                        </p>

                        <p class="mt-1 text-sm text-gray-400">
                            Jakarta Pusat · 19:00 WIB
                        </p>
                    </div>

                    <!-- KATEGORI TIKET -->
                    <div>
                        <label class="mb-3 block font-bold">
                            Kategori Tiket
                        </label>

                        <div class="grid grid-cols-3 gap-3">
                            <button
                                v-for="(price, category) in categories"
                                :key="category"
                                type="button"
                                @click="form.ticket_category = category"
                                class="rounded-xl border p-4 text-left transition"
                                :class="
                                    form.ticket_category === category
                                        ? 'border-green-400 bg-green-400/10'
                                        : 'border-white/10 bg-black/20 hover:border-white/30'
                                "
                            >
                                <p
                                    class="font-black"
                                    :class="form.ticket_category === category ? 'text-green-400' : 'text-white'"
                                >
                                    {{ category }}
                                </p>

                                <p class="mt-2 text-xs text-gray-400">
                                    {{ formatRupiah(price) }}
                                </p>
                            </button>
                        </div>

                        <p
                            v-if="form.errors.ticket_category"
                            class="mt-2 text-sm text-red-400"
                        >
                            {{ form.errors.ticket_category }}
                        </p>
                    </div>

                    <!-- JUMLAH TIKET -->
                    <div>
                        <label class="mb-3 block font-bold">
                            Jumlah Tiket
                        </label>

                        <div class="flex items-center gap-4">
                            <button
                                type="button"
                                @click="form.quantity = Math.max(1, form.quantity - 1)"
                                class="flex h-11 w-11 items-center justify-center rounded-xl border border-white/20 text-xl hover:bg-white/10"
                            >
                                -
                            </button>

                            <span class="w-10 text-center text-xl font-bold">
                                {{ form.quantity }}
                            </span>

                            <button
                                type="button"
                                @click="form.quantity = Math.min(10, form.quantity + 1)"
                                class="flex h-11 w-11 items-center justify-center rounded-xl border border-white/20 text-xl hover:bg-white/10"
                            >
                                +
                            </button>

                            <span class="text-sm text-gray-500">
                                Maksimal 10 tiket
                            </span>
                        </div>

                        <p
                            v-if="form.errors.quantity"
                            class="mt-2 text-sm text-red-400"
                        >
                            {{ form.errors.quantity }}
                        </p>
                    </div>
                </section>

                <!-- RINGKASAN PESANAN -->
                <section class="h-fit rounded-3xl border border-green-400/20 bg-[#111713] p-6 lg:col-span-2 md:p-8">
                    <h2 class="text-xl font-black">
                        Ringkasan Pesanan
                    </h2>

                    <div class="my-6 space-y-4 border-b border-white/10 pb-6">
                        <div class="flex justify-between gap-4">
                            <span class="text-gray-400">Event</span>
                            <span class="text-right font-bold">
                                {{ form.event_name }}
                            </span>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-gray-400">Kategori</span>
                            <span class="font-bold">
                                {{ form.ticket_category }}
                            </span>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-gray-400">Harga tiket</span>
                            <span class="font-bold">
                                {{ formatRupiah(ticketPrice) }}
                            </span>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-gray-400">Jumlah</span>
                            <span class="font-bold">
                                {{ form.quantity }} tiket
                            </span>
                        </div>
                    </div>

                    <div class="mb-7">
                        <p class="text-sm text-gray-400">
                            Total Pembayaran
                        </p>

                        <p class="mt-2 text-2xl font-black text-green-400">
                            {{ formatRupiah(totalPrice) }}
                        </p>
                    </div>

                    <button
                        type="button"
                        @click="submitOrder"
                        :disabled="form.processing"
                        class="w-full rounded-xl bg-green-400 px-5 py-4 font-black text-black transition hover:bg-green-300 disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        {{ form.processing ? 'Memproses...' : 'LANJUTKAN PEMBAYARAN' }}
                    </button>

                    <p class="mt-4 text-center text-xs leading-relaxed text-gray-500">
                        Pastikan event, kategori, dan jumlah tiket sudah benar sebelum melanjutkan.
                    </p>
                </section>
            </div>
        </main>
    </div>
</template>