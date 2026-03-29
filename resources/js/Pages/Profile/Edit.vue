<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DeleteUserForm from './Partials/DeleteUserForm.vue';
import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue';
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
    mustVerifyEmail: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});
</script>

<template>
    <Head title="Profilo" />

    <AuthenticatedLayout>
        <template #header>
            <h2
                class="text-2xl font-bold tracking-tight text-white"
            >
                Impostazioni Profilo
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">
                <!-- Sezione Informazioni Profilo -->
                <div
                    class="bg-slate-900 shadow-2xl rounded-[2.5rem] p-8 border border-slate-800/50 backdrop-blur-xl relative overflow-hidden"
                >
                    <div class="absolute inset-x-0 top-0 h-24 bg-gradient-to-b from-indigo-500/5 to-transparent pointer-none"></div>
                    <UpdateProfileInformationForm
                        :must-verify-email="mustVerifyEmail"
                        :status="status"
                        class="max-w-xl relative z-10"
                    />
                </div>

                <!-- Sezione Cambio Password -->
                <div
                    class="bg-slate-900 shadow-2xl rounded-[2.5rem] p-8 border border-slate-800/50 backdrop-blur-xl relative overflow-hidden"
                >
                    <div class="absolute inset-x-0 top-0 h-24 bg-gradient-to-b from-purple-500/5 to-transparent pointer-none"></div>
                    <UpdatePasswordForm class="max-w-xl relative z-10" />
                </div>

                <!-- Sezione Eliminazione Account -->
                <div
                    class="bg-slate-900 shadow-2xl rounded-[2.5rem] p-8 border border-rose-500/10 backdrop-blur-xl relative overflow-hidden"
                >
                    <div class="absolute inset-x-0 top-0 h-24 bg-gradient-to-b from-rose-500/5 to-transparent pointer-none"></div>
                    <DeleteUserForm class="max-w-xl relative z-10" />
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
