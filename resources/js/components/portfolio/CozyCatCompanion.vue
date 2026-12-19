<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import { useAppearance } from '@/composables/useAppearance';

const { resolvedAppearance } = useAppearance();

const moods = [
    {
        label: 'zzz',
        title: 'cat.exe is sleeping — click to pet',
        awake: false,
        tailUp: false,
        sitting: false,
    },
    {
        label: 'purr...',
        title: 'cat.exe is sitting pretty — click again',
        awake: true,
        tailUp: true,
        sitting: true,
    },
    {
        label: 'pspsps?',
        title: 'cat.exe heard you — click again',
        awake: true,
        tailUp: false,
        sitting: true,
    },
    {
        label: 'loaf mode',
        title: 'cat.exe is loafing — click to nap',
        awake: false,
        tailUp: true,
        sitting: false,
    },
] as const;

const moodIndex = ref(1);

watch(resolvedAppearance, () => {
    moodIndex.value = 1;
});

const currentMood = computed(() => moods[moodIndex.value]);

const palette = computed(() =>
    resolvedAppearance.value === 'dark'
        ? {
              // White cat for Dark Mode
              main: '#f5f0ea',
              secondary: '#e5ddd3',
              shadow: '#cfc3b5',
              accent: '#a89b8c',
              closedEyes: '#52473d',
              pink: '#e5989b',
              eyes: '#fbbf24',
          }
        : {
              // Black cat for Light Mode
              main: '#262626',
              secondary: '#1a1a1a',
              shadow: '#0f0f0f',
              accent: '#404040',
              closedEyes: '#525252',
              pink: '#e5989b',
              eyes: '#fbbf24',
          },
);

const meowFiles = [
    '/sounds/meow1.mp3',
    '/sounds/meow2.mp3',
    '/sounds/meow3.mp3',
    '/sounds/meow4.mp3',
    '/sounds/meow5.mp3',
] as const;

let lastMeowIndex = -1;
const meowCache = new Map<string, HTMLAudioElement>();

function playMeow() {
    if (typeof Audio === 'undefined') return;

    let nextIndex = Math.floor(Math.random() * meowFiles.length);
    if (nextIndex === lastMeowIndex) {
        nextIndex = (nextIndex + 1) % meowFiles.length;
    }
    lastMeowIndex = nextIndex;

    const src = meowFiles[nextIndex];
    let audio = meowCache.get(src);
    if (!audio) {
        audio = new Audio(src);
        audio.volume = 1.0;
        meowCache.set(src, audio);
    }

    audio.currentTime = 0;
    audio.play().catch(() => {});
}

function cycleMood() {
    moodIndex.value = (moodIndex.value + 1) % moods.length;
    playMeow();
}
</script>

