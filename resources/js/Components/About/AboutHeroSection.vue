<script setup>
import PaperEdge from '../UI/PaperEdge.vue';

defineProps({
    hero: { type: Object, required: true },
});

function scrollToSection(event, id) {
    if (event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
    const target = document.getElementById(id);
    if (!target) return;
    event.preventDefault();

    const navbarHeight = document.querySelector('[data-site-navbar]')?.getBoundingClientRect().height || 0;
    const top = Math.max(0, target.getBoundingClientRect().top + window.scrollY - navbarHeight - 16);
    const hash = `#${id}`;
    if (window.location.hash !== hash) {
        window.history.pushState(window.history.state, '', hash);
    }

    const focusTarget = target.querySelector('h2, h3') || target;
    if (!focusTarget.hasAttribute('tabindex')) {
        focusTarget.setAttribute('tabindex', '-1');
        focusTarget.addEventListener('blur', () => focusTarget.removeAttribute('tabindex'), { once: true });
    }
    focusTarget.focus({ preventScroll: true });
    window.scrollTo({
        top,
        behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth',
    });
}
</script>

<template>
    <section
        class="about-hero relative isolate text-white"
        aria-labelledby="about-hero-title"
    >
        <!-- Capa recortada solo para la foto y el velo, dejando libre PaperEdge -->
        <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
            <img
                :src="hero.image"
                alt="Campus de la Escuela de Posgrado UNA Puno"
                class="about-hero-photo"
            />
            <div class="about-hero-overlay" />
        </div>

        <!-- Contenido -->
        <div class="about-hero-inner mx-auto max-w-7xl px-4 sm:px-6">
            <div class="max-w-3xl">
                <p class="font-sans text-xs font-bold tracking-[0.22em] uppercase text-highlight">
                    {{ hero.eyebrow }}
                </p>

                <h1
                    id="about-hero-title"
                    class="mt-3 font-display text-4xl font-extrabold tracking-tight text-white sm:text-5xl lg:text-[3.35rem]"
                >
                    {{ hero.title }}
                </h1>

                <p class="mt-4 max-w-2xl text-base leading-relaxed text-white/90 sm:text-lg">
                    {{ hero.subtitle }}
                </p>
            </div>

            <!-- Barra de anclas sobria en una sola fila (sin cajas ni flechas) -->
            <nav
                aria-label="Secciones de Nosotros"
                class="about-anchor-bar mt-8 flex items-center gap-x-6 overflow-x-auto border-t border-white/20 pt-4"
            >
                <a
                    v-for="anchor in hero.anchors"
                    :key="anchor.id"
                    :href="`#${anchor.id}`"
                    class="group relative shrink-0 whitespace-nowrap py-1 text-sm font-medium text-white/85 transition-colors hover:text-white"
                    @click="scrollToSection($event, anchor.id)"
                >
                    <span>{{ anchor.label }}</span>
                    <span
                        class="pointer-events-none absolute inset-x-0 bottom-0 h-[1.5px] origin-center scale-x-0 rounded-full bg-white transition-transform duration-200 ease-out group-hover:scale-x-100"
                        aria-hidden="true"
                    />
                </a>
            </nav>
        </div>

        <!-- Borde tipo papel rasgado igual que el Hero del Home -->
        <PaperEdge placement="bottom" color="var(--color-surface)" :layer="3" />
    </section>
</template>

<style scoped>
.about-hero {
    --about-navbar-fallback: 70px;
    margin-top: calc(var(--site-navbar-height, var(--about-navbar-fallback)) * -1);
    min-height: clamp(370px, 54svh, 520px);
    display: flex;
    align-items: flex-end;
    padding-top: calc(var(--site-navbar-height, var(--about-navbar-fallback)) + clamp(36px, 5vh, 64px));
    padding-bottom: clamp(54px, 7vh, 80px);
    background-color: var(--color-primary-dark, #030f21);
}

@media (min-width: 1280px) {
    .about-hero {
        --about-navbar-fallback: 118px;
    }
}

.about-hero-photo {
    position: absolute;
    inset: 0;
    z-index: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center 35%;
    pointer-events: none;
}

.about-hero-overlay {
    position: absolute;
    inset: 0;
    z-index: 1;
    pointer-events: none;
    background:
        radial-gradient(ellipse at 6% 12%, color-mix(in srgb, var(--color-primary) 82%, transparent), transparent 62%),
        radial-gradient(ellipse at 92% 95%, color-mix(in srgb, var(--color-secondary-dark) 88%, transparent), transparent 64%),
        linear-gradient(
            110deg,
            color-mix(in srgb, var(--color-primary-dark) 90%, transparent) 0%,
            color-mix(in srgb, var(--color-primary) 72%, transparent) 52%,
            rgb(3 15 33 / 64%) 100%
        );
}

.about-hero-inner {
    position: relative;
    z-index: 2;
    width: 100%;
}

.about-anchor-bar {
    scrollbar-width: none;
}

.about-anchor-bar::-webkit-scrollbar {
    display: none;
}
</style>
