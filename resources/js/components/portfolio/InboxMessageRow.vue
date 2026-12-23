<script setup lang="ts">
import { computed } from 'vue';
import type { ContactMessageItem } from '@/types/portfolio';

const props = defineProps<{
    item: ContactMessageItem;
}>();

const emit = defineEmits<{
    markRead: [id: number];
    delete: [id: number];
}>();

const replyHref = computed(() => {
    const subject = encodeURIComponent(
        `Re: Portfolio Inquiry from ${props.item.name}`,
    );
    return `mailto:${props.item.email}?subject=${subject}`;
});

function formatDate(dateString: string) {
    return new Date(dateString).toLocaleString('en-PH', {
        month: 'short',
        day: 'numeric',
        year: 'numeric',
        hour: 'numeric',
        minute: '2-digit',
    });
}
</script>

<template>
    <article
        class="rounded-xl border p-5 transition"
        :class="
            item.read_at
                ? 'border-[#e5dfd7] bg-white/80 dark:border-[#2b231d] dark:bg-[#1b1613]/60'
                : 'border-amber-500/40 bg-white dark:border-amber-400/40 dark:bg-[#1b1613]'
        "
    >
        <div
            class="flex flex-col justify-between gap-3 sm:flex-row sm:items-start"
        >
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h2
                        class="text-sm font-semibold text-[#17120e] dark:text-[#faf5ef]"
                    >
                        {{ item.name }}
                    </h2>
                    <a
                        :href="`mailto:${item.email}`"
                        class="text-xs text-amber-600 hover:underline dark:text-amber-300"
                    >
                        {{ item.email }}
                    </a>
                    <span
                        v-if="!item.read_at"
                        class="rounded bg-amber-500/15 px-2 py-0.5 text-[11px] font-medium text-amber-700 dark:bg-amber-400/15 dark:text-amber-300"
                    >
                        New
                    </span>
                    <span
                        v-else
                        class="rounded bg-[#f3efe9] px-2 py-0.5 text-[11px] text-[#6b5e51] dark:bg-[#28201a] dark:text-[#8c7d6f]"
                    >
                        Read
                    </span>
                </div>
                <p
                    class="mt-0.5 text-[11px] text-[#857566] dark:text-[#8c7d6f]"
                >
                    {{ formatDate(item.created_at) }}
                </p>
            </div>

            <div class="flex shrink-0 flex-wrap items-center gap-2">
                <button
                    v-if="!item.read_at"
                    type="button"
                    class="rounded-lg bg-amber-400 px-3 py-1.5 text-xs font-semibold text-[#13100e] transition hover:bg-amber-300"
                    @click="emit('markRead', item.id)"
                >
                    Mark as Read
                </button>

                <button
                    type="button"
                    class="rounded-lg border border-rose-500/25 bg-rose-500/10 px-3 py-1.5 text-xs font-medium text-rose-700 transition hover:bg-rose-500/15 dark:border-rose-500/30 dark:bg-rose-500/10 dark:text-rose-300 dark:hover:bg-rose-500/20"
                    @click="emit('delete', item.id)"
                >
                    Delete
                </button>
            </div>
        </div>

        <p
            class="mt-3 text-sm leading-relaxed whitespace-pre-line text-[#3d332a] dark:text-[#d6cabd]"
        >
            {{ item.message }}
        </p>
    </article>
</template>
