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
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4 backdrop-blur-sm"
        role="dialog"
        aria-modal="true"
        @click.self="!processing && emit('close')"
    >
        <div
            class="relative w-full max-w-md rounded-2xl border border-[#2b231d] bg-[#1b1613] p-6 shadow-2xl"
        >
            <button
                type="button"
                class="absolute top-5 right-5 flex h-8 w-8 items-center justify-center rounded-full bg-[#2a221c] text-[#a89b8c] transition hover:bg-[#382d25] hover:text-[#faf5ef] disabled:opacity-50"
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

            <h3 class="pr-10 text-xl font-bold tracking-tight text-[#faf5ef]">
                {{ title }}
            </h3>

            <p class="mt-2.5 text-sm leading-relaxed text-[#a89b8c]">
                <slot />
            </p>

            <div class="mt-6 flex items-center justify-end gap-3">
                <button
                    type="button"
                    class="inline-flex items-center justify-center rounded-xl border border-[#362c24] bg-[#241d18] px-4 py-2 text-sm font-medium text-[#e5dcd2] transition hover:border-[#524337] hover:text-white disabled:opacity-50"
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
