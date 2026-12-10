<script setup lang="ts">
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import type { FormKitNode } from '@formkit/core';
import type { ProjectItem } from '@/pages/Portfolio/Index.vue';

const props = defineProps<{
    open: boolean;
    project: ProjectItem | null;
}>();

const emit = defineEmits<{
    close: [];
}>();

const formKey = ref(0);
const submitting = ref(false);

const formModel = ref({
    title: '',
    category: 'Web Application',
    description: '',
    tech_stack: '',
    project_url: '',
    repo_url: '',
    featured: false,
});

const isEditing = computed(() => props.project !== null);

function syncFormState() {
    if (props.project) {
        formModel.value = {
            title: props.project.title,
            category: props.project.category,
            description: props.project.description,
            tech_stack: props.project.tech_stack ?? '',
            project_url: props.project.project_url ?? '',
            repo_url: props.project.repo_url ?? '',
            featured: Boolean(props.project.featured),
        };
    } else {
        formModel.value = {
            title: '',
            category: 'Web Application',
            description: '',
            tech_stack: '',
            project_url: '',
            repo_url: '',
            featured: false,
        };
    }
    formKey.value += 1;
}

watch(
    () => [props.open, props.project] as const,
    ([isOpen]) => {
        if (isOpen) {
            syncFormState();
        }
    },
    { immediate: true },
);

function handleKeydown(event: KeyboardEvent) {
    if (event.key === 'Escape' && props.open && !submitting.value) {
        emit('close');
    }
}

onMounted(() => window.addEventListener('keydown', handleKeydown));
onBeforeUnmount(() => window.removeEventListener('keydown', handleKeydown));

function submitProject(data: Record<string, unknown>, node?: FormKitNode) {
    const payload = {
        title: String(data.title ?? '').trim(),
        category: String(data.category ?? '').trim(),
        description: String(data.description ?? '').trim(),
        tech_stack: data.tech_stack ? String(data.tech_stack).trim() : null,
        project_url: data.project_url ? String(data.project_url).trim() : null,
        repo_url: data.repo_url ? String(data.repo_url).trim() : null,
        featured: Boolean(data.featured),
    };

    const options = {
        preserveScroll: true,
        onStart: () => {
            submitting.value = true;
        },
        onFinish: () => {
            submitting.value = false;
        },
        onError: (errors: Record<string, string>) => {
            node?.setErrors([], errors);
        },
        onSuccess: () => {
            emit('close');
        },
    };

    if (props.project) {
        router.patch(`/projects/${props.project.id}`, payload, options);
    } else {
        router.post('/projects', payload, options);
    }
}
</script>

