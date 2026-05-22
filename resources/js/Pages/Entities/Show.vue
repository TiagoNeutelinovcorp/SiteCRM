<script setup lang="ts">
import Badge from '@/Components/ui/Badge.vue';
import Button from '@/Components/ui/Button.vue';
import Card from '@/Components/ui/Card.vue';
import FlashMessage from '@/Components/FlashMessage.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { formatCurrency } from '@/lib/utils';
import { Head, Link } from '@inertiajs/vue3';

defineProps<{
    entity: {
        id: number;
        name: string;
        vat?: string;
        email?: string;
        phone?: string;
        address?: string;
        status: string;
        people: Array<{ id: number; name: string; email?: string; position?: string }>;
        deals: Array<{ id: number; title: string; value: string; stage?: { name: string } }>;
    };
}>();
</script>

<template>
    <Head :title="entity.name" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-xl font-semibold">{{ entity.name }}</h1>
                    <Badge class="mt-1 capitalize">{{ entity.status }}</Badge>
                </div>
                <Link :href="route('entities.edit', entity.id)"><Button variant="outline">Editar</Button></Link>
            </div>
        </template>

        <FlashMessage />

        <div class="mb-6 grid gap-4 sm:grid-cols-3">
            <Card class="p-4"><p class="text-sm text-slate-500">NIF</p><p>{{ entity.vat || '—' }}</p></Card>
            <Card class="p-4"><p class="text-sm text-slate-500">Email</p><p>{{ entity.email || '—' }}</p></Card>
            <Card class="p-4"><p class="text-sm text-slate-500">Telefone</p><p>{{ entity.phone || '—' }}</p></Card>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <Card class="p-6">
                <h2 class="mb-4 font-semibold">Pessoas associadas</h2>
                <ul class="space-y-2">
                    <li v-for="person in entity.people" :key="person.id">
                        <Link :href="route('people.show', person.id)" class="text-indigo-600 hover:underline">{{ person.name }}</Link>
                        <span class="text-slate-500 text-sm"> — {{ person.position || '—' }}</span>
                    </li>
                    <li v-if="!entity.people.length" class="text-slate-500 text-sm">Sem contactos.</li>
                </ul>
            </Card>
            <Card class="p-6">
                <h2 class="mb-4 font-semibold">Histórico de negócios</h2>
                <ul class="space-y-2">
                    <li v-for="deal in entity.deals" :key="deal.id" class="flex justify-between text-sm">
                        <Link :href="route('deals.show', deal.id)" class="text-indigo-600 hover:underline">{{ deal.title }}</Link>
                        <span>{{ formatCurrency(deal.value) }} · {{ deal.stage?.name }}</span>
                    </li>
                    <li v-if="!entity.deals.length" class="text-slate-500 text-sm">Sem negócios.</li>
                </ul>
            </Card>
        </div>
    </AuthenticatedLayout>
</template>
