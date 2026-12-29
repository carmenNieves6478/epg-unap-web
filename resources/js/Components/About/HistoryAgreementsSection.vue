<script setup>
import { computed, ref } from 'vue';
import AcademicOfferCard from '../UI/AcademicOfferCard.vue';
import AnimatedSectionHeading from '../UI/AnimatedSectionHeading.vue';
import GeometricBackgroundPatterns from '../UI/GeometricBackgroundPatterns.vue';
import ViewportReveal from '../UI/ViewportReveal.vue';

const props = defineProps({
    history: { type: Array, required: true },
    agreements: { type: Object, required: true },
});

const activeAgreementTab = ref('international'); // 'international' | 'national' | 'networks'

const featuredAgreementOffer = computed(() => ({
    id: 'convenio-miagua',
    label: props.agreements.featured.badge,
    title: props.agreements.featured.title,
    description: props.agreements.featured.description,
    image: '/images/convenio.jpg',
    image_position: 'center',
    tone: 'agreement',
    href: null,
}));
</script>

<template>
    <section
        id="sobre-epg"
        class="scroll-mt-24"
        aria-labelledby="about-epg-title"
    >
        <!-- Bloque 1: Sobre la Escuela de Posgrado + Evolución Histórica con imagen de fondo parallax -->
        <div class="epg-history-parallax relative isolate py-20 text-white lg:py-28">
            <div class="epg-history-overlay" aria-hidden="true" />

            <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6">
                <ViewportReveal class="max-w-3xl">
                    <p class="text-xs font-bold tracking-[0.18em] uppercase text-white/80">
                        Trayectoria y proyección
                    </p>
                    <AnimatedSectionHeading
                        id="about-epg-title"
                        title="Sobre la Escuela de Posgrado"
                        underline-color="#DC2626"
                        class="mt-2 font-display text-3xl font-extrabold tracking-tight text-white sm:text-4xl"
                    />
                    <p class="mt-4 text-base leading-relaxed text-white/90">
                        Conoce nuestra evolución histórica desde 1982 y la red de convenios nacionales e internacionales que respaldan la formación posgradual.
                    </p>
                </ViewportReveal>

                <ViewportReveal class="mt-10" :delay="60">
                    <h3 class="text-xs font-bold tracking-[0.18em] uppercase text-white/80">
                        Evolución Histórica
                    </h3>
                    <div class="mt-6 grid gap-6 md:grid-cols-5">
                        <div
                            v-for="milestone in history"
                            :key="milestone.year"
                            class="history-card-group flex flex-col pr-1.5 pb-1.5"
                        >
                            <!-- Pestaña de año por encima del card (verde en tema azul / amarillo en tema granate) -->
                            <span
                                class="history-year-tab ml-4 inline-flex w-fit items-center rounded-t-md px-3.5 py-1.5 font-display text-xs font-extrabold tracking-wide shadow-xs"
                            >
                                {{ milestone.year }}
                            </span>
                            <div class="relative flex flex-1">
                                <!-- Recuadrito desplazado por detrás (como el card del Director) -->
                                <div class="history-card-backdrop" aria-hidden="true" />
                                <article
                                    class="relative z-10 flex flex-1 flex-col rounded-md border border-white/20 bg-white/95 p-5 text-slate-900 shadow-lg backdrop-blur-xs transition hover:bg-white"
                                >
                                    <h4 class="font-display text-base font-bold text-slate-900">
                                        {{ milestone.title }}
                                    </h4>
                                    <p class="mt-2 text-justify text-sm leading-relaxed text-slate-600">
                                        {{ milestone.description }}
                                    </p>
                                </article>
                            </div>
                        </div>
                    </div>
                </ViewportReveal>
            </div>
        </div>

        <!-- Bloque 2: Convenios y Cooperación (sobre superficie clara con patrones geométricos sobrios) -->
        <div
            id="convenios"
            class="relative scroll-mt-24 border-b border-slate-200/80 bg-slate-50 py-16 lg:py-24"
        >
            <GeometricBackgroundPatterns />

            <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6">
                <ViewportReveal :delay="80">
                    <p class="text-xs font-bold tracking-[0.18em] uppercase text-muted-text">
                        Alianzas estratégicas
                    </p>
                    <h3 class="mt-2 font-display text-2xl font-extrabold tracking-tight text-primary sm:text-3xl">
                        {{ agreements.title }}
                    </h3>
                    <p class="mt-2 max-w-3xl text-sm leading-relaxed text-slate-600 sm:text-base">
                        {{ agreements.subtitle }}
                    </p>

                    <!-- Card destacado delgado a la izquierda (cifras arriba) | Pestañas y convenios a la derecha -->
                    <div class="mt-8 grid items-start gap-8 lg:grid-cols-12">
                        <!-- Izquierda: Cifras arriba + Card MiAgua (detalle en hover) -->
                        <div class="lg:sticky lg:top-24 lg:col-span-5">
                            <!-- Cifras compactas arriba del card (sin taparlo) -->
                            <div class="mb-3 grid grid-cols-3 divide-x divide-slate-200 rounded-md border border-slate-200 bg-white px-2 py-2.5 text-center shadow-sm">
                                <div
                                    v-for="stat in agreements.stats"
                                    :key="stat.label"
                                    class="px-1.5"
                                >
                                    <p class="font-display text-lg font-extrabold leading-none text-primary sm:text-xl">
                                        {{ stat.value }}
                                    </p>
                                    <p class="mt-1 text-[10.5px] font-medium leading-tight text-slate-600">
                                        {{ stat.label }}
                                    </p>
                                </div>
                            </div>

                            <AcademicOfferCard
                                :offer="featuredAgreementOffer"
                                reveal-on-hover
                                class="featured-agreement-card w-full"
                            />
                        </div>

                        <!-- Derecha (mismo nivel): Pestañas tipo carpeta por encima del panel de convenios -->
                        <div class="lg:col-span-7">
                            <div
                                role="tablist"
                                aria-label="Tipos de convenios"
                                class="ml-3 flex flex-wrap items-end gap-1.5"
                            >
                                <button
                                    type="button"
                                    role="tab"
                                    :aria-selected="activeAgreementTab === 'international'"
                                    class="rounded-t-md px-4 py-2 font-display text-xs font-bold tracking-wide transition sm:text-sm"
                                    :class="
                                        activeAgreementTab === 'international'
                                            ? 'agreement-folder-tab--active shadow-xs'
                                            : 'border border-b-0 border-slate-200 bg-slate-200/70 text-slate-700 hover:bg-slate-200 hover:text-primary'
                                    "
                                    @click="activeAgreementTab = 'international'"
                                >
                                    Internacionales ({{ agreements.international.length }})
                                </button>
                                <button
                                    type="button"
                                    role="tab"
                                    :aria-selected="activeAgreementTab === 'national'"
                                    class="rounded-t-md px-4 py-2 font-display text-xs font-bold tracking-wide transition sm:text-sm"
                                    :class="
                                        activeAgreementTab === 'national'
                                            ? 'agreement-folder-tab--active shadow-xs'
                                            : 'border border-b-0 border-slate-200 bg-slate-200/70 text-slate-700 hover:bg-slate-200 hover:text-primary'
                                    "
                                    @click="activeAgreementTab = 'national'"
                                >
                                    Nacionales ({{ agreements.national.length }})
                                </button>
                                <button
                                    type="button"
                                    role="tab"
                                    :aria-selected="activeAgreementTab === 'networks'"
                                    class="rounded-t-md px-4 py-2 font-display text-xs font-bold tracking-wide transition sm:text-sm"
                                    :class="
                                        activeAgreementTab === 'networks'
                                            ? 'agreement-folder-tab--active shadow-xs'
                                            : 'border border-b-0 border-slate-200 bg-slate-200/70 text-slate-700 hover:bg-slate-200 hover:text-primary'
                                    "
                                    @click="activeAgreementTab = 'networks'"
                                >
                                    Redes y Beneficios
                                </button>
                            </div>

                            <!-- Panel contenedor blanco tipo carpeta debajo de las pestañas -->
                            <div class="rounded-md border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                                <div
                                    v-if="activeAgreementTab === 'international'"
                                    class="grid gap-3.5 sm:grid-cols-2"
                                >
                                    <article
                                        v-for="item in agreements.international"
                                        :key="item.country"
                                        class="rounded-md border border-slate-200/90 bg-slate-50/50 p-4 transition hover:border-primary/35 hover:bg-white hover:shadow-xs"
                                    >
                                        <h4 class="font-display text-sm font-bold text-primary sm:text-base">
                                            {{ item.country }}
                                        </h4>
                                        <p class="mt-1.5 text-xs leading-relaxed text-slate-600 sm:text-sm">
                                            {{ item.institutions }}
                                        </p>
                                    </article>
                                </div>

                                <div
                                    v-else-if="activeAgreementTab === 'national'"
                                    class="grid gap-3.5 sm:grid-cols-2"
                                >
                                    <article
                                        v-for="item in agreements.national"
                                        :key="item.name"
                                        class="rounded-md border border-slate-200/90 bg-slate-50/50 p-4 transition hover:border-primary/35 hover:bg-white hover:shadow-xs"
                                    >
                                        <h4 class="font-display text-sm font-bold text-slate-900 sm:text-base">
                                            {{ item.name }}
                                        </h4>
                                        <p class="mt-1.5 text-xs leading-relaxed text-slate-600 sm:text-sm">
                                            {{ item.description }}
                                        </p>
                                    </article>
                                </div>

                                <div
                                    v-else
                                    class="grid gap-5 sm:grid-cols-2"
                                >
                                    <div class="space-y-3">
                                        <h4 class="text-xs font-bold tracking-[0.16em] uppercase text-muted-text">
                                            Redes de Cooperación
                                        </h4>
                                        <div
                                            v-for="net in agreements.networks"
                                            :key="net.name"
                                            class="rounded-md border border-slate-200/90 bg-slate-50/50 p-4"
                                        >
                                            <p class="font-display text-sm font-bold text-slate-900">
                                                {{ net.name }}
                                            </p>
                                            <p class="mt-1 text-xs leading-relaxed text-slate-600 sm:text-sm">
                                                {{ net.description }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="space-y-3">
                                        <h4 class="text-xs font-bold tracking-[0.16em] uppercase text-muted-text">
                                            Beneficios para la Comunidad
                                        </h4>
                                        <div
                                            v-for="ben in agreements.benefits"
                                            :key="ben.title"
                                            class="rounded-md border border-slate-200/90 bg-slate-50/50 p-4"
                                        >
                                            <p class="font-display text-sm font-bold text-slate-900">
                                                {{ ben.title }}
                                            </p>
                                            <p class="mt-1 text-xs leading-relaxed text-slate-600 sm:text-sm">
                                                {{ ben.description }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </ViewportReveal>
            </div>
        </div>
    </section>
</template>

<style scoped>
.epg-history-parallax {
    background-color: var(--color-primary-dark);
    background-image: url('/images/IMG%20EPG/IMG_3419.JPG');
    background-position: center;
    background-size: cover;
    background-repeat: no-repeat;
}

@media (min-width: 768px) {
    .epg-history-parallax {
        background-attachment: fixed;
    }
}

.epg-history-overlay {
    position: absolute;
    inset: 0;
    z-index: 0;
    pointer-events: none;
    background: linear-gradient(
        180deg,
        color-mix(in srgb, var(--color-primary-dark) 82%, transparent) 0%,
        color-mix(in srgb, var(--color-primary) 72%, transparent) 100%
    );
}

.history-year-tab {
    background-color: var(--history-tab-bg);
    color: var(--history-tab-text);
    transition: background-color 0.25s ease, color 0.25s ease;
}

.history-card-backdrop {
    position: absolute;
    inset: 6px -6px -6px 6px;
    z-index: 0;
    border-radius: 6px;
    background-color: var(--history-tab-bg);
    transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), background-color 0.25s ease;
}

.history-card-group:hover .history-card-backdrop {
    transform: translate(3px, 3px);
}

.agreement-folder-tab--active {
    background-color: var(--color-primary);
    color: #ffffff;
}

.featured-agreement-card.academic-offer-card {
    min-height: 395px;
}

.featured-agreement-card.academic-offer-card:hover {
    transform: none;
}

.featured-agreement-card.academic-offer-card :deep(h3) {
    font-size: clamp(17px, 1.35vw, 20px);
    font-weight: 600;
    line-height: 1.35;
}
</style>
