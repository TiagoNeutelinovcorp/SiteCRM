<script setup lang="ts">
import { cn } from '@/lib/utils';
import { computed } from 'vue';

const props = withDefaults(
    defineProps<{
        variant?: 'default' | 'secondary' | 'outline' | 'ghost' | 'destructive';
        size?: 'sm' | 'md' | 'lg';
        type?: 'button' | 'submit' | 'reset';
        disabled?: boolean;
    }>(),
    { variant: 'default', size: 'md', type: 'button' },
);

const classes = computed(() =>
    cn(
        'inline-flex items-center justify-center rounded-md font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 disabled:pointer-events-none disabled:opacity-50 dark:focus-visible:ring-indigo-400',
        {
            'bg-indigo-600 text-white hover:bg-indigo-500 dark:bg-indigo-600 dark:hover:bg-indigo-500': props.variant === 'default',
            'bg-slate-100 text-slate-900 hover:bg-slate-200 dark:bg-neutral-800 dark:text-neutral-100 dark:hover:bg-neutral-700': props.variant === 'secondary',
            'border border-slate-300 bg-white hover:bg-slate-50 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-100 dark:hover:bg-neutral-800': props.variant === 'outline',
            'hover:bg-slate-100 dark:text-neutral-200 dark:hover:bg-neutral-800': props.variant === 'ghost',
            'bg-red-600 text-white hover:bg-red-500 dark:bg-red-700 dark:hover:bg-red-600': props.variant === 'destructive',
            'h-8 px-3 text-sm': props.size === 'sm',
            'h-10 px-4 text-sm': props.size === 'md',
            'h-11 px-6': props.size === 'lg',
        },
    ),
);
</script>

<template>
    <button :type="type" :disabled="disabled" :class="classes">
        <slot />
    </button>
</template>
