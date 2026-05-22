<script setup lang="ts">
import { cn } from '@/lib/utils';

defineProps<{
    modelValue?: string | number | null;
    type?: string;
    placeholder?: string;
    required?: boolean;
    disabled?: boolean;
}>();

defineEmits<{ 'update:modelValue': [value: string] }>();
</script>

<template>
    <input
        :type="type ?? 'text'"
        :value="modelValue ?? ''"
        :placeholder="placeholder"
        :required="required"
        :disabled="disabled"
        :class="
            cn(
                'flex h-10 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 disabled:cursor-not-allowed disabled:opacity-50 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-100 dark:placeholder:text-neutral-500 dark:focus-visible:ring-indigo-400',
            )
        "
        @input="$emit('update:modelValue', ($event.target as HTMLInputElement).value)"
    />
</template>
