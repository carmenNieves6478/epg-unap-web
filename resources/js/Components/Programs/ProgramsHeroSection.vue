<script setup>
import { computed } from 'vue';
import PaperEdge from '../UI/PaperEdge.vue';

const props = defineProps({
    hero: { type: Object, required: true },
    programs: { type: Array, default: () => [] },
});

const numberFormat = new Intl.NumberFormat('es-PE');
const statistics = computed(() => {
    const totals = (props.programs || []).reduce((summary, program) => ({
        programs: summary.programs + 1,
        mentions: summary.mentions + (program.mentions?.length || 0),
        total_vacancies: summary.total_vacancies + Number(program.total_vacancies || 0),
        vacancies_ordinary: summary.vacancies_ordinary + Number(program.vacancies_ordinary || 0),
    }), { programs: 0, mentions: 0, total_vacancies: 0, vacancies_ordinary: 0 });

    return (props.hero.stats || []).map((stat) => ({
        label: stat.label,
        value: stat.value ?? numberFormat.formatToParts(totals[stat.metric] ?? 0).map((part) => part.type === 'group' ? ' ' : part.value).join(''),
    }));
});
</script>

<template>
    <section
        class="programs-hero relative isolate text-white"
        aria-labelledby="programs-hero-title"
    >
        <!-- Capa recortada solo para la foto y el velo, dejando libre PaperEdge -->
        <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
            <img
                :src="hero.image"
                :alt="hero.title"
                class="programs-hero-photo"
            />
            <div class="programs-hero-overlay" />
        </div>

        <!-- Contenido -->
        <div class="programs-hero-inner mx-auto max-w-7xl px-4 sm:px-6">
            <div class="max-w-3xl">
                <p class="font-sans text-xs font-bold tracking-[0.22em] uppercase text-highlight">
                    {{ hero.eyebrow }}
                </p>

                <h1
                    id="programs-hero-title"
                    class="mt-3 font-display text-4xl font-extrabold tracking-tight text-white sm:text-5xl lg:text-[3.35rem]"
                >
                    {{ hero.title }}
                </h1>

                <p class="mt-4 max-w-2xl text-base leading-relaxed text-white/90 sm:text-lg">
                    {{ hero.subtitle }}
                </p>
            </div>

            <!-- Franja sobria de cifras reales 2027 en una sola fila -->
            <dl
                v-if="statistics.length"
                class="mt-8 flex flex-wrap items-center gap-x-10 gap-y-4 border-t border-white/20 pt-5"
            >
                <div
                    v-for="stat in statistics"
                    :key="stat.label"
                    class="flex items-baseline gap-2.5"
                >
                    <dt class="order-2 text-xs font-medium tracking-wide text-white/80 sm:text-sm">
                        {{ stat.label }}
                    </dt>
                    <dd class="order-1 font-display text-2xl font-extrabold tracking-tight text-white sm:text-3xl">
                        {{ stat.value }}
                    </dd>
                </div>
            </dl>
        </div>

        <!-- Borde tipo papel rasgado consistente con Home y Nosotros -->
        <PaperEdge placement="bottom" color="#ffffff" :layer="3" />
    </section>
</template>

<style scoped>
.programs-hero {
    --programs-navbar-fallback: 70px;
    margin-top: calc(var(--site-navbar-height, var(--programs-navbar-fallback)) * -1);
    min-height: clamp(360px, 50svh, 500px);
    display: flex;
    align-items: flex-end;
    padding-top: calc(var(--site-navbar-height, var(--programs-navbar-fallback)) + clamp(36px, 5vh, 64px));
    padding-bottom: clamp(54px, 7vh, 80px);
    background-color: var(--color-primary-dark, #030f21);
}

@media (min-width: 1280px) {
    .programs-hero {
        --programs-navbar-fallback: 118px;
    }
}

.programs-hero-photo {
    position: absolute;
    inset: 0;
    z-index: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center 35%;
    pointer-events: none;
}

.programs-hero-overlay {
    position: absolute;
    inset: 0;
    z-index: 1;
    pointer-events: none;
    background:
        radial-gradient(ellipse at 6% 12%, color-mix(in srgb, var(--color-primary) 82%, transparent), transparent 62%),
        radial-gradient(ellipse at 92% 95%, color-mix(in srgb, var(--color-secondary-dark) 88%, transparent), transparent 64%),
        linear-gradient(
            110deg,
            color-mix(in srgb, var(--color-primary-dark) 90%, transparent) 0%,
            color-mix(in srgb, var(--color-primary) 72%, transparent) 52%,
            rgb(3 15 33 / 64%) 100%
        );
}

.programs-hero-inner {
    position: relative;
    z-index: 2;
    width: 100%;
}
</style>
