<script setup lang="ts">
import Button from '@/Components/ui/Button.vue';
import Card from '@/Components/ui/Card.vue';
import Input from '@/Components/ui/Input.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';

defineProps<{ secret: string; qr_url: string }>();

const form = useForm({ code: '' });
</script>

<template>
    <Head title="Configurar 2FA" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="text-xl font-semibold text-slate-900 dark:text-neutral-100">Configurar 2FA</h1>
        </template>
        <Card class="max-w-lg space-y-4 p-6">
            <p class="text-sm text-slate-600 dark:text-neutral-400">
                Adicione o secret na app Authenticator ou use o QR URL abaixo.
            </p>
            <p class="text-sm">
                Secret:
                <code class="ml-1 rounded bg-slate-100 px-2 py-1 text-xs dark:bg-neutral-800 dark:text-neutral-200">{{ secret }}</code>
            </p>
            <p class="break-all text-xs text-slate-500 dark:text-neutral-500">{{ qr_url }}</p>
            <form @submit.prevent="form.post(route('two-factor.confirm'))">
                <label class="text-sm font-medium text-slate-700 dark:text-neutral-300">Código da app</label>
                <Input v-model="form.code" class="mt-1" placeholder="000000" />
                <div class="mt-4 flex gap-2">
                    <Button type="submit">Confirmar</Button>
                    <Link :href="route('two-factor.show')"><Button variant="outline" type="button">Cancelar</Button></Link>
                </div>
            </form>
        </Card>
    </AuthenticatedLayout>
</template>
