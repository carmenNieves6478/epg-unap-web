<script setup>
defineProps({
    kind: {
        type: String,
        required: true,
        validator: (value) => ['students', 'teachers', 'researchers', 'public'].includes(value),
    },
});
</script>

<template>
    <svg
        viewBox="0 0 220 140"
        fill="none"
        stroke="currentColor"
        stroke-width="1.6"
        stroke-linecap="round"
        stroke-linejoin="round"
        aria-hidden="true"
        focusable="false"
    >
        <!-- Estudiantes EPG: birrete académico + libro -->
        <g v-if="kind === 'students'">
            <path class="illustration-tint" d="m48 56 62-24 62 24-62 25Z" />
            <path d="m48 56 62-24 62 24-62 25Zm22 10v24q40 22 80 0V66M172 56v34" />
            <path class="illustration-tint" d="m167 90-4 14h18l-4-14Z" />
            <path d="M64 114h92M174 30l6-8m0 17 10-2M40 72l-8-4" />
            <path class="illustration-accent" d="m34 38 3-7 3 7 7 3-7 3-3 7-3-7-7-3Z" />
        </g>

        <!-- Docentes UNA Puno: pizarra con gráfico y puntero -->
        <g v-else-if="kind === 'teachers'">
            <rect x="46" y="28" width="128" height="76" rx="4" fill="var(--color-surface)" />
            <rect x="54" y="36" width="112" height="58" rx="2" class="illustration-tint" />
            <path d="M46 28h128v76H46Z" />
            <path d="M84 104 72 124M136 104l12 20M110 104v18" />
            <path class="illustration-accent" d="m72 78 22-18 18 12 28-24" />
            <path d="m132 48 8 0 0 8M30 46h10m-5-5v10M184 34l8-5" />
        </g>

        <!-- Investigadores RENACYT: libro científico + lupa con check -->
        <g v-else-if="kind === 'researchers'">
            <path class="illustration-tint" d="M44 42q32-10 64 5v68q-32-15-64-5Z" />
            <path d="M44 42q32-10 64 5 32-15 64-5v68q-32-10-64 5-32-15-64-5Zm64 5v68M56 56q20-5 40 2M56 70q20-5 40 2M56 84q18-4 32 0" />
            <circle cx="154" cy="68" r="24" fill="var(--color-surface)" />
            <path class="illustration-tint" d="m170 86 20 22q5 5 10 0 3-3-1-8l-21-20" />
            <path d="m170 86 20 22q5 5 10 0 3-3-1-8l-21-20" />
            <path class="illustration-accent" d="m143 68 8 8 15-17" />
            <path d="M28 36h10m-5-5v10M186 38l8-5" />
        </g>

        <!-- Público en general: comunidad / personas conectadas -->
        <g v-else>
            <circle cx="110" cy="48" r="14" class="illustration-tint" />
            <path d="M84 96c0-14 11.5-24 26-24s26 10 26 24" />
            <circle cx="64" cy="60" r="11" fill="var(--color-surface)" />
            <path d="M44 102c0-11 9-19 20-19 5 0 9.5 1.5 13 4" />
            <circle cx="156" cy="60" r="11" fill="var(--color-surface)" />
            <path d="M176 102c0-11-9-19-20-19-5 0-9.5 1.5-13 4" />
            <path d="M44 114h132" stroke-opacity="0.3" />
            <path class="illustration-accent" d="m110 18 3-7 3 7 7 3-7 3-3 7-3-7-7-3Z" />
            <path d="M42 36l7 4M178 36l-7 4" />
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
