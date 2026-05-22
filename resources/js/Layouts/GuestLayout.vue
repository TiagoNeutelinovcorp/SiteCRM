<script setup lang="ts">
import ThemeToggle from '@/Components/ThemeToggle.vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div
        class="relative flex min-h-screen flex-col items-center bg-gray-100 pt-6 dark:bg-neutral-950 sm:justify-center sm:pt-0"
    >
        <div class="absolute right-4 top-4">
            <ThemeToggle />
        </div>
        <div>
            <Link href="/">
                <ApplicationLogo class="h-20 w-20 fill-current text-gray-500" />
            </Link>
        </div>

        <div
            class="mt-6 w-full overflow-hidden bg-white px-6 py-4 shadow-md dark:border dark:border-neutral-800 dark:bg-neutral-900 dark:text-neutral-100 sm:max-w-md sm:rounded-lg"
        >
            <slot />
        </div>
    </div>
</template>
