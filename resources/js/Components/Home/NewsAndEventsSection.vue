<script setup>
import { computed, nextTick, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import AnimatedSectionHeading from '../AnimatedSectionHeading.vue';
import EventAgendaItem from '../EventAgendaItem.vue';
import NewsCard from '../NewsCard.vue';

const props = defineProps({
    content: { type: Object, required: true },
});

const track = ref(null);
const canGoBack = ref(false);
const canGoForward = ref(false);
const hasControls = computed(() => canGoBack.value || canGoForward.value);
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
    <section id="noticias-y-eventos" class="bg-muted-bg/60 py-16 sm:py-20 lg:py-24" aria-labelledby="news-events-title">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <header class="max-w-3xl">
                <p class="mb-4 text-sm font-semibold tracking-wide text-primary">{{ content.eyebrow }}</p>
                <AnimatedSectionHeading id="news-events-title" :title="content.title" class="text-3xl leading-tight font-extrabold text-main sm:text-4xl" />
                <p class="mt-5 text-base leading-7 text-secondary-text">{{ content.description }}</p>
            </header>

            <div class="mt-10 grid min-w-0 gap-8 lg:grid-cols-[minmax(0,2fr)_minmax(0,1fr)]">
                <div class="min-w-0">
                    <div class="mb-5 flex min-h-11 items-center justify-between gap-4">
                        <h3 id="latest-news-title" class="text-xl font-bold text-main">{{ content.news_title }}</h3>
                        <div v-show="hasControls" class="flex gap-2" role="group" aria-label="Recorrer noticias">
                            <button
                                v-for="control in [{ direction: -1, label: 'Noticias anteriores' }, { direction: 1, label: 'Más noticias' }]"
                                :key="control.direction"
                                type="button"
                                :aria-label="control.label"
                                aria-controls="news-track"
                                :disabled="control.direction < 0 ? !canGoBack : !canGoForward"
                                class="flex size-11 items-center justify-center rounded-full bg-accent text-white transition-colors hover:bg-accent-dark focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent disabled:cursor-default disabled:bg-subtle disabled:text-muted-text"
                                @click="moveNews(control.direction)"
                            >
                                <svg class="size-5" :class="{ 'rotate-180': control.direction < 0 }" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 12h16m-7-7 7 7-7 7" /></svg>
                            </button>
                        </div>
                    </div>
                    <ul id="news-track" ref="track" class="news-track" aria-labelledby="latest-news-title" @scroll.passive="updateControls">
                        <li v-for="item in content.news" :key="item.id" class="min-w-0 snap-start">
                            <NewsCard :item="item" />
                        </li>
                    </ul>
                    <p v-if="!content.news.length" class="rounded-3xl bg-surface p-6 text-sm text-secondary-text">Pronto compartiremos nuevas publicaciones de nuestra comunidad.</p>
                </div>

                <aside class="self-start rounded-3xl bg-surface p-6 sm:p-7" aria-labelledby="upcoming-events-title">
                    <div class="flex items-center gap-3">
                        <span class="flex size-11 shrink-0 items-center justify-center rounded-2xl bg-accent-soft text-accent" aria-hidden="true">
                            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="5" width="18" height="16" rx="3" /><path d="M7 3v4m10-4v4M3 11h18m-13 4h2m4 0h2m-8 3h2" /></svg>
                        </span>
                        <h3 id="upcoming-events-title" class="text-xl font-bold text-main">{{ content.agenda_title }}</h3>
                    </div>
                    <p class="mt-4 text-sm leading-6 text-secondary-text">{{ content.agenda_description }}</p>
                    <ul v-if="content.events.length" class="mt-4 divide-y divide-subtle">
                        <EventAgendaItem v-for="event in content.events" :key="event.id" :event="event" />
                    </ul>
                    <div v-else class="mt-6 rounded-2xl bg-page px-5 py-7">
                        <p class="font-semibold text-main">{{ content.agenda_empty_title }}</p>
                        <p class="mt-2 text-sm leading-6 text-secondary-text">{{ content.agenda_empty_description }}</p>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</template>

<style scoped>
.news-track {
    display: grid;
    grid-auto-flow: column;
    grid-auto-columns: 100%;
    gap: 1.5rem;
    overflow-x: auto;
    overscroll-behavior-x: contain;
    scroll-snap-type: x mandatory;
    scrollbar-width: thin;
    scrollbar-color: var(--color-subtle) transparent;
    padding: 2px 2px 1rem;
}

@media (min-width: 640px) {
    .news-track {
        grid-auto-columns: calc((100% - 1.5rem) / 2);
    }
}
</style>
