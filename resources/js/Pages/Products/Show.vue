<script setup lang="ts">
import Card from '@/Components/ui/Card.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { formatCurrency } from '@/lib/utils';
import { Head, Link } from '@inertiajs/vue3';

defineProps<{
    product: { id: number; name: string; sku?: string; unit_price: string };
    deals: Array<{ id: number; title: string; value: string; stage?: { name: string } }>;
}>();
</script>

<template>
    <Head :title="product.name" />
    <AuthenticatedLayout>
        <template #header><h1 class="text-xl font-semibold">{{ product.name }}</h1></template>
        <Card class="p-6">
            <p class="text-sm text-slate-500">Preço unitário: {{ formatCurrency(product.unit_price) }}</p>
            <h2 class="mb-4 mt-6 font-semibold">Negócios com este produto</h2>
            <ul class="space-y-2">
                <li v-for="d in deals" :key="d.id" class="flex justify-between text-sm">
                    <Link :href="route('deals.show', d.id)" class="text-indigo-600 hover:underline">{{ d.title }}</Link>
                    <span>{{ formatCurrency(d.value) }} · {{ d.stage?.name }}</span>
                </li>
            </ul>
        </Card>
    </AuthenticatedLayout>
</template>
