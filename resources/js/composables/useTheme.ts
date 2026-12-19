import { ref } from 'vue';

export type ThemeMode = 'light' | 'dark';

const STORAGE_KEY = 'portfolio_theme';
const theme = ref<ThemeMode>('dark');
let initialized = false;

function applyTheme(mode: ThemeMode): void {
    theme.value = mode;

    if (typeof document === 'undefined') {
        return;
    }

    const root = document.documentElement;
    root.classList.toggle('dark', mode === 'dark');
    root.style.colorScheme = mode;
}

export function useTheme() {
    if (!initialized && typeof window !== 'undefined') {
        const saved = window.localStorage.getItem(STORAGE_KEY);
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        const initial: ThemeMode =
            saved === 'light' || saved === 'dark' ? saved : prefersDark ? 'dark' : 'light';

        applyTheme(initial);
        initialized = true;
    }

    function setTheme(mode: ThemeMode): void {
        applyTheme(mode);

        if (typeof window !== 'undefined') {
            window.localStorage.setItem(STORAGE_KEY, mode);
        }
    }

    function toggleTheme(): void {
        setTheme(theme.value === 'dark' ? 'light' : 'dark');
    }

    return {
        theme,
        setTheme,
        toggleTheme,
    };
}
