<script setup lang="ts">
import Button from '@/Components/ui/Button.vue';
import Card from '@/Components/ui/Card.vue';
import Input from '@/Components/ui/Input.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps<{
    suggestions: string[];
    hasOpenAi: boolean;
}>();

const question = ref('');
const streaming = ref(false);
const error = ref('');
const conversationId = ref<number | null>(null);
const messages = ref<Array<{ role: string; content: string; links?: Array<{ url: string; label: string }> }>>([]);

function getCsrfToken(): string {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
}

async function ask() {
    const q = question.value.trim();
    if (!q || streaming.value) return;

    messages.value.push({ role: 'user', content: q });
    question.value = '';
    streaming.value = true;
    error.value = '';

    const assistantIndex = messages.value.length;
    messages.value.push({ role: 'assistant', content: '' });

    try {
        const res = await fetch(route('chat.ask'), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': getCsrfToken(),
                'X-Requested-With': 'XMLHttpRequest',
            },
            credentials: 'same-origin',
            body: JSON.stringify({ question: q, conversation_id: conversationId.value }),
        });

        if (!res.ok) {
            const err = await res.json().catch(() => ({}));
            throw new Error((err as { message?: string }).message ?? `Erro ${res.status}`);
        }

        const data = await res.json();
        conversationId.value = data.conversation_id ?? conversationId.value;
        messages.value[assistantIndex] = {
            role: 'assistant',
            content: data.answer,
            links: data.links ?? [],
        };
    } catch (e) {
        error.value = e instanceof Error ? e.message : 'Erro ao obter resposta.';
        messages.value[assistantIndex] = {
            role: 'assistant',
            content: 'Não foi possível obter resposta. Tente novamente.',
        };
    } finally {
        streaming.value = false;
    }
}

function quickAsk(q: string) {
    question.value = q;
    ask();
}
</script>

<template>
    <Head title="Chat IA" />
    <AuthenticatedLayout>
        <template #header>
            <div>
                <h1 class="text-xl font-semibold text-slate-900 dark:text-neutral-100">Chat inteligente CRM</h1>
                <p class="text-xs text-slate-500 dark:text-neutral-500">
                    {{ hasOpenAi ? 'Modo local + OpenAI activo' : 'Modo local (sem OPENAI_API_KEY) — respostas sobre dados do CRM' }}
                </p>
            </div>
        </template>

        <div class="grid gap-6 lg:grid-cols-4">
            <Card class="p-4 lg:col-span-1">
                <p class="mb-2 text-sm font-medium text-slate-900 dark:text-neutral-100">Sugestões rápidas</p>
                <button
                    v-for="s in suggestions"
                    :key="s"
                    type="button"
                    class="mb-2 block w-full rounded-lg bg-slate-100 px-3 py-2 text-left text-xs text-slate-800 hover:bg-slate-200 dark:bg-neutral-800 dark:text-neutral-200 dark:hover:bg-neutral-700"
                    @click="quickAsk(s)"
                >
                    {{ s }}
                </button>
            </Card>

            <Card class="flex min-h-[480px] flex-col p-6 lg:col-span-3">
                <div class="scrollbar-themed flex-1 space-y-4 overflow-y-auto pr-1">
                    <p
                        v-if="!messages.length"
                        class="text-sm text-slate-500 dark:text-neutral-500"
                    >
                        Faça uma pergunta sobre os seus dados: contactos, negócios, entidades ou pipeline.
                    </p>
                    <div v-for="(m, i) in messages" :key="i" :class="m.role === 'user' ? 'text-right' : 'text-left'">
                        <span
                            class="inline-block max-w-[90%] whitespace-pre-wrap rounded-lg px-4 py-2 text-sm"
                            :class="
                                m.role === 'user'
                                    ? 'bg-indigo-600 text-white'
                                    : 'bg-slate-100 text-slate-800 dark:bg-neutral-800 dark:text-neutral-100'
                            "
                        >
                            {{ m.content }}
                        </span>
                        <div v-if="m.links?.length" class="mt-2 flex flex-wrap gap-2">
                            <Link
                                v-for="link in m.links"
                                :key="link.url"
                                :href="link.url"
                                class="text-xs text-indigo-600 hover:underline dark:text-indigo-400"
                            >
                                → {{ link.label }}
                            </Link>
                        </div>
                    </div>
                    <p v-if="streaming" class="text-sm text-indigo-500 dark:text-indigo-400">A consultar o CRM...</p>
                    <p v-if="error" class="text-sm text-red-600 dark:text-red-400">{{ error }}</p>
                </div>

                <form class="mt-4 flex gap-2" @submit.prevent="ask">
                    <Input
                        v-model="question"
                        class="flex-1"
                        placeholder="Ex: Telefone do António Pinheiro?"
                        :disabled="streaming"
                    />
                    <Button type="submit" :disabled="streaming || !question.trim()">Enviar</Button>
                </form>
            </Card>
        </div>
    </AuthenticatedLayout>
</template>
