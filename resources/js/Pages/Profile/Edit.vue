<script setup lang="ts">
import Card from '@/Components/ui/Card.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DeleteUserForm from './Partials/DeleteUserForm.vue';
import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue';
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps<{
    mustVerifyEmail?: boolean;
    status?: string;
}>();
</script>

<template>
    <Head title="Perfil" />

    <AuthenticatedLayout>
        <template #header>
            <h1 class="text-xl font-semibold text-slate-900 dark:text-neutral-100">Perfil</h1>
        </template>

        <div class="mx-auto max-w-3xl space-y-6">
            <Card class="p-6 sm:p-8">
                <UpdateProfileInformationForm :must-verify-email="mustVerifyEmail" :status="status" />
            </Card>

            <Card class="p-6 sm:p-8">
                <UpdatePasswordForm />
            </Card>

            <Card class="p-6 sm:p-8">
                <div class="mb-6 flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 pb-4 dark:border-neutral-800">
                    <div>
                        <h2 class="text-lg font-medium text-slate-900 dark:text-neutral-100">Segurança (2FA)</h2>
                        <p class="mt-1 text-sm text-slate-600 dark:text-neutral-400">
                            Autenticação de dois fatores para proteger a conta.
                        </p>
                    </div>
                    <Link :href="route('two-factor.show')">
                        <span class="text-sm font-medium text-indigo-600 hover:underline dark:text-indigo-400">Configurar →</span>
                    </Link>
                </div>
            </Card>

            <Card class="border-red-200 p-6 sm:p-8 dark:border-red-900/50">
                <DeleteUserForm />
            </Card>
        </div>
    </AuthenticatedLayout>
</template>
