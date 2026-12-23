<script setup>
import { ref } from 'vue';
import { useViewportReveal } from './useViewportReveal';

defineProps({
    id: { type: String, required: true },
    title: { type: String, required: true },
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
        <span class="animated-section-heading-brush" aria-hidden="true" />
    </h2>
</template>

<style scoped>
.animated-section-heading-text {
    display: block;
}

.animated-section-heading-brush {
    display: block;
    height: clamp(5px, 0.65vw, 8px);
    margin-top: 0.25em;
    background-color: var(--color-primary);
    mask: url('../../images/heading-brush-underline.svg') center / 100% 100% no-repeat;
}

@media (prefers-reduced-motion: no-preference) {
    .is-ready .animated-section-heading-text {
        opacity: 0;
        transform: translateX(-24px);
        transition: opacity 650ms ease-out, transform 650ms cubic-bezier(0.22, 1, 0.36, 1);
    }

    .is-ready .animated-section-heading-brush {
        clip-path: inset(0 100% 0 0);
        transition: clip-path 950ms cubic-bezier(0.22, 1, 0.36, 1);
    }

    .is-revealed .animated-section-heading-text {
        opacity: 1;
        transform: translateX(0);
    }

    .is-revealed .animated-section-heading-brush {
        clip-path: inset(0);
        transition-delay: 200ms;
    }
}
</style>
