<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ref, onMounted, onUnmounted } from 'vue';

const props = defineProps({
    initialStats: {
        type: Object,
        required: true,
    },
});

const stats = ref({ ...props.initialStats });

// KPI badge color helpers
const enrolledPct = (w) => Math.round((w.enrolled_count / w.capacity) * 100);

// Real-time WebSocket via Laravel Echo + Reverb
let channel = null;

onMounted(() => {
    if (!window.Echo) return;

    channel = window.Echo.private('admin.stats')
        .listen('.enrollment.changed', (e) => {
            // Aggiorna il workshop nella Top 5 se presente
            const idx = stats.value.top_workshops.findIndex(w => w.id === e.workshopId);
            if (idx !== -1) {
                stats.value.top_workshops[idx].enrolled_count = e.enrolledCount;
                stats.value.top_workshops[idx].waitlisted_count = e.waitlistedCount;
            }
            // Ricarica le statistiche globali tramite API (più semplice che ricalcolare qui)
            refreshStats();
        });
});

onUnmounted(() => {
    if (channel) {
        window.Echo.leave('admin.stats');
    }
});

const refreshStats = async () => {
    try {
        const res = await window.axios.get('/api/admin/stats');
        stats.value = res.data;
    } catch (e) {
        // Fallback silenzioso
    }
};
</script>

<template>
    <Head title="Dashboard Statistiche" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Dashboard Statistiche
                <span class="ml-2 inline-flex items-center gap-1 rounded-full bg-green-100 px-2 py-0.5 text-xs font-medium text-green-700">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                    </span>
                    Live
                </span>
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8 space-y-8">

                <!-- KPI Cards -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    <!-- Totale Workshop -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-indigo-500">
                        <div class="text-3xl font-bold text-indigo-700">{{ stats.total_workshops }}</div>
                        <div class="text-sm text-gray-500 mt-1">Workshop Totali</div>
                    </div>
                    <!-- Iscrizioni -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-green-500">
                        <div class="text-3xl font-bold text-green-700">{{ stats.total_enrolled }}</div>
                        <div class="text-sm text-gray-500 mt-1">Iscrizioni Confermate</div>
                    </div>
                    <!-- In Attesa -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-yellow-500">
                        <div class="text-3xl font-bold text-yellow-700">{{ stats.total_waitlisted }}</div>
                        <div class="text-sm text-gray-500 mt-1">In Lista d'Attesa</div>
                    </div>
                    <!-- Prossimi -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-blue-500">
                        <div class="text-3xl font-bold text-blue-700">{{ stats.upcoming_count }}</div>
                        <div class="text-sm text-gray-500 mt-1">Workshop Futuri</div>
                    </div>
                </div>

                <!-- Workshop Più Popolare -->
                <div v-if="stats.most_popular" class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-lg shadow-md p-6 text-white">
                    <div class="text-xs font-semibold uppercase tracking-widest text-indigo-200 mb-2">🏆 Workshop più popolare</div>
                    <div class="text-2xl font-bold">{{ stats.most_popular.title }}</div>
                    <div class="mt-2 flex items-center gap-4 text-sm text-indigo-100">
                        <span>{{ stats.most_popular.enrolled_count }} iscritti</span>
                        <span>·</span>
                        <span>{{ stats.most_popular.waitlisted_count }} in attesa</span>
                        <span>·</span>
                        <span>{{ stats.most_popular.capacity }} posti totali</span>
                    </div>
                    <!-- Progress bar -->
                    <div class="mt-3 w-full bg-indigo-400/40 rounded-full h-2">
                        <div
                            class="bg-white rounded-full h-2 transition-all duration-500"
                            :style="`width: ${Math.min(enrolledPct(stats.most_popular), 100)}%`"
                        ></div>
                    </div>
                </div>

                <!-- Classifica Top 5 -->
                <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <h3 class="text-base font-semibold text-gray-800">Classifica Workshop per Iscrizioni</h3>
                    </div>
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Workshop</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Iscritti</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">In Attesa</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Riempimento</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr v-for="(workshop, index) in stats.top_workshops" :key="workshop.id">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="inline-flex items-center justify-center w-7 h-7 rounded-full text-xs font-bold"
                                        :class="index === 0 ? 'bg-yellow-100 text-yellow-700' : index === 1 ? 'bg-gray-100 text-gray-700' : 'bg-orange-50 text-orange-600'"
                                    >{{ index + 1 }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ workshop.title }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-green-700 font-semibold">{{ workshop.enrolled_count }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-yellow-600">{{ workshop.waitlisted_count }}</td>
                                <td class="px-6 py-4 whitespace-nowrap w-48">
                                    <div class="flex items-center gap-2">
                                        <div class="flex-1 bg-gray-200 rounded-full h-2">
                                            <div
                                                class="bg-indigo-500 rounded-full h-2 transition-all duration-500"
                                                :style="`width: ${Math.min(enrolledPct(workshop), 100)}%`"
                                            ></div>
                                        </div>
                                        <span class="text-xs text-gray-500">{{ enrolledPct(workshop) }}%</span>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="!stats.top_workshops?.length">
                                <td colspan="5" class="px-6 py-8 text-center text-gray-400">Nessun workshop trovato.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>
