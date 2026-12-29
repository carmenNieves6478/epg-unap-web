<script setup>
import AcademicOfferCard from '../UI/AcademicOfferCard.vue';
import AnimatedSectionHeading from '../UI/AnimatedSectionHeading.vue';
import ViewportReveal from '../UI/ViewportReveal.vue';

defineProps({
    content: { type: Object, required: true },
});
</script>

<template>
    <section id="oferta-academica" class="bg-page py-16 sm:py-20 lg:py-24" aria-labelledby="academic-offer-title">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <header class="max-w-3xl text-left">
                <p class="mb-4 text-sm font-semibold tracking-wide text-muted-text">{{ content.eyebrow }}</p>
                <AnimatedSectionHeading
                    id="academic-offer-title"
                    :title="content.title"
                    underline-color="#0D9488"
                    class="text-3xl leading-tight font-extrabold text-main sm:text-4xl"
                />
                <p class="mt-5 text-base leading-7 text-secondary-text">{{ content.description }}</p>
            </header>

            <ul class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <ViewportReveal v-for="(category, index) in content.categories" :key="category.id" as="li" :delay="index * 140" class="flex min-w-0">
                    <AcademicOfferCard :offer="category" class="w-full" />
                </ViewportReveal>
            </ul>
        </div>
    </section>
</template>
