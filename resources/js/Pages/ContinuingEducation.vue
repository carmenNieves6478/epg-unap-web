<script setup>
import { Head } from '@inertiajs/vue3';
import PublicLayout from '../Layouts/PublicLayout.vue';
import ProgramsHeroSection from '../Components/Programs/ProgramsHeroSection.vue';
import OverviewSection from '../Components/ContinuingEducation/OverviewSection.vue';
import PlatformAccessSection from '../Components/ContinuingEducation/PlatformAccessSection.vue';
import InvestmentAndPaymentSection from '../Components/ContinuingEducation/InvestmentAndPaymentSection.vue';

defineProps({
    hero: { type: Object, required: true },
    overview: { type: Object, required: true },
    platform: { type: Object, required: true },
    investment: { type: Object, required: true },
    contact: { type: Object, required: true },
});
</script>

<template>
    <Head title="Educación Continua — Escuela de Posgrado UNA Puno" />

    <PublicLayout>
        <ProgramsHeroSection :hero="hero" />
        <OverviewSection :overview="overview" />
        <PlatformAccessSection :platform="platform" />
        <InvestmentAndPaymentSection
            :investment="investment"
            :contact="contact"
        />
    </PublicLayout>
</template>
