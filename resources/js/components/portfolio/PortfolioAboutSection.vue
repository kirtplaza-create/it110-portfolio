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
        class="grid scroll-mt-24 gap-8 border-b border-[#2b231d] py-14 lg:grid-cols-12 lg:items-center"
    >
        <div class="space-y-4 lg:col-span-8">
            <div class="flex flex-wrap items-center gap-2">
                <p
                    class="text-xs font-semibold tracking-widest text-amber-400 uppercase"
                >
                    About Me
                </p>
                <span
                    class="rounded-full border border-amber-400/25 bg-amber-400/10 px-2.5 py-0.5 font-mono text-[11px] text-amber-300"
                >
                    cat.exe · online
                </span>
            </div>

            <h2
                class="text-2xl font-bold tracking-tight text-[#faf5ef] sm:text-3xl"
            >
                {{ profile.role }}
            </h2>

            <p
                class="max-w-2xl text-sm leading-relaxed text-[#a89b8c] sm:text-base"
            >
                {{ profile.bio }}
            </p>

            <p class="text-xs text-[#8c7d6f]">
                Based in
                <span class="text-[#cfc3b5]">{{ profile.location }}</span>
            </p>
        </div>

        <div
            class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:col-span-4 lg:grid-cols-1"
        >
            <div
                class="relative rounded-xl border border-[#2f261f] bg-[#1b1613] p-4 transition duration-200 hover:border-amber-400/50 hover:bg-[#1f1915]"
            >
                <CozyCatCompanion />
                <p class="text-xs tracking-wider text-[#8c7d6f] uppercase">
                    Published Projects
                </p>
                <p class="mt-1 text-2xl font-bold text-[#faf5ef]">
                    {{ projectCount }}
                </p>
            </div>

            <div
                class="rounded-xl border border-[#2f261f] bg-[#1b1613] p-4 transition duration-200 hover:border-amber-400/50 hover:bg-[#1f1915]"
            >
                <p class="text-xs tracking-wider text-[#8c7d6f] uppercase">
                    Core Stack
                </p>
                <p class="mt-1 text-sm font-semibold text-amber-300">
                    Laravel · Vue 3 · PostgreSQL
                </p>
            </div>
        </div>
    </section>
</template>
