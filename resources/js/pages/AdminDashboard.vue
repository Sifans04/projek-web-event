
<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

import {
    Chart as ChartJS,
    Title,
    Tooltip,
    Legend,
    BarElement,
    CategoryScale,
    LinearScale,
    ArcElement,
} from 'chart.js';

import { Bar, Doughnut } from 'vue-chartjs';

ChartJS.register(
    Title,
    Tooltip,
    Legend,
    BarElement,
    CategoryScale,
    LinearScale,
    ArcElement,
);

interface Statistics {
    total_orders: number;
    tickets_sold: number;
    pending_orders: number;
    visitors_present: number;
    total_revenue: number;
}

interface Event {
    name: string;
    date: string;
}

interface SalesSummary {
    name: string;
    tickets_sold: number;
    revenue: number | string;
}

interface Order {
    id: number;
    buyer_name: string;
    buyer_email: string;
    event_name: string;
    ticket_category: string;
    quantity: number;
    total_price: number;
    payment_proof?: string | null;
    payment_proof_url?: string | null;
    payment_status: string;
    ticket_number?: string | null;
    checked_in_at?: string | null;
    checked_out_at?: string | null;
}

interface Filters {
    event: string;
    status: string;
}

const props = defineProps<{
    statistics: Statistics;
    orders: Order[];
    events: Event[];
    salesByEvent: SalesSummary[];
    salesByCategory: SalesSummary[];
    filters: Filters;
}>();

// ==========================================
// FILTER
// ==========================================

const selectedEvent = ref(props.filters.event ?? 'all');
const selectedStatus = ref(props.filters.status ?? 'all');

const selectedDateFrom = ref('');
const selectedDateTo = ref('');

watch(
    () => props.filters,
    (newFilters) => {
        selectedEvent.value = newFilters.event ?? 'all';
        selectedStatus.value = newFilters.status ?? 'all';
    },
    { deep: true },
);

const applyFilters = () => {
    router.get(
        window.location.pathname,
        {
            event: selectedEvent.value,
            status: selectedStatus.value,
        },
        {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        },
    );
};

const resetFilters = () => {
    selectedEvent.value = 'all';
    selectedStatus.value = 'all';
    selectedDateFrom.value = '';
    selectedDateTo.value = '';

    applyFilters();
};

const exportUrl = computed(() => {
    const params = new URLSearchParams();

    params.set('event', selectedEvent.value);
    params.set('status', selectedStatus.value);

    if (selectedDateFrom.value) {
        params.set('date_from', selectedDateFrom.value);
    }

    if (selectedDateTo.value) {
        params.set('date_to', selectedDateTo.value);
    }

    return `/admin/reports/export?${params.toString()}`;
});

// ==========================================
// FORMAT RUPIAH
// ==========================================

const formatRupiah = (value: number | string) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
    }).format(Number(value) || 0);
};

// ==========================================
// FORMAT TANGGAL
// ==========================================

const formatDate = (value?: string | null) => {
    if (!value) return '-';

    const date = new Date(value);

    if (Number.isNaN(date.getTime())) return value;

    return new Intl.DateTimeFormat('id-ID', {
        day: '2-digit',
        month: 'long',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    }).format(date);
};

// ==========================================
// STATUS PEMBAYARAN
// ==========================================

const paymentStatusLabel = (status: string) => {
    const labels: Record<string, string> = {
        pending: 'Menunggu Verifikasi',
        approved: 'Disetujui',
        rejected: 'Ditolak',
    };

    return labels[status] ?? status;
};

// ==========================================
// APPROVE PEMBAYARAN
// ==========================================

const approveOrder = (id: number) => {
    if (!confirm('Yakin ingin menyetujui pembayaran pesanan ini?')) {
        return;
    }

    router.post(
        `/admin/orders/${id}/approve`,
        {},
        {
            preserveScroll: true,
        },
    );
};

// ==========================================
// REJECT PEMBAYARAN
// ==========================================

const rejectOrder = (id: number) => {
    if (!confirm('Yakin ingin menolak pembayaran pesanan ini?')) {
        return;
    }

    router.post(
        `/admin/orders/${id}/reject`,
        {},
        {
            preserveScroll: true,
        },
    );
};

// ==========================================
// KIRIM ULANG TIKET KE EMAIL
// ==========================================

const resendTicket = (id: number) => {
    if (!confirm('Kirim ulang tiket PDF dan QR Code ke email pembeli?')) {
        return;
    }

    router.post(
        `/admin/orders/${id}/resend-ticket`,
        {},
        {
            preserveScroll: true,
        },
    );
};

// ==========================================
// CHECK-IN
// ==========================================

const checkInOrder = (id: number) => {
    if (!confirm('Lakukan check-in untuk pengunjung ini?')) {
        return;
    }

    router.post(
        `/admin/orders/${id}/check-in`,
        {},
        {
            preserveScroll: true,
        },
    );
};

