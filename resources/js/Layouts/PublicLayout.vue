<script setup>
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';

const mobileOpen = ref(false);
const openMenu = ref(null);

const navGroups = [
    {
        key: 'nosotros',
        label: 'Nosotros',
        items: [
            { label: 'Presentación', href: '/presentacion' },
            { label: 'Misión y Visión', href: '/mision-vision' },
            { label: 'Autoridades', href: '/autoridades' },
            { label: 'Directiva Académica', href: '/directiva-academica' },
            { label: 'Convenios', href: '/convenios' },
            { label: 'Comunidad', href: '/comunidad' },
        ],
    },
    {
        key: 'programas',
        label: 'Programas',
        items: [
            { label: 'Maestrías', href: '/maestrias' },
            { label: 'Doctorados', href: '/doctorados' },
        ],
    },
    {
        key: 'estudiante',
        label: 'Estudiante',
        items: [
            { label: 'Obtención de Grado', href: '/obtencion-grado' },
            { label: 'Inducción Académica', href: '/induccion-academica' },
            { label: 'Cronograma Académico', href: '/cronograma-academico' },
            { label: 'Servicios Estudiantiles', href: '/servicios-estudiantiles' },
        ],
    },
    {
        key: 'admision',
        label: 'Admisión',
        items: [
            { label: 'Convocatoria', href: '/convocatoria-admision' },
            { label: 'Reglamento', href: '/reglamento-admision' },
            { label: 'Cuadro de Vacantes', href: '/cuadro-vacantes' },
            { label: 'Cronograma de Admisión', href: '/cronograma-admision' },
        ],
    },
    {
        key: 'servicios',
        label: 'Servicios',
        items: [
            { label: 'Investigación', href: '/investigacion' },
            { label: 'Educación Continua', href: '/programa-educacion-continua' },
            { label: 'Revista', href: '/revista' },
            { label: 'Directorio', href: '/directorio' },
        ],
    },
];
</script>

<template>
    <div class="min-h-screen flex flex-col bg-white text-epg-ink">
        <!-- Barra superior institucional -->
        <header class="sticky top-0 z-40 border-b border-slate-200 bg-white/95 backdrop-blur">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6">
                <Link href="/" class="flex items-center gap-3">
                    <img
                        src="/images/logo.png"
                        alt="Escudo Escuela de Posgrado UNA-Puno"
                        class="h-11 w-auto object-contain"
                    />
                    <div class="leading-tight">
                        <span class="block text-sm font-bold text-epg-primary">
                            Escuela de Posgrado
                        </span>
                        <span class="block text-xs text-slate-600">UNA · Puno</span>
                    </div>
                </Link>

                <!-- Menú escritorio -->
                <nav class="hidden items-center gap-1 lg:flex" aria-label="Menú principal">
                    <Link
                        href="/"
                        class="rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 hover:text-epg-primary"
                    >
                        Inicio
                    </Link>

                    <div
                        v-for="group in navGroups"
                        :key="group.key"
                        class="relative"
                        @mouseenter="openMenu = group.key"
                        @mouseleave="openMenu = null"
                    >
                        <button
                            type="button"
                            class="flex items-center gap-1 rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 hover:text-epg-primary"
                            @click="openMenu = openMenu === group.key ? null : group.key"
                        >
                            {{ group.label }}
                            <span class="text-[10px]">▼</span>
                        </button>
                        <div
                            v-show="openMenu === group.key"
                            class="absolute left-0 top-full z-50 w-56 rounded-xl border border-slate-200 bg-white p-1.5 shadow-lg"
                        >
                            <Link
                                v-for="item in group.items"
                                :key="item.href"
                                :href="item.href"
                                class="block rounded-lg px-3 py-2 text-sm text-slate-700 hover:bg-slate-100 hover:text-epg-primary"
                            >
                                {{ item.label }}
                            </Link>
                        </div>
                    </div>
                </nav>

                <!-- Botón móvil -->
                <button
                    type="button"
                    class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 lg:hidden"
                    @click="mobileOpen = !mobileOpen"
                >
                    {{ mobileOpen ? 'Cerrar' : 'Menú' }}
                </button>
            </div>

            <!-- Menú móvil -->
            <div v-show="mobileOpen" class="border-t border-slate-200 bg-white px-4 py-4 lg:hidden">
                <Link
                    href="/"
                    class="block rounded-lg px-3 py-2 text-sm font-semibold text-epg-primary"
                    @click="mobileOpen = false"
                >
                    Inicio
                </Link>
                <div v-for="group in navGroups" :key="group.key" class="mt-3">
                    <p class="px-3 text-xs font-bold uppercase tracking-wider text-slate-500">
                        {{ group.label }}
                    </p>
                    <div class="mt-1 space-y-1">
                        <Link
                            v-for="item in group.items"
                            :key="item.href"
                            :href="item.href"
                            class="block rounded-lg px-3 py-1.5 text-sm text-slate-700 hover:bg-slate-100"
                            @click="mobileOpen = false"
                        >
                            {{ item.label }}
                        </Link>
                    </div>
                </div>
            </div>
        </header>

        <!-- Aquí Inertia inserta el contenido de cada página -->
        <main class="flex-1">
            <slot />
        </main>

        <!-- Footer institucional -->
        <footer class="border-t border-slate-200 bg-slate-900 text-slate-300">
            <div class="mx-auto grid max-w-7xl gap-8 px-4 py-10 sm:grid-cols-3 sm:px-6">
                <div>
                    <p class="text-sm font-bold text-white">Escuela de Posgrado · UNA-Puno</p>
                    <p class="mt-2 text-xs leading-relaxed text-slate-400">
                        Formación de posgrado, investigación científica y proyección social desde el
                        altiplano peruano.
                    </p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-white">
                        Enlaces rápidos
                    </p>
                    <ul class="mt-2 space-y-1.5 text-xs">
                        <li><Link href="/maestrias" class="hover:text-white">Maestrías</Link></li>
                        <li><Link href="/doctorados" class="hover:text-white">Doctorados</Link></li>
                        <li><Link href="/investigacion" class="hover:text-white">Investigación</Link></li>
                    </ul>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-white">Contacto</p>
                    <p class="mt-2 text-xs text-slate-400">
                        Ciudad Universitaria · Av. Floral Nº 1153, Puno, Perú
                    </p>
                </div>
            </div>
            <div class="border-t border-slate-800 py-4 text-center text-xs text-slate-500">
                © {{ new Date().getFullYear() }} Escuela de Posgrado · UNA-Puno
            </div>
        </footer>
    </div>
</template>