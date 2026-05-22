<script setup lang="ts">
import Button from '@/Components/ui/Button.vue';
import Card from '@/Components/ui/Card.vue';
import Input from '@/Components/ui/Input.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';

const props = defineProps<{
    deal: {
        id: number;
        title: string;
        entity_id?: number | null;
        person_id?: number | null;
        deal_stage_id: number;
        owner_id: number;
        value: string | number;
        probability?: number;
        expected_close_date?: string | null;
        description?: string | null;
    };
    entities: Array<{ id: number; name: string }>;
    people: Array<{ id: number; name: string }>;
    stages: Array<{ id: number; name: string }>;
    owners: Array<{ id: number; name: string }>;
}>();

const d = props.deal;
const form = useForm({
    title: d.title as string,
    entity_id: d.entity_id?.toString() ?? '',
    person_id: d.person_id?.toString() ?? '',
    deal_stage_id: d.deal_stage_id as number,
    owner_id: d.owner_id as number,
    value: d.value as string,
    probability: String(d.probability ?? 0),
    expected_close_date: (d.expected_close_date as string)?.substring(0, 10) ?? '',
    description: (d.description as string) ?? '',
});
</script>

<template>
    <Head title="Editar negócio" />
    <AuthenticatedLayout>
        <template #header><h1 class="text-xl font-semibold">Editar negócio</h1></template>
        <Card class="max-w-2xl p-6">
            <form class="space-y-4" @submit.prevent="form.put(route('deals.update', deal.id))">
                <div><label class="text-sm font-medium">Título *</label><Input v-model="form.title" class="mt-1" /></div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="text-sm font-medium">Entidade</label>
                        <select v-model="form.entity_id" class="mt-1 h-10 w-full rounded-md border border-slate-300 px-3 text-sm">
                            <option value="">—</option>
                            <option v-for="e in entities" :key="e.id" :value="e.id">{{ e.name }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-sm font-medium">Contacto</label>
                        <select v-model="form.person_id" class="mt-1 h-10 w-full rounded-md border border-slate-300 px-3 text-sm">
                            <option value="">—</option>
                            <option v-for="p in people" :key="p.id" :value="p.id">{{ p.name }}</option>
                        </select>
                    </div>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="text-sm font-medium">Etapa</label>
                        <select v-model="form.deal_stage_id" class="mt-1 h-10 w-full rounded-md border border-slate-300 px-3 text-sm">
                            <option v-for="s in stages" :key="s.id" :value="s.id">{{ s.name }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-sm font-medium">Responsável</label>
                        <select v-model="form.owner_id" class="mt-1 h-10 w-full rounded-md border border-slate-300 px-3 text-sm">
                            <option v-for="o in owners" :key="o.id" :value="o.id">{{ o.name }}</option>
                        </select>
                    </div>
                </div>
                <div class="grid gap-4 sm:grid-cols-3">
                    <div><label class="text-sm font-medium">Valor</label><Input v-model="form.value" type="number" class="mt-1" /></div>
                    <div><label class="text-sm font-medium">Probabilidade</label><Input v-model="form.probability" type="number" class="mt-1" /></div>
                    <div><label class="text-sm font-medium">Data prevista</label><Input v-model="form.expected_close_date" type="date" class="mt-1" /></div>
                </div>
                <div class="flex gap-2">
                    <Button type="submit">Guardar</Button>
                    <Link :href="route('deals.show', deal.id)"><Button variant="outline" type="button">Cancelar</Button></Link>
                </div>
            </form>
        </Card>
    </AuthenticatedLayout>
</template>
