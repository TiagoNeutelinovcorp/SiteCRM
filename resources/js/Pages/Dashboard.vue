<script setup lang="ts">
import Card from '@/Components/ui/Card.vue';
import FlashMessage from '@/Components/FlashMessage.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { formatCurrency, formatDate } from '@/lib/utils';
import { Head, Link } from '@inertiajs/vue3';

defineProps<{
    stats: {
        entities: number;
        people: number;
        deals: number;
        deals_value: number;
        events_today: number;
    };
    recentDeals: Array<{
        id: number;
        title: string;
        value: string;
        stage?: { name: string; color: string };
        entity?: { name: string };
        owner?: { name: string };
    }>;
    upcomingEvents: Array<{
        id: number;
        title: string;
        start_at: string;
        type: string;
        owner?: { name: string };
    }>;
    pendingAiSuggestions: number;
}>();
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h1 class="text-xl font-semibold text-slate-900 dark:text-neutral-100">Dashboard</h1>
        </template>

        <FlashMessage />

        <Card v-if="pendingAiSuggestions > 0" class="mb-6 border-indigo-200 bg-indigo-50 p-4 dark:border-indigo-900/50 dark:bg-indigo-950/40">
            <Link :href="route('ai.index')" class="text-sm font-medium text-indigo-700 dark:text-indigo-300">
                {{ pendingAiSuggestions }} sugestão(ões) do agente comercial — ver agora →
            </Link>
        </Card>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
            <Card class="p-4">
                <p class="text-sm text-slate-500 dark:text-neutral-400">Entidades</p>
                <p class="text-2xl font-bold text-slate-900 dark:text-neutral-100">{{ stats.entities }}</p>
            </Card>
            <Card class="p-4">
                <p class="text-sm text-slate-500 dark:text-neutral-400">Pessoas</p>
                <p class="text-2xl font-bold text-slate-900 dark:text-neutral-100">{{ stats.people }}</p>
            </Card>
            <Card class="p-4">
                <p class="text-sm text-slate-500 dark:text-neutral-400">Negócios</p>
                <p class="text-2xl font-bold text-slate-900 dark:text-neutral-100">{{ stats.deals }}</p>
            </Card>
            <Card class="p-4">
                <p class="text-sm text-slate-500 dark:text-neutral-400">Valor pipeline</p>
                <p class="text-2xl font-bold text-slate-900 dark:text-neutral-100">{{ formatCurrency(stats.deals_value) }}</p>
            </Card>
            <Card class="p-4">
                <p class="text-sm text-slate-500 dark:text-neutral-400">Eventos hoje</p>
                <p class="text-2xl font-bold text-slate-900 dark:text-neutral-100">{{ stats.events_today }}</p>
            </Card>
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-2">
            <Card class="p-6">
                <h2 class="mb-4 font-semibold text-slate-900 dark:text-neutral-100">Negócios recentes</h2>
                <ul class="space-y-3">
                    <li v-for="deal in recentDeals" :key="deal.id" class="flex justify-between text-sm">
                        <Link :href="route('deals.show', deal.id)" class="font-medium text-indigo-600 hover:underline dark:text-indigo-400">
                            {{ deal.title }}
                        </Link>
                        <span class="text-slate-600 dark:text-neutral-400">{{ formatCurrency(deal.value) }}</span>
                    </li>
                </ul>
            </Card>
            <Card class="p-6">
                <h2 class="mb-4 font-semibold text-slate-900 dark:text-neutral-100">Próximos eventos</h2>
                <ul class="space-y-3">
                    <li v-for="event in upcomingEvents" :key="event.id" class="text-sm">
                        <p class="font-medium text-slate-900 dark:text-neutral-100">{{ event.title }}</p>
                        <p class="text-slate-500 dark:text-neutral-500">{{ formatDate(event.start_at) }}</p>
                    </li>
                </ul>
            </Card>
        </div>
    </AuthenticatedLayout>
</template>
