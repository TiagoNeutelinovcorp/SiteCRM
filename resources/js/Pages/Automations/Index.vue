<script setup lang="ts">
import Button from '@/Components/ui/Button.vue';
import Card from '@/Components/ui/Card.vue';
import Input from '@/Components/ui/Input.vue';
import FlashMessage from '@/Components/FlashMessage.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, router } from '@inertiajs/vue3';

defineProps<{ rules: Array<{ id: number; name: string; trigger_days: number; is_active: boolean; notify_user: boolean }> }>();

const form = useForm({ name: '', trigger_days: 7, notify_user: true });
</script>

<template>
    <Head title="Automações" />
    <AuthenticatedLayout>
        <template #header><h1 class="text-xl font-semibold">Automações</h1></template>
        <FlashMessage />
        <Card class="mb-6 p-6">
            <h2 class="mb-4 font-medium">Nova regra</h2>
            <form class="flex flex-wrap gap-3" @submit.prevent="form.post(route('automations.store'), { preserveScroll: true, onSuccess: () => form.reset() })">
                <Input v-model="form.name" placeholder="Nome da regra" class="min-w-[200px]" />
                <Input v-model="form.trigger_days" type="number" placeholder="Dias sem atividade" class="w-32" />
                <label class="flex items-center gap-2 text-sm"><input v-model="form.notify_user" type="checkbox" /> Notificar</label>
                <Button type="submit">Criar</Button>
            </form>
            <p class="mt-2 text-xs text-slate-500">Gatilho: sem atividade no negócio durante X dias → cria tarefa no calendário do responsável.</p>
        </Card>
        <div class="space-y-3">
            <Card v-for="rule in rules" :key="rule.id" class="flex items-center justify-between p-4">
                <div>
                    <p class="font-medium">{{ rule.name }}</p>
                    <p class="text-sm text-slate-500">{{ rule.trigger_days }} dias · {{ rule.is_active ? 'Ativa' : 'Pausada' }}</p>
                </div>
                <div class="flex gap-2">
                    <Button variant="outline" @click="router.patch(route('automations.update', rule.id), { is_active: !rule.is_active })">
                        {{ rule.is_active ? 'Pausar' : 'Ativar' }}
                    </Button>
                    <Button variant="destructive" @click="router.delete(route('automations.destroy', rule.id))">Remover</Button>
                </div>
            </Card>
        </div>
    </AuthenticatedLayout>
</template>
