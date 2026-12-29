<script setup>
import AnimatedSectionHeading from '../UI/AnimatedSectionHeading.vue';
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
        <!-- Patrones geométricos sobrios de fondo (arcos, zigzag, matriz de puntos y círculo rayado) -->
        <div class="mission-vision-patterns pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
            <!-- Esquina superior izquierda: arcos concéntricos -->
            <svg class="absolute -left-16 -top-16 h-64 w-64 opacity-[0.12]" viewBox="0 0 220 220" fill="none" stroke="currentColor" stroke-width="1.6">
                <circle cx="0" cy="0" r="65" />
                <circle cx="0" cy="0" r="95" />
                <circle cx="0" cy="0" r="125" />
                <circle cx="0" cy="0" r="155" />
                <circle cx="0" cy="0" r="185" />
            </svg>

            <!-- Superior derecha: doble línea zigzag -->
            <svg class="absolute right-10 top-14 hidden h-10 w-28 opacity-[0.16] sm:block lg:right-20" viewBox="0 0 112 36" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 12 14 2 24 12 34 2 44 12 54 2 64 12 74 2 84 12 94 2 104 12" />
                <path d="M4 28 14 18 24 28 34 18 44 28 54 18 64 28 74 18 84 28 94 18 104 28" />
            </svg>

            <!-- Inferior izquierda: matriz sutil de puntos -->
            <svg class="absolute bottom-14 left-8 hidden h-32 w-28 opacity-[0.16] sm:block lg:left-16" viewBox="0 0 100 120" fill="currentColor">
                <circle v-for="idx in 30" :key="idx" :cx="((idx - 1) % 5) * 20 + 10" :cy="Math.floor((idx - 1) / 5) * 20 + 10" r="2.1" />
            </svg>

            <!-- Esquina inferior derecha: círculo con líneas diagonales -->
            <svg class="absolute -bottom-20 -right-12 h-64 w-64 opacity-[0.12]" viewBox="0 0 200 200" fill="none" stroke="currentColor" stroke-width="2.2">
                <defs>
                    <clipPath id="mv-hatch-circle">
                        <circle cx="100" cy="100" r="88" />
                    </clipPath>
                </defs>
                <g clip-path="url(#mv-hatch-circle)">
                    <path v-for="n in 18" :key="n" :d="`M ${-40 + n * 16} 210 L ${160 + n * 16} 10`" />
                </g>
            </svg>
        </div>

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

.mission-vision-patterns {
    color: var(--color-primary);
}
</style>
