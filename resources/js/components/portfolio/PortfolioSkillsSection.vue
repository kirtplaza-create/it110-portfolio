<script setup lang="ts">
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
</script>

<template>
    <section id="skills" class="scroll-mt-24 py-14">
        <div>
            <p
                class="text-xs font-semibold tracking-widest text-amber-600 uppercase dark:text-amber-400"
            >
                Capabilities
            </p>
            <h2
                class="mt-1 text-2xl font-bold tracking-tight text-[#1c1612] sm:text-3xl dark:text-[#faf5ef]"
            >
                Skills &amp; Stack
            </h2>
        </div>

        <div class="mt-8 grid gap-6 md:grid-cols-3">
            <div
                v-for="group in skillGroups"
                :key="group.label"
                class="rounded-2xl border border-[#e5dcd2] bg-white p-6 transition duration-200 hover:-translate-y-0.5 hover:border-amber-500/60 hover:bg-[#fdfbf8] dark:border-[#2f261f] dark:bg-[#1b1613]/85 dark:hover:border-amber-400/50 dark:hover:bg-[#1f1915]"
            >
                <h3
                    class="text-sm font-semibold text-[#1c1612] dark:text-[#faf5ef]"
                >
                    {{ group.label }}
                </h3>
                <div class="mt-4 flex flex-wrap gap-2">
                    <span
                        v-for="skill in group.items"
                        :key="skill"
                        class="rounded-lg border border-[#e5dcd2] bg-[#faf6f1] px-3 py-1.5 text-xs text-[#4f4338] transition-colors duration-200 hover:border-amber-500/50 hover:text-[#1c1612] dark:border-[#2f261f] dark:bg-[#13100e] dark:text-[#cfc3b5] dark:hover:border-amber-400/35 dark:hover:text-[#faf5ef]"
                    >
                        {{ skill }}
                    </span>
                </div>
            </div>
        </div>
    </section>
</template>