// ==========================================
// CHECK-OUT
// ==========================================

const checkOutOrder = (id: number) => {
    if (!confirm('Lakukan check-out untuk pengunjung ini?')) {
        return;
    }

    router.post(
        `/admin/orders/${id}/check-out`,
        {},
        {
            preserveScroll: true,
        },
    );
};

// ==========================================
// KARTU STATISTIK
// ==========================================

const statisticCards = computed(() => [
    {
        label: 'Total Pesanan',
        value: props.statistics.total_orders,
        icon: '🧾',
        description: 'Seluruh pesanan masuk',
    },
    {
        label: 'Tiket Terjual',
        value: props.statistics.tickets_sold,
        icon: '🎟️',
        description: 'Pembayaran disetujui',
    },
    {
        label: 'Menunggu Verifikasi',
        value: props.statistics.pending_orders,
        icon: '⏳',
        description: 'Pesanan perlu diperiksa',
    },
    {
        label: 'Pengunjung di Venue',
        value: props.statistics.visitors_present,
        icon: '👥',
        description: 'Sudah check-in, belum check-out',
    },
    {
        label: 'Total Pendapatan',
        value: formatRupiah(props.statistics.total_revenue),
        icon: '💰',
        description: 'Dari pembayaran disetujui',
    },
]);

// ==========================================
// GRAFIK TIKET TERJUAL PER EVENT
// ==========================================

const ticketChartData = computed(() => ({
    labels: props.salesByEvent.map((item) => item.name),
    datasets: [
        {
            label: 'Tiket Terjual',
            data: props.salesByEvent.map(
                (item) => Number(item.tickets_sold) || 0,
            ),
            backgroundColor: '#b8f34b',
            borderColor: '#b8f34b',
            borderRadius: 8,
            maxBarThickness: 65,
        },
    ],
}));

const ticketChartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            display: false,
        },
        tooltip: {
            callbacks: {
                label: (context: any) => `${context.parsed.y} tiket`,
            },
        },
    },
    scales: {
        x: {
            ticks: {
                color: '#c2cec5',
            },
            grid: {
                display: false,
            },
        },
        y: {
            beginAtZero: true,
            ticks: {
                precision: 0,
                color: '#c2cec5',
            },
            grid: {
                color: '#29372f',
            },
        },
    },
};

// ==========================================
// GRAFIK PENDAPATAN PER KATEGORI
// ==========================================

const revenueChartData = computed(() => ({
    labels: props.salesByCategory.map((item) => item.name),
    datasets: [
        {
            label: 'Pendapatan',
            data: props.salesByCategory.map(
                (item) => Number(item.revenue) || 0,
            ),
            backgroundColor: [
                '#b8f34b',
                '#6fae45',
                '#416c36',
                '#9bcf75',
                '#d4ed9e',
            ],
            borderColor: '#141c17',
            borderWidth: 3,
        },
    ],
}));

const revenueChartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            position: 'bottom' as const,
            labels: {
                color: '#d7e4da',
                padding: 18,
            },
        },
        tooltip: {
            callbacks: {
                label: (context: any) => {
                    return `${context.label}: ${formatRupiah(context.parsed)}`;
                },
            },
        },
    },
};
</script>

