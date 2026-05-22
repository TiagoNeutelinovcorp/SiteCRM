<script setup lang="ts">
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps<{
    canResetPassword?: boolean;
    status?: string;
}>();

const form = useForm({
    email: 'neutel@empresa.pt',
    password: '',
    two_factor_code: '',
    remember: true,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => {
            form.reset('password');
        },
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Entrar" />

        <h1 class="mb-6 text-center text-xl font-semibold text-slate-900 dark:text-white">Entrar no CRM</h1>

        <div
            v-if="status"
            class="mb-4 rounded-lg bg-green-50 px-3 py-2 text-sm font-medium text-green-800 dark:bg-green-950 dark:text-green-200"
        >
            {{ status }}
        </div>

        <form class="space-y-4" @submit.prevent="submit">
            <div>
                <InputLabel for="email" value="Email" />
                <TextInput
                    id="email"
                    type="email"
                    class="mt-1"
                    v-model="form.email"
                    required
                    autofocus
                    autocomplete="username"
                />
                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div>
                <InputLabel for="password" value="Palavra-passe" />
                <TextInput
                    id="password"
                    type="password"
                    class="mt-1"
                    v-model="form.password"
                    required
                    autocomplete="current-password"
                    placeholder="••••••••"
                />
                <InputError class="mt-2" :message="form.errors.password" />
            </div>

            <div>
                <InputLabel for="two_factor_code" value="Código 2FA (só se tiver ativo)" />
                <TextInput
                    id="two_factor_code"
                    type="text"
                    class="mt-1"
                    v-model="form.two_factor_code"
                    autocomplete="one-time-code"
                    placeholder="000000"
                />
                <InputError class="mt-2" :message="form.errors.two_factor_code" />
            </div>

            <label class="flex items-center gap-2">
                <Checkbox name="remember" v-model:checked="form.remember" />
                <span class="text-sm text-slate-600 dark:text-slate-300">Manter sessão</span>
            </label>

            <div class="flex flex-col gap-3 pt-2 sm:flex-row sm:items-center sm:justify-between">
                <Link
                    v-if="canResetPassword"
                    :href="route('password.request')"
                    class="text-sm text-indigo-600 hover:underline dark:text-indigo-400"
                >
                    Esqueceu a palavra-passe?
                </Link>
                <PrimaryButton
                    class="w-full justify-center sm:w-auto"
                    :class="{ 'opacity-50': form.processing }"
                    :disabled="form.processing"
                >
                    Entrar
                </PrimaryButton>
            </div>
        </form>

        <p class="mt-6 text-center text-xs text-slate-500 dark:text-slate-400">
            Demo: neutel@empresa.pt / 12345678
        </p>
    </GuestLayout>
</template>
