<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, useForm } from '@inertiajs/vue3';

const form = useForm({
    title: '',
    description: '',
    scheduled_at: '',
    ends_at: '',
    capacity: 10,
});

const submit = () => {
    form.post(route('admin.workshops.store'));
};
</script>

<template>
    <Head title="Crea Workshop" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Crea Nuovo Workshop
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-2xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg p-6">
                    <form @submit.prevent="submit" class="space-y-6">
                        
                        <div>
                            <InputLabel for="title" value="Titolo Workshop" />
                            <TextInput
                                id="title"
                                type="text"
                                class="mt-1 block w-full"
                                v-model="form.title"
                                required
                                autofocus
                            />
                            <InputError class="mt-2" :message="form.errors.title" />
                        </div>

                        <div>
                            <InputLabel for="description" value="Descrizione" />
                            <textarea
                                id="description"
                                class="mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block w-full"
                                v-model="form.description"
                                rows="4"
                                required
                            ></textarea>
                            <InputError class="mt-2" :message="form.errors.description" />
                        </div>

                        <div>
                            <InputLabel for="scheduled_at" value="Data e Ora (Inizio)" />
                            <TextInput
                                id="scheduled_at"
                                type="datetime-local"
                                class="mt-1 block w-full"
                                v-model="form.scheduled_at"
                                required
                            />
                            <InputError class="mt-2" :message="form.errors.scheduled_at" />
                        </div>

                        <div>
                            <InputLabel for="ends_at" value="Data e Ora (Fine)" />
                            <TextInput
                                id="ends_at"
                                type="datetime-local"
                                class="mt-1 block w-full"
                                v-model="form.ends_at"
                                required
                            />
                            <InputError class="mt-2" :message="form.errors.ends_at" />
                        </div>

                        <div>
                            <InputLabel for="capacity" value="Capacità Massima (Posti)" />
                            <TextInput
                                id="capacity"
                                type="number"
                                min="1"
                                class="mt-1 block w-full"
                                v-model="form.capacity"
                                required
                            />
                            <InputError class="mt-2" :message="form.errors.capacity" />
                        </div>

                        <div class="flex items-center justify-end">
                            <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                                Salva Workshop
                            </PrimaryButton>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