<template>
    <Head title="Admin Dashboard - EventHub" />

    <div class="admin-layout">

        <!-- SIDEBAR -->
        <aside class="sidebar">
            <div class="sidebar-brand">
                <div class="brand-icon">E</div>
                <div>
                    <h2>EventHub</h2>
                    <span>ADMIN PANEL</span>
                </div>
            </div>

            <div class="sidebar-menu">
                <p class="menu-label">MENU UTAMA</p>

                <a href="#dashboard" class="menu-item active">
                    <span>📊</span>
                    Dashboard
                </a>

                <a href="#grafik" class="menu-item">
                    <span>📈</span>
                    Grafik Penjualan
                </a>

                <a href="#events" class="menu-item">
                    <span>🎤</span>
                    Daftar Event
                </a>

                <a href="#orders" class="menu-item">
                    <span>🧾</span>
                    Data Pesanan
                </a>

                <a href="#attendance" class="menu-item">
                    <span>👥</span>
                    Kehadiran
                </a>
            </div>

            <div class="sidebar-bottom">
                <div class="admin-profile">
                    <div class="profile-avatar">A</div>
                    <div>
                        <strong>Administrator</strong>
                        <span>Admin EventHub</span>
                    </div>
                </div>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="main-content" id="dashboard">

            <!-- TOPBAR -->
            <header class="topbar">
                <div>
                    <p class="topbar-subtitle">EVENT MANAGEMENT</p>
                    <h1>Dashboard Admin</h1>
                </div>

                <div class="topbar-actions">
                    <div class="admin-badge">
                        <span class="online-dot"></span>
                        Admin
                    </div>

                    <Link
                        href="/logout"
                        method="post"
                        as="button"
                        class="btn-logout"
                    >
                        <span>↪</span>
                        Logout
                    </Link>
                </div>
            </header>

            <!-- WELCOME -->
            <section class="welcome-card">
                <div class="welcome-content">
                    <span class="welcome-label">EVENTHUB ADMINISTRATION</span>
                    <h2>Selamat Datang di Dashboard EventHub!</h2>
                    <p>
                        Kelola event, pantau penjualan tiket, verifikasi
                        pembayaran, dan pantau kehadiran pengunjung.
                    </p>
                </div>

                <div class="welcome-decoration">🎤</div>
            </section>

            <!-- STATISTICS -->
            <section class="statistics-grid">
                <article
                    v-for="(card, index) in statisticCards"
                    :key="index"
                    class="stat-card"
                >
                    <div class="stat-top">
                        <span class="stat-label">{{ card.label }}</span>
                        <span class="stat-icon">{{ card.icon }}</span>
                    </div>

                    <h3>{{ card.value }}</h3>
                    <p>{{ card.description }}</p>
                </article>
            </section>

            <!-- SALES CHARTS -->
            <section class="content-section" id="grafik">
                <div class="section-heading">
                    <div>
                        <span class="section-eyebrow">ANALYTICS</span>
                        <h2>Grafik Penjualan</h2>
                        <p>
                            Visualisasi penjualan tiket dan pendapatan EventHub.
                        </p>
                    </div>
                </div>

                <div class="charts-grid">
                    <article class="chart-card">
                        <div class="chart-heading">
                            <div>
                                <h3>Tiket Terjual per Event</h3>
                                <p>Perbandingan jumlah tiket terjual</p>
                            </div>
                            <span class="chart-icon">🎟️</span>
                        </div>

                        <div
                            v-if="salesByEvent.length > 0"
                            class="chart-container"
                        >
                            <Bar
                                :data="ticketChartData"
                                :options="ticketChartOptions"
                            />
                        </div>

                        <div v-else class="chart-empty">
                            Belum ada data penjualan tiket.
                        </div>
                    </article>

                    <article class="chart-card">
                        <div class="chart-heading">
                            <div>
                                <h3>Pendapatan per Kategori</h3>
                                <p>Perbandingan pendapatan tiket</p>
                            </div>
                            <span class="chart-icon">💰</span>
                        </div>

                        <div
                            v-if="salesByCategory.length > 0"
                            class="chart-container doughnut-container"
                        >
                            <Doughnut
                                :data="revenueChartData"
                                :options="revenueChartOptions"
                            />
                        </div>

                        <div v-else class="chart-empty">
                            Belum ada data pendapatan.
                        </div>
                    </article>
                </div>
            </section>

            <!-- EVENT LIST -->
            <section class="content-section" id="events">
                <div class="section-heading">
                    <div>
                        <span class="section-eyebrow">UPCOMING EVENTS</span>
                        <h2>Daftar Event</h2>
                        <p>Event yang tersedia di EventHub.</p>
                    </div>
                </div>

                <div class="events-grid">
                    <article
                        v-for="(event, index) in events"
                        :key="index"
                        class="event-card"
                    >
                        <div class="event-cover">
                            <span class="event-number">
                                EVENT 0{{ index + 1 }}
                            </span>
                            <span class="event-mic">🎤</span>
                        </div>

                        <div class="event-info">
                            <h3>{{ event.name }}</h3>

                            <p>
                                <span>📅</span>
                                {{ event.date }}
                            </p>

                            <p>
                                <span>📍</span>
                                Stadion Gelora Bung Karno
                            </p>

                            <span class="event-time">
                                19:00 WIB - Sampai selesai
                            </span>
                        </div>
                    </article>
                </div>
            </section>

            <!-- SALES REPORT -->
            <section class="content-section">
                <div class="section-heading">
                    <div>
                        <span class="section-eyebrow">SALES REPORT</span>
                        <h2>Laporan Penjualan</h2>
                        <p>
                            Ringkasan penjualan berdasarkan event dan kategori.
                        </p>
                    </div>
                </div>

                <div class="report-grid">
                    <article class="report-card">
                        <h3>Penjualan Berdasarkan Event</h3>

                        <div class="table-wrapper">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Nama Event</th>
                                        <th>Tiket Terjual</th>
                                        <th>Pendapatan</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr
                                        v-for="item in salesByEvent"
                                        :key="item.name"
                                    >
                                        <td>{{ item.name }}</td>
                                        <td>{{ item.tickets_sold }}</td>
                                        <td>{{ formatRupiah(item.revenue) }}</td>
                                    </tr>

                                    <tr v-if="salesByEvent.length === 0">
                                        <td colspan="3" class="empty-cell">
                                            Belum ada data penjualan.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </article>

                    <article class="report-card">
                        <h3>Penjualan Berdasarkan Kategori</h3>

                        <div class="table-wrapper">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Kategori</th>
                                        <th>Tiket Terjual</th>
                                        <th>Pendapatan</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr
                                        v-for="item in salesByCategory"
                                        :key="item.name"
                                    >
                                        <td>{{ item.name }}</td>
                                        <td>{{ item.tickets_sold }}</td>
                                        <td>{{ formatRupiah(item.revenue) }}</td>
                                    </tr>

                                    <tr v-if="salesByCategory.length === 0">
                                        <td colspan="3" class="empty-cell">
                                            Belum ada data penjualan.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </article>
                </div>
            </section>

            <!-- DATA PESANAN -->
            <section class="content-section" id="orders">
                <div class="section-heading">
                    <div>
                        <span class="section-eyebrow">ORDER MANAGEMENT</span>
                        <h2>Data Pesanan</h2>
                        <p>
                            Filter pesanan dan unduh laporan sesuai kebutuhan.
                        </p>
                    </div>

                    <a :href="exportUrl" class="btn-export">
                        <span>📥</span>
                        Download Laporan Excel
                    </a>
                </div>

                <!-- FILTER -->
                <div class="filter-card">
                    <div class="filter-group">
                        <label for="event-filter">Pilih Event</label>

                        <select
                            id="event-filter"
                            v-model="selectedEvent"
                        >
                            <option value="all">Semua Event</option>
                            <option value="NCT DREAM">NCT DREAM</option>
                            <option value="NCT 127">NCT 127</option>
                            <option value="WAYV">WAYV</option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label for="status-filter">Status Pembayaran</label>

                        <select
                            id="status-filter"
                            v-model="selectedStatus"
                        >
                            <option value="all">Semua Status</option>
                            <option value="pending">Menunggu Verifikasi</option>
                            <option value="approved">Disetujui</option>
                            <option value="rejected">Ditolak</option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label for="date-from">Tanggal Pesanan Dari</label>

                        <input
                            id="date-from"
                            v-model="selectedDateFrom"
                            type="date"
                        />
                    </div>

                    <div class="filter-group">
                        <label for="date-to">Tanggal Pesanan Sampai</label>

                        <input
                            id="date-to"
                            v-model="selectedDateTo"
                            type="date"
                            :min="selectedDateFrom || undefined"
                        />
                    </div>

                    <div class="filter-actions">
                        <button
                            type="button"
                            class="btn-filter"
                            @click="applyFilters"
                        >
                            <span>🔍</span>
                            Terapkan Filter
                        </button>

                        <button
                            type="button"
                            class="btn-reset"
                            @click="resetFilters"
                        >
                            Reset
                        </button>
                    </div>
                </div>

                <div class="filter-result">
                    Menampilkan
                    <strong>{{ orders.length }}</strong>
                    pesanan

                    <span v-if="filters.event && filters.event !== 'all'">
                        untuk event <strong>{{ filters.event }}</strong>
                    </span>

                    <span v-if="filters.status && filters.status !== 'all'">
                        dengan status
                        <strong>{{ paymentStatusLabel(filters.status) }}</strong>
                    </span>
                </div>

                <!-- ORDER CARDS -->
                <div class="orders-container">
                    <article
                        v-for="order in orders"
                        :key="order.id"
                        class="order-card"
                    >
                        <div class="order-header">
                            <div>
                                <span class="order-id">
                                    PESANAN #{{ order.id }}
                                </span>

                                <h3>{{ order.buyer_name }}</h3>
                                <p>{{ order.buyer_email }}</p>
                            </div>

                            <span
                                class="status-badge"
                                :class="`status-${order.payment_status}`"
                            >
                                {{ paymentStatusLabel(order.payment_status) }}
                            </span>
                        </div>

                        <div class="order-details">
                            <div class="detail-item">
                                <span>Nama Event</span>
                                <strong>{{ order.event_name }}</strong>
                            </div>

                            <div class="detail-item">
                                <span>Kategori Tiket</span>
                                <strong>{{ order.ticket_category }}</strong>
                            </div>

                            <div class="detail-item">
                                <span>Jumlah Tiket</span>
                                <strong>{{ order.quantity }} tiket</strong>
                            </div>

                            <div class="detail-item">
                                <span>Total Pembayaran</span>
                                <strong class="price-text">
                                    {{ formatRupiah(order.total_price) }}
                                </strong>
                            </div>
                        </div>

                        <!-- PAYMENT PROOF -->
                        <div class="payment-proof">
                            <div>
                                <h4>Bukti Pembayaran</h4>

                                <a
                                    v-if="order.payment_proof_url"
                                    :href="order.payment_proof_url"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="proof-link"
                                >
                                    <span>🖼️</span>
                                    Lihat Bukti Pembayaran
                                </a>

                                <span v-else class="no-proof">
                                    Belum ada bukti pembayaran.
                                </span>
                            </div>

                            <div
                                v-if="order.payment_status === 'pending'"
                                class="verification-actions"
                            >
                                <button
                                    class="btn-approve"
                                    @click="approveOrder(order.id)"
                                >
                                    ✓ Setujui
                                </button>

                                <button
                                    class="btn-reject"
                                    @click="rejectOrder(order.id)"
                                >
                                    ✕ Tolak
                                </button>
                            </div>
                        </div>

                        <!-- TICKET NUMBER DAN KIRIM ULANG -->
                        <div
                            v-if="order.payment_status === 'approved'"
                            class="ticket-info"
                        >
                            <div>
                                <span>Nomor Tiket</span>
                                <strong>
                                    {{ order.ticket_number || 'Belum tersedia' }}
                                </strong>
                            </div>

                            <div class="ticket-actions">
                                <span class="approved-label">
                                    ✓ Pembayaran Disetujui
                                </span>

                                <button
                                    v-if="order.ticket_number"
                                    type="button"
                                    class="btn-resend-ticket"
                                    @click="resendTicket(order.id)"
                                >
                                    📧 Kirim Ulang Tiket
                                </button>
                            </div>
                        </div>

                        <!-- ATTENDANCE -->
                        <div
                            v-if="order.payment_status === 'approved'"
                            class="attendance-section"
                            id="attendance"
                        >
                            <div class="attendance-heading">
                                <div>
                                    <h4>Presensi Pengunjung</h4>
                                    <p>
                                        Catatan waktu kedatangan dan kepulangan
                                        pengunjung.
                                    </p>
                                </div>

                                <span class="attendance-icon">👥</span>
                            </div>

                            <div class="attendance-times">
                                <div class="attendance-time">
                                    <span>Waktu Check-in</span>
                                    <strong>
                                        {{ formatDate(order.checked_in_at) }}
                                    </strong>
                                </div>

                                <div class="attendance-time">
                                    <span>Waktu Check-out</span>
                                    <strong>
                                        {{ formatDate(order.checked_out_at) }}
                                    </strong>
                                </div>
                            </div>

                            <div class="attendance-actions">
                                <button
                                    v-if="!order.checked_in_at"
                                    class="btn-checkin"
                                    @click="checkInOrder(order.id)"
                                >
                                    ✓ Check-in Pengunjung
                                </button>

                                <button
                                    v-else-if="!order.checked_out_at"
                                    class="btn-checkout"
                                    @click="checkOutOrder(order.id)"
                                >
                                    ↗ Check-out Pengunjung
                                </button>

                                <span
                                    v-else
                                    class="attendance-complete"
                                >
                                    ✓ Check-in dan Check-out Selesai
                                </span>
                            </div>
                        </div>
                    </article>

                    <div v-if="orders.length === 0" class="empty-orders">
                        <span>📭</span>
                        <h3>Pesanan Tidak Ditemukan</h3>
                        <p>
                            Belum ada pesanan yang sesuai dengan filter pilihanmu.
                        </p>
                    </div>
                </div>
            </section>

            <!-- FOOTER -->
            <footer class="dashboard-footer">
                <p>© 2026 EventHub Admin Dashboard</p>
                <span>Made with 💚 for EventHub</span>
            </footer>

        </main>
    </div>
