<script setup lang="ts">
withDefaults(
    defineProps<{
        open: boolean;
        title: string;
        confirmLabel?: string;
        processing?: boolean;
    }>(),
    {
        confirmLabel: 'Delete',
        processing: false,
    },
);

const emit = defineEmits<{
    close: [];
    confirm: [];
}>();
</script>

<template>
    <div
        v-if="open"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 backdrop-blur-sm dark:bg-black/70"
        role="dialog"
        aria-modal="true"
        @click.self="!processing && emit('close')"
    >
        <div
            class="relative w-full max-w-md rounded-2xl border border-[#e5dfd7] bg-white p-6 shadow-2xl dark:border-[#2b231d] dark:bg-[#1b1613]"
        >
            <button
                type="button"
                class="absolute top-5 right-5 flex h-8 w-8 items-center justify-center rounded-full bg-[#f0ebe4] text-[#6b5e51] transition hover:bg-[#e5ddd2] hover:text-[#17120e] disabled:opacity-50 dark:bg-[#2a221c] dark:text-[#a89b8c] dark:hover:bg-[#382d25] dark:hover:text-[#faf5ef]"
                aria-label="Close"
                :disabled="processing"
                @click="emit('close')"
            >
                <svg
                    class="h-4 w-4"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >
                    <path d="M18 6 6 18" />
                    <path d="m6 6 12 12" />
                </svg>
            </button>

            <h3
                class="pr-10 text-xl font-bold tracking-tight text-[#17120e] dark:text-[#faf5ef]"
            >
                {{ title }}
            </h3>

            <p
                class="mt-2.5 text-sm leading-relaxed text-[#6b5e51] dark:text-[#a89b8c]"
            >
                <slot />
            </p>

            <div class="mt-6 flex items-center justify-end gap-3">
                <button
                    type="button"
                    class="inline-flex items-center justify-center rounded-xl border border-[#d8cfc4] bg-[#f8f6f3] px-4 py-2 text-sm font-medium text-[#2c241d] transition hover:border-[#bfb2a3] hover:text-[#17120e] disabled:opacity-50 dark:border-[#362c24] dark:bg-[#241d18] dark:text-[#e5dcd2] dark:hover:border-[#524337] dark:hover:text-white"
                    :disabled="processing"
                    @click="emit('close')"
                >
                    Cancel
                </button>

                <button
                    type="button"
                    class="inline-flex items-center justify-center rounded-xl bg-red-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-red-400 disabled:opacity-50"
                    :disabled="processing"
                    @click="emit('confirm')"
                >
                    {{ processing ? 'Deleting...' : confirmLabel }}
                </button>
            </div>
        </div>
    </div>
</template>
