<script setup lang="ts">
import { computed, ref } from 'vue';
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
const formModel = ref({
    name: '',
    email: '',
    message: '',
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
            onError: (errors: Record<string, string>) => {
                node?.setErrors([], errors);
            },
            onSuccess: () => {
                formModel.value = { name: '', email: '', message: '' };
                formKey.value += 1;
            },
        },
    );
}
</script>

<template>
    <section id="contact" class="border-t border-[#2b231d] py-14">
        <div class="grid gap-8 lg:grid-cols-12">
            <div class="space-y-3 lg:col-span-5">
                <p
                    class="text-xs font-semibold tracking-widest text-amber-400 uppercase"
                >
                    Get in Touch
                </p>
                <h2
                    class="text-2xl font-bold tracking-tight text-[#faf5ef] sm:text-3xl"
                >
                    Send a Message
                </h2>
                <p class="text-sm leading-relaxed text-[#a89b8c]">
                    Have a project inquiry, OJT opportunity, or feedback on my
                    work? Leave a note here and it goes straight to my private
                    inbox.
                </p>
            </div>

            <div
                class="rounded-2xl border border-[#2f261f] bg-[#1b1613]/85 p-6 lg:col-span-7"
            >
                <div
                    v-if="flashToast"
                    class="mb-4 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm font-medium text-emerald-300"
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
                                label-class="block text-xs font-medium text-[#cfc3b5]"
                                input-class="w-full rounded-lg border border-[#322820] bg-[#13100e] px-3 py-2 text-sm text-[#faf5ef] placeholder-[#695a4d] focus:border-amber-400 focus:outline-none"
                                message-class="text-xs text-rose-400 mt-1"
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
                                label-class="block text-xs font-medium text-[#cfc3b5]"
                                input-class="w-full rounded-lg border border-[#322820] bg-[#13100e] px-3 py-2 text-sm text-[#faf5ef] placeholder-[#695a4d] focus:border-amber-400 focus:outline-none"
                                message-class="text-xs text-rose-400 mt-1"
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
                            label-class="block text-xs font-medium text-[#cfc3b5]"
                            input-class="w-full rounded-lg border border-[#322820] bg-[#13100e] px-3 py-2 text-sm text-[#faf5ef] placeholder-[#695a4d] focus:border-amber-400 focus:outline-none"
                            message-class="text-xs text-rose-400 mt-1"
                        />

                        <div>
                            <button
                                type="submit"
                                class="rounded-lg bg-amber-400 px-5 py-2.5 text-sm font-semibold text-[#13100e] transition hover:bg-amber-300"
                            >
                                Send Message
                            </button>
                        </div>
                    </div>
                </FormKit>
            </div>
        </div>
    </section>
</template>
