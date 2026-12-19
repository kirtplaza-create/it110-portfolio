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
        class="group flex flex-col justify-between rounded-2xl border border-[#e5dcd2] bg-white p-6 transition duration-200 hover:-translate-y-0.5 hover:border-amber-500/60 hover:bg-[#fdfbf8] dark:border-[#2f261f] dark:bg-[#1b1613]/85 dark:hover:border-amber-400/40 dark:hover:bg-[#201a16]"
    >
        <div>
            <div class="flex items-center justify-between gap-2">
                <span
                    class="rounded-md bg-[#f3ece4] px-2.5 py-1 text-xs font-medium text-[#4f4338] dark:bg-[#28201a] dark:text-[#d6cabd]"
                >
                    {{ project.category }}
                </span>
                <span
                    v-if="project.featured"
                    class="rounded-md border border-amber-500/30 bg-amber-100 px-2 py-0.5 text-[11px] font-medium text-amber-800 dark:border-amber-400/30 dark:bg-amber-400/10 dark:text-amber-300"
                >
                    Featured
                </span>
            </div>

            <h3
                class="mt-4 text-lg font-semibold text-[#1c1612] transition-colors group-hover:text-amber-600 dark:text-[#faf5ef] dark:group-hover:text-amber-300"
            >
                {{ project.title }}
            </h3>

            <p
                class="mt-2.5 text-sm leading-relaxed text-[#6e6054] dark:text-[#a89b8c]"
            >
                {{ project.description }}
            </p>
        </div>

        <div
            class="mt-6 space-y-4 border-t border-[#e5dcd2] pt-4 dark:border-[#2b231d]"
        >
            <div v-if="stackList.length > 0" class="flex flex-wrap gap-1.5">
                <span
                    v-for="tech in stackList"
                    :key="tech"
                    class="rounded bg-[#faf6f1] px-2 py-0.5 text-[11px] font-medium text-[#5c4f43] ring-1 ring-[#e5dcd2] dark:bg-[#13100e] dark:text-[#b5a798] dark:ring-[#2f261f]"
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
                    class="text-amber-700 underline-offset-4 hover:underline dark:text-amber-300"
                >
                    Live Demo ↗
                </a>
                <a
                    v-if="project.repo_url"
                    :href="project.repo_url"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="text-[#4f4338] underline-offset-4 hover:text-[#13100e] hover:underline dark:text-[#d6cabd] dark:hover:text-white"
                >
                    Source Code ↗
                </a>
            </div>
        </div>
    </article>
</template>
