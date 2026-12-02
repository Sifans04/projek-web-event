
<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { register } from '@/routes';
import { store } from '@/routes/login';
import { request } from '@/routes/password';

defineOptions({
    layout: {
        title: 'Welcome Back!',
        description: 'Login to your EventHub account',
    },
});

defineProps<{
    status?: string;
    canResetPassword: boolean;
}>();
</script>

<template>
    <Head title="Login - EventHub" />

    <div class="min-h-screen flex items-center justify-center bg-[#080b09] px-5 py-10">
        <div class="w-full max-w-md">

            <div class="text-center mb-8">
                <a href="/" class="text-3xl font-black tracking-widest text-white">
                    EVENT<span class="text-[#39e58c]">HUB</span>
                </a>
                <p class="text-gray-400 text-sm mt-3 tracking-widest">
                    NCT CONCERT TICKET PLATFORM
                </p>
            </div>

            <div class="bg-[#121815] border border-[#263b30] rounded-2xl p-8 shadow-2xl">

                <div class="mb-7">
                    <p class="text-[#39e58c] text-xs font-bold tracking-[0.3em] mb-2">
                        WELCOME BACK
                    </p>
                    <h1 class="text-3xl font-bold text-white">
                        Login Account
                    </h1>
                    <p class="text-gray-400 text-sm mt-2">
                        Masuk dan dapatkan tiket konser favoritmu!
                    </p>
                </div>

                <div v-if="status" class="mb-4 text-center text-sm text-green-400">
                    {{ status }}
                </div>

                <Form
                    v-bind="store.form()"
                    :reset-on-success="['password']"
                    v-slot="{ errors, processing }"
                    class="flex flex-col gap-5"
                >
                    <div class="grid gap-2">
                        <Label for="email" class="text-gray-200">Email Address</Label>
                        <Input
                            id="email"
                            type="email"
                            name="email"
                            required
                            v-focus
                            autocomplete="email"
                            placeholder="email@example.com"
                            class="bg-[#080d0a] border-[#34483b] text-white placeholder:text-gray-500"
                        />
                        <InputError :message="errors.email" />
                    </div>

                    <div class="grid gap-2">
                        <div class="flex items-center justify-between">
                            <Label for="password" class="text-gray-200">Password</Label>
                            <TextLink
                                v-if="canResetPassword"
                                :href="request()"
                                class="text-xs text-[#39e58c] hover:text-white"
                            >
                                Forgot password?
                            </TextLink>
                        </div>

                        <PasswordInput
                            id="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Enter your password"
                        />
                        <InputError :message="errors.password" />
                    </div>

                    <Button
                        type="submit"
                        class="mt-2 w-full bg-[#39e58c] text-black font-bold hover:bg-[#28c878]"
                        :disabled="processing"
                    >
                        <Spinner v-if="processing" />
                        LOGIN
                    </Button>

                    <div class="text-center text-sm text-gray-400">
                        Belum punya akun?
                        <TextLink :href="register()" class="text-[#39e58c] font-semibold hover:text-white">
                            Daftar sekarang
                        </TextLink>
                    </div>
                </Form>
            </div>

            <p class="text-center text-gray-600 text-xs mt-7">
                © 2026 EVENTHUB · NCT FAN TICKET EXPERIENCE
            </p>
        </div>
    </div>
</template>
