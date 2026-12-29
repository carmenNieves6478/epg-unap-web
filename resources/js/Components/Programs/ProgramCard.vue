<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    program: { type: Object, required: true },
    basePath: { type: String, required: true },
    registrationDeadline: { type: String, required: true },
});

const dateFormat = new Intl.DateTimeFormat('es-PE', { day: 'numeric', month: 'long', year: 'numeric' });
const formattedDeadline = computed(() => dateFormat.format(new Date(`${props.registrationDeadline}T00:00:00`)));

const shortFaculty = computed(() =>
    (props.program.unit || '')
        .replace(/^Unidad de Posgrado de la\s+/i, '')
        .trim()
);

const fallbackImages = {
    informatica: '/images/study-programs/informatica.webp',
    administracion: '/images/study-programs/gestion-educativa.webp',
};

const cardImage = computed(() => {
    if (props.program.image) return props.program.image;
    if (fallbackImages[props.program.slug]) return fallbackImages[props.program.slug];
    return `/images/programs/${props.program.slug}.jpg`;
});
</script>

<template>
    <article
        class="program-card flex h-full flex-col overflow-hidden bg-surface transition-transform duration-200 hover:-translate-y-0.5"
        data-ui="program-card"
    >
        <!-- Imagen protagonista con más espacio -->
        <div class="program-card-image relative h-52 shrink-0 overflow-hidden bg-surface">
            <img
                :src="cardImage"
                :alt="program.full_title"
                loading="lazy"
                width="960"
                height="660"
                class="h-full w-full object-cover object-center"
            />
        </div>

        <!-- Cuerpo compacto: Facultad + Título + datos en línea + Ver más más arriba -->
        <div class="flex flex-1 flex-col p-4">
            <p class="text-[11px] font-semibold tracking-wide text-muted-text">
                {{ shortFaculty }}
            </p>

            <h3 class="mt-1 font-display text-base font-bold leading-snug text-main">
                <Link
                    :href="`${basePath}/${program.slug}`"
                    class="transition-colors hover:text-primary"
                >
                    {{ program.full_title }}
                </Link>
            </h3>

            <div class="mt-auto pt-3">
                <div class="space-y-1.5 text-[13px] text-secondary-text">
                    <p class="flex items-center gap-1.5">
                        <svg class="size-3.5 shrink-0 text-muted-text" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="18" rx="2" />
                            <path d="M16 2v4M8 2v4M3 10h18" />
                        </svg>
                        <span>
                            <strong class="font-semibold text-main">Inscripciones hasta:</strong>
                            <time :datetime="registrationDeadline">{{ formattedDeadline }}</time>
                        </span>
                    </p>

                    <div class="flex items-center justify-between gap-2 pt-0.5">
                        <p class="flex items-center gap-1.5">
                            <svg class="size-3.5 shrink-0 text-muted-text" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <circle cx="12" cy="8" r="4" />
                                <path d="M4 20c0-3.5 3.6-6 8-6s8 2.5 8 6" />
                            </svg>
                            <span>
                                <strong class="font-semibold text-main">Modalidad:</strong>
                                {{ program.modality }}
                            </span>
                        </p>

                        <Link
                            :href="`${basePath}/${program.slug}`"
                            class="program-card-link inline-flex h-9 shrink-0 items-center justify-center gap-1.5 bg-primary px-3.5 text-xs font-semibold text-white transition-colors hover:bg-accent focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                        >
                            Ver más
                            <svg
                                class="size-3.5"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                aria-hidden="true"
                            >
                                <path d="M5 12h14m-6-6 6 6-6 6" />
                            </svg>
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </article>
</template>

<style scoped>
.program-card {
    border: 1px solid var(--color-card-border);
    border-radius: var(--radius-card);
    box-shadow: 6px 7px 0 var(--color-primary);
}

.program-card-image {
    border-bottom: 1px solid var(--color-card-border);
}

.program-card-link {
    border-radius: 3px 14px 14px 14px;
}
</style>
