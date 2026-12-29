<script setup>
import AnimatedSectionHeading from '../UI/AnimatedSectionHeading.vue';
import GeometricBackgroundPatterns from '../UI/GeometricBackgroundPatterns.vue';
import PaperEdge from '../UI/PaperEdge.vue';
import ViewportReveal from '../UI/ViewportReveal.vue';
import MissionVisionIllustration from './MissionVisionIllustration.vue';

defineProps({
    missionVision: { type: Object, required: true },
});
</script>

<template>
    <section
        id="mision-vision"
        class="mission-vision-section relative scroll-mt-24 py-24 sm:py-28 lg:py-32"
        aria-label="Nuestra Misión y Nuestra Visión"
    >
        <!-- Borde de papel rasgado en ambos extremos -->
        <PaperEdge placement="top" color="#ffffff" :layer="3" />
        <PaperEdge placement="bottom" color="#ffffff" :layer="3" />
        <GeometricBackgroundPatterns />

        <div class="relative z-10 mx-auto max-w-6xl px-4 sm:px-6">
            <div class="space-y-16 lg:space-y-24">
                <!-- Fila 1: Nuestra Misión (Texto izquierda / Ilustración derecha) -->
                <div class="grid items-center gap-10 lg:grid-cols-12 lg:gap-14">
                    <ViewportReveal class="lg:col-span-7" :delay="40">
                        <p class="text-xs font-bold tracking-[0.2em] uppercase text-muted-text">
                            Propósito institucional
                        </p>
                        <AnimatedSectionHeading
                            id="about-mission-title"
                            title="Nuestra Misión"
                            underline-color="#0D9488"
                            class="mt-2 font-display text-3xl font-extrabold tracking-tight text-main sm:text-4xl"
                        />
                        <p class="mt-6 text-justify text-base leading-[1.85] text-slate-700 sm:text-[17px]">
                            {{ missionVision.mission.statement }}
                        </p>
                    </ViewportReveal>

                    <ViewportReveal class="flex justify-center lg:col-span-5 lg:justify-end" :delay="110">
                        <MissionVisionIllustration
                            kind="mission"
                            class="h-auto w-full max-w-[300px] sm:max-w-[330px]"
                        />
                    </ViewportReveal>
                </div>

                <!-- Fila 2: Nuestra Visión (Ilustración izquierda / Texto derecha) -->
                <div class="grid items-center gap-10 lg:grid-cols-12 lg:gap-14">
                    <ViewportReveal class="order-2 flex justify-center lg:order-1 lg:col-span-5 lg:justify-start" :delay="110">
                        <MissionVisionIllustration
                            kind="vision"
                            class="h-auto w-full max-w-[300px] sm:max-w-[330px]"
                        />
                    </ViewportReveal>

                    <ViewportReveal class="order-1 lg:order-2 lg:col-span-7" :delay="40">
                        <p class="text-xs font-bold tracking-[0.2em] uppercase text-muted-text">
                            Horizonte 2030
                        </p>
                        <AnimatedSectionHeading
                            id="about-vision-title"
                            title="Nuestra Visión"
                            underline-color="#2563EB"
                            class="mt-2 font-display text-3xl font-extrabold tracking-tight text-main sm:text-4xl"
                        />
                        <p class="mt-6 text-justify text-base leading-[1.85] text-slate-700 sm:text-[17px]">
                            {{ missionVision.vision.statement }}
                        </p>
                    </ViewportReveal>
                </div>
            </div>
        </div>
    </section>
</template>

<style scoped>
.mission-vision-section {
    background-color: var(--color-primary-soft);
    transition: background-color 0.25s ease;
}
</style>
