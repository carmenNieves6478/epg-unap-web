<script setup>
defineProps({
    placement: {
        type: String,
        default: 'top',
        validator: (value) => ['top', 'bottom'].includes(value),
    },
    color: { type: String, default: 'var(--color-page)' },
    layer: { type: Number, default: 2 },
});
</script>

<template>
    <span
        class="paper-edge"
        :class="`paper-edge--${placement}`"
        :style="{ '--paper-edge-color': color, '--paper-edge-layer': layer }"
        aria-hidden="true"
    />
</template>

<style scoped>
.paper-edge {
    position: absolute;
    z-index: var(--paper-edge-layer);
    inset-inline: 0;
    height: 24px;
    pointer-events: none;
}

.paper-edge::before {
    content: '';
    position: absolute;
    inset: 0;
    background: var(--paper-edge-color);
    mask: url('../../../images/catalog-paper-edge.svg') center / 100% 100% no-repeat;
    -webkit-mask: url('../../../images/catalog-paper-edge.svg') center / 100% 100% no-repeat;
}

/* Sella cualquier línea sub-píxel al hacer zoom en el navegador */
.paper-edge::after {
    content: '';
    position: absolute;
    inset-inline: 0;
    bottom: -2px;
    height: 3px;
    background: var(--paper-edge-color);
}

.paper-edge--top {
    top: -1px;
    transform: rotate(180deg);
}

.paper-edge--bottom {
    bottom: -1px;
}
</style>
