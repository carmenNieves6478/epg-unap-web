<script setup>
defineProps({
    kind: {
        type: String,
        required: true,
        validator: (value) => ['mission', 'vision'].includes(value),
    },
});
</script>

<template>
    <svg
        viewBox="0 0 320 210"
        fill="none"
        stroke="currentColor"
        stroke-width="1.6"
        stroke-linecap="round"
        stroke-linejoin="round"
        aria-hidden="true"
        focusable="false"
    >
        <!-- Ilustración lineal duotono: Misión (Diana + flecha + libro académico) -->
        <g v-if="kind === 'mission'">
            <!-- Base suave -->
            <path d="M58 176h204" stroke-opacity="0.25" />

            <!-- Libro abierto base -->
            <path
                class="illustration-tint"
                d="M72 150q44-11 88 6v20q-44-17-88-6Z"
            />
            <path
                d="M72 150q44-11 88 6 44-17 88-6v20q-44-11-88 6-44-17-88-6Zm88 6v20"
            />

            <!-- Diana de propósito -->
            <circle cx="160" cy="92" r="48" fill="var(--color-surface)" />
            <circle cx="160" cy="92" r="33" class="illustration-tint" />
            <circle cx="160" cy="92" r="18" fill="var(--color-surface)" />
            <circle cx="160" cy="92" r="6" class="illustration-accent" />

            <!-- Flecha acertando al centro -->
            <path d="M236 32 165 87" />
            <path class="illustration-tint" d="m224 26 24 2-12 16-14-4Z" />
            <path d="m163 89 3-13m-3 13 13-1" />

            <!-- Destellos minimalistas -->
            <path
                class="illustration-accent"
                d="m76 58 3-9 3 9 9 3-9 3-3 9-3-9-9-3Z"
            />
            <path d="M244 102h12m-6-6v12M92 114l-10 5M212 132l8 6" />
        </g>

        <!-- Ilustración lineal duotono: Visión (Telescopio mirando al horizonte y estrellas) -->
        <g v-else>
            <!-- Línea de horizonte -->
            <path d="M52 178h216" stroke-opacity="0.25" />

            <!-- Trípode -->
            <path d="M148 122 108 178M148 122l44 56M148 122v56" />
            <circle cx="148" cy="122" r="6" fill="var(--color-surface)" />

            <!-- Cuerpo del telescopio -->
            <path
                class="illustration-tint"
                d="m90 116 112-44 12 30-112 44Z"
            />
            <path d="m90 116 112-44 12 30-112 44Z" />
            <!-- Ocular y lente frontal -->
            <path
                fill="var(--color-surface)"
                d="m74 124 16-6 9 22-16 6Z"
            />
            <path
                class="illustration-accent"
                d="m202 72 16-6 14 34-16 6Z"
            />
            <path d="M126 102l12 30M166 86l12 30" />

            <!-- Estrellas / horizonte futuro -->
            <path
                class="illustration-accent"
                d="m252 46 4-11 4 11 11 4-11 4-4 11-4-11-11-4Z"
            />
            <circle cx="236" cy="128" r="14" class="illustration-tint" />
            <path d="M225 128h22M236 117v22" stroke-opacity="0.45" />
            <path d="M84 64h12m-6-6v12M154 44l6-9M268 92l10-3" />
        </g>
    </svg>
</template>

<style scoped>
svg {
    color: var(--color-main);
}

.illustration-tint {
    fill: var(--color-accent-soft);
}

.illustration-accent {
    fill: var(--color-accent-soft);
    stroke: var(--color-accent);
}
</style>
