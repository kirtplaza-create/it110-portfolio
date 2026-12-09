<script setup lang="ts">
import { computed, onMounted, onUnmounted, ref } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import CozyCatCompanion from '@/components/portfolio/CozyCatCompanion.vue';
import PortfolioContactSection from '@/components/portfolio/PortfolioContactSection.vue';
import PortfolioEducationSection from '@/components/portfolio/PortfolioEducationSection.vue';
import PortfolioProjectCard from '@/components/portfolio/PortfolioProjectCard.vue';

export interface ProjectItem {
    id: number;
    title: string;
    category: string;
    description: string;
    tech_stack: string | null;
    project_url: string | null;
    repo_url: string | null;
    featured: boolean;
    created_at?: string;
}

const props = defineProps<{
    projects: ProjectItem[];
}>();

const page = usePage();
const isAuthenticated = computed(() => Boolean(page.props.auth?.user));

const profile = {
    name: 'Kirt Gerald Plaza',
    role: 'BSIS Student & Full-Stack Web Developer',
    location: 'Butuan City, Philippines',
    bio: 'Fourth-year Information Systems student at Caraga State University building practical web applications, operational dashboards, and data-driven systems with Laravel, Vue, Tailwind CSS, and PostgreSQL—usually accompanied by a cat.',
};

const navItems = [
    { id: 'about', href: '#top', label: 'About' },
    { id: 'projects', href: '#projects', label: 'Projects' },
    { id: 'skills', href: '#skills', label: 'Skills' },
    { id: 'education', href: '#education', label: 'Education' },
    { id: 'contact', href: '#contact', label: 'Contact' },
];

const activeSection = ref<string>('about');

const updateActiveSection = () => {
    const scrollBottom = window.innerHeight + window.scrollY;
    const docHeight = document.documentElement.scrollHeight;

    if (scrollBottom >= docHeight - 24) {
        activeSection.value = 'contact';
        return;
    }

    const offset = 140;
    let current = 'about';

    for (const item of navItems) {
        const el = document.getElementById(item.id);
        if (el && el.getBoundingClientRect().top <= offset) {
            current = item.id;
        }
    }

    activeSection.value = current;
};

onMounted(() => {
    updateActiveSection();
    window.addEventListener('scroll', updateActiveSection, { passive: true });
});

onUnmounted(() => {
    window.removeEventListener('scroll', updateActiveSection);
});

const skillGroups = [
    {
        label: 'Frontend & UI',
        items: [
            'Vue 3',
            'Inertia.js',
            'TypeScript',
            'Tailwind CSS',
            'FormKit',
            'HTML5 & CSS3',
        ],
    },
    {
        label: 'Backend & Databases',
        items: [
            'Laravel',
            'PHP',
            'PostgreSQL',
            'MySQL',
            'Firebase',
            'REST APIs',
        ],
    },
    {
        label: 'Tools & Analytics',
        items: [
            'Git & GitHub',
            'Vite',
            'Laravel Herd',
            'Python (pandas)',
            'Data Analysis',
        ],
    },
];

const selectedCategory = ref<string>('All');

const categories = computed(() => {
    const unique = new Set<string>(['All']);
    for (const project of props.projects) {
        if (project.category) unique.add(project.category);
    }
    return Array.from(unique);
});

const filteredProjects = computed(() => {
    const list =
        selectedCategory.value === 'All'
            ? [...props.projects]
            : props.projects.filter(
                  (project) => project.category === selectedCategory.value,
              );

    return list.sort((a, b) => Number(b.featured) - Number(a.featured));
});
</script>

