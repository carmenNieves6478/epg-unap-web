<script setup>
import { computed, nextTick, ref, watch } from 'vue';
import ProgramCard from './ProgramCard.vue';

const props = defineProps({
    basePath: { type: String, required: true },
    levelLabel: { type: String, default: 'Maestría' },
    programs: { type: Array, required: true },
    registrationDeadline: { type: String, required: true },
    perPage: { type: Number, default: 9 },
});

const searchQuery = ref('');
const selectedArea = ref('all');
const selectedModality = ref('all');
const currentPage = ref(1);
const catalog = ref(null);
const resultsSummary = ref(null);

function normalizeText(value) {
    return (value || '')
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .toLowerCase();
}

const areas = computed(() => {
    const counts = new Map();
    for (const p of props.programs) {
        counts.set(p.area, (counts.get(p.area) || 0) + 1);
    }
    return Array.from(counts.entries()).map(([area, count]) => ({
        value: area,
        label: `${area} (${count})`,
    }));
});

const modalities = computed(() => {
    const unique = new Set(props.programs.map((p) => p.modality).filter(Boolean));
    return Array.from(unique);
});

const hasActiveFilters = computed(
    () =>
        searchQuery.value.trim() !== '' ||
        selectedArea.value !== 'all' ||
        selectedModality.value !== 'all'
);

const filteredPrograms = computed(() => {
    const q = normalizeText(searchQuery.value.trim());
    return props.programs.filter((p) => {
        if (selectedArea.value !== 'all' && p.area !== selectedArea.value) return false;
        if (selectedModality.value !== 'all' && p.modality !== selectedModality.value) return false;
        if (!q) return true;
        const inTitle = normalizeText(p.full_title).includes(q) || normalizeText(p.name).includes(q);
        const inUnit = normalizeText(p.unit).includes(q);
        const inMentions = (p.mentions || []).some((m) => normalizeText(m.name).includes(q));
        return inTitle || inUnit || inMentions;
    });
});

const totalPages = computed(() => Math.max(1, Math.ceil(filteredPrograms.value.length / props.perPage)));

const paginatedPrograms = computed(() => {
    const start = (currentPage.value - 1) * props.perPage;
    return filteredPrograms.value.slice(start, start + props.perPage);
});

watch([searchQuery, selectedArea, selectedModality], () => {
    currentPage.value = 1;
});

