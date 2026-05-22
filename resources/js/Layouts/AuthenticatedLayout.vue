<script setup lang="ts">
import ThemeToggle from '@/Components/ThemeToggle.vue';
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const showingMobile = ref(false);

const navItems = [
    { name: 'Dashboard', route: 'dashboard', match: 'dashboard' },
    { name: 'Entidades', route: 'entities.index', match: 'entities.*' },
    { name: 'Pessoas', route: 'people.index', match: 'people.*' },
    { name: 'Negócios', route: 'deals.index', match: 'deals.*' },
    { name: 'Calendário', route: 'calendar.index', match: 'calendar.*' },
    { name: 'Produtos', route: 'products.statistics', match: 'products.*' },
    { name: 'Automações', route: 'automations.index', match: 'automations.*' },
    { name: 'Formulários', route: 'lead-forms.index', match: 'lead-forms.*' },
    { name: 'Chat IA', route: 'chat.index', match: 'chat.*' },
    { name: 'Agente AI', route: 'ai.index', match: 'ai.*' },
    { name: 'Auditoria', route: 'audit.index', match: 'audit.*' },
];
</script>

<template>
    <div class="min-h-screen bg-slate-50 dark:bg-neutral-950">
        <aside
            class="fixed inset-y-0 left-0 z-30 hidden w-64 border-r border-slate-200 bg-white dark:border-neutral-800 dark:bg-neutral-950 lg:block"
        >
            <div class="flex h-16 items-center border-b border-slate-200 px-6 dark:border-neutral-800">
                <Link :href="route('dashboard')" class="text-lg font-bold text-indigo-600 dark:text-indigo-400">CRM</Link>
            </div>
            <nav class="scrollbar-themed space-y-1 overflow-y-auto p-4" style="max-height: calc(100vh - 8rem)">
                <Link
                    v-for="item in navItems"
                    :key="item.route"
                    :href="route(item.route)"
                    class="block rounded-lg px-3 py-2 text-sm font-medium transition-colors"
                    :class="
                        route().current(item.match)
                            ? 'bg-indigo-50 text-indigo-700 dark:bg-neutral-800 dark:text-indigo-300'
                            : 'text-slate-600 hover:bg-slate-100 dark:text-neutral-300 dark:hover:bg-neutral-800'
                    "
                >
                    {{ item.name }}
                </Link>
            </nav>
            <div class="absolute bottom-0 w-full border-t border-slate-200 p-4 dark:border-neutral-800 dark:bg-neutral-950">
                <p class="truncate text-sm font-medium text-slate-800 dark:text-neutral-100">{{ $page.props.auth.user.name }}</p>
                <p class="truncate text-xs text-slate-500 dark:text-neutral-500">{{ $page.props.auth.user.email }}</p>
                <div class="mt-2 flex flex-wrap gap-2 text-xs">
                    <Link :href="route('profile.edit')" class="text-indigo-600 hover:underline dark:text-indigo-400">Perfil</Link>
                    <Link :href="route('two-factor.show')" class="text-neutral-500 hover:underline dark:text-neutral-400">2FA</Link>
                    <Link :href="route('logout')" method="post" as="button" class="text-neutral-500 hover:underline dark:text-neutral-400">Sair</Link>
                </div>
            </div>
        </aside>

        <div class="lg:pl-64">
            <header
                class="sticky top-0 z-20 flex h-16 items-center justify-between gap-4 border-b border-slate-200 bg-white px-4 dark:border-neutral-800 dark:bg-neutral-950 lg:px-8"
            >
                <button class="text-slate-600 dark:text-neutral-300 lg:hidden" @click="showingMobile = !showingMobile">☰</button>
                <div v-if="$slots.header" class="min-w-0 flex-1 text-slate-900 dark:text-neutral-100">
                    <slot name="header" />
                </div>
                <ThemeToggle />
            </header>

            <div
                v-if="showingMobile"
                class="border-b border-slate-200 bg-white p-4 dark:border-neutral-800 dark:bg-neutral-950 lg:hidden"
            >
                <Link
                    v-for="item in navItems"
                    :key="item.route"
                    :href="route(item.route)"
                    class="block py-2 text-sm dark:text-neutral-200"
                    @click="showingMobile = false"
                >
                    {{ item.name }}
                </Link>
            </div>

            <main class="p-4 lg:p-8">
                <slot />
            </main>
        </div>
    </div>
</template>
