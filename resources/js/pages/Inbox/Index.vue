<script setup lang="ts">
import { computed } from 'vue';
import { Head, router, usePage } from '@inertiajs/vue3';

export interface ContactMessageItem {
    id: number;
    name: string;
    email: string;
    message: string;
    read_at: string | null;
    created_at: string;
}

const props = defineProps<{
    messages: ContactMessageItem[];
}>();

const page = usePage();
const flashToast = computed(() => {
    const toast = page.props.toast as
        | { type?: string; message?: string }
        | undefined;
    return toast?.message ?? null;
});

const unreadCount = computed(
    () => props.messages.filter((m) => !m.read_at).length,
);

function markAsRead(id: number) {
    router.patch(`/inbox/${id}/read`, {}, { preserveScroll: true });
}

function deleteMessage(id: number) {
    if (!window.confirm('Delete this message?')) return;
    router.delete(`/inbox/${id}`, { preserveScroll: true });
}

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
    <Head title="Inbox" />

    <div class="min-h-full bg-[#13100e] text-[#f3ece4]">
        <div class="mx-auto w-full max-w-5xl space-y-6 p-4 sm:p-6">
            <div
                class="flex flex-col justify-between gap-4 border-b border-[#2b231d] pb-5 sm:flex-row sm:items-center"
            >
                <div>
                    <div class="flex items-center gap-2">
                        <p
                            class="text-xs font-semibold tracking-widest text-amber-400 uppercase"
                        >
                            Workspace
                        </p>
                        <span
                            class="rounded border border-amber-400/25 bg-amber-400/10 px-2 py-0.5 font-mono text-[10px] text-amber-300"
                        >
                            {{ unreadCount }} unread
                        </span>
                    </div>
                    <h1
                        class="mt-1 text-2xl font-bold tracking-tight text-[#faf5ef]"
                    >
                        Visitor Inbox
                    </h1>
                    <p class="mt-1 text-sm text-[#a89b8c]">
                        Messages submitted through your public portfolio contact
                        form.
                    </p>
                </div>
            </div>

            <div
                v-if="flashToast"
                class="rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm font-medium text-emerald-300"
            >
                {{ flashToast }}
            </div>

            <div
                v-if="messages.length === 0"
                class="rounded-2xl border border-dashed border-[#342a22] bg-[#1b1613]/50 p-10 text-center text-sm text-[#a89b8c]"
            >
                No messages yet. Submit one from the public portfolio contact
                form to test it.
            </div>

            <div v-else class="space-y-3">
                <div
                    v-for="item in messages"
                    :key="item.id"
                    class="rounded-xl border p-5 transition"
                    :class="
                        item.read_at
                            ? 'border-[#2b231d] bg-[#1b1613]/60'
                            : 'border-amber-400/40 bg-[#1b1613]'
                    "
                >
                    <div
                        class="flex flex-col justify-between gap-3 sm:flex-row sm:items-start"
                    >
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h2
                                    class="text-sm font-semibold text-[#faf5ef]"
                                >
                                    {{ item.name }}
                                </h2>
                                <a
                                    :href="`mailto:${item.email}`"
                                    class="text-xs text-amber-300 hover:underline"
                                >
                                    {{ item.email }}
                                </a>
                                <span
                                    v-if="!item.read_at"
                                    class="rounded bg-amber-400/15 px-2 py-0.5 text-[11px] font-medium text-amber-300"
                                >
                                    New
                                </span>
                                <span
                                    v-else
                                    class="rounded bg-[#28201a] px-2 py-0.5 text-[11px] text-[#8c7d6f]"
                                >
                                    Read
                                </span>
                            </div>
                            <p class="mt-0.5 text-[11px] text-[#8c7d6f]">
                                {{ formatDate(item.created_at) }}
                            </p>
                        </div>

                        <div class="flex shrink-0 items-center gap-2">
                            <button
                                v-if="!item.read_at"
                                type="button"
                                class="rounded-lg bg-amber-400 px-3 py-1.5 text-xs font-semibold text-[#13100e] transition hover:bg-amber-300"
                                @click="markAsRead(item.id)"
                            >
                                Mark as Read
                            </button>
                            <button
                                type="button"
                                class="rounded-lg border border-rose-500/30 bg-rose-500/10 px-3 py-1.5 text-xs font-medium text-rose-300 transition hover:bg-rose-500/20"
                                @click="deleteMessage(item.id)"
                            >
                                Delete
                            </button>
                        </div>
                    </div>

                    <p
                        class="mt-3 text-sm leading-relaxed whitespace-pre-line text-[#d6cabd]"
                    >
                        {{ item.message }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>
