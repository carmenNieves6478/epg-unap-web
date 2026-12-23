<script setup>
import { Head } from '@inertiajs/vue3';
import PublicLayout from '../Layouts/PublicLayout.vue';
import WhyChooseUsSection from '../Components/Home/WhyChooseUsSection.vue';
import AcademicOfferSection from '../Components/Home/AcademicOfferSection.vue';
import NewsAndEventsSection from '../Components/Home/NewsAndEventsSection.vue';

defineProps({
    institution: Object,
    whyChooseUs: { type: Object, required: true },
    academicOffer: { type: Object, required: true },
    newsAndEvents: { type: Object, required: true },
});
</script>

<template>
    <Head title="Inicio" />
    <PublicLayout>
        <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6">
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-10 text-center">
                <p class="text-xs font-bold uppercase tracking-widest text-epg-primary">
                    {{ institution.university }}
                </p>
                <h1 class="mt-2 text-3xl font-bold text-slate-900 sm:text-4xl">
                    {{ institution.name }}
                </h1>
                <p class="mx-auto mt-3 max-w-2xl text-sm text-slate-600">
                    Estructura base lista con Laravel, Inertia, Vue 3 y Layout compartido.
                </p>
            </div>
        </section>
        <WhyChooseUsSection :content="whyChooseUs" />
        <AcademicOfferSection :content="academicOffer" />
        <NewsAndEventsSection :content="newsAndEvents" />
    </PublicLayout>
</template>
