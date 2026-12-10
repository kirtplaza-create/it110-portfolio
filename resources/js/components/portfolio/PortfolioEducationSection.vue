<script setup lang="ts">
const educationHistory = [
    {
        period: '2023 - Present',
        degree: 'Bachelor of Science in Information System (BSIS)',
        institution: 'Caraga State University - Main Campus',
        location: 'Butuan City, Philippines',
        notes: 'Fourth-year standing • Capstone: Disaster Connect (AI-Assisted Disaster Reporting & Decision Support System)',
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
        class="scroll-mt-24 border-t border-[#2b231d] py-14"
    >
        <div>
            <p
                class="text-xs font-semibold tracking-widest text-amber-400 uppercase"
            >
                Academic Background
            </p>
            <h2
                class="mt-1 text-2xl font-bold tracking-tight text-[#faf5ef] sm:text-3xl"
            >
                Education
            </h2>
        </div>

        <div class="mt-8 space-y-4">
            <div
                v-for="item in educationHistory"
                :key="item.degree"
                class="flex flex-col justify-between gap-3 rounded-2xl border p-5 transition duration-200 hover:-translate-y-0.5 hover:bg-[#1f1915] sm:flex-row sm:items-start"
                :class="
                    item.current
                        ? 'border-amber-400/35 bg-[#1b1613] hover:border-amber-400/60'
                        : 'border-[#2f261f] bg-[#1b1613]/75 hover:border-amber-400/50'
                "
            >
                <div class="space-y-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 class="text-base font-semibold text-[#faf5ef]">
                            {{ item.degree }}
                        </h3>
                        <span
                            v-if="item.current"
                            class="rounded border border-amber-400/30 bg-amber-400/10 px-2 py-0.5 font-mono text-[11px] text-amber-300"
                        >
                            Current
                        </span>
                    </div>
                    <p class="text-sm font-medium text-[#cfc3b5]">
                        {{ item.institution }}
                        <span class="text-[#695a4d]">•</span>
                        <span class="text-[#a89b8c]">{{ item.location }}</span>
                    </p>
                    <p
                        v-if="item.notes"
                        class="pt-1 text-xs leading-relaxed text-[#a89b8c]"
                    >
                        {{ item.notes }}
                    </p>
                </div>

                <span
                    class="shrink-0 rounded-lg border border-[#2f261f] bg-[#13100e] px-3 py-1 font-mono text-xs text-[#cfc3b5]"
                >
                    {{ item.period }}
                </span>
            </div>
        </div>
    </section>
</template>
