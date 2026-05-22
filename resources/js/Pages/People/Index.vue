<script setup lang="ts">
import Button from '@/Components/ui/Button.vue';
import Card from '@/Components/ui/Card.vue';
import Input from '@/Components/ui/Input.vue';
import FlashMessage from '@/Components/FlashMessage.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

type PersonRow = {
    id: number;
    name: string;
    email?: string;
    phone?: string;
    entity?: { name: string };
};

const props = defineProps<{
    people: { data: PersonRow[] };
    filters: { search?: string; entity_id?: string };
    entities: Array<{ id: number; name: string }>;
}>();

const search = ref(props.filters.search ?? '');
const entityId = ref(props.filters.entity_id ?? '');

function applyFilters() {
    router.get(route('people.index'), { search: search.value, entity_id: entityId.value }, { preserveState: true });
}
</script>

<template>
    <Head title="Pessoas" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-semibold">Pessoas</h1>
                <Link :href="route('people.create')"><Button>Novo contacto</Button></Link>
            </div>
        </template>
        <FlashMessage />
        <Card class="mb-4 p-4">
            <form class="flex flex-wrap gap-3" @submit.prevent="applyFilters">
                <Input v-model="search" placeholder="Pesquisar..." class="min-w-[200px] flex-1" />
                <select v-model="entityId" class="h-10 rounded-md border border-slate-300 px-3 text-sm">
                    <option value="">Todas as entidades</option>
                    <option v-for="e in entities" :key="e.id" :value="e.id">{{ e.name }}</option>
                </select>
                <Button type="submit">Filtrar</Button>
            </form>
        </Card>
        <Card class="overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-left dark:bg-neutral-900">
                    <tr>
                        <th class="px-4 py-3">Nome</th>
                        <th class="px-4 py-3">Entidade</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Telefone</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="person in people.data" :key="person.id" class="border-t dark:border-neutral-800">
                        <td class="px-4 py-3 font-medium">{{ person.name }}</td>
                        <td class="px-4 py-3">{{ person.entity?.name || '—' }}</td>
                        <td class="px-4 py-3">{{ person.email || '—' }}</td>
                        <td class="px-4 py-3">{{ person.phone || '—' }}</td>
                        <td class="px-4 py-3 text-right">
                            <Link :href="route('people.show', person.id)" class="text-indigo-600 hover:underline">Ver</Link>
                        </td>
                    </tr>
                </tbody>
            </table>
        </Card>
    </AuthenticatedLayout>
</template>
