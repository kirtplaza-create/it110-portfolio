<script setup lang="ts">
import { computed, ref } from 'vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import ConfirmDeleteModal from '@/components/portfolio/ConfirmDeleteModal.vue';
import InboxMessageRow from '@/components/portfolio/InboxMessageRow.vue';
import type { ContactMessageItem } from '@/types/portfolio';

type FilterTab = 'all' | 'unread' | 'read';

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

const activeFilter = ref<FilterTab>('all');
const searchQuery = ref('');
const messageToDelete = ref<ContactMessageItem | null>(null);
const isDeleting = ref(false);

const unreadCount = computed(
    () => props.messages.filter((m) => !m.read_at).length,
);

const readCount = computed(
    () => props.messages.filter((m) => Boolean(m.read_at)).length,
);

const filteredMessages = computed(() => {
    const query = searchQuery.value.trim().toLowerCase();

    return props.messages.filter((item) => {
        if (activeFilter.value === 'unread' && item.read_at) return false;
        if (activeFilter.value === 'read' && !item.read_at) return false;

        if (!query) return true;

        return (
            item.name.toLowerCase().includes(query) ||
            item.email.toLowerCase().includes(query) ||
            item.message.toLowerCase().includes(query)
        );
    });
});

function markAsRead(id: number) {
    router.patch(`/inbox/${id}/read`, {}, { preserveScroll: true });
}

function deleteMessage(id: number) {
    messageToDelete.value =
        props.messages.find((item) => item.id === id) ?? null;
}

function cancelDelete() {
    if (isDeleting.value) {
        return;
    }

    messageToDelete.value = null;
}

function confirmDelete() {
    const target = messageToDelete.value;

    if (!target || isDeleting.value) {
        return;
    }

    isDeleting.value = true;

    router.delete(`/inbox/${target.id}`, {
        preserveScroll: true,
        onFinish: () => {
            isDeleting.value = false;
            messageToDelete.value = null;
        },
    });
}

function clearFilters() {
    activeFilter.value = 'all';
    searchQuery.value = '';
}
</script>

