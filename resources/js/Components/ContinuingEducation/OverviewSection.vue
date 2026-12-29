<script setup>
import AcademicOfferCard from '../UI/AcademicOfferCard.vue';
import AnimatedSectionHeading from '../UI/AnimatedSectionHeading.vue';
import ViewportReveal from '../UI/ViewportReveal.vue';
import AudienceIllustration from './AudienceIllustration.vue';

defineProps({
    overview: { type: Object, required: true },
});
</script>

<template>
    <section
        id="propuesta-formativa"
        class="scroll-mt-24 bg-white py-16 lg:py-24"
        aria-labelledby="pec-overview-title"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <!-- Encabezado -->
            <ViewportReveal class="max-w-3xl">
                <p class="text-xs font-bold tracking-[0.18em] uppercase text-muted-text">
                    {{ overview.eyebrow }}
                </p>
                <AnimatedSectionHeading
                    id="pec-overview-title"
                    :title="overview.title"
                    underline-color="#0D9488"
                    class="mt-2 font-display text-3xl font-extrabold tracking-tight text-main sm:text-4xl"
                />
                <p class="mt-4 text-justify text-base leading-relaxed text-slate-600">
                    {{ overview.description }}
                </p>
            </ViewportReveal>

            <!-- 3 Pilares del PEC reutilizando AcademicOfferCard -->
            <ul class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-3">
                <ViewportReveal
                    v-for="(pillar, index) in overview.pillars"
                    :key="pillar.id"
                    as="li"
                    :delay="index * 110"
                    class="flex min-w-0"
                >
                    <AcademicOfferCard
                        :offer="pillar"
                        class="pec-pillar-card w-full"
                    />
                </ViewportReveal>
            </ul>

            <!-- ¿A quiénes está dirigido el PEC? con ilustraciones lineales duotono -->
            <div class="mt-20 border-t border-slate-200 pt-14">
                <ViewportReveal class="max-w-2xl">
                    <p class="text-xs font-bold tracking-[0.18em] uppercase text-muted-text">
                        Comunidad participante
                    </p>
                    <AnimatedSectionHeading
                        id="pec-audience-title"
                        :title="overview.audience_title"
                        underline-color="#FFC000"
                        class="mt-2 font-display text-2xl font-extrabold tracking-tight text-main sm:text-3xl"
                    />
                </ViewportReveal>

                <ul class="mt-10 grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4">
                    <ViewportReveal
                        v-for="(item, index) in overview.audience"
                        :key="item.id"
                        as="li"
                        :delay="index * 90"
                        class="flex flex-col items-center text-center"
                    >
                        <AudienceIllustration
                            :kind="item.id"
                            class="h-28 w-auto"
                        />
                        <h3 class="mt-4 font-display text-base font-bold text-main">
                            {{ item.title }}
                        </h3>
                        <p class="mt-1.5 max-w-[26ch] text-sm leading-relaxed text-secondary-text">
                            {{ item.description }}
                        </p>
                    </ViewportReveal>
                </ul>
            </div>
        </div>
    </section>
</template>

<style scoped>
.pec-pillar-card :deep(h3) {
    font-size: clamp(21px, 1.8vw, 25px);
    line-height: 1.25;
}
</style>
