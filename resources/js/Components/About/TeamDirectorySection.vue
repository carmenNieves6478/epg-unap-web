<script setup>
import { computed, ref } from 'vue';
import AnimatedSectionHeading from '../UI/AnimatedSectionHeading.vue';
import ViewportReveal from '../UI/ViewportReveal.vue';

const props = defineProps({
    authorities: { type: Object, required: true },
    directory: { type: Object, required: true },
});

const selectedCategory = ref('all');
const searchQuery = ref('');

const categoryCounts = computed(() => {
    const counts = { all: props.authorities.items.length };
    for (const item of props.authorities.items) {
        counts[item.category] = (counts[item.category] || 0) + 1;
    }
    return counts;
});

function normalizeText(value) {
    return (value || '')
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .toLowerCase();
}

const filteredAuthorities = computed(() => {
    const q = normalizeText(searchQuery.value.trim());
    return props.authorities.items.filter((a) => {
        const matchesCat = selectedCategory.value === 'all' || a.category === selectedCategory.value;
        const matchesQuery =
            !q ||
            normalizeText(a.name).includes(q) ||
            normalizeText(a.role).includes(q) ||
            normalizeText(a.faculty).includes(q);
        return matchesCat && matchesQuery;
    });
});

function getInitials(name) {
    const cleaned = name.replace(/^(Dr\.|Dra\.|Mg\.|M\.Sc\.|Lic\.|Ing\.)\s*/i, '').trim();
    const parts = cleaned.split(/\s+/);
    return ((parts[0]?.[0] || '') + (parts[1]?.[0] || '')).toUpperCase();
}

function categoryBadgeClass(category) {
    switch (category) {
        case 'rector':
            return 'bg-primary text-white';
        case 'director':
            return 'bg-primary-dark text-white';
        case 'coordinator':
            return 'bg-accent text-white';
        default:
            return 'bg-primary-soft text-primary';
    }
}
</script>

