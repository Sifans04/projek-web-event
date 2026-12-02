
<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { login } from '@/routes';
import { store } from '@/routes/register';

defineProps<{
    passwordRules: string;
}>();

defineOptions({
    layout: {
        title: 'Join EventHub',
        description: 'Create your account and enjoy NCT events',
    },
});
</script>

<template>
    <Head title="Register - EventHub" />

    <div class="min-h-screen flex items-center justify-center bg-[#080b09] px-5 py-10 text-white">
        <div class="w-full max-w-md">

            <div class="text-center mb-8">
                <a href="/" class="text-3xl font-black tracking-widest">
                    EVENT<span class="text-[#39e58c]">HUB</span>
                </a>
                <p class="text-gray-400 text-xs mt-3 tracking-widest">
                    NCT CONCERT TICKET PLATFORM
                </p>
            </div>

            <div class="bg-[#121815] border border-[#263b30] rounded-2xl p-8 shadow-2xl">

                <div class="mb-7">
                    <p class="text-[#39e58c] text-xs font-bold tracking-[0.3em] mb-2">
                        JOIN OUR COMMUNITY
                    </p>
                    <h1 class="text-3xl font-bold text-white">
                        Create Account
                    </h1>
                    <p class="text-gray-400 text-sm mt-2">
                        Daftar sekarang dan dapatkan tiket konser favoritmu!
                    </p>
                </div>

                <Form
                    v-bind="store.form()"
                    :reset-on-success="['password', 'password_confirmation']"
                    v-slot="{ errors, processing }"
                    class="flex flex-col gap-5"
                >
                    <div class="grid gap-2">
                        <Label for="name" class="text-gray-200">Full Name</Label>
                        <Input
                            id="name"
                            type="text"
                            required
                            v-focus
                            autocomplete="name"
                            name="name"
                            placeholder="Masukkan nama lengkap"
                            class="bg-[#080d0a] border-[#34483b] text-white placeholder:text-gray-500"
                        />
                        <InputError :message="errors.name" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="email" class="text-gray-200">Email Address</Label>
                        <Input
                            id="email"
                            type="email"
                            required
                            autocomplete="email"
                            name="email"
                            placeholder="email@example.com"
                            class="bg-[#080d0a] border-[#34483b] text-white placeholder:text-gray-500"
                        />
                        <InputError :message="errors.email" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="password" class="text-gray-200">Password</Label>
                        <PasswordInput
                            id="password"
                            required
                            autocomplete="new-password"
                            name="password"
                            placeholder="Buat password"
                            :passwordrules="passwordRules"
                        />
                        <InputError :message="errors.password" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="password_confirmation" class="text-gray-200">
                            Confirm Password
                        </Label>
                        <PasswordInput
                            id="password_confirmation"
                            required
                            autocomplete="new-password"
                            name="password_confirmation"
                            placeholder="Ulangi password"
                            :passwordrules="passwordRules"
                        />
                        <InputError :message="errors.password_confirmation" />
                    </div>

                    <Button
                        type="submit"
                        class="mt-2 w-full bg-[#39e58c] text-black font-bold hover:bg-[#28c878]"
                        :disabled="processing"
                    >
                        <Spinner v-if="processing" />
                        CREATE ACCOUNT
                    </Button>

                    <div class="text-center text-sm text-gray-400">
                        Sudah punya akun?
                        <TextLink :href="login()" class="text-[#39e58c] font-semibold hover:text-white">
                            Login sekarang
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
