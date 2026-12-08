<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AuthBase from '@/layouts/AuthLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { LoaderCircle } from 'lucide-vue-next';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <AuthBase title="Buat akun baru" description="Masukkan data diri Anda di bawah ini untuk membuat akun">
        <Head title="Daftar" />

        <form @submit.prevent="submit" class="flex flex-col gap-6">
            <div class="grid gap-6">
                <div class="grid gap-2">
                    <Label for="name">Nama Lengkap</Label>
                    <Input
                        id="name"
                        type="text"
                        required
                        autofocus
                        tabindex="1"
                        autocomplete="name"
                        v-model="form.name"
                        placeholder="Nama lengkap"
                        class="border-sky-200 focus-visible:ring-sky-500 dark:border-sky-800"
                    />
                    <InputError :message="form.errors.name" />
                </div>

                <div class="grid gap-2">
                    <Label for="email">Alamat Email</Label>
                    <Input
                        id="email"
                        type="email"
                        required
                        tabindex="2"
                        autocomplete="email"
                        v-model="form.email"
                        placeholder="email@contoh.com"
                        class="border-sky-200 focus-visible:ring-sky-500 dark:border-sky-800"
                    />
                    <InputError :message="form.errors.email" />
                </div>

                <div class="grid gap-2">
                    <Label for="password">Password</Label>
                    <Input
                        id="password"
                        type="password"
                        required
                        tabindex="3"
                        autocomplete="new-password"
                        v-model="form.password"
                        placeholder="Password"
                        class="border-sky-200 focus-visible:ring-sky-500 dark:border-sky-800"
                    />
                    <InputError :message="form.errors.password" />
                </div>

                <div class="grid gap-2">
                    <Label for="password_confirmation">Konfirmasi Password</Label>
                    <Input
                        id="password_confirmation"
                        type="password"
                        required
                        tabindex="4"
                        autocomplete="new-password"
                        v-model="form.password_confirmation"
                        placeholder="Ulangi password"
                        class="border-sky-200 focus-visible:ring-sky-500 dark:border-sky-800"
                    />
                    <InputError :message="form.errors.password_confirmation" />
                </div>

                <Button
                    type="submit"
                    class="mt-2 w-full bg-sky-600 text-white shadow-md shadow-sky-600/30 hover:bg-sky-700 focus-visible:ring-sky-500"
                    tabindex="5"
                    :disabled="form.processing"
                >
                    <LoaderCircle v-if="form.processing" class="h-4 w-4 animate-spin" />
                    Buat Akun
                </Button>
            </div>

            <div class="text-center text-sm text-slate-500 dark:text-slate-400">
                Sudah punya akun?
                <TextLink
                    :href="route('login')"
                    class="font-medium !text-sky-600 underline-offset-4 hover:!text-sky-700 hover:underline dark:!text-sky-400"
                    tabindex="6"
                >
                    Masuk
                </TextLink>
            </div>
        </form>
    </AuthBase>
</template>