</template>

<style scoped>
:global(*) {
    box-sizing: border-box;
}

:global(body) {
    margin: 0;
    background: #0b100d;
    color: #f5f7f5;
    font-family: Inter, Arial, sans-serif;
}

.admin-layout {
    min-height: 100vh;
    background: #0b100d;
}

/* SIDEBAR */

.sidebar {
    position: fixed;
    inset: 0 auto 0 0;
    z-index: 10;
    display: flex;
    width: 245px;
    flex-direction: column;
    padding: 25px 17px;
    border-right: 1px solid #253129;
    background: #111914;
}

.sidebar-brand {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 0 8px 30px;
}

.brand-icon {
    display: grid;
    width: 42px;
    height: 42px;
    place-items: center;
    border-radius: 12px;
    background: #b8f34b;
    color: #10180e;
    font-size: 23px;
    font-weight: 900;
}

.sidebar-brand h2 {
    margin: 0;
    color: #f5f7f5;
    font-size: 19px;
}

.sidebar-brand span {
    display: block;
    margin-top: 4px;
    color: #91a097;
    font-size: 9px;
    letter-spacing: 2px;
}

.menu-label {
    margin: 12px 10px;
    color: #75837a;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1.5px;
}

.sidebar-menu {
    display: flex;
    flex-direction: column;
    gap: 7px;
}

