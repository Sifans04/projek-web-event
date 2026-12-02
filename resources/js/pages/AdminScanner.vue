
<script setup lang="ts">
import { ref, onMounted, onBeforeUnmount, nextTick } from 'vue';
import { Head } from '@inertiajs/vue3';
import axios from 'axios';

import {
    Html5Qrcode,
    Html5QrcodeSupportedFormats,
} from 'html5-qrcode';

interface ScanResult {
    success: boolean;
    status: string;
    message: string;
    ticket_code?: string;
    event_name?: string;
    buyer_name?: string;
    category?: string;
    time?: string;
}

const scanner = ref<Html5Qrcode | null>(null);
const cameraStarted = ref(false);
const cameraLoading = ref(false);
const processing = ref(false);
const cameraError = ref('');
const validationError = ref('');
const result = ref<ScanResult | null>(null);

let leavingPage = false;

async function stopCamera() {
    const currentScanner = scanner.value;

    if (!currentScanner) {
        cameraStarted.value = false;
        return;
    }

    try {
        if (currentScanner.isScanning) {
            await currentScanner.stop();
        }
    } catch (error) {
        console.warn('Gagal menghentikan kamera:', error);
    }

    try {
        await currentScanner.clear();
    } catch (error) {
        console.warn('Gagal membersihkan scanner:', error);
    }

    scanner.value = null;
    cameraStarted.value = false;
}

async function startCamera() {
    if (cameraLoading.value || cameraStarted.value) return;

    cameraLoading.value = true;
    cameraError.value = '';
    validationError.value = '';
    result.value = null;

    try {
        await nextTick();

        const reader = document.getElementById('qr-reader');

        if (!reader) {
            throw new Error('Area scanner tidak ditemukan. Muat ulang halaman.');
        }

        await stopCamera();

        const qrScanner = new Html5Qrcode('qr-reader', {
            formatsToSupport: [
                Html5QrcodeSupportedFormats.QR_CODE,
            ],
            verbose: false,
        });

        scanner.value = qrScanner;

        await qrScanner.start(
            { facingMode: 'environment' },
            {
                fps: 10,
                qrbox: {
                    width: 250,
                    height: 250,
                },
                aspectRatio: 1,
            },
            async (decodedText) => {
                if (processing.value || !scanner.value) return;

                processing.value = true;
                validationError.value = '';

                try {
                    await qrScanner.pause(true);

                    const response = await axios.post(
                        '/admin/scanner/scan',
                        {
                            qr_token: decodedText.trim(),
                        },
                        {
                            headers: {
                                Accept: 'application/json',
                            },
                        },
                    );

                    result.value = response.data as ScanResult;
                } catch (error: any) {
                    result.value = null;

                    validationError.value =
                        error.response?.data?.errors?.qr_token?.[0]
                        || error.response?.data?.message
                        || 'QR tidak valid atau terjadi kesalahan.';
                } finally {
                    processing.value = false;
                }
            },
            () => {
                // QR belum ditemukan, lanjutkan pemindaian.
            },
        );

        cameraStarted.value = true;
    } catch (error: any) {
        cameraError.value =
            error?.message
            || 'Kamera tidak dapat dibuka. Periksa izin kamera browser.';

        cameraStarted.value = false;

        await stopCamera();
    } finally {
        cameraLoading.value = false;
    }
}

async function scanAgain() {
    result.value = null;
    validationError.value = '';
    cameraError.value = '';

    if (!scanner.value || !cameraStarted.value) {
        await startCamera();
        return;
    }

    try {
        scanner.value.resume();
    } catch {
        await stopCamera();
        await startCamera();
    }
}

onMounted(() => {
    // Kamera dibuka melalui tombol agar browser dapat meminta izin.
});

onBeforeUnmount(async () => {
    leavingPage = true;
    await stopCamera();
});
</script>

