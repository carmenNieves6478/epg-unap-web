<script setup>
import { onBeforeUnmount, onMounted, ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();
const navRoot = ref(null);
const openDesktopMenu = ref(null);
const pinnedDesktopMenu = ref(null);
const openDesktopSubgroup = ref(null);
const mobileOpen = ref(false);
const openMobileAccordion = ref(null);
const openMobileSubgroup = ref(null);
const mobileServicesOpen = ref(false);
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

onMounted(() => document.addEventListener('pointerdown', handleOutsideClick));
onBeforeUnmount(() => {
    if (closeTimer) clearTimeout(closeTimer);
    document.removeEventListener('pointerdown', handleOutsideClick);
});
</script>

<template>
    <header
        ref="navRoot"
        class="sticky top-0 z-40 border-b border-primary-dark bg-primary text-white shadow-sm"
        @keydown.escape="
            openDesktopMenu = null;
            pinnedDesktopMenu = null;
        "
    >
        <!-- NIVEL 2: Sub-barra superior (solo escritorio >= xl) -->
        <div class="hidden border-b border-white/10 bg-primary-dark xl:block">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-6 py-2 text-xs">
                <div class="flex items-center gap-2">
                    <span class="mr-2 text-[11px] font-bold tracking-wider uppercase text-white">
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
                                    ? 'bg-white/20 text-white'
                                    : 'bg-white/10 text-white/95 hover:bg-white/20 hover:text-white'
                            "
                            :aria-expanded="openDesktopMenu === 'servicios'"
                            @click="toggleDesktopClick('servicios')"
                        >
                            Servicios
                            <svg class="h-3 w-3 opacity-80" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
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
                            <div class="rounded-xl border border-subtle bg-surface p-1.5 shadow-lg">
                                <a
                                    v-for="item in serviceItems"
                                    :key="item.label"
                                    :href="item.href"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="group block px-3 py-1.5 text-xs font-medium text-secondary-text transition-colors hover:text-primary"
                                    @click="closeAll"
                                >
                                    <span class="relative inline-block py-0.5">
                                        {{ item.label }}
                                        <span
                                            class="pointer-events-none absolute inset-x-0 bottom-0 h-[1.5px] origin-center scale-x-0 rounded-full bg-primary transition-transform duration-200 ease-out group-hover:scale-x-100"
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
                        class="rounded-md px-3 py-1.5 font-medium transition-colors"
                        :class="
                            isUrlActive(item.href)
                                ? 'bg-white/20 text-white'
                                : 'bg-white/10 text-white/95 hover:bg-white/20 hover:text-white'
                        "
                    >
                        {{ item.label }}
                    </Link>
                </div>

                <form class="relative flex items-center" @submit.prevent="submitSearch">
                    <svg
                        class="pointer-events-none absolute left-3.5 h-3.5 w-3.5 text-white/80"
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
                        class="w-60 rounded-full border border-transparent bg-white/10 py-1.5 pl-9 pr-4 text-xs text-white placeholder:text-white/80 outline-none transition focus:border-white/30 focus:bg-white/15"
                    />
                </form>
            </div>
        </div>

        <!-- NIVEL 1: Barra principal -->
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-3 px-4 py-3 sm:px-6">
            <Link href="/" class="flex shrink-0 items-center gap-2.5" @click="closeAll">
                <img
                    src="/images/logo.png"
                    alt="Logo EPG UNA Puno"
                    class="h-11 w-auto shrink-0 object-contain"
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
                        class="group relative whitespace-nowrap px-2.5 py-2 text-sm font-medium transition-colors"
                        :class="
                            isNavItemActive(item)
                                ? 'text-white'
                                : 'text-white/90 hover:text-white'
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
                            class="group relative flex items-center gap-1 whitespace-nowrap px-2.5 py-2 text-sm font-medium transition-colors"
                            :class="
                                isNavItemActive(item) || openDesktopMenu === item.key
                                    ? 'text-white'
                                    : 'text-white/90 hover:text-white'
                            "
                            :aria-expanded="openDesktopMenu === item.key"
                            @click="toggleDesktopClick(item.key)"
                        >
                            {{ item.label }}
                            <svg
                                class="h-3.5 w-3.5 transition-transform duration-200"
                                :class="
                                    openDesktopMenu === item.key
                                        ? 'rotate-180 text-white'
                                        : 'text-white/75 group-hover:text-white'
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
                            <div class="rounded-xl border border-subtle bg-surface p-1.5 shadow-lg">
                                <template v-for="(sub, idx) in item.items" :key="sub.href || idx">
                                <!-- Subgrupo desplegable (Equipo de trabajo) -->
                                <div v-if="sub.children">
                                    <button
                                        type="button"
                                        class="group flex w-full items-center justify-between px-3 py-1.5 text-left text-sm transition-colors"
                                        :class="
                                            openDesktopSubgroup === sub.groupLabel
                                                ? 'font-medium text-primary'
                                                : 'text-secondary-text hover:text-primary'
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
                                                class="pointer-events-none absolute inset-x-0 bottom-0 h-[1.5px] origin-center rounded-full bg-primary transition-transform duration-200 ease-out"
                                                :class="
                                                    openDesktopSubgroup === sub.groupLabel
                                                        ? 'scale-x-100'
                                                        : 'scale-x-0 group-hover:scale-x-100'
                                                "
                                            />
                                        </span>
                                        <svg
                                            class="h-3.5 w-3.5 text-muted-text transition-transform duration-150 group-hover:text-primary"
                                            :class="{
                                                'rotate-180 text-primary':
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
                                            class="group block py-1 pl-3 pr-3 text-xs transition-colors"
                                            :class="
                                                isUrlActive(child.href)
                                                    ? 'font-medium text-primary'
                                                    : 'text-secondary-text hover:text-primary'
                                            "
                                            @click="closeAll"
                                        >
                                            <span class="relative inline-block py-0.5">
                                                {{ child.label }}
                                                <span
                                                    class="pointer-events-none absolute inset-x-0 bottom-0 h-[1.5px] origin-center rounded-full bg-primary transition-transform duration-200 ease-out"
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
                                                ? 'font-medium text-primary'
                                                : 'text-secondary-text hover:text-primary'
                                        "
                                        @click="closeAll"
                                    >
                                        <span class="relative inline-block py-0.5">
                                            {{ sub.label }}
                                            <span
                                                class="pointer-events-none absolute inset-x-0 bottom-0 h-[1.5px] origin-center rounded-full bg-primary transition-transform duration-200 ease-out"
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

            <!-- Hamburguesa móvil/tablet (< xl) -->
            <div class="flex shrink-0 items-center xl:hidden">
                <button
                    type="button"
                    class="inline-flex items-center justify-center rounded-lg border border-white/25 p-2 text-white transition hover:bg-primary-dark"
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
            class="max-h-[calc(100vh-4.5rem)] overflow-y-auto border-t border-subtle bg-surface px-4 py-4 xl:hidden"
        >
            <form class="mb-4" @submit.prevent="submitSearch">
                <input
                    v-model="searchQuery"
                    type="search"
                    placeholder="Buscar en la EPG..."
                    class="w-full rounded-lg border border-subtle bg-page px-3 py-2 text-sm text-main outline-none focus:border-slate-400"
                />
            </form>

            <div class="space-y-1">
                <template v-for="item in mainNav" :key="item.key">
                    <Link
                        v-if="!item.items"
                        :href="item.href"
                        class="group block px-3 py-2 text-sm font-semibold transition-colors"
                        :class="
                            isNavItemActive(item)
                                ? 'text-primary'
                                : 'text-main hover:text-primary'
                        "
                        @click="closeAll"
                    >
                        <span class="relative inline-block py-0.5">
                            {{ item.label }}
                            <span
                                class="pointer-events-none absolute inset-x-0 bottom-0 h-[1.5px] origin-center rounded-full bg-primary transition-transform duration-200 ease-out"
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
                            class="flex w-full items-center justify-between rounded-lg px-3 py-2.5 text-left text-sm font-semibold text-main hover:bg-muted-bg"
                            :aria-expanded="openMobileAccordion === item.key"
                            @click="toggleAccordion(item.key)"
                        >
                            <span>{{ item.label }}</span>
                            <span class="text-xs text-muted-text">
                                {{ openMobileAccordion === item.key ? '−' : '+' }}
                            </span>
                        </button>
                        <div
                            v-show="openMobileAccordion === item.key"
                            class="mt-1 space-y-1 pl-4"
                        >
                            <template v-for="(sub, idx) in item.items" :key="sub.href || idx">
                                <div v-if="sub.children">
                                    <button
                                        type="button"
                                        class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-left text-sm text-secondary-text hover:bg-muted-bg"
                                        :aria-expanded="openMobileSubgroup === sub.groupLabel"
                                        @click="
                                            openMobileSubgroup =
                                                openMobileSubgroup === sub.groupLabel
                                                    ? null
                                                    : sub.groupLabel
                                        "
                                    >
                                        <span>{{ sub.groupLabel }}</span>
                                        <span class="text-xs text-muted-text">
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
                                            class="group block py-1.5 pl-3 pr-3 text-xs transition-colors"
                                            :class="
                                                isUrlActive(child.href)
                                                    ? 'font-medium text-primary'
                                                    : 'text-secondary-text hover:text-primary'
                                            "
                                            @click="closeAll"
                                        >
                                            <span class="relative inline-block py-0.5">
                                                {{ child.label }}
                                                <span
                                                    class="pointer-events-none absolute inset-x-0 bottom-0 h-[1.5px] origin-center rounded-full bg-primary transition-transform duration-200 ease-out"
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
                                            ? 'font-medium text-primary'
                                            : 'text-secondary-text hover:text-primary'
                                    "
                                    @click="closeAll"
                                >
                                    <span class="relative inline-block py-0.5">
                                        {{ sub.label }}
                                        <span
                                            class="pointer-events-none absolute inset-x-0 bottom-0 h-[1.5px] origin-center rounded-full bg-primary transition-transform duration-200 ease-out"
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

            <!-- Sub-barra superior (Nivel 2) en fila horizontal color primario -->
            <div class="mt-4 border-t border-subtle pt-3">
                <div class="flex flex-wrap items-center justify-center gap-x-4 gap-y-2 text-xs font-medium text-primary">
                    <button
                        type="button"
                        class="inline-flex items-center gap-1 hover:underline"
                        :aria-expanded="mobileServicesOpen"
                        @click="mobileServicesOpen = !mobileServicesOpen"
                    >
                        Servicios
                        <span class="text-[10px]">{{ mobileServicesOpen ? '▲' : '▼' }}</span>
                    </button>
                    <Link
                        v-for="item in utilityLinks"
                        :key="item.href"
                        :href="item.href"
                        class="hover:underline"
                        @click="closeAll"
                    >
                        {{ item.label }}
                    </Link>
                </div>

                <div
                    v-show="mobileServicesOpen"
                    class="mt-2 grid grid-cols-2 gap-1.5 rounded-lg bg-primary-soft p-2"
                >
                    <a
                        v-for="srv in serviceItems"
                        :key="srv.label"
                        :href="srv.href"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="rounded-md px-2.5 py-1.5 text-center text-xs font-medium text-primary hover:bg-surface"
                        @click="closeAll"
                    >
                        {{ srv.label }}
                    </a>
                </div>
            </div>
        </div>
    </header>
</template>