<template>
    <Teleport to="body">
        <div
            v-if="open"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/75 p-4 backdrop-blur-xs"
            @click.self="!submitting && emit('close')"
        >
            <div
                role="dialog"
                aria-modal="true"
                class="w-full max-w-xl rounded-2xl border border-[#322820] bg-[#191411] p-6 text-[#f3ece4] shadow-2xl"
            >
                <div
                    class="mb-5 flex items-start justify-between gap-4 border-b border-[#2b231d] pb-4"
                >
                    <div>
                        <p
                            class="font-mono text-[11px] tracking-wider text-amber-400 uppercase"
                        >
                            {{ isEditing ? 'Update Entry' : 'New Entry' }}
                        </p>
                        <h2 class="mt-0.5 text-lg font-semibold text-[#faf5ef]">
                            {{
                                isEditing
                                    ? `Edit: ${project?.title}`
                                    : 'Add New Project'
                            }}
                        </h2>
                    </div>

                    <button
                        type="button"
                        :disabled="submitting"
                        class="rounded-lg border border-[#322820] bg-[#13100e] px-2.5 py-1 text-xs font-medium text-[#a89b8c] transition hover:border-[#4e3f33] hover:text-[#faf5ef] disabled:opacity-50"
                        @click="emit('close')"
                    >
                        Esc
                    </button>
                </div>

                <FormKit
                    :key="formKey"
                    v-model="formModel"
                    type="form"
                    :actions="false"
                    @submit="submitProject"
                >
                    <div class="space-y-4">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <FormKit
                                type="text"
                                name="title"
                                label="Project Title"
                                placeholder="e.g., Disaster Connect"
                                validation="required|length:2,150"
                                :validation-messages="{
                                    required: 'Project title is required.',
                                }"
                                outer-class="space-y-1.5"
                                label-class="block text-xs font-medium text-[#cfc3b5]"
                                input-class="w-full rounded-lg border border-[#322820] bg-[#13100e] px-3 py-2 text-sm text-[#faf5ef] placeholder-[#695a4d] focus:border-amber-400 focus:outline-none"
                                message-class="text-xs text-rose-400 mt-1"
                            />

                            <FormKit
                                type="select"
                                name="category"
                                label="Category"
                                :options="[
                                    'Web Application',
                                    'Capstone System',
                                    'Point of Sale',
                                    'Frontend & UI',
                                    'Data & Analytics',
                                ]"
                                validation="required"
                                outer-class="space-y-1.5"
                                label-class="block text-xs font-medium text-[#cfc3b5]"
                                input-class="w-full rounded-lg border border-[#322820] bg-[#13100e] px-3 py-2 text-sm text-[#faf5ef] focus:border-amber-400 focus:outline-none"
                                message-class="text-xs text-rose-400 mt-1"
                            />
                        </div>

                        <FormKit
                            type="textarea"
                            name="description"
                            label="Description"
                            rows="3"
                            placeholder="Summarize what the system solves, key workflows, and your role..."
                            validation="required|length:5,2000"
                            :validation-messages="{
                                required: 'Project description is required.',
                            }"
                            outer-class="space-y-1.5"
                            label-class="block text-xs font-medium text-[#cfc3b5]"
                            input-class="w-full rounded-lg border border-[#322820] bg-[#13100e] px-3 py-2 text-sm text-[#faf5ef] placeholder-[#695a4d] focus:border-amber-400 focus:outline-none"
                            message-class="text-xs text-rose-400 mt-1"
                        />

                        <FormKit
                            type="text"
                            name="tech_stack"
                            label="Tech Stack (comma-separated)"
                            placeholder="Laravel, Vue 3, PostgreSQL, Tailwind CSS"
                            outer-class="space-y-1.5"
                            label-class="block text-xs font-medium text-[#cfc3b5]"
                            input-class="w-full rounded-lg border border-[#322820] bg-[#13100e] px-3 py-2 text-sm text-[#faf5ef] placeholder-[#695a4d] focus:border-amber-400 focus:outline-none"
                            message-class="text-xs text-rose-400 mt-1"
                        />

                        <div class="grid gap-4 sm:grid-cols-2">
                            <FormKit
                                type="url"
                                name="project_url"
                                label="Live Project URL (optional)"
                                placeholder="https://example.com"
                                outer-class="space-y-1.5"
                                label-class="block text-xs font-medium text-[#cfc3b5]"
                                input-class="w-full rounded-lg border border-[#322820] bg-[#13100e] px-3 py-2 text-sm text-[#faf5ef] placeholder-[#695a4d] focus:border-amber-400 focus:outline-none"
                                message-class="text-xs text-rose-400 mt-1"
                            />

                            <FormKit
                                type="url"
                                name="repo_url"
                                label="Repository URL (optional)"
                                placeholder="https://github.com/..."
                                outer-class="space-y-1.5"
                                label-class="block text-xs font-medium text-[#cfc3b5]"
                                input-class="w-full rounded-lg border border-[#322820] bg-[#13100e] px-3 py-2 text-sm text-[#faf5ef] placeholder-[#695a4d] focus:border-amber-400 focus:outline-none"
                                message-class="text-xs text-rose-400 mt-1"
                            />
                        </div>

                        <FormKit
                            type="checkbox"
                            name="featured"
                            label="Feature this project at the top of the portfolio"
                            outer-class="pt-1"
                            wrapper-class="flex items-center gap-2"
                            label-class="text-xs text-[#cfc3b5]"
                            input-class="h-4 w-4 rounded border-[#322820] bg-[#13100e] text-amber-400 focus:ring-amber-400"
                        />

                        <div
                            class="flex items-center justify-end gap-3 border-t border-[#2b231d] pt-4"
                        >
                            <button
                                type="button"
                                :disabled="submitting"
                                class="rounded-lg border border-[#362c24] bg-[#13100e] px-4 py-2 text-sm font-medium text-[#cfc3b5] transition hover:border-[#524337] hover:text-white disabled:opacity-50"
                                @click="emit('close')"
                            >
                                Cancel
                            </button>

                            <button
                                type="submit"
                                :disabled="submitting"
                                class="rounded-lg bg-amber-400 px-5 py-2 text-sm font-semibold text-[#13100e] transition hover:bg-amber-300 disabled:opacity-60"
                            >
                                {{
                                    submitting
                                        ? 'Saving...'
                                        : isEditing
                                          ? 'Update Project'
                                          : 'Save Project'
                                }}
                            </button>
                        </div>
                    </div>
                </FormKit>
            </div>
        </div>
    </Teleport>
</template>
