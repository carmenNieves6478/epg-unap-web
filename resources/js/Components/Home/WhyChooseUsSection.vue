<script setup>
import AnimatedSectionHeading from '../UI/AnimatedSectionHeading.vue';
import WhyChooseUsIllustration from './WhyChooseUsIllustration.vue';
import InstitutionNumbers from './InstitutionNumbers.vue';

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
    <section aria-labelledby="why-choose-us-title">
        <div class="bg-surface py-16 sm:py-20 lg:py-24">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <header class="max-w-3xl text-left">
                    <p class="mb-4 text-sm font-semibold tracking-wide text-muted-text">
                        {{ content.eyebrow }}
                    </p>
                    <AnimatedSectionHeading
                        id="why-choose-us-title"
                        :title="content.title"
                        class="text-3xl leading-tight font-extrabold text-main sm:text-4xl"
                    />
                    <p class="mt-5 text-base leading-7 text-secondary-text">
                        {{ content.description }}
                    </p>
                </header>

                <ol class="mt-12 grid gap-12 md:grid-cols-3 md:gap-8 lg:mt-16 lg:gap-12">
                    <li v-for="(reason, index) in content.reasons" :key="reason.id" class="text-center">
                        <WhyChooseUsIllustration :kind="reason.id" class="mx-auto h-40 w-full max-w-72 lg:h-44" />
                        <span
                            class="mx-auto mt-5 flex size-8 items-center justify-center rounded-full text-sm font-semibold text-white"
                            :class="index % 2 === 0 ? 'bg-primary' : 'bg-accent'"
                            aria-hidden="true"
                        >
                            {{ index + 1 }}
                        </span>
                        <h3 class="mx-auto mt-5 max-w-sm text-xl leading-7 font-bold text-main">
                            {{ reason.title }}
                        </h3>
                        <p class="mx-auto mt-3 max-w-sm text-sm leading-7 text-secondary-text">
                            {{ reason.description }}
                        </p>
                    </li>
                </ol>
            </div>
        </div>

        <InstitutionNumbers :title="content.numbers_title" :statistics="content.statistics" />
    </section>
</template>
