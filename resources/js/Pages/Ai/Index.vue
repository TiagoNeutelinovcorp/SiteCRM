<script setup lang="ts">
import Button from '@/Components/ui/Button.vue';
import Card from '@/Components/ui/Card.vue';
import FlashMessage from '@/Components/FlashMessage.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';

defineProps<{
    suggestions: Array<{
        id: number;
        title: string;
        reason: string;
        type: string;
        deal?: { id: number; title: string };
    }>;
}>();
</script>

<template>
    <Head title="Agente Comercial AI" />
    <AuthenticatedLayout>
        <template #header><h1 class="text-xl font-semibold">Sugestões do agente comercial</h1></template>
        <FlashMessage />
        <div class="space-y-4">
            <Card v-for="s in suggestions" :key="s.id" class="p-6">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <p class="font-semibold">{{ s.title }}</p>
                        <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">{{ s.reason }}</p>
                        <p v-if="s.deal" class="mt-1 text-xs text-indigo-600 dark:text-indigo-400">Negócio: {{ s.deal.title }}</p>
                    </div>
                    <div class="flex gap-2">
                        <Button @click="router.post(route('ai.accept', s.id))">Aceitar</Button>
                        <Button variant="outline" @click="router.post(route('ai.defer', s.id))">Adiar</Button>
                        <Button variant="ghost" @click="router.post(route('ai.archive', s.id))">Arquivar</Button>
                    </div>
                </div>
            </Card>
            <p v-if="!suggestions.length" class="text-slate-500">Sem sugestões pendentes. O agente analisa negócios diariamente.</p>
        </div>
    </AuthenticatedLayout>
</template>
