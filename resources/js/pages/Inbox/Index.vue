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
                        Inquiries and messages received through your portfolio
                        contact form.
                    </p>
                </div>

                <Link
                    href="/#contact"
                    class="inline-flex items-center justify-center rounded-lg border border-[#362c24] bg-[#1c1612] px-3.5 py-2 text-xs font-medium text-[#e5dcd2] transition hover:border-[#524337] hover:text-white sm:text-sm"
                >
                    Open Contact Form
                </Link>
            </div>

            <div
                v-if="flashToast"
                class="rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm font-medium text-emerald-300"
            >
                {{ flashToast }}
            </div>

            <div
                class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center"
            >
                <div
                    class="inline-flex w-fit rounded-lg border border-[#2b231d] bg-[#1b1613] p-1"
                >
                    <button
                        type="button"
                        class="rounded-md px-3 py-1.5 text-xs font-medium transition"
                        :class="
                            activeFilter === 'all'
                                ? 'bg-amber-400 text-[#13100e]'
                                : 'text-[#a89b8c] hover:text-[#faf5ef]'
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
                                : 'text-[#a89b8c] hover:text-[#faf5ef]'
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
                                : 'text-[#a89b8c] hover:text-[#faf5ef]'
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
                    class="w-full rounded-lg border border-[#322820] bg-[#1b1613] px-3.5 py-2 text-xs text-[#faf5ef] placeholder-[#695a4d] focus:border-amber-400 focus:outline-none sm:w-72 sm:text-sm"
                />
            </div>

            <div
                v-if="messages.length === 0"
                class="rounded-2xl border border-dashed border-[#342a22] bg-[#1b1613]/50 p-12 text-center"
            >
                <p class="text-sm font-semibold text-[#faf5ef]">
                    No messages yet
                </p>
                <p
                    class="mx-auto mt-1 max-w-md text-xs text-[#a89b8c] sm:text-sm"
                >
                    Messages submitted through your public portfolio contact
                    form will appear here for review.
                </p>
                <Link
                    href="/#contact"
                    class="mt-4 inline-flex items-center justify-center rounded-lg border border-[#362c24] bg-[#1c1612] px-4 py-2 text-xs font-medium text-[#e5dcd2] transition hover:border-[#524337] hover:text-white"
                >
                    View Public Contact Section
                </Link>
            </div>

            <div
                v-else-if="filteredMessages.length === 0"
                class="rounded-2xl border border-dashed border-[#342a22] bg-[#1b1613]/50 p-10 text-center"
            >
                <p class="text-sm text-[#a89b8c]">
                    No messages match your current filter or search query.
                </p>
                <button
                    type="button"
                    class="mt-3 text-xs font-medium text-amber-400 underline hover:text-amber-300"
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
            <span class="font-medium text-[#faf5ef]">{{
                messageToDelete?.name
            }}</span
            >. This can't be undone.
        </ConfirmDeleteModal>
    </div>
</template>
