<script setup>
import { Head } from '@inertiajs/vue3';
import PublicLayout from '../Layouts/PublicLayout.vue';
import HeroSection from '../Components/Home/HeroSection.vue';
import WhyChooseUsSection from '../Components/Home/WhyChooseUsSection.vue';
import AcademicOfferSection from '../Components/Home/AcademicOfferSection.vue';
import NewsAndEventsSection from '../Components/Home/NewsAndEventsSection.vue';
import TestimonialsSection from '../Components/Home/TestimonialsSection.vue';

defineProps({
    institution: {
        type: Object,
        required: true,
    },
    whyChooseUs: {
        type: Object,
        required: true,
    },
    academicOffer: {
        type: Object,
        required: true,
    },
    newsAndEvents: {
        type: Object,
        required: true,
    },
    testimonials: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <Head :title="`Inicio · ${institution.name}`" />
    <PublicLayout>
        <HeroSection />
        <WhyChooseUsSection :content="whyChooseUs" />
        <AcademicOfferSection :content="academicOffer" />
        <NewsAndEventsSection :content="newsAndEvents" />
        <TestimonialsSection :content="testimonials" />
    </PublicLayout>
</template>
