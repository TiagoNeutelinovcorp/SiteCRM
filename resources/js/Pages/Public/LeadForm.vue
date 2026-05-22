<script setup lang="ts">
import Button from '@/Components/ui/Button.vue';
import Card from '@/Components/ui/Card.vue';
import Input from '@/Components/ui/Input.vue';
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps<{
    form: { name: string; slug: string; fields: Array<{ name: string; label: string; type: string; required?: boolean }>; captcha_enabled: boolean };
    captchaQuestion?: string;
}>();

const page = usePage();
const initial: Record<string, string> = { captcha: '', origin: '' };
for (const field of props.form.fields) {
    initial[field.name] = '';
}

const inertiaForm = useForm(initial);

const submitted = computed(() => page.props.flash?.submitted);
</script>

<template>
    <Head :title="props.form.name" />
    <div class="min-h-screen bg-slate-50 p-8 dark:bg-neutral-950">
        <Card class="mx-auto max-w-lg p-8">
            <h1 class="mb-6 text-xl font-bold">{{ props.form.name }}</h1>
            <p v-if="submitted" class="mb-4 rounded-lg bg-green-100 p-4 text-green-800 dark:bg-green-950 dark:text-green-200">{{ submitted }}</p>
            <form v-else class="space-y-4" @submit.prevent="inertiaForm.post(route('public.lead-form.submit', props.form.slug))">
                <div v-for="field in props.form.fields" :key="field.name">
                    <label class="text-sm font-medium">{{ field.label }}</label>
                    <textarea
                        v-if="field.type === 'textarea'"
                        v-model="inertiaForm[field.name]"
                        class="mt-1 w-full rounded-md border p-3 dark:border-slate-600 dark:bg-slate-900"
                        :required="field.required"
                    />
                    <Input v-else v-model="inertiaForm[field.name]" :type="field.type === 'email' ? 'email' : 'text'" class="mt-1" :required="field.required" />
                </div>
                <div v-if="props.form.captcha_enabled">
                    <label class="text-sm">Captcha: {{ captchaQuestion }} = ?</label>
                    <Input v-model="inertiaForm.captcha" class="mt-1" required />
                </div>
                <Button type="submit" class="w-full">Enviar</Button>
            </form>
        </Card>
    </div>
</template>
