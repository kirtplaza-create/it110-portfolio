<script setup lang="ts">
import CozyCatCompanion from '@/components/portfolio/CozyCatCompanion.vue';
import type { PortfolioProfile } from '@/types/portfolio';

defineProps<{
    profile: PortfolioProfile;
    projectCount: number;
}>();
</script>

<template>
    <section
        id="about"
        class="grid scroll-mt-24 gap-8 border-b border-[#e5dcd2] py-14 lg:grid-cols-12 lg:items-center dark:border-[#2b231d]"
    >
        <div class="space-y-4 lg:col-span-8">
            <div class="flex flex-wrap items-center gap-2">
                <p
                    class="text-xs font-semibold tracking-widest text-amber-600 uppercase dark:text-amber-400"
                >
                    About Me
                </p>
                <span
                    class="rounded-full border border-amber-500/30 bg-amber-100 px-2.5 py-0.5 font-mono text-[11px] text-amber-800 dark:border-amber-400/25 dark:bg-amber-400/10 dark:text-amber-300"
                >
                    cat.exe · online
                </span>
            </div>

            <h2
                class="text-2xl font-bold tracking-tight text-[#1c1612] sm:text-3xl dark:text-[#faf5ef]"
            >
                {{ profile.role }}
            </h2>

            <p
                class="max-w-2xl text-sm leading-relaxed text-[#6e6054] sm:text-base dark:text-[#a89b8c]"
            >
                {{ profile.bio }}
            </p>

            <p class="text-xs text-[#7d6e60] dark:text-[#8c7d6f]">
                Based in
                <span class="text-[#3b3027] dark:text-[#cfc3b5]">{{
                    profile.location
                }}</span>
            </p>
        </div>

        <div
            class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:col-span-4 lg:grid-cols-1"
        >
            <div
                class="relative rounded-xl border border-[#e5dcd2] bg-white p-4 transition duration-200 hover:border-amber-500/60 hover:bg-[#fdfbf8] dark:border-[#2f261f] dark:bg-[#1b1613] dark:hover:border-amber-400/50 dark:hover:bg-[#1f1915]"
            >
                <CozyCatCompanion />
                <p
                    class="text-xs tracking-wider text-[#7d6e60] uppercase dark:text-[#8c7d6f]"
                >
                    Published Projects
                </p>
                <p
                    class="mt-1 text-2xl font-bold text-[#1c1612] dark:text-[#faf5ef]"
                >
                    {{ projectCount }}
                </p>
            </div>

            <div
                class="rounded-xl border border-[#e5dcd2] bg-white p-4 transition duration-200 hover:border-amber-500/60 hover:bg-[#fdfbf8] dark:border-[#2f261f] dark:bg-[#1b1613] dark:hover:border-amber-400/50 dark:hover:bg-[#1f1915]"
            >
                <p
                    class="text-xs tracking-wider text-[#7d6e60] uppercase dark:text-[#8c7d6f]"
                >
                    Core Stack
                </p>
                <p
                    class="mt-1 text-sm font-semibold text-amber-700 dark:text-amber-300"
                >
                    Laravel · Vue 3 · PostgreSQL
                </p>
            </div>
        </div>
    </section>
</template>
