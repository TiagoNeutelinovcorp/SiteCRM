<script setup lang="ts">
import Button from '@/Components/ui/Button.vue';
import FlashMessage from '@/Components/FlashMessage.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { formatCurrency } from '@/lib/utils';
import { Head, Link, router } from '@inertiajs/vue3';

type Deal = {
    id: number;
    title: string;
    value: string;
    entity?: { name: string };
    person?: { name: string };
    owner?: { name: string };
};

type Stage = { id: number; name: string; color: string; slug: string };

defineProps<{
    stages: Stage[];
    dealsByStage: Record<number, Deal[]>;
    stageTotals: Record<number, { count: number; value: number }>;
    filters: Record<string, string>;
    owners: Array<{ id: number; name: string }>;
}>();

function onDrop(stageId: number, dealId: number) {
    router.patch(route('deals.update-stage', dealId), { deal_stage_id: stageId }, { preserveScroll: true });
}

function onDragStart(e: DragEvent, dealId: number) {
    e.dataTransfer?.setData('dealId', String(dealId));
}

function onDragOver(e: DragEvent) {
    e.preventDefault();
}

function onDropStage(e: DragEvent, stageId: number) {
    e.preventDefault();
    const dealId = Number(e.dataTransfer?.getData('dealId'));
    if (dealId) onDrop(stageId, dealId);
}
</script>

<template>
    <Head title="Negócios" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-semibold text-slate-900 dark:text-neutral-100">Pipeline de negócios</h1>
                <Link :href="route('deals.create')"><Button>Novo negócio</Button></Link>
            </div>
        </template>

        <FlashMessage />

        <div class="scrollbar-themed flex gap-4 overflow-x-auto pb-4">
            <div
                v-for="stage in stages"
                :key="stage.id"
                class="min-w-[280px] flex-shrink-0"
                @dragover="onDragOver"
                @drop="onDropStage($event, stage.id)"
            >
                <div class="mb-2 flex items-center justify-between px-1">
                    <h3 class="text-sm font-semibold" :style="{ color: stage.color }">{{ stage.name }}</h3>
                    <span class="text-xs text-slate-500 dark:text-neutral-500">
                        {{ stageTotals[stage.id]?.count ?? 0 }} · {{ formatCurrency(stageTotals[stage.id]?.value ?? 0) }}
                    </span>
                </div>
                <div
                    class="min-h-[140px] space-y-2 rounded-xl border border-slate-200 bg-slate-100/80 p-2 dark:border-neutral-800 dark:bg-neutral-900/60"
                >
                    <div
                        v-for="deal in (dealsByStage[stage.id] ?? [])"
                        :key="deal.id"
                        class="cursor-grab rounded-lg border border-slate-200 bg-white p-3 shadow-sm transition-shadow active:cursor-grabbing hover:shadow-md dark:border-neutral-700 dark:bg-neutral-800 dark:hover:border-neutral-600"
                        draggable="true"
                        @dragstart="onDragStart($event, deal.id)"
                    >
                        <Link
                            :href="route('deals.show', deal.id)"
                            class="text-sm font-medium text-indigo-700 hover:underline dark:text-indigo-400"
                            @click.stop
                        >
                            {{ deal.title }}
                        </Link>
                        <p class="mt-1 text-sm font-semibold text-slate-900 dark:text-neutral-100">{{ formatCurrency(deal.value) }}</p>
                        <p class="text-xs text-slate-500 dark:text-neutral-400">{{ deal.entity?.name || deal.person?.name || '—' }}</p>
                    </div>
                    <p
                        v-if="!(dealsByStage[stage.id] ?? []).length"
                        class="py-6 text-center text-xs text-slate-400 dark:text-neutral-600"
                    >
                        Arrastar negócios para aqui
                    </p>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
