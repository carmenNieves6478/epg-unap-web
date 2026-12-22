<script setup>
import { Head } from '@inertiajs/vue3';

defineProps({
    institucion: String,
});
</script>

<template>
    <Head title="Inicio" />
    <main class="min-h-screen flex items-center justify-center bg-slate-50 p-6">
        <div class="max-w-lg rounded-2xl bg-white p-8 shadow-sm border border-slate-200 text-center">
            <h1 class="text-2xl font-bold text-slate-900">{{ institucion }}</h1>
            <p class="mt-2 text-sm text-slate-600">
                Laravel 12 + Inertia + Vue 3 + Tailwind CSS funcionando.
            </p>
        </div>
    </main>
</template>