.menu-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 13px 12px;
    border-radius: 9px;
    color: #aab7ae;
    font-size: 13px;
    text-decoration: none;
    transition: 0.2s;
}

.menu-item:hover,
.menu-item.active {
    background: #263a27;
    color: #c5f77a;
}

.sidebar-bottom {
    margin-top: auto;
}

.admin-profile {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 15px 7px 0;
    border-top: 1px solid #29352e;
}

.profile-avatar {
    display: grid;
    width: 37px;
    height: 37px;
    place-items: center;
    border-radius: 50%;
    background: #b8f34b;
    color: #111914;
    font-weight: 800;
}

.admin-profile strong {
    display: block;
    font-size: 12px;
}

.admin-profile span {
    display: block;
    margin-top: 4px;
    color: #91a097;
    font-size: 10px;
}

/* MAIN */

.main-content {
    max-width: 1800px;
    margin-left: 245px;
    padding: 30px 35px;
}

.topbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 28px;
}

.topbar-subtitle,
.section-eyebrow {
    color: #a9e65c;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.7px;
}

.topbar h1 {
    margin: 7px 0 0;
    font-size: 27px;
}

/* ADMIN BADGE DAN LOGOUT */

.topbar-actions {
    display: flex;
    align-items: center;
    gap: 12px;
}

