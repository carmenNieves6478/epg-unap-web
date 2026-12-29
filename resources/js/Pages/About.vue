<script setup>
import { Head } from '@inertiajs/vue3';
import PublicLayout from '../Layouts/PublicLayout.vue';
import AboutHeroSection from '../Components/About/AboutHeroSection.vue';
import PresentationSection from '../Components/About/PresentationSection.vue';
import MissionVisionSection from '../Components/About/MissionVisionSection.vue';
import ValuesObjectivesSection from '../Components/About/ValuesObjectivesSection.vue';
import HistoryAgreementsSection from '../Components/About/HistoryAgreementsSection.vue';
import TeamDirectorySection from '../Components/About/TeamDirectorySection.vue';

defineProps({
    hero: { type: Object, required: true },
    presentation: { type: Object, required: true },
    missionVision: { type: Object, required: true },
    authorities: { type: Object, required: true },
    directory: { type: Object, required: true },
    agreements: { type: Object, required: true },
});
</script>

<template>
    <Head title="Nosotros — Escuela de Posgrado UNA Puno" />

    <PublicLayout>
        <AboutHeroSection :hero="hero" />
        <PresentationSection :presentation="presentation" />
        <MissionVisionSection :mission-vision="missionVision" />
        <ValuesObjectivesSection
            :values="missionVision.values"
            :objectives="missionVision.objectives"
        />
        <HistoryAgreementsSection
            :history="missionVision.history"
            :agreements="agreements"
        />
        <TeamDirectorySection
            :authorities="authorities"
            :directory="directory"
        />
    </PublicLayout>
</template>
