<script setup>
import { useId } from 'vue';

const clipId = `geo-hatch-${useId()}`;
</script>

<template>
    <div
        class="geometric-bg-patterns pointer-events-none absolute inset-0 overflow-hidden"
        aria-hidden="true"
    >
        <!-- Esquina superior izquierda: arcos concéntricos -->
        <svg
            class="absolute -left-16 -top-16 h-64 w-64 opacity-[0.12]"
            viewBox="0 0 220 220"
            fill="none"
            stroke="currentColor"
            stroke-width="1.6"
        >
            <circle cx="0" cy="0" r="65" />
            <circle cx="0" cy="0" r="95" />
            <circle cx="0" cy="0" r="125" />
            <circle cx="0" cy="0" r="155" />
            <circle cx="0" cy="0" r="185" />
        </svg>

        <!-- Superior derecha: doble línea zigzag -->
        <svg
            class="absolute right-10 top-14 hidden h-10 w-28 opacity-[0.16] sm:block lg:right-20"
            viewBox="0 0 112 36"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round"
        >
            <path d="M4 12 14 2 24 12 34 2 44 12 54 2 64 12 74 2 84 12 94 2 104 12" />
            <path d="M4 28 14 18 24 28 34 18 44 28 54 18 64 28 74 18 84 28 94 18 104 28" />
        </svg>

        <!-- Inferior izquierda: matriz sutil de puntos -->
        <svg
            class="absolute bottom-14 left-8 hidden h-32 w-28 opacity-[0.16] sm:block lg:left-16"
            viewBox="0 0 100 120"
            fill="currentColor"
        >
            <circle
                v-for="idx in 30"
                :key="idx"
                :cx="((idx - 1) % 5) * 20 + 10"
                :cy="Math.floor((idx - 1) / 5) * 20 + 10"
                r="2.1"
            />
        </svg>

        <!-- Esquina inferior derecha: círculo con líneas diagonales -->
        <svg
            class="absolute -bottom-20 -right-12 h-64 w-64 opacity-[0.12]"
            viewBox="0 0 200 200"
            fill="none"
            stroke="currentColor"
            stroke-width="2.2"
        >
            <defs>
                <clipPath :id="clipId">
                    <circle cx="100" cy="100" r="88" />
                </clipPath>
            </defs>
            <g :clip-path="`url(#${clipId})`">
                <path
                    v-for="n in 18"
                    :key="n"
                    :d="`M ${-40 + n * 16} 210 L ${160 + n * 16} 10`"
                />
            </g>
        </svg>
    </div>
</template>

<style scoped>
.geometric-bg-patterns {
    color: var(--color-primary);
}
</style>
