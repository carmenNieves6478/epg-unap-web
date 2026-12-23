<script setup>
/** @typedef {{ id: string, title: string, date: string, day: string, month: string, schedule: string, location: string, href?: string }} AgendaEvent */
defineProps({
    /** @type {import('vue').PropOptions<AgendaEvent>} */
    event: { type: Object, required: true },
});
</script>

<template>
    <li class="flex gap-4 py-5">
        <time :datetime="event.date" class="flex size-16 shrink-0 flex-col items-center justify-center rounded-2xl bg-primary-soft text-primary">
            <span class="text-2xl leading-none font-extrabold">{{ event.day }}</span>
            <span class="mt-1 text-xs font-semibold uppercase">{{ event.month }}</span>
        </time>
        <div class="min-w-0">
            <h4 class="text-base leading-snug font-bold text-main">
                <a v-if="event.href" :href="event.href" class="rounded hover:text-primary focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-primary">{{ event.title }}</a>
                <template v-else>{{ event.title }}</template>
            </h4>
            <p v-if="event.schedule" class="mt-2 text-sm text-secondary-text">{{ event.schedule }}</p>
            <p v-if="event.location" class="mt-1 text-xs leading-5 text-muted-text">{{ event.location }}</p>
        </div>
    </li>
</template>
