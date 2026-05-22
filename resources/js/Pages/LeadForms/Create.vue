<script setup lang="ts">
import Button from '@/Components/ui/Button.vue';
import Card from '@/Components/ui/Card.vue';
import Input from '@/Components/ui/Input.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';

const form = useForm({
    name: 'Pedido de contacto',
    fields: [
        { name: 'name', label: 'Nome', type: 'text', required: true },
        { name: 'email', label: 'Email', type: 'email', required: true },
        { name: 'phone', label: 'Telefone', type: 'phone', required: false },
    ],
    confirmation_message: 'Obrigado pelo contacto!',
    captcha_enabled: true,
});
</script>

<template>
    <Head title="Novo formulário" />
    <AuthenticatedLayout>
        <template #header><h1 class="text-xl font-semibold">Novo formulário</h1></template>
        <Card class="max-w-xl p-6">
            <form class="space-y-4" @submit.prevent="form.post(route('lead-forms.store'))">
                <div><label class="text-sm">Nome</label><Input v-model="form.name" class="mt-1" /></div>
                <div><label class="text-sm">Mensagem de confirmação</label><Input v-model="form.confirmation_message" class="mt-1" /></div>
                <label class="flex gap-2 text-sm"><input v-model="form.captcha_enabled" type="checkbox" /> Captcha obrigatório</label>
                <div class="flex gap-2">
                    <Button type="submit">Criar</Button>
                    <Link :href="route('lead-forms.index')"><Button variant="outline" type="button">Cancelar</Button></Link>
                </div>
            </form>
        </Card>
    </AuthenticatedLayout>
</template>
