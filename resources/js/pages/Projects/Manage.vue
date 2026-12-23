<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import ConfirmDeleteModal from '@/components/portfolio/ConfirmDeleteModal.vue';
import ManagedProjectRow from '@/components/portfolio/ManagedProjectRow.vue';
import ProjectFormModal from '@/components/portfolio/ProjectFormModal.vue';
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

const isModalOpen = ref(false);
const editingProject = ref<ProjectItem | null>(null);
const projectToDelete = ref<ProjectItem | null>(null);
const isDeleting = ref(false);

function openCreateModal() {
    editingProject.value = null;
    isModalOpen.value = true;
}

function openEditModal(project: ProjectItem) {
    editingProject.value = project;
    isModalOpen.value = true;
}

function closeModal() {
    isModalOpen.value = false;
    editingProject.value = null;
}

function deleteProject(project: ProjectItem) {
    projectToDelete.value = project;
}

function cancelDelete() {
    if (isDeleting.value) {
        return;
    }

    projectToDelete.value = null;
}

function confirmDelete() {
    const target = projectToDelete.value;

    if (!target || isDeleting.value) {
        return;
    }

    isDeleting.value = true;

    if (editingProject.value?.id === target.id) {
        closeModal();
    }

    router.delete(`/projects/${target.id}`, {
        preserveScroll: true,
        onFinish: () => {
            isDeleting.value = false;
            projectToDelete.value = null;
        },
    });
}

watch(
    () => props.projects,
    (list) => {
        if (
            editingProject.value &&
            !list.some((item) => item.id === editingProject.value?.id)
        ) {
            closeModal();
        }
    },
);
</script>

<template>
    <Head title="Manage Projects" />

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
                            cat.exe · admin
                        </span>
                    </div>
                    <h1
                        class="mt-1 text-2xl font-bold tracking-tight text-[#17120e] dark:text-[#faf5ef]"
                    >
                        Manage Projects
                    </h1>
                    <p class="mt-1 text-sm text-[#6b5e51] dark:text-[#a89b8c]">
                        Add, edit, and remove portfolio entries stored in
                        PostgreSQL.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <Link
                        href="/"
                        class="inline-flex items-center justify-center rounded-lg border border-[#d8cfc4] bg-white px-3.5 py-2 text-xs font-medium text-[#2c241d] transition hover:border-[#bfb2a3] hover:text-[#17120e] sm:text-sm dark:border-[#362c24] dark:bg-[#1c1612] dark:text-[#e5dcd2] dark:hover:border-[#524337] dark:hover:text-white"
                    >
                        View Public Portfolio
                    </Link>

                    <button
                        type="button"
                        class="inline-flex items-center justify-center rounded-lg bg-amber-400 px-4 py-2 text-xs font-semibold text-[#13100e] transition hover:bg-amber-300 sm:text-sm"
                        @click="openCreateModal"
                    >
                        + New Project
                    </button>
                </div>
            </div>

            <div
                v-if="flashToast"
                class="rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm font-medium text-emerald-700 dark:text-emerald-300"
            >
                {{ flashToast }}
            </div>

            <section class="space-y-4">
                <div class="flex items-center justify-between">
                    <h2
                        class="text-base font-semibold text-[#17120e] dark:text-[#faf5ef]"
                    >
                        Saved Projects ({{ projects.length }})
                    </h2>
                </div>

                <div
                    v-if="projects.length === 0"
                    class="rounded-2xl border border-dashed border-[#d8cfc4] bg-white/70 p-10 text-center dark:border-[#342a22] dark:bg-[#1b1613]/50"
                >
                    <p class="text-sm text-[#6b5e51] dark:text-[#a89b8c]">
                        No projects in PostgreSQL yet.
                    </p>
                    <button
                        type="button"
                        class="mt-4 inline-flex items-center justify-center rounded-lg bg-amber-400 px-4 py-2 text-sm font-semibold text-[#13100e] transition hover:bg-amber-300"
                        @click="openCreateModal"
                    >
                        + Add Your First Project
                    </button>
                </div>

                <div v-else class="space-y-3">
                    <ManagedProjectRow
                        v-for="project in projects"
                        :key="project.id"
                        :project="project"
                        @edit="openEditModal"
                        @delete="deleteProject"
                    />
                </div>
            </section>
        </div>

        <ProjectFormModal
            :open="isModalOpen"
            :project="editingProject"
            @close="closeModal"
        />

        <ConfirmDeleteModal
            :open="Boolean(projectToDelete)"
            title="Delete project?"
            confirm-label="Delete project"
            :processing="isDeleting"
            @close="cancelDelete"
            @confirm="confirmDelete"
        >
            This will permanently delete
            <span class="font-medium text-[#17120e] dark:text-[#faf5ef]"
                >“{{ projectToDelete?.title }}”</span
            >. This can't be undone.
        </ConfirmDeleteModal>
    </div>
</template>