<template>
    <Head title="Scanner QR Tiket" />

    <div class="min-h-screen bg-[#07110d] px-4 py-8 text-white">
        <div class="mx-auto max-w-3xl">

            <!-- HEADER -->
            <div class="mb-8">
                <a
                    href="/admin/dashboard"
                    class="text-sm text-lime-400 hover:text-lime-300"
                >
                    ← Kembali ke Dashboard
                </a>

                <h1 class="mt-5 text-3xl font-bold">
                    SCANNER TIKET
                </h1>

                <p class="mt-2 text-sm text-gray-400">
                    EVENTHUB — Sistem Check-in dan Check-out Pengunjung
                </p>
            </div>

            <!-- KAMERA -->
            <div class="rounded-2xl border border-lime-900 bg-[#101d16] p-5 shadow-xl">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="font-semibold text-lime-400">
                        SCAN QR CODE
                    </h2>

                    <span class="rounded-full bg-lime-400/10 px-3 py-1 text-xs text-lime-400">
                        ADMIN
                    </span>
                </div>

                <div
                    id="qr-reader"
                    class="overflow-hidden rounded-xl bg-black"
                ></div>

                <p class="mt-4 text-center text-sm text-gray-400">
                    Arahkan kamera ke QR Code pada tiket pengunjung.
                </p>

                <div
                    v-if="!cameraStarted && !cameraLoading"
                    class="mt-5"
                >
                    <button
                        @click="startCamera"
                        class="w-full rounded-xl bg-lime-400 px-5 py-3 font-bold text-black hover:bg-lime-300"
                    >
                        BUKA KAMERA
                    </button>
                </div>

                <div
                    v-if="cameraLoading"
                    class="mt-5 rounded-xl bg-yellow-500/10 p-4 text-center text-yellow-300"
                >
                    Sedang membuka kamera...
                </div>

                <div
                    v-if="cameraStarted"
                    class="mt-5 rounded-xl bg-lime-500/10 p-3 text-center text-sm text-lime-300"
                >
                    Kamera aktif. Silakan arahkan ke QR tiket.
                </div>

                <div
                    v-if="cameraError"
                    class="mt-4 rounded-xl border border-red-500/30 bg-red-500/10 p-4 text-sm text-red-300"
                >
                    {{ cameraError }}

                    <button
                        @click="startCamera"
                        class="mt-3 block rounded-lg bg-red-500 px-4 py-2 font-semibold text-white hover:bg-red-600"
                    >
                        Coba Buka Kamera Lagi
                    </button>
                </div>
            </div>

            <!-- STATUS PROSES -->
            <div
                v-if="processing"
                class="mt-5 rounded-xl bg-yellow-500/10 p-4 text-center text-yellow-300"
            >
                Memeriksa tiket...
            </div>

            <!-- ERROR VALIDASI -->
            <div
                v-if="validationError"
                class="mt-5 rounded-xl border border-red-500/30 bg-red-500/10 p-5"
            >
                <h3 class="font-bold text-red-400">
                    SCAN DITOLAK
                </h3>

                <p class="mt-2 text-sm text-gray-200">
                    {{ validationError }}
                </p>

                <button
                    @click="scanAgain"
                    class="mt-4 rounded-lg bg-red-500 px-5 py-2 font-semibold text-white hover:bg-red-600"
                >
                    Scan Lagi
                </button>
            </div>

            <!-- HASIL SCAN -->
            <div
                v-if="result"
                class="mt-5 rounded-2xl border p-5"
                :class="result.success
                    ? result.status === 'checked_in'
                        ? 'border-lime-500/40 bg-lime-500/10'
                        : 'border-blue-500/40 bg-blue-500/10'
                    : 'border-red-500/40 bg-red-500/10'"
            >
                <h3
                    class="text-xl font-bold"
                    :class="result.success
                        ? result.status === 'checked_in'
                            ? 'text-lime-400'
                            : 'text-blue-400'
                        : 'text-red-400'"
                >
                    {{
                        result.status === 'checked_in'
                            ? 'CHECK-IN BERHASIL'
                            : result.status === 'checked_out'
                                ? 'CHECK-OUT BERHASIL'
                                : 'SCAN DITOLAK'
                    }}
                </h3>

                <p class="mt-2 text-sm text-gray-200">
                    {{ result.message }}
                </p>

                <!-- DETAIL TIKET -->
                <div
                    v-if="result.ticket_code"
                    class="mt-5 space-y-3 border-t border-white/10 pt-4 text-sm"
                >
                    <p>
                        <span class="text-gray-400">Kode Tiket:</span>
                        <strong class="ml-2">
                            {{ result.ticket_code }}
                        </strong>
                    </p>

                    <p>
                        <span class="text-gray-400">Nama Pembeli:</span>
                        <strong class="ml-2">
                            {{ result.buyer_name }}
                        </strong>
                    </p>

                    <p>
                        <span class="text-gray-400">Event:</span>
                        <strong class="ml-2">
                            {{ result.event_name }}
                        </strong>
                    </p>

                    <p>
                        <span class="text-gray-400">Kategori:</span>
                        <strong class="ml-2">
                            {{ result.category }}
                        </strong>
                    </p>

                    <p>
                        <span class="text-gray-400">Waktu:</span>
                        <strong class="ml-2">
                            {{ result.time }}
                        </strong>
                    </p>
                </div>

                <button
                    @click="scanAgain"
                    class="mt-5 w-full rounded-xl px-5 py-3 font-bold"
                    :class="result.success
                        ? 'bg-lime-400 text-black hover:bg-lime-300'
                        : 'bg-red-500 text-white hover:bg-red-600'"
                >
                    SCAN TIKET BERIKUTNYA
                </button>
            </div>

        </div>
    </div>
</template>

<style>
#qr-reader {
    border: none !important;
    width: 100%;
}

#qr-reader video {
    width: 100%;
    border-radius: 12px;
    object-fit: cover;
}

#qr-reader button {
    margin: 8px;
    border-radius: 8px;
    background: #a3e635;
    padding: 8px 14px;
    color: #000;
    font-weight: 600;
}

#qr-reader select {
    margin: 8px;
    border-radius: 8px;
    padding: 6px;
    color: #000;
}

#qr-reader__dashboard_section_csr span {
    color: white !important;
}
</style>
