<script setup>
import { Head, Link } from '@inertiajs/vue3'
import MainLayout from '@/Layouts/MainLayout.vue'

const quests = [
    { label: 'Your first quest awaits', xp: 50 },
    { label: 'Log your first meal', xp: 30 },
    { label: 'Set a daily goal', xp: 20 },
]

const features = [
    {
        tag: 'Daily Quests',
        text: 'Complete the daily quests, or submit your own for approval. Earn XP, keep the streak alive.',
    },
    {
        tag: 'Energy Intake',
        text: 'Log meals and calories every day and see your macros against your daily target.',
    },
    {
        tag: 'Dungeon Log',
        text: 'A monthly calendar that lights up with every day you clear. Spot your best runs.',
    },
    {
        tag: 'Stats and Levels',
        text: 'Workouts, reading, nutrition and sleep feed your stats. Level up in real life.',
    },
]

const steps = [
    { n: '01', title: 'Create your account', text: 'Sign up in seconds and get your first quests.' },
    {
        n: '02',
        title: 'Take your daily quests',
        text: 'Everyone gets the same daily quests. Want your own? Submit it and a moderator sets the XP.',
    },
    { n: '03', title: 'Log and level up', text: 'Check in each day, track calories, and watch your rank climb.' },
]
</script>

<template>
    <MainLayout>
        <!-- Only the title is managed here; other meta tags are rendered server-side in app.blade.php. -->
        <Head title="QuestLog: Level Up Your Real Life with Daily Quests" />

        <div class="mx-auto w-full max-w-6xl px-6">
            <!-- Hero -->
            <section aria-labelledby="hero-title" class="grid items-center gap-10 py-10 lg:grid-cols-2 lg:py-16">
                <div>
                    <h1 id="hero-title" class="pixel-title text-4xl font-bold leading-tight sm:text-5xl">
                        <span class="title-shadow text-white">Level up</span> <span class="title-glow text-neon">your real life</span>
                    </h1>
                    <p class="mt-6 max-w-xl text-lg leading-8 text-mute">
                        Turn your daily goals, calories and habits into quests. Earn XP, raise your stats and keep your streak alive.
                    </p>
                    <div class="mt-8 flex flex-wrap gap-4">
                        <Link href="/register" class="btn btn-primary">Accept the quest</Link>
                        <Link href="/login" class="btn btn-ghost">I have an account</Link>
                    </div>
                </div>

                <aside aria-label="Example player card" class="panel panel-neon p-5">
                    <span class="tag">New player</span>
                    <p class="pixel-title mt-3 text-3xl font-bold text-white">Lv 1</p>
                    <div
                        class="xp-bar mt-4"
                        role="progressbar"
                        aria-label="Experience points"
                        aria-valuemin="0"
                        aria-valuemax="100"
                        aria-valuenow="12"
                    >
                        <div class="xp-fill" style="width: 12%"></div>
                    </div>
                    <p class="mt-2 text-xs text-mute">XP 12 / 100</p>
                    <ul class="mt-4">
                        <li
                            v-for="q in quests"
                            :key="q.label"
                            class="flex items-center gap-3 border-b border-dashed border-arcane/40 py-3 last:border-b-0"
                        >
                            <span class="size-5 shrink-0 border-2 border-arcane" aria-hidden="true"></span>
                            <span class="flex-1">{{ q.label }}</span>
                            <span class="text-neon">+{{ q.xp }} XP</span>
                        </li>
                    </ul>
                </aside>
            </section>

            <!-- Features -->
            <section id="features" aria-labelledby="features-title" class="py-12">
                <h2 id="features-title" class="pixel-title text-center text-2xl font-bold text-white">What you get</h2>
                <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <article v-for="f in features" :key="f.tag" class="panel p-5">
                        <h3 class="tag">{{ f.tag }}</h3>
                        <p class="mt-4 leading-7 text-mute">{{ f.text }}</p>
                    </article>
                </div>
            </section>

            <!-- How it works -->
            <section id="how-it-works" aria-labelledby="how-title" class="py-12">
                <h2 id="how-title" class="pixel-title text-center text-2xl font-bold text-white">How it works</h2>
                <ol class="mt-8 grid gap-4 md:grid-cols-3">
                    <li v-for="s in steps" :key="s.n" class="border-2 border-dashed border-arcane/60 p-5">
                        <span class="pixel-title text-xl font-bold text-arcane" aria-hidden="true">{{ s.n }}</span>
                        <h3 class="mt-3 font-pixel text-sm text-white">{{ s.title }}</h3>
                        <p class="mt-3 leading-7 text-mute">{{ s.text }}</p>
                    </li>
                </ol>
            </section>

            <!-- Final CTA -->
            <section aria-labelledby="cta-title" class="py-12">
                <div class="panel panel-neon px-6 py-8 text-center">
                    <h2 id="cta-title" class="pixel-title text-2xl font-bold text-white">Ready, player?</h2>
                    <p class="mt-3 text-mute">Your first daily quest is one click away.</p>
                    <Link href="/register" class="btn btn-primary mt-6">Accept the quest</Link>
                </div>
            </section>
        </div>
    </MainLayout>
</template>