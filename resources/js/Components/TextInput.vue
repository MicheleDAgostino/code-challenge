<script setup>
import { onMounted, ref } from 'vue';

const model = defineModel({
    type: String,
    required: true,
});

const input = ref(null);

onMounted(() => {
    if (input.value.hasAttribute('autofocus')) {
        input.value.focus();
    }
});

defineExpose({ focus: () => input.value.focus() });
</script>

<template>
    <input
        class="rounded-lg bg-slate-900/50 border-slate-700 text-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 placeholder-slate-400 backdrop-blur-sm transition-colors duration-200"
        v-model="model"
        ref="input"
    />
</template>