.admin-badge {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 9px 15px;
    border: 1px solid #344c35;
    border-radius: 30px;
    background: #19251b;
    color: #c5f77a;
    font-size: 12px;
}

.online-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #b8f34b;
}

.btn-logout {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 10px 17px;
    border: 1px solid #713737;
    border-radius: 30px;
    background: #321d1d;
    color: #ffaaaa;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: 0.2s;
}

.btn-logout:hover {
    border-color: #ff7777;
    background: #482727;
    color: white;
}

/* WELCOME */

.welcome-card {
    position: relative;
    display: flex;
    min-height: 175px;
    align-items: center;
    justify-content: space-between;
    overflow: hidden;
    padding: 30px;
    border: 1px solid #385333;
    border-radius: 16px;
    background: linear-gradient(110deg, #1b3020, #17231a 65%, #263d24);
}

.welcome-content {
    position: relative;
    z-index: 1;
    max-width: 650px;
}

.welcome-label {
    color: #b8f34b;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.8px;
}

.welcome-card h2 {
    margin: 12px 0 9px;
    font-size: 23px;
}

.welcome-card p {
    margin: 0;
    color: #b5c2b8;
    font-size: 13px;
    line-height: 1.7;
}

.welcome-decoration {
    margin-right: 35px;
    font-size: 75px;
    opacity: 0.9;
}

/* STATISTICS */

.statistics-grid {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 14px;
    margin-top: 22px;
}

.stat-card {
    min-width: 0;
    padding: 19px;
    border: 1px solid #29372f;
    border-radius: 13px;
    background: #141c17;
}

.stat-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
}

.stat-label {
    color: #aab7ae;
    font-size: 11px;
}

.stat-icon {
    font-size: 21px;
}

.stat-card h3 {
    overflow-wrap: anywhere;
    margin: 18px 0 7px;
    color: #c5f77a;
    font-size: 24px;
}

.stat-card p {
    margin: 0;
    color: #7f9084;
    font-size: 10px;
}

/* SECTIONS */

.content-section {
    margin-top: 35px;
    scroll-margin-top: 25px;
}

.section-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 17px;
}

.section-heading h2 {
    margin: 7px 0;
    font-size: 21px;
}

.section-heading p {
    margin: 0;
    color: #91a097;
    font-size: 12px;
}

/* CHARTS */

.charts-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
}

.chart-card {
    min-width: 0;
    padding: 22px;
    border: 1px solid #29372f;
    border-radius: 14px;
    background: #141c17;
}

.chart-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 20px;
}

.chart-heading h3 {
    margin: 0;
    font-size: 15px;
}

.chart-heading p {
    margin: 7px 0 0;
    color: #91a097;
    font-size: 11px;
}

.chart-icon {
    font-size: 24px;
}

.chart-container {
    position: relative;
    width: 100%;
    height: 280px;
}

.doughnut-container {
    height: 300px;
}

.chart-empty {
    display: grid;
    min-height: 250px;
    place-items: center;
    color: #91a097;
    font-size: 12px;
}

/* EVENTS */

.events-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 17px;
}

.event-card {
    overflow: hidden;
    border: 1px solid #29372f;
    border-radius: 13px;
    background: #141c17;
}

.event-cover {
    display: flex;
    height: 110px;
    align-items: center;
    justify-content: space-between;
    padding: 18px;
    background: linear-gradient(120deg, #28452b, #17251a);
}

.event-number {
    color: #c5f77a;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.5px;
}

.event-mic {
    font-size: 38px;
}

.event-info {
    padding: 18px;
}

.event-info h3 {
    margin: 0 0 13px;
    font-size: 17px;
}

.event-info p {
    display: flex;
    gap: 9px;
    color: #b0beb4;
    font-size: 11px;
}

.event-time {
    display: inline-block;
    margin-top: 8px;
    padding: 7px 10px;
    border-radius: 6px;
    background: #253626;
    color: #c5f77a;
    font-size: 10px;
}

/* REPORTS */

.report-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 17px;
}

.report-card {
    min-width: 0;
    padding: 21px;
    border: 1px solid #29372f;
    border-radius: 13px;
    background: #141c17;
}

