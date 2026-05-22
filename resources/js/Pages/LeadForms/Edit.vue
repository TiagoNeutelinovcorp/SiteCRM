<script setup lang="ts">
import Button from '@/Components/ui/Button.vue';
import Card from '@/Components/ui/Card.vue';
import CopyField from '@/Components/CopyField.vue';
import Input from '@/Components/ui/Input.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps<{
    form: {
        id: number;
        name: string;
        slug: string;
        fields: Array<{ name: string; label: string; type: string; required?: boolean }>;
        confirmation_message?: string;
        captcha_enabled: boolean;
        is_active: boolean;
    };
}>();

const f = useForm({
    name: props.form.name,
    fields: props.form.fields,
    confirmation_message: props.form.confirmation_message ?? '',
    captcha_enabled: props.form.captcha_enabled,
    is_active: props.form.is_active,
});

function publicUrl() {
    return `${window.location.origin}/f/${props.form.slug}`;
}

function embedCode() {
    return `<iframe src="${publicUrl()}" width="100%" height="480" style="border:0;border-radius:8px;" title="Formulário de contacto"></iframe>`;
}
</script>

<template>
    <Head title="Editar formulário" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="text-xl font-semibold text-slate-900 dark:text-neutral-100">Editar formulário</h1>
        </template>

        <div class="grid gap-6 lg:grid-cols-2">
            <Card class="p-6">
                <h2 class="mb-4 font-semibold text-slate-900 dark:text-neutral-100">Definições</h2>
                <form class="space-y-4" @submit.prevent="f.put(route('lead-forms.update', props.form.id))">
                    <div>
                        <label class="text-sm font-medium text-slate-700 dark:text-neutral-300">Nome</label>
                        <Input v-model="f.name" class="mt-1" />
                    </div>
                    <div>
                        <label class="text-sm font-medium text-slate-700 dark:text-neutral-300">Mensagem de confirmação</label>
                        <Input v-model="f.confirmation_message" class="mt-1" />
                    </div>
                    <label class="flex items-center gap-2 text-sm text-slate-700 dark:text-neutral-300">
                        <input v-model="f.captcha_enabled" type="checkbox" class="rounded border-slate-300 dark:border-neutral-600" />
                        Captcha obrigatório
                    </label>
                    <label class="flex items-center gap-2 text-sm text-slate-700 dark:text-neutral-300">
                        <input v-model="f.is_active" type="checkbox" class="rounded border-slate-300 dark:border-neutral-600" />
                        Formulário activo
                    </label>
                    <div class="flex gap-2 pt-2">
                        <Button type="submit">Guardar</Button>
                        <Link :href="route('lead-forms.index')">
                            <Button variant="outline" type="button">Voltar</Button>
                        </Link>
                    </div>
                </form>
            </Card>

            <Card class="p-6">
                <h2 class="mb-4 font-semibold text-slate-900 dark:text-neutral-100">Partilhar</h2>
                <div class="space-y-5">
                    <CopyField label="Link público" :value="publicUrl()" />
                    <CopyField label="Código iframe" :value="embedCode()" multiline />
                    <a :href="publicUrl()" target="_blank" rel="noopener noreferrer" class="inline-block text-sm text-indigo-600 hover:underline dark:text-indigo-400">
                        Abrir formulário numa nova aba →
                    </a>
                </div>
            </Card>
        </div>
    </AuthenticatedLayout>
</template>
