<script setup lang="ts">
import { computed } from 'vue';
import type { ProjectItem } from '@/pages/Portfolio/Index.vue';

const props = defineProps<{
    project: ProjectItem;
}>();

const stackList = computed(() => {
    if (!props.project.tech_stack) return [];
    return props.project.tech_stack
        .split(',')
        .map((item) => item.trim())
        .filter(Boolean);
});
</script>

<template>
    <article
        class="group flex flex-col justify-between rounded-2xl border border-[#2f261f] bg-[#1b1613]/85 p-6 transition duration-200 hover:-translate-y-0.5 hover:border-amber-400/40 hover:bg-[#201a16]"
    >
        <div>
            <div class="flex items-center justify-between gap-2">
                <span
                    class="rounded-md bg-[#28201a] px-2.5 py-1 text-xs font-medium text-[#d6cabd]"
                >
                    {{ project.category }}
                </span>
                <span
                    v-if="project.featured"
                    class="rounded-md border border-amber-400/30 bg-amber-400/10 px-2 py-0.5 text-[11px] font-medium text-amber-300"
                >
                    Featured
                </span>
            </div>

            <h3
                class="mt-4 text-lg font-semibold text-[#faf5ef] transition-colors group-hover:text-amber-300"
            >
                {{ project.title }}
            </h3>

            <p class="mt-2.5 text-sm leading-relaxed text-[#a89b8c]">
                {{ project.description }}
            </p>
        </div>

        <div class="mt-6 space-y-4 border-t border-[#2b231d] pt-4">
            <div v-if="stackList.length > 0" class="flex flex-wrap gap-1.5">
                <span
                    v-for="tech in stackList"
                    :key="tech"
                    class="rounded bg-[#13100e] px-2 py-0.5 text-[11px] font-medium text-[#b5a798] ring-1 ring-[#2f261f]"
                >
                    {{ tech }}
                </span>
            </div>

            <div class="flex items-center gap-4 text-xs font-medium">
                <a
                    v-if="project.project_url"
                    :href="project.project_url"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="text-amber-300 underline-offset-4 hover:underline"
                >
                    Live Demo ↗
                </a>
                <a
                    v-if="project.repo_url"
                    :href="project.repo_url"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="text-[#d6cabd] underline-offset-4 hover:text-white hover:underline"
                >
                    Source Code ↗
                </a>
            </div>
        </div>
    </article>
</template>