.report-card h3 {
    margin: 0 0 18px;
    font-size: 15px;
}

.table-wrapper {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
}

th {
    padding: 12px 10px;
    border-bottom: 1px solid #344238;
    color: #9eafa3;
    font-size: 10px;
    white-space: nowrap;
}

td {
    padding: 13px 10px;
    border-bottom: 1px solid #253129;
    color: #d8e2da;
    font-size: 11px;
}

.empty-cell {
    padding: 25px;
    color: #91a097;
    text-align: center;
}

/* EXPORT */

.btn-export {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 12px 17px;
    border: 1px solid #b8f34b;
    border-radius: 9px;
    background: #b8f34b;
    color: #14200f;
    font-size: 11px;
    font-weight: 800;
    text-decoration: none;
    transition: 0.2s;
    white-space: nowrap;
}

.btn-export:hover {
    transform: translateY(-2px);
    background: #d0ff78;
    box-shadow: 0 5px 18px rgba(184, 243, 75, 0.15);
}

/* FILTER */

.filter-card {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    align-items: end;
    gap: 15px;
    padding: 20px;
    border: 1px solid #29372f;
    border-radius: 13px;
    background: #141c17;
}

.filter-group {
    display: flex;
    min-width: 0;
    flex-direction: column;
    gap: 9px;
}

.filter-group label {
    color: #c5d1c8;
    font-size: 11px;
    font-weight: 700;
}

.filter-group select,
.filter-group input[type="date"] {
    width: 100%;
    min-width: 0;
    padding: 12px;
    border: 1px solid #394b3e;
    border-radius: 8px;
    outline: none;
    background: #101713;
    color: #f5f7f5;
    font-size: 12px;
}

.filter-group input[type="date"] {
    color-scheme: dark;
}

.filter-group select:focus,
.filter-group input[type="date"]:focus {
    border-color: #b8f34b;
}

.filter-actions {
    display: flex;
    grid-column: 1 / -1;
    gap: 8px;
}

.filter-actions button {
    padding: 12px 15px;
    border: 0;
    border-radius: 8px;
    cursor: pointer;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.btn-filter {
    background: #b8f34b;
    color: #14200f;
}

.btn-filter:hover {
    background: #d0ff78;
}

.btn-reset {
    background: #29372f;
    color: #dce8de;
}

.btn-reset:hover {
    background: #394b3e;
}

.filter-result {
    margin: 16px 0;
    color: #91a097;
    font-size: 11px;
}

.filter-result strong {
    color: #c5f77a;
}

/* ORDERS */

.orders-container {
    display: flex;
    flex-direction: column;
    gap: 17px;
}

.order-card {
    padding: 22px;
    border: 1px solid #29372f;
    border-radius: 14px;
    background: #141c17;
}

.order-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 15px;
    padding-bottom: 17px;
    border-bottom: 1px solid #29372f;
}

.order-id {
    color: #a9e65c;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.3px;
}

.order-header h3 {
    margin: 8px 0 5px;
    font-size: 16px;
}

.order-header p {
    margin: 0;
    color: #91a097;
    font-size: 11px;
    overflow-wrap: anywhere;
}

.status-badge {
    padding: 8px 11px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.status-pending {
    background: #45371d;
    color: #f5d17b;
}

.status-approved {
    background: #203d26;
    color: #b8f34b;
}

.status-rejected {
    background: #482727;
    color: #ff9b9b;
}

.order-details {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 15px;
    padding: 20px 0;
}

.detail-item span {
    display: block;
    margin-bottom: 8px;
    color: #91a097;
    font-size: 10px;
}

.detail-item strong {
    color: #e7eee9;
    font-size: 12px;
    overflow-wrap: anywhere;
}

.detail-item .price-text {
    color: #c5f77a;
}

/* PAYMENT PROOF */

.payment-proof {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding: 16px;
    border: 1px solid #29372f;
    border-radius: 10px;
    background: #101713;
}

.payment-proof h4 {
    margin: 0 0 10px;
    font-size: 12px;
}

.proof-link {
    color: #b8f34b;
    font-size: 11px;
    text-decoration: none;
}

.proof-link:hover {
    text-decoration: underline;
}

.no-proof {
    color: #91a097;
    font-size: 11px;
}

.verification-actions {
    display: flex;
    gap: 8px;
}

.verification-actions button,
.attendance-actions button {
    padding: 10px 13px;
    border: 0;
    border-radius: 7px;
    cursor: pointer;
    font-size: 11px;
    font-weight: 700;
    transition: 0.2s;
}

.btn-approve,
.btn-checkin {
    background: #b8f34b;
    color: #14200f;
}

.btn-approve:hover,
.btn-checkin:hover {
    background: #d0ff78;
}

.btn-reject {
    background: #482727;
    color: #ffaaaa;
}

.btn-reject:hover {
    background: #613131;
}

/* TICKET */

.ticket-info {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-top: 15px;
    padding: 15px;
    border: 1px solid #395b34;
    border-radius: 9px;
    background: #1a2c1c;
}

.ticket-info > div:first-child span {
    display: block;
    margin-bottom: 6px;
    color: #aab7ae;
    font-size: 10px;
}

.ticket-info > div:first-child strong {
    color: #c5f77a;
    font-size: 17px;
    letter-spacing: 2px;
}

.ticket-actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}

