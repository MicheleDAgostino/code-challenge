<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';

defineProps({
    workshops: {
        type: Array,
        required: true,
    },
});

const destroy = (id) => {
    if (confirm('Sei sicuro di voler eliminare questo workshop? Tutte le iscrizioni verranno rimosse.')) {
        router.delete(route('admin.workshops.destroy', id), { preserveScroll: true });
    }
};
</script>

<template>
    <Head title="Gestione Workshop" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Gestione Workshop
                </h2>
                <Link
                    :href="route('admin.workshops.create')"
                    class="inline-flex items-center rounded-md border border-transparent bg-gray-800 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white transition duration-150 ease-in-out hover:bg-gray-700 focus:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 active:bg-gray-900"
                >
                    Crea Nuovo
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                
                <div v-if="$page.props.flash.success" class="mb-4 rounded-md bg-green-50 p-4 shadow-sm relative">
                    <p class="text-sm font-medium text-green-800">{{ $page.props.flash.success }}</p>
                </div>

                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Titolo</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Inizio</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fine</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Iscritti</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Azioni</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr v-for="workshop in workshops" :key="workshop.id">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ workshop.title }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-500">{{ new Date(workshop.scheduled_at).toLocaleString('it-IT') }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-500">{{ new Date(workshop.ends_at).toLocaleString('it-IT') }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ workshop.enrolled_count }} / {{ workshop.capacity }} <span v-if="workshop.waitlisted_count" class="text-xs text-orange-500 ml-1">(+{{ workshop.waitlisted_count }} in attesa)</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-3 flex justify-start">
                                    <Link :href="route('admin.workshops.edit', workshop.id)" class="text-indigo-600 hover:text-indigo-900">Modifica</Link>
                                    <button @click="destroy(workshop.id)" class="text-red-600 hover:text-red-900">Elimina</button>
                                </td>
                            </tr>
                            <tr v-if="workshops.length === 0">
                                <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">Nessun workshop trovato.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
