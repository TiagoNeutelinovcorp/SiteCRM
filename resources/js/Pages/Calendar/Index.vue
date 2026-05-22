<script setup lang="ts">
import Button from '@/Components/ui/Button.vue';
import Card from '@/Components/ui/Card.vue';
import Input from '@/Components/ui/Input.vue';
import FlashMessage from '@/Components/FlashMessage.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FullCalendar from '@fullcalendar/vue3';
import dayGridPlugin from '@fullcalendar/daygrid';
import timeGridPlugin from '@fullcalendar/timegrid';
import interactionPlugin from '@fullcalendar/interaction';
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps<{
    events: Array<{ id: number; title: string; start: string; end?: string; type: string }>;
    entities: Array<{ id: number; name: string }>;
    people: Array<{ id: number; name: string }>;
    deals: Array<{ id: number; title: string }>;
}>();

const showForm = ref(false);

const form = useForm({
    title: '',
    type: 'meeting',
    start_at: '',
    end_at: '',
    location: '',
    description: '',
    link_type: '',
    link_id: '',
});

const calendarOptions = {
    plugins: [dayGridPlugin, timeGridPlugin, interactionPlugin],
    initialView: 'dayGridMonth',
    headerToolbar: {
        left: 'prev,next today',
        center: 'title',
        right: 'dayGridMonth,timeGridWeek,timeGridDay',
    },
    locale: 'pt',
    events: props.events.map((e) => ({ ...e, id: String(e.id) })),
    editable: false,
    selectable: true,
    dateClick(info: { dateStr: string }) {
        form.start_at = info.dateStr + 'T09:00';
        showForm.value = true;
    },
};

function submitEvent() {
    form.post(route('calendar.store'), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
            showForm.value = false;
        },
    });
}
</script>

<template>
    <Head title="Calendário" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-semibold">Calendário</h1>
                <Button @click="showForm = !showForm">{{ showForm ? 'Fechar' : 'Novo evento' }}</Button>
            </div>
        </template>

        <FlashMessage />

        <Card v-if="showForm" class="mb-6 p-6">
            <form class="grid gap-4 sm:grid-cols-2" @submit.prevent="submitEvent">
                <div class="sm:col-span-2">
                    <label class="text-sm font-medium">Título *</label>
                    <Input v-model="form.title" class="mt-1" />
                </div>
                <div>
                    <label class="text-sm font-medium">Tipo</label>
                    <select v-model="form.type" class="mt-1 h-10 w-full rounded-md border border-slate-300 px-3 text-sm">
                        <option value="meeting">Reunião</option>
                        <option value="task">Tarefa</option>
                        <option value="call">Chamada</option>
                    </select>
                </div>
                <div>
                    <label class="text-sm font-medium">Associar a</label>
                    <div class="mt-1 flex gap-2">
                        <select v-model="form.link_type" class="h-10 flex-1 rounded-md border border-slate-300 px-3 text-sm">
                            <option value="">—</option>
                            <option value="entity">Entidade</option>
                            <option value="person">Pessoa</option>
                            <option value="deal">Negócio</option>
                        </select>
                        <select v-if="form.link_type === 'entity'" v-model="form.link_id" class="h-10 flex-1 rounded-md border border-slate-300 px-3 text-sm">
                            <option value="">—</option>
                            <option v-for="e in entities" :key="e.id" :value="e.id">{{ e.name }}</option>
                        </select>
                        <select v-else-if="form.link_type === 'person'" v-model="form.link_id" class="h-10 flex-1 rounded-md border border-slate-300 px-3 text-sm">
                            <option value="">—</option>
                            <option v-for="p in people" :key="p.id" :value="p.id">{{ p.name }}</option>
                        </select>
                        <select v-else-if="form.link_type === 'deal'" v-model="form.link_id" class="h-10 flex-1 rounded-md border border-slate-300 px-3 text-sm">
                            <option value="">—</option>
                            <option v-for="d in deals" :key="d.id" :value="d.id">{{ d.title }}</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="text-sm font-medium">Início *</label>
                    <Input v-model="form.start_at" type="datetime-local" class="mt-1" />
                </div>
                <div>
                    <label class="text-sm font-medium">Fim</label>
                    <Input v-model="form.end_at" type="datetime-local" class="mt-1" />
                </div>
                <div class="sm:col-span-2">
                    <Button type="submit" :disabled="form.processing">Criar evento</Button>
                </div>
            </form>
        </Card>

        <Card class="p-4">
            <FullCalendar :options="calendarOptions" />
        </Card>
    </AuthenticatedLayout>
</template>
