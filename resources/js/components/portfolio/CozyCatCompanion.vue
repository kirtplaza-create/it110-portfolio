<script setup lang="ts">
import { computed, ref } from 'vue';

const moods = [
    {
        label: 'zzz',
        title: 'cat.exe is sleeping — click to pet',
        awake: false,
        tailUp: false,
    },
    {
        label: 'purr...',
        title: 'cat.exe is purring — click again',
        awake: true,
        tailUp: true,
    },
    {
        label: 'pspsps?',
        title: 'cat.exe heard you — click again',
        awake: true,
        tailUp: false,
    },
    {
        label: 'loaf mode',
        title: 'cat.exe is loafing — click to nap',
        awake: false,
        tailUp: true,
    },
] as const;

const moodIndex = ref(0);
const currentMood = computed(() => moods[moodIndex.value]);

function cycleMood() {
    moodIndex.value = (moodIndex.value + 1) % moods.length;
}
</script>

<template>
    <button
        type="button"
        :title="currentMood.title"
        class="group absolute -top-[24px] right-4 flex items-end gap-1.5 focus:outline-none"
        @click="cycleMood"
    >
        <!-- Status Bubble (always faintly visible so your instructor notices it, brighter on hover) -->
        <span
            class="rounded border border-[#362c24] bg-[#1b1613] px-1.5 py-0.5 font-mono text-[10px] text-amber-300/90 shadow-sm transition-all group-hover:-translate-y-0.5 group-hover:border-amber-400/50 group-hover:text-amber-200"
        >
            {{ currentMood.label }}
        </span>

        <!-- Crisp 16x13 Pixel Cat SVG -->
        <svg
            width="34"
            height="26"
            viewBox="0 0 16 13"
            shape-rendering="crispEdges"
            class="transition-transform duration-200 group-hover:-translate-y-0.5"
            aria-label="Pixel cat companion"
        >
            <!-- Ears -->
            <rect x="3" y="1" width="1" height="2" fill="#8f7a68" />
            <rect x="7" y="1" width="1" height="2" fill="#8f7a68" />
            <rect x="3" y="2" width="1" height="1" fill="#e5989b" />
            <rect x="7" y="2" width="1" height="1" fill="#e5989b" />

            <!-- Head & Body -->
            <rect x="2" y="3" width="7" height="5" fill="#a68f7b" />
            <rect x="8" y="4" width="5" height="5" fill="#8f7a68" />
            <rect x="2" y="8" width="11" height="2" fill="#786555" />

            <!-- Tail (shifts with mood) -->
            <template v-if="currentMood.tailUp">
                <rect x="13" y="5" width="1" height="2" fill="#8f7a68" />
                <rect x="14" y="3" width="1" height="2" fill="#a68f7b" />
            </template>
            <template v-else>
                <rect x="13" y="7" width="2" height="1" fill="#8f7a68" />
                <rect x="14" y="6" width="1" height="1" fill="#a68f7b" />
            </template>

            <!-- Eyes -->
            <template v-if="currentMood.awake">
                <rect x="3" y="5" width="1" height="1" fill="#fbbf24" />
                <rect x="6" y="5" width="1" height="1" fill="#fbbf24" />
            </template>
            <template v-else>
                <rect x="3" y="5" width="2" height="1" fill="#2b2119" />
                <rect x="6" y="5" width="2" height="1" fill="#2b2119" />
            </template>

            <!-- Nose & Whisker Hints -->
            <rect x="5" y="6" width="1" height="1" fill="#e5989b" />
            <rect x="1" y="6" width="1" height="1" fill="#cfc1b3" />
            <rect x="9" y="6" width="1" height="1" fill="#cfc1b3" />

            <!-- Paws -->
            <rect x="3" y="10" width="2" height="1" fill="#cfc1b3" />
            <rect x="7" y="10" width="2" height="1" fill="#cfc1b3" />
        </svg>
    </button>
</template>
