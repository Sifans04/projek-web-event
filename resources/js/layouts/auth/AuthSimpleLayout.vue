
<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { home } from '@/routes';

defineProps<{
    title?: string;
    description?: string;
}>();
</script>

<template>
    <div class="flex min-h-screen w-full flex-col items-center justify-center bg-[#080b09] p-6 md:p-10 text-white">
        <div class="w-full max-w-md">
            <div class="flex flex-col gap-8">

                <div class="flex flex-col items-center gap-4">
                    <Link :href="home()" class="text-3xl font-black tracking-widest">
                        EVENT<span class="text-[#39e58c]">HUB</span>
                    </Link>

                    <div class="space-y-2 text-center">
                        <h1 class="text-2xl font-bold text-white">{{ title }}</h1>
                        <p class="text-sm text-gray-400">{{ description }}</p>
                    </div>
                </div>

                <slot />

            </div>
        </div>
    </div>
</template>
