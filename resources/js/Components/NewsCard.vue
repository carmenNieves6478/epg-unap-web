<script setup>
/** @typedef {{ id: string, title: string, category: string, excerpt: string, image: string, image_alt: string, detail: string }} NewsItem */
defineProps({
    /** @type {import('vue').PropOptions<NewsItem>} */
    item: { type: Object, required: true },
});
</script>

<template>
    <article class="news-card flex h-full flex-col overflow-hidden bg-surface" data-ui="news-card">
        <div class="news-card-image relative h-40 shrink-0 overflow-hidden bg-surface">
            <img :src="item.image" :alt="item.image_alt" loading="lazy" width="960" height="660" class="h-full w-full object-contain" />
        </div>
        <div class="flex flex-1 flex-col p-4">
            <p class="text-xs font-semibold tracking-wide text-accent">{{ item.category }}</p>
            <h3 class="mt-2 text-base leading-snug font-semibold text-main">{{ item.title }}</h3>
            <p v-if="item.excerpt" class="mt-2 line-clamp-2 text-sm leading-5 text-secondary-text">{{ item.excerpt }}</p>
            <div class="mt-auto flex justify-end pt-2">
                <a
                    :href="item.image"
                    target="_blank"
                    rel="noopener noreferrer"
                    :aria-label="`Ver afiche: ${item.title} (abre en otra pestaña)`"
                    class="inline-flex min-h-11 items-center justify-center rounded-full bg-secondary px-4 text-sm font-medium text-white transition-colors hover:bg-accent focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-secondary"
                >
                    Ver más
                </a>
            </div>
        </div>
    </article>
</template>

<style scoped>
.news-card {
    border: 1px solid var(--color-card-border);
    border-radius: var(--radius-card);
    box-shadow: 6px 7px 0 var(--color-secondary);
}

.news-card-image {
    border-bottom: 1px solid var(--color-card-border);
}
</style>
