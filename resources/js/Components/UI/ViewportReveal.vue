<script setup>
import { ref } from 'vue';
import { useViewportReveal } from '../../composables/useViewportReveal';

defineProps({
    as: { type: String, default: 'div' },
    delay: { type: Number, default: 0 },
});

const element = ref(null);
const { animationReady, revealed } = useViewportReveal(element, 0.15);
</script>

<template>
    <component
        :is="as"
        ref="element"
        class="viewport-reveal"
        :class="{ 'is-ready': animationReady, 'is-revealed': revealed }"
        :style="{ '--reveal-delay': `${delay}ms` }"
    >
        <slot />
    </component>
</template>

<style scoped>
@media (prefers-reduced-motion: no-preference) {
    .viewport-reveal.is-ready {
        opacity: 0;
        transform: translateY(28px);
        transition: opacity 500ms ease-out, transform 650ms cubic-bezier(.22, 1, .36, 1);
    }

    .viewport-reveal.is-revealed,
    .viewport-reveal:focus-within {
        opacity: 1;
        transform: translateY(0);
        transition-delay: var(--reveal-delay);
    }
}
</style>