<template>
    <button
        type="button"
        :title="currentMood.title"
        class="group absolute right-4 flex items-end gap-1.5 transition-all duration-200 focus:outline-none"
        :class="currentMood.sitting ? '-top-[30px]' : '-top-[24px]'"
        @click="cycleMood"
    >
        <!-- Status Bubble -->
        <span
            class="rounded border border-[#d6c9bc] bg-white px-1.5 py-0.5 font-mono text-[10px] text-amber-700 shadow-sm transition-all group-hover:-translate-y-0.5 group-hover:border-amber-500/60 group-hover:text-amber-800 dark:border-[#362c24] dark:bg-[#1b1613] dark:text-amber-300/90 dark:group-hover:border-amber-400/50 dark:group-hover:text-amber-200"
        >
            {{ currentMood.label }}
        </span>

        <!-- Sitting Cat (Light / Awake) -->
        <svg
            v-if="currentMood.sitting"
            width="32"
            height="32"
            viewBox="0 0 16 16"
            shape-rendering="crispEdges"
            class="transition-transform duration-200 group-hover:-translate-y-0.5"
            aria-label="Sitting pixel cat companion"
        >
            <!-- Ears -->
            <rect x="4" y="1" width="1" height="2" :fill="palette.secondary" />
            <rect x="8" y="1" width="1" height="2" :fill="palette.secondary" />
            <rect x="4" y="2" width="1" height="1" :fill="palette.pink" />
            <rect x="8" y="2" width="1" height="1" :fill="palette.pink" />

            <!-- Head -->
            <rect x="3" y="3" width="7" height="5" :fill="palette.main" />

            <!-- Eyes -->
            <rect x="4" y="5" width="1" height="1" :fill="palette.eyes" />
            <rect x="7" y="5" width="1" height="1" :fill="palette.eyes" />

            <!-- Nose & Whiskers -->
            <rect x="6" y="6" width="1" height="1" :fill="palette.pink" />
            <rect x="2" y="6" width="1" height="1" :fill="palette.accent" />
            <rect x="10" y="6" width="1" height="1" :fill="palette.accent" />

            <!-- Upright Body & Chest -->
            <rect x="4" y="8" width="6" height="5" :fill="palette.secondary" />
            <rect x="4" y="8" width="3" height="4" :fill="palette.main" />
            <rect x="9" y="9" width="2" height="4" :fill="palette.shadow" />

            <!-- Front Paws -->
            <rect x="4" y="13" width="2" height="1" :fill="palette.accent" />
            <rect x="7" y="13" width="2" height="1" :fill="palette.accent" />

            <!-- Curled Tail -->
            <template v-if="currentMood.tailUp">
                <rect
                    x="11"
                    y="11"
                    width="1"
                    height="2"
                    :fill="palette.secondary"
                />
                <rect x="12" y="8" width="1" height="3" :fill="palette.main" />
                <rect x="11" y="7" width="1" height="1" :fill="palette.main" />
            </template>
            <template v-else>
                <rect
                    x="11"
                    y="12"
                    width="2"
                    height="1"
                    :fill="palette.secondary"
                />
                <rect x="13" y="11" width="1" height="1" :fill="palette.main" />
            </template>
        </svg>

        <!-- Loaf Cat (Dark / Sleeping) -->
        <svg
            v-else
            width="34"
            height="26"
            viewBox="0 0 16 13"
            shape-rendering="crispEdges"
            class="transition-transform duration-200 group-hover:-translate-y-0.5"
            aria-label="Loaf pixel cat companion"
        >
            <!-- Ears -->
            <rect x="3" y="1" width="1" height="2" :fill="palette.secondary" />
            <rect x="7" y="1" width="1" height="2" :fill="palette.secondary" />
            <rect x="3" y="2" width="1" height="1" :fill="palette.pink" />
            <rect x="7" y="2" width="1" height="1" :fill="palette.pink" />

            <!-- Head & Body -->
            <rect x="2" y="3" width="7" height="5" :fill="palette.main" />
            <rect x="8" y="4" width="5" height="5" :fill="palette.secondary" />
            <rect x="2" y="8" width="11" height="2" :fill="palette.shadow" />

            <!-- Tail -->
            <template v-if="currentMood.tailUp">
                <rect
                    x="13"
                    y="5"
                    width="1"
                    height="2"
                    :fill="palette.secondary"
                />
                <rect x="14" y="3" width="1" height="2" :fill="palette.main" />
            </template>
            <template v-else>
                <rect
                    x="13"
                    y="7"
                    width="2"
                    height="1"
                    :fill="palette.secondary"
                />
                <rect x="14" y="6" width="1" height="1" :fill="palette.main" />
            </template>

            <!-- Closed Sleepy Eyes -->
            <rect x="3" y="5" width="2" height="1" :fill="palette.closedEyes" />
            <rect x="6" y="5" width="2" height="1" :fill="palette.closedEyes" />

            <!-- Nose & Whiskers -->
            <rect x="5" y="6" width="1" height="1" :fill="palette.pink" />
            <rect x="1" y="6" width="1" height="1" :fill="palette.accent" />
            <rect x="9" y="6" width="1" height="1" :fill="palette.accent" />

            <!-- Tucked Paws -->
            <rect x="3" y="10" width="2" height="1" :fill="palette.accent" />
            <rect x="7" y="10" width="2" height="1" :fill="palette.accent" />
        </svg>
    </button>
</template>
