<script setup>
import { ref } from 'vue';
import { useViewportReveal } from '../../composables/useViewportReveal';

defineProps({
    id: { type: String, required: true },
    title: { type: String, required: true },
    underlineColor: { type: String, default: 'var(--color-heading-underline)' },
});

const heading = ref(null);
const { animationReady, revealed } = useViewportReveal(heading, 0.25);
</script>

<template>
    <h2
        :id="id"
        ref="heading"
        class="animated-section-heading"
        :class="{ 'is-ready': animationReady, 'is-revealed': revealed }"
    >
        <span class="animated-section-heading-text">{{ title }}</span>
        <span
            class="animated-section-heading-brush"
            :style="{ backgroundColor: underlineColor }"
            aria-hidden="true"
        />
    </h2>
</template>

<style scoped>
.animated-section-heading {
    width: fit-content;
    max-width: 100%;
}

.animated-section-heading-text {
    display: block;
}

.animated-section-heading-brush {
    display: block;
    width: min(100%, 10.5rem);
    height: 0.2em;
    min-height: 7px;
    margin-top: 0.14em;
    margin-right: auto;
    background-color: var(--color-heading-underline);
    mask: url('../../../images/heading-brush-underline.svg') center / 100% 100% no-repeat;
    -webkit-mask: url('../../../images/heading-brush-underline.svg') center / 100% 100% no-repeat;
}

@media (prefers-reduced-motion: no-preference) {
    .is-ready .animated-section-heading-text {
        opacity: 0;
        transform: translateY(8px);
        transition: opacity 250ms ease-out, transform 350ms ease-out;
    }

    .is-ready .animated-section-heading-brush {
        clip-path: inset(0 100% 0 0);
        transition: clip-path 1200ms linear;
    }

    .is-revealed .animated-section-heading-text {
        opacity: 1;
        transform: translateY(0);
    }

    .is-revealed .animated-section-heading-brush {
        clip-path: inset(0);
        transition-delay: 150ms;
    }
}
</style>
