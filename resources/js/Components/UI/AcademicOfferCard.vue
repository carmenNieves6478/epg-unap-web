<script setup>
import { Link } from '@inertiajs/vue3';
import { computed, ref, useId } from 'vue';

/**
 * @typedef {{ id: string, title: string, label: string, description: string,
 * image: string, image_position?: string, tone: string, href: string|null }} AcademicCategory
 */
const props = defineProps({
    offer: {
        type: /** @type {import('vue').PropType<AcademicCategory>} */ (Object),
        required: true,
    },
    revealOnHover: {
        type: Boolean,
        default: false,
    },
});

const expanded = ref(false);
const hovered = ref(false);
const detailsId = useId();
const detailsVisible = computed(() => !props.revealOnHover || expanded.value || hovered.value);

function previewDetails() {
    if (props.revealOnHover && window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
        hovered.value = true;
    }
}

function toggleDetails() {
    expanded.value = !detailsVisible.value;
    hovered.value = false;
}
</script>

<template>
    <component
        :is="offer.href ? Link : 'article'"
        :href="offer.href || undefined"
        class="academic-offer-card"
        :class="[
            `academic-offer-card--${offer.tone}`,
            { 'has-link': offer.href, 'is-reveal-on-hover': revealOnHover, 'is-details-visible': detailsVisible },
        ]"
        :aria-labelledby="`academic-category-${offer.id}`"
        data-ui="academic-offer-card"
        @mouseenter="previewDetails"
        @mouseleave="hovered = false"
        @focusin="offer.href && revealOnHover && (hovered = true)"
        @focusout="offer.href && (hovered = false)"
    >
        <img
            :src="offer.image"
            :style="{ objectPosition: offer.image_position || 'center' }"
            class="academic-offer-card-image"
            alt=""
            width="600"
            height="800"
            loading="lazy"
            decoding="async"
        />
        <div class="academic-offer-card-shade" aria-hidden="true" />

        <p class="academic-offer-card-label">{{ offer.label }}</p>
        <div class="academic-offer-card-copy">
            <h3 :id="`academic-category-${offer.id}`">{{ offer.title }}</h3>
            <div :id="detailsId" class="academic-offer-card-details" :inert="!detailsVisible" :aria-hidden="!detailsVisible">
                <p class="academic-offer-card-description">{{ offer.description }}</p>
            </div>
            <span v-if="offer.href" class="academic-offer-card-link" aria-hidden="true">
                Conocer más
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12h14m-6-6 6 6-6 6" />
                </svg>
            </span>
            <button
                v-else-if="revealOnHover"
                type="button"
                class="mt-3 inline-flex min-h-11 items-center rounded-md border border-white/50 px-3 text-sm font-medium text-white hover:bg-white/10 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-highlight"
                :aria-expanded="detailsVisible"
                :aria-controls="detailsId"
                @click="toggleDetails"
            >
                {{ detailsVisible ? 'Ocultar detalles' : 'Ver detalles' }}
            </button>
        </div>
    </component>
</template>

<style scoped>
.academic-offer-card {
    --card-accent: var(--color-primary);
    position: relative;
    display: flex;
    min-width: 0;
    min-height: 380px;
    flex-direction: column;
    justify-content: space-between;
    overflow: hidden;
    isolation: isolate;
    border: 1px solid var(--color-card-border);
    border-radius: var(--radius-card);
    padding: 20px 20px 32px;
    background: var(--color-primary);
    color: white;
    text-decoration: none;
}

.academic-offer-card--accent { --card-accent: var(--color-accent); }
.academic-offer-card--maroon { --card-accent: var(--color-institutional-maroon); }
.academic-offer-card--blue { --card-accent: var(--color-info); }
.academic-offer-card--secondary { --card-accent: var(--color-primary); }
.academic-offer-card--highlight { --card-accent: var(--color-highlight); }
.academic-offer-card--agreement { --card-accent: var(--featured-agreement-edge, var(--color-highlight)); }

.academic-offer-card-image,
.academic-offer-card-shade {
    position: absolute;
    z-index: -1;
    inset: 0;
    height: 100%;
    width: 100%;
}

.academic-offer-card-image { object-fit: cover; }
.academic-offer-card-shade {
    background: linear-gradient(180deg, rgb(5 25 55 / 52%), rgb(5 25 55 / 12%) 25%, rgb(5 25 55 / 74%) 60%, rgb(5 25 55 / 96%));
}

.academic-offer-card::after {
    content: '';
    position: absolute;
    inset: auto 0 0;
    height: 18px;
    background: var(--card-accent);
    mask: url('../../../images/academic-card-edge.svg') center / 100% 100% no-repeat;
}

.academic-offer-card-label {
    align-self: flex-start;
    max-width: 100%;
    margin: 0;
    border: 1px solid rgb(255 255 255 / 25%);
    border-radius: 999px;
    padding: 7px 10px;
    background: rgb(5 25 55 / 60%);
    color: white;
    font-size: 11px;
    font-weight: 500;
    line-height: 1.5;
}

.academic-offer-card-copy { margin-top: 80px; }
.academic-offer-card h3 {
    margin: 0;
    color: white;
    font-size: clamp(26px, 2.25vw, 32px);
    font-weight: 800;
    line-height: 1.2;
    overflow-wrap: break-word;
}

.academic-offer-card-description {
    min-height: 5.25em;
    margin-top: 16px;
    color: rgb(255 255 255 / 92%);
    font-size: 14px;
    line-height: 1.75;
}

.is-reveal-on-hover .academic-offer-card-details {
    display: grid;
    grid-template-rows: 0fr;
    opacity: 0;
    transition: grid-template-rows 340ms cubic-bezier(0.22, 1, 0.36, 1), opacity 260ms ease;
}

.is-reveal-on-hover .academic-offer-card-description {
    min-height: 0;
    overflow: hidden;
    margin-top: 0;
    transition: margin-top 340ms cubic-bezier(0.22, 1, 0.36, 1);
}

.is-reveal-on-hover.is-details-visible .academic-offer-card-details {
    grid-template-rows: 1fr;
    opacity: 1;
}

.is-reveal-on-hover.is-details-visible .academic-offer-card-description {
    margin-top: 14px;
}

.academic-offer-card-link { display: inline-flex; align-items: center; gap: 8px; margin-top: 20px; font-size: 14px; font-weight: 600; }
.academic-offer-card-link svg { width: 18px; height: 18px; }
.has-link:focus-visible { outline: 3px solid var(--color-primary); outline-offset: 5px; }

@media (prefers-reduced-motion: reduce) {
    .is-reveal-on-hover .academic-offer-card-details,
    .is-reveal-on-hover .academic-offer-card-description {
        transition: none;
    }
}

@media (prefers-reduced-motion: no-preference) {
    .academic-offer-card {
        transition: transform 300ms ease, box-shadow 300ms ease;
    }

    @media (hover: hover) and (pointer: fine) {
        .academic-offer-card:hover {
            z-index: 1;
            transform: translateY(-4px) scale(1.025);
            box-shadow: 0 18px 32px rgb(5 25 55 / 20%);
        }
    }

    .has-link .academic-offer-card-image { transition: transform 450ms ease; }
    .has-link:hover .academic-offer-card-image,
    .has-link:focus-visible .academic-offer-card-image { transform: scale(1.04); }
}
</style>
