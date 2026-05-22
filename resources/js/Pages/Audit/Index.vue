<script setup lang="ts">
import Card from '@/Components/ui/Card.vue';
import Input from '@/Components/ui/Input.vue';
import Button from '@/Components/ui/Button.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { formatDate } from '@/lib/utils';
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps<{
    logs: { data: Array<{ id: number; action: string; created_at: string; user?: { name: string }; properties?: Record<string, unknown> }> };
    filters: { action?: string };
}>();

const action = ref(props.filters.action ?? '');
</script>

<template>
    <Head title="Auditoria" />
    <AuthenticatedLayout>
        <template #header><h1 class="text-xl font-semibold">Logs de auditoria</h1></template>
        <Card class="mb-4 flex gap-2 p-4">
            <Input v-model="action" placeholder="Filtrar ação..." class="flex-1" />
            <Button @click="router.get(route('audit.index'), { action: action }, { preserveState: true })">Filtrar</Button>
        </Card>
        <Card class="divide-y dark:divide-neutral-800">
            <div v-for="log in logs.data" :key="log.id" class="p-4 text-sm">
                <p class="font-medium">{{ log.action }}</p>
                <p class="text-slate-500">{{ log.user?.name ?? 'Sistema' }} · {{ formatDate(log.created_at) }}</p>
            </div>
        </Card>
    </AuthenticatedLayout>
</template>
