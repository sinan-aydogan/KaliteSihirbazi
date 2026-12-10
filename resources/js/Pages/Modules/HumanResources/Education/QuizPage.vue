<script setup>
import AppLayout from "@/Layouts/AppLayout.vue"
import {useForm} from "@inertiajs/vue3"
import {computed} from "vue"
import SimpleButton from "@/Components/Button/SimpleButton.vue"
import Badge from "@/Components/Badge/Badge.vue"
import Alert from "@/Components/Alert/Alert.vue"
import {useFormat} from "@/Stores/useFormat.js"

/* The participant's own exam page; the answer key never reaches it */
const props = defineProps({
    education: {type: Object, required: true},
    passScore: {type: Number, required: true},
    maxAttempts: {type: Number, default: null},
    blockedReason: {type: String, default: null},
    questions: {type: Array, default: () => []},
    attempts: {type: Array, default: () => []},
})
const format = useFormat()
const form = useForm({answers: props.questions.map(() => null)})
const unanswered = computed(() => form.answers.filter(a => a === null).length)
const submit = () => form.post(route('education-quiz.submit', props.education.id), {
    onSuccess: () => { form.answers = props.questions.map(() => null) },
})
</script>

<template>
    <app-layout title="Eğitim Sınavı" :sub-title="education.name">
        <div class="max-w-3xl mx-auto space-y-4">
            <div class="bg-white dark:bg-slate-800 rounded-lg p-4 shadow text-sm">
                <p>Geçme puanı: <strong>{{ passScore }}</strong>. {{ maxAttempts ? `Deneme hakkı: ${maxAttempts}, kullanılan: ${attempts.length}.` : 'Deneme sınırı yok.' }}</p>
                <ul v-if="attempts.length" class="mt-2 space-y-1">
                    <li v-for="a in attempts" :key="a.id" class="flex items-center gap-2">
                        <Badge :color="a.passed ? 'green' : 'red'">{{ a.passed ? 'Geçti' : 'Kaldı' }}</Badge>
                        <span>{{ a.score }} puan</span><span class="text-slate-500">{{ format.dateTime(a.created_at) }}</span>
                    </li>
                </ul>
            </div>
            <Alert v-if="blockedReason">{{ blockedReason }}</Alert>
            <form v-else class="space-y-4" @submit.prevent="submit">
                <fieldset v-for="(q, i) in questions" :key="i" class="bg-white dark:bg-slate-800 rounded-lg p-4 shadow">
                    <legend class="sr-only">Soru {{ i + 1 }}</legend>
                    <p class="font-semibold mb-2 whitespace-pre-line">{{ i + 1 }}. {{ q.text }}</p>
                    <label v-for="(o, j) in q.options" :key="j" class="flex items-center gap-3 p-2 rounded cursor-pointer hover:bg-slate-50 dark:hover:bg-slate-700">
                        <input v-model="form.answers[i]" type="radio" :name="`q-${i}`" :value="j"/><span>{{ o }}</span>
                    </label>
                </fieldset>
                <p v-if="form.hasErrors" class="text-sm text-red-600">{{ Object.values(form.errors)[0] }}</p>
                <div class="flex items-center justify-end gap-3">
                    <span v-if="unanswered" class="text-sm text-slate-500">{{ unanswered }} soru yanıtlanmadı</span>
                    <SimpleButton label="Sınavı bitir" color="green" :disabled="unanswered > 0" :loading="form.processing" @click.prevent="submit"/>
                </div>
            </form>
        </div>
    </app-layout>
</template>
