<script setup lang="ts">
const emit = defineEmits<{
    navigate: [event: MouseEvent, href: string, sectionId: string];
}>();
</script>

<template>
    <section
        id="home"
        class="flex scroll-mt-24 flex-col items-center border-b border-[#e5dcd2] py-16 text-center sm:py-20 dark:border-[#2b231d]"
    >
        <div
            class="relative rounded-full p-1 ring-2 ring-amber-400/60 transition duration-200 hover:ring-amber-400"
        >
            <img
                src="/images/kirtPhoto.png"
                alt="Kirt Gerald R. Plaza"
                class="h-36 w-36 rounded-full border-2 border-[#faf6f1] bg-[#f3ece4] object-cover sm:h-44 sm:w-44 dark:border-[#13100e] dark:bg-[#1b1613]"
            />
        </div>

        <h1
            class="mt-6 text-3xl font-bold tracking-tight text-[#1c1612] sm:text-5xl dark:text-[#faf5ef]"
        >
            Hi, I'm Kirt Gerald R. Plaza
        </h1>

        <p
            class="mt-3 text-sm font-medium text-amber-600 sm:text-base dark:text-amber-400"
        >
            Aspiring Web Developer
        </p>

        <p
            class="mt-2 max-w-lg text-sm leading-relaxed text-[#6e6054] sm:text-base dark:text-[#a89b8c]"
        >
            I enjoy creating simple, useful, and accessible websites.
        </p>

        <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
            <a
                href="#about"
                class="rounded-lg bg-amber-400 px-5 py-2.5 text-sm font-semibold text-[#13100e] transition hover:bg-amber-300"
                @click="emit('navigate', $event, '#about', 'about')"
            >
                Learn More About Me
            </a>
            <a
                href="#projects"
                class="rounded-lg border border-[#d6c9bc] bg-white px-5 py-2.5 text-sm font-medium text-[#2b231d] transition hover:border-amber-500/60 hover:text-[#13100e] dark:border-[#322820] dark:bg-[#1b1613] dark:text-[#d6cabd] dark:hover:border-amber-400/50 dark:hover:text-white"
                @click="emit('navigate', $event, '#projects', 'projects')"
            >
                View Projects
            </a>
        </div>
    </section>
</template>
