<script setup>
defineProps({ kind: { type: String, required: true } });
</script>

<template>
    <svg viewBox="0 0 300 180" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
        <g v-if="kind === 'trajectory'">
            <path class="illustration-tint" d="m77 65 72-30 75 30-75 31Z" />
            <path d="m77 65 72-30 75 30-75 31Zm26 12v29q46 29 93 0V77M224 65v44" />
            <path class="illustration-tint" d="m218 109-5 18h22l-5-18Z" />
            <path d="M89 133h122v15H89q-15-7 0-15Zm3 0v15M110 122H87q-12 0-12 11v18q0 10 12 10h125M224 33l7-10m-1 21 13-2M66 82l-9-6" />
            <path class="illustration-accent" d="m54 46 3-8 3 8 8 3-8 3-3 8-3-8-8-3Z" />
        </g>
        <g v-else-if="kind === 'research'">
            <path class="illustration-tint" d="M65 53q39-13 77 6v91q-38-19-77-6Z" />
            <path d="M65 53q39-13 77 6 38-19 77-6v91q-39-13-77 6-38-19-77-6Zm77 6v91M77 70q26-7 51 3M77 86q26-7 51 3M77 102q26-7 42 0M77 118l24-1" />
            <circle cx="204" cy="83" r="31" fill="var(--color-surface)" />
            <path class="illustration-tint" d="m224 106 27 30q6 7 13 0 4-4-1-10l-28-28" />
            <path d="m225 106 26 30q6 7 13 0 4-4-1-10l-28-28M189 83l10 10 19-22M45 44h12m-6-6v12M242 45l9-6" />
        </g>
        <g v-else>
            <path class="illustration-tint" d="m40 58 34-12 21 66-34 12Zm186-12 34 12-21 66-34-12Z" />
            <path d="m40 58 34-12 21 66-34 12Zm186-12 34 12-21 66-34-12ZM87 72l30-12q10-5 22 1m-47 41 26 19m89-49-29-14q-12-6-22 1l-32 22q-8 7 1 14 6 4 13-1l21-14 46 28q12 8 5 17-5 6-13 1" />
            <path d="m174 99 30 20q10 6 3 15-5 6-13 1l-29-19m-5 16 24 15q8 4 13-2 6-8-3-14m-48 12 22 13q8 4 12-3" />
            <path fill="var(--color-surface)" d="m114 115-8 12q-6 9 2 14 7 4 12-4l8-12q5-9-3-13-6-3-11 3Zm13 10-8 13q-5 8 3 13 7 4 12-4l7-12q5-8-2-13-7-4-12 3Zm14 9-6 10q-5 8 3 12 7 4 11-3l6-10q5-8-2-12-7-4-12 3Z" />
            <path class="illustration-accent" d="M142 35q8-12 16 0 8-12 16 0 4 9-16 21-20-12-16-21Z" />
        </g>
    </svg>
</template>

<style scoped>
svg { color: var(--color-main); }
.illustration-tint { fill: var(--color-primary-soft); }
.illustration-accent { fill: var(--color-accent-soft); stroke: var(--color-accent); }
</style>
