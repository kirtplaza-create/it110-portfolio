<script setup lang="ts">
import { computed, onBeforeUnmount, ref } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import type { FormKitNode } from '@formkit/core';

const page = usePage();
const flashToast = computed(() => {
    const toast = page.props.toast as
        | { type?: string; message?: string }
        | undefined;
    return toast?.message ?? null;
});

const formKey = ref(0);
const isSubmitting = ref(false);
const sentMessage = ref<string | null>(null);
let hideTimer: ReturnType<typeof setTimeout> | null = null;

const formModel = ref({
    name: '',
    email: '',
    message: '',
});

function showSentBadge(message: string): void {
    sentMessage.value = message;
    if (hideTimer) {
        clearTimeout(hideTimer);
    }
    hideTimer = setTimeout(() => {
        sentMessage.value = null;
    }, 4000);
}

onBeforeUnmount(() => {
    if (hideTimer) {
        clearTimeout(hideTimer);
    }
});

function submitContact(data: Record<string, unknown>, node?: FormKitNode) {
    router.post(
        '/contact',
        {
            name: String(data.name ?? '').trim(),
            email: String(data.email ?? '').trim(),
            message: String(data.message ?? '').trim(),
        },
        {
            preserveScroll: true,
            onStart: () => {
                isSubmitting.value = true;
            },
            onFinish: () => {
                isSubmitting.value = false;
            },
            onError: (errors: Record<string, string>) => {
                node?.setErrors([], errors);
            },
            onSuccess: () => {
                formModel.value = { name: '', email: '', message: '' };
                formKey.value += 1;
                showSentBadge(
                    flashToast.value ?? 'Thanks! Your message has been sent.',
                );
            },
        },
    );
}
</script>

<template>
    <section
        id="contact"
        class="scroll-mt-24 border-t border-[#e5dcd2] py-14 dark:border-[#2b231d]"
    >
        <div class="grid gap-8 lg:grid-cols-12">
            <div class="space-y-3 lg:col-span-5">
                <p
                    class="text-xs font-semibold tracking-widest text-amber-600 uppercase dark:text-amber-400"
                >
                    Get in Touch
                </p>
                <h2
                    class="text-2xl font-bold tracking-tight text-[#1c1612] sm:text-3xl dark:text-[#faf5ef]"
                >
                    Send a Message
                </h2>
                <p
                    class="text-sm leading-relaxed text-[#6e6054] dark:text-[#a89b8c]"
                >
                    Have a role, freelance project, or collaboration in mind?
                    Leave a message below and I'll get back to you directly.
                </p>
            </div>

            <div
                class="rounded-2xl border border-[#e5dcd2] bg-white p-6 transition duration-200 hover:border-amber-500/60 hover:bg-[#fdfbf8] lg:col-span-7 dark:border-[#2f261f] dark:bg-[#1b1613]/85 dark:hover:border-amber-400/50 dark:hover:bg-[#1f1915]"
            >
                <div
                    v-if="flashToast"
                    class="mb-4 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm font-medium text-emerald-700 dark:text-emerald-300"
                >
                    {{ flashToast }}
                </div>

                <FormKit
                    :key="formKey"
                    v-model="formModel"
                    type="form"
                    :actions="false"
                    @submit="submitContact"
                >
                    <div class="space-y-4">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <FormKit
                                type="text"
                                name="name"
                                label="Your Name"
                                placeholder="e.g., Jane Doe"
                                validation="required|length:2,120"
                                :validation-messages="{
                                    required: 'Please enter your name.',
                                }"
                                outer-class="space-y-1.5"
                                label-class="block text-xs font-medium text-[#4f4338] dark:text-[#cfc3b5]"
                                input-class="w-full rounded-lg border border-[#d6c9bc] bg-[#faf6f1] px-3 py-2 text-sm text-[#1c1612] placeholder-[#9b8b7c] focus:border-amber-500 focus:outline-none dark:border-[#322820] dark:bg-[#13100e] dark:text-[#faf5ef] dark:placeholder-[#695a4d] dark:focus:border-amber-400"
                                message-class="text-xs text-rose-600 dark:text-rose-400 mt-1"
                            />

                            <FormKit
                                type="email"
                                name="email"
                                label="Email Address"
                                placeholder="you@example.com"
                                validation="required|email"
                                :validation-messages="{
                                    required: 'Email address is required.',
                                    email: 'Enter a valid email address.',
                                }"
                                outer-class="space-y-1.5"
                                label-class="block text-xs font-medium text-[#4f4338] dark:text-[#cfc3b5]"
                                input-class="w-full rounded-lg border border-[#d6c9bc] bg-[#faf6f1] px-3 py-2 text-sm text-[#1c1612] placeholder-[#9b8b7c] focus:border-amber-500 focus:outline-none dark:border-[#322820] dark:bg-[#13100e] dark:text-[#faf5ef] dark:placeholder-[#695a4d] dark:focus:border-amber-400"
                                message-class="text-xs text-rose-600 dark:text-rose-400 mt-1"
                            />
                        </div>

                        <FormKit
                            type="textarea"
                            name="message"
                            label="Message"
                            rows="4"
                            placeholder="Write your message here..."
                            validation="required|length:5,2000"
                            :validation-messages="{
                                required: 'Please enter a message.',
                            }"
                            outer-class="space-y-1.5"
                            label-class="block text-xs font-medium text-[#4f4338] dark:text-[#cfc3b5]"
                            input-class="w-full rounded-lg border border-[#d6c9bc] bg-[#faf6f1] px-3 py-2 text-sm text-[#1c1612] placeholder-[#9b8b7c] focus:border-amber-500 focus:outline-none dark:border-[#322820] dark:bg-[#13100e] dark:text-[#faf5ef] dark:placeholder-[#695a4d] dark:focus:border-amber-400"
                            message-class="text-xs text-rose-600 dark:text-rose-400 mt-1"
                        />

                        <div class="flex flex-wrap items-center gap-3">
                            <button
                                type="submit"
                                :disabled="isSubmitting"
                                class="rounded-lg bg-amber-400 px-5 py-2.5 text-sm font-semibold text-[#13100e] transition hover:bg-amber-300 disabled:cursor-not-allowed disabled:opacity-60"
                            >
                                {{
                                    isSubmitting ? 'Sending...' : 'Send Message'
                                }}
                            </button>

                            <Transition
                                enter-active-class="transition duration-200 ease-out"
                                enter-from-class="opacity-0 translate-y-1"
                                enter-to-class="opacity-100 translate-y-0"
                                leave-active-class="transition duration-150 ease-in"
                                leave-from-class="opacity-100"
                                leave-to-class="opacity-0"
                            >
                                <div
                                    v-if="sentMessage"
                                    role="status"
                                    aria-live="polite"
                                    class="inline-flex items-center gap-2 rounded-lg border border-emerald-500/30 bg-emerald-500/10 px-3.5 py-2 text-xs font-medium text-emerald-700 dark:text-emerald-300"
                                >
                                    <span
                                        class="h-1.5 w-1.5 rounded-full bg-emerald-500 dark:bg-emerald-400"
                                    />
                                    <span>{{ sentMessage }}</span>
                                </div>
                            </Transition>
                        </div>
                    </div>
                </FormKit>
            </div>
        </div>
    </section>
</template>
