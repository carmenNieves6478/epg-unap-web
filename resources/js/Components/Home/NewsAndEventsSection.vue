<script setup>
import { nextTick, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import AnimatedSectionHeading from '../AnimatedSectionHeading.vue';
import NewsCard from '../NewsCard.vue';

const props = defineProps({
    content: { type: Object, required: true },
});

const controls = [
    { direction: -1, label: 'Noticias anteriores' },
    { direction: 1, label: 'Más noticias' },
];
const track = ref(null);
const canGoBack = ref(false);
const canGoForward = ref(false);
let resizeObserver;

function updateControls() {
    if (!track.value) return;
    const { scrollLeft, scrollWidth, clientWidth } = track.value;
    canGoBack.value = scrollLeft > 2;
    canGoForward.value = scrollLeft + clientWidth < scrollWidth - 2;
}

function moveNews(direction) {
    if (!track.value) return;
    const card = track.value.firstElementChild;
    if (!card) return;
    const gap = parseFloat(getComputedStyle(track.value).columnGap) || 0;
    track.value.scrollBy({
        left: direction * (card.getBoundingClientRect().width + gap),
        behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth',
    });
}

watch(() => props.content.news, async () => {
    await nextTick();
    updateControls();
});

onMounted(() => {
    updateControls();
    resizeObserver = new ResizeObserver(updateControls);
    resizeObserver.observe(track.value);
});

onBeforeUnmount(() => resizeObserver?.disconnect());
</script>

<template>
    <section id="noticias-y-eventos" class="news-section py-16 sm:py-20 lg:py-24" aria-labelledby="news-events-title">
        <div class="news-layout mx-auto max-w-[1440px] px-4 sm:px-6 lg:px-10">
            <header class="news-introduction">
                <p class="mb-4 text-sm font-semibold tracking-wide text-white/80">{{ content.eyebrow }}</p>
                <AnimatedSectionHeading id="news-events-title" :title="content.title" class="text-3xl leading-tight font-extrabold text-white sm:text-4xl lg:text-5xl" />
                <p class="mt-6 text-base leading-7 text-white/90">{{ content.description }}</p>
            </header>

            <div class="min-w-0">
                <ul id="news-track" ref="track" class="news-track" aria-labelledby="news-events-title" @scroll.passive="updateControls">
                    <li v-for="item in content.news" :key="item.id" class="min-w-0 snap-start">
                        <NewsCard :item="item" />
                    </li>
                </ul>
                <p v-if="!content.news.length" class="rounded-3xl bg-surface p-6 text-sm text-secondary-text">Pronto compartiremos nuevas publicaciones de nuestra comunidad.</p>
                <div v-if="content.news.length > 1" class="mt-7 flex justify-center">
                    <div class="news-pagination" role="group" aria-label="Recorrer noticias">
                        <button
                            v-for="control in controls"
                            :key="control.direction"
                            type="button"
                            :aria-label="control.label"
                            aria-controls="news-track"
                            :disabled="control.direction < 0 ? !canGoBack : !canGoForward"
                            class="news-pagination-button"
                            @click="moveNews(control.direction)"
                        >
                            <svg class="size-5" :class="{ 'rotate-180': control.direction < 0 }" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m9 5 7 7-7 7" /></svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<style scoped>
.news-section {
    position: relative;
    isolation: isolate;
    background-color: var(--color-accent);
}

.news-section::before {
    position: absolute;
    z-index: 0;
    inset: 0;
    content: '';
    pointer-events: none;
    opacity: 0.65;
    background-image: url('../../../images/news-grain-texture.png');
    background-size: 477px 216px;
    mix-blend-mode: luminosity;
}

.news-layout {
    position: relative;
    z-index: 1;
    display: grid;
    gap: 2.5rem;
}

.news-section::after {
    position: absolute;
    z-index: 2;
    inset-inline: 0;
    top: -1px;
    height: 24px;
    content: '';
    pointer-events: none;
    background: var(--color-page);
    mask: url('../../../images/catalog-paper-edge.svg') center / 100% 100% no-repeat;
    transform: rotate(180deg);
}

.news-introduction {
    align-self: center;
    max-width: 34rem;
}

.news-track {
    display: grid;
    grid-auto-flow: column;
    grid-auto-columns: calc(100% - 1rem);
    gap: 1.5rem;
    overflow-x: auto;
    overscroll-behavior-x: contain;
    scroll-snap-type: x mandatory;
    scrollbar-width: none;
    padding: 2px 12px 14px 2px;
}

.news-track::-webkit-scrollbar {
    display: none;
}

.news-pagination {
    display: flex;
    overflow: hidden;
    border: 1px solid var(--color-subtle);
    border-radius: 999px;
    background: var(--color-surface);
    box-shadow: 0 2px 4px rgb(5 25 55 / 12%);
}

.news-pagination-button {
    display: grid;
    width: 4rem;
    min-height: 3rem;
    place-items: center;
    color: var(--color-main);
    cursor: pointer;
    transition: background-color 150ms ease, color 150ms ease;
}

.news-pagination-button + .news-pagination-button {
    border-left: 1px solid var(--color-subtle);
}

.news-pagination-button:hover:not(:disabled),
.news-pagination-button:active:not(:disabled),
.news-pagination-button:focus-visible:not(:disabled) {
    background: var(--color-secondary);
    color: white;
}

.news-pagination-button:focus-visible {
    outline: 2px solid white;
    outline-offset: -5px;
    border-radius: 999px;
}

.news-pagination-button:disabled {
    color: var(--color-muted-text);
    opacity: 0.45;
    cursor: default;
}

@media (min-width: 640px) {
    .news-track {
        grid-auto-columns: calc((100% - 1.5rem) / 2);
    }
}

@media (min-width: 1024px) {
    .news-layout {
        grid-template-columns: minmax(0, 0.85fr) minmax(0, 2fr);
        gap: 3.5rem;
    }
}
</style>
