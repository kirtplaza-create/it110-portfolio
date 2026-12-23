<script setup lang="ts">
const educationHistory = [
    {
        period: '2023 - Present',
        degree: 'Bachelor of Science in Information System (BSIS)',
        institution: 'Caraga State University - Main Campus',
        location: 'Butuan City, Philippines',
        notes: 'Fourth-year standing • Capstone: Disaster Connect: An AI-Assisted Disaster Reporting, Evacuation Monitoring, and Decision Support System',
        current: false,
    },
    {
        period: '2021 - 2023',
        degree: 'Senior High School - STEM Strand',
        institution: 'Merchant Marine Academy of Caraga Inc.',
        location: 'Butuan City, Philippines',
        notes: 'Science, Technology, Engineering, and Mathematics',
        current: false,
    },
    {
        period: '2017 - 2021',
        degree: 'Junior High School',
        institution: 'Riverside Integrated Secondary School',
        location: 'Butuan City, Philippines',
        notes: '',
        current: false,
    },
    {
        period: '2010 - 2017',
        degree: 'Elementary Education',
        institution: 'Riverside Central Elementary School',
        location: 'Butuan City, Philippines',
        notes: '',
        current: false,
    },
];
</script>

<template>
    <section
        id="education"
        class="scroll-mt-24 border-t border-[#e5dcd2] py-14 dark:border-[#2b231d]"
    >
        <div>
            <p
                class="text-xs font-semibold tracking-widest text-amber-600 uppercase dark:text-amber-400"
            >
                Academic Background
            </p>
            <h2
                class="mt-1 text-2xl font-bold tracking-tight text-[#1c1612] sm:text-3xl dark:text-[#faf5ef]"
            >
                Education
            </h2>
        </div>

        <div class="mt-8 space-y-4">
            <div
                v-for="item in educationHistory"
                :key="item.degree"
                class="flex flex-col justify-between gap-3 rounded-2xl border p-5 transition duration-200 hover:-translate-y-0.5 hover:bg-[#fdfbf8] sm:flex-row sm:items-start dark:hover:bg-[#1f1915]"
                :class="
                    item.current
                        ? 'border-amber-500/45 bg-white hover:border-amber-500/70 dark:border-amber-400/35 dark:bg-[#1b1613] dark:hover:border-amber-400/60'
                        : 'border-[#e5dcd2] bg-white hover:border-amber-500/60 dark:border-[#2f261f] dark:bg-[#1b1613]/75 dark:hover:border-amber-400/50'
                "
            >
                <div class="space-y-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h3
                            class="text-base font-semibold text-[#1c1612] dark:text-[#faf5ef]"
                        >
                            {{ item.degree }}
                        </h3>
                        <span
                            v-if="item.current"
                            class="rounded border border-amber-500/30 bg-amber-100 px-2 py-0.5 font-mono text-[11px] text-amber-800 dark:border-amber-400/30 dark:bg-amber-400/10 dark:text-amber-300"
                        >
                            Current
                        </span>
                    </div>
                    <p
                        class="text-sm font-medium text-[#4f4338] dark:text-[#cfc3b5]"
                    >
                        {{ item.institution }}
                        <span class="text-[#9b8b7c] dark:text-[#695a4d]"
                            >•</span
                        >
                        <span class="text-[#6e6054] dark:text-[#a89b8c]">{{
                            item.location
                        }}</span>
                    </p>
                    <p
                        v-if="item.notes"
                        class="pt-1 text-xs leading-relaxed text-[#6e6054] dark:text-[#a89b8c]"
                    >
                        {{ item.notes }}
                    </p>
                </div>

                <span
                    class="shrink-0 rounded-lg border border-[#e5dcd2] bg-[#faf6f1] px-3 py-1 font-mono text-xs text-[#4f4338] dark:border-[#2f261f] dark:bg-[#13100e] dark:text-[#cfc3b5]"
                >
                    {{ item.period }}
                </span>
            </div>
        </div>
    </section>
</template>