<template>
    <Head title="Inbox" />

    <div
        class="min-h-full bg-[#f8f6f3] text-[#1f1914] dark:bg-[#13100e] dark:text-[#f3ece4]"
    >
        <div class="mx-auto w-full max-w-5xl space-y-6 p-4 sm:p-6">
            <div
                class="flex flex-col justify-between gap-4 border-b border-[#e5dfd7] pb-5 sm:flex-row sm:items-center dark:border-[#2b231d]"
            >
                <div>
                    <div class="flex items-center gap-2">
                        <p
                            class="text-xs font-semibold tracking-widest text-amber-600 uppercase dark:text-amber-400"
                        >
                            Workspace
                        </p>
                        <span
                            class="rounded border border-amber-500/30 bg-amber-500/10 px-2 py-0.5 font-mono text-[10px] text-amber-700 dark:border-amber-400/25 dark:bg-amber-400/10 dark:text-amber-300"
                        >
                            {{ unreadCount }} unread
                        </span>
                    </div>
                    <h1
                        class="mt-1 text-2xl font-bold tracking-tight text-[#17120e] dark:text-[#faf5ef]"
                    >
                        Visitor Inbox
                    </h1>
                    <p class="mt-1 text-sm text-[#6b5e51] dark:text-[#a89b8c]">
                        Inquiries and messages received through your portfolio
                        contact form.
                    </p>
                </div>

                <Link
                    href="/#contact"
                    class="inline-flex items-center justify-center rounded-lg border border-[#d8cfc4] bg-white px-3.5 py-2 text-xs font-medium text-[#2c241d] transition hover:border-[#bfb2a3] hover:text-[#17120e] sm:text-sm dark:border-[#362c24] dark:bg-[#1c1612] dark:text-[#e5dcd2] dark:hover:border-[#524337] dark:hover:text-white"
                >
                    Open Contact Form
                </Link>
            </div>

            <div
                v-if="flashToast"
                class="rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm font-medium text-emerald-700 dark:text-emerald-300"
            >
                {{ flashToast }}
            </div>

            <div
                class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center"
            >
                <div
                    class="inline-flex w-fit rounded-lg border border-[#e5dfd7] bg-white p-1 dark:border-[#2b231d] dark:bg-[#1b1613]"
                >
                    <button
                        type="button"
                        class="rounded-md px-3 py-1.5 text-xs font-medium transition"
                        :class="
                            activeFilter === 'all'
                                ? 'bg-amber-400 text-[#13100e]'
                                : 'text-[#6b5e51] hover:text-[#17120e] dark:text-[#a89b8c] dark:hover:text-[#faf5ef]'
                        "
                        @click="activeFilter = 'all'"
                    >
                        All ({{ messages.length }})
                    </button>
                    <button
                        type="button"
                        class="rounded-md px-3 py-1.5 text-xs font-medium transition"
                        :class="
                            activeFilter === 'unread'
                                ? 'bg-amber-400 text-[#13100e]'
                                : 'text-[#6b5e51] hover:text-[#17120e] dark:text-[#a89b8c] dark:hover:text-[#faf5ef]'
                        "
                        @click="activeFilter = 'unread'"
                    >
                        Unread ({{ unreadCount }})
                    </button>
                    <button
                        type="button"
                        class="rounded-md px-3 py-1.5 text-xs font-medium transition"
                        :class="
                            activeFilter === 'read'
                                ? 'bg-amber-400 text-[#13100e]'
                                : 'text-[#6b5e51] hover:text-[#17120e] dark:text-[#a89b8c] dark:hover:text-[#faf5ef]'
                        "
                        @click="activeFilter = 'read'"
                    >
                        Read ({{ readCount }})
                    </button>
                </div>

                <input
                    v-model="searchQuery"
                    type="search"
                    placeholder="Search sender, email, or message..."
                    class="w-full rounded-lg border border-[#d8cfc4] bg-white px-3.5 py-2 text-xs text-[#17120e] placeholder-[#9c8e7f] focus:border-amber-400 focus:outline-none sm:w-72 sm:text-sm dark:border-[#322820] dark:bg-[#1b1613] dark:text-[#faf5ef] dark:placeholder-[#695a4d]"
                />
            </div>

            <div
                v-if="messages.length === 0"
                class="rounded-2xl border border-dashed border-[#d8cfc4] bg-white/70 p-12 text-center dark:border-[#342a22] dark:bg-[#1b1613]/50"
            >
                <p
                    class="text-sm font-semibold text-[#17120e] dark:text-[#faf5ef]"
                >
                    No messages yet
                </p>
                <p
                    class="mx-auto mt-1 max-w-md text-xs text-[#6b5e51] sm:text-sm dark:text-[#a89b8c]"
                >
                    Messages submitted through your public portfolio contact
                    form will appear here for review.
                </p>
                <Link
                    href="/#contact"
                    class="mt-4 inline-flex items-center justify-center rounded-lg border border-[#d8cfc4] bg-white px-4 py-2 text-xs font-medium text-[#2c241d] transition hover:border-[#bfb2a3] hover:text-[#17120e] dark:border-[#362c24] dark:bg-[#1c1612] dark:text-[#e5dcd2] dark:hover:border-[#524337] dark:hover:text-white"
                >
                    View Public Contact Section
                </Link>
            </div>

            <div
                v-else-if="filteredMessages.length === 0"
                class="rounded-2xl border border-dashed border-[#d8cfc4] bg-white/70 p-10 text-center dark:border-[#342a22] dark:bg-[#1b1613]/50"
            >
                <p class="text-sm text-[#6b5e51] dark:text-[#a89b8c]">
                    No messages match your current filter or search query.
                </p>
                <button
                    type="button"
                    class="mt-3 text-xs font-medium text-amber-600 underline hover:text-amber-500 dark:text-amber-400 dark:hover:text-amber-300"
                    @click="clearFilters"
                >
                    Reset filters
                </button>
            </div>

            <div v-else class="space-y-3">
                <InboxMessageRow
                    v-for="item in filteredMessages"
                    :key="item.id"
                    :item="item"
                    @mark-read="markAsRead"
                    @delete="deleteMessage"
                />
            </div>
        </div>

        <ConfirmDeleteModal
            :open="Boolean(messageToDelete)"
            title="Delete message?"
            confirm-label="Delete message"
            :processing="isDeleting"
            @close="cancelDelete"
            @confirm="confirmDelete"
        >
            This will permanently delete the message from
            <span class="font-medium text-[#17120e] dark:text-[#faf5ef]">{{
                messageToDelete?.name
            }}</span
            >. This can't be undone.
        </ConfirmDeleteModal>
    </div>
</template>
