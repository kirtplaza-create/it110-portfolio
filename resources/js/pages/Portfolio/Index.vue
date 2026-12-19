<script setup lang="ts">
import { computed, onMounted, onUnmounted, ref } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import AppearanceToggle from '@/components/portfolio/AppearanceToggle.vue';
import PortfolioAboutSection from '@/components/portfolio/PortfolioAboutSection.vue';
import PortfolioContactSection from '@/components/portfolio/PortfolioContactSection.vue';
import PortfolioEducationSection from '@/components/portfolio/PortfolioEducationSection.vue';
import PortfolioHomeSection from '@/components/portfolio/PortfolioHomeSection.vue';
import PortfolioProjectCard from '@/components/portfolio/PortfolioProjectCard.vue';
import PortfolioSkillsSection from '@/components/portfolio/PortfolioSkillsSection.vue';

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
    bio: 'Fourth-year Information System student at Caraga State University building practical web applications, operational dashboards, and data-driven systems with Laravel, Vue, Tailwind CSS, and PostgreSQL—usually accompanied by a cat.',
};

const navItems = [
    { id: 'home', href: '#top', label: 'Home' },
    { id: 'about', href: '#about', label: 'About' },
    { id: 'projects', href: '#projects', label: 'Projects' },
    { id: 'skills', href: '#skills', label: 'Skills' },
    { id: 'education', href: '#education', label: 'Education' },
    { id: 'contact', href: '#contact', label: 'Contact' },
];

const activeSection = ref<string>('home');

const scrollToTarget = (
    event: MouseEvent,
    href: string,
    sectionId?: string,
): void => {
    if (!href.startsWith('#')) {
        return;
    }

    const targetId = href === '#top' ? 'top' : href.slice(1);
    const targetEl = document.getElementById(targetId);

    if (targetEl) {
        event.preventDefault();
        targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
        window.history.replaceState(null, '', href);
    }

    if (sectionId) {
        activeSection.value = sectionId;
    }
};

const updateActiveSection = (): void => {
    const scrollBottom = window.innerHeight + window.scrollY;
    const docHeight = document.documentElement.scrollHeight;

    if (scrollBottom >= docHeight - 24) {
        activeSection.value = 'contact';
        return;
    }

    const offset = 140;
    let current = 'home';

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
    <Head :title="`${profile.name} - Portfolio`" />

    <div
        id="top"
        class="min-h-screen scroll-smooth bg-[#faf6f1] text-[#1c1612] selection:bg-amber-400 selection:text-[#13100e] dark:bg-[#13100e] dark:text-[#f3ece4]"
    >
        <header
            class="sticky top-0 z-20 border-b border-[#e5dcd2] bg-[#faf6f1]/90 backdrop-blur-md dark:border-[#2b231d] dark:bg-[#13100e]/90"
        >
            <div
                class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8"
            >
                <a
                    href="#top"
                    class="flex items-center gap-2.5 text-sm font-semibold tracking-tight text-[#1c1612] dark:text-[#faf5ef]"
                    @click="scrollToTarget($event, '#top', 'home')"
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
                        class="relative py-1 transition-colors duration-200"
                        :class="
                            activeSection === item.id
                                ? 'font-medium text-amber-600 dark:text-amber-400'
                                : 'text-[#6e6054] hover:text-[#1c1612] dark:text-[#a89b8c] dark:hover:text-[#faf5ef]'
                        "
                        @click="scrollToTarget($event, item.href, item.id)"
                    >
                        <span>{{ item.label }}</span>
                        <span
                            class="absolute inset-x-0 -bottom-0.5 h-0.5 origin-left rounded-full bg-amber-500 transition-transform duration-300 ease-out dark:bg-amber-400"
                            :class="
                                activeSection === item.id
                                    ? 'scale-x-100 opacity-100'
                                    : 'scale-x-0 opacity-0'
                            "
                        />
                    </a>
                </nav>

                <div class="flex items-center gap-3">
                    <AppearanceToggle />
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
                        class="rounded-lg border border-[#d6c9bc] bg-white px-3.5 py-2 text-xs font-medium text-[#2b231d] transition hover:border-[#b5a392] hover:text-[#13100e] sm:text-sm dark:border-[#362c24] dark:bg-[#1c1612] dark:text-[#e5dcd2] dark:hover:border-[#524337] dark:hover:text-white"
                    >
                        Owner Sign In
                    </Link>
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <PortfolioHomeSection @navigate="scrollToTarget" />

            <PortfolioAboutSection
                :profile="profile"
                :project-count="projects.length"
            />

            <section
                id="projects"
                class="scroll-mt-24 border-b border-[#e5dcd2] py-14 dark:border-[#2b231d]"
            >
                <div
                    class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end"
                >
                    <div>
                        <p
                            class="text-xs font-semibold tracking-widest text-amber-600 uppercase dark:text-amber-400"
                        >
                            Selected Work
                        </p>
                        <h2
                            class="mt-1 text-2xl font-bold tracking-tight text-[#1c1612] sm:text-3xl dark:text-[#faf5ef]"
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
                                    : 'border border-[#d8cbbd] bg-white text-[#4f4338] hover:border-[#b5a392] hover:text-[#13100e] dark:border-[#2f261f] dark:bg-[#1b1613] dark:text-[#cfc3b5] dark:hover:border-[#4e3f33] dark:hover:text-white'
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
                    class="mt-8 rounded-2xl border border-dashed border-[#d6c9bc] bg-white/70 p-10 text-center dark:border-[#342a22] dark:bg-[#1b1613]/50"
                >
                    <p
                        class="text-sm font-medium text-[#3b3027] dark:text-[#d6cabd]"
                    >
                        No projects in this litter yet.
                    </p>
                    <p class="mt-1 text-xs text-[#7d6e60] dark:text-[#8c7d6f]">
                        Sign in to the dashboard and open
                        <strong
                            class="text-[#3b3027] dark:text-[#cfc3b5]"
                            >Manage Projects</strong
                        >
                        to add your first entry.
                    </p>
                </div>
            </section>

            <PortfolioSkillsSection />

            <PortfolioEducationSection />

            <PortfolioContactSection />
        </main>

        <footer
            class="border-t border-[#e5dcd2] py-6 text-center text-xs text-[#7d6e60] dark:border-[#2b231d] dark:text-[#8c7d6f]"
        >
            <div
                class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-2 px-4 sm:flex-row sm:px-6 lg:px-8"
            >
                <span
                    >{{ profile.name }} • Built with Laravel, Vue, PostgreSQL
                    &amp; cat supervision</span
                >
                <div class="flex items-center gap-4">
                    <span class="font-mono text-[11px] text-[#9b8b7c] dark:text-[#695a4d]"
                        >pspsps.sh · v1.0</span
                    >
                    <Link
                        href="/login"
                        class="hover:text-[#1c1612] dark:hover:text-[#cfc3b5]"
                        >Dashboard Access</Link
                    >
                </div>
            </div>
        </footer>
    </div>
</template>
