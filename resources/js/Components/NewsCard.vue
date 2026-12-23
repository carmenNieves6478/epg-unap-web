<script setup>
/** @typedef {{ id: string, title: string, category: string, excerpt: string, image: string, image_alt: string, detail: string }} NewsItem */
defineProps({
    /** @type {import('vue').PropOptions<NewsItem>} */
    item: { type: Object, required: true },
});
</script>

<template>
    <article class="flex h-full flex-col overflow-hidden rounded-3xl bg-surface shadow-sm" data-ui="news-card">
        <div class="relative aspect-[16/11] overflow-hidden bg-muted-bg">
            <img :src="item.image" :alt="item.image_alt" loading="lazy" width="960" height="660" class="h-full w-full object-contain" />
        </div>
        <div class="flex flex-1 flex-col p-6">
            <p class="text-xs font-semibold tracking-wide text-accent">{{ item.category }}</p>
            <h3 class="mt-3 text-xl leading-snug font-bold text-main">{{ item.title }}</h3>
            <p class="mt-3 text-sm leading-6 text-secondary-text">{{ item.excerpt }}</p>
            <div class="mt-auto pt-6">
                <p class="mb-4 flex items-center gap-2 text-xs text-muted-text">
                    <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                        <rect x="4" y="3" width="16" height="18" rx="3" />
                        <path d="M8 8h8M8 12h8M8 16h5" />
                    </svg>
                    {{ item.detail }}
                </p>
                <a
                    :href="item.image"
                    target="_blank"
                    rel="noopener noreferrer"
                    :aria-label="`Ver afiche: ${item.title} (abre en otra pestaña)`"
                    class="inline-flex min-h-11 items-center gap-3 rounded-full bg-primary-soft px-5 py-2 text-sm font-semibold text-primary transition-colors hover:bg-primary hover:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-primary"
                >
                    Ver afiche
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" /></svg>
                </a>
            </div>
        </div>
    </article>
</template>
