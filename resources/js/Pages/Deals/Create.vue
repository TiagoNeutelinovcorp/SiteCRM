<script setup lang="ts">
import Button from '@/Components/ui/Button.vue';
import Card from '@/Components/ui/Card.vue';
import Input from '@/Components/ui/Input.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';

const props = defineProps<{
    entities: Array<{ id: number; name: string }>;
    people: Array<{ id: number; name: string; entity_id?: number }>;
    stages: Array<{ id: number; name: string }>;
    owners: Array<{ id: number; name: string }>;
}>();

const form = useForm({
    title: '',
    entity_id: '',
    person_id: '',
    deal_stage_id: props.stages[0]?.id ?? '',
    owner_id: props.owners[0]?.id ?? '',
    value: '',
    probability: '0',
    expected_close_date: '',
    description: '',
});
</script>

<template>
    <Head title="Novo negócio" />
    <AuthenticatedLayout>
        <template #header><h1 class="text-xl font-semibold">Novo negócio</h1></template>
        <Card class="max-w-2xl p-6">
            <form class="space-y-4" @submit.prevent="form.post(route('deals.store'))">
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
                        <label class="text-sm font-medium">Etapa *</label>
                        <select v-model="form.deal_stage_id" class="mt-1 h-10 w-full rounded-md border border-slate-300 px-3 text-sm">
                            <option v-for="s in stages" :key="s.id" :value="s.id">{{ s.name }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-sm font-medium">Responsável *</label>
                        <select v-model="form.owner_id" class="mt-1 h-10 w-full rounded-md border border-slate-300 px-3 text-sm">
                            <option v-for="o in owners" :key="o.id" :value="o.id">{{ o.name }}</option>
                        </select>
                    </div>
                </div>
                <div class="grid gap-4 sm:grid-cols-3">
                    <div><label class="text-sm font-medium">Valor (€)</label><Input v-model="form.value" type="number" class="mt-1" /></div>
                    <div><label class="text-sm font-medium">Probabilidade %</label><Input v-model="form.probability" type="number" class="mt-1" /></div>
                    <div><label class="text-sm font-medium">Data prevista</label><Input v-model="form.expected_close_date" type="date" class="mt-1" /></div>
                </div>
                <div>
                    <label class="text-sm font-medium">Descrição</label>
                    <textarea v-model="form.description" class="mt-1 w-full rounded-md border border-slate-300 p-3 text-sm" rows="4" />
                </div>
                <div class="flex gap-2">
                    <Button type="submit">Guardar</Button>
                    <Link :href="route('deals.index')"><Button variant="outline" type="button">Cancelar</Button></Link>
                </div>
            </form>
        </Card>
    </AuthenticatedLayout>
</template>
