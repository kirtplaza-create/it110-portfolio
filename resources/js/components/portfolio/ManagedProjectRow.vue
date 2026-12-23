<script setup lang="ts">
import type { ProjectItem } from '@/pages/Portfolio/Index.vue';

defineProps<{
    project: ProjectItem;
}>();

const emit = defineEmits<{
    edit: [project: ProjectItem];
    delete: [project: ProjectItem];
}>();
</script>

<template>
    <div
        class="flex flex-col justify-between gap-4 rounded-xl border border-[#e5dfd7] bg-white p-4 transition hover:border-amber-500/40 sm:flex-row sm:items-start dark:border-[#2f261f] dark:bg-[#1b1613]/90 dark:hover:border-amber-400/30"
    >
        <div class="space-y-1.5">
            <div class="flex flex-wrap items-center gap-2">
                <h3
                    class="text-sm font-semibold text-[#17120e] dark:text-[#faf5ef]"
                >
                    {{ project.title }}
                </h3>
                <span
                    class="rounded bg-[#f3efe9] px-2 py-0.5 text-[11px] text-[#5c5045] dark:bg-[#28201a] dark:text-[#d6cabd]"
                >
                    {{ project.category }}
                </span>
                <span
                    v-if="project.featured"
                    class="rounded border border-amber-500/30 bg-amber-500/10 px-2 py-0.5 text-[11px] text-amber-700 dark:border-amber-400/30 dark:bg-amber-400/10 dark:text-amber-300"
                >
                    Featured
                </span>
            </div>

            <p
                class="line-clamp-2 text-xs leading-relaxed text-[#6b5e51] dark:text-[#a89b8c]"
            >
                {{ project.description }}
            </p>

            <p
                v-if="project.tech_stack"
                class="text-[11px] text-[#857566] dark:text-[#8c7d6f]"
            >
                Stack: {{ project.tech_stack }}
            </p>
        </div>

        <div class="flex shrink-0 items-center gap-2">
            <button
                type="button"
                class="rounded-lg border border-[#d8cfc4] bg-[#f8f6f3] px-3 py-1.5 text-xs font-medium text-[#2c241d] transition hover:border-[#bfb2a3] hover:text-[#17120e] dark:border-[#362c24] dark:bg-[#241d18] dark:text-[#e5dcd2] dark:hover:border-[#524337] dark:hover:text-white"
                @click="emit('edit', project)"
            >
                Edit
            </button>
            <button
                type="button"
                class="rounded-lg border border-rose-500/25 bg-rose-500/10 px-3 py-1.5 text-xs font-medium text-rose-700 transition hover:bg-rose-500/15 dark:border-rose-500/30 dark:bg-rose-500/10 dark:text-rose-300 dark:hover:bg-rose-500/20"
                @click="emit('delete', project)"
            >
                Delete
            </button>
        </div>
    </div>
</template>
