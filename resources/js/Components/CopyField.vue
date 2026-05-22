<script setup lang="ts">
import Button from '@/Components/ui/Button.vue';
import { ref } from 'vue';

const props = defineProps<{
    label: string;
    value: string;
    multiline?: boolean;
}>();

const copied = ref(false);

async function copy() {
    try {
        await navigator.clipboard.writeText(props.value);
        copied.value = true;
        setTimeout(() => (copied.value = false), 2000);
    } catch {
        /* fallback silencioso */
    }
}
</script>

<template>
    <div>
        <p class="mb-1.5 text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-neutral-500">
            {{ label }}
        </p>
        <div class="flex gap-2">
            <component
                :is="multiline ? 'textarea' : 'input'"
                :value="value"
                readonly
                rows="3"
                class="min-w-0 flex-1 rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 font-mono text-xs text-slate-700 dark:border-neutral-700 dark:bg-neutral-950 dark:text-neutral-300"
                :class="multiline ? 'resize-none' : 'h-10'"
            />
            <Button type="button" variant="outline" size="sm" class="shrink-0 self-start" @click="copy">
                {{ copied ? 'Copiado ✓' : 'Copiar' }}
            </Button>
        </div>
    </div>
</template>
