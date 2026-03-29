<script setup>
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div
        class="flex min-h-screen flex-col items-center justify-center pt-6 sm:pt-0 bg-slate-950 text-slate-100 relative overflow-hidden"
    >
        <!-- Decorative Background Glows -->
        <div class="absolute top-[-10%] left-[-10%] w-96 h-96 bg-indigo-600/30 blur-[120px] rounded-full pointer-events-none"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-96 h-96 bg-purple-600/30 blur-[120px] rounded-full pointer-events-none"></div>

        <div class="z-10 relative mb-8">
            <Link href="/">
                <ApplicationLogo class="h-24 w-24 fill-current text-indigo-400 drop-shadow-[0_0_15px_rgba(99,102,241,0.5)] transition-transform duration-300 hover:scale-105" />
            </Link>
        </div>

        <div
            class="z-10 w-full overflow-hidden px-8 py-10 shadow-2xl sm:max-w-md sm:rounded-2xl backdrop-blur-xl bg-white/5 border border-white/10"
        >
            <slot />
        </div>
    </div>
</template>