<template>
    <section
        id="equipo"
        class="scroll-mt-24 bg-white py-16 lg:py-24"
        aria-labelledby="about-team-directory-title"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <ViewportReveal class="max-w-3xl">
                <p class="text-xs font-bold tracking-[0.18em] uppercase text-muted-text">
                    Gobierno universitario y gestión académica · 2027
                </p>
                <AnimatedSectionHeading
                    id="about-team-directory-title"
                    title="Nuestras Autoridades"
                    underline-color="#0D9488"
                    class="mt-2 font-display text-3xl font-extrabold tracking-tight text-primary sm:text-4xl"
                />
                <p class="mt-3 text-base leading-relaxed text-slate-600">
                    Autoridades universitarias, Dirección de la Escuela de Posgrado, Coordinaciones Académicas y Directores de las 19 Unidades de Posgrado vigentes según la Directiva Académica 2027.
                </p>
            </ViewportReveal>

            <!-- Pestañas tipo carpeta + buscador en la misma fila por encima del panel -->
            <div class="mt-8">
                <div class="flex flex-col gap-3 lg:flex-row lg:items-end lg:justify-between">
                    <div
                        role="tablist"
                        aria-label="Filtrar autoridades por nivel"
                        class="ml-3 flex flex-wrap items-end gap-1.5"
                    >
                        <button
                            v-for="cat in authorities.categories"
                            :key="cat.key"
                            type="button"
                            role="tab"
                            :aria-selected="selectedCategory === cat.key"
                            class="rounded-t-md px-4 py-2 font-display text-xs font-bold tracking-wide transition sm:text-sm"
                            :class="
                                selectedCategory === cat.key
                                    ? 'bg-primary text-white shadow-xs'
                                    : 'border border-b-0 border-slate-200 bg-slate-200/70 text-slate-700 hover:bg-slate-200 hover:text-primary'
                            "
                            @click="selectedCategory = cat.key"
                        >
                            {{ cat.label }}
                            <span class="ml-1 text-[11px] opacity-85">
                                ({{ categoryCounts[cat.key] || 0 }})
                            </span>
                        </button>
                    </div>

                    <div class="relative mb-2 w-full lg:mb-1.5 lg:w-72">
                        <svg
                            class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            aria-hidden="true"
                        >
                            <circle cx="11" cy="11" r="7" />
                            <path d="m21 21-4.35-4.35" stroke-linecap="round" />
                        </svg>
                        <input
                            v-model="searchQuery"
                            type="search"
                            placeholder="Buscar nombre o facultad..."
                            aria-label="Buscar autoridad por nombre o facultad"
                            class="w-full rounded-md border border-slate-300 bg-white py-2 pl-10 pr-3.5 text-sm text-slate-900 placeholder:text-slate-400 outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/15"
                        />
                    </div>
                </div>

                <!-- Panel contenedor blanco tipo carpeta -->
                <div class="rounded-md border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                    <!-- Grilla de Autoridades -->
                    <div
                        v-if="filteredAuthorities.length"
                        class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3"
                    >
                        <article
                            v-for="person in filteredAuthorities"
                            :key="`${person.name}-${person.faculty || person.role}`"
                            class="flex flex-col rounded-md border border-slate-200/90 bg-slate-50/50 p-5 transition hover:-translate-y-0.5 hover:border-primary/35 hover:bg-white hover:shadow-sm"
                        >
                            <div class="flex items-start gap-3.5">
                                <img
                                    v-if="person.photo"
                                    :src="person.photo"
                                    :alt="person.name"
                                    class="h-14 w-14 shrink-0 rounded-full border-2 border-primary-soft object-cover object-top"
                                    loading="lazy"
                                />
                                <div
                                    v-else
                                    class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-primary-soft font-display text-sm font-extrabold text-primary"
                                    aria-hidden="true"
                                >
                                    {{ getInitials(person.name) }}
                                </div>

                                <div class="min-w-0 flex-1">
                                    <span
                                        class="inline-block rounded-md px-2.5 py-0.5 text-[11px] font-semibold"
                                        :class="categoryBadgeClass(person.category)"
                                    >
                                        {{ person.categoryLabel }}
                                    </span>
                                    <h3 class="mt-1.5 font-display text-base font-bold leading-snug text-slate-900">
                                        {{ person.name }}
                                    </h3>
                                </div>
                            </div>

                            <p class="mt-3 text-sm font-medium text-slate-700">
                                {{ person.role }}
                                <span v-if="person.faculty" class="text-primary">
                                    — Facultad de {{ person.faculty }}
                                </span>
                            </p>

                            <p
                                v-if="person.description"
                                class="mt-2 text-justify text-xs leading-relaxed text-slate-600"
                            >
                                {{ person.description }}
                            </p>

                            <div
                                v-if="person.email"
                                class="mt-auto border-t border-slate-100 pt-3 text-xs"
                            >
                                <a
                                    :href="`mailto:${person.email}`"
                                    class="font-semibold text-primary underline underline-offset-2 hover:text-primary-dark"
                                >
                                    {{ person.email }}
                                </a>
                            </div>
                        </article>
                    </div>

                    <div
                        v-else
                        class="mt-5 rounded-md border border-dashed border-slate-300 bg-slate-50 px-6 py-10 text-center text-sm text-slate-600"
                    >
                        No se encontraron autoridades que coincidan con “{{ searchQuery }}”.
                    </div>
                </div>
            </div>

            <!-- Contacto central EPG -->
            <div class="mt-10 grid gap-4 rounded-lg border border-slate-200 bg-primary-soft/55 p-5 text-sm sm:grid-cols-3">
                <div>
                    <p class="text-xs font-bold tracking-wider uppercase text-muted-text">
                        Teléfono central
                    </p>
                    <p class="mt-1 font-semibold text-slate-900">
                        {{ directory.central.phone }}
                    </p>
                </div>
                <div>
                    <p class="text-xs font-bold tracking-wider uppercase text-muted-text">
                        Correo institucional
                    </p>
                    <a
                        :href="`mailto:${directory.central.email}`"
                        class="mt-1 inline-block font-semibold text-slate-900 underline underline-offset-4 hover:text-primary"
                    >
                        {{ directory.central.email }}
                    </a>
                </div>
                <div>
                    <p class="text-xs font-bold tracking-wider uppercase text-muted-text">
                        Dirección
                    </p>
                    <p class="mt-1 font-medium text-slate-800">
                        {{ directory.central.address }}
                    </p>
                </div>
            </div>
        </div>
    </section>
</template>
