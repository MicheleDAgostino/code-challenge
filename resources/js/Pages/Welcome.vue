<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    canLogin: {
        type: Boolean,
    },
    canRegister: {
        type: Boolean,
    },
});
</script>

<template>
    <Head title="Benvenuto" />
    <div class="min-h-screen bg-slate-950 text-slate-100 selection:bg-indigo-500 selection:text-white font-sans overflow-x-hidden">
        <!-- Background Effects -->
        <div class="fixed inset-0 z-0 pointer-events-none overflow-hidden">
            <div class="absolute -top-24 -left-20 w-[500px] h-[500px] bg-indigo-600/20 blur-[120px] rounded-full"></div>
            <div class="absolute top-1/2 -right-20 w-[600px] h-[600px] bg-purple-600/15 blur-[150px] rounded-full"></div>
            <div class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-20 mix-blend-overlay"></div>
        </div>

        <div class="relative z-10 flex flex-col min-h-screen">
            <!-- Navigation -->
            <nav class="w-full max-w-7xl mx-auto px-6 lg:px-8 py-8 flex justify-between items-center bg-transparent">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-600/40">
                        <svg class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" />
                        </svg>
                    </div>
                </div>

                <div v-if="canLogin" class="flex items-center gap-4">
                    <Link
                        v-if="$page.props.auth.user"
                        :href="route('dashboard')"
                        class="px-5 py-2.5 rounded-full bg-white/10 hover:bg-white/20 border border-white/10 backdrop-blur-md transition-all font-medium text-sm text-white"
                    >
                        Dashboard
                    </Link>

                    <template v-else>
                        <Link
                            :href="route('login')"
                            class="px-5 py-2.5 rounded-full text-slate-300 hover:text-white transition-all font-medium text-sm"
                        >
                            Accedi
                        </Link>

                        <Link
                            v-if="canRegister"
                            :href="route('register')"
                            class="px-6 py-2.5 rounded-full bg-indigo-600 hover:bg-indigo-500 shadow-lg shadow-indigo-600/30 transition-all font-semibold text-sm transform hover:-translate-y-0.5 active:translate-y-0 text-white"
                        >
                            Registrati
                        </Link>
                    </template>
                </div>
            </nav>

            <!-- Hero Section Simplified -->
            <main class="flex-grow flex flex-col items-center justify-center px-6 lg:px-8 text-center">
                <div class="max-w-4xl space-y-12">
                    <!-- Title -->
                    <h1 class="text-6xl lg:text-8xl font-black tracking-tighter leading-none text-white">
                        <span class="bg-clip-text text-transparent bg-gradient-to-br from-indigo-400 via-purple-400 to-indigo-600">
                            CODE CHALLENGE
                        </span>
                    </h1>

                    <!-- CTA Group -->
                    <div v-if="!$page.props.auth.user" class="flex flex-col sm:flex-row items-center justify-center gap-5 pt-8">
                        <Link
                            v-if="canRegister"
                            :href="route('register')"
                            class="w-full sm:w-auto px-10 py-5 rounded-2xl bg-indigo-600 hover:bg-indigo-500 shadow-xl shadow-indigo-600/40 transition-all font-bold text-xl text-white transform hover:-translate-y-1"
                        >
                            Inizia Ora
                        </Link>
                        <Link
                            :href="route('login')"
                            class="w-full sm:w-auto px-10 py-5 rounded-2xl bg-white/5 hover:bg-white/10 border border-white/10 backdrop-blur-xl transition-all font-bold text-xl text-white"
                        >
                            Accedi
                        </Link>
                    </div>
                    <div v-else class="pt-8">
                        <Link
                            :href="route('dashboard')"
                            class="px-10 py-5 rounded-2xl bg-indigo-600 hover:bg-indigo-500 shadow-xl shadow-indigo-600/40 transition-all font-bold text-xl text-white"
                        >
                            Vai alla Dashboard
                        </Link>
                    </div>
                </div>
            </main>

            <!-- Footer -->
            <footer class="w-full py-10 text-center border-t border-white/5">
                <p class="text-slate-600 text-sm font-medium">
                    &copy; 2026 Code Challenge
                </p>
            </footer>
        </div>
    </div>
</template>
