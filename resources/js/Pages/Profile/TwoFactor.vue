<script setup lang="ts">
import Button from '@/Components/ui/Button.vue';
import Card from '@/Components/ui/Card.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps<{ enabled: boolean }>();
</script>

<template>
    <Head title="2FA" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="text-xl font-semibold text-slate-900 dark:text-neutral-100">Autenticação de dois fatores</h1>
        </template>
        <Card class="max-w-lg p-6">
            <p class="mb-4 text-sm text-slate-600 dark:text-neutral-400">
                {{ enabled ? '2FA está activo na sua conta.' : 'Proteja a conta com um código da app Google Authenticator.' }}
            </p>
            <Link v-if="!enabled" :href="route('two-factor.enable')"><Button>Ativar 2FA</Button></Link>
            <Link v-else :href="route('profile.edit')" class="text-sm text-indigo-600 hover:underline dark:text-indigo-400">Voltar ao perfil</Link>
        </Card>
    </AuthenticatedLayout>
</template>