<template>
    <Head :title="`${profile.name} — Portfolio`" />

    <div
        id="top"
        class="min-h-screen bg-[#13100e] text-[#f3ece4] selection:bg-amber-400 selection:text-[#13100e]"
    >
        <header
            class="sticky top-0 z-20 border-b border-[#2b231d] bg-[#13100e]/90 backdrop-blur-md"
        >
            <div
                class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8"
            >
                <a
                    href="#top"
                    class="flex items-center gap-2.5 text-sm font-semibold tracking-tight text-[#faf5ef]"
                    @click="activeSection = 'about'"
                >
                    <span
                        class="inline-block h-2.5 w-2.5 rounded-full bg-amber-400 shadow-[0_0_10px_rgba(251,191,36,0.6)]"
                    />
                    <span>{{ profile.name }}</span>
                </a>

                <nav class="hidden items-center gap-6 text-sm md:flex">
                    <a
                        v-for="item in navItems"
                        :key="item.id"
                        :href="item.href"
                        class="transition"
                        :class="
                            activeSection === item.id
                                ? 'font-medium text-amber-400'
                                : 'text-[#a89b8c] hover:text-[#faf5ef]'
                        "
                        @click="activeSection = item.id"
                    >
                        {{ item.label }}
                    </a>
                </nav>

                <div class="flex items-center gap-3">
                    <Link
                        v-if="isAuthenticated"
                        href="/dashboard"
                        class="rounded-lg bg-amber-400 px-3.5 py-2 text-xs font-semibold text-[#13100e] transition hover:bg-amber-300 sm:text-sm"
                    >
                        Dashboard
                    </Link>
                    <Link
                        v-else
                        href="/login"
                        class="rounded-lg border border-[#362c24] bg-[#1c1612] px-3.5 py-2 text-xs font-medium text-[#e5dcd2] transition hover:border-[#524337] hover:text-white sm:text-sm"
                    >
                        Owner Sign In
                    </Link>
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
            <section
                id="about"
                class="grid gap-8 border-b border-[#2b231d] pb-14 lg:grid-cols-12 lg:items-end"
            >
                <div class="space-y-5 lg:col-span-8">
                    <div class="flex flex-wrap items-center gap-2">
                        <div
                            class="inline-flex items-center gap-2 rounded-full border border-[#2f261f] bg-[#1b1613] px-3 py-1 text-xs text-[#cfc3b5]"
                        >
                            <span>{{ profile.role }}</span>
                            <span class="text-[#695a4d]">•</span>
                            <span>{{ profile.location }}</span>
                        </div>
                        <span
                            class="rounded-full border border-amber-400/25 bg-amber-400/10 px-2.5 py-1 font-mono text-[11px] text-amber-300"
                        >
                            cat.exe · online
                        </span>
                    </div>

                    <h1
                        class="text-3xl font-bold tracking-tight text-[#faf5ef] sm:text-5xl lg:leading-[1.1]"
                    >
                        Crafting clean, reliable web systems from idea to
                        interface.
                    </h1>

                    <p
                        class="max-w-2xl text-base leading-relaxed text-[#a89b8c] sm:text-lg"
                    >
                        {{ profile.bio }}
                    </p>

                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        <a
                            href="#projects"
                            class="rounded-lg bg-[#faf5ef] px-4 py-2.5 text-sm font-semibold text-[#13100e] transition hover:bg-[#e7ded3]"
                        >
                            Explore Projects
                        </a>
                        <a
                            href="#skills"
                            class="rounded-lg border border-[#322820] bg-[#1a1512] px-4 py-2.5 text-sm font-medium text-[#d6cabd] transition hover:border-[#4e3f33] hover:text-white"
                        >
                            View Tech Stack
                        </a>
                    </div>
                </div>

                <div
                    class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:col-span-4 lg:grid-cols-1"
                >
                    <div
                        class="relative rounded-xl border border-[#2f261f] bg-[#1b1613] p-4"
                    >
                        <CozyCatCompanion />
                        <p
                            class="text-xs tracking-wider text-[#8c7d6f] uppercase"
                        >
                            Published Projects
                        </p>
                        <p class="mt-1 text-2xl font-bold text-[#faf5ef]">
                            {{ projects.length }}
                        </p>
                    </div>

                    <div
                        class="rounded-xl border border-[#2f261f] bg-[#1b1613] p-4"
                    >
                        <p
                            class="text-xs tracking-wider text-[#8c7d6f] uppercase"
                        >
                            Core Stack
                        </p>
                        <p class="mt-1 text-sm font-semibold text-amber-300">
                            Laravel · Vue 3 · PostgreSQL
                        </p>
                    </div>
                </div>
            </section>

            <section
                id="projects"
                class="scroll-mt-24 border-b border-[#2b231d] py-14"
            >
                <div
                    class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end"
                >
                    <div>
                        <p
                            class="text-xs font-semibold tracking-widest text-amber-400 uppercase"
                        >
                            Selected Work
                        </p>
                        <h2
                            class="mt-1 text-2xl font-bold tracking-tight text-[#faf5ef] sm:text-3xl"
                        >
                            Projects
                        </h2>
                    </div>

                    <div
                        v-if="categories.length > 1"
                        class="flex flex-wrap gap-2"
                    >
                        <button
                            v-for="category in categories"
                            :key="category"
                            type="button"
                            class="rounded-full px-3.5 py-1.5 text-xs font-medium transition"
                            :class="
                                selectedCategory === category
                                    ? 'bg-amber-400 text-[#13100e]'
                                    : 'border border-[#2f261f] bg-[#1b1613] text-[#cfc3b5] hover:border-[#4e3f33] hover:text-white'
                            "
                            @click="selectedCategory = category"
                        >
                            {{ category }}
                        </button>
                    </div>
                </div>

                <div
                    v-if="filteredProjects.length > 0"
                    class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3"
                >
                    <PortfolioProjectCard
                        v-for="project in filteredProjects"
                        :key="project.id"
                        :project="project"
                    />
                </div>

                <div
                    v-else
                    class="mt-8 rounded-2xl border border-dashed border-[#342a22] bg-[#1b1613]/50 p-10 text-center"
                >
                    <p class="text-sm font-medium text-[#d6cabd]">
                        No projects in this litter yet.
                    </p>
                    <p class="mt-1 text-xs text-[#8c7d6f]">
                        Sign in to the dashboard and open
                        <strong class="text-[#cfc3b5]">Manage Projects</strong>
                        to add your first entry.
                    </p>
                </div>
            </section>

            <section id="skills" class="scroll-mt-24 py-14">
                <div>
                    <p
                        class="text-xs font-semibold tracking-widest text-amber-400 uppercase"
                    >
                        Capabilities
                    </p>
                    <h2
                        class="mt-1 text-2xl font-bold tracking-tight text-[#faf5ef] sm:text-3xl"
                    >
                        Skills & Stack
                    </h2>
                </div>

                <div class="mt-8 grid gap-6 md:grid-cols-3">
                    <div
                        v-for="group in skillGroups"
                        :key="group.label"
                        class="rounded-2xl border border-[#2f261f] bg-[#1b1613]/85 p-6"
                    >
                        <h3 class="text-sm font-semibold text-[#faf5ef]">
                            {{ group.label }}
                        </h3>
                        <div class="mt-4 flex flex-wrap gap-2">
                            <span
                                v-for="skill in group.items"
                                :key="skill"
                                class="rounded-lg border border-[#2f261f] bg-[#13100e] px-3 py-1.5 text-xs text-[#cfc3b5]"
                            >
                                {{ skill }}
                            </span>
                        </div>
                    </div>
                </div>
            </section>

            <PortfolioEducationSection />

            <PortfolioContactSection />
        </main>

        <footer
            class="border-t border-[#2b231d] py-6 text-center text-xs text-[#8c7d6f]"
        >
            <div
                class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-2 px-4 sm:flex-row sm:px-6 lg:px-8"
            >
                <span
                    >{{ profile.name }} • Built with Laravel, Vue, PostgreSQL
                    &amp; cat supervision</span
                >
                <div class="flex items-center gap-4">
                    <span class="font-mono text-[11px] text-[#695a4d]"
                        >pspsps.sh · v1.0</span
                    >
                    <Link href="/login" class="hover:text-[#cfc3b5]"
                        >Dashboard Access</Link
                    >
                </div>
            </div>
        </footer>
    </div>
</template>
