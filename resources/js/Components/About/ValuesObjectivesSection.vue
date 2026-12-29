<script setup>
import AnimatedSectionHeading from '../UI/AnimatedSectionHeading.vue';
import ViewportReveal from '../UI/ViewportReveal.vue';

defineProps({
    values: { type: Array, required: true },
    objectives: { type: Array, required: true },
});

const objectiveColors = [
    'var(--color-primary)',
    'var(--color-info)',
    'var(--color-highlight-ink)',
    'var(--color-accent)',
];

const valueCheckColors = [
    'var(--color-info)',
    'var(--color-highlight)',
    'var(--color-secondary)',
    'var(--color-accent)',
    'var(--color-primary)',
    'var(--color-accent)',
];
</script>

<template>
    <section
        id="valores-objetivos"
        class="scroll-mt-24 bg-white py-16 lg:py-24"
        aria-labelledby="about-values-objectives-title"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <!-- Encabezado de sección -->
            <ViewportReveal class="max-w-3xl">
                <p class="text-xs font-bold tracking-[0.18em] uppercase text-muted-text">
                    Principios y metas estratégicas
                </p>
                <AnimatedSectionHeading
                    id="about-values-objectives-title"
                    title="Nuestros Valores y Objetivos"
                    class="mt-2 font-display text-3xl font-extrabold tracking-tight text-primary sm:text-4xl"
                />
                <p class="mt-4 text-base leading-relaxed text-slate-600">
                    Metas estratégicas que orientan nuestra gestión académica y los principios éticos que guían a nuestra comunidad.
                </p>
            </ViewportReveal>

            <!-- Bloque 1: 4 Objetivos Estratégicos en grilla 2x2 con números tipo pizarra/manuscrito y mini diagramas -->
            <div class="mt-12">
                <h3 class="text-xs font-bold tracking-[0.18em] uppercase text-muted-text">
                    Objetivos Estratégicos
                </h3>

                <div class="mt-5 grid gap-6 md:grid-cols-2">
                <ViewportReveal
                    v-for="(obj, index) in objectives"
                    :key="obj.number"
                    :delay="index * 70"
                    class="flex"
                >
                    <article class="objective-sketch-card flex w-full flex-col justify-between rounded-lg border border-slate-200 bg-slate-50/55 p-6 transition hover:border-slate-300 hover:bg-white hover:shadow-md sm:p-7">
                        <div>
                            <!-- Número manuscrito tipo pizarra + Título -->
                            <div class="flex items-start gap-3.5">
                                <svg
                                    class="mt-0.5 h-8 w-8 shrink-0"
                                    viewBox="0 0 36 36"
                                    fill="none"
                                    :style="{ color: objectiveColors[index % objectiveColors.length] }"
                                    stroke="currentColor"
                                    stroke-width="2.6"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    aria-hidden="true"
                                >
                                    <!-- 1 manuscrito -->
                                    <path v-if="index === 0" d="M12 12.5c2.8-1.5 5.2-3.5 7-6v23.5M12.5 30h12.5" />
                                    <!-- 2 manuscrito -->
                                    <path v-else-if="index === 1" d="M10.5 13c1.5-4.5 5.5-6.5 9.5-5.8 4.2.7 6 3.8 4.8 7.4-1.4 4.2-7.5 8.5-14 14.4 5.5-.4 10.8-.2 15.5.2" />
                                    <!-- 3 manuscrito -->
                                    <path v-else-if="index === 2" d="M11 10.5c2.5-3.2 7.5-4 11-2 3.2 1.8 3.2 6.2-.5 8.4-1.5.9-3.2 1.2-5 1.3 4.2.4 8 2.6 8 6.4 0 4.3-4.6 6.2-9.5 5.4-2.3-.4-4-1.2-5.2-2.3" />
                                    <!-- 4 manuscrito -->
                                    <path v-else d="M22.5 7 10 22.2h17.5M22.5 7v23.5" />
                                </svg>

                                <div>
                                    <h3 class="font-display text-lg font-bold leading-snug text-slate-900 sm:text-xl">
                                        {{ obj.title }}
                                    </h3>
                                    <p class="mt-2 text-left sm:text-justify text-sm leading-relaxed text-slate-600 sm:text-[15px]">
                                        {{ obj.description }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Mini diagrama estilo pizarra / boceto lineal -->
                        <div class="mt-6 flex flex-col items-center justify-center rounded-md border border-slate-200/70 bg-white/80 px-4 py-5">
                            <!-- Diagrama 1: Calidad Académica -->
                            <svg
                                v-if="index === 0"
                                class="h-24 w-full max-w-[270px] text-slate-700"
                                viewBox="0 0 280 96"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.5"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <rect x="26" y="16" width="136" height="64" rx="4" />
                                <path d="M40 34h72M40 48h54M40 62h42" stroke-opacity="0.45" />
                                <circle cx="136" cy="54" r="13" :stroke="objectiveColors[0]" stroke-width="1.8" />
                                <path d="m130 54 4 4 8-9" :stroke="objectiveColors[0]" stroke-width="1.8" />
                                <path d="M174 44c14-10 26-10 38-3" stroke-dasharray="3 3" stroke-opacity="0.6" />
                                <path d="m206 36 7 5-8 2" stroke-opacity="0.6" />
                                <rect x="214" y="28" width="48" height="24" rx="3" :stroke="objectiveColors[0]" />
                                <text x="238" y="44" text-anchor="middle" fill="currentColor" stroke="none" font-size="10" font-weight="700">100%</text>
                            </svg>

                            <!-- Diagrama 2: Investigación de Impacto -->
                            <svg
                                v-else-if="index === 1"
                                class="h-24 w-full max-w-[270px] text-slate-700"
                                viewBox="0 0 280 96"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.5"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <rect x="22" y="34" width="52" height="46" rx="3" stroke-opacity="0.5" />
                                <path d="M32 48h32M32 58h24M32 68h28" stroke-opacity="0.35" />
                                <rect x="114" y="26" width="56" height="54" rx="3" :stroke="objectiveColors[1]" stroke-width="1.8" />
                                <path d="M125 42h34M125 53h28M125 64h22" :stroke="objectiveColors[1]" stroke-opacity="0.55" />
                                <rect x="208" y="34" width="52" height="46" rx="3" stroke-opacity="0.5" />
                                <path d="M218 48h32M218 58h24M218 68h28" stroke-opacity="0.35" />
                                <path d="M78 30c10-14 28-14 34-6M204 30c-10-14-26-14-32-6" stroke-opacity="0.55" />
                                <text x="142" y="16" text-anchor="middle" :fill="objectiveColors[1]" stroke="none" font-size="10.5" font-weight="700">+40% indexadas</text>
                            </svg>

                            <!-- Diagrama 3: Internacionalización -->
                            <svg
                                v-else-if="index === 2"
                                class="h-24 w-full max-w-[270px] text-slate-700"
                                viewBox="0 0 280 96"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.5"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <circle cx="90" cy="50" r="28" />
                                <ellipse cx="90" cy="50" rx="13" ry="28" stroke-opacity="0.55" />
                                <path d="M62 50h56M68 36h44M68 64h44" stroke-opacity="0.45" />
                                <path d="M126 42c20-16 42-16 62-4" :stroke="objectiveColors[2]" stroke-width="1.7" />
                                <path d="m182 32 7 6-9 1" :stroke="objectiveColors[2]" stroke-width="1.7" />
                                <rect x="192" y="30" width="66" height="36" rx="3" :stroke="objectiveColors[2]" stroke-width="1.7" />
                                <text x="225" y="46" text-anchor="middle" fill="currentColor" stroke="none" font-size="9.5" font-weight="700">Red Global</text>
                                <text x="225" y="59" text-anchor="middle" :fill="objectiveColors[2]" stroke="none" font-size="9.5" font-weight="700">2030</text>
                            </svg>

                            <!-- Diagrama 4: Vinculación Regional (nodos + arco de progreso) -->
                            <svg
                                v-else
                                class="h-24 w-full max-w-[270px] text-slate-700"
                                viewBox="0 0 280 96"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.5"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <circle
                                    v-for="dot in 8"
                                    :key="dot"
                                    :cx="34 + (dot - 1) * 30"
                                    cy="64"
                                    r="6"
                                    :stroke="dot <= 6 ? objectiveColors[3] : 'currentColor'"
                                    :stroke-opacity="dot <= 6 ? 1 : 0.35"
                                />
                                <path d="M34 52c28-32 122-32 150 0" :stroke="objectiveColors[3]" stroke-width="1.7" />
                                <path d="m177 48 8 5-2-9" :stroke="objectiveColors[3]" stroke-width="1.7" />
                                <path d="M244 58V22h22l-5 8 5 8h-22" :stroke="objectiveColors[3]" stroke-width="1.6" />
                                <text x="109" y="21" text-anchor="middle" :fill="objectiveColors[3]" stroke="none" font-size="10" font-weight="700">50+ proyectos</text>
                            </svg>

                            <p class="mt-2 text-center text-xs font-semibold text-slate-500">
                                Meta: {{ obj.indicator }}
                            </p>
                        </div>
                    </article>
                </ViewportReveal>
                </div>
            </div>

            <!-- Bloque 2: Franja inferior limpia con checkmarks manuscritos de colores — 6 Valores Institucionales -->
            <ViewportReveal class="mt-14 border-t border-slate-200 pt-10" :delay="140">
                <h3 class="text-xs font-bold tracking-[0.18em] uppercase text-muted-text">
                    Valores Institucionales
                </h3>

                <div class="mt-6 grid gap-y-8 sm:grid-cols-2 lg:grid-cols-3">
                    <div
                        v-for="(val, idx) in values"
                        :key="val.number"
                        class="flex flex-col px-1 sm:border-l sm:border-slate-200 sm:px-6 first:sm:border-l-0 lg:[&:nth-child(3n+1)]:border-l-0"
                    >
                        <svg
                            class="h-5 w-5"
                            viewBox="0 0 24 24"
                            fill="none"
                            :style="{ color: valueCheckColors[idx % valueCheckColors.length] }"
                            stroke="currentColor"
                            stroke-width="2.6"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <path d="M4.5 13.2 9.2 18 19.8 6.5" />
                        </svg>
                        <h3 class="mt-3 font-display text-base font-bold text-slate-900">
                            {{ val.title }}
                        </h3>
                        <p class="mt-1.5 text-left sm:text-justify text-sm leading-relaxed text-slate-600">
                            {{ val.description }}
                        </p>
                    </div>
                </div>
            </ViewportReveal>
        </div>
    </section>
</template>
