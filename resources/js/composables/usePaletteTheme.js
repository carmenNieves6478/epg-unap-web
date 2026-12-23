import { onMounted, ref } from 'vue';

const STORAGE_KEY = 'epg-palette';
const palette = ref('navy');

function applyPalette(value) {
    const next = value === 'maroon' ? 'maroon' : 'navy';
    palette.value = next;
    if (typeof document !== 'undefined') {
        if (next === 'maroon') {
            document.documentElement.dataset.theme = 'maroon';
        } else {
            delete document.documentElement.dataset.theme;
        }
    }
    if (typeof window !== 'undefined') {
        try {
            window.localStorage.setItem(STORAGE_KEY, next);
        } catch {
            // Ignore storage restrictions
        }
    }
}

export function usePaletteTheme() {
    onMounted(() => {
        try {
            const saved = window.localStorage.getItem(STORAGE_KEY);
            if (saved === 'maroon' || saved === 'navy') {
                applyPalette(saved);
            }
        } catch {
            // Ignore storage restrictions
        }
    });

    function togglePalette() {
        applyPalette(palette.value === 'maroon' ? 'navy' : 'maroon');
    }

    return {
        palette,
        togglePalette,
    };
}
