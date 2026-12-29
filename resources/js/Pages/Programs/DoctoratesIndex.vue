<script setup>
import { Head } from '@inertiajs/vue3';
import PublicLayout from '../../Layouts/PublicLayout.vue';
import ProgramsHeroSection from '../../Components/Programs/ProgramsHeroSection.vue';
import ProgramsCatalogSection from '../../Components/Programs/ProgramsCatalogSection.vue';

defineProps({
    admission: { type: Object, required: true },
    hero: { type: Object, required: true },
    programs: { type: Array, required: true },
});
</script>

<template>
    <Head title="Doctorados — Escuela de Posgrado UNA Puno" />

    <PublicLayout>
        <ProgramsHeroSection :hero="hero" :programs="programs" />
        <ProgramsCatalogSection
            base-path="/doctorados"
            level-label="Doctorado"
            :programs="programs"
            :registration-deadline="admission.registration_deadline"
        />
    </PublicLayout>
</template>
