<script setup>
import { nextTick } from 'vue';

const props = defineProps({
    id: { type: String, required: true },
    label: { type: String, required: true },
    mobileLabel: { type: String, default: '' },
    panelId: { type: String, required: true },
    items: { type: Array, required: true },
    modelValue: { type: String, required: true },
    activeClass: { type: String, default: 'bg-primary text-white shadow-xs' },
});
const emit = defineEmits(['update:modelValue']);

async function handleKeydown(event, index) {
    const lastIndex = props.items.length - 1;
    const destinations = {
        ArrowRight: (index + 1) % props.items.length,
        ArrowLeft: (index + lastIndex) % props.items.length,
        Home: 0,
        End: lastIndex,
    };
    if (!(event.key in destinations)) return;
    event.preventDefault();
    const buttons = event.currentTarget.parentElement.querySelectorAll('[role="tab"]');
    const nextIndex = destinations[event.key];
    emit('update:modelValue', props.items[nextIndex].key);
    await nextTick();
    buttons[nextIndex]?.focus();
}
</script>

<template>
    <div class="w-full md:w-auto">
        <div class="mb-2 md:hidden">
            <label :for="`${id}-select`" class="mb-2 block text-sm font-medium text-main">
                {{ mobileLabel || label }}
            </label>
            <div class="relative">
                <select
                    :id="`${id}-select`"
                    :value="modelValue"
                    :aria-controls="panelId"
                    class="min-h-11 w-full appearance-none rounded-md border border-subtle bg-surface py-2.5 pl-3 pr-12 text-sm text-main shadow-xs focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-main"
                    @change="emit('update:modelValue', $event.target.value)"
                >
                    <option v-for="item in items" :key="item.key" :value="item.key">
                        {{ item.label }}
                    </option>
                </select>
                <svg class="pointer-events-none absolute top-1/2 right-4 size-4 -translate-y-1/2 text-main" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="m6 9 6 6 6-6" />
                </svg>
            </div>
        </div>
        <div role="tablist" :aria-label="label" class="hidden flex-wrap items-end gap-1.5 md:flex">
            <button
                v-for="(item, index) in items"
                :id="`${id}-${item.key}`"
                :key="item.key"
                type="button"
                role="tab"
                :aria-selected="modelValue === item.key"
                :aria-controls="panelId"
                :tabindex="modelValue === item.key ? 0 : -1"
                class="rounded-t-md px-4 py-2 font-display text-xs font-bold tracking-wide transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-main sm:text-sm"
                :class="modelValue === item.key ? activeClass : 'border border-b-0 border-slate-200 bg-slate-200/70 text-slate-700 hover:bg-slate-200 hover:text-primary'"
                @click="emit('update:modelValue', item.key)"
                @keydown="handleKeydown($event, index)"
            >
                {{ item.label }}
            </button>
        </div>
    </div>
</template>
