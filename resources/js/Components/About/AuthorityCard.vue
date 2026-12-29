<script setup>
import { computed, ref, useId } from 'vue';

const props = defineProps({
    person: { type: Object, required: true },
});

const expanded = ref(false);
const detailsId = useId();
const hasDetails = computed(() => Boolean(props.person.description || props.person.email));
const initials = computed(() => {
    const name = props.person.name.replace(/^(Dr\.|Dra\.|Mg\.|M\.Sc\.|Lic\.|Ing\.)\s*/i, '').trim();
    const parts = name.split(/\s+/);
    return ((parts[0]?.[0] || '') + (parts[1]?.[0] || '')).toUpperCase();
});
const badgeClass = computed(() => ({
    rector: 'bg-primary text-white',
    director: 'bg-primary-dark text-white',
    coordinator: 'bg-accent text-white',
}[props.person.category] || 'bg-primary-soft text-primary'));
</script>

<template>
    <article class="flex flex-col rounded-md border border-slate-200/90 bg-slate-50/50 p-4 transition hover:border-primary/35 hover:bg-white hover:shadow-sm md:p-5 md:hover:-translate-y-0.5">
        <div class="relative" :class="{ 'pr-8 md:pr-0': hasDetails }">
            <div class="flex items-start gap-3.5">
                <img
                    v-if="person.photo"
                    :src="person.photo"
                    :alt="person.name"
                    class="hidden h-14 w-14 shrink-0 rounded-full border-2 border-primary-soft object-cover object-top md:block"
                    loading="lazy"
                />
                <div v-else class="hidden h-14 w-14 shrink-0 items-center justify-center rounded-full bg-primary-soft font-display text-sm font-extrabold text-primary md:flex" aria-hidden="true">
                    {{ initials }}
                </div>
                <div class="min-w-0 flex-1">
                    <span class="hidden rounded-md px-2.5 py-0.5 text-[11px] font-semibold md:inline-block" :class="badgeClass">
                        {{ person.categoryLabel }}
                    </span>
                    <h3 class="font-display text-base font-bold leading-snug text-main md:mt-1.5">{{ person.name }}</h3>
                </div>
            </div>
            <p class="mt-2 text-sm font-medium text-slate-700 md:mt-3">
                {{ person.role }}
                <span v-if="person.faculty" class="text-primary">— Facultad de {{ person.faculty }}</span>
            </p>
            <button
                v-if="hasDetails"
                type="button"
                class="absolute inset-0 min-h-11 rounded-sm text-main focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-main md:hidden"
                :aria-label="`${person.name}: ${expanded ? 'Ocultar detalles' : 'Ver detalles'}`"
                :aria-expanded="expanded"
                :aria-controls="detailsId"
                @click="expanded = !expanded"
            >
                <svg class="absolute top-1 right-0 size-4" :class="{ 'rotate-180': expanded }" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m6 9 6 6 6-6" /></svg>
            </button>
        </div>
        <div v-if="hasDetails" :id="detailsId" class="md:flex md:flex-1 md:flex-col" :class="expanded ? 'flex flex-col' : 'hidden'">
            <p v-if="person.description" class="mt-2 text-left text-xs leading-relaxed text-slate-600 sm:text-justify">{{ person.description }}</p>
            <div v-if="person.email" class="mt-auto border-t border-slate-100 pt-3 text-xs">
                <a :href="`mailto:${person.email}`" class="font-semibold text-primary underline underline-offset-2 hover:text-primary-dark">{{ person.email }}</a>
            </div>
        </div>
    </article>
</template>
