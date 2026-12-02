
<script setup lang="ts">
import { Head } from '@inertiajs/vue3';

defineOptions({
    layout: {
        title: 'EventHub',
        description: 'Welcome to EventHub!',
    },
});
</script>

<template>
    <Head title="EventHub" />

    <div class="flex min-h-screen flex-col items-center justify-center bg-[#080d0b] p-6 text-center text-white">
        <h1 class="mb-4 text-3xl font-bold">
            EVENT<span class="text-[#65e69b]">HUB.</span>
        </h1>

        <h2 class="mb-3 text-xl font-semibold">
            Verifikasi Email Tidak Diperlukan
        </h2>

        <p class="mb-6 text-sm text-gray-400">
            Kamu bisa langsung menggunakan akun EventHub tanpa verifikasi email.
        </p>

        <a
            href="/"
            class="rounded-lg bg-[#65e69b] px-6 py-3 font-bold text-[#07110a] hover:bg-white"
        >
            Kembali ke Beranda
        </a>
    </div>
</template>