.approved-label {
    color: #b8f34b !important;
    font-size: 10px !important;
}

.btn-resend-ticket {
    padding: 10px 15px;
    border: 1px solid #b8f34b;
    border-radius: 8px;
    background: #b8f34b;
    color: #14200f;
    font-size: 11px;
    font-weight: 800;
    cursor: pointer;
    transition: 0.2s;
}

.btn-resend-ticket:hover {
    transform: translateY(-2px);
    background: #d0ff78;
}

/* ATTENDANCE */

.attendance-section {
    margin-top: 15px;
    padding: 17px;
    border: 1px solid #29372f;
    border-radius: 10px;
    background: #101713;
}

.attendance-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}

.attendance-heading h4 {
    margin: 0;
    font-size: 13px;
}

.attendance-heading p {
    margin: 6px 0 0;
    color: #91a097;
    font-size: 10px;
}

.attendance-icon {
    font-size: 23px;
}

.attendance-times {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
    margin-top: 16px;
}

.attendance-time {
    padding: 12px;
    border-radius: 8px;
    background: #19231c;
}

.attendance-time span {
    display: block;
    margin-bottom: 7px;
    color: #91a097;
    font-size: 10px;
}

.attendance-time strong {
    color: #dce8de;
    font-size: 11px;
}

.attendance-actions {
    margin-top: 15px;
}

.btn-checkout {
    background: #263e2b;
    color: #c5f77a;
}

.btn-checkout:hover {
    background: #345339;
}

.attendance-complete {
    color: #b8f34b;
    font-size: 11px;
    font-weight: 700;
}

.empty-orders {
    padding: 45px 20px;
    border: 1px dashed #344238;
    border-radius: 12px;
    text-align: center;
}

.empty-orders > span {
    font-size: 35px;
}

.empty-orders h3 {
    margin: 12px 0 7px;
    font-size: 15px;
}

.empty-orders p {
    color: #91a097;
    font-size: 11px;
}

/* FOOTER */

.dashboard-footer {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    margin-top: 40px;
    padding: 20px 0;
    border-top: 1px solid #29372f;
    color: #75837a;
    font-size: 10px;
}

/* RESPONSIVE */

@media (max-width: 1200px) {
    .statistics-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }

    .events-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 950px) {
    .sidebar {
        width: 200px;
    }

    .main-content {
        margin-left: 200px;
        padding: 25px 20px;
    }

    .charts-grid,
    .report-grid {
        grid-template-columns: 1fr;
    }

    .order-details {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 650px) {
    .sidebar {
        position: static;
        width: 100%;
        padding: 15px;
    }

    .sidebar-brand {
        padding-bottom: 15px;
    }

    .sidebar-menu {
        flex-direction: row;
        flex-wrap: wrap;
    }

    .menu-label,
    .sidebar-bottom {
        display: none;
    }

    .menu-item {
        padding: 9px;
        font-size: 10px;
    }

    .main-content {
        margin-left: 0;
        padding: 20px 14px;
    }

    .topbar h1 {
        font-size: 22px;
    }

    .topbar-actions {
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 8px;
    }

    .btn-logout {
        padding: 9px 12px;
    }

    .welcome-card {
        padding: 22px;
    }

    .welcome-card h2 {
        font-size: 19px;
    }

    .welcome-decoration {
        display: none;
    }

    .statistics-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .events-grid {
        grid-template-columns: 1fr;
    }

    .order-header,
    .payment-proof,
    .ticket-info {
        align-items: flex-start;
        flex-direction: column;
    }

    .order-details {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .verification-actions {
        width: 100%;
    }

    .verification-actions button {
        flex: 1;
    }

    .ticket-actions {
        align-items: flex-start;
        flex-direction: column;
    }

    .attendance-times {
        grid-template-columns: 1fr;
    }

    .filter-card {
        grid-template-columns: 1fr;
    }

    .filter-actions {
        grid-column: auto;
    }

    .filter-actions button {
        flex: 1;
    }

    .section-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .btn-export {
        width: 100%;
    }

    .dashboard-footer {
        flex-direction: column;
    }
}

@media (max-width: 380px) {
    .statistics-grid {
        grid-template-columns: 1fr;
    }

    .order-details {
        grid-template-columns: 1fr;
    }

    .topbar {
        align-items: flex-start;
        flex-direction: column;
    }

    .topbar-actions {
        justify-content: flex-start;
    }
}
</style>
