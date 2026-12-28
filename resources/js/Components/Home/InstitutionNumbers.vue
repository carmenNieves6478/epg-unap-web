<script setup>
import '../../../css/grain-texture.css';
import { ref } from 'vue';
import { useViewportReveal } from '../../composables/useViewportReveal';

defineProps({
    title: { type: String, required: true },
    statistics: { type: Array, required: true },
});

const band = ref(null);
const { animationReady, revealed } = useViewportReveal(band);
</script>

<template>
    <div ref="band" class="institution-numbers grain-texture" :class="{ 'is-ready': animationReady, 'is-revealed': revealed }" aria-labelledby="institution-numbers-title">
        <svg class="numbers-pattern" width="88" height="240" aria-hidden="true">
            <defs>
                <pattern id="institution-cubes" width="88" height="102" patternUnits="userSpaceOnUse">
                    <path d="m44 0 44 25.5v51L44 102 0 76.5v-51Zm0 0v51m44-25.5L44 51 0 25.5m44 25.5v51" fill="none" stroke="currentColor" stroke-width="1" />
                </pattern>
            </defs>
            <path fill="url(#institution-cubes)" d="M0 0h88v240H0z" />
        </svg>
        <div class="numbers-inner">
            <div class="numbers-heading">
                <p class="numbers-eyebrow">Respaldo EPG</p>
                <h3 id="institution-numbers-title">{{ title }}</h3>
            </div>
            <dl class="numbers-list">
                <div v-for="(statistic, index) in statistics" :key="statistic.id" class="numbers-stat" :style="{ '--reveal-delay': `${index * 140}ms` }">
                    <dt>{{ statistic.label }}</dt>
                    <dd>{{ statistic.value }}</dd>
                </div>
            </dl>
        </div>
    </div>
</template>

<style scoped>
.institution-numbers { --grain-opacity: 0.25; position: relative; overflow: hidden; background: var(--color-primary); color: white; }
.numbers-pattern { position: absolute; inset: 0 auto 0 0; width: 88px; height: 100%; background: var(--numbers-pattern-bg, var(--color-accent)); color: var(--numbers-pattern-stroke, rgb(255 255 255 / 22%)); transition: background-color 200ms ease, color 200ms ease; }
.numbers-inner { position: relative; display: grid; gap: 32px; max-width: 1280px; margin-inline: auto; padding: 44px 24px 44px 112px; }
.numbers-eyebrow { margin-bottom: 10px; color: #bde9df; font-size: 12px; font-weight: 700; letter-spacing: .16em; text-transform: uppercase; }
.numbers-heading h3 { max-width: 240px; font-size: 24px; line-height: 1.5; font-weight: 700; }
.numbers-list { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 28px 16px; }
.numbers-stat { display: flex; min-width: 0; flex-direction: column; border-left: 1px solid rgb(255 255 255 / 22%); padding-left: 20px; }
.numbers-stat dt { margin-top: 10px; color: rgb(255 255 255 / 80%); font-size: 14px; line-height: 1.5; }
.numbers-stat dd { order: -1; margin: 0; white-space: nowrap; font-family: var(--font-display); font-size: clamp(28px, 3.2vw, 46px); font-weight: 800; line-height: 1.1; letter-spacing: -.04em; font-variant-numeric: tabular-nums; }
@media (min-width: 1024px) {
    .numbers-inner { grid-template-columns: 210px minmax(0, 1fr); align-items: center; gap: 24px; padding-block: 48px; }
    .numbers-list { grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; }
}
@media (max-width: 639px) {
    .numbers-pattern { width: 36px; opacity: .7; }
    .numbers-inner { padding: 36px 20px 36px 56px; gap: 28px; }
    .numbers-stat { padding-left: 12px; }
    .numbers-stat dt { font-size: 12px; }
    .numbers-heading h3 { max-width: none; font-size: 22px; }
}
@media (prefers-reduced-motion: no-preference) {
    .is-ready .numbers-stat { opacity: 0; transform: translateY(24px); transition: opacity 550ms ease-out, transform 650ms cubic-bezier(.22, 1, .36, 1); }
    .is-revealed .numbers-stat { opacity: 1; transform: translateY(0); transition-delay: var(--reveal-delay); }
}
</style>
