<script setup>
import { Link } from '@inertiajs/vue3';
import AnimatedSectionHeading from '../UI/AnimatedSectionHeading.vue';
import ViewportReveal from '../UI/ViewportReveal.vue';

defineProps({
    content: {
        type: Object,
        required: true,
    },
});

const ringThemes = [
    {
        ring: 'var(--color-primary)',
        sparkle: 'var(--color-highlight)',
        labelClass: 'text-primary',
        blobClass: 'testimonial-blob--1',
    },
    {
        ring: 'var(--color-accent)',
        sparkle: '#2dd4bf',
        labelClass: 'text-accent',
        blobClass: 'testimonial-blob--2',
    },
    {
        ring: 'var(--color-highlight)',
        sparkle: 'var(--color-accent)',
        labelClass: 'text-primary',
        blobClass: 'testimonial-blob--3',
    },
];

function themeFor(index) {
    return ringThemes[index % ringThemes.length];
}
</script>

<template>
    <section id="testimonios" aria-labelledby="testimonials-title">
        <!-- Encabezado fuera de la imagen (fondo claro limpio) -->
        <div class="bg-page pb-10 pt-16 sm:pb-12 sm:pt-20 lg:pt-24">
            <div class="mx-auto max-w-3xl px-4 text-center sm:px-6 lg:px-8">
                <p class="mb-4 text-sm font-semibold tracking-wide text-accent">
                    {{ content.eyebrow }}
                </p>
                <AnimatedSectionHeading
                    id="testimonials-title"
                    :title="content.title"
                    class="mx-auto text-3xl leading-tight font-extrabold text-main sm:text-4xl"
                />
                <p class="mx-auto mt-5 max-w-2xl text-base leading-7 text-secondary-text">
                    {{ content.description }}
                </p>
                <div class="mt-3">
                    <Link
                        :href="content.cta_href"
                        class="inline-flex min-h-[44px] items-center gap-1.5 text-sm font-semibold text-accent underline decoration-accent/60 underline-offset-4 transition-colors hover:text-accent-dark hover:decoration-accent"
                    >
                        <span>{{ content.cta_label }}</span>
                        <span aria-hidden="true">→</span>
                    </Link>
                </div>
            </div>
        </div>

        <!-- Banda con imagen de fondo y borde superior de papel rasgado -->
        <div
            class="testimonials-stage relative overflow-hidden py-16 sm:py-20 lg:py-24"
            :style="{ '--testimonials-bg-image': `url(${content.background_image})` }"
        >
            <div class="testimonials-overlay" aria-hidden="true" />

            <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <ul class="grid grid-cols-1 place-items-center gap-12 md:grid-cols-3 md:gap-8 lg:gap-10">
                    <ViewportReveal
                        v-for="(item, index) in content.items"
                        :key="item.id"
                        as="li"
                        :delay="index * 130"
                        class="flex w-full max-w-[330px] justify-center"
                    >
                        <div class="testimonial-orb-wrapper relative w-full aspect-square">
                            <!-- Borde orgánico detrás del círculo (color diferente por card) -->
                            <div
                                class="testimonial-blob"
                                :class="themeFor(index).blobClass"
                                :style="{ backgroundColor: themeFor(index).ring }"
                                aria-hidden="true"
                            />

                            <!-- Comillas flotantes en el borde superior derecho -->
                            <svg
                                class="testimonial-sparkle"
                                viewBox="0 0 24 24"
                                fill="currentColor"
                                :style="{ color: themeFor(index).sparkle }"
                                aria-hidden="true"
                            >
                                <path
                                    d="M9.5 7C6.46 7 4 9.46 4 12.5V18h6v-6H6.8c.25-1.55 1.48-2.75 3.05-2.95L9.5 7Zm10 0c-3.04 0-5.5 2.46-5.5 5.5V18h6v-6h-3.2c.25-1.55 1.48-2.75 3.05-2.95L19.5 7Z"
                                />
                            </svg>

                            <!-- Círculo interior sobrio solo con texto (sin foto) -->
                            <figure
                                class="testimonial-orb relative z-10 flex h-full w-full flex-col items-center justify-center rounded-full bg-surface px-8 py-8 text-center shadow-lg sm:px-9"
                            >
                                <span
                                    class="text-[11px] font-bold tracking-wider uppercase"
                                    :class="themeFor(index).labelClass"
                                >
                                    {{ item.level }}
                                </span>

                                <blockquote class="mt-3 text-[13.5px] leading-relaxed text-secondary-text">
                                    “{{ item.quote }}”
                                </blockquote>

                                <figcaption class="mt-4 w-4/5 border-t border-subtle pt-3">
                                    <p class="font-display text-sm font-bold leading-snug text-main">
                                        {{ item.name }}
                                    </p>
                                    <p class="mt-0.5 text-[11.5px] leading-snug text-muted-text">
                                        {{ item.program }}
                                    </p>
                                </figcaption>
                            </figure>
                        </div>
                    </ViewportReveal>
                </ul>
            </div>
        </div>
    </section>
</template>

<style scoped>
.testimonials-stage {
    background: var(--color-secondary-dark) var(--testimonials-bg-image) center / cover no-repeat;
}

.testimonials-stage::before {
    position: absolute;
    z-index: 2;
    inset-inline: 0;
    top: -1px;
    height: 24px;
    content: '';
    pointer-events: none;
    background: var(--color-page);
    mask: url('../../../images/catalog-paper-edge.svg') center / 100% 100% no-repeat;
    -webkit-mask: url('../../../images/catalog-paper-edge.svg') center / 100% 100% no-repeat;
    transform: rotate(180deg);
}

.testimonials-overlay {
    position: absolute;
    inset: 0;
    z-index: 1;
    pointer-events: none;
    background: linear-gradient(180deg, rgb(5 25 55 / 58%) 0%, rgb(3 15 33 / 78%) 100%);
}

.testimonial-orb-wrapper {
    transition: transform 240ms ease;
}

.testimonial-blob {
    position: absolute;
    inset: -12px;
    z-index: 0;
    transition: transform 320ms ease;
}

.testimonial-blob--1 {
    border-radius: 44% 56% 52% 48% / 48% 42% 58% 52%;
    transform: rotate(-10deg) scale(1.02);
}

.testimonial-blob--2 {
    border-radius: 55% 45% 47% 53% / 43% 54% 46% 57%;
    transform: rotate(14deg) scale(1.02);
}

.testimonial-blob--3 {
    border-radius: 48% 52% 58% 42% / 54% 46% 54% 46%;
    transform: rotate(-16deg) scale(1.02);
}

.testimonial-sparkle {
    position: absolute;
    top: 4%;
    right: 6%;
    z-index: 20;
    width: 34px;
    height: 34px;
    filter: drop-shadow(0 2px 6px rgb(0 0 0 / 25%));
    transition: transform 260ms ease;
    pointer-events: none;
}

@media (hover: hover) {
    .testimonial-orb-wrapper:hover {
        transform: translateY(-4px);
    }
    .testimonial-orb-wrapper:hover .testimonial-blob {
        transform: rotate(0deg) scale(1.05);
    }
    .testimonial-orb-wrapper:hover .testimonial-sparkle {
        transform: scale(1.15) rotate(12deg);
    }
}

@media (prefers-reduced-motion: reduce) {
    .testimonial-orb-wrapper,
    .testimonial-blob,
    .testimonial-sparkle {
        transition: none;
    }
    .testimonial-orb-wrapper:hover,
    .testimonial-orb-wrapper:hover .testimonial-blob,
    .testimonial-orb-wrapper:hover .testimonial-sparkle {
        transform: none;
    }
}
</style>
