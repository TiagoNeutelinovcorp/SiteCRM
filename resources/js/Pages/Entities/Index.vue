<script setup lang="ts">
import Button from '@/Components/ui/Button.vue';
import Card from '@/Components/ui/Card.vue';
import Input from '@/Components/ui/Input.vue';
import FlashMessage from '@/Components/FlashMessage.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

type EntityRow = {
    id: number;
    name: string;
    vat?: string;
    status: string;
    people_count: number;
    deals_count: number;
};

const props = defineProps<{
    entities: { data: EntityRow[]; links: unknown[] };
    filters: { search?: string; status?: string };
}>();

const search = ref(props.filters.search ?? '');
const status = ref(props.filters.status ?? '');

function applyFilters() {
    router.get(route('entities.index'), { search: search.value, status: status.value }, { preserveState: true });
}
</script>

<template>
    <Head title="Entidades" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-semibold">Entidades</h1>
                <Link :href="route('entities.create')">
                    <Button>Nova entidade</Button>
                </Link>
            </div>
        </template>

        <FlashMessage />

        <Card class="mb-4 p-4">
            <form class="flex flex-wrap gap-3" @submit.prevent="applyFilters">
                <Input v-model="search" placeholder="Pesquisar nome, NIF, email..." class="min-w-[200px] flex-1" />
                <select v-model="status" class="h-10 rounded-md border border-slate-300 px-3 text-sm">
                    <option value="">Todos os estados</option>
                    <option value="active">Ativo</option>
                    <option value="inactive">Inativo</option>
                    <option value="prospect">Prospeto</option>
                </select>
                <Button type="submit">Filtrar</Button>
            </form>
        </Card>

        <Card class="overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-left dark:bg-neutral-900">
                    <tr>
                        <th class="px-4 py-3">Nome</th>
                        <th class="px-4 py-3">NIF</th>
                        <th class="px-4 py-3">Estado</th>
                        <th class="px-4 py-3">Pessoas</th>
                        <th class="px-4 py-3">Negócios</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="entity in entities.data" :key="entity.id" class="border-t dark:border-neutral-800">
                        <td class="px-4 py-3 font-medium">{{ entity.name }}</td>
                        <td class="px-4 py-3">{{ entity.vat || '—' }}</td>
                        <td class="px-4 py-3 capitalize">{{ entity.status }}</td>
                        <td class="px-4 py-3">{{ entity.people_count }}</td>
                        <td class="px-4 py-3">{{ entity.deals_count }}</td>
                        <td class="px-4 py-3 text-right">
                            <Link :href="route('entities.show', entity.id)" class="text-indigo-600 hover:underline">Ver</Link>
                        </td>
                    </tr>
                </tbody>
            </table>
        </Card>
    </AuthenticatedLayout>
</template>
