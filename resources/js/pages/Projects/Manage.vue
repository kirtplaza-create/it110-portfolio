<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import type { FormKitNode } from '@formkit/core';
import ManagedProjectRow from '@/components/portfolio/ManagedProjectRow.vue';
import type { ProjectItem } from '@/pages/Portfolio/Index.vue';

const props = defineProps<{
    projects: ProjectItem[];
}>();

const page = usePage();
const flashToast = computed(() => {
    const toast = page.props.toast as
        | { type?: string; message?: string }
        | undefined;
    return toast?.message ?? null;
});

const editingProject = ref<ProjectItem | null>(null);
const formKey = ref(0);

const formModel = ref({
    title: '',
    category: 'Web Application',
    description: '',
    tech_stack: '',
    project_url: '',
    repo_url: '',
    featured: false,
});

function resetForm() {
    editingProject.value = null;
    formModel.value = {
        title: '',
        category: 'Web Application',
        description: '',
        tech_stack: '',
        project_url: '',
        repo_url: '',
        featured: false,
    };
    formKey.value += 1;
}

function startEdit(project: ProjectItem) {
    editingProject.value = project;
    formModel.value = {
        title: project.title,
        category: project.category,
        description: project.description,
        tech_stack: project.tech_stack ?? '',
        project_url: project.project_url ?? '',
        repo_url: project.repo_url ?? '',
        featured: Boolean(project.featured),
    };
    formKey.value += 1;
}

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
        onError: (errors: Record<string, string>) => {
            node?.setErrors([], errors);
        },
        onSuccess: () => {
            resetForm();
        },
    };

    if (editingProject.value) {
        router.patch(`/projects/${editingProject.value.id}`, payload, options);
    } else {
        router.post('/projects', payload, options);
    }
}

function deleteProject(project: ProjectItem) {
    if (!window.confirm(`Delete "${project.title}" from your portfolio?`)) {
        return;
    }

    if (editingProject.value?.id === project.id) {
        resetForm();
    }

    router.delete(`/projects/${project.id}`, {
        preserveScroll: true,
    });
}

watch(
    () => props.projects,
    (list) => {
        if (
            editingProject.value &&
            !list.some((item) => item.id === editingProject.value?.id)
        ) {
            resetForm();
        }
    },
);
</script>

<template>
    <Head title="Manage Projects" />

    <div class="min-h-full bg-[#13100e] text-[#f3ece4]">
        <div class="mx-auto w-full max-w-6xl space-y-6 p-4 sm:p-6">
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
                            cat.exe · admin
                        </span>
                    </div>
                    <h1
                        class="mt-1 text-2xl font-bold tracking-tight text-[#faf5ef]"
                    >
                        Manage Projects
                    </h1>
                    <p class="mt-1 text-sm text-[#a89b8c]">
                        Add, edit, and remove portfolio entries stored in
                        PostgreSQL.
                    </p>
                </div>

                <Link
                    href="/"
                    class="inline-flex items-center justify-center rounded-lg border border-[#362c24] bg-[#1c1612] px-3.5 py-2 text-xs font-medium text-[#e5dcd2] transition hover:border-[#524337] hover:text-white sm:text-sm"
                >
                    View Public Portfolio ↗
                </Link>
            </div>

            <div
                v-if="flashToast"
                class="rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm font-medium text-emerald-300"
            >
                {{ flashToast }}
            </div>

            <div class="grid gap-6 lg:grid-cols-12">
                <section
                    class="rounded-2xl border border-[#2f261f] bg-[#1b1613]/90 p-5 lg:col-span-5"
                >
                    <div class="mb-4 flex items-center justify-between">
                        <h2 class="text-base font-semibold text-[#faf5ef]">
                            {{
                                editingProject
                                    ? `Edit: ${editingProject.title}`
                                    : 'Add New Project'
                            }}
                        </h2>
                        <button
                            v-if="editingProject"
                            type="button"
                            class="text-xs font-medium text-[#a89b8c] underline hover:text-[#faf5ef]"
                            @click="resetForm"
                        >
                            Cancel Edit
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

                            <FormKit
                                type="textarea"
                                name="description"
                                label="Description"
                                rows="4"
                                placeholder="Summarize what the system solves, key workflows, and your role..."
                                validation="required|length:5,2000"
                                :validation-messages="{
                                    required:
                                        'Project description is required.',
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

                            <FormKit
                                type="checkbox"
                                name="featured"
                                label="Feature this project at the top of the portfolio"
                                outer-class="pt-1"
                                wrapper-class="flex items-center gap-2"
                                label-class="text-xs text-[#cfc3b5]"
                                input-class="h-4 w-4 rounded border-[#322820] bg-[#13100e] text-amber-400 focus:ring-amber-400"
                            />

                            <div class="pt-2">
                                <button
                                    type="submit"
                                    class="w-full rounded-lg bg-amber-400 px-4 py-2.5 text-sm font-semibold text-[#13100e] transition hover:bg-amber-300"
                                >
                                    {{
                                        editingProject
                                            ? 'Update Project'
                                            : 'Save Project'
                                    }}
                                </button>
                            </div>
                        </div>
                    </FormKit>
                </section>

                <section class="space-y-4 lg:col-span-7">
                    <div class="flex items-center justify-between">
                        <h2 class="text-base font-semibold text-[#faf5ef]">
                            Saved Projects ({{ projects.length }})
                        </h2>
                    </div>

                    <div
                        v-if="projects.length === 0"
                        class="rounded-2xl border border-dashed border-[#342a22] bg-[#1b1613]/50 p-8 text-center text-sm text-[#a89b8c]"
                    >
                        No projects in PostgreSQL yet. Use the form on the left
                        to add your first entry.
                    </div>

                    <div v-else class="space-y-3">
                        <ManagedProjectRow
                            v-for="project in projects"
                            :key="project.id"
                            :project="project"
                            @edit="startEdit"
                            @delete="deleteProject"
                        />
                    </div>
                </section>
            </div>
        </div>
    </div>
</template>
