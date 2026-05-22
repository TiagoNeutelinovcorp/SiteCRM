<script setup lang="ts">
import Card from '@/Components/ui/Card.vue';
import Button from '@/Components/ui/Button.vue';
import FlashMessage from '@/Components/FlashMessage.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { formatCurrency } from '@/lib/utils';
import { Head, Link } from '@inertiajs/vue3';

defineProps<{
    person: {
        id: number;
        name: string;
        email?: string;
        phone?: string;
        position?: string;
        notes?: string;
        entity?: { id: number; name: string };
        deals: Array<{ id: number; title: string; value: string; stage?: { name: string } }>;
    };
    events: Array<{ id: number; title: string; start_at: string }>;
}>();
</script>

<template>
    <Head :title="person.name" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between">
                <h1 class="text-xl font-semibold">{{ person.name }}</h1>
                <Link :href="route('people.edit', person.id)"><Button variant="outline">Editar</Button></Link>
            </div>
        </template>
        <FlashMessage />
        <Card class="mb-6 p-6">
            <p v-if="person.entity">
                Entidade:
                <Link :href="route('entities.show', person.entity.id)" class="text-indigo-600 hover:underline">{{ person.entity.name }}</Link>
            </p>
            <p class="mt-2 text-sm text-slate-600">{{ person.email }} · {{ person.phone }} · {{ person.position }}</p>
            <p v-if="person.notes" class="mt-4 text-sm">{{ person.notes }}</p>
        </Card>
        <div class="grid gap-6 lg:grid-cols-2">
            <Card class="p-6">
                <h2 class="mb-4 font-semibold">Negócios</h2>
                <ul class="space-y-2 text-sm">
                    <li v-for="deal in person.deals" :key="deal.id" class="flex justify-between">
                        <Link :href="route('deals.show', deal.id)" class="text-indigo-600">{{ deal.title }}</Link>
                        <span>{{ formatCurrency(deal.value) }}</span>
                    </li>
                </ul>
            </Card>
            <Card class="p-6">
                <h2 class="mb-4 font-semibold">Eventos</h2>
                <ul class="space-y-2 text-sm">
                    <li v-for="event in events" :key="event.id">{{ event.title }}</li>
                    <li v-if="!events.length" class="text-slate-500">Sem eventos.</li>
                </ul>
            </Card>
        </div>
    </AuthenticatedLayout>
</template>
