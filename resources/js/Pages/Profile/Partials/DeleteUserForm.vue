<script setup>
import DangerButton from '@/Components/DangerButton.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import Modal from '@/Components/Modal.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { useForm } from '@inertiajs/vue3';
import { nextTick, ref } from 'vue';

const confirmingUserDeletion = ref(false);
const passwordInput = ref(null);

const form = useForm({
    password: '',
});

const confirmUserDeletion = () => {
    confirmingUserDeletion.value = true;
    nextTick(() => passwordInput.value.focus());
};

const deleteUser = () => {
    form.delete(route('profile.destroy'), {
        preserveScroll: true,
        onSuccess: () => closeModal(),
        onError: () => passwordInput.value.focus(),
        onFinish: () => form.reset(),
    });
};

const closeModal = () => {
    confirmingUserDeletion.value = false;
    form.reset();
};
</script>

<template>
    <section class="space-y-6">
        <header>
            <h2 class="text-xl font-bold text-rose-400 mb-2">
                Elimina Account
            </h2>

            <p class="text-sm text-slate-400 mb-8">
                Una volta eliminato il tuo account, tutte le sue risorse e i suoi dati verranno cancellati in modo permanente. Prima di eliminare il tuo account, scarica i dati o le informazioni che desideri conservare.
            </p>
        </header>

        <DangerButton @click="confirmUserDeletion">Elimina Account Definitivamente</DangerButton>

        <Modal :show="confirmingUserDeletion" @close="closeModal">
            <div class="p-8 bg-slate-900 border border-slate-800 rounded-[2rem] shadow-2xl">
                <h2 class="text-2xl font-bold text-white mb-4">
                    Sei sicuro di voler eliminare il tuo account?
                </h2>

                <p class="text-slate-400 text-sm mb-6">
                    Questa operazione è irreversibile. Tutte le informazioni associate a questo profilo andranno perse per sempre. Per favore, inserisci la tua password per confermare la cancellazione.
                </p>

                <div class="mt-6">
                    <InputLabel
                        for="password"
                        value="Tua Password"
                        class="sr-only"
                    />

                    <TextInput
                        id="password"
                        ref="passwordInput"
                        v-model="form.password"
                        type="password"
                        class="mt-1 block w-full"
                        placeholder="Password di sicurezza"
                        @keyup.enter="deleteUser"
                    />

                    <InputError :message="form.errors.password" class="mt-2" />
                </div>

                <div class="mt-8 flex justify-end gap-3">
                    <SecondaryButton @click="closeModal" class="px-6 py-2.5">
                        Annulla Esci
                    </SecondaryButton>

                    <DangerButton
                        class="ms-3 px-6 py-2.5 shadow-lg shadow-rose-600/20"
                        :class="{ 'opacity-25': form.processing }"
                        :disabled="form.processing"
                        @click="deleteUser"
                    >
                        Conferma Eliminazione
                    </DangerButton>
                </div>
            </div>
        </Modal>
    </section>
</template>
