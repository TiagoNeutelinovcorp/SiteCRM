<script setup lang="ts">
import { cn } from '@/lib/utils';
import { computed } from 'vue';

const props = withDefaults(
    defineProps<{ variant?: 'default' | 'success' | 'warning' | 'muted' }>(),
    { variant: 'default' },
);

const classes = computed(() =>
    cn('inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium', {
        'bg-indigo-100 text-indigo-800 dark:bg-indigo-950 dark:text-indigo-300': props.variant === 'default',
        'bg-green-100 text-green-800 dark:bg-green-950 dark:text-green-300': props.variant === 'success',
        'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300': props.variant === 'warning',
        'bg-slate-100 text-slate-700 dark:bg-neutral-800 dark:text-neutral-300': props.variant === 'muted',
    }),
);
</script>

<template>
    <span :class="classes"><slot /></span>
</template>
