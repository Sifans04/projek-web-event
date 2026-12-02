
<script setup lang="ts">
import { computed } from 'vue';
import {
    Chart as ChartJS,
    CategoryScale,
    LinearScale,
    BarElement,
    Title,
    Tooltip,
    Legend,
    ArcElement,
} from 'chart.js';

import { Bar, Doughnut } from 'vue-chartjs';

interface SalesSummary {
    name: string;
    tickets_sold: number;
    revenue: number | string;
}

const props = defineProps<{
    salesByEvent: SalesSummary[];
    salesByCategory: SalesSummary[];
}>();

ChartJS.register(
    CategoryScale,
    LinearScale,
    BarElement,
    Title,
    Tooltip,
    Legend,
    ArcElement,
);

const ticketChartData = computed(() => ({
    labels: props.salesByEvent.map((item) => item.name),
    datasets: [
        {
            label: 'Tiket Terjual',
            data: props.salesByEvent.map((item) => item.tickets_sold),
            backgroundColor: '#b8f34b',
            borderRadius: 8,
            maxBarThickness: 65,
        },
    ],
}));

const revenueChartData = computed(() => ({
    labels: props.salesByCategory.map((item) => item.name),
    datasets: [
        {
            label: 'Pendapatan',
            data: props.salesByCategory.map((item) =>
                Number(item.revenue) || 0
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

const ticketChartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            display: false,
        },
        tooltip: {
            callbacks: {
                label: (context: any) =>
                    `${context.parsed.y} tiket`,
            },
        },
    },
    scales: {
        x: {
            ticks: {
                color: '#b7c2bb',
            },
            grid: {
                display: false,
            },
        },
        y: {
            beginAtZero: true,
            ticks: {
                precision: 0,
                color: '#b7c2bb',
            },
            grid: {
                color: '#29372f',
            },
        },
    },
};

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
                label: (context: any) =>
                    `${context.label}: ${new Intl.NumberFormat('id-ID', {
                        style: 'currency',
                        currency: 'IDR',
                        maximumFractionDigits: 0,
                    }).format(context.parsed)}`,
            },
        },
    },
};
</script>

<template>
    <div class="charts-grid">
        <section class="chart-card">
            <div class="chart-heading">
                <div>
                    <h3>Grafik Tiket Terjual</h3>
                    <p>Perbandingan penjualan setiap event</p>
                </div>
                <span>🎟️</span>
            </div>

            <div v-if="salesByEvent.length" class="chart-container">
                <Bar
                    :data="ticketChartData"
                    :options="ticketChartOptions"
                />
            </div>

            <div v-else class="chart-empty">
                Belum ada data penjualan tiket.
            </div>
        </section>

        <section class="chart-card">
            <div class="chart-heading">
                <div>
                    <h3>Grafik Pendapatan</h3>
                    <p>Berdasarkan kategori tiket</p>
                </div>
                <span>💰</span>
            </div>

            <div v-if="salesByCategory.length" class="chart-container doughnut">
                <Doughnut
                    :data="revenueChartData"
                    :options="revenueChartOptions"
                />
            </div>

            <div v-else class="chart-empty">
                Belum ada data pendapatan.
            </div>
        </section>
    </div>
</template>

<style scoped>
.charts-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
}

.chart-card {
    min-width: 0;
    padding: 23px;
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
    color: #f5f7f5;
    font-size: 16px;
}

.chart-heading p {
    margin: 7px 0 0;
    color: #91a097;
    font-size: 12px;
}

.chart-heading > span {
    font-size: 25px;
}

.chart-container {
    position: relative;
    width: 100%;
    height: 280px;
}

.chart-container.doughnut {
    height: 300px;
}

.chart-empty {
    display: grid;
    min-height: 250px;
    place-items: center;
    color: #91a097;
    font-size: 13px;
}

@media (max-width: 900px) {
    .charts-grid {
        grid-template-columns: 1fr;
    }
}
</style>