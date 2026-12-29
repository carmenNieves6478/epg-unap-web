<script setup>
import '../../../css/grain-texture.css';
import AnimatedSectionHeading from '../UI/AnimatedSectionHeading.vue';
import PaperEdge from '../UI/PaperEdge.vue';
import ViewportReveal from '../UI/ViewportReveal.vue';

defineProps({
    platform: { type: Object, required: true },
});
</script>

<template>
    <section
        id="plataforma-pec"
        class="pec-platform-section grain-texture relative scroll-mt-24 py-24 text-white sm:py-28 lg:py-32"
        aria-labelledby="pec-platform-title"
    >
        <PaperEdge placement="top" color="#ffffff" :layer="3" />
        <PaperEdge placement="bottom" color="var(--color-primary-soft)" :layer="3" />

        <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6">
            <div class="grid items-center gap-12 lg:grid-cols-12 lg:gap-14">
                <!-- Izquierda: título, descripción y CTA principal -->
                <ViewportReveal class="lg:col-span-5" :delay="40">
                    <p class="text-xs font-bold tracking-[0.2em] uppercase text-white/80">
                        {{ platform.eyebrow }}
                    </p>
                    <AnimatedSectionHeading
                        id="pec-platform-title"
                        :title="platform.title"
                        underline-color="#FFC000"
                        class="mt-2 font-display text-3xl font-extrabold tracking-tight text-white sm:text-4xl"
                    />
                    <p class="mt-5 text-justify text-base leading-relaxed text-white/90">
                        {{ platform.description }}
                    </p>

                    <div class="mt-8">
                        <a
                            :href="platform.cta_href"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex min-h-12 items-center gap-2.5 rounded-md border-[1.5px] border-white/85 bg-transparent px-5 py-2.5 text-sm font-semibold text-white transition hover:border-white hover:bg-white/15 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white"
                        >
                            <span>{{ platform.cta_label }}</span>
                            <span aria-hidden="true">↗</span>
                        </a>
                    </div>
                </ViewportReveal>

                <!-- Derecha: 6 módulos reales de la plataforma en grilla 2x3 -->
                <ViewportReveal class="lg:col-span-7" :delay="110">
                    <ul class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <li
                            v-for="mod in platform.modules"
                            :key="mod.id"
                        >
                            <a
                                :href="platform.cta_href"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="group flex h-full flex-col rounded-md border border-white/20 bg-white/10 p-5 backdrop-blur-xs transition hover:-translate-y-0.5 hover:border-white/45 hover:bg-white/16"
                            >
                                <!-- Ícono lineal minimalista -->
                                <span class="inline-flex h-9 w-9 items-center justify-center rounded-md border border-white/25 bg-white/10 text-highlight">
                                    <!-- Cursos -->
                                    <svg v-if="mod.id === 'cursos'" class="size-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="3" y="4" width="18" height="12" rx="2" />
                                        <path d="M8 20h8M12 16v4" />
                                    </svg>
                                    <!-- Diplomados -->
                                    <svg v-else-if="mod.id === 'diplomados'" class="size-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
                                        <path d="M6 12v5c3 3 9 3 12 0v-5" />
                                    </svg>
                                    <!-- Workshops -->
                                    <svg v-else-if="mod.id === 'workshops'" class="size-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z" />
                                    </svg>
                                    <!-- Conferencias -->
                                    <svg v-else-if="mod.id === 'conferencias'" class="size-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3Z" />
                                        <path d="M19 10v2a7 7 0 0 1-14 0v-2M12 19v3" />
                                    </svg>
                                    <!-- Webinars -->
                                    <svg v-else-if="mod.id === 'webinars'" class="size-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <polygon points="23 7 16 12 23 17 23 7" />
                                        <rect x="1" y="5" width="15" height="14" rx="2" />
                                    </svg>
                                    <!-- Buscar Certificados -->
                                    <svg v-else class="size-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="12" cy="8" r="5" />
                                        <path d="M8.5 13 7 22l5-3 5 3-1.5-9" />
                                    </svg>
                                </span>

                                <h3 class="mt-3.5 flex items-center justify-between gap-2 font-display text-base font-bold text-white">
                                    <span>{{ mod.title }}</span>
                                    <span class="text-xs opacity-65 transition group-hover:translate-x-0.5 group-hover:opacity-100" aria-hidden="true">↗</span>
                                </h3>
                                <p class="mt-1.5 text-xs leading-relaxed text-white/80">
                                    {{ mod.description }}
                                </p>
                            </a>
                        </li>
                    </ul>
                </ViewportReveal>
            </div>
        </div>
    </section>
</template>

<style scoped>
.pec-platform-section {
    background-color: var(--color-accent);
}
</style>
