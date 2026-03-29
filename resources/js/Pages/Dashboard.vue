<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';

defineProps({
    workshops: {
        type: Array,
        required: true,
    },
});

const enroll = (workshopId) => {
    router.post(route('enrollments.store', workshopId), {}, { preserveScroll: true });
};

const unenroll = (workshopId) => {
    router.delete(route('enrollments.destroy', workshopId), { preserveScroll: true });
};
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-2xl font-bold tracking-tight text-white">
                    Workshop Disponibili
                </h2>
                <div class="text-sm text-slate-400 bg-slate-800/50 px-4 py-1.5 rounded-full border border-slate-700/50 backdrop-blur-sm">
                    {{ workshops.length }} sessioni attive
                </div>
            </div>
        </template>

        <div class="py-12 relative">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

                <!-- Alert Messaggi Stile Gloss -->
                <Transition
                    enter-active-class="transform transition ease-out duration-300"
                    enter-from-class="opacity-0 translate-y-[-10px]"
                    enter-to-class="opacity-100 translate-y-0"
                    leave-active-class="transition ease-in duration-200"
                    leave-from-class="opacity-100"
                    leave-to-class="opacity-0"
                >
                    <div v-if="$page.props.flash.success" class="mb-8 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 p-4 backdrop-blur-md">
                        <div class="flex items-center gap-3">
                            <div class="flex-shrink-0 w-8 h-8 rounded-full bg-emerald-500/20 flex items-center justify-center">
                                <svg class="h-5 w-5 text-emerald-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <p class="text-sm font-medium text-emerald-300">{{ $page.props.flash.success }}</p>
                        </div>
                    </div>
                </Transition>

                <Transition
                    enter-active-class="transform transition ease-out duration-300"
                    enter-from-class="opacity-0 translate-y-[-10px]"
                    enter-to-class="opacity-100 translate-y-0"
                >
                    <div v-if="$page.props.flash.error" class="mb-8 rounded-2xl bg-rose-500/10 border border-rose-500/20 p-4 backdrop-blur-md">
                        <div class="flex items-center gap-3">
                            <div class="flex-shrink-0 w-8 h-8 rounded-full bg-rose-500/20 flex items-center justify-center">
                                <svg class="h-5 w-5 text-rose-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <p class="text-sm font-medium text-rose-300">{{ $page.props.flash.error }}</p>
                        </div>
                    </div>
                </Transition>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div
                        v-for="workshop in workshops"
                        :key="workshop.id"
                        class="group relative flex flex-col overflow-hidden rounded-[2.5rem] bg-slate-900 shadow-2xl transition-all duration-300 hover:-translate-y-2 hover:shadow-indigo-500/10 border border-slate-800/50"
                    >
                        <!-- Card Background Shine -->
                        <div class="absolute inset-x-0 top-0 h-24 bg-gradient-to-b from-indigo-500/5 to-transparent pointer-none"></div>

                        <div class="flex-1 p-8">
                            <div class="flex items-start justify-between mb-6">
                                <div class="w-12 h-12 rounded-2xl bg-indigo-500/10 flex items-center justify-center text-indigo-400 shadow-inner group-hover:scale-110 transition-transform">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                </div>
                                <span v-if="workshop.enrolled_count >= workshop.capacity" class="px-3 py-1 rounded-full bg-rose-500/10 border border-rose-500/20 text-rose-400 text-[10px] font-bold uppercase tracking-wider">
                                    Esaurito
                                </span>
                                <span v-else class="px-3 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-[10px] font-bold uppercase tracking-wider">
                                    Disponibile
                                </span>
                            </div>

                            <h3 class="text-xl font-bold text-white mb-3 group-hover:text-indigo-400 transition-colors">{{ workshop.title }}</h3>
                            <p class="text-slate-400 text-sm leading-relaxed mb-6 line-clamp-3">{{ workshop.description }}</p>
                            
                            <div class="space-y-3">
                                <div class="flex items-center text-xs font-medium text-slate-300 bg-slate-800/60 p-2.5 rounded-xl border border-slate-700/50">
                                    <svg class="w-4 h-4 mr-2.5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    {{ workshop.scheduled_at }}
                                </div>

                                <div class="flex items-center text-xs font-medium text-slate-300 bg-slate-800/60 p-2.5 rounded-xl border border-slate-700/50">
                                    <svg class="w-4 h-4 mr-2.5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                    <div class="flex flex-1 justify-between items-center">
                                        <span>Posti occupati</span>
                                        <span class="text-indigo-300 font-bold">{{ workshop.enrolled_count }} / {{ workshop.capacity }}</span>
                                    </div>
                                </div>
                                <div v-if="workshop.waitlisted_count" class="flex items-center text-xs font-bold text-orange-400 bg-orange-400/5 px-3 py-2 rounded-xl border border-orange-400/10">
                                   <svg class="w-3.5 h-3.5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                   {{ workshop.waitlisted_count }} studenti in lista d'attesa
                                </div>
                            </div>
                        </div>

                        <div class="p-6 pt-0">
                            <!-- Già iscritto o In lista -->
                            <button
                                v-if="workshop.user_status"
                                @click="unenroll(workshop.id)"
                                :class="workshop.user_status === 'enrolled' ? 'bg-rose-600/10 text-rose-400 border-rose-500/20 hover:bg-rose-500 hover:text-white' : 'bg-orange-600/10 text-orange-400 border-orange-500/20 hover:bg-orange-500 hover:text-white'"
                                class="w-full justify-center inline-flex items-center px-6 py-3.5 border rounded-[1.25rem] font-bold text-sm tracking-wide transition-all duration-200 active:scale-95"
                            >
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                {{ workshop.user_status === 'enrolled' ? 'Annulla Iscrizione' : 'Lascia Lista Attesa' }}
                            </button>

                            <!-- Iscrizione (posti disponibili) -->
                            <button
                                v-else-if="workshop.enrolled_count < workshop.capacity"
                                @click="enroll(workshop.id)"
                                class="w-full justify-center inline-flex items-center px-6 py-4 bg-indigo-600 border border-transparent rounded-[1.25rem] font-bold text-sm text-white shadow-lg shadow-indigo-600/30 hover:bg-indigo-500 hover:shadow-indigo-500/40 transition-all duration-200 active:scale-95 group"
                            >
                                Iscriviti Ora
                                <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </button>

                            <!-- Attesa -->
                            <button
                                v-else
                                @click="enroll(workshop.id)"
                                class="w-full justify-center inline-flex items-center px-6 py-3.5 bg-slate-800 border border-slate-700 rounded-[1.25rem] font-bold text-sm text-slate-300 hover:bg-slate-700 hover:text-white transition-all duration-200 active:scale-95"
                            >
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                Entra in Lista d'Attesa
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Empty State -->
                <div v-if="workshops.length === 0" class="text-center py-24 flex flex-col items-center gap-6 animate-pulse">
                    <div class="w-20 h-20 rounded-full bg-slate-800 flex items-center justify-center text-slate-600 border border-slate-700">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                    </div>
                    <div class="space-y-2">
                        <h3 class="text-xl font-bold text-slate-400">Nessun workshop disponibile</h3>
                        <p class="text-slate-500 text-sm">Resta sintonizzato per le prossime sessioni formative!</p>
                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>
