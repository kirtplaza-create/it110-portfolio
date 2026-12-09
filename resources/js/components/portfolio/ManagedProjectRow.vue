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
        class="flex flex-col justify-between gap-4 rounded-xl border border-[#2f261f] bg-[#1b1613]/90 p-4 transition hover:border-amber-400/30 sm:flex-row sm:items-start"
    >
        <div class="space-y-1.5">
            <div class="flex flex-wrap items-center gap-2">
                <h3 class="text-sm font-semibold text-[#faf5ef]">
                    {{ project.title }}
                </h3>
                <span
                    class="rounded bg-[#28201a] px-2 py-0.5 text-[11px] text-[#d6cabd]"
                >
                    {{ project.category }}
                </span>
                <span
                    v-if="project.featured"
                    class="rounded border border-amber-400/30 bg-amber-400/10 px-2 py-0.5 text-[11px] text-amber-300"
                >
                    Featured
                </span>
            </div>

            <p class="line-clamp-2 text-xs leading-relaxed text-[#a89b8c]">
                {{ project.description }}
            </p>

            <p v-if="project.tech_stack" class="text-[11px] text-[#8c7d6f]">
                Stack: {{ project.tech_stack }}
            </p>
        </div>

        <div class="flex shrink-0 items-center gap-2">
            <button
                type="button"
                class="rounded-lg border border-[#362c24] bg-[#241d18] px-3 py-1.5 text-xs font-medium text-[#e5dcd2] transition hover:border-[#524337] hover:text-white"
                @click="emit('edit', project)"
            >
                Edit
            </button>
            <button
                type="button"
                class="rounded-lg border border-rose-500/30 bg-rose-500/10 px-3 py-1.5 text-xs font-medium text-rose-300 transition hover:bg-rose-500/20"
                @click="emit('delete', project)"
            >
                Delete
            </button>
        </div>
    </div>
</template>
