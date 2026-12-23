<script setup>
import { onBeforeUnmount, onMounted, ref } from 'vue';

defineProps({
    id: { type: String, required: true },
    title: { type: String, required: true },
});

const heading = ref(null);
const animationReady = ref(false);
const revealed = ref(false);
let observer;

onMounted(() => {
    if (
        !('IntersectionObserver' in window) ||
        window.matchMedia('(prefers-reduced-motion: reduce)').matches
    ) {
        return;
    }

    observer = new IntersectionObserver(([entry]) => {
        if (entry.isIntersecting) {
            revealed.value = true;
            observer.disconnect();
        }
    }, { threshold: 0.25 });

    animationReady.value = true;
    observer.observe(heading.value);
});

onBeforeUnmount(() => observer?.disconnect());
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
    height: clamp(9px, 1.2vw, 14px);
    margin-top: 0.35em;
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
        transition: clip-path 950ms cubic-bezier(0.22, 1, 0.36, 1) 200ms;
    }

    .is-revealed .animated-section-heading-text {
        opacity: 1;
        transform: translateX(0);
    }

    .is-revealed .animated-section-heading-brush {
        clip-path: inset(0);
    }
}
</style>
