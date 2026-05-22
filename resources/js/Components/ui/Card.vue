<script setup lang="ts">
import { cn } from '@/lib/utils';
</script>

<template>
    <div
        :class="
            cn(
                'rounded-xl border border-slate-200 bg-white shadow-sm dark:border-neutral-800 dark:bg-neutral-900 dark:shadow-none',
                $attrs.class as string,
            )
        "
    >
        <slot />
    </div>
</template>
