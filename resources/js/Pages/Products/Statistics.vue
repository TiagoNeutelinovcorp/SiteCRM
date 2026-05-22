<script setup lang="ts">
import Button from '@/Components/ui/Button.vue';
import Card from '@/Components/ui/Card.vue';
import FlashMessage from '@/Components/FlashMessage.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { formatCurrency } from '@/lib/utils';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps<{
    stats: Array<{ id: number; name: string; sku: string; total_units: number; total_value: string }>;
    filters: Record<string, string>;
    owners: Array<{ id: number; name: string }>;
    stages: Array<{ id: number; name: string }>;
}>();

const ownerId = ref(props.filters.owner_id ?? '');
const stageId = ref(props.filters.stage_id ?? '');
const dateFrom = ref(props.filters.date_from ?? '');
const dateTo = ref(props.filters.date_to ?? '');

function apply() {
    router.get(route('products.statistics'), { owner_id: ownerId.value, stage_id: stageId.value, date_from: dateFrom.value, date_to: dateTo.value }, { preserveState: true });
}
</script>

<template>
    <Head title="Estatísticas de produtos" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between">
                <h1 class="text-xl font-semibold">Estatísticas de produtos</h1>
                <a :href="route('products.statistics.export', filters)" class="text-sm text-indigo-600 hover:underline">Exportar CSV</a>
            </div>
        </template>
        <FlashMessage />
        <Card class="mb-4 flex flex-wrap gap-3 p-4">
            <select v-model="ownerId" class="h-10 rounded-md border px-3 text-sm dark:border-slate-600 dark:bg-slate-900">
                <option value="">Responsável</option>
                <option v-for="o in owners" :key="o.id" :value="o.id">{{ o.name }}</option>
            </select>
            <select v-model="stageId" class="h-10 rounded-md border px-3 text-sm dark:border-slate-600 dark:bg-slate-900">
                <option value="">Estado</option>
                <option v-for="s in stages" :key="s.id" :value="s.id">{{ s.name }}</option>
            </select>
            <input v-model="dateFrom" type="date" class="h-10 rounded-md border px-3 text-sm dark:border-slate-600 dark:bg-slate-900" />
            <input v-model="dateTo" type="date" class="h-10 rounded-md border px-3 text-sm dark:border-slate-600 dark:bg-slate-900" />
            <Button @click="apply">Filtrar</Button>
        </Card>
        <Card class="overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-left dark:bg-neutral-900">
                    <tr>
                        <th class="px-4 py-3">Produto</th>
                        <th class="px-4 py-3">SKU</th>
                        <th class="px-4 py-3">Unidades</th>
                        <th class="px-4 py-3">Valor</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="row in stats" :key="row.id" class="border-t dark:border-neutral-800">
                        <td class="px-4 py-3 font-medium">{{ row.name }}</td>
                        <td class="px-4 py-3">{{ row.sku || '—' }}</td>
                        <td class="px-4 py-3">{{ row.total_units }}</td>
                        <td class="px-4 py-3">{{ formatCurrency(row.total_value) }}</td>
                        <td class="px-4 py-3 text-right">
                            <Link :href="route('products.show', row.id)" class="text-indigo-600 hover:underline">Detalhe</Link>
                        </td>
                    </tr>
                </tbody>
            </table>
        </Card>
    </AuthenticatedLayout>
</template>
