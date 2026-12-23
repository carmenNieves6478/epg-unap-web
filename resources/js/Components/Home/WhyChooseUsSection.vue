<script setup>
import AnimatedSectionHeading from '../AnimatedSectionHeading.vue';

/**
 * @typedef {{ id: string, title: string, description: string }} Reason
 * @typedef {{ id: string, value: string, label: string }} Statistic
 * @typedef {{ eyebrow: string, title: string, description: string,
 * reasons: Reason[], numbers_title: string, numbers_description: string,
 * statistics: Statistic[] }} WhyChooseUsContent
 */
defineProps({
    content: {
        type: /** @type {import('vue').PropType<WhyChooseUsContent>} */ (Object),
        required: true,
    },
});
</script>

<template>
    <section class="bg-page py-16 sm:py-20 lg:py-24" aria-labelledby="why-choose-us-title">
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 sm:px-6 lg:grid-cols-2 lg:gap-16 lg:px-8">
            <div>
                <p class="mb-4 text-sm font-semibold tracking-wide text-primary">
                    {{ content.eyebrow }}
                </p>
                <AnimatedSectionHeading
                    id="why-choose-us-title"
                    :title="content.title"
                    class="max-w-xl text-3xl leading-tight font-extrabold text-main sm:text-4xl"
                />
                <p class="mt-5 max-w-xl text-base leading-7 text-secondary-text">
                    {{ content.description }}
                </p>

                <ul class="mt-8 space-y-6">
                    <li v-for="reason in content.reasons" :key="reason.id" class="flex gap-4">
                        <span class="mt-0.5 flex size-9 shrink-0 items-center justify-center rounded-full bg-accent-soft text-accent" aria-hidden="true">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m6 12 4 4 8-8" />
                            </svg>
                        </span>
                        <div>
                            <h3 class="text-base leading-6 font-bold text-main">{{ reason.title }}</h3>
                            <p class="mt-1 text-sm leading-6 text-secondary-text">{{ reason.description }}</p>
                        </div>
                    </li>
                </ul>
            </div>

            <div class="rounded-3xl bg-secondary p-6 text-white sm:p-10" aria-labelledby="institution-numbers-title">
                <span class="mb-6 block h-1 w-12 rounded-full bg-highlight" aria-hidden="true" />
                <h3 id="institution-numbers-title" class="text-2xl leading-tight font-bold sm:text-3xl">
                    {{ content.numbers_title }}
                </h3>
                <p class="mt-3 max-w-sm text-sm leading-6 text-white/80">{{ content.numbers_description }}</p>

                <dl class="mt-8 grid grid-cols-2 gap-x-4 gap-y-8 sm:gap-x-8 sm:gap-y-10">
                    <div v-for="statistic in content.statistics" :key="statistic.id" class="flex min-w-0 flex-col border-t border-white/20 pt-5">
                        <dt class="mt-2 text-sm leading-6 text-white/80">{{ statistic.label }}</dt>
                        <dd class="order-first m-0 font-display text-3xl leading-none font-extrabold tracking-tight tabular-nums text-white sm:text-4xl lg:text-5xl">
                            {{ statistic.value }}
                        </dd>
                    </div>
                </dl>
            </div>
        </div>
    </section>
</template>
