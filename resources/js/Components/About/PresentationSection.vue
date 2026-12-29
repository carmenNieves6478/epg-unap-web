<script setup>
import { computed, nextTick, ref } from 'vue';
import AnimatedSectionHeading from '../UI/AnimatedSectionHeading.vue';
import ViewportReveal from '../UI/ViewportReveal.vue';

defineProps({
    presentation: { type: Object, required: true },
});

const showTrajectory = ref(false);
const hoverTrajectory = ref(false);
const trajectoryToggle = ref(null);
const trajectoryVisible = computed(() => showTrajectory.value || hoverTrajectory.value);

function toggleTrajectory() {
    if (trajectoryVisible.value) {
        closeTrajectory();
        return;
    }
    showTrajectory.value = true;
    hoverTrajectory.value = false;
}

function closeTrajectory() {
    showTrajectory.value = false;
    hoverTrajectory.value = false;
    nextTick(() => trajectoryToggle.value?.focus());
}

function previewTrajectory() {
    if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
        hoverTrajectory.value = true;
    }
}
</script>

<template>
    <section
        id="presentacion"
        class="scroll-mt-24 bg-white py-16 lg:py-24"
        aria-labelledby="about-presentation-title"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="grid items-center gap-12 lg:grid-cols-12 lg:gap-14">
                <!-- Izquierda: Presentación y mensaje -->
                <ViewportReveal class="lg:col-span-7" :delay="40">
                    <AnimatedSectionHeading
                        id="about-presentation-title"
                        :title="presentation.title"
                        class="font-display text-3xl font-extrabold tracking-tight text-main sm:text-4xl"
                    />

                    <div class="mt-6 space-y-4 text-left sm:text-justify text-base leading-[1.78] text-slate-700 sm:text-[17px]">
                        <p v-for="(paragraph, idx) in presentation.paragraphs" :key="idx">
                            {{ paragraph }}
                        </p>
                    </div>

                    <blockquote class="presentation-quote relative mt-7 pl-11 text-left sm:text-justify text-base font-medium italic leading-relaxed text-slate-700 sm:text-[17px]">
                        <svg
                            class="presentation-quote-mark"
                            viewBox="0 0 24 24"
                            fill="currentColor"
                            aria-hidden="true"
                        >
                            <path
                                d="M9.5 7C6.46 7 4 9.46 4 12.5V18h6v-6H6.8c.25-1.55 1.48-2.75 3.05-2.95L9.5 7Zm10 0c-3.04 0-5.5 2.46-5.5 5.5V18h6v-6h-3.2c.25-1.55 1.48-2.75 3.05-2.95L19.5 7Z"
                            />
                        </svg>
                        <p class="relative z-10">{{ presentation.quote }}</p>
                    </blockquote>
                </ViewportReveal>

                <!-- Derecha: Foto a color con marco amarillo desplazado + zoom y aparición suave de Trayectoria -->
                <ViewportReveal class="lg:col-span-5" :delay="110">
                    <div class="mx-auto max-w-md pr-4 pb-4 lg:ml-auto lg:mr-0">
                        <div
                            class="director-card-wrapper"
                            :class="{ 'is-active': trajectoryVisible }"
                            @click="toggleTrajectory"
                            @mouseenter="previewTrajectory"
                            @mouseleave="hoverTrajectory = false"
                            @keydown.esc.stop="closeTrajectory"
                        >
                            <button
                                ref="trajectoryToggle"
                                type="button"
                                class="director-trajectory-toggle absolute inset-0 z-10 rounded-md focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-highlight"
                                :class="{ 'pointer-events-none': trajectoryVisible }"
                                :aria-expanded="trajectoryVisible"
                                :aria-label="trajectoryVisible ? 'Cerrar trayectoria académica del director' : 'Ver trayectoria académica del director'"
                                aria-controls="director-trajectory"
                                @click.stop="toggleTrajectory"
                            >
                                <span class="sr-only">Trayectoria académica del director</span>
                            </button>
                            <!-- Marco amarillo desplazado (solo se desplaza hacia la derecha en hover) -->
                            <div class="director-offset-frame" aria-hidden="true" />

                            <div class="director-card-stage">
                                <!-- Foto a color con zoom suave -->
                                <img
                                    :src="presentation.director.photo"
                                    :alt="presentation.director.name"
                                    class="director-photo"
                                    loading="lazy"
                                />

                                <!-- Pie frontal con nombre y cargo -->
                                <div class="director-front-caption">
                                    <div>
                                        <p class="font-display text-lg font-bold leading-snug text-white">
                                            {{ presentation.director.name }}
                                        </p>
                                        <p class="mt-0.5 text-xs font-medium text-white/85">
                                            {{ presentation.director.role }}
                                        </p>
                                    </div>
                                </div>

                                <!-- Capa de Trayectoria que aparece suavemente tras el zoom -->
                                <div class="director-trajectory-overlay" :inert="!trajectoryVisible" :aria-hidden="!trajectoryVisible">
                                    <div id="director-trajectory" class="director-trajectory-content" role="region" aria-label="Trayectoria académica del director" tabindex="0" @click.stop="toggleTrajectory" @focusin="showTrajectory = true">
                                        <div class="border-b border-white/20 pb-2">
                                            <p class="text-[11px] font-bold tracking-[0.14em] uppercase text-white/80">
                                                Trayectoria Académica
                                            </p>
                                            <h3 class="mt-0.5 font-display text-base font-extrabold leading-tight text-white">
                                                {{ presentation.director.name }}
                                            </h3>
                                        </div>

                                        <ul class="mt-2 space-y-2 text-left sm:text-justify">
                                            <li
                                                v-for="item in presentation.trajectory"
                                                :key="item.degree"
                                            >
                                                <p class="font-display text-[13.5px] font-bold leading-tight text-white">
                                                    {{ item.degree }}
                                                </p>
                                                <p class="text-[12.5px] font-semibold leading-tight text-white/95">
                                                    {{ item.institution }}
                                                </p>
                                                <p class="text-xs leading-snug text-white/85">
                                                    {{ item.detail }}
                                                </p>
                                            </li>
                                        </ul>

                                        <div class="mt-auto flex flex-wrap items-center justify-between gap-2 border-t border-white/20 pt-2.5">
                                            <a
                                                :href="`mailto:${presentation.director.email}`"
                                                class="inline-flex items-center gap-1.5 text-xs font-semibold text-white underline underline-offset-4 transition hover:text-white/80"
                                                @click.stop
                                            >
                                                {{ presentation.director.email }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Grados del Director en formato sobrio debajo del card -->
                        <ul class="mt-6 flex flex-wrap items-center justify-center gap-x-3 gap-y-1.5 text-xs font-medium text-slate-600 sm:text-[13px]">
                            <li
                                v-for="(badge, idx) in presentation.director.badges"
                                :key="badge"
                                class="inline-flex items-center gap-3"
                            >
                                <span class="font-semibold text-slate-800">{{ badge }}</span>
                                <span
                                    v-if="idx < presentation.director.badges.length - 1"
                                    class="text-slate-300"
                                    aria-hidden="true"
                                >|</span>
                            </li>
                        </ul>
                    </div>
                </ViewportReveal>
            </div>
        </div>
    </section>
</template>

<style scoped>
.director-card-wrapper {
    position: relative;
    aspect-ratio: 4 / 4.85;
    width: 100%;
    cursor: pointer;
}

.director-offset-frame {
    position: absolute;
    inset: 10px -10px -10px 10px;
    z-index: 0;
    border-radius: 6px;
    background: var(--color-highlight, #ffc000);
    transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
}

/* El borde amarillo sin redondeo se desplaza sutilmente hacia la derecha y abajo en hover */
.director-card-wrapper.is-active .director-offset-frame {
    transform: translate(4px, 4px);
}

.director-card-stage {
    position: relative;
    z-index: 1;
    width: 100%;
    height: 100%;
    border-radius: 6px;
    overflow: hidden;
    background: #ffffff;
    box-shadow: 0 14px 32px rgb(5 25 55 / 14%);
}

/* Paso 1: la foto a color se acerca suavemente al instante del hover */
.director-photo {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center top;
    transition: transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
}

.director-card-wrapper.is-active .director-photo {
    transform: scale(1.06);
}

.director-front-caption {
    position: absolute;
    inset-inline: 0;
    bottom: 0;
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
    padding: 0.9rem 1.15rem;
    background: var(--color-primary, #051937);
    transition: opacity 0.3s ease, background-color 0.25s ease;
    transition-delay: 0ms;
}

.director-card-wrapper.is-active .director-front-caption {
    opacity: 0;
    transition-delay: 240ms;
}

/* Paso 2: después de un breve instante del zoom, aparece la trayectoria con fondo negro transparente sutil */
.director-trajectory-overlay {
    position: absolute;
    inset: 0;
    z-index: 3;
    opacity: 0;
    pointer-events: none;
    background: rgb(8 10 15 / 76%);
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
    transition: opacity 0.45s ease;
    transition-delay: 0ms;
}

.director-trajectory-content {
    display: flex;
    flex-direction: column;
    height: 100%;
    padding: 1.05rem 1.2rem;
    overflow-x: hidden;
    overflow-y: auto;
    overscroll-behavior: contain;
    transform: translateY(10px);
    transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
    transition-delay: 0ms;
}

.director-card-wrapper.is-active .director-trajectory-overlay {
    opacity: 1;
    pointer-events: auto;
    transition-delay: 260ms;
}

.director-card-wrapper.is-active .director-trajectory-content {
    transform: translateY(0);
    transition-delay: 260ms;
}

.director-trajectory-content > * {
    flex-shrink: 0;
}

.director-trajectory-content:focus-visible {
    outline: 2px solid var(--color-highlight);
    outline-offset: -3px;
}

.presentation-quote-mark {
    position: absolute;
    top: -4px;
    left: 0;
    z-index: 10;
    width: 32px;
    height: 32px;
    color: #94a3b8;
    transition: transform 260ms ease, color 260ms ease;
    pointer-events: none;
}

@media (hover: hover) {
    .presentation-quote:hover .presentation-quote-mark {
        transform: scale(1.15) rotate(12deg);
        color: #64748b;
    }
}

@media (prefers-reduced-motion: reduce) {
    .director-offset-frame,
    .director-photo,
    .director-front-caption,
    .director-trajectory-overlay,
    .director-trajectory-content {
        transition: none;
    }
    .presentation-quote-mark {
        transition: none;
    }
    .presentation-quote:hover .presentation-quote-mark {
        transform: none;
    }
}
</style>
