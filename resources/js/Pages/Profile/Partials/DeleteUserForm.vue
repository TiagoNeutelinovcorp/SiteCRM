<script setup lang="ts">
import DangerButton from '@/Components/DangerButton.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import Modal from '@/Components/Modal.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { useForm } from '@inertiajs/vue3';
import { nextTick, ref } from 'vue';

const confirmingUserDeletion = ref(false);
const passwordInput = ref<HTMLInputElement | null>(null);

const form = useForm({ password: '' });

const confirmUserDeletion = () => {
    confirmingUserDeletion.value = true;
    nextTick(() => passwordInput.value?.focus());
};

const deleteUser = () => {
    form.delete(route('profile.destroy'), {
        preserveScroll: true,
        onSuccess: () => closeModal(),
        onError: () => passwordInput.value?.focus(),
        onFinish: () => form.reset(),
    });
};

const closeModal = () => {
    confirmingUserDeletion.value = false;
    form.clearErrors();
    form.reset();
};
</script>

<template>
    <section class="space-y-6">
        <header>
            <h2 class="text-lg font-medium text-red-700 dark:text-red-400">Eliminar conta</h2>
            <p class="mt-1 text-sm text-slate-600 dark:text-neutral-400">
                Esta acção é permanente. Todos os dados serão removidos.
            </p>
        </header>

        <DangerButton @click="confirmUserDeletion">Eliminar conta</DangerButton>

        <Modal :show="confirmingUserDeletion" @close="closeModal">
            <div class="p-6">
                <h2 class="text-lg font-medium text-slate-900 dark:text-neutral-100">Confirmar eliminação?</h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-neutral-400">
                    Introduza a palavra-passe para confirmar.
                </p>

                <div class="mt-6">
                    <InputLabel for="password" value="Palavra-passe" class="sr-only" />
                    <TextInput
                        id="password"
                        ref="passwordInput"
                        v-model="form.password"
                        type="password"
                        class="mt-1 block w-full sm:w-3/4"
                        placeholder="Palavra-passe"
                        @keyup.enter="deleteUser"
                    />
                    <InputError class="mt-2" :message="form.errors.password" />
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <SecondaryButton @click="closeModal">Cancelar</SecondaryButton>
                    <DangerButton :class="{ 'opacity-50': form.processing }" :disabled="form.processing" @click="deleteUser">
                        Eliminar
                    </DangerButton>
                </div>
            </div>
        </Modal>
    </section>
</template>
