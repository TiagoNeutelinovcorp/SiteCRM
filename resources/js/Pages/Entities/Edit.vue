<script setup lang="ts">
import Button from '@/Components/ui/Button.vue';
import Card from '@/Components/ui/Card.vue';
import Input from '@/Components/ui/Input.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';

const props = defineProps<{
    entity: {
        id: number;
        name: string;
        vat?: string;
        email?: string;
        phone?: string;
        address?: string;
        status: string;
    };
}>();

const form = useForm({
    name: props.entity.name,
    vat: props.entity.vat ?? '',
    email: props.entity.email ?? '',
    phone: props.entity.phone ?? '',
    address: props.entity.address ?? '',
    status: props.entity.status,
});
</script>

<template>
    <Head :title="`Editar ${entity.name}`" />
    <AuthenticatedLayout>
        <template #header><h1 class="text-xl font-semibold">Editar entidade</h1></template>
        <Card class="max-w-2xl p-6">
            <form class="space-y-4" @submit.prevent="form.put(route('entities.update', entity.id))">
                <div>
                    <label class="text-sm font-medium">Nome *</label>
                    <Input v-model="form.name" class="mt-1" />
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div><label class="text-sm font-medium">NIF</label><Input v-model="form.vat" class="mt-1" /></div>
                    <div>
                        <label class="text-sm font-medium">Estado</label>
                        <select v-model="form.status" class="mt-1 h-10 w-full rounded-md border border-slate-300 px-3 text-sm">
                            <option value="active">Ativo</option>
                            <option value="inactive">Inativo</option>
                            <option value="prospect">Prospeto</option>
                        </select>
                    </div>
                </div>
                <div><label class="text-sm font-medium">Email</label><Input v-model="form.email" class="mt-1" /></div>
                <div><label class="text-sm font-medium">Telefone</label><Input v-model="form.phone" class="mt-1" /></div>
                <div>
                    <label class="text-sm font-medium">Morada</label>
                    <textarea v-model="form.address" class="mt-1 w-full rounded-md border border-slate-300 p-3 text-sm" rows="3" />
                </div>
                <div class="flex gap-2">
                    <Button type="submit" :disabled="form.processing">Guardar</Button>
                    <Link :href="route('entities.show', entity.id)"><Button variant="outline" type="button">Cancelar</Button></Link>
                </div>
            </form>
        </Card>
    </AuthenticatedLayout>
</template>
