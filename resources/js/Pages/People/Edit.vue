<script setup lang="ts">
import Button from '@/Components/ui/Button.vue';
import Card from '@/Components/ui/Card.vue';
import Input from '@/Components/ui/Input.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';

const props = defineProps<{
    person: {
        id: number;
        entity_id?: number | null;
        name: string;
        email?: string;
        phone?: string;
        position?: string;
        notes?: string;
    };
    entities: Array<{ id: number; name: string }>;
}>();

const form = useForm({
    entity_id: props.person.entity_id?.toString() ?? '',
    name: props.person.name as string,
    email: (props.person.email as string) ?? '',
    phone: (props.person.phone as string) ?? '',
    position: (props.person.position as string) ?? '',
    notes: (props.person.notes as string) ?? '',
});
</script>

<template>
    <Head title="Editar contacto" />
    <AuthenticatedLayout>
        <template #header><h1 class="text-xl font-semibold">Editar contacto</h1></template>
        <Card class="max-w-2xl p-6">
            <form class="space-y-4" @submit.prevent="form.put(route('people.update', person.id))">
                <div>
                    <label class="text-sm font-medium">Entidade</label>
                    <select v-model="form.entity_id" class="mt-1 h-10 w-full rounded-md border border-slate-300 px-3 text-sm">
                        <option value="">Sem entidade</option>
                        <option v-for="e in entities" :key="e.id" :value="e.id">{{ e.name }}</option>
                    </select>
                </div>
                <div><label class="text-sm font-medium">Nome *</label><Input v-model="form.name" class="mt-1" /></div>
                <div><label class="text-sm font-medium">Email</label><Input v-model="form.email" class="mt-1" /></div>
                <div><label class="text-sm font-medium">Telefone</label><Input v-model="form.phone" class="mt-1" /></div>
                <div><label class="text-sm font-medium">Cargo</label><Input v-model="form.position" class="mt-1" /></div>
                <div>
                    <label class="text-sm font-medium">Notas</label>
                    <textarea v-model="form.notes" class="mt-1 w-full rounded-md border border-slate-300 p-3 text-sm" rows="4" />
                </div>
                <div class="flex gap-2">
                    <Button type="submit">Guardar</Button>
                    <Link :href="route('people.show', person.id)"><Button variant="outline" type="button">Cancelar</Button></Link>
                </div>
            </form>
        </Card>
    </AuthenticatedLayout>
</template>
