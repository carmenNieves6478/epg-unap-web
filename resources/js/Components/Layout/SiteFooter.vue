<script setup>
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';

const openSection = ref(null);

function toggleSection(key) {
    openSection.value = openSection.value === key ? null : key;
}

const siteMapLeft = [
    { label: 'Nosotros', href: '/nosotros' },
    { label: 'Maestrías', href: '/maestrias' },
    { label: 'Doctorados', href: '/doctorados' },
    { label: 'Educación Continua', href: '/programa-educacion-continua' },
    { label: 'Admisión', href: '/convocatoria-admision-2027' },
    { label: 'Estudiantes', href: '/directiva-academica' },
];

const siteMapRight = [
    { label: 'Idiomas', href: '/cursos-idiomas' },
    { label: 'Investigación', href: '/investigacion' },
    { label: 'Revista', href: '/revista' },
    { label: 'Convenios', href: '/nosotros#convenios' },
    { label: 'Documentos', href: '/documentos' },
    { label: 'Contacto', href: '/contacto' },
];

const epgServices = [
    { label: 'Aula Virtual', href: '#' },
    { label: 'PILAR EPG', href: '#' },
    { label: 'Biblioteca', href: '#' },
    { label: 'Mesa de Partes', href: '#' },
    { label: 'Portal de Admisión', href: 'https://admision.epg-unap.edu.pe' },
];

const legalLinks = [
    { label: 'Política de Privacidad', href: '/privacidad' },
    { label: 'Términos de Uso', href: '/terminos' },
    { label: 'Transparencia', href: '/transparencia' },
    { label: 'Libro de Reclamaciones', href: '/libro-de-reclamaciones' },
];
</script>

