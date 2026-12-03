<script setup>
import { ref, computed, nextTick } from 'vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import MainLayout from '@/Layouts/MainLayout.vue'

const props = defineProps({
    minAge: { type: Number},
})

const TOTAL = 3
const step = ref(1)
const formEl = ref(null)

const form = useForm({
    email: '',
    password: '',
    password_confirmation: '',
    name: '',
    birth_date: '',
    gender: 'unspecified',
})

// Which fields belong to which step (used to jump back to the step with an error)
const fieldsByStep = {
    1: ['email', 'password', 'password_confirmation'],
    2: ['name'],
    3: ['birth_date', 'gender'],
}

const labels = ['Account', 'Profile', 'Details']

// Latest allowed birth date, so the date picker can't go past the minimum age
const maxBirthDate = computed(() => {
    const d = new Date()
    d.setFullYear(d.getFullYear() - props.minAge)
    return d.toISOString().slice(0, 10)
})

const direction = ref('slide-next')


function goTo(n) {
    direction.value = n > step.value ? 'slide-next' : 'slide-back'
    step.value = n
}

// Called when the new step has finished sliding in
function focusFirst() {
    formEl.value?.querySelector('input')?.focus()
}

function back() {
    if (step.value > 1) goTo(step.value - 1)
}

function onSubmit() {
    // Native validation already checked the current step, because inactive steps are disabled.
    if (step.value < TOTAL) {
        goTo(step.value + 1)
        return
    }

    form.post('/register', {
        onError: (errors) => {
            const first = Object.keys(fieldsByStep).find((s) => fieldsByStep[s].some((f) => errors[f]))
            if (first) goTo(Number(first))
        },
        onFinish: () => form.reset('password', 'password_confirmation'),
    })
}
</script>

<template>
    <MainLayout>
        <Head title="Create your player | QuestLog" />

        <div class="mx-auto w-full max-w-lg px-6 py-10 lg:py-16">
            <section aria-labelledby="register-title" class="panel panel-neon p-6 sm:p-8">
                <span class="tag">New player</span>
                <h1 id="register-title" class="pixel-title mt-4 text-3xl font-bold text-white">
                    <span class="title-shadow">Create your</span> <span class="title-glow text-neon">player</span>
                </h1>

                <ol class="mt-6 flex flex-wrap gap-2" aria-label="Registration progress">
                    <li
                        v-for="(label, i) in labels"
                        :key="label"
                        class="step-tag"
                        :aria-current="step === i + 1 ? 'step' : undefined"
                    >
                        {{ i + 1 }} {{ label }}
                    </li>
                </ol>
                <p class="sr-only" aria-live="polite">Step {{ step }} of {{ TOTAL }}: {{ labels[step - 1] }}</p>

                <form ref="formEl" class="mt-8 space-y-8" @submit.prevent="onSubmit">
        <div class="-mx-2 overflow-x-clip px-2">
            <Transition :name="direction" mode="out-in" @after-enter="focusFirst">
                <!-- STEP 1 -->
                <fieldset v-if="step === 1" key="1" class="space-y-5">
                    <legend class="step-legend">Step 1: Account</legend>

                    <div class="field">
                        <label for="email" class="field-label">Email</label>
                        <input
                            id="email"
                            v-model="form.email"
                            type="email"
                            autocomplete="email"
                            autocapitalize="none"
                            spellcheck="false"
                            required
                            placeholder="player@example.com"
                            class="field-input"
                            :aria-invalid="!!form.errors.email"
                            :aria-describedby="form.errors.email ? 'email-error' : undefined"
                        />
                        <p v-if="form.errors.email" id="email-error" class="field-error" role="alert">
                            {{ form.errors.email }}
                        </p>
                    </div>

                    <div class="field">
                        <label for="password" class="field-label">Password</label>
                        <input
                            id="password"
                            v-model="form.password"
                            type="password"
                            autocomplete="new-password"
                            required
                            minlength="8"
                            class="field-input"
                            :aria-invalid="!!form.errors.password"
                            :aria-describedby="form.errors.password ? 'password-hint password-error' : 'password-hint'"
                        />
                        <p id="password-hint" class="field-hint">At least 8 characters.</p>
                        <p v-if="form.errors.password" id="password-error" class="field-error" role="alert">
                            {{ form.errors.password }}
                        </p>
                    </div>

                    <div class="field">
                        <label for="password_confirmation" class="field-label">Confirm password</label>
                        <input
                            id="password_confirmation"
                            v-model="form.password_confirmation"
                            type="password"
                            autocomplete="new-password"
                            required
                            class="field-input"
                        />
                    </div>
                </fieldset>

                <!-- STEP 2 -->
                <fieldset v-else-if="step === 2" key="2" class="space-y-5">
                    <legend class="step-legend">Step 2: Profile</legend>

                    <div class="field">
                        <label for="name" class="field-label">Player name</label>
                        <input
                            id="name"
                            v-model="form.name"
                            type="text"
                            autocomplete="nickname"
                            required
                            maxlength="40"
                            placeholder="Your name or nickname"
                            class="field-input"
                            :aria-invalid="!!form.errors.name"
                            :aria-describedby="form.errors.name ? 'name-error' : undefined"
                        />
                        <p v-if="form.errors.name" id="name-error" class="field-error" role="alert">
                            {{ form.errors.name }}
                        </p>
                    </div>
                </fieldset>

                <!-- STEP 3 -->
                <fieldset v-else key="3" class="space-y-5">
                    <legend class="step-legend">Step 3: Details</legend>

                    <div class="field">
                        <label for="birth_date" class="field-label">Date of birth</label>
                        <input
                            id="birth_date"
                            v-model="form.birth_date"
                            type="date"
                            autocomplete="bday"
                            required
                            :max="maxBirthDate"
                            class="field-input"
                            :aria-invalid="!!form.errors.birth_date"
                            :aria-describedby="form.errors.birth_date ? 'birth-error' : undefined"
                        />
                        <p v-if="form.errors.birth_date" id="birth-error" class="field-error" role="alert">
                            {{ form.errors.birth_date }}
                        </p>
                    </div>

                    <fieldset class="field">
                        <legend class="field-label">Gender</legend>
                        <div class="mt-2 grid grid-cols-2 gap-3">
                            <label class="choice">
                                <input v-model="form.gender" type="radio" value="male" />
                                <span>Male</span>
                            </label>
                            <label class="choice">
                                <input v-model="form.gender" type="radio" value="female" />
                                <span>Female</span>
                            </label>
                            <label class="choice">
                                <input v-model="form.gender" type="radio" value="other" />
                                <span>Other</span>
                            </label>
                            <label class="choice">
                                <input v-model="form.gender" type="radio" value="unspecified" />
                                <span>Prefer not to say</span>
                            </label>
                        </div>
                    </fieldset>
                </fieldset>
            </Transition>
        </div>

        <div class="flex gap-3">
            <button v-if="step > 1" type="button" class="btn btn-ghost" @click="back">Back</button>
            <button type="submit" class="btn btn-primary flex-1" :disabled="form.processing">
                {{ step < TOTAL ? 'Next' : 'Accept the quest' }}
            </button>
        </div>
    </form>

                <p class="mt-6 text-center text-sm text-mute">
                    Already a player?
                    <Link href="/login" class="text-neon underline underline-offset-4 hover:text-white">Log in</Link>
                </p>
            </section>
        </div>
    </MainLayout>
</template>