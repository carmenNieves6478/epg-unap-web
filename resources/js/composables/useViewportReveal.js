import { onBeforeUnmount, onMounted, ref } from 'vue';

/** Reveal again after the element leaves the viewport in either direction. */
export function useViewportReveal(target, threshold = 0.2) {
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
            if (
                entry.isIntersecting &&
                (entry.intersectionRatio >= threshold ||
                    entry.boundingClientRect.height > window.innerHeight * 0.75)
            ) {
                revealed.value = true;
            } else if (!entry.isIntersecting) {
                revealed.value = false;
            }
        }, { threshold: [0, 0.01, threshold] });

        animationReady.value = true;
        observer.observe(target.value);
    });

    onBeforeUnmount(() => observer?.disconnect());

    return { animationReady, revealed };
}