<template>
    <footer class="bg-primary-dark text-white transition-colors duration-200">
        <div class="mx-auto max-w-7xl px-4 pb-8 pt-10 sm:px-6 lg:pt-14">
            <div class="flex items-center gap-4 sm:gap-5">
                <img
                    src="/images/logo-white.png"
                    alt="Logo EPG UNA Puno"
                    class="h-16 w-auto shrink-0 object-contain sm:h-20"
                />
                <div class="leading-none text-white">
                    <span class="block font-display text-xs font-bold tracking-[0.18em] uppercase text-white/95 sm:text-sm">
                        Escuela de
                    </span>
                    <span class="mt-0.5 block font-display text-2xl font-extrabold italic tracking-tight uppercase text-white sm:text-3xl">
                        Posgrado
                    </span>
                    <span class="mt-1 block font-sans text-sm font-semibold tracking-[0.28em] uppercase text-white/95 sm:text-base">
                        UNA Puno
                    </span>
                </div>
            </div>

            <div class="mt-8 grid gap-4 border-t border-white/15 pt-4 lg:mt-10 lg:grid-cols-12 lg:gap-10 lg:border-t-0 lg:pt-0">
                <!-- Columna 1: Ubicación, Correo y Redes (plegable en móvil) -->
                <div class="border-b border-white/15 pb-3 lg:col-span-3 lg:border-b-0 lg:pb-0">
                    <button
                        type="button"
                        class="flex min-h-[44px] w-full items-center justify-between text-left text-xs font-bold uppercase tracking-wider text-white lg:hidden"
                        :aria-expanded="openSection === 'ubicacion'"
                        @click="toggleSection('ubicacion')"
                    >
                        <span>Ubicación y Contacto</span>
                        <span class="text-base font-normal">{{ openSection === 'ubicacion' ? '−' : '+' }}</span>
                    </button>
                    <p class="hidden text-xs font-bold uppercase tracking-wider text-white/90 lg:block">
                        Ubicación
                    </p>

                    <div
                        class="mt-3 lg:mt-4"
                        :class="openSection === 'ubicacion' ? 'block' : 'hidden lg:block'"
                    >
                        <div class="space-y-1 text-sm leading-relaxed text-white/95">
                            <p>Ciudad Universitaria</p>
                            <p>Av. Floral Nº 1153, Puno, Perú</p>
                        </div>
                        <a
                            href="https://maps.google.com/?q=Universidad+Nacional+del+Altiplano+Puno"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="mt-2 inline-flex min-h-[44px] items-center text-sm text-white underline underline-offset-4 transition hover:text-white/80 lg:min-h-0"
                        >
                            Ver en Google Maps
                        </a>

                        <div class="mt-3 space-y-1 text-sm text-white/95 lg:mt-4">
                            <p>Teléfono: (051) 365054</p>
                            <p>
                                Correo:
                                <a
                                    href="mailto:posgrado@unap.edu.pe"
                                    class="underline underline-offset-4 transition hover:text-white/80"
                                >
                                    posgrado@unap.edu.pe
                                </a>
                            </p>
                        </div>

                        <p class="mt-6 text-xs font-bold uppercase tracking-wider text-white/90">
                            Síguenos
                        </p>
                        <div class="mt-3 flex items-center gap-3">
                            <a
                                href="#"
                                aria-label="Facebook"
                                class="flex h-11 w-11 items-center justify-center rounded-full bg-white/15 text-white transition hover:bg-white/25"
                            >
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M13.5 22v-8h2.7l.4-3h-3.1V9.1c0-.9.3-1.5 1.6-1.5h1.6V5c-.3 0-1.3-.1-2.4-.1-2.4 0-4 1.4-4 4.1V11H7.7v3h2.6v8h3.2z" />
                                </svg>
                            </a>
                            <a
                                href="#"
                                aria-label="Instagram"
                                class="flex h-11 w-11 items-center justify-center rounded-full bg-white/15 text-white transition hover:bg-white/25"
                            >
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <rect x="3" y="3" width="18" height="18" rx="5" />
                                    <circle cx="12" cy="12" r="4" />
                                    <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none" />
                                </svg>
                            </a>
                            <a
                                href="#"
                                aria-label="LinkedIn"
                                class="flex h-11 w-11 items-center justify-center rounded-full bg-white/15 text-white transition hover:bg-white/25"
                            >
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M6.94 8.5H3.56V19.5H6.94V8.5ZM5.25 3.5C4.14 3.5 3.25 4.39 3.25 5.5C3.25 6.6 4.14 7.5 5.25 7.5C6.35 7.5 7.25 6.6 7.25 5.5C7.25 4.39 6.35 3.5 5.25 3.5ZM20.44 13.02C20.44 9.88 18.76 8.22 16.16 8.22C14.37 8.22 13.48 9.21 13.02 9.93V8.5H9.65C9.7 9.49 9.65 19.5 9.65 19.5H13.02V13.36C13.02 13.02 13.05 12.69 13.15 12.45C13.42 11.78 14.03 11.09 15.07 11.09C16.41 11.09 17.06 12.11 17.06 13.6V19.5H20.44V13.02Z" />
                                </svg>
                            </a>
                            <a
                                href="#"
                                aria-label="YouTube"
                                class="flex h-11 w-11 items-center justify-center rounded-full bg-white/15 text-white transition hover:bg-white/25"
                            >
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M21.6 7.2a2.7 2.7 0 0 0-1.9-1.9C18 4.8 12 4.8 12 4.8s-6 0-7.7.5A2.7 2.7 0 0 0 2.4 7.2 28.4 28.4 0 0 0 2 12a28.4 28.4 0 0 0 .4 4.8 2.7 2.7 0 0 0 1.9 1.9c1.7.5 7.7.5 7.7.5s6 0 7.7-.5a2.7 2.7 0 0 0 1.9-1.9A28.4 28.4 0 0 0 22 12a28.4 28.4 0 0 0-.4-4.8zM10 15V9l5.2 3L10 15z" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Columna 2: Mapa de sitio (plegable en móvil, 2 subcolumnas en sm+) -->
                <div class="border-b border-white/15 pb-3 lg:col-span-6 lg:border-b-0 lg:pb-0">
                    <button
                        type="button"
                        class="flex min-h-[44px] w-full items-center justify-between text-left text-xs font-bold uppercase tracking-wider text-white lg:hidden"
                        :aria-expanded="openSection === 'mapa'"
                        @click="toggleSection('mapa')"
                    >
                        <span>Mapa de sitio</span>
                        <span class="text-base font-normal">{{ openSection === 'mapa' ? '−' : '+' }}</span>
                    </button>
                    <p class="hidden text-xs font-bold uppercase tracking-wider text-white/90 lg:block">
                        Mapa de sitio
                    </p>

                    <div
                        class="mt-2 grid grid-cols-1 gap-x-8 sm:grid-cols-2 lg:mt-4 lg:gap-y-2.5"
                        :class="openSection === 'mapa' ? 'grid' : 'hidden lg:grid'"
                    >
                        <ul class="space-y-0.5 text-sm lg:space-y-2.5">
                            <li v-for="item in siteMapLeft" :key="item.href">
                                <Link
                                    :href="item.href"
                                    class="group inline-flex min-h-[44px] items-center gap-3 text-white/95 transition hover:text-white lg:min-h-0"
                                >
                                    <span
                                        class="h-0.5 w-2.5 shrink-0 rounded-full bg-white/65 transition-all group-hover:w-3.5 group-hover:bg-white"
                                    />
                                    <span>{{ item.label }}</span>
                                </Link>
                            </li>
                        </ul>
                        <ul class="space-y-0.5 text-sm lg:space-y-2.5">
                            <li v-for="item in siteMapRight" :key="item.href">
                                <Link
                                    :href="item.href"
                                    class="group inline-flex min-h-[44px] items-center gap-3 text-white/95 transition hover:text-white lg:min-h-0"
                                >
                                    <span
                                        class="h-0.5 w-2.5 shrink-0 rounded-full bg-white/65 transition-all group-hover:w-3.5 group-hover:bg-white"
                                    />
                                    <span>{{ item.label }}</span>
                                </Link>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Columna 3: Servicios EPG (plegable en móvil) -->
                <div class="border-b border-white/15 pb-3 lg:col-span-3 lg:border-b-0 lg:pb-0">
                    <button
                        type="button"
                        class="flex min-h-[44px] w-full items-center justify-between text-left text-xs font-bold uppercase tracking-wider text-white lg:hidden"
                        :aria-expanded="openSection === 'servicios'"
                        @click="toggleSection('servicios')"
                    >
                        <span>Servicios EPG</span>
                        <span class="text-base font-normal">{{ openSection === 'servicios' ? '−' : '+' }}</span>
                    </button>
                    <p class="hidden text-xs font-bold uppercase tracking-wider text-white/90 lg:block">
                        Servicios EPG
                    </p>

                    <ul
                        class="mt-2 space-y-0.5 text-sm lg:mt-4 lg:space-y-2.5"
                        :class="openSection === 'servicios' ? 'block' : 'hidden lg:block'"
                    >
                        <li v-for="srv in epgServices" :key="srv.label">
                            <a
                                :href="srv.href"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="group inline-flex min-h-[44px] items-center gap-3 text-white/95 transition hover:text-white lg:min-h-0"
                            >
                                <span
                                    class="h-0.5 w-2.5 shrink-0 rounded-full bg-white/65 transition-all group-hover:w-3.5 group-hover:bg-white"
                                />
                                <span>{{ srv.label }}</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Pie inferior: Copyright 2027 + Enlaces legales -->
            <div class="mt-8 flex flex-col gap-4 border-t border-white/15 pt-6 text-[13px] text-white/85 lg:mt-12 lg:flex-row lg:items-center lg:justify-between">
                <p>
                    {{ Math.max(2027, new Date().getFullYear()) }} · Universidad Nacional del Altiplano Puno · Escuela de Posgrado · Todos los derechos reservados
                </p>
                <nav class="flex flex-wrap items-center gap-x-5 gap-y-1" aria-label="Enlaces legales">
                    <Link
                        v-for="legal in legalLinks"
                        :key="legal.href"
                        :href="legal.href"
                        class="inline-flex min-h-[44px] items-center underline-offset-4 transition hover:text-white hover:underline lg:min-h-0"
                    >
                        {{ legal.label }}
                    </Link>
                </nav>
            </div>
        </div>
    </footer>
</template>
