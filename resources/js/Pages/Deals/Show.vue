<script setup lang="ts">
import Badge from '@/Components/ui/Badge.vue';
import Button from '@/Components/ui/Button.vue';
import Card from '@/Components/ui/Card.vue';
import Input from '@/Components/ui/Input.vue';
import FlashMessage from '@/Components/FlashMessage.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { formatCurrency, formatDate } from '@/lib/utils';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps<{
    deal: Record<string, any>;
    timeline: Array<{ category: string; type: string; title: string; occurred_at: string; meta: Record<string, unknown> }>;
    activeFollowUp: { id: number; next_send_at: string; status: string } | null;
    latestProposal: { id: number; original_name: string } | null;
    defaultProposalEmail: { to: string; subject: string; body: string };
}>();

const timelineFilter = ref('');
const showSendProposal = ref(false);

const activityForm = useForm({ type: 'note', title: '', body: '', scheduled_at: '' });
const proposalFile = ref<File | null>(null);
const sendForm = useForm({
    to_email: props.defaultProposalEmail.to ?? '',
    subject: props.defaultProposalEmail.subject,
    body: props.defaultProposalEmail.body,
});

function submitActivity() {
    activityForm.post(route('deals.activities.store', props.deal.id), {
        preserveScroll: true,
        onSuccess: () => activityForm.reset('title', 'body', 'scheduled_at'),
    });
}

function uploadProposal() {
    if (!proposalFile.value) return;
    const fd = new FormData();
    fd.append('file', proposalFile.value);
    router.post(route('deals.proposals.store', props.deal.id), fd, { preserveScroll: true });
}

function sendProposal() {
    if (!props.latestProposal) return;
    sendForm.post(route('deals.proposals.send', [props.deal.id, props.latestProposal.id]), { preserveScroll: true });
}

const filteredTimeline = () => {
    if (!timelineFilter.value) return props.timeline;
    return props.timeline.filter((t) => t.category === timelineFilter.value || t.type === timelineFilter.value);
};
</script>

