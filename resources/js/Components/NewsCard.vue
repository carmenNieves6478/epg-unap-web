<script setup>
/** @typedef {{ id: string, title: string, category: string, excerpt: string, image: string, image_alt: string, detail: string }} NewsItem */
defineProps({
    /** @type {import('vue').PropOptions<NewsItem>} */
    item: { type: Object, required: true },
});
</script>

<template>
    <article class="news-card flex h-full flex-col overflow-hidden rounded-3xl bg-surface" data-ui="news-card">
        <div class="news-card-image relative aspect-[16/10] overflow-hidden bg-surface">
            <img :src="item.image" :alt="item.image_alt" loading="lazy" width="960" height="660" class="h-full w-full object-contain" />
        </div>
        <div class="flex flex-1 flex-col p-6">
            <p class="text-xs font-semibold tracking-wide text-accent">{{ item.category }}</p>
            <h3 class="mt-3 text-xl leading-snug font-medium text-main">{{ item.title }}</h3>
            <p v-if="item.excerpt" class="mt-3 text-sm leading-6 text-secondary-text">{{ item.excerpt }}</p>
            <div class="mt-auto flex justify-end pt-6">
                <a
                    :href="item.image"
                    target="_blank"
                    rel="noopener noreferrer"
                    :aria-label="`Ver afiche: ${item.title} (abre en otra pestaña)`"
                    class="inline-flex size-12 items-center justify-center rounded-full bg-secondary text-white transition-colors hover:bg-accent focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-secondary"
                >
                    <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" /></svg>
                </a>
            </div>
        </div>
    </article>
</template>

<style scoped>
.news-card {
    border: 1px solid var(--color-secondary);
    box-shadow: 7px 9px 0 var(--color-secondary);
}

.news-card-image {
    border-bottom: 1px solid var(--color-secondary);
}
</style>
