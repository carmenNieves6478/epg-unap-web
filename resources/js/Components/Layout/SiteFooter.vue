<script setup>
import { Link } from '@inertiajs/vue3';

const siteMapLeft = [
    { label: 'La Escuela', href: '/presentacion' },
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
    { label: 'Convenios', href: '/convenios' },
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
</script>

<template>
    <footer class="bg-primary-dark text-white">
        <div class="mx-auto max-w-7xl px-4 pb-8 pt-12 sm:px-6 lg:pt-14">
            <div class="flex items-center gap-4 sm:gap-5">
                <img
                    src="/images/logo-white.png"
                    alt="Logo EPG UNA Puno"
                    class="h-16 w-auto shrink-0 object-contain sm:h-20"
                />
                <div class="leading-none text-white">
                    <span class="block font-display text-xs font-bold tracking-[0.18em] uppercase text-white/90 sm:text-sm">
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

            <div class="mt-10 grid gap-10 lg:grid-cols-12">
                <!-- Columna 1: Ubicación y Redes -->
                <div class="lg:col-span-3">
                    <p class="text-xs font-bold uppercase tracking-wider text-white/75">
                        Ubicación
                    </p>
                    <div class="mt-4 space-y-1 text-sm leading-relaxed text-white/90">
                        <p>Ciudad Universitaria</p>
                        <p>Av. Floral Nº 1153,</p>
                        <p>Puno, Perú</p>
                    </div>
                    <a
                        href="https://maps.google.com/?q=Universidad+Nacional+del+Altiplano+Puno"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="mt-2 inline-block text-sm text-white/90 underline underline-offset-4 transition hover:text-white"
                    >
                        Ver en Google Maps
                    </a>

                    <p class="mt-5 text-sm text-white/90">
                        Teléfono: (051) 365054
                    </p>

                    <p class="mt-8 text-xs font-bold uppercase tracking-wider text-white/75">
                        Síguenos
                    </p>
                    <div class="mt-3 flex items-center gap-3">
                        <a
                            href="#"
                            aria-label="Facebook"
                            class="flex h-10 w-10 items-center justify-center rounded-full bg-white/15 text-white transition hover:bg-white/25"
                        >
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M13.5 22v-8h2.7l.4-3h-3.1V9.1c0-.9.3-1.5 1.6-1.5h1.6V5c-.3 0-1.3-.1-2.4-.1-2.4 0-4 1.4-4 4.1V11H7.7v3h2.6v8h3.2z" />
                            </svg>
                        </a>
                        <a
                            href="#"
                            aria-label="Instagram"
                            class="flex h-10 w-10 items-center justify-center rounded-full bg-white/15 text-white transition hover:bg-white/25"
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
                            class="flex h-10 w-10 items-center justify-center rounded-full bg-white/15 text-white transition hover:bg-white/25"
                        >
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M6.94 8.5H3.56V19.5H6.94V8.5ZM5.25 3.5C4.14 3.5 3.25 4.39 3.25 5.5C3.25 6.6 4.14 7.5 5.25 7.5C6.35 7.5 7.25 6.6 7.25 5.5C7.25 4.39 6.35 3.5 5.25 3.5ZM20.44 13.02C20.44 9.88 18.76 8.22 16.16 8.22C14.37 8.22 13.48 9.21 13.02 9.93V8.5H9.65C9.7 9.49 9.65 19.5 9.65 19.5H13.02V13.36C13.02 13.02 13.05 12.69 13.15 12.45C13.42 11.78 14.03 11.09 15.07 11.09C16.41 11.09 17.06 12.11 17.06 13.6V19.5H20.44V13.02Z" />
                            </svg>
                        </a>
                        <a
                            href="#"
                            aria-label="YouTube"
                            class="flex h-10 w-10 items-center justify-center rounded-full bg-white/15 text-white transition hover:bg-white/25"
                        >
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M21.6 7.2a2.7 2.7 0 0 0-1.9-1.9C18 4.8 12 4.8 12 4.8s-6 0-7.7.5A2.7 2.7 0 0 0 2.4 7.2 28.4 28.4 0 0 0 2 12a28.4 28.4 0 0 0 .4 4.8 2.7 2.7 0 0 0 1.9 1.9c1.7.5 7.7.5 7.7.5s6 0 7.7-.5a2.7 2.7 0 0 0 1.9-1.9A28.4 28.4 0 0 0 22 12a28.4 28.4 0 0 0-.4-4.8zM10 15V9l5.2 3L10 15z" />
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Columna 2: Mapa de sitio (2 subcolumnas) -->
                <div class="lg:col-span-6">
                    <p class="text-xs font-bold uppercase tracking-wider text-white/75">
                        Mapa de sitio
                    </p>
                    <div class="mt-4 grid grid-cols-1 gap-x-8 gap-y-2.5 sm:grid-cols-2">
                        <ul class="space-y-2.5 text-sm">
                            <li v-for="item in siteMapLeft" :key="item.href">
                                <Link
                                    :href="item.href"
                                    class="group inline-flex items-center gap-3 text-white/90 transition hover:text-white"
                                >
                                    <span
                                        class="h-0.5 w-2.5 shrink-0 rounded-full bg-white/55 transition-all group-hover:w-3.5 group-hover:bg-white"
                                    />
                                    <span>{{ item.label }}</span>
                                </Link>
                            </li>
                        </ul>
                        <ul class="space-y-2.5 text-sm">
                            <li v-for="item in siteMapRight" :key="item.href">
                                <Link
                                    :href="item.href"
                                    class="group inline-flex items-center gap-3 text-white/90 transition hover:text-white"
                                >
                                    <span
                                        class="h-0.5 w-2.5 shrink-0 rounded-full bg-white/55 transition-all group-hover:w-3.5 group-hover:bg-white"
                                    />
                                    <span>{{ item.label }}</span>
                                </Link>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Columna 3: Servicios EPG -->
                <div class="lg:col-span-3">
                    <p class="text-xs font-bold uppercase tracking-wider text-white/75">
                        Servicios EPG
                    </p>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        <li v-for="srv in epgServices" :key="srv.label">
                            <a
                                :href="srv.href"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="group inline-flex items-center gap-3 text-white/90 transition hover:text-white"
                            >
                                <span
                                    class="h-0.5 w-2.5 shrink-0 rounded-full bg-white/55 transition-all group-hover:w-3.5 group-hover:bg-white"
                                />
                                <span>{{ srv.label }}</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="mt-12 border-t border-white/15 pt-6 text-xs text-white/70">
                {{ Math.max(2027, new Date().getFullYear()) }} · Universidad Nacional del Altiplano Puno · Escuela de Posgrado · Todos los derechos reservados
            </div>
        </div>
    </footer>
</template>