<template>
    <Head :title="deal.title" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between">
                <div>
                    <h1 class="text-xl font-semibold">{{ deal.title }}</h1>
                    <Badge class="mt-1">{{ deal.stage?.name }}</Badge>
                </div>
                <Link :href="route('deals.edit', deal.id)"><Button variant="outline">Editar</Button></Link>
            </div>
        </template>

        <FlashMessage />

        <div class="mb-6 grid gap-4 sm:grid-cols-4">
            <Card class="p-4"><p class="text-sm text-slate-500 dark:text-slate-400">Valor</p><p class="font-bold">{{ formatCurrency(deal.value) }}</p></Card>
            <Card class="p-4"><p class="text-sm text-slate-500 dark:text-slate-400">Probabilidade</p><p class="font-bold">{{ deal.probability }}%</p></Card>
            <Card class="p-4"><p class="text-sm text-slate-500 dark:text-slate-400">Fecho</p><p>{{ formatDate(deal.expected_close_date) }}</p></Card>
            <Card class="p-4"><p class="text-sm text-slate-500 dark:text-slate-400">Responsável</p><p>{{ deal.owner?.name }}</p></Card>
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="space-y-6 lg:col-span-2">
                <!-- Proposta -->
                <Card class="p-6">
                    <h2 class="mb-4 font-semibold">Proposta comercial</h2>
                    <div v-if="latestProposal" class="mb-4 rounded-lg bg-slate-50 p-3 dark:bg-neutral-800 dark:border dark:border-neutral-700">
                        <p class="text-sm">Ficheiro: <strong>{{ latestProposal.original_name }}</strong></p>
                        <Button class="mt-3" @click="showSendProposal = !showSendProposal">Enviar proposta ao cliente</Button>
                    </div>
                    <div v-else class="mb-4 text-sm text-slate-500">Nenhuma proposta carregada.</div>
                    <div class="flex gap-2">
                        <input type="file" class="text-sm dark:text-slate-200" @change="proposalFile = ($event.target as HTMLInputElement).files?.[0] ?? null" />
                        <Button variant="secondary" @click="uploadProposal">Carregar</Button>
                    </div>
                    <form v-if="showSendProposal && latestProposal" class="mt-4 space-y-3 border-t pt-4 dark:border-slate-700" @submit.prevent="sendProposal">
                        <Input v-model="sendForm.to_email" placeholder="Email do cliente" />
                        <Input v-model="sendForm.subject" placeholder="Assunto" />
                        <textarea v-model="sendForm.body" class="w-full rounded-md border border-slate-300 p-3 text-sm dark:border-slate-600 dark:bg-slate-900" rows="6" />
                        <Button type="submit" :disabled="sendForm.processing">Confirmar envio</Button>
                    </form>
                </Card>

                <!-- Follow-up -->
                <Card v-if="deal.stage?.slug === 'follow_up' || activeFollowUp" class="p-6">
                    <h2 class="mb-2 font-semibold">Follow-up automático</h2>
                    <p v-if="activeFollowUp" class="text-sm text-slate-600 dark:text-slate-300">
                        Próximo envio: <strong>{{ formatDate(activeFollowUp.next_send_at) }}</strong>
                    </p>
                    <p v-else class="text-sm text-slate-500">Ativo quando o negócio está em Follow Up.</p>
                    <form v-if="activeFollowUp" class="mt-3" @submit.prevent="router.post(route('deals.follow-up.cancel', deal.id))">
                        <Button variant="outline" type="submit">Cancelar ciclo</Button>
                    </form>
                    <ul v-if="deal.follow_up?.[0]?.emails?.length" class="mt-4 space-y-2 text-sm">
                        <li v-for="e in deal.follow_up[0].emails" :key="e.id" class="text-slate-500">{{ e.subject }} — {{ formatDate(e.sent_at) }}</li>
                    </ul>
                </Card>

                <!-- Cronologia -->
                <Card class="p-6">
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                        <h2 class="font-semibold">Cronologia</h2>
                        <select v-model="timelineFilter" class="h-9 rounded-md border border-slate-300 px-2 text-sm dark:border-slate-600 dark:bg-slate-900">
                            <option value="">Todos</option>
                            <option value="activity">Atividades</option>
                            <option value="email">Emails</option>
                            <option value="change">Alterações</option>
                        </select>
                    </div>
                    <ul class="space-y-4">
                        <li v-for="(item, i) in filteredTimeline()" :key="i" class="border-l-2 border-indigo-300 pl-4 dark:border-indigo-700">
                            <div class="flex gap-2 text-xs text-slate-500">
                                <Badge variant="muted">{{ item.category }}</Badge>
                                <span>{{ formatDate(item.occurred_at) }}</span>
                            </div>
                            <p class="font-medium">{{ item.title }}</p>
                            <p v-if="item.meta?.body" class="text-sm text-slate-600 dark:text-slate-400">{{ item.meta.body }}</p>
                            <p v-if="item.meta?.subject" class="text-xs text-slate-500">Assunto: {{ item.meta.subject }}</p>
                        </li>
                    </ul>
                </Card>
            </div>

            <Card class="h-fit p-6">
                <h2 class="mb-4 font-semibold">Atividade rápida</h2>
                <form class="space-y-3" @submit.prevent="submitActivity">
                    <select v-model="activityForm.type" class="h-10 w-full rounded-md border border-slate-300 px-3 text-sm dark:border-slate-600 dark:bg-slate-900">
                        <option value="call">Chamada</option>
                        <option value="meeting">Reunião</option>
                        <option value="task">Tarefa</option>
                        <option value="note">Nota</option>
                    </select>
                    <Input v-model="activityForm.title" placeholder="Título *" />
                    <textarea v-model="activityForm.body" class="w-full rounded-md border border-slate-300 p-3 text-sm dark:border-slate-600 dark:bg-slate-900" rows="3" />
                    <Input v-model="activityForm.scheduled_at" type="datetime-local" />
                    <Button type="submit" class="w-full">Registar</Button>
                </form>
            </Card>
        </div>
    </AuthenticatedLayout>
</template>