async function goToPage(page) {
    if (page < 1 || page > totalPages.value || page === currentPage.value) return;
    currentPage.value = page;
    await nextTick();
    if (catalog.value) {
        const navbarHeight = document.querySelector('[data-site-navbar]')?.getBoundingClientRect().height || 0;
        const top = Math.max(0, catalog.value.getBoundingClientRect().top + window.scrollY - navbarHeight - 16);
        resultsSummary.value?.focus({ preventScroll: true });
        window.scrollTo({ top, behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth' });
    }
}

function clearFilters() {
    searchQuery.value = '';
    selectedArea.value = 'all';
    selectedModality.value = 'all';
}
</script>

<template>
    <section
        id="catalogo-programas"
        ref="catalog"
        class="scroll-mt-24 bg-white py-12 lg:py-16"
        aria-label="Catálogo de programas"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <!-- Barra limpia en una sola fila: Buscador + Área desplegable + Modalidad desplegable -->
            <div class="grid gap-3 md:grid-cols-12">
                <!-- Buscador -->
                <div class="relative" :class="modalities.length > 1 ? 'md:col-span-6' : 'md:col-span-9'">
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
                        placeholder="Nombre del programa, mención o facultad"
                        :aria-label="`Buscar ${levelLabel.toLowerCase()} por nombre, mención o facultad`"
                        class="h-12 w-full rounded-md border border-slate-300 bg-white pl-10 pr-4 text-sm text-slate-900 placeholder:text-slate-400 outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/15"
                    />
                </div>

                <!-- Desplegable Área -->
                <div class="relative md:col-span-3">
                    <select
                        v-model="selectedArea"
                        aria-label="Filtrar por área académica"
                        class="h-12 w-full appearance-none rounded-md border border-slate-300 bg-white pl-4 pr-10 text-sm font-medium text-slate-800 outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/15"
                    >
                        <option value="all">Área (Todas)</option>
                        <option
                            v-for="area in areas"
                            :key="area.value"
                            :value="area.value"
                        >
                            {{ area.label }}
                        </option>
                    </select>
                    <svg
                        class="pointer-events-none absolute right-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500"
                        viewBox="0 0 20 20"
                        fill="currentColor"
                        aria-hidden="true"
                    >
                        <path
                            fill-rule="evenodd"
                            d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z"
                            clip-rule="evenodd"
                        />
                    </svg>
                </div>

                <!-- Desplegable Modalidad -->
                <div v-if="modalities.length > 1" class="relative md:col-span-3">
                    <select
                        v-model="selectedModality"
                        aria-label="Filtrar por modalidad"
                        class="h-12 w-full appearance-none rounded-md border border-slate-300 bg-white pl-4 pr-10 text-sm font-medium text-slate-800 outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/15"
                    >
                        <option value="all">Modalidad (Todas)</option>
                        <option
                            v-for="mod in modalities"
                            :key="mod"
                            :value="mod"
                        >
                            {{ mod }}
                        </option>
                    </select>
                    <svg
                        class="pointer-events-none absolute right-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500"
                        viewBox="0 0 20 20"
                        fill="currentColor"
                        aria-hidden="true"
                    >
                        <path
                            fill-rule="evenodd"
                            d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z"
                            clip-rule="evenodd"
                        />
                    </svg>
                </div>
            </div>

            <!-- Estado de resultados + limpiar filtros -->
            <div class="mt-4 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500">
                <p ref="resultsSummary" tabindex="-1" role="status" aria-live="polite" aria-atomic="true" class="rounded-sm focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-main">
                    Mostrando
                    <span class="font-semibold text-slate-800">{{ paginatedPrograms.length }}</span>
                    de <span class="font-semibold text-slate-800">{{ filteredPrograms.length }}</span> programas
                    <span v-if="totalPages > 1">(Página {{ currentPage }} de {{ totalPages }})</span>
                </p>
                <button
                    v-if="hasActiveFilters"
                    type="button"
                    class="font-semibold text-primary underline underline-offset-4 transition hover:text-primary-dark"
                    @click="clearFilters"
                >
                    Limpiar filtros
                </button>
            </div>

            <!-- Grilla de programas (estilo NewsCard con imagen) -->
            <div
                v-if="paginatedPrograms.length"
                class="mt-6 grid gap-7 sm:grid-cols-2 lg:grid-cols-3"
            >
                <ProgramCard
                    v-for="program in paginatedPrograms"
                    :key="program.slug"
                    :program="program"
                    :base-path="basePath"
                    :registration-deadline="registrationDeadline"
                />
            </div>

            <div
                v-else
                class="mt-6 rounded-md border border-dashed border-slate-300 bg-slate-50 px-6 py-12 text-center text-sm text-slate-600"
            >
                No se encontraron programas con los filtros seleccionados.
            </div>

            <!-- Paginación estilo Home (píldora dividida con flechas) -->
            <nav
                v-if="totalPages > 1"
                aria-label="Paginación de programas"
                class="mt-12 flex flex-col items-center justify-center gap-2.5"
            >
                <div class="programs-pagination" role="group" aria-label="Recorrer páginas de programas">
                    <button
                        type="button"
                        aria-label="Página anterior"
                        :disabled="currentPage === 1"
                        class="programs-pagination-button"
                        @click="goToPage(currentPage - 1)"
                    >
                        <svg class="size-5 rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="m9 5 7 7-7 7" />
                        </svg>
                    </button>
                    <button
                        type="button"
                        aria-label="Página siguiente"
                        :disabled="currentPage === totalPages"
                        class="programs-pagination-button"
                        @click="goToPage(currentPage + 1)"
                    >
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="m9 5 7 7-7 7" />
                        </svg>
                    </button>
                </div>
                <p class="text-xs font-medium text-muted-text">
                    Página {{ currentPage }} de {{ totalPages }}
                </p>
            </nav>
        </div>
    </section>
</template>

<style scoped>
.programs-pagination {
    display: flex;
    overflow: hidden;
    border: 1px solid var(--color-subtle);
    border-radius: 999px;
    background: var(--color-surface);
    box-shadow: 0 2px 4px rgb(5 25 55 / 12%);
}

.programs-pagination-button {
    display: grid;
    width: 4rem;
    min-height: 3rem;
    place-items: center;
    color: var(--color-main);
    cursor: pointer;
    transition: background-color 150ms ease, color 150ms ease;
}

.programs-pagination-button + .programs-pagination-button {
    border-left: 1px solid var(--color-subtle);
}

.programs-pagination-button:hover:not(:disabled),
.programs-pagination-button:active:not(:disabled),
.programs-pagination-button:focus-visible:not(:disabled) {
    background: var(--color-primary);
    color: white;
}

.programs-pagination-button:focus-visible {
    outline: 2px solid white;
    outline-offset: -5px;
    border-radius: 999px;
}

.programs-pagination-button:disabled {
    color: var(--color-muted-text);
    opacity: 0.45;
    cursor: default;
}
</style>
