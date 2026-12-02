<script setup>
import { computed } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'

const page = usePage()
// Expects `auth.user` from HandleInertiaRequests::share(); falls back to guest.
const user = computed(() => page.props.auth?.user ?? null)
const year = new Date().getFullYear()
</script>

<template>
    <div class="flex min-h-screen flex-col">
        <a
            href="#main"
            class="sr-only z-50 bg-neon px-4 py-2 font-pixel text-void focus:not-sr-only focus:absolute focus:left-4 focus:top-4"
        >
            Skip to content
        </a>

        <header>
            <div class="mx-auto flex w-full max-w-6xl items-center justify-between gap-4 px-6 py-6">
                <Link href="/" class="pixel-title text-lg font-bold text-neon" aria-label="QuestLog home">
                    QuestLog
                </Link>

                <nav aria-label="Main" class="flex items-center gap-2 text-sm sm:gap-5">
                    <a href="/#features" class="hidden text-mute transition-colors hover:text-neon md:inline">Features</a>
                    <a href="/#how-it-works" class="hidden text-mute transition-colors hover:text-neon md:inline">How it works</a>

                    <Link v-if="user" href="/dashboard" class="btn btn-primary px-3 py-2 text-xs sm:px-5 sm:py-3 sm:text-sm">
                        Enter system
                    </Link>
                    <template v-else>
                        <Link href="/login" class="btn btn-ghost px-3 py-2 text-xs sm:px-5 sm:py-3 sm:text-sm">Log in</Link>
                        <Link href="/register" class="btn btn-primary px-3 py-2 text-xs sm:px-5 sm:py-3 sm:text-sm">Sign up</Link>
                    </template>
                </nav>
            </div>
        </header>

        <main id="main" class="flex-1">
            <slot />
        </main>

        <footer class="mt-16 border-t border-arcane/25">
            <div class="mx-auto flex w-full max-w-6xl flex-col items-center justify-between gap-3 px-6 py-6 text-sm text-mute sm:flex-row">
                <p>QuestLog &copy; {{ year }}</p>
                <nav aria-label="Footer" class="flex gap-5">
                    <a href="/#features" class="transition-colors hover:text-neon md:hidden">Features</a>
                    <a href="/#how-it-works" class="transition-colors hover:text-neon md:hidden">How it works</a>
                    <Link href="/privacy" class="transition-colors hover:text-neon">Privacy</Link>
                    <Link href="/terms" class="transition-colors hover:text-neon">Terms</Link>
                </nav>
            </div>
        </footer>
    </div>
</template>