<script setup lang="ts">
import { useAppearance } from '@/composables/useAppearance';

const { resolvedAppearance, updateAppearance } = useAppearance();

function toggleTheme(): void {
    const next = resolvedAppearance.value === 'dark' ? 'light' : 'dark';
    updateAppearance(next);
}
</script>

<template>
    <button
        type="button"
        @click="toggleTheme"
        class="rounded-md border border-neutral-300 bg-white px-3 py-1.5 text-sm font-medium text-neutral-800 transition hover:bg-neutral-100 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-100 dark:hover:bg-neutral-800"
    >
        {{ resolvedAppearance === 'dark' ? 'Light Mode' : 'Dark Mode' }}
    </button>
</template>
