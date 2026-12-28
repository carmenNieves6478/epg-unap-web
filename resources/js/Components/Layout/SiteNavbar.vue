<script setup>
import { onBeforeUnmount, onMounted, ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { usePaletteTheme } from '../../composables/usePaletteTheme';

const page = usePage();
const { palette, togglePalette } = usePaletteTheme();
const navRoot = ref(null);
const openDesktopMenu = ref(null);
const pinnedDesktopMenu = ref(null);
const openDesktopSubgroup = ref(null);
const mobileOpen = ref(false);
const openMobileAccordion = ref(null);
const openMobileSubgroup = ref(null);
const mobileServicesOpen = ref(false);
const isScrolled = ref(false);
const searchQuery = ref('');
let closeTimer = null;

// Sub-barra superior (Nivel 2)
const serviceItems = [
    { label: 'Aula Virtual', href: '#' },
    { label: 'PILAR EPG', href: '#' },
    { label: 'Biblioteca', href: '#' },
    { label: 'Mesa de Partes', href: '#' },
];

const utilityLinks = [
    { label: 'Investigación', href: '/investigacion' },
    { label: 'Revista', href: '/revista' },
    { label: 'Documentos', href: '/documentos' },
    { label: 'Contacto', href: '/contacto' },
];

// Barra principal (Nivel 1 — 7 ítems)
const mainNav = [
    {
        key: 'nosotros',
        label: 'Nosotros',
        items: [
            { label: 'Presentación', href: '/presentacion' },
            { label: 'Visión y Misión', href: '/mision-vision' },
            {
                groupLabel: 'Equipo de trabajo',
                children: [
                    { label: 'Autoridades', href: '/autoridades' },
                    { label: 'Equipo administrativo', href: '/equipo-administrativo' },
                    { label: 'Directorio de programas', href: '/directorio' },
                ],
            },
            { label: 'Convenios', href: '/convenios' },
        ],
    },
    { key: 'maestrias', label: 'Maestrías', href: '/maestrias' },
    { key: 'doctorados', label: 'Doctorados', href: '/doctorados' },
    { key: 'continua', label: 'Educación Continua', href: '/programa-educacion-continua' },
    {
        key: 'admision',
        label: 'Admisión',
        items: [
            { label: 'Convocatoria 2027', href: '/convocatoria-admision-2027' },
            { label: 'Reglamento de Admisión 2027', href: '/reglamento-admision-2027' },
            { label: 'Cuadro de Vacantes', href: '/cuadro-vacantes-2027' },
            { label: 'Resultados', href: '/resultados-admision-2027' },
        ],
    },
    {
        key: 'estudiante',
        label: 'Estudiante',
        items: [
            { label: 'Directiva Académica', href: '/directiva-academica' },
            { label: 'Cronograma Académico', href: '/cronograma-academico' },
            { label: 'Inducción Académica', href: '/induccion-academica' },
            { label: 'Trámites y Obtención de Grado', href: '/obtencion-grado' },
            { label: 'Información Económica', href: '/informacion-economica' },
            { label: 'Comunidad', href: '/comunidad' },
        ],
    },
    {
        key: 'idiomas',
        label: 'Idiomas',
        items: [
            { label: 'Cursos', href: '/cursos-idiomas' },
            { label: 'Examen de Suficiencia', href: '/examen-suficiencia' },
        ],
    },
];

function isUrlActive(href) {
    if (!href || href === '#') return false;
    const current = page.url.split('?')[0];
    return current === href || (href !== '/' && current.startsWith(`${href}/`));
}

function isNavItemActive(item) {
    if (item.href) return isUrlActive(item.href);
    return (item.items || []).some((sub) =>
        sub.children ? sub.children.some((child) => isUrlActive(child.href)) : isUrlActive(sub.href)
    );
}

function openOnHover(key) {
    if (closeTimer) {
        clearTimeout(closeTimer);
        closeTimer = null;
    }
    if (!pinnedDesktopMenu.value) {
        openDesktopMenu.value = key;
    }
}

function scheduleClose(key) {
    if (pinnedDesktopMenu.value === key) return;
    if (closeTimer) clearTimeout(closeTimer);
    closeTimer = setTimeout(() => {
        if (openDesktopMenu.value === key && pinnedDesktopMenu.value !== key) {
            openDesktopMenu.value = null;
        }
        closeTimer = null;
    }, 120);
}

function toggleDesktopClick(key) {
    if (closeTimer) {
        clearTimeout(closeTimer);
        closeTimer = null;
    }
    if (pinnedDesktopMenu.value === key) {
        pinnedDesktopMenu.value = null;
        openDesktopMenu.value = null;
    } else {
        pinnedDesktopMenu.value = key;
        openDesktopMenu.value = key;
    }
}

function closeAll() {
    if (closeTimer) {
        clearTimeout(closeTimer);
        closeTimer = null;
    }
    openDesktopMenu.value = null;
    pinnedDesktopMenu.value = null;
    openDesktopSubgroup.value = null;
    mobileOpen.value = false;
    mobileServicesOpen.value = false;
}

function toggleAccordion(key) {
    openMobileAccordion.value = openMobileAccordion.value === key ? null : key;
}

function submitSearch() {
    const q = searchQuery.value.trim();
    if (!q) return;
    console.log('Buscar:', q);
}

function handleOutsideClick(event) {
    if (navRoot.value && !navRoot.value.contains(event.target)) {
        openDesktopMenu.value = null;
        pinnedDesktopMenu.value = null;
    }
}

let navbarResizeObserver = null;

function syncNavbarHeight() {
    if (!isScrolled.value && !mobileOpen.value && navRoot.value) {
        document.documentElement.style.setProperty(
            '--site-navbar-height',
            `${navRoot.value.offsetHeight}px`
        );
    }
}

function handleScroll() {
    isScrolled.value = window.scrollY > 24;
}

onMounted(() => {
    document.addEventListener('pointerdown', handleOutsideClick);
    window.addEventListener('scroll', handleScroll, { passive: true });
    handleScroll();
    syncNavbarHeight();
    if (typeof ResizeObserver !== 'undefined' && navRoot.value) {
        navbarResizeObserver = new ResizeObserver(() => syncNavbarHeight());
        navbarResizeObserver.observe(navRoot.value);
    } else {
        window.addEventListener('resize', syncNavbarHeight, { passive: true });
    }
});
onBeforeUnmount(() => {
    if (closeTimer) clearTimeout(closeTimer);
    navbarResizeObserver?.disconnect();
    document.removeEventListener('pointerdown', handleOutsideClick);
    window.removeEventListener('scroll', handleScroll);
    window.removeEventListener('resize', syncNavbarHeight);
});
</script>

<template>
    <header
        ref="navRoot"
        class="sticky top-0 z-40 border-b border-white/10 text-white shadow-sm backdrop-blur-md transition-colors duration-200"
        :class="isScrolled ? 'bg-primary/92' : 'bg-primary/72'"
        @keydown.escape="
            openDesktopMenu = null;
            pinnedDesktopMenu = null;
        "
    >
        <!-- NIVEL 2: Sub-barra superior (solo escritorio >= xl, se oculta al hacer scroll) -->
        <div
            v-show="!isScrolled"
            class="hidden border-b border-white/15 bg-primary-dark/65 xl:block"
        >
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-6 py-2 text-[13px]">
                <div class="flex items-center gap-2">
                    <span class="mr-2 text-xs font-bold tracking-wider uppercase text-white">
                        Accesos
                    </span>

                    <div
                        class="relative"
                        @mouseenter="openOnHover('servicios')"
                        @mouseleave="scheduleClose('servicios')"
                    >
                        <button
                            type="button"
                            class="flex items-center gap-1 rounded-md px-3 py-1.5 font-medium transition-colors"
                            :class="
                                openDesktopMenu === 'servicios'
                                    ? 'bg-white/25 text-white'
                                    : 'bg-white/15 text-white hover:bg-white/25'
                            "
                            :aria-expanded="openDesktopMenu === 'servicios'"
                            @click="toggleDesktopClick('servicios')"
                        >
                            Servicios
                            <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path
                                    fill-rule="evenodd"
                                    d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z"
                                    clip-rule="evenodd"
                                />
                            </svg>
                        </button>
                        <div
                            v-show="openDesktopMenu === 'servicios'"
                            class="absolute left-0 top-full z-50 w-48 pt-1.5"
                        >
                            <div class="rounded-xl rounded-tl-none border border-white/15 bg-primary-dark p-2 shadow-xl">
                                <a
                                    v-for="item in serviceItems"
                                    :key="item.label"
                                    :href="item.href"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="group block px-3 py-2 text-[13px] font-medium text-white/90 transition-colors hover:text-white"
                                    @click="closeAll"
                                >
                                    <span class="relative inline-block py-0.5">
                                        {{ item.label }}
                                        <span
                                            class="pointer-events-none absolute inset-x-0 bottom-0 h-[1.5px] origin-center scale-x-0 rounded-full bg-white transition-transform duration-200 ease-out group-hover:scale-x-100"
                                        />
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <Link
                        v-for="item in utilityLinks"
                        :key="item.href"
                        :href="item.href"
                        :aria-current="isUrlActive(item.href) ? 'page' : undefined"
                        class="rounded-md px-3 py-1.5 font-medium transition-colors"
                        :class="
                            isUrlActive(item.href)
                                ? 'bg-white/25 text-white ring-1 ring-white/30'
                                : 'bg-white/15 text-white hover:bg-white/25'
                        "
                    >
                        {{ item.label }}
                    </Link>
                </div>

                <div class="flex items-center gap-2.5">
                    <form class="relative flex items-center" @submit.prevent="submitSearch">
                        <svg
                            class="pointer-events-none absolute left-3.5 h-4 w-4 text-white/90"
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
                            placeholder="¿En qué podemos ayudarte?"
                            aria-label="Buscar en el sitio"
                            class="w-64 rounded-full border border-white/20 bg-white/15 py-1.5 pl-10 pr-4 text-[13px] text-white placeholder:text-white/85 outline-none transition focus:border-white/50 focus:bg-white/20"
                        />
                    </form>

                    <button
                        type="button"
                        class="inline-flex items-center gap-1.5 rounded-full border border-white/25 bg-white/10 px-2.5 py-1.5 text-xs font-medium text-white transition hover:bg-white/20"
                        :title="palette === 'maroon' ? 'Cambiar a Azul Noche' : 'Cambiar a Granate'"
                        :aria-label="palette === 'maroon' ? 'Cambiar paleta a Azul Noche' : 'Cambiar paleta a Granate'"
                        @click="togglePalette"
                    >
                        <span
                            class="h-3 w-3 rounded-full border border-white/70"
                            :style="{ backgroundColor: palette === 'maroon' ? '#051937' : '#8C1515' }"
                            aria-hidden="true"
                        />
                        <span>{{ palette === 'maroon' ? 'Azul' : 'Granate' }}</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- NIVEL 1: Barra principal -->
        <div
            class="mx-auto flex max-w-7xl items-center justify-between gap-3 px-4 transition-all duration-200 sm:px-6"
            :class="isScrolled ? 'py-2' : 'py-3'"
        >
            <Link href="/" class="flex shrink-0 items-center gap-2.5" @click="closeAll">
                <img
                    src="/images/logo.png"
                    alt="Logo EPG UNA Puno"
                    class="w-auto shrink-0 object-contain transition-all duration-200"
                    :class="isScrolled ? 'h-9' : 'h-11'"
                />
                <div class="leading-none text-white">
                    <span class="block font-display text-[9px] font-bold tracking-[0.18em] uppercase text-white/90">
                        Escuela de
                    </span>
                    <span class="block font-display text-base font-extrabold italic tracking-tight uppercase text-white sm:text-lg">
                        Posgrado
                    </span>
                    <span class="mt-0.5 block font-sans text-[10px] font-semibold tracking-[0.26em] uppercase text-white/95">
                        UNA Puno
                    </span>
                </div>
            </Link>

            <!-- Menú principal (escritorio >= xl para que los 7 ítems no se aprieten) -->
            <nav class="hidden items-center gap-1 xl:flex" aria-label="Navegación principal">
                <template v-for="item in mainNav" :key="item.key">
                    <Link
                        v-if="!item.items"
                        :href="item.href"
                        :aria-current="isNavItemActive(item) ? 'page' : undefined"
                        class="group relative whitespace-nowrap px-2.5 py-2 text-[15px] font-medium transition-colors"
                        :class="
                            isNavItemActive(item)
                                ? 'font-semibold text-white'
                                : 'text-white/95 hover:text-white'
                        "
                    >
                        {{ item.label }}
                        <span
                            class="pointer-events-none absolute inset-x-2.5 bottom-1 h-0.5 origin-center rounded-full bg-white transition-transform duration-200 ease-out"
                            :class="
                                isNavItemActive(item)
                                    ? 'scale-x-100'
                                    : 'scale-x-0 group-hover:scale-x-100'
                            "
                        />
                    </Link>

                    <div
                        v-else
                        class="relative"
                        @mouseenter="openOnHover(item.key)"
                        @mouseleave="scheduleClose(item.key)"
                    >
                        <button
                            type="button"
                            class="group relative flex items-center gap-1.5 whitespace-nowrap px-2.5 py-2 text-[15px] font-medium transition-colors"
                            :class="
                                isNavItemActive(item) || openDesktopMenu === item.key
                                    ? 'font-semibold text-white'
                                    : 'text-white/95 hover:text-white'
                            "
                            :aria-current="isNavItemActive(item) ? 'page' : undefined"
                            :aria-expanded="openDesktopMenu === item.key"
                            @click="toggleDesktopClick(item.key)"
                        >
                            <span>{{ item.label }}</span>
                            <span
                                v-if="item.key === 'admision'"
                                class="rounded bg-white/15 px-1.5 py-0.5 text-[10px] font-bold tracking-wide text-white"
                            >
                                2027
                            </span>
                            <svg
                                class="h-3.5 w-3.5 transition-transform duration-200"
                                :class="
                                    openDesktopMenu === item.key
                                        ? 'rotate-180 text-white'
                                        : 'text-white/85 group-hover:text-white'
                                "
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
                            <span
                                class="pointer-events-none absolute inset-x-2.5 bottom-1 h-0.5 origin-center rounded-full bg-white transition-transform duration-200 ease-out"
                                :class="
                                    isNavItemActive(item) || openDesktopMenu === item.key
                                        ? 'scale-x-100'
                                        : 'scale-x-0 group-hover:scale-x-100'
                                "
                            />
                        </button>

                        <div
                            v-show="openDesktopMenu === item.key"
                            class="absolute top-full z-50 w-64 pt-1.5"
                            :class="item.key === 'idiomas' ? 'right-0' : 'left-0'"
                        >
                            <div
                                class="rounded-xl border border-white/15 bg-primary p-2 shadow-xl"
                                :class="item.key === 'idiomas' ? 'rounded-tr-none' : 'rounded-tl-none'"
                            >
                                <template v-for="(sub, idx) in item.items" :key="sub.href || idx">
                                <!-- Subgrupo desplegable (Equipo de trabajo) -->
                                <div v-if="sub.children">
                                    <button
                                        type="button"
                                        class="group flex w-full items-center justify-between px-3 py-1.5 text-left text-sm transition-colors"
                                        :class="
                                            openDesktopSubgroup === sub.groupLabel
                                                ? 'font-semibold text-white'
                                                : 'text-white/90 hover:text-white'
                                        "
                                        :aria-expanded="openDesktopSubgroup === sub.groupLabel"
                                        @click.stop="
                                            openDesktopSubgroup =
                                                openDesktopSubgroup === sub.groupLabel
                                                    ? null
                                                    : sub.groupLabel
                                        "
                                    >
                                        <span class="relative inline-block py-0.5">
                                            {{ sub.groupLabel }}
                                            <span
                                                class="pointer-events-none absolute inset-x-0 bottom-0 h-[1.5px] origin-center rounded-full bg-white transition-transform duration-200 ease-out"
                                                :class="
                                                    openDesktopSubgroup === sub.groupLabel
                                                        ? 'scale-x-100'
                                                        : 'scale-x-0 group-hover:scale-x-100'
                                                "
                                            />
                                        </span>
                                        <svg
                                            class="h-3.5 w-3.5 text-white/75 transition-transform duration-150 group-hover:text-white"
                                            :class="{
                                                'rotate-180 text-white':
                                                    openDesktopSubgroup === sub.groupLabel,
                                            }"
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
                                    </button>
                                    <div
                                        v-show="openDesktopSubgroup === sub.groupLabel"
                                        class="mt-0.5 space-y-0.5 pl-3"
                                    >
                                        <Link
                                            v-for="child in sub.children"
                                            :key="child.href"
                                            :href="child.href"
                                            class="group block py-1 pl-3 pr-3 text-[13px] transition-colors"
                                            :class="
                                                isUrlActive(child.href)
                                                    ? 'font-semibold text-white'
                                                    : 'text-white/85 hover:text-white'
                                            "
                                            @click="closeAll"
                                        >
                                            <span class="relative inline-block py-0.5">
                                                {{ child.label }}
                                                <span
                                                    class="pointer-events-none absolute inset-x-0 bottom-0 h-[1.5px] origin-center rounded-full bg-white transition-transform duration-200 ease-out"
                                                    :class="
                                                        isUrlActive(child.href)
                                                            ? 'scale-x-100'
                                                            : 'scale-x-0 group-hover:scale-x-100'
                                                    "
                                                />
                                            </span>
                                        </Link>
                                    </div>
                                </div>

                                    <Link
                                        v-else
                                        :href="sub.href"
                                        class="group block px-3 py-1.5 text-sm transition-colors"
                                        :class="
                                            isUrlActive(sub.href)
                                                ? 'font-semibold text-white'
                                                : 'text-white/90 hover:text-white'
                                        "
                                        @click="closeAll"
                                    >
                                        <span class="relative inline-block py-0.5">
                                            {{ sub.label }}
                                            <span
                                                class="pointer-events-none absolute inset-x-0 bottom-0 h-[1.5px] origin-center rounded-full bg-white transition-transform duration-200 ease-out"
                                                :class="
                                                    isUrlActive(sub.href)
                                                        ? 'scale-x-100'
                                                        : 'scale-x-0 group-hover:scale-x-100'
                                                "
                                            />
                                        </span>
                                    </Link>
                                </template>
                            </div>
                        </div>
                    </div>
                </template>
            </nav>

            <!-- Paleta + Hamburguesa móvil/tablet (< xl) -->
            <div class="flex shrink-0 items-center gap-2 xl:hidden">
                <button
                    type="button"
                    class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-lg border border-white/30 p-2 text-white transition hover:bg-primary-dark"
                    :title="palette === 'maroon' ? 'Cambiar a Azul Noche' : 'Cambiar a Granate'"
                    :aria-label="palette === 'maroon' ? 'Cambiar paleta a Azul Noche' : 'Cambiar paleta a Granate'"
                    @click="togglePalette"
                >
                    <span
                        class="h-4 w-4 rounded-full border-2 border-white/80"
                        :style="{ backgroundColor: palette === 'maroon' ? '#051937' : '#8C1515' }"
                        aria-hidden="true"
                    />
                </button>
                <button
                    type="button"
                    class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-lg border border-white/30 p-2 text-white transition hover:bg-primary-dark"
                    :aria-label="mobileOpen ? 'Cerrar menú' : 'Abrir menú'"
                    :aria-expanded="mobileOpen"
                    @click="mobileOpen = !mobileOpen"
                >
                    <svg v-if="!mobileOpen" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg v-else class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- MÓVIL / TABLET (< xl) -->
        <div
            v-show="mobileOpen"
            class="max-h-[calc(100vh-4.5rem)] overflow-y-auto border-t border-white/15 bg-primary px-4 py-4 text-white xl:hidden"
        >
            <form class="relative mb-3" @submit.prevent="submitSearch">
                <svg
                    class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-white/85"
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
                    placeholder="¿En qué podemos ayudarte?"
                    aria-label="Buscar en el sitio"
                    class="min-h-[44px] w-full rounded-full border border-white/20 bg-white/15 py-2.5 pl-10 pr-4 text-sm text-white placeholder:text-white/80 outline-none transition focus:border-white/50 focus:bg-white/20"
                />
            </form>

            <div class="space-y-0.5">
                <template v-for="item in mainNav" :key="item.key">
                    <Link
                        v-if="!item.items"
                        :href="item.href"
                        :aria-current="isNavItemActive(item) ? 'page' : undefined"
                        class="group flex min-h-[44px] items-center rounded-lg px-3 py-2 text-sm font-semibold transition-colors hover:bg-white/10"
                        :class="
                            isNavItemActive(item)
                                ? 'text-white'
                                : 'text-white/95 hover:text-white'
                        "
                        @click="closeAll"
                    >
                        <span class="relative inline-block py-0.5">
                            {{ item.label }}
                            <span
                                class="pointer-events-none absolute inset-x-0 bottom-0 h-[1.5px] origin-center rounded-full bg-white transition-transform duration-200 ease-out"
                                :class="
                                    isNavItemActive(item)
                                        ? 'scale-x-100'
                                        : 'scale-x-0 group-hover:scale-x-100'
                                "
                            />
                        </span>
                    </Link>

                    <div v-else>
                        <button
                            type="button"
                            class="flex min-h-[44px] w-full items-center justify-between rounded-lg px-3 py-2 text-left text-sm font-semibold transition-colors hover:bg-white/10"
                            :class="
                                isNavItemActive(item)
                                    ? 'text-white'
                                    : 'text-white/95'
                            "
                            :aria-current="isNavItemActive(item) ? 'page' : undefined"
                            :aria-expanded="openMobileAccordion === item.key"
                            @click="toggleAccordion(item.key)"
                        >
                            <span class="flex items-center gap-2">
                                <span>{{ item.label }}</span>
                                <span
                                    v-if="item.key === 'admision'"
                                    class="rounded bg-white/15 px-1.5 py-0.5 text-[10px] font-bold tracking-wide text-white"
                                >
                                    2027
                                </span>
                            </span>
                            <span class="text-sm font-medium text-white/80">
                                {{ openMobileAccordion === item.key ? '−' : '+' }}
                            </span>
                        </button>
                        <div
                            v-show="openMobileAccordion === item.key"
                            class="mt-0.5 space-y-0.5 pl-4"
                        >
                            <template v-for="(sub, idx) in item.items" :key="sub.href || idx">
                                <div v-if="sub.children">
                                    <button
                                        type="button"
                                        class="flex min-h-[44px] w-full items-center justify-between rounded-lg px-3 py-2 text-left text-sm text-white/90 transition hover:bg-white/10 hover:text-white"
                                        :aria-expanded="openMobileSubgroup === sub.groupLabel"
                                        @click="
                                            openMobileSubgroup =
                                                openMobileSubgroup === sub.groupLabel
                                                    ? null
                                                    : sub.groupLabel
                                        "
                                    >
                                        <span>{{ sub.groupLabel }}</span>
                                        <span class="text-xs text-white/75">
                                            {{ openMobileSubgroup === sub.groupLabel ? '−' : '+' }}
                                        </span>
                                    </button>
                                    <div
                                        v-show="openMobileSubgroup === sub.groupLabel"
                                        class="mt-0.5 space-y-0.5 pl-4"
                                    >
                                        <Link
                                            v-for="child in sub.children"
                                            :key="child.href"
                                            :href="child.href"
                                            :aria-current="isUrlActive(child.href) ? 'page' : undefined"
                                            class="group flex min-h-[44px] items-center rounded-lg pl-3 pr-3 text-sm transition-colors hover:bg-white/10"
                                            :class="
                                                isUrlActive(child.href)
                                                    ? 'font-semibold text-white'
                                                    : 'text-white/85 hover:text-white'
                                            "
                                            @click="closeAll"
                                        >
                                            <span class="relative inline-block py-0.5">
                                                {{ child.label }}
                                                <span
                                                    class="pointer-events-none absolute inset-x-0 bottom-0 h-[1.5px] origin-center rounded-full bg-white transition-transform duration-200 ease-out"
                                                    :class="
                                                        isUrlActive(child.href)
                                                            ? 'scale-x-100'
                                                            : 'scale-x-0 group-hover:scale-x-100'
                                                    "
                                                />
                                            </span>
                                        </Link>
                                    </div>
                                </div>
                                <Link
                                    v-else
                                    :href="sub.href"
                                    :aria-current="isUrlActive(sub.href) ? 'page' : undefined"
                                    class="group flex min-h-[44px] items-center rounded-lg px-3 py-2 text-sm transition-colors hover:bg-white/10"
                                    :class="
                                        isUrlActive(sub.href)
                                            ? 'font-semibold text-white'
                                            : 'text-white/90 hover:text-white'
                                    "
                                    @click="closeAll"
                                >
                                    <span class="relative inline-block py-0.5">
                                        {{ sub.label }}
                                        <span
                                            class="pointer-events-none absolute inset-x-0 bottom-0 h-[1.5px] origin-center rounded-full bg-white transition-transform duration-200 ease-out"
                                            :class="
                                                isUrlActive(sub.href)
                                                    ? 'scale-x-100'
                                                    : 'scale-x-0 group-hover:scale-x-100'
                                            "
                                        />
                                    </span>
                                </Link>
                            </template>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Sub-barra superior (Nivel 2) en móvil: identidad granate oscuro y diseño sobrio -->
            <div class="mt-4 rounded-xl bg-primary-dark p-2 text-white">
                <p class="px-3 pb-1 pt-1.5 text-[11px] font-bold tracking-wider uppercase text-white/80">
                    Accesos
                </p>
                <div class="space-y-0.5">
                    <button
                        type="button"
                        class="flex min-h-[44px] w-full items-center justify-between rounded-lg px-3 py-2 text-left text-sm font-medium text-white transition hover:bg-white/10"
                        :aria-expanded="mobileServicesOpen"
                        @click="mobileServicesOpen = !mobileServicesOpen"
                    >
                        <span>Servicios</span>
                        <span class="text-sm">{{ mobileServicesOpen ? '−' : '+' }}</span>
                    </button>
                    <div
                        v-show="mobileServicesOpen"
                        class="space-y-0.5 pl-3"
                    >
                        <a
                            v-for="srv in serviceItems"
                            :key="srv.label"
                            :href="srv.href"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="flex min-h-[44px] items-center rounded-lg px-3 py-2 text-sm text-white/90 transition hover:bg-white/10 hover:text-white"
                            @click="closeAll"
                        >
                            {{ srv.label }}
                        </a>
                    </div>

                    <Link
                        v-for="item in utilityLinks"
                        :key="item.href"
                        :href="item.href"
                        :aria-current="isUrlActive(item.href) ? 'page' : undefined"
                        class="flex min-h-[44px] items-center rounded-lg px-3 py-2 text-sm font-medium transition hover:bg-white/10"
                        :class="isUrlActive(item.href) ? 'bg-white/15 text-white' : 'text-white/90 hover:text-white'"
                        @click="closeAll"
                    >
                        {{ item.label }}
                    </Link>
                </div>
            </div>
        </div>
    </header>
</template>