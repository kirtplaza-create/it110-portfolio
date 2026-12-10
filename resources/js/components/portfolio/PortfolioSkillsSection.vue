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
                class="text-xs font-semibold tracking-widest text-amber-400 uppercase"
            >
                Capabilities
            </p>
            <h2
                class="mt-1 text-2xl font-bold tracking-tight text-[#faf5ef] sm:text-3xl"
            >
                Skills &amp; Stack
            </h2>
        </div>

        <div class="mt-8 grid gap-6 md:grid-cols-3">
            <div
                v-for="group in skillGroups"
                :key="group.label"
                class="rounded-2xl border border-[#2f261f] bg-[#1b1613]/85 p-6 transition duration-200 hover:-translate-y-0.5 hover:border-amber-400/50 hover:bg-[#1f1915]"
            >
                <h3 class="text-sm font-semibold text-[#faf5ef]">
                    {{ group.label }}
                </h3>
                <div class="mt-4 flex flex-wrap gap-2">
                    <span
                        v-for="skill in group.items"
                        :key="skill"
                        class="rounded-lg border border-[#2f261f] bg-[#13100e] px-3 py-1.5 text-xs text-[#cfc3b5] transition-colors duration-200 hover:border-amber-400/35 hover:text-[#faf5ef]"
                    >
                        {{ skill }}
                    </span>
                </div>
            </div>
        </div>
    </section>
</template>
