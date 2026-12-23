<script setup>
import '../../../css/study-plans-hero.css';

defineProps({
    videoSrc: {
        type: String,
        default: '/storage/video-hero/1video.mp4',
    },
    posterSrc: {
        type: String,
        default: '/images/study-programs/didactica.webp',
    },
});
</script>

<template>
    <section
        class="study-plan-explorer"
        aria-labelledby="public-study-plans-title"
    >
        <div
            class="study-plan-hero"
            :style="{ '--plan-header-photo': `url(${posterSrc})` }"
        >
            <!-- Video de fondo (streaming progresivo, sin recortar arriba) -->
            <video
                v-if="videoSrc"
                class="study-plan-hero-video"
                :src="videoSrc"
                :poster="posterSrc"
                autoplay
                muted
                loop
                playsinline
                preload="metadata"
                aria-hidden="true"
            />

            <!-- Velo degradado institucional Granate + Azul Noche -->
            <div class="study-plan-hero-overlay" aria-hidden="true" />

            <!-- Efecto sutil de copos de nieve del diseño original -->
            <div class="study-plan-snow" aria-hidden="true">
                <svg
                    v-for="flake in 16"
                    :key="flake"
                    class="study-plan-snowflake"
                    viewBox="0 0 24 24"
                    :style="{
                        left: ((flake * 37) % 100) + '%',
                        width: 7 + (flake % 4) * 2 + 'px',
                        '--snow-duration': 18 + (flake % 5) * 4 + 's',
                        '--snow-delay': -flake * 3.7 + 's',
                        '--snow-drift': (flake % 2 ? 1 : -1) * (12 + flake) + 'px',
                    }"
                >
                    <path
                        d="M12 2v20M3.34 7l17.32 10M3.34 17 20.66 7M9 4l3 3 3-3M9 20l3-3 3 3M3.6 10.6l4.1-1.1-1.1-4.1M20.4 13.4l-4.1 1.1 1.1 4.1M6.6 18.6l1.1-4.1-4.1-1.1M17.4 5.4l-1.1 4.1 4.1 1.1"
                    />
                </svg>
            </div>

            <div class="study-plan-hero-layout">
                <div class="study-plan-public-header-content">
                    <h1 id="public-study-plans-title" class="study-plan-explorer-title">
                        <span>Conoce nuestros</span>
                        <strong class="ui-paint-highlight">
                            Programas
                            <svg
                                class="study-plan-title-rays"
                                viewBox="0 0 64 60"
                                aria-hidden="true"
                            >
                                <path d="M8 25 29 3 M20 34 43 23 M23 48 61 53" />
                            </svg>
                        </strong>
                    </h1>

                    <p>
                        Consulta los planes de estudio, cursos y créditos de nuestras maestrías y
                        doctorados en la Escuela de Posgrado UNA Puno.
                    </p>

                    <div class="study-plan-hero-actions">
                        <a
                            href="https://admision.epg-unap.edu.pe"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="study-plan-catalog-jump"
                        >
                            Portal de Admisión 2027
                            <span aria-hidden="true">↗</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
