<script setup lang="ts">
import Badge from '@/Components/ui/Badge.vue';
import Button from '@/Components/ui/Button.vue';
import Card from '@/Components/ui/Card.vue';
import CopyField from '@/Components/CopyField.vue';
import FlashMessage from '@/Components/FlashMessage.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps<{
    forms: Array<{
        id: number;
        name: string;
        slug: string;
        is_active: boolean;
        submissions_count: number;
    }>;
}>();

function publicUrl(slug: string) {
    return `${window.location.origin}/f/${slug}`;
}

function embedCode(slug: string) {
    return `<iframe src="${publicUrl(slug)}" width="100%" height="480" style="border:0;border-radius:8px;" title="Formulário de contacto"></iframe>`;
}

const hasForms = computed(() => props.forms.length > 0);
</script>

<template>
    <Head title="Formulários" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h1 class="text-xl font-semibold text-slate-900 dark:text-neutral-100">Formulários públicos</h1>
                    <p class="mt-1 text-sm text-slate-500 dark:text-neutral-500">
                        Partilhe formulários no seu site e receba leads automaticamente no CRM.
                    </p>
                </div>
                <Link :href="route('lead-forms.create')">
                    <Button>Novo formulário</Button>
                </Link>
            </div>
        </template>

        <FlashMessage />

        <Card v-if="!hasForms" class="p-12 text-center">
            <p class="text-lg font-medium text-slate-700 dark:text-neutral-200">Ainda não tem formulários</p>
            <p class="mt-2 text-sm text-slate-500 dark:text-neutral-500">
                Crie o primeiro para captar contactos do seu website.
            </p>
            <Link :href="route('lead-forms.create')" class="mt-6 inline-block">
                <Button>Criar formulário</Button>
            </Link>
        </Card>

        <div v-else class="space-y-6">
            <Card v-for="f in forms" :key="f.id" class="overflow-hidden">
                <div class="border-b border-slate-200 bg-slate-50/80 px-6 py-4 dark:border-neutral-800 dark:bg-neutral-900/50">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="text-lg font-semibold text-slate-900 dark:text-neutral-100">{{ f.name }}</h2>
                                <Badge :variant="f.is_active ? 'success' : 'muted'">
                                    {{ f.is_active ? 'Activo' : 'Inactivo' }}
                                </Badge>
                            </div>
                            <p class="mt-1 text-sm text-slate-500 dark:text-neutral-400">
                                {{ f.submissions_count }}
                                {{ f.submissions_count === 1 ? 'submissão' : 'submissões' }}
                            </p>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <a :href="publicUrl(f.slug)" target="_blank" rel="noopener noreferrer">
                                <Button variant="outline" size="sm">Pré-visualizar</Button>
                            </a>
                            <Link :href="route('lead-forms.edit', f.id)">
                                <Button variant="secondary" size="sm">Editar</Button>
                            </Link>
                        </div>
                    </div>
                </div>

                <div class="space-y-5 p-6">
                    <div class="rounded-lg border border-dashed border-indigo-200 bg-indigo-50/50 p-4 dark:border-indigo-900/50 dark:bg-indigo-950/20">
                        <p class="text-sm font-medium text-indigo-900 dark:text-indigo-200">Como usar no site</p>
                        <ol class="mt-2 list-inside list-decimal space-y-1 text-sm text-indigo-800/90 dark:text-indigo-300/90">
                            <li>Copie o <strong>link público</strong> ou o <strong>código de incorporação</strong> abaixo.</li>
                            <li>No site, cole o código numa página HTML ou use o link num botão «Contacte-nos».</li>
                            <li>Cada submissão cria automaticamente uma lead no CRM.</li>
                        </ol>
                    </div>

                    <div class="grid gap-5 lg:grid-cols-2">
                        <CopyField label="Link público" :value="publicUrl(f.slug)" />
                        <CopyField label="Código para incorporar (iframe)" :value="embedCode(f.slug)" multiline />
                    </div>
                </div>
            </Card>
        </div>
    </AuthenticatedLayout>
</template>
